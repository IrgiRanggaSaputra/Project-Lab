# Task Checklist / Roadmap Pengembangan

## Phase 1: Inisialisasi Proyek & Database
- [x] Setup project Laravel baru dan konfigurasi `.env` ke database MySQL.
- [x] Buat Migration & Model untuk tabel `lokasi`.
- [x] Buat Migration & Model untuk tabel `log_jaringan` (lengkapi dengan foreign key ke `lokasi`).
- [x] Buat Migration & Model untuk tabel `log_pengecekan_lab`.
- [x] Buat Database Seeder untuk data lokasi awal (sesuai data di spreadsheet).

## Phase 2: Logika Bisnis & Backend (Controller)
- [x] Buat `LokasiController` untuk manajemen master data ruangan.
- [x] Buat `NetworkLogController` beserta logika automasi status (*threshold* Ping).
- [x] Buat `LabLogController` untuk menangani penyimpanan data checklist PC (termasuk logika *batch input*).

## Phase 3: Pengembangan Frontend & UI (Blade + Tailwind)
- [x] Setup layout utama dashboard menggunakan Tailwind CSS.
- [x] Implementasi halaman tabel log jaringan dengan pewarnaan kondisional (Excellent = Hijau, Bad = Merah).
- [x] Buat Form Input Cek Jaringan yang dinamis berbasis dropdown lokasi.
- [x] Buat Form Input Cek Lab dengan UI Grid Component (Representasi denah meja PC) beserta tombol *Batch Select* "Set Semua Normal".

## Phase 4: Fitur Tambahan & Laporan
- [x] Implementasi fitur filter tanggal dan lokasi pada tabel dashboard.
- [x] Integrasi *library* (seperti `maatwebsite/excel` atau laravel-dompdf) untuk fitur ekspor laporan.
- [x] Setup sistem Authentication (Login/Logout) menggunakan Laravel Breeze atau Jetstream.

## Phase 5: Pengujian & Deployment
- [x] Uji coba validasi form (memastikan input kosong atau salah tipe data tertolak).
- [x] Uji coba otomatisasi status ketika input ping tinggi (>65ms).
- [x] Deploy aplikasi ke server lokal (XAMPP/Docker) atau server production.

## Phase 6: Fitur Speed Test Real-Time (Speedtest.net Experience)
- [x] Buat `SpeedtestController` dengan endpoint pengukuran Ping/RTT, Download Stream, Upload Sink, dan Client Info.
- [x] Buat UI Speedometer Interaktif dengan SVG Gauge, Jarum Animasi (-120° s.d. +120°), dan Tombol "MULAI" beranimasi Pulsing Glow.
- [x] Implementasi Real-Time Waveform Sparkline Graph untuk memantau fluktuasi bandwidth secara langsung.
- [x] Integrasi Matriks Kualitas Koneksi (Gaming Online, Streaming 4K, Video Call Zoom, dan Estimasi Download 1GB).
- [x] Buat Modal "Simpan ke Log Jaringan" untuk menyimpan hasil uji langsung ke database MySQL `log_jaringan`.
- [x] Tambahkan fitur Riwayat Pengujian (LocalStorage), Salin Ringkasan Hasil, dan integrasi navigasi Navbar & Dashboard.