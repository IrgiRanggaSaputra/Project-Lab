# 🖥️ Network Quality & PC Lab Monitor (Project Lab)

**Network Quality & PC Lab Monitor** (Project Lab) adalah aplikasi web berbasis *full-stack* Laravel yang dirancang untuk mendigitalisasi dan memusatkan pemantauan kualitas koneksi internet serta inspeksi kondisi komputer di lab komputer. Sistem ini menggantikan spreadsheet manual/statis dengan portal MVC terpusat, aman, dan interaktif.

---

## 🚀 Fitur Utama Aplikasi

### 1. Dashboard Pemantauan Jaringan
*   **KPI Summary Cards**: Menampilkan metrik agregat yang dihitung secara dinamis dari database MySQL:
    *   *Total Logs*: Jumlah total pengujian koneksi yang tercatat.
    *   *Average Ping*: Rata-rata waktu respons (latency) dalam milidetik (ms).
    *   *Average Speed*: Kecepatan rata-rata unduh (Download) dan unggah (Upload) dalam Mbps.
*   **Dynamic Trend Chart**: Grafik garis dan batang SVG yang responsif untuk memantau tren kecepatan (Download/Upload) serta nilai Ping antar lokasi.
*   **Grouped Logs Table**: Data pengujian dikelompokkan berdasarkan siklus hari (`SENIN`, `SELASA`, `RABU`, dll.) dengan pewarnaan baris otomatis:
    *   🟢 **Excellent** (Ping &le; 40 ms)
    *   🟡 **Good** (Ping 41 ms - 65 ms)
    *   🔴 **Bad** (Ping > 65 ms)
*   **CRUD Logs**: Menambah, mengedit, dan menghapus data log jaringan secara langsung menggunakan modal *overlay* yang modern.
*   **Ekspor Laporan**:
    *   *CSV Export*: Streaming data instan berkinerja tinggi untuk kebutuhan analisis spreadsheet.
    *   *PDF Export*: Cetak dokumen PDF resmi yang diformat rapi menggunakan library `laravel-dompdf`.

### 2. Checklist Kondisi PC Lab
*   **Interactive Seating Grid**: Tata letak grid interaktif 5x6 (untuk 30 PC) yang merepresentasikan denah lab komputer fisik (PC-01 s/d PC-30).
*   **Visual Toggle Nodes**: Setiap node PC dapat diklik untuk mengubah kondisi/status secara visual antara **Normal** (Hijau) dan **Broken** (Merah). Status detail komponen (seperti storage, keyboard, monitor, dll.) disimpan dalam format JSON.
*   **Batch Action**: Tombol sekali klik "Set Semua Normal" untuk menyetel seluruh PC di grid menjadi status Normal secara instan.
*   **Riwayat Inspeksi**: Menyimpan riwayat pemeriksaan mencakup nama lab (Lab 1, Lab 2, Lab 3), tanggal, data status grid (JSON), catatan tambahan, dan pengawas yang bertugas (`user_id`).

### 3. Master Data & Pengaturan
*   **Master Data Lokasi**: Mengelola preset daftar lokasi/ruangan yang dipantau (ditambahkan/dihapus secara dinamis).
*   **Master Data Hari**: Mengelola siklus pengelompokkan hari untuk pelaporan berkala.

### 4. Keamanan & Manajemen Pengguna (RBAC)
Aplikasi memisahkan hak akses secara ketat berdasarkan Role-Based Access Control (RBAC):
*   🔑 **Administrator (Admin)**:
    *   Memiliki akses penuh ke semua fitur.
    *   Mengelola master data lokasi dan siklus hari.
    *   Dapat menghapus rekam log jaringan dan checklist lab.
    *   Dapat melakukan reset database ke kondisi awal default.
    *   Mengelola akun pengguna (CRUD Pengguna).
*   🧑‍💻 **IT Support**:
    *   Akses terbatas pada pemantauan dan pengisian data baru (input log jaringan dan checklist PC lab).
    *   Dilarang melakukan aksi destruktif (seperti menghapus data) serta mengonfigurasi master data / user.

---

## 🛠️ Stack Teknologi

*   **Backend**: Laravel Framework v13.8 (PHP 8.3)
*   **Frontend**: Blade Templates dengan styling Tailwind CSS (Laravel Breeze)
*   **Database**: MySQL Server
*   **Asset Bundler**: Vite
*   **Library Utama**:
    *   `barryvdh/laravel-dompdf` (Generasi PDF)
    *   Alpine.js (Interaktivitas Grid & Modal)

---

## 📊 Skema Database & Hubungan Relasional

Berikut adalah visualisasi hubungan tabel dalam basis data:

```mermaid
erDiagram
    users ||--o{ log_pengecekan_lab : "inspects"
    lokasi ||--o{ log_jaringan : "has"
    
    users {
        bigint id PK
        varchar name
        varchar email
        varchar password
        varchar role "admin / it_support"
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    lokasi {
        bigint id PK
        varchar nama_lokasi
        timestamp created_at
        timestamp updated_at
    }

    log_jaringan {
        bigint id PK
        bigint lokasi_id FK
        varchar hari_group "SENIN, SELASA, ..."
        date tanggal
        varchar hari
        varchar status "Excellent, Good, Bad"
        double ping
        double download
        double upload
        text keterangan
        timestamp created_at
        timestamp updated_at
    }

    log_pengecekan_lab {
        bigint id PK
        date tanggal
        varchar lab_name "Lab 1, Lab 2, Lab 3"
        json pc_data "JSON Status PC"
        text keterangan
        bigint user_id FK "set null on delete"
        timestamp created_at
        timestamp updated_at
    }

    lab_devices {
        bigint id PK
        varchar lab_name
        varchar device_name "e.g. PC-01"
        timestamp created_at
        timestamp updated_at
    }

    hari {
        bigint id PK
        varchar nama_hari "Unique"
        timestamp created_at
        timestamp updated_at
    }
```

---

## 👥 Kredensial Akun Default (Seeder)

Gunakan akun default berikut yang telah disediakan oleh database seeder untuk pengujian aplikasi:

| Peran (Role) | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@gmail.com` | `admin123` | Akses penuh (Manajemen User, Lokasi, Hari, Hapus Data, Reset Data) |
| **IT Support** | `itsupport@gmail.com` | `support123` | Pemantauan, Pengisian Log, Checklist Lab |

---

## ⚙️ Panduan Instalasi Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di komputer lokal Anda:

### Prasyarat
*   PHP >= 8.3
*   Composer
*   Node.js & NPM
*   Database Server (MySQL / Laragon)

### Langkah Langkah

1.  **Clone dan Masuk ke Direktori Proyek**:
    ```bash
    cd project-lab
    ```

2.  **Konfigurasi Environment**:
    Salin berkas `.env.example` menjadi `.env` dan konfigurasikan koneksi database MySQL Anda:
    ```bash
    cp .env.example .env
    ```
    *Sesuaikan parameter `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di dalam `.env`.*

3.  **Proses Setup Otomatis**:
    Aplikasi telah dikonfigurasikan dengan pintasan Composer untuk mempercepat instalasi dependencies, generate key, migrasi database, dan build frontend asset:
    ```bash
    composer run setup
    ```
    *Perintah ini akan melakukan:*
    *   `composer install`
    *   `php artisan key:generate`
    *   `php artisan migrate --force`
    *   `npm install`
    *   `npm run build`

4.  **Isi Data Awal (Seeding)**:
    Jalankan seeder untuk memasukkan akun pengguna bawaan, data lokasi preset, hari, log sampel, dan perangkat lab awal:
    ```bash
    php artisan db:seed
    ```

5.  **Menjalankan Server Pengembangan**:
    Gunakan pintasan khusus di Composer untuk menjalankan web server (Artisan Serve), Vite (untuk asset compile), dan queue runner sekaligus secara paralel:
    ```bash
    composer run dev
    ```
    Aplikasi Anda akan siap diakses melalui tautan default Laravel (biasanya di `http://127.0.0.1:8000`).

---

## 📂 Struktur Direktori Utama

*   [`app/Http/Controllers/`](file:///c:/laragon/www/project-lab/app/Http/Controllers): Berisi logika pengendali lalu lintas data (seperti `NetworkLogController` dan `LabLogController`).
*   [`app/Models/`](file:///c:/laragon/www/project-lab/app/Models): Skema pemodelan data Eloquent ORM.
*   [`database/migrations/`](file:///c:/laragon/www/project-lab/database/migrations): Pendefinisian skema tabel MySQL.
*   [`database/seeders/`](file:///c:/laragon/www/project-lab/database/seeders): Penyedia data uji coba awal sistem.
*   [`resources/views/`](file:///c:/laragon/www/project-lab/resources/views): Berkas tampilan/UI berbasis Laravel Blade.
*   [`routes/web.php`](file:///c:/laragon/www/project-lab/routes/web.php): Konfigurasi endpoint URL aplikasi.
