# Implemented Engineering Skills & Technologies

This document outlines the architectural skills, clean code patterns, and engineering standards applied during the design and construction of the Network Quality & PC Lab Monitor Laravel application.

---

## 1. Full-Stack MVC Architecture (Laravel & PHP 8.3)
*   **Model-View-Controller**: Strict separation of concerns. Models (`Location`, `NetworkLog`, `LabLog`) handle data structures, Controllers (`NetworkLogController`, `LabLogController`, `LokasiController`) process business rules, and Blade views render responsive interfaces.
*   **Eloquent ORM**: Leveraging relational ORM query structures for clean code (e.g., location log counts, eagerly loaded relationships).
*   **Database Migrations & Seeders**: Version-controlled schemas implementing relational constraints (`foreignId`) and seeding initial mock lists.

---

## 2. Interactive Seating Grid & Batch Processing
*   **Grid Layout UI**: Programmatic mapping of computer seating arrangements (5 columns x 6 rows) dynamically synced with form inputs.
*   **Batch Operations**: Implemented client-side JavaScript handlers to bulk-update grid nodes ("Set Semua Normal") and server-side controller batch handlers to store JSON structures.

---

## 3. Advanced UI / UX Styling (Tailwind CSS)
*   **Responsive Dark Mode Theme**: Highly tailored dark-slate (`slate-950`) color palette with clear typography hierarchies and glassmorphic card overlays.
*   **Micro-interactions**: Subtle hover animations on dashboard metric cards, interactive scale effects on PC seating nodes, and smooth transitions on popup modals.

---

## 4. Reports & Document Export (DomPDF)
*   **Native CSV Streaming**: Utilized memory-efficient native PHP stream responses to generate dynamic CSV file downloads from MySQL tables.
*   **PDF Generation**: Integrated `barryvdh/laravel-dompdf` library to parse custom Blade templates and compile printable PDF reports with strict column sizes and clean typography.

---

## 5. Security Protocols
*   **Authentication Gates**: Safeguarded route groups with Breeze `auth` middleware layers to prevent unauthenticated access.
*   **CSRF Protection**: Native CSRF tokens implemented in form headers and verified on all POST, PUT, and DELETE routes.
*   **Prepared Queries**: Mitigated SQL injection risks by executing database changes solely through Eloquent ORM active records.
*   **Role-Based Access Control (RBAC)**: Implemented server-side checks restricting locations configurations and data deletion queries to verified Administrator accounts, blocking unauthorized request payloads at the controller layer.
