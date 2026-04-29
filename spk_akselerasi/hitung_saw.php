<?php

header('Content-Type: application/json; charset=utf-8');
include __DIR__ . '/koneksi.php';

$action = $_REQUEST['action'] ?? 'hitung_saw';

function respond(array $data): void {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

switch ($action) {
    case 'hitung_saw':
        $hasil = eksekusiSAW();
        $saved = simpanHasil($hasil['ranked']);
        respond(['success' => $saved, 'data' => $hasil]);
        break;

    case 'get_hasil':
        respond(['success' => true, 'data' => getHasilTersimpan()]);
        break;

    case 'get_statistik':
        respond(['success' => true, 'data' => getStatistik()]);
        break;

    case 'get_semua_siswa':
        respond(['success' => true, 'data' => getAllSiswa()]);
        break;

    case 'tambah_siswa':
        $nama  = trim($_POST['nama']  ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        if (empty($nama) || empty($kelas)) {
            respond(['success' => false, 'message' => 'Nama dan kelas wajib diisi.']);
        }
        $id = tambahSiswa([
            'nama'  => $nama,
            'kelas' => $kelas,
            'c1'    => (float)($_POST['c1'] ?? 0),
            'c2'    => (float)($_POST['c2'] ?? 0),
            'c3'    => (float)($_POST['c3'] ?? 0),
            'c4'    => (int)($_POST['c4']   ?? 0),
            'c5'    => (int)($_POST['c5']   ?? 0),
        ]);
        respond(['success' => true, 'id' => $id, 'message' => 'Siswa berhasil ditambahkan.']);
        break;

    case 'edit_siswa':
        $id   = (int)($_POST['id_siswa'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        if ($id <= 0 || empty($nama)) {
            respond(['success' => false, 'message' => 'Data tidak valid.']);
        }
        $ok = updateSiswa($id, [
            'nama'  => $nama,
            'kelas' => trim($_POST['kelas'] ?? ''),
            'c1'    => (float)($_POST['c1'] ?? 0),
            'c2'    => (float)($_POST['c2'] ?? 0),
            'c3'    => (float)($_POST['c3'] ?? 0),
            'c4'    => (int)($_POST['c4']   ?? 0),
            'c5'    => (int)($_POST['c5']   ?? 0),
        ]);
        respond(['success' => $ok, 'message' => $ok ? 'Data siswa diperbarui.' : 'Gagal memperbarui.']);
        break;

    case 'hapus_siswa':
        $id = (int)($_POST['id_siswa'] ?? 0);
        if ($id <= 0) respond(['success' => false, 'message' => 'ID tidak valid.']);
        $ok = hapusSiswa($id);
        respond(['success' => $ok, 'message' => $ok ? 'Siswa dihapus.' : 'Gagal menghapus.']);
        break;

    case 'get_kriteria':
        respond(['success' => true, 'data' => getAllKriteria()]);
        break;

    case 'update_kriteria':
        $raw  = json_decode(file_get_contents('php://input'), true);
        $list = $raw['kriteria'] ?? [];
        $total = array_sum(array_column($list, 'bobot'));
        if (abs($total - 1.0) > 0.001) {
            respond(['success' => false, 'message' => 'Total bobot harus = 1.00 (100%). Saat ini: ' . round($total, 4)]);
        }
        $ok = updateKriteria($list);
        respond(['success' => $ok, 'message' => $ok ? 'Bobot kriteria diperbarui.' : 'Gagal menyimpan.']);
        break;

    case 'get_siswa_byid':
        $id   = (int)($_GET['id'] ?? 0);
        $data = getSiswaById($id);
        respond(['success' => (bool)$data, 'data' => $data]);
        break;

    default:
        respond(['success' => false, 'message' => 'Aksi tidak dikenal: ' . $action]);
}

/**
 * MenJalankan seluruh proses SAW:
 * 1. Bangun matriks keputusan
 * 2. Tentukan nilai MAX per kriteria
 * 3. Normalisasi: benefit → Rij = Xij / Max(Xij)
 *                 cost    → Rij = Min(Xij) / Xij
 * 4. Hitung Vi: Vi = Σ (Wj × Rij)
 * 5. Rangking berdasarkan Vi tertinggi
 */
function eksekusiSAW(): array {
    global $conn;

    // Ambil semua data siswa dari database
    $res   = mysqli_query($conn, "SELECT * FROM siswa ORDER BY id_siswa ASC");
    $siswa = mysqli_fetch_all($res, MYSQLI_ASSOC);

    // Ambil bobot dan tipe kriteria
    $res_kr  = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY kode ASC");
    $kriteria = mysqli_fetch_all($res_kr, MYSQLI_ASSOC);

    $fieldMap = [
        'C1' => 'c1_nilai_rapor',
        'C2' => 'c2_tes_iq',
        'C3' => 'c3_potensi_ak',
        'C4' => 'c4_psikotes',
        'C5' => 'c5_prestasi',
    ];
    $fields = array_values($fieldMap);

    // Bangun matriks keputusan
    $matriks = [];
    foreach ($siswa as $s) {
        $row = ['id_siswa' => $s['id_siswa'], 'nama' => $s['nama'], 'kelas' => $s['kelas']];
        foreach ($fields as $f) $row[$f] = (float)$s[$f];
        $matriks[] = $row;
    }

    // Cari MAX dan MIN per kolom kriteria
    $maxVal = [];
    $minVal = [];
    foreach ($fields as $f) {
        $maxVal[$f] = max(array_column($matriks, $f));
        $minVal[$f] = min(array_column($matriks, $f));
    }

    // Buat map tipe (benefit/cost) dan bobot per field
    $tipeMap  = [];
    $bobotMap = [];
    foreach ($kriteria as $k) {
        $f = $fieldMap[$k['kode']] ?? null;
        if (!$f) continue;
        $tipeMap[$f]  = $k['tipe'];
        $bobotMap[$f] = (float)$k['bobot'];
    }

    // Normalisasi matriks
    $normalized = [];
    foreach ($matriks as $row) {
        $normRow = ['id_siswa' => $row['id_siswa'], 'nama' => $row['nama'], 'kelas' => $row['kelas']];
        foreach ($fields as $f) {
            if (($tipeMap[$f] ?? 'benefit') === 'benefit') {
                // Benefit : Rij = Xij / Max(Xij)
                $normRow[$f] = ($maxVal[$f] > 0) ? round($row[$f] / $maxVal[$f], 4) : 0;
            } else {
                // Cost    : Rij = Min(Xij) / Xij
                $normRow[$f] = ($row[$f] > 0) ? round($minVal[$f] / $row[$f], 4) : 0;
            }
        }
        $normalized[] = $normRow;
    }

    // Hitung nilai Vi = Σ (Wj × Rij) --> ranking
    $ranked = [];
    foreach ($normalized as $row) {
        $vi = 0;
        $kontribusi = [];
        foreach ($fields as $f) {
            $wRij          = round(($bobotMap[$f] ?? 0) * $row[$f], 4);
            $kontribusi[$f] = $wRij;
            $vi += $wRij;
        }
        $ranked[] = [
            'id_siswa'   => $row['id_siswa'],
            'nama'       => $row['nama'],
            'kelas'      => $row['kelas'],
            'nilai_vi'   => round($vi, 4),
            'kontribusi' => $kontribusi,
            'normalized' => $row,
        ];
    }

    // Urutkan Vi tertinggi
    usort($ranked, fn($a, $b) => $b['nilai_vi'] <=> $a['nilai_vi']);
    foreach ($ranked as $i => &$r) $r['rank'] = $i + 1;
    unset($r);

    return [
        'matriks'    => $matriks,
        'max_nilai'  => $maxVal,
        'normalized' => $normalized,
        'ranked'     => $ranked,
        'kriteria'   => $kriteria,
    ];
}

// Simpan hasil ranking ke hasil_spk
function simpanHasil(array $ranked): bool {
    global $conn;
    mysqli_query($conn, "TRUNCATE TABLE hasil_spk");
    foreach ($ranked as $r) {
        $status = $r['rank'] <= 10 ? 'LAYAK' : ($r['rank'] <= 20 ? 'MENUNGGU_REVIEW' : 'TIDAK_LAYAK');
        $id     = (int)$r['id_siswa'];
        $vi     = (float)$r['nilai_vi'];
        $rank   = (int)$r['rank'];
        $st     = mysqli_real_escape_string($conn, $status);
        $ok = mysqli_query($conn,
            "INSERT INTO hasil_spk (id_siswa, nilai_vi, rank_final, status)
             VALUES ($id, $vi, $rank, '$st')"
        );
        if (!$ok) return false;
    }
    return true;
}

// Ambil hasil tersimpan
function getHasilTersimpan(): array {
    global $conn;
    $sql = "SELECT h.*, s.nama, s.kelas,
                   s.c1_nilai_rapor, s.c2_tes_iq, s.c3_potensi_ak, s.c4_psikotes, s.c5_prestasi
            FROM hasil_spk h
            JOIN siswa s ON h.id_siswa = s.id_siswa
            ORDER BY h.rank_final ASC";
    $res = mysqli_query($conn, $sql);
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

// Statistik dashboard
function getStatistik(): array {
    global $conn;
    $q = fn($sql) => mysqli_fetch_row(mysqli_query($conn, $sql))[0] ?? 0;
    return [
        'total_siswa' => (int)$q("SELECT COUNT(*) FROM siswa"),
        'total_hasil' => (int)$q("SELECT COUNT(*) FROM hasil_spk"),
        'layak'       => (int)$q("SELECT COUNT(*) FROM hasil_spk WHERE status='LAYAK'"),
        'tidak_layak' => (int)$q("SELECT COUNT(*) FROM hasil_spk WHERE status='TIDAK_LAYAK'"),
        'menunggu'    => (int)$q("SELECT COUNT(*) FROM hasil_spk WHERE status='MENUNGGU_REVIEW'"),
        'avg_vi'      => round((float)$q("SELECT AVG(nilai_vi) FROM hasil_spk"), 4),
        'max_vi'      => round((float)$q("SELECT MAX(nilai_vi) FROM hasil_spk"), 4),
    ];
}

// CRUD Siswa
function getAllSiswa(): array {
    global $conn;
    $res = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama ASC");
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function getSiswaById(int $id) {
    global $conn;
    $res = mysqli_query($conn, "SELECT * FROM siswa WHERE id_siswa = $id LIMIT 1");
    return mysqli_fetch_assoc($res) ?: false;
}

function tambahSiswa(array $d): int {
    global $conn;
    $nama  = mysqli_real_escape_string($conn, $d['nama']);
    $kelas = mysqli_real_escape_string($conn, $d['kelas']);
    mysqli_query($conn,
        "INSERT INTO siswa (nama, kelas, c1_nilai_rapor, c2_tes_iq, c3_potensi_ak, c4_psikotes, c5_prestasi)
         VALUES ('$nama', '$kelas', {$d['c1']}, {$d['c2']}, {$d['c3']}, {$d['c4']}, {$d['c5']})"
    );
    return (int)mysqli_insert_id($conn);
}

function updateSiswa(int $id, array $d): bool {
    global $conn;
    $nama  = mysqli_real_escape_string($conn, $d['nama']);
    $kelas = mysqli_real_escape_string($conn, $d['kelas']);
    return mysqli_query($conn,
        "UPDATE siswa SET nama='$nama', kelas='$kelas',
         c1_nilai_rapor={$d['c1']}, c2_tes_iq={$d['c2']}, c3_potensi_ak={$d['c3']},
         c4_psikotes={$d['c4']}, c5_prestasi={$d['c5']}
         WHERE id_siswa=$id"
    ) !== false;
}

function hapusSiswa(int $id): bool {
    global $conn;
    return mysqli_query($conn, "DELETE FROM siswa WHERE id_siswa = $id") !== false;
}

// CRUD Kriteria
function getAllKriteria(): array {
    global $conn;
    $res = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY kode ASC");
    return mysqli_fetch_all($res, MYSQLI_ASSOC);
}

function updateKriteria(array $list): bool {
    global $conn;
    foreach ($list as $k) {
        $bobot = (float)$k['bobot'];
        $id    = (int)$k['id'];
        if (!mysqli_query($conn, "UPDATE kriteria SET bobot=$bobot WHERE id_kriteria=$id")) {
            return false;
        }
    }
    return true;
}
?>