# 🛡️ Rancangan Lab — Data Pribadi & Defense in Depth (v3)

## Konsep Inti: Belajar dari Kegagalan

> Mahasiswa mengeksplorasi 3 sistem bandara yang **terlihat aman di permukaan**,
> tapi ketika mereka **inspect lebih dalam** (DevTools, panggil API langsung),
> mereka menemukan **kebocoran data** di setiap sistem.
>
> Setiap kebocoran menunjukkan **kegagalan di layer tertentu** — dan itulah
> yang mengajarkan kenapa Defense in Depth dibutuhkan.

### Pendekatan: "What Could Go Wrong?" via Hands-on Discovery

```
 Permukaan (UI)        →  "Terlihat aman"
 Inspect (DevTools)    →  "Ada kebocoran!"
 Analisis (Worksheet)  →  "Layer mana yang gagal? Bagaimana memperbaikinya?"
```

---

## Referensi Kasus Nyata

Kerentanan yang akan disimulasikan **bukan fiksi** — semuanya pernah terjadi di industri penerbangan:

| Kasus | Tahun | Apa yang Terjadi | Relevansi Lab |
|-------|-------|------------------|---------------|
| **Amadeus PNR Leak** | 2019 | API booking maskapai mengembalikan seluruh data PNR (paspor, kontak, pembayaran) padahal UI hanya menampilkan info penerbangan. Researcher menemukan lewat inspect API response. | → Simulasi **Kiosk** |
| **British Airways Breach** | 2018 | 380.000 data penumpang dicuri via JavaScript skimming. Tidak ada server-side validation. Autentikasi hanya di front-end. | → Simulasi **Staff Terminal** |
| **SITA Passenger Data Breach** | 2021 | 4,5 juta record data penumpang Air India terekspos. API internal mengembalikan data berlebihan ke sistem yang tidak membutuhkannya. | → Simulasi **Boarding Gate** |

---

## Arsitektur Sistem

```mermaid
flowchart TD
    subgraph "Apa yang TERLIHAT oleh mahasiswa"
        K_UI["🖥️ Kiosk UI\nTampil: flight number saja"]
        S_UI["💻 Staff UI\nTampil: data lengkap\n(setelah PIN)"]
        G_UI["🚪 Gate UI\nTampil: boarding status\n+ jumlah boarded"]
    end

    subgraph "Apa yang DITEMUKAN saat inspect"
        K_API["⚠ Kiosk API Response\nBerisi: SEMUA data pribadi!\nPaspor, email, CC, biometric"]
        S_API["⚠ Staff API\nTidak ada autentikasi!\nSiapapun bisa akses langsung"]
        G_API["⚠ Gate API Response\nBerisi: manifest lengkap!\nNama & seat SEMUA penumpang"]
    end

    K_UI -.->|"inspect"| K_API
    S_UI -.->|"inspect"| S_API
    G_UI -.->|"inspect"| G_API

    K_API & S_API & G_API --> API["⚙ API Backend\n(internal)"]
    API --> DB["🗄 MariaDB"]
```

---

## Kerentanan per Sistem

### 🖥️ Kiosk: Excessive Data Exposure (OWASP API3)

**Referensi nyata:** Amadeus PNR Leak — API mengembalikan seluruh PNR walaupun UI hanya perlu info penerbangan.

**Apa yang terjadi:**

```
┌─────────────────────────────────────────────────────────┐
│  YANG DILIHAT MAHASISWA DI LAYAR:                        │
│                                                         │
│  ✅ CHECK-IN BERHASIL                                    │
│  Passenger: Ahmad Fauzi                                  │
│  Flight:    GA-102                                       │
│  Seat:      12A                                         │
│  Gate:      A12                                         │
│                                                         │
│  "Terlihat aman — hanya data penerbangan."               │
├─────────────────────────────────────────────────────────┤
│  YANG DITEMUKAN SAAT INSPECT API (DevTools → Network):   │
│                                                         │
│  {                                                      │
│    "success": true,                                     │
│    "passenger": {                                       │
│      "full_name": "Ahmad Fauzi",                        │
│      "passport_number": "A1234567",        ← BOCOR!     │
│      "date_of_birth": "1990-05-15",        ← BOCOR!     │
│      "email": "ahmad@email.com",           ← BOCOR!     │
│      "phone": "+6281234567890",            ← BOCOR!     │
│      "credit_card_last4": "4832",          ← BOCOR!     │
│      "billing_address": "Jl. Sudirman 10", ← BOCOR!     │
│      "face_scan_ref": "FACE-2026-00142",   ← BOCOR!     │
│      "fingerprint_ref": "FP-8a3f2c",      ← BOCOR!     │
│      "flight_number": "GA-102",                         │
│      "seat": "12A",                                     │
│      "gate": "A12"                                      │
│    }                                                    │
│  }                                                      │
│                                                         │
│  "API mengembalikan SEMUA data — termasuk paspor,        │
│   email, kartu kredit, dan biometrik!"                   │
└─────────────────────────────────────────────────────────┘
```

**Defense in Depth yang gagal:**
- ❌ **Data Layer**: API tidak memfilter — mengembalikan semua kolom
- ⚠️ **Application Layer**: UI menyembunyikan data, tapi itu bukan perlindungan
- Seharusnya: API hanya mengembalikan field yang dibutuhkan kiosk

---

### 💻 Staff Terminal: Broken Authentication (OWASP API2)

**Referensi nyata:** British Airways — autentikasi hanya di sisi client, server tidak memvalidasi.

**Apa yang terjadi:**

```
┌─────────────────────────────────────────────────────────┐
│  YANG DILIHAT MAHASISWA:                                 │
│                                                         │
│  🔒 STAFF ACCESS                                        │
│  PIN: [____]  [LOGIN]                                    │
│                                                         │
│  "Ada autentikasi — harus masukkan PIN untuk akses."     │
├─────────────────────────────────────────────────────────┤
│  YANG DITEMUKAN SAAT INSPECT (DevTools → Sources):       │
│                                                         │
│  // JavaScript di index.php:                             │
│  fetch('/staff/login', { method: 'POST', body: pin })    │
│    .then(r => r.json())                                  │
│    .then(data => {                                       │
│      if (data.valid) showPassengerPanel();  ← Cek di JS! │
│    });                                                   │
│                                                         │
│  "PIN dicek di JavaScript. Tapi API data penumpang       │
│   bisa diakses TANPA autentikasi!"                       │
├─────────────────────────────────────────────────────────┤
│  EKSPERIMEN: Buka langsung di browser:                   │
│                                                         │
│  http://localhost:8082/staff/passengers                   │
│  → TIDAK PERLU PIN!                                      │
│                                                         │
│  Eh wait — sebenarnya staff memanggil API internal:      │
│  http://airport-api/staff/passengers                     │
│                                                         │
│  Tapi karena API tidak punya autentikasi, siapapun yang  │
│  ada di network bisa memanggil endpoint ini.              │
│                                                         │
│  Response: [                                             │
│    { "id": 1, "full_name": "Ahmad Fauzi",                │
│      "passport_number": "A1234567", ... },               │
│    { "id": 2, "full_name": "Siti Rahma", ... },          │
│    ...                                                   │
│  ]                                                       │
│                                                         │
│  "Seluruh database penumpang bisa diakses tanpa PIN!"    │
└─────────────────────────────────────────────────────────┘
```

**Defense in Depth yang gagal:**
- ❌ **Application Layer (API)**: Tidak ada autentikasi di server-side
- ⚠️ **Application Layer (UI)**: PIN hanya dicek di JavaScript front-end
- Seharusnya: API memvalidasi token/session di setiap request

---

### 🚪 Boarding Gate: Excessive Data in API Response (OWASP API3)

**Referensi nyata:** SITA Breach — sistem internal mengembalikan data berlebihan ke komponen yang tidak membutuhkannya.

**Apa yang terjadi:**

```
┌─────────────────────────────────────────────────────────┐
│  YANG DILIHAT MAHASISWA:                                 │
│                                                         │
│  GATE A12 · GA-102 · JAKARTA                             │
│                                                         │
│  Boarded: 2 / 4 passengers                              │
│  ████████░░░░░░░░ 50%                                    │
│                                                         │
│  "Hanya menampilkan progress boarding — terlihat aman."  │
├─────────────────────────────────────────────────────────┤
│  YANG DITEMUKAN SAAT INSPECT API (DevTools → Network):   │
│                                                         │
│  GET /gate/flight/GA-102                                 │
│  Response:                                               │
│  {                                                      │
│    "flight": "GA-102",                                   │
│    "boarded": 2,                                         │
│    "total": 4,                                           │
│    "passengers": [                        ← BOCOR!       │
│      {                                                   │
│        "full_name": "Ahmad Fauzi",        ← BOCOR!       │
│        "booking_reference": "ABC123",     ← BOCOR!       │
│        "seat": "12A",                     ← BOCOR!       │
│        "checked_in": true,                               │
│        "boarded": true                                   │
│      },                                                  │
│      {                                                   │
│        "full_name": "Siti Rahma",         ← BOCOR!       │
│        "booking_reference": "DEF456",     ← BOCOR!       │
│        "seat": "18C",                                    │
│        "checked_in": true,                               │
│        "boarded": false                                  │
│      },                                                  │
│      ...semua penumpang di flight ini...                  │
│    ]                                                     │
│  }                                                      │
│                                                         │
│  "UI cuma tampilkan '2/4', tapi API mengembalikan         │
│   manifest lengkap — nama, booking ref, dan seat           │
│   SEMUA penumpang di penerbangan ini!"                    │
└─────────────────────────────────────────────────────────┘
```

**Defense in Depth yang gagal:**
- ❌ **Data Layer**: API mengembalikan detail individual padahal hanya aggregate yang dibutuhkan
- ⚠️ **Application Layer**: Tidak ada kontrol "data minimization"
- Seharusnya: API hanya mengembalikan `{"boarded": 2, "total": 4}` tanpa detail per penumpang

---

## Mapping ke Defense in Depth

```mermaid
flowchart TD
    subgraph "Defense in Depth Layers"
        L1["🏢 Physical\n(konteks narasi)"]
        L2["🌐 Network\n(Docker network)"]
        L3["💻 Host\n(container)"]
        L4["📱 Application\n(Auth, validasi)"]
        L5["🔐 Data\n(filtering, masking)"]
    end

    subgraph "Kegagalan yang Ditemukan"
        F1["🖥️ Kiosk\n❌ Data layer gagal\nAPI tidak filter field"]
        F2["💻 Staff\n❌ App layer gagal\nAuth hanya di front-end"]
        F3["🚪 Gate\n❌ Data layer gagal\nAPI return data berlebihan"]
    end

    L5 -.->|"tidak ada filtering"| F1
    L4 -.->|"tidak ada server-side auth"| F2
    L5 -.->|"tidak ada data minimization"| F3
```

### Apakah Ini Mewakili Defense in Depth?

**Ya** — melalui **counter-example** (belajar dari kegagalan):

| Prinsip DiD | Yang Seharusnya | Yang Terjadi di Lab | Pelajaran |
|-------------|-----------------|---------------------|-----------|
| **Pertahanan berlapis** | Setiap layer punya perlindungan sendiri | Kiosk hanya dilindungi UI (1 layer) | Jika hanya 1 layer, tinggal inspect untuk bocor |
| **Defense at the API** | API memfilter data sesuai pemanggil | API mengembalikan semua data ke semua | Front-end bukan security boundary |
| **Server-side auth** | Autentikasi divalidasi di server | PIN dicek di JavaScript saja | Client-side check bisa di-bypass |
| **Data minimization** | Kirim hanya data yang dibutuhkan | Gate API kirim manifest lengkap | Prinsip least privilege dilanggar |
| **Assume breach** | Jika 1 layer ditembus, layer lain menahan | Tidak ada layer cadangan | Attacker dapat semua data sekaligus |

---

## Detail Implementasi

### API Endpoints

| Method | Endpoint | Untuk | Response (sengaja bocor) |
|--------|----------|-------|--------------------------|
| POST | `/kiosk/checkin` | Kiosk | **Seluruh data penumpang** — UI hanya tampilkan sebagian |
| POST | `/staff/login` | Staff | Validasi PIN → `{"valid": true/false}` |
| GET | `/staff/passengers` | Staff | **Seluruh daftar penumpang — TANPA cek autentikasi** |
| GET | `/staff/passenger/{id}` | Staff | **Detail penumpang — TANPA cek autentikasi** |
| POST | `/gate/verify` | Gate | Nama, seat, boarding status (ini aman) |
| GET | `/gate/flight/{flight}` | Gate | **Manifest lengkap penumpang — padahal UI hanya perlu jumlah** |
| GET | `/health` | Semua | `{"status":"ok"}` |

### Database (3 Tabel)

**`flights`** — data penerbangan

| Kolom | Tipe |
|-------|------|
| `id` | INT PK |
| `flight_number` | VARCHAR(20) |
| `destination` | VARCHAR(100) |
| `destination_code` | VARCHAR(10) |
| `gate` | VARCHAR(10) |
| `departure_time` | TIME |
| `boarding_time` | TIME |
| `status` | VARCHAR(30) |

**`passengers`** — data pribadi penumpang (15+ field)

| Kolom | Tipe |
|-------|------|
| `id` | INT PK |
| `full_name` | VARCHAR(100) |
| `passport_number` | VARCHAR(20) |
| `date_of_birth` | DATE |
| `nationality` | VARCHAR(50) |
| `email` | VARCHAR(100) |
| `phone` | VARCHAR(30) |
| `emergency_contact` | VARCHAR(200) |
| `booking_reference` | VARCHAR(20) |
| `flight_id` | INT FK |
| `seat` | VARCHAR(10) |
| `credit_card_last4` | VARCHAR(4) |
| `billing_address` | VARCHAR(200) |
| `face_scan_ref` | VARCHAR(50) |
| `fingerprint_ref` | VARCHAR(50) |
| `checked_in` | BOOLEAN |
| `boarded` | BOOLEAN |

**`staff_pins`** — PIN staff

| Kolom | Tipe |
|-------|------|
| `id` | INT PK |
| `staff_name` | VARCHAR(100) |
| `pin` | VARCHAR(10) |
| `role` | VARCHAR(50) |

---

## Alur Praktikum

```mermaid
flowchart LR
    A["Fase 1\n🖥️ Kiosk\nCheck-in +\nInspect API\n15 menit"] --> B["Fase 2\n💻 Staff\nLogin + Temukan\nBypass\n15 menit"]
    B --> C["Fase 3\n🚪 Gate\nVerify + Inspect\nManifest\n10 menit"]
    C --> D["Fase 4\n📝 Paper\nThreat Worksheet\n+ Defense Mapping\n25 menit"]

    style A fill:#1769aa,color:white
    style B fill:#e65100,color:white
    style C fill:#2e7d32,color:white
    style D fill:#455a64,color:white
```

| Fase | Durasi | Aktivitas Mahasiswa |
|------|--------|---------------------|
| **1. Kiosk** | 15 min | Check-in di kiosk. Lihat tampilan — terlihat aman. Buka DevTools → Network → lihat API response. **Temukan:** API mengembalikan semua data pribadi! |
| **2. Staff** | 15 min | Login dengan PIN. Lihat data penumpang. Inspect source code → PIN dicek di JS. **Temukan:** API bisa diakses langsung tanpa PIN! |
| **3. Gate** | 10 min | Verify penumpang. Lihat progress boarding. Inspect API response. **Temukan:** API mengembalikan manifest lengkap, bukan hanya jumlah! |
| **4. Worksheet** | 25 min | Isi Threat Worksheet dan Defense Layer Mapping secara paper-based berdasarkan temuan. |

---

## Output Mahasiswa (Paper-Based)

### Threat Worksheet — "What Could Go Wrong?"

| # | Sistem | Temuan | Data yang Bocor | Attack Scenario | Risk | Layer yang Gagal |
|---|--------|--------|----------------|-----------------|------|-----------------|
| 1 | Kiosk | API over-exposure | Paspor, email, CC, biometric | Attacker inspect API → ambil semua PII | Critical | Data layer |
| 2 | Staff | Auth bypass | Seluruh database penumpang | Panggil API langsung tanpa PIN | Critical | Application layer |
| 3 | Gate | Data berlebihan | Manifest penumpang | Inspect API → dapat nama & seat semua penumpang | High | Data layer |

### Defense Layer Mapping

| Layer | Kiosk | Staff Terminal | Boarding Gate |
|-------|-------|---------------|---------------|
| 🏢 Physical | Layar di area publik | Di belakang counter | Area gate | 
| 🌐 Network | Semua dalam 1 network | Semua dalam 1 network | Semua dalam 1 network |
| 💻 Host | Container standar | Container standar | Container standar |
| 📱 Application | ❌ API tanpa filter | ❌ Auth hanya di client | ✅ Verify per booking |
| 🔐 Data | ❌ Semua field dikembalikan | ❌ Tanpa autentikasi | ❌ Manifest lengkap |
| **Saran perbaikan** | API hanya return field yg dibutuhkan | Tambah server-side auth | API return hanya count |

---

## Struktur Folder

```
pertXX/
├── docker-compose.yaml
├── README.md
├── api/
│   ├── Dockerfile
│   ├── .htaccess
│   └── index.php          ← Semua endpoint, sengaja bocor
├── portal/
│   ├── Dockerfile
│   ├── index.php
│   └── style.css
├── kiosk/
│   ├── Dockerfile
│   ├── index.php           ← UI hanya tampilkan sebagian data
│   └── style.css
├── staff/
│   ├── Dockerfile
│   ├── index.php           ← PIN check di JavaScript only
│   └── style.css
├── gate/
│   ├── Dockerfile
│   ├── index.php           ← UI hanya tampilkan jumlah
│   └── style.css
└── db/
    └── init.sql
```

---

## Catatan untuk Dosen

> [!TIP]
> **Guided discovery, bukan free exploration.**
> Di setiap halaman ada petunjuk halus seperti:
> - *"Perhatikan data apa yang terlihat di layar ini."*
> - *"Coba buka Developer Tools (F12) dan lihat tab Network."*
> - *"Apa yang dikembalikan API? Apakah sama dengan yang ditampilkan?"*
>
> Petunjuk ini mengarahkan mahasiswa tanpa memberikan jawaban.

> [!IMPORTANT]
> **Diskusi kelas setelah lab:**
> 1. *"Siapa yang menemukan data bocor di kiosk?"* → Diskusi tentang API filtering
> 2. *"Siapa yang berhasil akses data tanpa PIN?"* → Diskusi tentang server-side auth
> 3. *"Kenapa gate API mengirim nama semua penumpang?"* → Diskusi tentang data minimization
> 4. *"Bagaimana jika kita menambah proteksi di setiap layer?"* → Diskusi Defense in Depth

> [!NOTE]
> **Koneksi ke Pert01:** Mahasiswa yang sudah paham Docker dari Pertemuan 1 bisa mendapat pertanyaan tambahan:
> *"Semua container ada di satu Docker network. Apa artinya? Apakah kiosk bisa mengakses database langsung?"*
