<?php
include __DIR__ . '/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SPK Kelas Akselerasi | Metode SAW</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>

    :root {
      /* Warna Navy (dark) */
      --navy-900: #0D1B2A;
      --navy-700: #1A2E47;

      /* Warna Biru (aksen utama) */
      --blue-700: #1565C0;
      --blue-600: #1976D2;
      --blue-500: #2196F3;
      --blue-400: #42A5F5;
      --blue-200: #90CAF9;
      --blue-100: #BBDEFB;
      --blue-50:  #E3F2FD;

      /* Warna Abu (netral / teks) */
      --gray-0:  #F8FAFD;
      --gray-1:  #EEF3F9;
      --gray-2:  #DDE5EF;
      --gray-4:  #9BAAC0;
      --gray-6:  #5A6E8A;

      /* Warna Status */
      --green-500: #22C55E;
      --green-100: #DCFCE7;
      --red-500:   #EF4444;
      --red-100:   #FEE2E2;
      --orange-500: #F97316;
      --orange-100: #FFEDD5;
      --gold-100:  #FEF3C7;

      /* Warna Putih */
      --white: #fff;

      /* Shadow */
      --shadow-sm: 0 1px 3px rgba(13, 27, 42, 0.08);
      --shadow-md: 0 4px 12px rgba(13, 27, 42, 0.10);
      --shadow-lg: 0 10px 32px rgba(13, 27, 42, 0.14);
      --shadow-xl: 0 20px 48px rgba(13, 27, 42, 0.20);

      /* Border Radius */
      --radius-sm: 6px;
      --radius-md: 10px;
      --radius-lg: 16px;
      --radius-xl: 24px;

      /* Transisi default */
      --transition: 0.18s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ==== RESET & BASE ==== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--gray-0);
      color: var(--navy-900);
      min-height: 100vh;
      display: flex;
    }

    /* ==== SIDEBAR ==== */
    .sidebar {
      width: 260px;
      min-height: 100vh;
      background: var(--navy-900);
      display: flex;
      flex-direction: column;
      position: fixed;
      left: 0;
      top: 0;
      z-index: 100;
      box-shadow: var(--shadow-xl);
    }

    .sidebar-brand {
      padding: 28px 24px 24px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }

    .sidebar-brand h1 {
      font-size: 20px;
      color: var(--white);
      line-height: 1.2;
    }

    .sidebar-brand h1 span {
      display: block;
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--blue-400);
      margin-bottom: 4px;
    }

    .sidebar-brand p {
      font-size: 11px;
      color: var(--gray-4);
      margin-top: 6px;
    }

    .sidebar-nav {
      flex: 1;
      padding: 8px 12px;
      overflow-y: auto;
    }

    .nav-section {
      margin-bottom: 20px;
    }

    .nav-section-label {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--gray-4);
      padding: 4px 12px 8px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 12px;
      border-radius: var(--radius-md);
      cursor: pointer;
      color: var(--gray-4);
      font-size: 13.5px;
      font-weight: 500;
      transition: var(--transition);
      margin-bottom: 2px;
      user-select: none;
    }

    .nav-item:hover {
      background: rgba(255, 255, 255, 0.06);
      color: var(--white);
    }

    .nav-item.active {
      background: linear-gradient(135deg, var(--blue-700), var(--blue-600));
      color: var(--white);
      box-shadow: 0 4px 12px rgba(21, 101, 192, 0.4);
    }

    .nav-item svg {
      width: 18px;
      height: 18px;
      flex-shrink: 0;
    }

    /* ==== KONTEN UTAMA ==== */
    .main-content {
      margin-left: 260px;
      flex: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Top Bar */
    .topbar {
      background: var(--white);
      border-bottom: 1px solid var(--gray-2);
      padding: 0 32px;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 50;
      box-shadow: var(--shadow-sm);
    }

    .topbar-title {
      font-size: 18px;
      font-weight: 700;
    }

    /* Area Halaman */
    .page-content {
      padding: 28px 32px;
      flex: 1;
    }

    .page {
      display: none;
    }

    .page.active {
      display: block;
    }

    /* ==== TOMBOL (BUTTON) ==== */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 9px 18px;
      border-radius: var(--radius-md);
      border: none;
      cursor: pointer;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      transition: var(--transition);
      white-space: nowrap;
    }

    .btn svg {
      width: 16px;
      height: 16px;
    }

    /* Tombol Biru (aksi utama) */
    .btn-primary {
      background: linear-gradient(135deg, var(--blue-700), var(--blue-500));
      color: var(--white);
      box-shadow: 0 4px 12px rgba(21, 101, 192, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(21, 101, 192, 0.4);
    }

    /* Tombol Sekunder (biru muda) */
    .btn-secondary {
      background: var(--blue-50);
      color: var(--blue-700);
      border: 1px solid var(--blue-100);
    }

    .btn-secondary:hover {
      background: var(--blue-100);
    }

    /* Tombol Hapus (merah) */
    .btn-danger {
      background: var(--red-100);
      color: var(--red-500);
    }

    .btn-danger:hover {
      background: #FECACA;
    }

    /* Tombol ukuran kecil */
    .btn-sm {
      padding: 6px 12px;
      font-size: 12px;
    }

    /* ==== KARTU STATISTIK (Dashboard) ==== */
    .stat-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-bottom: 28px;
    }

    .stat-card {
      background: var(--white);
      border-radius: var(--radius-lg);
      padding: 22px 24px;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--gray-1);
      display: flex;
      align-items: flex-start;
      gap: 16px;
      transition: var(--transition);
    }

    .stat-card:hover {
      box-shadow: var(--shadow-md);
      transform: translateY(-2px);
    }

    .stat-icon {
      width: 48px;
      height: 48px;
      border-radius: var(--radius-md);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .stat-icon svg {
      width: 22px;
      height: 22px;
    }

    .stat-icon.blue   { background: var(--blue-50);  color: var(--blue-600); }
    .stat-icon.green  { background: var(--green-100); color: #16A34A; }
    .stat-icon.gold   { background: var(--gold-100);  color: #D97706; }
    .stat-icon.navy   { background: rgba(13, 27, 42, 0.07); color: var(--navy-700); }

    .stat-body {
      flex: 1;
    }

    .stat-label {
      font-size: 12px;
      color: var(--gray-6);
      font-weight: 500;
      margin-bottom: 4px;
    }

    .stat-value {
      font-size: 28px;
      font-weight: 800;
      line-height: 1;
    }

    .stat-sub {
      font-size: 11px;
      color: var(--gray-4);
      margin-top: 4px;
    }

    /* ==== KARTU UMUM (Card) ==== */
    .card {
      background: var(--white);
      border-radius: var(--radius-lg);
      border: 1px solid var(--gray-1);
      box-shadow: var(--shadow-sm);
      overflow: hidden;
    }

    .card-header {
      padding: 18px 24px;
      border-bottom: 1px solid var(--gray-1);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .card-title {
      font-size: 15px;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .card-title svg {
      width: 18px;
      height: 18px;
      color: var(--blue-600);
    }

    .card-body {
      padding: 24px;
    }

    .card-body.no-pad {
      padding: 0;
    }

    /* ==== TABEL ==== */
    .table-wrap {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
    }

    thead tr {
      background: var(--navy-900);
      color: var(--white);
    }

    thead th {
      padding: 13px 16px;
      text-align: left;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      white-space: nowrap;
    }

    tbody tr {
      border-bottom: 1px solid var(--gray-1);
      transition: background var(--transition);
    }

    tbody tr:hover {
      background: var(--gray-0);
    }

    tbody td {
      padding: 12px 16px;
      font-size: 13px;
    }

    tbody tr:last-child {
      border-bottom: none;
    }

    /* ==== BADGE STATUS & MEDALI RANKING ==== */
    .badge {
      display: inline-flex;
      align-items: center;
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 700;
    }

    .badge-layak    { background: var(--green-100); color: #16A34A; }
    .badge-tidak    { background: var(--red-100);   color: var(--red-500); }
    .badge-menunggu { background: var(--orange-100); color: var(--orange-500); }

    /* Lingkaran medali untuk ranking 1, 2, 3, dan sisanya */
    .medal {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      font-size: 12px;
      font-weight: 800;
    }

    .medal-1 { background: linear-gradient(135deg, #FEF3C7, #FCD34D); color: #92400E; } /* Emas */
    .medal-2 { background: linear-gradient(135deg, #F1F5F9, #CBD5E1); color: #475569; } /* Perak */
    .medal-3 { background: linear-gradient(135deg, #FFEDD5, #FED7AA); color: #9A3412; } /* Perunggu */
    .medal-n { background: var(--blue-50); color: var(--blue-600); }                    /* Lainnya */

    /* ==== HERO BANNER (Banner utama di Dashboard) ==== */
    .hero-banner {
      background: linear-gradient(135deg, var(--navy-900), var(--navy-700) 50%, var(--blue-700));
      border-radius: var(--radius-xl);
      padding: 36px 40px;
      color: var(--white);
      margin-bottom: 28px;
      position: relative;
      overflow: hidden;
    }

    /* Efek lingkaran cahaya di sudut kanan atas */
    .hero-banner::before {
      content: '';
      position: absolute;
      top: -40px;
      right: -40px;
      width: 240px;
      height: 240px;
      background: radial-gradient(circle, rgba(33, 150, 243, 0.2), transparent 70%);
      pointer-events: none;
    }

    .hero-banner h2 {
      font-size: 28px;
      line-height: 1.2;
      margin-bottom: 8px;
    }

    .hero-banner p {
      font-size: 14px;
      color: var(--blue-200);
      max-width: 520px;
      line-height: 1.6;
    }

    /* ==== FORM INPUT ==== */
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    /* Form group yang mengisi seluruh lebar (2 kolom) */
    .form-group.full {
      grid-column: 1 / -1;
    }

    .form-label {
      font-size: 12px;
      font-weight: 700;
      color: var(--navy-700);
    }

    .form-label span {
      color: var(--red-500);
      margin-left: 2px;
    }

    .form-control {
      padding: 10px 14px;
      border: 1.5px solid var(--gray-2);
      border-radius: var(--radius-md);
      font-family: inherit;
      font-size: 13.5px;
      color: var(--navy-900);
      background: var(--white);
      transition: var(--transition);
      outline: none;
    }

    .form-control:focus {
      border-color: var(--blue-500);
      box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.12);
    }

    .form-hint {
      font-size: 11px;
      color: var(--gray-4);
    }

    .form-actions {
      display: flex;
      gap: 10px;
      justify-content: flex-end;
      margin-top: 20px;
      padding-top: 18px;
      border-top: 1px solid var(--gray-1);
    }

    /* ==== MODAL (Dialog/Popup) ==== */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(13, 27, 42, 0.55);
      backdrop-filter: blur(3px);
      z-index: 999;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-overlay.open {
      display: flex;
    }

    .modal {
      background: var(--white);
      border-radius: var(--radius-xl);
      width: 100%;
      max-width: 640px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: var(--shadow-xl);
      animation: modalMuncul 0.2s ease;
    }

    @keyframes modalMuncul {
      from { opacity: 0; transform: scale(0.96) translateY(8px); }
      to   { opacity: 1; transform: scale(1)    translateY(0); }
    }

    .modal-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--gray-1);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .modal-title {
      font-size: 16px;
      font-weight: 700;
    }

    .modal-close {
      width: 32px;
      height: 32px;
      border-radius: var(--radius-sm);
      border: none;
      background: var(--gray-1);
      color: var(--gray-6);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }

    .modal-close:hover {
      background: var(--gray-2);
    }

    .modal-body {
      padding: 24px;
    }

    .modal-footer {
      padding: 16px 24px;
      border-top: 1px solid var(--gray-1);
      display: flex;
      gap: 10px;
      justify-content: flex-end;
    }

    /* ==== PENGATURAN BOBOT KRITERIA ==== */
    .bobot-row {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 14px 0;
      border-bottom: 1px solid var(--gray-1);
    }

    .bobot-row:last-child {
      border-bottom: none;
    }

    .bobot-kode {
      width: 36px;
      height: 36px;
      background: var(--blue-700);
      color: var(--white);
      border-radius: var(--radius-sm);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 13px;
      flex-shrink: 0;
    }

    .bobot-nama {
      flex: 1;
      font-size: 13.5px;
      font-weight: 600;
    }

    .bobot-input {
      width: 90px;
      padding: 8px 12px;
      border: 1.5px solid var(--gray-2);
      border-radius: var(--radius-md);
      font-family: inherit;
      font-size: 13px;
      font-weight: 700;
      text-align: center;
      outline: none;
    }

    .bobot-input:focus {
      border-color: var(--blue-500);
      box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.12);
    }

    .bobot-persen {
      width: 44px;
      text-align: right;
      font-size: 12px;
      color: var(--gray-4);
      font-weight: 600;
    }

    .total-bobot {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      gap: 10px;
      margin-top: 14px;
      padding-top: 14px;
      border-top: 2px solid var(--navy-900);
    }

    .total-value {
      font-size: 20px;
      font-weight: 800;
    }

    .total-valid   { color: var(--green-500); }
    .total-invalid { color: var(--red-500); }

    /* ==== BAR VISUAL NILAI Vi (untuk tabel ranking) ==== */
    .vi-bar-wrap {
      display: flex;
      align-items: center;
      gap: 8px;
      min-width: 140px;
    }

    .vi-bar-track {
      flex: 1;
      height: 6px;
      background: var(--gray-1);
      border-radius: 99px;
      overflow: hidden;
    }

    .vi-bar-fill {
      height: 100%;
      border-radius: 99px;
      background: linear-gradient(90deg, var(--blue-600), var(--blue-400));
      transition: width 0.5s;
    }

    .vi-value {
      font-size: 12px;
      font-weight: 700;
      min-width: 46px;
      text-align: right;
    }

    /* ==== LOADING OVERLAY & NOTIFIKASI TOAST ==== */
    .loading-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(13, 27, 42, 0.6);
      backdrop-filter: blur(4px);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 16px;
    }

    .loading-overlay.show {
      display: flex;
    }

    .spinner {
      width: 48px;
      height: 48px;
      border: 4px solid rgba(255, 255, 255, 0.2);
      border-top-color: var(--white);
      border-radius: 50%;
      animation: putar 0.7s linear infinite;
    }

    @keyframes putar {
      to { transform: rotate(360deg); }
    }

    .loading-text {
      color: var(--white);
      font-size: 14px;
      font-weight: 600;
    }

    .toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: var(--navy-900);
      color: var(--white);
      padding: 14px 20px;
      border-radius: var(--radius-md);
      font-size: 13.5px;
      font-weight: 500;
      box-shadow: var(--shadow-lg);
      z-index: 3000;
      display: flex;
      align-items: center;
      gap: 10px;
      transform: translateY(80px);
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      max-width: 360px;
    }

    .toast.show    { transform: translateY(0); opacity: 1; }
    .toast.success { border-left: 4px solid var(--green-500); }
    .toast.error   { border-left: 4px solid var(--red-500); }
    .toast.info    { border-left: 4px solid var(--blue-400); }

    /* ==== NILAI NORMALISASI (tampilan di tabel SAW) ==== */
    .norm-value {
      font-size: 12px;
      font-weight: 600;
      padding: 3px 8px;
      border-radius: 4px;
      background: var(--blue-50);
      color: var(--blue-700);
      display: inline-block;
    }

    .norm-value.max-val {
      background: var(--green-100);
      color: #16A34A;
    }

    /* ==== KOTAK PENCARIAN (Search) ==== */
    .search-wrap {
      position: relative;
      max-width: 260px;
    }

    .search-wrap svg {
      position: absolute;
      left: 11px;
      top: 50%;
      transform: translateY(-50%);
      width: 15px;
      height: 15px;
      color: var(--gray-4);
    }

    .search-input {
      width: 100%;
      padding: 9px 12px 9px 36px;
      border: 1.5px solid var(--gray-2);
      border-radius: var(--radius-md);
      font-family: inherit;
      font-size: 13px;
      outline: none;
      transition: var(--transition);
    }

    .search-input:focus {
      border-color: var(--blue-500);
      box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.1);
    }

    /* ==== EMPTY STATE (saat data kosong) ==== */
    .empty-state {
      text-align: center;
      padding: 52px 24px;
    }

    .empty-state svg {
      width: 48px;
      height: 48px;
      color: var(--gray-2);
      margin-bottom: 14px;
    }

    .empty-state h3 {
      font-size: 16px;
      font-weight: 700;
      color: var(--gray-6);
      margin-bottom: 6px;
    }

    .empty-state p {
      font-size: 13px;
      color: var(--gray-4);
    }

    /* ==== LANGKAH-LANGKAH SAW (Step Indicator) ==== */
    .saw-steps {
      display: flex;
      align-items: center;
      margin-bottom: 24px;
    }

    .saw-step {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      position: relative;
    }

    /* Garis penghubung antar langkah */
    .saw-step:not(:last-child)::after {
      content: '';
      position: absolute;
      top: 18px;
      left: 50%;
      right: -50%;
      height: 2px;
      background: var(--gray-2);
      z-index: 0;
    }

    /* Garis biru saat langkah sudah selesai */
    .saw-step.done:not(:last-child)::after {
      background: var(--blue-500);
    }

    .step-circle {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: var(--gray-1);
      border: 2px solid var(--gray-2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: 800;
      color: var(--gray-4);
      position: relative;
      z-index: 1;
      transition: var(--transition);
    }

    /* Lingkaran biru saat langkah sudah selesai */
    .saw-step.done .step-circle {
      background: var(--blue-600);
      border-color: var(--blue-600);
      color: var(--white);
    }

    .step-label {
      font-size: 10.5px;
      font-weight: 600;
      color: var(--gray-4);
      margin-top: 6px;
      text-align: center;
    }

    .saw-step.done .step-label {
      color: var(--blue-600);
    }

    /* ==== LAYOUT DUA KOLOM ==== */
    .two-cols {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 24px;
    }

    /* ==== PODIUM TOP 3 SISWA ==== */
    .podium-wrap {
      display: flex;
      align-items: flex-end;
      justify-content: center;
      gap: 12px;
      padding: 20px 0 0;
    }

    .podium-item {
      flex: 1;
      max-width: 160px;
      text-align: center;
    }

    .podium-avatar {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      margin: 0 auto 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      font-weight: 700;
      color: var(--white);
    }

    .podium-avatar.gold   { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .podium-avatar.silver { background: linear-gradient(135deg, #94A3B8, #64748B); }
    .podium-avatar.bronze { background: linear-gradient(135deg, #F97316, #EA580C); }

    .podium-name  { font-size: 12px; font-weight: 700; margin-bottom: 3px; line-height: 1.3; }
    .podium-score { font-size: 11px; color: var(--gray-4); margin-bottom: 8px; }

    .podium-bar {
      border-radius: 6px 6px 0 0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--white);
      font-weight: 800;
      font-size: 18px;
    }

    .podium-bar.gold   { background: linear-gradient(180deg, #FCD34D, #F59E0B); height: 80px; }
    .podium-bar.silver { background: linear-gradient(180deg, #CBD5E1, #94A3B8); height: 56px; }
    .podium-bar.bronze { background: linear-gradient(180deg, #FED7AA, #F97316); height: 44px; }

    /* ==== RESPONSIVE (Layar Kecil) ==== */
    @media (max-width: 1200px) {
      .stat-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
      .sidebar      { transform: translateX(-260px); }
      .main-content { margin-left: 0; }
      .stat-grid    { grid-template-columns: 1fr 1fr; }
      .form-grid    { grid-template-columns: 1fr; }
      .page-content { padding: 16px; }
    }

  </style>
</head>
<body>

<!-- ==== SIDEBAR — Navigasi kiri ==== -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <h1>
      <span>SPK</span>
      Kelas Akselerasi
    </h1>
    <p>Metode Simple Additive Weighting</p>
  </div>

  <nav class="sidebar-nav">

    <!-- Menu Utama -->
    <div class="nav-section">
      <div class="nav-section-label">Menu Utama</div>

      <?php
      $menuUtama = [
        [
          'id'    => 'dashboard',
          'ikon'  => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
          'label' => 'Dashboard',
        ],
        [
          'id'    => 'data-siswa',
          'ikon'  => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
          'label' => 'Data Siswa',
        ],
        [
          'id'    => 'kriteria',
          'ikon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
          'label' => 'Kriteria & Bobot',
        ],
      ];

      foreach ($menuUtama as $i => $menu) :
        $kelasAktif = ($i === 0) ? 'active' : '';
      ?>
      <div class="nav-item <?= $kelasAktif ?>" onclick="showPage('<?= $menu['id'] ?>', this)">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $menu['ikon'] ?>"/>
        </svg>
        <?= $menu['label'] ?>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Menu Perhitungan -->
    <div class="nav-section">
      <div class="nav-section-label">Perhitungan</div>

      <div class="nav-item" onclick="showPage('perhitungan', this)">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        Proses SAW
      </div>

      <div class="nav-item" onclick="showPage('hasil', this)">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        Hasil Ranking
      </div>
      
      <div class="nav-item" onclick="showPage('evaluasi', this)">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Evaluasi SPK
      </div>

      <div class="nav-item" onclick="showPage('hybrid', this)">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
        Hybrid SAW + ML
      </div>

    </div>

  </nav>
</aside>


<!-- ==== KONTEN UTAMA ===== -->
<div class="main-content">

  <!-- Top Bar -->
  <div class="topbar">
    <div class="topbar-title" id="topbar-title">Dashboard</div>
    <div>
      <button class="btn btn-primary" onclick="showPage('perhitungan', null); hitungSAW()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Hitung SAW
      </button>
    </div>
  </div>

  <div class="page-content">

    <!-- ==== HALAMAN: DASHBOARD ==== -->
    <div class="page active" id="page-dashboard">

      <!-- Banner Sambutan -->
      <div class="hero-banner">
        <h2>Sistem Pendukung Keputusan<br>Kelas Akselerasi</h2>
        <p>Seleksi siswa menggunakan metode Simple Additive Weighting (SAW) berdasarkan 5 kriteria: Nilai Rapor, Tes IQ, Potensi Akademik, Psikotes, dan Prestasi.</p>
      </div>

      <!-- Kartu Statistik (datanya diisi via JavaScript) -->
      <div class="stat-grid">
        <?php
        $kartuStatistik = [
          [
            'warna' => 'blue',
            'ikon'  => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
            'id'    => 'stat-total-siswa',
            'label' => 'Total Siswa',
            'sub'   => 'Kandidat program akselerasi',
          ],
          [
            'warna' => 'green',
            'ikon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            'id'    => 'stat-layak',
            'label' => 'Dinyatakan LAYAK',
            'sub'   => 'Masuk program akselerasi',
          ],
          [
            'warna' => 'gold',
            'ikon'  => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z',
            'id'    => 'stat-max-vi',
            'label' => 'Skor Vi Tertinggi',
            'sub'   => 'Nilai preferensi terbaik',
          ],
          [
            'warna' => 'navy',
            'ikon'  => 'M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z',
            'id'    => 'stat-avg-vi',
            'label' => 'Rata-Rata Vi',
            'sub'   => 'Skor preferensi rata-rata',
          ],
        ];

        foreach ($kartuStatistik as $kartu) :
        ?>
        <div class="stat-card">
          <div class="stat-icon <?= $kartu['warna'] ?>">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $kartu['ikon'] ?>"/>
            </svg>
          </div>
          <div class="stat-body">
            <div class="stat-label"><?= $kartu['label'] ?></div>
            <div class="stat-value" id="<?= $kartu['id'] ?>">-</div>
            <div class="stat-sub"><?= $kartu['sub'] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Dua kolom: Podium Top 3 & Ringkasan Bobot -->
      <div class="two-cols">

        <!-- Podium 3 Besar -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
              </svg>
              Top 3 Siswa Terbaik
            </div>
          </div>
          <div class="card-body" id="podium-wrap">
            <div class="empty-state">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <h3>Belum ada data</h3>
              <p>Jalankan perhitungan SAW terlebih dahulu</p>
            </div>
          </div>
        </div>

        <!-- Ringkasan Bobot Kriteria -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
              </svg>
              Bobot Kriteria SAW
            </div>
          </div>
          <div class="card-body" id="kriteria-summary">
            <div style="font-size:13px; color:var(--gray-4);">Memuat...</div>
          </div>
        </div>

      </div>
    </div>


    <!-- ==== HALAMAN: DATA SISWA ==== -->
    <div class="page" id="page-data-siswa">
      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            Daftar Data Siswa
          </div>
          <div style="display:flex; gap:10px; align-items:center;">
            <div class="search-wrap">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input class="search-input" type="text" placeholder="Cari nama siswa..." oninput="filterSiswa(this.value)">
            </div>
            <button class="btn btn-primary" onclick="openModalTambah()">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              Tambah Siswa
            </button>
          </div>
        </div>
        <div class="card-body no-pad">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Siswa</th>
                  <th>Kelas</th>
                  <th>C1 Nilai Rapor</th>
                  <th>C2 Tes IQ</th>
                  <th>C3 Pot. Akademik</th>
                  <th>C4 Psikotes</th>
                  <th>C5 Prestasi</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody id="tbody-siswa">
                <tr>
                  <td colspan="9">
                    <div class="empty-state">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                      </svg>
                      <h3>Memuat data...</h3>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div><!-- end page-data-siswa -->


    <!-- ==== HALAMAN: KRITERIA & BOBOT ==== -->
    <div class="page" id="page-kriteria">
      <div style="display:grid; grid-template-columns:1fr 420px; gap:20px; align-items:start;">

        <!-- Form Pengaturan Bobot -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
              </svg>
              Pengaturan Bobot Kriteria
            </div>
          </div>
          <div class="card-body">
            <p style="font-size:13px; color:var(--gray-6); margin-bottom:18px; line-height:1.6;">
              Total bobot semua kriteria harus sama dengan <strong>1.00 (100%)</strong>.
              Semakin besar bobot, semakin penting kriteria tersebut.
            </p>
            <div id="bobot-list"></div>
            <div class="total-bobot">
              <span style="font-size:13px; font-weight:700;">Total Bobot :</span>
              <span class="total-value" id="total-bobot-display">0.0000</span>
            </div>
            <div class="form-actions">
              <button class="btn btn-secondary" onclick="loadKriteria()">Reset</button>
              <button class="btn btn-primary" onclick="simpanBobot()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Simpan Bobot
              </button>
            </div>
          </div>
        </div>

        <!-- Keterangan tiap kriteria -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">Keterangan Kriteria</div>
          </div>
          <div class="card-body">
            <div id="keterangan-kriteria" style="font-size:13px; color:var(--gray-6); line-height:1.7;"></div>
          </div>
        </div>

      </div>
    </div>


    <!-- ==== HALAMAN: PROSES SAW ==== -->
    <div class="page" id="page-perhitungan">

      <!-- Panel Tombol dan Step Indicator -->
      <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
          <div class="card-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            Proses Perhitungan SAW
          </div>
          <button class="btn btn-primary" onclick="hitungSAW()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
            </svg>
            Jalankan SAW
          </button>
        </div>
        <div class="card-body">

          <!-- Indikator 6 langkah SAW -->
          <div class="saw-steps">
            <?php
            $langkahSAW = [
              'Matriks Keputusan',
              'Nilai Maksimum',
              'Normalisasi',
              'Matriks Berbobot',
              'Nilai Vi',
              'Perangkingan',
            ];

            foreach ($langkahSAW as $nomor => $labelLangkah) :
            ?>
            <div class="saw-step" id="step-<?= $nomor + 1 ?>">
              <div class="step-circle"><?= $nomor + 1 ?></div>
              <div class="step-label"><?= $labelLangkah ?></div>
            </div>
            <?php endforeach; ?>
          </div>

          <div id="saw-info" style="font-size:13.5px; color:var(--gray-6); text-align:center; padding:12px 0;">
            Klik tombol <strong>Jalankan SAW</strong> untuk memulai proses perhitungan.
          </div>

        </div>
      </div>

      <!-- Tabel hasil SAW — muncul setelah dihitung -->
      <?php
      $tabelSAW = [
        [
          'id_card'  => 'card-matriks',
          'id_tabel' => 'tbl-matriks',
          'judul'    => 'Langkah 1 &amp; 2 : Matriks Keputusan &amp; Nilai Maksimum',
        ],
        [
          'id_card'  => 'card-norm',
          'id_tabel' => 'tbl-norm',
          'judul'    => 'Langkah 3 : Matriks Normalisasi (Rij = Xij / Max)',
        ],
        [
          'id_card'  => 'card-vi',
          'id_tabel' => 'tbl-vi',
          'judul'    => 'Langkah 4, 5 &amp; 6 : Nilai Vi = &Sigma; (Wj &times; Rij) &amp; Ranking',
        ],
      ];

      foreach ($tabelSAW as $tabel) :
      ?>
      <div class="card" id="<?= $tabel['id_card'] ?>" style="display:none; margin-bottom:20px;">
        <div class="card-header">
          <div class="card-title"><?= $tabel['judul'] ?></div>
        </div>
        <div class="card-body no-pad">
          <div class="table-wrap">
            <table id="<?= $tabel['id_tabel'] ?>">
              <thead></thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

    </div>


    <!-- ==== HALAMAN: HASIL RANKING ==== -->
    <div class="page" id="page-hasil">
      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            Hasil Ranking Akhir
          </div>
          <div style="display:flex; gap:8px; align-items:center;">
            <div class="search-wrap">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input class="search-input" type="text" placeholder="Cari siswa..." oninput="filterHasil(this.value)">
            </div>
            <button class="btn btn-secondary btn-sm" onclick="cetakHasil()">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
              </svg>
              Cetak Laporan
            </button>
            <button class="btn btn-primary btn-sm" onclick="hitungSAW(); showPage('perhitungan', null)">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
              </svg>
              Hitung Ulang
            </button>
          </div>
        </div>
        <div class="card-body no-pad">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Rank</th>
                  <th>Nama Siswa</th>
                  <th>Kelas</th>
                  <th>C1 Rapor</th>
                  <th>C2 IQ</th>
                  <th>C3 Pot. Ak.</th>
                  <th>C4 Psikotes</th>
                  <th>C5 Prestasi</th>
                  <th>Vi Score</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="tbody-hasil">
                <tr>
                  <td colspan="10">
                    <div class="empty-state">
                      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                      </svg>
                      <h3>Belum ada hasil</h3>
                      <p>Jalankan perhitungan SAW terlebih dahulu</p>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- ==== HALAMAN: EVALUASI SPK ==== -->
<div class="page" id="page-evaluasi">
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <div class="card-title">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Evaluasi Kinerja SPK
      </div>
      <button class="btn btn-primary" onclick="jalankanEvaluasi()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
        </svg>
        Jalankan Evaluasi
      </button>
    </div>
    <div class="card-body">
      <p style="font-size:13.5px; color:var(--gray-6); line-height:1.7; margin-bottom:20px;">
        Evaluasi kinerja SPK dilakukan dengan membandingkan hasil ranking sistem terhadap 
        penilaian pakar menggunakan <strong>Korelasi Spearman</strong>, <strong>Akurasi Top-1</strong>, 
        dan <strong>Akurasi Top-3</strong>.
      </p>

      <!-- Kartu 3 Metrik -->
      <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px;">

        <div class="stat-card" style="flex-direction:column; align-items:flex-start;">
          <div style="font-size:12px; font-weight:700; color:var(--gray-6); margin-bottom:8px;">
            Spearman Correlation (rs)
          </div>
          <div class="stat-value" id="eval-rs" style="font-size:32px; color:var(--blue-700);">-</div>
          <div style="font-size:11px; color:var(--gray-4); margin-top:4px;">Threshold minimum: rs ≥ 0.70</div>
          <div id="eval-rs-status" style="margin-top:8px;"></div>
        </div>

        <div class="stat-card" style="flex-direction:column; align-items:flex-start;">
          <div style="font-size:12px; font-weight:700; color:var(--gray-6); margin-bottom:8px;">
            Akurasi Top-1
          </div>
          <div class="stat-value" id="eval-top1" style="font-size:32px; color:var(--blue-700);">-</div>
          <div style="font-size:11px; color:var(--gray-4); margin-top:4px;">Pilihan #1 SPK = pilihan pakar</div>
          <div id="eval-top1-status" style="margin-top:8px;"></div>
        </div>

        <div class="stat-card" style="flex-direction:column; align-items:flex-start;">
          <div style="font-size:12px; font-weight:700; color:var(--gray-6); margin-bottom:8px;">
            Akurasi Top-3
          </div>
          <div class="stat-value" id="eval-top3" style="font-size:32px; color:var(--blue-700);">-</div>
          <div style="font-size:11px; color:var(--gray-4); margin-top:4px;">3 besar SPK sesuai penilaian pakar</div>
          <div id="eval-top3-status" style="margin-top:8px;"></div>
        </div>

      </div>

      <!-- Tabel perbandingan ranking -->
      <div id="eval-tabel-wrap" style="display:none;">
        <h3 style="font-size:14px; font-weight:700; margin-bottom:12px;">
          Perbandingan Ranking SPK vs. Pakar
        </h3>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Rank SPK</th>
                <th>Rank Pakar</th>
                <th>d (Selisih)</th>
                <th>d²</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody id="eval-tbody"></tbody>
          </table>
        </div>

        <div id="eval-kesimpulan" style="margin-top:20px; padding:16px; border-radius:10px; background:var(--blue-50); border-left:4px solid var(--blue-500);">
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ==== HALAMAN: HYBRID SAW + ML ==== -->
<div class="page" id="page-hybrid">
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <div class="card-title">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
        Ranking Hybrid SAW + ML
      </div>
      <button class="btn btn-primary" onclick="loadHybrid()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Hitung Hybrid
      </button>
    </div>
    <div class="card-body">

      <!-- Info rumus hybrid -->
      <div style="background:var(--blue-50); border-left:4px solid var(--blue-500); padding:16px 20px; border-radius:10px; margin-bottom:24px;">
        <div style="font-size:12px; font-weight:700; color:var(--blue-600); margin-bottom:6px; letter-spacing:0.5px; text-transform:uppercase;">
          Rumus Skor Hybrid
        </div>
        <div style="font-size:17px; font-weight:800; color:var(--navy-900); margin-bottom:6px;">
          Skor Hybrid = (70% × Vi SAW) + (30% × Probabilitas ML)
        </div>
        <div style="font-size:12px; color:var(--gray-6);">
          SAW = rule-based (bobot kriteria manual) &nbsp;|&nbsp;
          ML = data-driven (Random Forest Classifier)
        </div>
      </div>

      <!-- Kartu statistik hybrid -->
      <div style="display:grid; grid-template-columns:repeat(4,1fr);
      gap:16px; margin-bottom:24px;">

        <div class="stat-card" style="flex-direction:column; align-items:flex-start;">
          <div class="stat-label">Total Siswa</div>
          <div class="stat-value" id="h-total" style="color:var(--blue-700);">-</div>
          <div class="stat-sub">Data dievaluasi</div>
        </div>

        <div class="stat-card" style="flex-direction:column; align-items:flex-start;">
          <div class="stat-label">Layak (Hybrid)</div>
          <div class="stat-value" id="h-layak" style="color:var(--green-500);">-</div>
          <div class="stat-sub">Rank hybrid 1-10</div>
        </div>

        <div class="stat-card" style="flex-direction:column; align-items:flex-start;">
          <div class="stat-label">Konsistensi SAW vs Hybrid</div>
          <div class="stat-value" id="h-konsistensi" style="color:var(--blue-700);">-</div>
          <div class="stat-sub">Kemiripan ranking</div>
        </div>

        <div class="stat-card" style="flex-direction:column; align-items:flex-start;">
          <div class="stat-label">Kontribusi ML</div>
          <div class="stat-value" style="color:var(--orange-500);">30%</div>
          <div class="stat-sub">Random Forest</div>
        </div>

      </div>

      <!-- Tabel ranking hybrid -->
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Rank Hybrid</th>
              <th>Nama Siswa</th>
              <th>Kelas</th>
              <th>Vi SAW</th>
              <th>Rank SAW</th>
              <th>Prediksi ML</th>
              <th>Proba ML</th>
              <th>Skor Hybrid</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="tbody-hybrid">
            <tr>
              <td colspan="9">
                <div class="empty-state">
                  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                  </svg>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

</div>


<!-- ==== MODAL: TAMBAH / EDIT SISWA ==== -->
<div class="modal-overlay" id="modal-siswa">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="modal-siswa-title">Tambah Data Siswa</div>
      <button class="modal-close" onclick="closeModal('modal-siswa')">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="form-id-siswa">

      <div class="form-grid">

        <!-- Nama Siswa -->
        <div class="form-group full">
          <label class="form-label">Nama Lengkap Siswa <span>*</span></label>
          <input class="form-control" id="form-nama" type="text" placeholder="Masukkan nama lengkap">
        </div>

        <!-- Kelas -->
        <div class="form-group">
          <label class="form-label">Kelas <span>*</span></label>
          <select class="form-control" id="form-kelas">
            <option value="">Pilih Kelas</option>
            <?php
            $daftarKelas = ['XII IPA 1', 'XII IPA 2', 'XII IPA 3', 'XII IPS 1', 'XII IPS 2'];
            foreach ($daftarKelas as $kelas) :
            ?>
            <option><?= $kelas ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Input C1, C2, C3 -->
        <?php
        $fieldNumerik = [
          ['id' => 'form-c1', 'label' => 'C1 - Nilai Rata-Rata Rapor', 'step' => '0.01', 'min' => '0',  'max' => '100', 'placeholder' => 'Contoh: 88.5', 'hint' => 'Range: 0 - 100'],
          ['id' => 'form-c2', 'label' => 'C2 - Hasil Tes IQ',          'step' => '0.01', 'min' => '0',  'max' => '200', 'placeholder' => 'Contoh: 125',  'hint' => 'Skor IQ standar'],
          ['id' => 'form-c3', 'label' => 'C3 - Tes Potensi Akademik',  'step' => '0.01', 'min' => '0',  'max' => '100', 'placeholder' => 'Contoh: 87',   'hint' => 'Range: 0 - 100'],
        ];

        foreach ($fieldNumerik as $field) :
        ?>
        <div class="form-group">
          <label class="form-label"><?= $field['label'] ?> <span>*</span></label>
          <input
            class="form-control"
            id="<?= $field['id'] ?>"
            type="number"
            step="<?= $field['step'] ?>"
            min="<?= $field['min'] ?>"
            max="<?= $field['max'] ?>"
            placeholder="<?= $field['placeholder'] ?>"
          >
          <span class="form-hint"><?= $field['hint'] ?></span>
        </div>
        <?php endforeach; ?>

        <!-- C4 Psikotes (dropdown skor 1-4) -->
        <div class="form-group">
          <label class="form-label">C4 - Psikotes (Skor 1-4) <span>*</span></label>
          <select class="form-control" id="form-c4">
            <option value="">Pilih Skor</option>
            <?php
            $skorPsikotes = [1 => 'Kurang', 2 => 'Cukup', 3 => 'Baik', 4 => 'Sangat Baik'];
            foreach ($skorPsikotes as $nilai => $keterangan) :
            ?>
            <option value="<?= $nilai ?>"><?= $nilai ?> - <?= $keterangan ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- C5 Prestasi (dropdown skor 1-5) -->
        <div class="form-group">
          <label class="form-label">C5 - Prestasi (Skor 1-5) <span>*</span></label>
          <select class="form-control" id="form-c5">
            <option value="">Pilih Skor</option>
            <?php
            $skorPrestasi = [
              1 => 'Tidak ada prestasi',
              2 => 'Tingkat sekolah',
              3 => 'Tingkat kota',
              4 => 'Tingkat provinsi',
              5 => 'Tingkat nasional',
            ];
            foreach ($skorPrestasi as $nilai => $keterangan) :
            ?>
            <option value="<?= $nilai ?>"><?= $nilai ?> - <?= $keterangan ?></option>
            <?php endforeach; ?>
          </select>
        </div>

      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-siswa')">Batal</button>
      <button class="btn btn-primary" onclick="submitSiswa()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="15" height="15">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Simpan Data
      </button>
    </div>
  </div>
</div>

<!-- Loading Overlay (muncul saat request sedang berjalan) -->
<div class="loading-overlay" id="loading">
  <div class="spinner"></div>
  <div class="loading-text" id="loading-text">Memproses...</div>
</div>

<!-- Toast Notifikasi (pojok bawah kanan) -->
<div class="toast" id="toast"></div>

<script>

// VARIABEL GLOBAL
let semuaDataSiswa  = [];  // Cache data siswa dari server
let semuaDataHasil  = [];  // Cache data hasil ranking
let dataKriteria    = [];  // Cache data kriteria & bobot
let hasilSAWTerakhir = null; // Hasil perhitungan SAW terakhir

// Peta nama halaman untuk judul topbar
const namaTiapHalaman = {
  'dashboard'    : 'Dashboard',
  'data-siswa'   : 'Data Siswa',
  'kriteria'     : 'Kriteria & Bobot',
  'perhitungan'  : 'Proses Perhitungan SAW',
  'hasil'        : 'Hasil Ranking',
  'evaluasi'     : 'Evaluasi SPK',
  'hybrid'       : 'Ranking Hybrid SAW + ML',
};

// Nama field database yang sesuai dengan urutan kriteria C1-C5
const namaFieldKriteria = [
  'c1_nilai_rapor',
  'c2_tes_iq',
  'c3_potensi_ak',
  'c4_psikotes',
  'c5_prestasi',
];

// Label kolom untuk header tabel
const labelKolom = [
  'C1 Nilai Rapor',
  'C2 Tes IQ',
  'C3 Pot. Akademik',
  'C4 Psikotes',
  'C5 Prestasi',
];

// Shortcut: ambil elemen HTML berdasarkan id
const elId = id => document.getElementById(id);

// NAVIGASI HALAMAN
function showPage(idHalaman, navYangDiklik) {
  // Sembunyikan semua halaman
  document.querySelectorAll('.page').forEach(halaman => halaman.classList.remove('active'));

  // Tampilkan halaman yang dipilih
  elId('page-' + idHalaman).classList.add('active');

  // Update highlight menu sidebar
  document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
  if (navYangDiklik) {
    navYangDiklik.classList.add('active');
  } else {
    // Cari nav-item yang sesuai secara otomatis
    document.querySelectorAll('.nav-item').forEach(item => {
      if (item.getAttribute('onclick')?.includes(idHalaman)) {
        item.classList.add('active');
      }
    });
  }

  // Update judul di topbar
  elId('topbar-title').textContent = namaTiapHalaman[idHalaman] || idHalaman;

  // Load data sesuai halaman yang dibuka
  if (idHalaman === 'data-siswa') loadSiswa();
  if (idHalaman === 'kriteria')   loadKriteria();
  if (idHalaman === 'hasil')      loadHasil();
}

// HELPER: REQUEST KE SERVER (hitung_saw.php)
async function kirimKeServer(action, body = null) {
  const url = `hitung_saw.php?action=${action}`;

  const opsiRequest = { method: 'GET' };

  if (body) {
    opsiRequest.method = 'POST';
    if (body instanceof FormData) {
      opsiRequest.body = body;
    } else {
      opsiRequest.headers = { 'Content-Type': 'application/json' };
      opsiRequest.body = JSON.stringify(body);
    }
  }

  const response = await fetch(url, opsiRequest);
  return response.json();
}

// Alias pendek agar kode di bawah tetap ringkas
const api = kirimKeServer;


// HELPER: UI (Loading, Toast, Modal)
function tampilkanLoading(pesan = 'Memproses...') {
  elId('loading-text').textContent = pesan;
  elId('loading').classList.add('show');
}

function sembunyikanLoading() {
  elId('loading').classList.remove('show');
}

function tampilkanToast(pesan, tipe = 'info') {
  const toast = elId('toast');
  toast.textContent = pesan;
  toast.className = `toast ${tipe} show`;
  setTimeout(() => toast.classList.remove('show'), 3500);
}

function tutupModal(idModal) {
  elId(idModal).classList.remove('open');
}

/* Tunggu beberapa milidetik (untuk animasi) */
function tunggu(ms) {
  return new Promise(selesai => setTimeout(selesai, ms));
}

/* Ambil inisial nama: "Budi Santoso" → "BS" */
function ambilInisial(namaLengkap) {
  return namaLengkap.split(' ').slice(0, 2).map(kata => kata[0]).join('').toUpperCase();
}

/* Tentukan kelas CSS medali berdasarkan nomor ranking */
function kelasmedal(rank) {
  if (rank === 1) return 'medal-1';
  if (rank === 2) return 'medal-2';
  if (rank === 3) return 'medal-3';
  return 'medal-n';
}

/* Buat HTML bar visual untuk nilai Vi */
function buatViBar(nilaiVi) {
  const persen = (nilaiVi * 100).toFixed(1);
  return `
    <div class="vi-bar-wrap">
      <div class="vi-bar-track">
        <div class="vi-bar-fill" style="width:${persen}%"></div>
      </div>
      <span class="vi-value">${nilaiVi.toFixed(4)}</span>
    </div>`;
}

/* Buat HTML badge status berdasarkan ranking */
function buatBadgeStatus(rank) {
  if (rank <= 10) return '<span class="badge badge-layak">LAYAK</span>';
  if (rank <= 20) return '<span class="badge badge-menunggu">MENUNGGU</span>';
  return '<span class="badge badge-tidak">TIDAK LAYAK</span>';
}

// Tutup modal saat klik di luar area modal
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', function(event) {
    if (event.target === this) {
      this.classList.remove('open');
    }
  });
});

// DASHBOARD
async function loadDashboard() {
  try {
    // Ambil 3 data sekaligus secara paralel
    const [resStatistik, resKriteria, resHasil] = await Promise.all([
      api('get_statistik'),
      api('get_kriteria'),
      api('get_hasil'),
    ]);

    // Isi kartu statistik
    if (resStatistik.success) {
      const s = resStatistik.data;
      elId('stat-total-siswa').textContent = s.total_siswa;
      elId('stat-layak').textContent       = s.total_hasil > 0 ? s.layak : '-';
      elId('stat-max-vi').textContent      = s.max_vi > 0 ? s.max_vi.toFixed(4) : '-';
      elId('stat-avg-vi').textContent      = s.avg_vi > 0 ? s.avg_vi.toFixed(4) : '-';
    }

    // Tampilkan ringkasan bobot kriteria
    if (resKriteria.success) {
      tampilkanRingkasanKriteria(resKriteria.data);
    }

    // Tampilkan podium 3 besar
    if (resHasil.success && resHasil.data.length > 0) {
      tampilkanPodium(resHasil.data.slice(0, 3));
    }

  } catch (error) {
    console.error('Gagal load dashboard:', error);
  }
}

/* Render ringkasan bobot kriteria di sidebar dashboard */
function tampilkanRingkasanKriteria(listKriteria) {
  elId('kriteria-summary').innerHTML = listKriteria.map(k => `
    <div style="display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px solid var(--gray-1);">
      <div style="width:34px; height:34px; border-radius:8px; background:var(--blue-700); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:12px; flex-shrink:0;">
        ${k.kode}
      </div>
      <div style="flex:1">
        <div style="font-size:13px; font-weight:600;">${k.nama_kriteria}</div>
        <div style="font-size:11px; color:var(--gray-4);">${k.tipe.toUpperCase()}</div>
      </div>
      <div style="text-align:right">
        <div style="font-size:15px; font-weight:800;">${(parseFloat(k.bobot) * 100).toFixed(0)}%</div>
        <div style="font-size:10px; color:var(--gray-4);">bobot</div>
      </div>
    </div>
  `).join('');
}

/* Render podium 3 besar di dashboard */
function tampilkanPodium(tiga) {
  // Urutan tampil: Silver (kiri), Gold (tengah), Bronze (kanan)
  const urutanPodium = [];
  if (tiga[1]) urutanPodium.push({ ...tiga[1], warna: 'silver' });
  if (tiga[0]) urutanPodium.push({ ...tiga[0], warna: 'gold'   });
  if (tiga[2]) urutanPodium.push({ ...tiga[2], warna: 'bronze' });

  elId('podium-wrap').innerHTML = `
    <div class="podium-wrap">
      ${urutanPodium.map(siswa => `
        <div class="podium-item">
          <div class="podium-avatar ${siswa.warna}">${ambilInisial(siswa.nama)}</div>
          <div class="podium-name">${siswa.nama.split(' ').slice(0, 2).join(' ')}</div>
          <div class="podium-score">Vi = ${parseFloat(siswa.nilai_vi).toFixed(4)}</div>
          <div class="podium-bar ${siswa.warna}">${siswa.rank_final}</div>
        </div>
      `).join('')}
    </div>`;
}

// DATA SISWA
/* Ambil semua data siswa dari server dan tampilkan di tabel */
async function loadSiswa() {
  const res = await api('get_semua_siswa');
  if (!res.success) return;
  semuaDataSiswa = res.data;
  tampilkanTabelSiswa(semuaDataSiswa);
}

/* Filter tabel siswa berdasarkan teks pencarian */
function filterSiswa(kataPencarian) {
  const q = kataPencarian.toLowerCase();
  const hasilFilter = semuaDataSiswa.filter(s =>
    s.nama.toLowerCase().includes(q) || s.kelas.toLowerCase().includes(q)
  );
  tampilkanTabelSiswa(hasilFilter);
}

/* Render baris-baris tabel data siswa */
function tampilkanTabelSiswa(dataSiswa) {
  if (!dataSiswa.length) {
    elId('tbody-siswa').innerHTML = `
      <tr><td colspan="9">
        <div class="empty-state">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
          </svg>
          <h3>Tidak ada data siswa</h3>
        </div>
      </td></tr>`;
    return;
  }

  elId('tbody-siswa').innerHTML = dataSiswa.map((siswa, index) => `
    <tr>
      <td style="font-weight:700; color:var(--blue-600);">${index + 1}</td>
      <td><strong>${siswa.nama}</strong></td>
      <td><span class="badge" style="background:var(--blue-50); color:var(--blue-700);">${siswa.kelas}</span></td>
      <td>${parseFloat(siswa.c1_nilai_rapor).toFixed(1)}</td>
      <td>${parseFloat(siswa.c2_tes_iq).toFixed(0)}</td>
      <td>${parseFloat(siswa.c3_potensi_ak).toFixed(1)}</td>
      <td>${siswa.c4_psikotes}</td>
      <td>${siswa.c5_prestasi}</td>
      <td>
        <div style="display:flex; gap:6px;">
          <button class="btn btn-secondary btn-sm" onclick="openModalEdit(${siswa.id_siswa})">Edit</button>
          <button class="btn btn-danger btn-sm" onclick="hapusSiswa(${siswa.id_siswa}, '${siswa.nama.replace(/'/g, "\\'")}')">Hapus</button>
        </div>
      </td>
    </tr>
  `).join('');
}

/* Buka modal Tambah Siswa (form kosong) */
function openModalTambah() {
  // Kosongkan semua field form
  ['form-id-siswa', 'form-nama', 'form-kelas', 'form-c1', 'form-c2', 'form-c3', 'form-c4', 'form-c5']
    .forEach(id => elId(id).value = '');

  elId('modal-siswa-title').textContent = 'Tambah Data Siswa';
  elId('modal-siswa').classList.add('open');
}

/* Buka modal Edit Siswa (isi form dengan data yang ada) */
async function openModalEdit(idSiswa) {
  const res = await api('get_siswa_byid&id=' + idSiswa);
  if (!res.success) {
    tampilkanToast('Gagal memuat data siswa.', 'error');
    return;
  }

  const s = res.data;
  elId('form-id-siswa').value = s.id_siswa;
  elId('form-nama').value     = s.nama;
  elId('form-kelas').value    = s.kelas;
  elId('form-c1').value       = s.c1_nilai_rapor;
  elId('form-c2').value       = s.c2_tes_iq;
  elId('form-c3').value       = s.c3_potensi_ak;
  elId('form-c4').value       = s.c4_psikotes;
  elId('form-c5').value       = s.c5_prestasi;

  elId('modal-siswa-title').textContent = 'Edit Data Siswa';
  elId('modal-siswa').classList.add('open');
}

/* Submit form (Tambah atau Edit tergantung ada tidaknya ID) */
async function submitSiswa() {
  const idSiswa = elId('form-id-siswa').value;
  const nama    = elId('form-nama').value.trim();
  const kelas   = elId('form-kelas').value;
  const c1      = elId('form-c1').value;
  const c2      = elId('form-c2').value;
  const c3      = elId('form-c3').value;
  const c4      = elId('form-c4').value;
  const c5      = elId('form-c5').value;

  // Validasi: semua field wajib diisi
  if (!nama || !kelas || !c1 || !c2 || !c3 || !c4 || !c5) {
    tampilkanToast('Semua field wajib diisi!', 'error');
    return;
  }

  // Kirim data via FormData (cocok untuk POST ke PHP)
  const formData = new FormData();
  formData.append('nama',  nama);
  formData.append('kelas', kelas);
  formData.append('c1', c1);
  formData.append('c2', c2);
  formData.append('c3', c3);
  formData.append('c4', c4);
  formData.append('c5', c5);
  if (idSiswa) formData.append('id_siswa', idSiswa);

  tampilkanLoading('Menyimpan data...');
  const res = await api(idSiswa ? 'edit_siswa' : 'tambah_siswa', formData);
  sembunyikanLoading();

  if (res.success) {
    tampilkanToast(res.message, 'success');
    tutupModal('modal-siswa');
    loadSiswa(); // Refresh tabel
  } else {
    tampilkanToast(res.message || 'Gagal menyimpan.', 'error');
  }
}

/* Hapus siswa setelah konfirmasi */
async function hapusSiswa(idSiswa, namaSiswa) {
  if (!confirm(`Hapus data siswa "${namaSiswa}"?`)) return;

  const formData = new FormData();
  formData.append('id_siswa', idSiswa);

  const res = await api('hapus_siswa', formData);
  if (res.success) {
    tampilkanToast(res.message, 'success');
    loadSiswa(); // Refresh tabel
  } else {
    tampilkanToast(res.message, 'error');
  }
}


// KRITERIA & BOBOT
/* Ambil data kriteria dari server dan tampilkan di form */
async function loadKriteria() {
  const res = await api('get_kriteria');
  if (!res.success) return;
  dataKriteria = res.data;
  tampilkanFormBobot(dataKriteria);
  tampilkanKeteranganKriteria(dataKriteria);
}

/* Render input bobot untuk tiap kriteria */
function tampilkanFormBobot(listKriteria) {
  elId('bobot-list').innerHTML = listKriteria.map(k => `
    <div class="bobot-row">
      <div class="bobot-kode">${k.kode}</div>
      <div class="bobot-nama">
        ${k.nama_kriteria}
        <br>
        <small style="font-weight:400; color:var(--gray-4); font-size:11px;">${k.tipe.toUpperCase()}</small>
      </div>
      <input
        class="bobot-input"
        type="number"
        step="0.0001"
        min="0"
        max="1"
        id="bobot-${k.id_kriteria}"
        value="${parseFloat(k.bobot).toFixed(4)}"
        oninput="updateTotalBobot()"
      >
      <div class="bobot-persen" id="pct-${k.id_kriteria}">
        ${(parseFloat(k.bobot) * 100).toFixed(1)}%
      </div>
    </div>
  `).join('');

  updateTotalBobot();
}

/* Hitung ulang total bobot dan update tampilan persentase */
function updateTotalBobot() {
  let totalBobot = 0;

  dataKriteria.forEach(k => {
    const nilaiBobot = parseFloat(elId('bobot-' + k.id_kriteria)?.value || 0);
    totalBobot += nilaiBobot;

    // Update tampilan persentase tiap baris
    const elPersen = elId('pct-' + k.id_kriteria);
    if (elPersen) elPersen.textContent = (nilaiBobot * 100).toFixed(1) + '%';
  });

  // Update total dan warnanya (hijau = valid, merah = invalid)
  const elTotal = elId('total-bobot-display');
  elTotal.textContent = totalBobot.toFixed(4);
  const sudahValid = Math.abs(totalBobot - 1.0) < 0.0005;
  elTotal.className = 'total-value ' + (sudahValid ? 'total-valid' : 'total-invalid');
}

/* Kirim bobot yang sudah diubah ke server */
async function simpanBobot() {
  const daftarBobot = dataKriteria.map(k => ({
    id    : k.id_kriteria,
    bobot : parseFloat(elId('bobot-' + k.id_kriteria)?.value || 0),
  }));

  const totalBobot = daftarBobot.reduce((jumlah, item) => jumlah + item.bobot, 0);

  if (Math.abs(totalBobot - 1.0) > 0.0005) {
    tampilkanToast(`Total bobot = ${totalBobot.toFixed(4)}. Harus 1.0000!`, 'error');
    return;
  }

  tampilkanLoading('Menyimpan bobot...');
  const res = await api('update_kriteria', { kriteria: daftarBobot });
  sembunyikanLoading();

  if (res.success) {
    tampilkanToast('Bobot berhasil disimpan!', 'success');
    loadKriteria(); // Refresh form
  } else {
    tampilkanToast(res.message, 'error');
  }
}

/* Tampilkan keterangan/deskripsi tiap kriteria */
function tampilkanKeteranganKriteria(listKriteria) {
  elId('keterangan-kriteria').innerHTML = listKriteria.map(k => `
    <div style="display:flex; gap:10px; margin-bottom:14px; align-items:flex-start;">
      <div style="width:28px; height:28px; border-radius:6px; background:var(--blue-700); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:11px; flex-shrink:0;">
        ${k.kode}
      </div>
      <div>
        <div style="font-weight:700; font-size:13px; margin-bottom:2px;">${k.nama_kriteria}</div>
        <div style="font-size:12px; color:var(--gray-6);">${k.keterangan || '-'}</div>
      </div>
    </div>
  `).join('');
}

// PROSES SAW
async function hitungSAW() {
  tampilkanLoading('Menjalankan algoritma SAW...');

  // Reset semua langkah ke kondisi awal
  for (let i = 1; i <= 6; i++) {
    elId('step-' + i).classList.remove('done');
  }

  // Sembunyikan tabel hasil sebelumnya
  ['card-matriks', 'card-norm', 'card-vi'].forEach(id => {
    elId(id).style.display = 'none';
  });

  // Kirim request perhitungan ke server
  const res = await api('hitung_saw');
  sembunyikanLoading();

  if (!res.success) {
    tampilkanToast('Gagal: ' + (res.message || 'Terjadi kesalahan.'), 'error');
    return;
  }

  hasilSAWTerakhir = res.data;
  showPage('perhitungan', null);

  // Animasikan tiap langkah SAW dengan jeda 300ms
  for (let i = 1; i <= 6; i++) {
    await tunggu(300);
    elId('step-' + i).classList.add('done');
  }

  elId('saw-info').innerHTML = '<strong style="color:var(--green-500);">Perhitungan SAW selesai!</strong> Hasil telah disimpan ke database.';

  // Render ketiga tabel hasil
  renderTabelMatriks(res.data);
  renderTabelNormalisasi(res.data);
  renderTabelNilaiVi(res.data);

  await loadDashboard();
  tampilkanToast('Perhitungan SAW berhasil!', 'success');
}

/* Render tabel matriks keputusan (Langkah 1 & 2) */
function renderTabelMatriks(data) {
  const tabel = elId('tbl-matriks');

  // Header kolom
  tabel.querySelector('thead').innerHTML = `
    <tr>
      <th>No</th>
      <th>Nama Siswa</th>
      <th>Kelas</th>
      ${labelKolom.map(label => `<th>${label}</th>`).join('')}
    </tr>`;

  // Baris nilai maksimum per kriteria
  const barisMax = `
    <tr style="background:var(--blue-50); font-weight:700;">
      <td colspan="3" style="text-align:right; font-size:12px;">MAX PER KRITERIA</td>
      ${namaFieldKriteria.map(field => `
        <td><span class="norm-value max-val">${parseFloat(data.max_nilai[field]).toFixed(2)}</span></td>
      `).join('')}
    </tr>`;

  // Baris data tiap siswa
  tabel.querySelector('tbody').innerHTML = data.matriks.map((siswa, index) => `
    <tr>
      <td style="font-weight:700; color:var(--blue-600);">${index + 1}</td>
      <td><strong>${siswa.nama}</strong></td>
      <td>${siswa.kelas}</td>
      ${namaFieldKriteria.map(field => {
        // Psikotes (C4) dan Prestasi (C5) ditampilkan tanpa desimal
        const desimal = (field === 'c4_psikotes' || field === 'c5_prestasi') ? 0 : 1;
        return `<td>${parseFloat(siswa[field]).toFixed(desimal)}</td>`;
      }).join('')}
    </tr>
  `).join('') + barisMax;

  elId('card-matriks').style.display = 'block';
}

/* Render tabel matriks normalisasi (Langkah 3) */
function renderTabelNormalisasi(data) {
  const tabel = elId('tbl-norm');

  tabel.querySelector('thead').innerHTML = `
    <tr>
      <th>No</th>
      <th>Nama Siswa</th>
      ${['R_C1 Nilai Rapor', 'R_C2 Tes IQ', 'R_C3 Pot. Akademik', 'R_C4 Psikotes', 'R_C5 Prestasi']
        .map(label => `<th>${label}</th>`).join('')}
    </tr>`;

  tabel.querySelector('tbody').innerHTML = data.normalized.map((siswa, index) => `
    <tr>
      <td style="font-weight:700; color:var(--blue-600);">${index + 1}</td>
      <td><strong>${siswa.nama}</strong></td>
      ${namaFieldKriteria.map(field => {
        const nilai = parseFloat(siswa[field]);
        // Nilai = 1.0 berarti ini adalah nilai maksimum (ditandai hijau)
        const kelasMaximal = nilai >= 1 ? ' max-val' : '';
        return `<td><span class="norm-value${kelasMaximal}">${nilai.toFixed(4)}</span></td>`;
      }).join('')}
    </tr>
  `).join('');

  elId('card-norm').style.display = 'block';
}

/* Render tabel nilai Vi dan ranking akhir */
function renderTabelNilaiVi(data) {
  elId('tbl-vi').querySelector('thead').innerHTML = `
    <tr>
      <th>Rank</th>
      <th>Nama Siswa</th>
      <th>Kelas</th>
      <th>W&times;R_C1 (0.30)</th>
      <th>W&times;R_C2 (0.25)</th>
      <th>W&times;R_C3 (0.20)</th>
      <th>W&times;R_C4 (0.15)</th>
      <th>W&times;R_C5 (0.10)</th>
      <th>Vi Score</th>
      <th>Status</th>
    </tr>`;

  elId('tbl-vi').querySelector('tbody').innerHTML = data.ranked.map(siswa => `
    <tr>
      <td><span class="medal ${kelasmedal(siswa.rank)}">${siswa.rank}</span></td>
      <td><strong>${siswa.nama}</strong></td>
      <td>${siswa.kelas}</td>
      ${namaFieldKriteria.map(field => `
        <td>${(siswa.kontribusi[field] || 0).toFixed(4)}</td>
      `).join('')}
      <td>${buatViBar(parseFloat(siswa.nilai_vi))}</td>
      <td>${buatBadgeStatus(siswa.rank)}</td>
    </tr>
  `).join('');

  elId('card-vi').style.display = 'block';
}

// HASIL RANKING
/* Ambil dan tampilkan data hasil ranking dari database */
async function loadHasil() {
  const res = await api('get_hasil');
  if (!res.success) return;
  semuaDataHasil = res.data;
  tampilkanTabelHasil(semuaDataHasil);
}

/* Filter tabel hasil berdasarkan nama siswa */
function filterHasil(kataPencarian) {
  const q = kataPencarian.toLowerCase();
  tampilkanTabelHasil(semuaDataHasil.filter(h => h.nama.toLowerCase().includes(q)));
}

/* Render baris-baris tabel hasil ranking */
function tampilkanTabelHasil(dataHasil) {
  if (!dataHasil.length) {
    elId('tbody-hasil').innerHTML = `
      <tr><td colspan="10">
        <div class="empty-state">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <h3>Belum ada hasil perhitungan</h3>
          <p>Jalankan proses SAW terlebih dahulu</p>
        </div>
      </td></tr>`;
    return;
  }

  elId('tbody-hasil').innerHTML = dataHasil.map(h => `
    <tr>
      <td><span class="medal ${kelasmedal(h.rank_final)}">${h.rank_final}</span></td>
      <td><strong>${h.nama}</strong></td>
      <td><span class="badge" style="background:var(--blue-50); color:var(--blue-700);">${h.kelas}</span></td>
      <td>${parseFloat(h.c1_nilai_rapor).toFixed(1)}</td>
      <td>${parseFloat(h.c2_tes_iq).toFixed(0)}</td>
      <td>${parseFloat(h.c3_potensi_ak).toFixed(1)}</td>
      <td>${h.c4_psikotes}</td>
      <td>${h.c5_prestasi}</td>
      <td>${buatViBar(parseFloat(h.nilai_vi))}</td>
      <td>${buatBadgeStatus(h.rank_final)}</td>
    </tr>
  `).join('');
}

// CETAK LAPORAN
function cetakHasil() {
  if (!semuaDataHasil.length) {
    tampilkanToast('Belum ada data untuk dicetak.', 'error');
    return;
  }

  const tanggalCetak = new Date().toLocaleDateString('id-ID', {
    day: 'numeric', month: 'long', year: 'numeric'
  });

  // Buat HTML laporan di tab baru
  const jendela = window.open('', '_blank');
  jendela.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="UTF-8">
      <title>Laporan SPK Akselerasi</title>
      <style>
        body        { font-family: Arial, sans-serif; padding: 30px; font-size: 12px; }
        h1          { font-size: 18px; text-align: center; margin-bottom: 4px; }
        h2          { font-size: 14px; text-align: center; font-weight: normal; margin-bottom: 4px; }
        .subjudul   { text-align: center; color: #666; margin-bottom: 20px; font-size: 11px; }
        table       { width: 100%; border-collapse: collapse; }
        th, td      { border: 1px solid #ccc; padding: 7px 9px; font-size: 11px; }
        thead th    { background: #0D1B2A; color: #fff; }
        tr:nth-child(even) td { background: #f5f8ff; }
        .footer     { margin-top: 30px; text-align: right; font-size: 11px; color: #666; }
      </style>
    </head>
    <body>
      <h1>LAPORAN HASIL SELEKSI KELAS AKSELERASI</h1>
      <h2>Metode Simple Additive Weighting (SAW)</h2>
      <p class="subjudul">Tanggal Cetak: ${tanggalCetak} | Universitas Brawijaya</p>
      <table>
        <thead>
          <tr>
            <th>Rank</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>C1 Rapor</th>
            <th>C2 IQ</th>
            <th>C3 Pot. Ak.</th>
            <th>C4 Psikotes</th>
            <th>C5 Prestasi</th>
            <th>Vi Score</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          ${semuaDataHasil.map(h => `
            <tr>
              <td>${h.rank_final}</td>
              <td>${h.nama}</td>
              <td>${h.kelas}</td>
              <td>${parseFloat(h.c1_nilai_rapor).toFixed(1)}</td>
              <td>${parseFloat(h.c2_tes_iq).toFixed(0)}</td>
              <td>${parseFloat(h.c3_potensi_ak).toFixed(1)}</td>
              <td>${h.c4_psikotes}</td>
              <td>${h.c5_prestasi}</td>
              <td>${parseFloat(h.nilai_vi).toFixed(4)}</td>
              <td>${h.status}</td>
            </tr>
          `).join('')}
        </tbody>
      </table>
    </body>
    </html>
  `);

  jendela.document.close();
  jendela.print();
}

// HYBRID SAW + ML
async function loadHybrid() {
  tampilkanLoading('Menghitung Hybrid SAW + ML...');

  try {
    const res = await fetch('integrasi.php').then(r => r.json());
    sembunyikanLoading();

    if (!res.success) {
      tampilkanToast(res.message || 'Gagal! Cek apakah SAW sudah dihitung & API ML berjalan.', 'error');
      return;
    }

    // Isi kartu statistik
    elId('h-total').textContent       = res.total_siswa;
    elId('h-konsistensi').textContent = res.konsistensi_rank;

    const layakCount = res.ranking.filter(r => r.status_hybrid === 'LAYAK').length;
    elId('h-layak').textContent = layakCount;

    // Render tabel
    elId('tbody-hybrid').innerHTML = res.ranking.map(row => {

      // Warna baris berdasarkan rank hybrid
      const bgRow = row.rank_hybrid <= 10
        ? 'background:#FFFBEB;'
        : row.rank_hybrid <= 20
        ? 'background:#F0FDF4;'
        : '';

      // Badge status hybrid
      const badgeHybrid = row.status_hybrid === 'LAYAK'
        ? '<span class="badge badge-layak">LAYAK</span>'
        : row.status_hybrid === 'MENUNGGU_REVIEW'
        ? '<span class="badge badge-menunggu">MENUNGGU</span>'
        : '<span class="badge badge-tidak">TIDAK LAYAK</span>';

      // Badge prediksi ML
      const badgeML = row.prediksi_ml === 'LAYAK'
        ? '<span class="badge badge-layak">✓ LAYAK</span>'
        : '<span class="badge badge-tidak">✗ TIDAK</span>';

      // Progress bar probabilitas ML
      const probaWarna = row.proba_ml >= 0.5
        ? 'var(--green-500)'
        : 'var(--red-500)';

      const probaBar = `
        <div style="display:flex; align-items:center; gap:8px; min-width:110px;">
          <div style="flex:1; height:6px; background:var(--gray-1);
          border-radius:99px; overflow:hidden;">
            <div style="height:100%; width:${(row.proba_ml * 100).toFixed(0)}%;
            background:${probaWarna}; border-radius:99px; transition:width 0.4s;">
            </div>
          </div>
          <span style="font-size:11px; font-weight:700; min-width:32px;
          color:${probaWarna};">
            ${(row.proba_ml * 100).toFixed(0)}%
          </span>
        </div>`;

      // Indikator perubahan rank (naik/turun/tetap)
      const selisih   = row.rank_saw - row.rank_hybrid;
      const rankIcon  = selisih > 0
        ? `<span style="color:var(--green-500); font-size:10px; font-weight:700;
           margin-left:4px;">▲${selisih}</span>`
        : selisih < 0
        ? `<span style="color:var(--red-500); font-size:10px; font-weight:700;
           margin-left:4px;">▼${Math.abs(selisih)}</span>`
        : `<span style="color:var(--gray-4); font-size:10px;
           margin-left:4px;">━</span>`;

      // Medali rank hybrid
      const medalKelas = row.rank_hybrid === 1 ? 'medal-1'
                       : row.rank_hybrid === 2 ? 'medal-2'
                       : row.rank_hybrid === 3 ? 'medal-3'
                       : 'medal-n';

      return `
        <tr style="${bgRow}">
          <td>
            <span class="medal ${medalKelas}">${row.rank_hybrid}</span>
          </td>
          <td><strong>${row.nama}</strong></td>
          <td>
            <span class="badge" style="background:var(--blue-50);
            color:var(--blue-700);">${row.kelas}</span>
          </td>
          <td>
            <strong style="color:var(--blue-700);">${row.vi_saw}</strong>
          </td>
          <td>
            <span style="font-weight:600;">${row.rank_saw}</span>
            ${rankIcon}
          </td>
          <td>${badgeML}</td>
          <td>${probaBar}</td>
          <td>
            <strong style="font-size:14px; color:var(--navy-900);">
              ${row.skor_hybrid}
            </strong>
          </td>
          <td>${badgeHybrid}</td>
        </tr>`;
    }).join('');

    tampilkanToast('Ranking Hybrid berhasil dihitung! Konsistensi: ' + res.konsistensi_rank, 'success');

  } catch (err) {
    sembunyikanLoading();
    tampilkanToast('Error: ' + err.message, 'error');
  }
}

document.addEventListener('DOMContentLoaded', loadDashboard);

async function jalankanEvaluasi() {
    tampilkanLoading('Menghitung evaluasi...');

    // Panggil evaluasi.php langsung
    const res = await fetch('evaluasi.php').then(r => r.json());
    sembunyikanLoading();

    if (!res.success) {
        tampilkanToast(res.message || 'Jalankan SAW dulu!', 'error');
        return;
    }

    // Tampilkan metrik
    elId('eval-rs').textContent   = res.rs;
    elId('eval-top1').textContent = res.akurasi_top1 + '%';
    elId('eval-top3').textContent = res.akurasi_top3 + '%';

    const badge = (ok) => ok
        ? '<span class="badge badge-layak">✓ Sangat Baik</span>'
        : '<span class="badge badge-tidak">✗ Perlu Perbaikan</span>';

    elId('eval-rs-status').innerHTML   = badge(res.rs >= 0.90);
    elId('eval-top1-status').innerHTML = badge(res.akurasi_top1 === 100);
    elId('eval-top3-status').innerHTML = badge(res.akurasi_top3 >= 66.7);

    // Render tabel
    elId('eval-tbody').innerHTML = res.detail.map((row, i) => {
        const warna = row.d === 0
            ? 'var(--green-100)'
            : (Math.abs(row.d) <= 1 ? 'var(--gold-100)' : 'var(--red-100)');
        return `
            <tr style="background:${warna}">
                <td>${i + 1}</td>
                <td><strong>${row.nama}</strong></td>
                <td>${row.rank_spk}</td>
                <td>${row.rank_pakar}</td>
                <td>${row.d >= 0 ? '+' : ''}${row.d}</td>
                <td>${row.d2}</td>
                <td>${row.keterangan}</td>
            </tr>`;
    }).join('');

    elId('eval-tabel-wrap').style.display = 'block';

    // Kesimpulan
    elId('eval-kesimpulan').innerHTML = `
        <strong>Kesimpulan Evaluasi:</strong><br>
        Spearman rs = <strong>${res.rs}</strong> → <strong>${res.status}</strong><br>
        Σd² = ${res.sum_d2} | n = ${res.n} | 
        Akurasi Top-1: ${res.akurasi_top1}% | 
        Akurasi Top-3: ${res.akurasi_top3}%
    `;

    tampilkanToast('Evaluasi selesai!', 'success');
}

</script>
</body>
</html>