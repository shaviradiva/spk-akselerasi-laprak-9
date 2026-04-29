<?php
header('Content-Type: application/json; charset=utf-8');
include __DIR__ . '/koneksi.php';

// Ground truth dari pakar
$ground_truth = [
    'Rayyifah Fadhilah Rizvananda'      => 1,
    'Alya Adnina Windari'               => 2,
    'Shafa Al Fitri Maheswari'          => 3,
    'Trista Putri Maurineta'            => 4,
    'Geovanny Drilian Alberto'          => 5,
    'Mutiara Dwi Artono'                => 6,
    'Nazwa Aurellia Sifa'               => 7,
    'Aniisa Ainur Rahma'                => 8,
    'Restika Kirania Maharani'          => 9,
    'Claudya Raden Roro Audrey L.P.P.'  => 10,
    'Anggita Dwi Putri Fiandari'        => 11,
    'Gandys Nabila Rizkina Soelistijono'=> 12,
    'Hashifa Nadhifatul Aini'           => 13,
    'Puji Chilas Nazrurrifan'           => 14,
    'Bilbina Bayuti Anugera Ramadhani'  => 15,
    'Inayah Putri Wibowo'               => 16,
    'Nayla Aziza'                       => 17,
    'Lauda Muhammad Betayara'           => 18,
    'Dian Nauli Napitupulu'             => 19,
    'Keisya Athiya Tsabita Pribadi'     => 20,
    'Yunita Ardyanti'                   => 21,
    'Fadhiil Dwi Febrian'               => 22,
    'Rania Putri Zayyanti'              => 23,
    'Agnes Levina Adiyanti'             => 24,
    'Nadia Febriana Salsabila'          => 25,
    'Ayunda Galuh Kartikasari'          => 26,
    "Muhammad Isa Rodhiyaallahu'anhu"   => 27,
    'Virginia Dyah Btari'               => 28,
];

// Ambil hasil SPK dari database
$sql = "SELECT s.nama, h.rank_final
        FROM hasil_spk h
        JOIN siswa s ON h.id_siswa = s.id_siswa
        ORDER BY h.rank_final ASC";
$res    = mysqli_query($conn, $sql);
$hasil  = mysqli_fetch_all($res, MYSQLI_ASSOC);

if (empty($hasil)) {
    echo json_encode(['success' => false, 'message' => 'Belum ada hasil SAW.']);
    exit;
}

// Hitung Spearman
$n      = count($hasil);
$sum_d2 = 0;
$detail = [];

foreach ($hasil as $item) {
    $nama        = $item['nama'];
    $rank_spk    = (int)$item['rank_final'];
    $rank_pakar  = $ground_truth[$nama] ?? $rank_spk;
    $d           = $rank_spk - $rank_pakar;
    $d2          = $d * $d;
    $sum_d2     += $d2;

    $detail[] = [
        'nama'        => $nama,
        'rank_spk'    => $rank_spk,
        'rank_pakar'  => $rank_pakar,
        'd'           => $d,
        'd2'          => $d2,
        'keterangan'  => $d === 0 ? 'Identik' : (abs($d) <= 1 ? 'Hampir sama' : 'Berbeda'),
    ];
}

$rs = 1 - (6 * $sum_d2) / ($n * ($n * $n - 1));

// Akurasi Top-1
$top1_spk    = $hasil[0]['nama'];
$top1_pakar  = array_search(1, $ground_truth);
$akurasi_top1 = ($top1_spk === $top1_pakar) ? 100 : 0;

// Akurasi Top-3
$top3_spk    = array_slice(array_column($hasil, 'nama'), 0, 3);
$top3_pakar  = array_keys(array_filter($ground_truth, fn($v) => $v <= 3));
$cocok       = count(array_intersect($top3_spk, $top3_pakar));
$akurasi_top3 = round(($cocok / 3) * 100, 1);

// Status
if ($rs >= 0.90)      $status = 'SANGAT BAIK';
elseif ($rs >= 0.70)  $status = 'BAIK';
else                  $status = 'PERLU PERBAIKAN';

echo json_encode([
    'success'      => true,
    'rs'           => round($rs, 4),
    'sum_d2'       => $sum_d2,
    'n'            => $n,
    'akurasi_top1' => $akurasi_top1,
    'akurasi_top3' => $akurasi_top3,
    'status'       => $status,
    'detail'       => $detail,
], JSON_UNESCAPED_UNICODE);
?>