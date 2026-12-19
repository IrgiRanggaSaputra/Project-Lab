# Product Requirement Document (PRD)

## Project Name: Network Quality & PC Lab Monitor (Project Lab)

### 1. Vision & Background
This project is a full-stack Laravel web application that aggregates **Network Connection Quality Monitoring** and **PC Lab Condition Checklists**. The system replaces static spreadsheets with a centralized database-driven MVC portal, securing operations with session authentication, automating connection quality checks, and facilitating batch PC lab evaluations using an interactive seating grid.

---

### 2. Functional Requirements

#### 2.1 Core Technology Stack
*   **Backend**: Laravel Framework (PHP 8.3)
*   **Database**: MySQL Server (hosted on Laragon)
*   **Frontend**: Blade Templates styled with Tailwind CSS (utilizing Laravel Breeze)
*   **Asset Bundler**: Vite (generating static assets)

#### 2.2 Section 1: Dashboard Pemantauan Jaringan
*   **KPI Summary Cards**: Computed dynamically from the MySQL database:
    *   *Total Logs*: Count of tests recorded.
    *   *Average Ping*: Mean ping time in milliseconds.
    *   *Average Download / Upload*: Mean bandwidth in Mbps.
*   **Dynamic Trend Chart**: Responsive SVG line and bar chart displaying speeds (Download/Upload) and ping values across locations.
*   **Grouped Logs Table**: Organized by Cycle Groups (`SENIN`, `SELASA`, `RABU`, etc.) with conditional row styling: Excellent status highlights in green, Bad status highlights in red.
*   **CRUD Actions**: Add, edit, and delete network connection checks via modal overlays.
*   **Automated Status Classifier**: Auto-calculates status labels:
    *   Ping &le; 40 ms &rarr; `Excellent`
    *   Ping 41 ms - 65 ms &rarr; `Good`
    *   Ping > 65 ms &rarr; `Bad`
*   **Data Export**:
    *   *CSV Export*: Generates a dynamic CSV file.
    *   *PDF Export*: Generates a clean printable PDF report using `barryvdh/laravel-dompdf`.

#### 2.3 Section 2: Checklist Kondisi PC Lab
*   **Interactive Seating Grid**: A 5x6 grid component representing a 30-PC computer lab seating layout (PC-01 to PC-30).
*   **Visual Toggle Nodes**: Clickable nodes displaying Normal (Green) or Broken (Red) states with standard dropdown overrides.
*   **Batch Action**: "Set Semua Normal" button to reset the entire grid to Normal status in one click.
*   **Checklist Reports**:
    *   Stores `lab_name` (Lab 1, Lab 2, Lab 3), date (`tanggal`), grid state array (`pc_data`), remarks (`keterangan`), and the inspector's `user_id`.
    *   Displays historical checklist cards detailing date, inspector, and counts of Normal vs Broken PCs.

#### 2.4 Section 3: Master Data Lokasi
*   Add and delete room/location presets stored in the `lokasi` table.

#### 2.5 Section 4: Security & Authentication
*   User login/logout routes secured by Laravel Breeze auth guards.
*   CSRF verification configured on all form requests.
*   **Role-Based Access Control (RBAC)**:
    *   *Admin Role*: Full access to add/delete locations, edit/delete logs, delete checklists, reset database default state.
    *   *IT Support Role*: Restricted access focused on monitoring and inputting check values (logs & checklists). Blocked from destructive and configuration actions.

#### 2.6 Section 5: Real-Time Speed Test Module (Speedtest.net Experience)
*   **Interactive Gauge & Speedometer**:
    *   Dynamic SVG gauge with calibrated dial (0 to 1000+ Mbps) and smooth needle animation.
    *   Ambient neon glow effects, live digital readout, and interactive central "MULAI" / "GO" pulsating button.
*   **Speed Measurement Engine**:
    *   *Latency (Ping & Jitter)*: Microsecond precision HTTP RTT & RFC 3550 jitter calculation across 10 sample iterations.
    *   *Download Bandwidth*: Multi-stream parallel binary downloads with live rolling Mbps telemetry.
    *   *Upload Bandwidth*: Multi-stream parallel binary payload uploads via `xhr.upload.onprogress`.
    *   *Real-Time Waveform Graph*: Live SVG sparkline displaying bandwidth variations over time.
*   **Network Performance & Use-Case Matrix**:
    *   Automated ratings for Online Gaming (Pro/Casual), 4K UHD Streaming, Video Conference (HD Zoom/Meet), and 1GB file transfer estimation.
*   **Direct Integration with Network Log**:
    *   Save test results directly to MySQL `log_jaringan` table with selected location (`lokasi_id`), automated status classification (`Excellent`, `Good`, `Bad`), and custom remarks.
    *   Local history persistence with `localStorage` and shareable formatted summary clipboard copy.


---

### 3. Database Schema

#### 3.1 Table `lokasi`
*   `id`: bigint primary key auto_increment
*   `nama_lokasi`: varchar(255)
*   `timestamps`

#### 3.2 Table `log_jaringan`
*   `id`: bigint primary key auto_increment
*   `lokasi_id`: foreignId constrained to `lokasi` table (cascade on delete)
*   `hari_group`: varchar (SENIN, SELASA, etc.)
*   `tanggal`: date nullable
*   `hari`: varchar
*   `status`: varchar (Excellent, Good, Bad)
*   `ping`: double nullable
*   `download`: double nullable
*   `upload`: double nullable
*   `keterangan`: text nullable
*   `timestamps`

#### 3.3 Table `log_pengecekan_lab`
*   `id`: bigint primary key auto_increment
*   `tanggal`: date
*   `lab_name`: varchar
*   `pc_data`: json (maps PC code to condition: e.g., `{"PC-01": "Normal", ...}`)
*   `keterangan`: text nullable
*   `user_id`: foreignId constrained to `users` table (set null on delete)
*   `timestamps`
