<?php
header('Content-Type: application/json; charset=utf-8');
include __DIR__ . '/koneksi.php';

// Konfigurasi FastAPI ML 
define('ML_API_URL', 'http://127.0.0.1:8000');
define('BOBOT_SAW', 0.70);  // SAW berkontribusi 70% ke skor akhir
define('BOBOT_ML',  0.30);  // ML berkontribusi 30% ke skor akhir

// Fungsi helper respond
function respond(array $data): void {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Fungsi cURL ke FastAPI 
function callFastAPI(string $endpoint, array $body): array {
    $url = ML_API_URL . $endpoint;
    $ch  = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);

    $response  = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error     = curl_error($ch);
    curl_close($ch);

    if ($error) {
        respond([
            'success' => false,
            'message' => 'Tidak dapat terhubung ke ML API. '
                       . 'Pastikan api_ml.py sudah dijalankan dengan: '
                       . 'uvicorn api_ml:app --reload --port 8000',
            'error'   => $error
        ]);
    }

    if ($http_code !== 200) {
        respond([
            'success' => false,
            'message' => "FastAPI error: HTTP $http_code",
            'response'=> $response
        ]);
    }

    return json_decode($response, true);
}

// Ambil semua data siswa dari database MySQL
$res_siswa = mysqli_query($conn,
    "SELECT id_siswa, nama, kelas,
            c1_nilai_rapor, c2_tes_iq, c3_potensi_ak,
            c4_psikotes, c5_prestasi
     FROM siswa
     ORDER BY id_siswa ASC"
);
$data_siswa = mysqli_fetch_all($res_siswa, MYSQLI_ASSOC);

if (empty($data_siswa)) {
    respond(['success' => false, 'message' => 'Tidak ada data siswa di database']);
}

// Ambil hasil SAW dari tabel hasil_spk
$res_saw = mysqli_query($conn,
    "SELECT h.id_siswa, h.nilai_vi, h.rank_final, h.status
     FROM hasil_spk h
     ORDER BY h.rank_final ASC"
);
$data_saw = mysqli_fetch_all($res_saw, MYSQLI_ASSOC);

if (empty($data_saw)) {
    respond([
        'success' => false,
        'message' => 'Belum ada hasil SAW. Jalankan Hitung SAW terlebih dahulu.'
    ]);
}

// Buat map: id_siswa -> data SAW
$saw_map = [];
foreach ($data_saw as $row) {
    $saw_map[$row['id_siswa']] = [
        'nilai_vi'   => (float)$row['nilai_vi'],
        'rank_final' => (int)$row['rank_final'],
        'status_saw' => $row['status']
    ];
}

// Siapkan payload untuk dikirim ke FastAPI ML
$payload = array_map(fn($s) => [
    'nama'        => $s['nama'],
    'nilai_rapor' => (float)$s['c1_nilai_rapor'],
    'tes_iq'      => (float)$s['c2_tes_iq'],
    'potensi_ak'  => (float)$s['c3_potensi_ak'],
    'psikotes'    => (float)$s['c4_psikotes'],
    'prestasi'    => (float)$s['c5_prestasi'],
], $data_siswa);

// Kirim request ke FastAPI ML menggunakan cURL
$ml_response = callFastAPI('/prediksi-batch', $payload);
$prediksi_ml = $ml_response['hasil'] ?? [];

if (empty($prediksi_ml)) {
    respond(['success' => false, 'message' => 'Respons ML API kosong']);
}

// Gabungkan hasil SAW + ML → Ranking Hybrid
// Skor Hybrid = (70% x Vi SAW) + (30% x Probabilitas ML)
$hasil_hybrid = [];

foreach ($data_siswa as $i => $siswa) {
    $id   = $siswa['id_siswa'];
    $saw  = $saw_map[$id] ?? null;
    $ml   = $prediksi_ml[$i] ?? null;

    if (!$saw || !$ml) continue;

    $vi_saw    = $saw['nilai_vi'];
    $proba_ml  = $ml['proba'];
    $label_ml  = $ml['label'];

    // Skor hybrid: 70% dari Vi SAW + 30% dari probabilitas ML
    $skor_hybrid = round((BOBOT_SAW * $vi_saw) + (BOBOT_ML * $proba_ml), 4);

    $hasil_hybrid[] = [
        'id_siswa'    => $id,
        'nama'        => $siswa['nama'],
        'kelas'       => $siswa['kelas'],
        'nilai_rapor' => (float)$siswa['c1_nilai_rapor'],
        'tes_iq'      => (float)$siswa['c2_tes_iq'],
        'potensi_ak'  => (float)$siswa['c3_potensi_ak'],
        'psikotes'    => (int)$siswa['c4_psikotes'],
        'prestasi'    => (int)$siswa['c5_prestasi'],
        'vi_saw'      => $vi_saw,
        'rank_saw'    => $saw['rank_final'],
        'status_saw'  => $saw['status_saw'],
        'prediksi_ml' => $label_ml === 1 ? 'LAYAK' : 'TIDAK LAYAK',
        'proba_ml'    => $proba_ml,
        'skor_hybrid' => $skor_hybrid,
    ];
}

// Ranking berdasarkan skor hybrid (tertinggi = terbaik)
usort($hasil_hybrid, fn($a, $b) => $b['skor_hybrid'] <=> $a['skor_hybrid']);

// Tambahkan rank hybrid
foreach ($hasil_hybrid as $i => &$row) {
    $row['rank_hybrid'] = $i + 1;

    // Status hybrid berdasarkan rank (top 10 = LAYAK, 11-20 = MENUNGGU_REVIEW, >20 = TIDAK_LAYAK)
    if ($row['rank_hybrid'] <= 10) {
        $row['status_hybrid'] = 'LAYAK';
    } elseif ($row['rank_hybrid'] <= 20) {
        $row['status_hybrid'] = 'MENUNGGU_REVIEW';
    } else {
        $row['status_hybrid'] = 'TIDAK_LAYAK';
    }
}
unset($row);

// Hitung statistik perbandingan SAW vs Hybrid
$rank_sama = 0;
foreach ($hasil_hybrid as $row) {
    if ($row['rank_saw'] === $row['rank_hybrid']) {
        $rank_sama++;
    }
}
$konsistensi = round(($rank_sama / count($hasil_hybrid)) * 100, 1);

// Hasil
respond([
    'success'          => true,
    'total_siswa'      => count($hasil_hybrid),
    'bobot_saw'        => BOBOT_SAW,
    'bobot_ml'         => BOBOT_ML,
    'konsistensi_rank' => $konsistensi . '%',
    'keterangan'       => 'Skor Hybrid = (70% x Vi SAW) + (30% x Probabilitas ML)',
    'ranking'          => $hasil_hybrid,
]);
