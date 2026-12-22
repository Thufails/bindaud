# Dokumentasi Sistem Bindaud

> **Status dokumen:** analisis statis terhadap source code pada branch `main`, commit `4a48320`.<br>
> **Tanggal penelaahan:** 22 Desember 2026.<br>
> **Batasan:** dokumen ini menjelaskan implementasi yang ditemukan di repository. Keberadaan route atau view tidak dianggap sebagai bukti bahwa fitur berjalan di lingkungan produksi. Beberapa alur memerlukan konfigurasi atau skema database yang tidak disertakan; hal tersebut ditandai **Perlu Verifikasi**.

## Daftar Isi

- [BAB I — Pendahuluan](#bab-i--pendahuluan)
- [BAB II — Arsitektur Sistem](#bab-ii--arsitektur-sistem)
- [BAB III — Modul dan Fungsionalitas](#bab-iii--modul-dan-fungsionalitas)
- [BAB IV — Panduan Alur Penggunaan](#bab-iv--panduan-alur-penggunaan)
- [BAB V — Business Process Flow](#bab-v--business-process-flow)
- [BAB VI — Hak Akses dan Role](#bab-vi--hak-akses-dan-role)
- [BAB VII — Database dan Pengelolaan Data](#bab-vii--database-dan-pengelolaan-data)
- [BAB VIII — Catatan Teknis dan Keterbatasan](#bab-viii--catatan-teknis-dan-keterbatasan)

---

# BAB I — PENDAHULUAN

## 1.1 Latar Belakang Sistem

Repository berisi aplikasi web berlabel **Monitoring T&R** (Target dan Realisasi). Aplikasi menyediakan pencatatan target/realisasi per akun dan entitas, dashboard ringkasan keuangan, grafik, analisis historis, impor data spreadsheet, serta beberapa modul administrasi operasional.

README repository masih merupakan README bawaan Laravel dan tidak menjelaskan kebutuhan bisnis Bindaud. Karena itu, uraian tujuan dalam dokumen ini dibatasi pada kemampuan yang dapat dibuktikan dari route, controller, service, model, migration, seeder, dan Blade view.

## 1.2 Tujuan Pengembangan yang Terlihat

Tujuan fungsional yang tercermin dalam implementasi adalah:

- Mencatat nilai target dan realisasi harian menurut akun dan entitas.
- Menghitung roll-up akun bertingkat serta ringkasan laba/rugi dari data target-realisasi.
- Menampilkan grafik yang pengaturannya disimpan di database.
- Menganalisis tren, perbandingan entitas/akun, anomali, proyeksi, dan distribusi data.
- Mengimpor target/realisasi dari Excel atau CSV melalui tahap preview dan konfirmasi.
- Mengelola data master dan data operasional melalui halaman administrasi.

## 1.3 Ruang Lingkup Aplikasi

Implementasi mencakup autentikasi session, role berbasis nilai `users.level`, halaman Blade yang dirender server, endpoint JSON untuk beberapa interaksi AJAX, penyimpanan relasional, dan integrasi opsional ke endpoint AI yang dikonfigurasi.

Modul penjualan, tugas, issue, dan komplain disimpan pada tabel terpisah. Tidak ditemukan alur yang menghubungkan penjualan dengan `target_realisasi` atau yang memasukkan data penjualan ke perhitungan dashboard/analisis.

## 1.4 Gambaran Umum Sistem

Pengguna membuka aplikasi melalui browser dan login dengan email/password. Pengguna yang sudah terautentikasi dapat mengakses dashboard, grafik, pencatatan target/realisasi, akun lain, dan konversi tanggal. Route administrasi—termasuk impor, master data, pengaturan grafik, user, analisis lanjutan, dan master tanggal Hijriah—dibatasi ke level `super admin` atau `admin`.

Dashboard dan analisis membaca data dari tabel target/realisasi, mengagregasikannya menurut rentang tanggal dan hierarki akun/entitas, lalu menampilkan hasil sebagai HTML/Chart.js. Data spreadsheet ditinjau sebelum disimpan. Pengaturan grafik dan sebagian data operasional disimpan secara permanen di database; draft impor disimpan sementara di cache.

---

# BAB II — ARSITEKTUR SISTEM

## 2.1 Teknologi yang Digunakan

| Lapisan | Teknologi yang terdeteksi |
|---|---|
| Backend | PHP `^8.2`, Laravel Framework `^12.0` |
| UI | Blade, HTML, CSS, JavaScript; bukan SPA |
| Styling/build | Tailwind CSS `^3.4`, Vite `^7`, Laravel Vite plugin `^2` |
| Browser helper | Axios `^1.11`; Chart.js disertakan lokal di `public/js/chart.umd.min.js` |
| Database | Laravel/Eloquent; `.env.example` memilih SQLite sebagai default, konfigurasi MySQL/MariaDB juga tersedia di `config/database.php` |
| Spreadsheet | `maatwebsite/excel ^3.1` dan PhpSpreadsheet melalui dependensi paket |
| PDF | `barryvdh/laravel-dompdf ^3.1` |
| Test | PHPUnit `^11.5`; file tes saat ini hanya contoh bawaan |
| Cache/session/queue default contoh | Database (`CACHE_STORE`, `SESSION_DRIVER`, `QUEUE_CONNECTION` di `.env.example`) |

Versi di atas adalah batas versi pada manifest Composer/npm, bukan hasil pemeriksaan versi paket yang terpasang di suatu server.

## 2.2 Struktur Direktori

| Lokasi | Fungsi yang teramati |
|---|---|
| `app/Http/Controllers` | Controller web untuk login, dashboard, CRUD, impor, analisis, grafik, dan konversi |
| `app/Http/Requests` | Validasi input login, master, penjualan, tugas, issue, komplain, serta akun lain |
| `app/Http/Middleware/CheckLevel.php` | Memeriksa kecocokan `users.level` dengan level yang diizinkan route |
| `app/Models` | Model Eloquent dan relasi utama |
| `app/Services` | Perhitungan pohon akun, laba/rugi, grafik, analisis, konversi Hijriah, dan impor |
| `app/Imports`, `app/Exports` | Adapter pembacaan dan pembuatan file Excel |
| `routes/web.php` | Route login, halaman web, endpoint JSON, dan grup akses |
| `resources/views` | Layout dan halaman Blade; `resources/views/dashboard.blade.php` adalah dashboard aktif |
| `resources/js`, `resources/css` | Entry point frontend yang dibangun Vite |
| `database/migrations` | Skema yang dibuat oleh repository |
| `database/seeders` | Data awal entitas dan akun; seeder grafik tersedia tetapi tidak dipanggil `DatabaseSeeder` |
| `config` | Konfigurasi Laravel, database, layanan eksternal, session, cache, dan lain-lain |
| `public` | Front controller dan aset publik, termasuk Chart.js lokal |

## 2.3 Arsitektur Frontend dan Backend

1. `routes/web.php` menerima HTTP request dan menerapkan middleware `guest`, `auth`, atau `level`.
2. Controller memvalidasi request, mengambil/menulis data melalui Eloquent atau service, kemudian mengembalikan view, redirect, file unduhan, atau JSON.
3. Blade menampilkan halaman dan menjalankan JavaScript inline untuk chart, filter, preview impor, dan beberapa request AJAX.
4. Vite membangun `resources/css/app.css` dan `resources/js/app.js`; layout utama juga memuat file Chart.js dari `public`.
5. Tidak ditemukan pemisahan API REST umum atau frontend terpisah. Endpoint JSON yang ditemukan berada di route web ber-middleware session/auth.

### Route penting

| Route/prefix | Fungsi dan akses |
|---|---|
| `GET /`, `GET/POST /login`, `POST /logout` | Redirect, login, logout |
| `GET /dashboard`, `GET /grafik` | Dashboard dan grafik; login diperlukan |
| `/target*`, `/realisasi*`, `/target-realisasi*` | Input dan pengelolaan data T&R; login diperlukan |
| `/api/akun-inputable`, `/api/target-realisasi-range`, `/api/target-realisasi-akun-lain-range` | Data JSON untuk pilihan/preview input; login diperlukan |
| `/konversi/*` | Konversi tanggal dengan AJAX/form; login diperlukan |
| `/entitas`, `/akun`, `/users`, `/produk`, `/penjualan`, `/akun-lain`, `/issue`, `/tugas`, `/komplain` | CRUD administrasi; `super admin` atau `admin` |
| `/setting-grafik/*`, `/realisasi*/import/*`, `/konversi-tanggal/*` | Pengaturan grafik, impor, dan master kalender; `super admin` atau `admin` |
| `/analisis*`, `/dashboard/analisis`, `POST /ai/analisis` | Analisis dan ekspor; `super admin` atau `admin` |

## 2.4 Mekanisme Komunikasi dan Proses Data

- Form HTML menggunakan route web, token CSRF, dan session login.
- Endpoint preview rentang target/realisasi mengembalikan JSON dengan nilai per tanggal dan, bila data tersedia, informasi Hijriah.
- Grafik pada dashboard/halaman grafik mengambil JSON dari route `setting-grafik/{settingGrafik}/data`.
- Proses impor membaca spreadsheet ke koleksi, mengembalikan preview hasil validasi, menyimpan baris valid sementara di cache selama 30 menit, lalu menulisnya setelah konfirmasi.
- Laporan Excel/PDF dibuat saat diminta; tidak ditemukan penyimpanan arsip ekspor.
- Integrasi AI mengirim data chart dan prompt ke endpoint HTTP eksternal yang dikonfigurasi melalui environment.

## 2.5 Alur Perhitungan Akun dan Entitas

`AkunTreeService` mengagregasikan nilai input akun anak ke akun induk. Input yang dimaksud oleh service adalah akun aktif tanpa anak; endpoint `api.akun-inputable` menggunakan aturan tersebut. Namun, form manual dan validasi manual target/realisasi hanya mensyaratkan akun aktif, bukan akun leaf. Import realisasi akun utama menerapkan validasi leaf.

Entitas tersusun dari relasi `entitas.induk`. Dashboard dan beberapa analisis mengonsolidasikan grup entitas bila entitas yang dipilih memiliki anak dan tidak memiliki realisasi sendiri pada periode tersebut. Daftar grafik/seeder menyediakan kode grup `C0`; beberapa halaman menggunakan default `101` saat belum ada data.

`LabaRugiService` menentukan laba bersih dari akun root dengan tanda `operasi` (`+` atau `-`), mengelompokkan berdasarkan `group_akun`, menghitung omzet dari root group `OMZET`, omzet kotor dari anak root akun berkode `00`, dan NPM dari laba bersih dibagi omzet.

## 2.6 Database dan Relasi Data

Relasi konseptual dari migration/model:

```mermaid
erDiagram
    USERS ||--o{ USER_ENTITAS : memiliki
    ENTITAS ||--o{ USER_ENTITAS : diberikan
    ENTITAS ||--o{ ENTITAS : induk-anak
    AKUN ||--o{ AKUN : induk-anak
    ENTITAS ||--o{ TARGET_REALISASI : mencatat
    AKUN ||--o{ TARGET_REALISASI : mengelompokkan
    ENTITAS ||--o{ TARGET_REALISASI_AKUN_LAIN : mencatat
    AKUN_LAIN ||--o{ TARGET_REALISASI_AKUN_LAIN : mengelompokkan
    ENTITAS ||--o{ PENJUALAN : lokasi
    PRODUK ||--o{ PENJUALAN : produk
    USERS ||--o{ PENJUALAN : membuat
    USERS ||--o{ ISSUE : terkait
    USERS ||--o{ TUGAS : terkait_model
    USERS ||--o{ KOMPLAIN : terkait_model
    ENTITAS ||--o{ SETTING_GRAFIK : filter_opsional
    AKUN ||--o{ SETTING_GRAFIK : filter_opsional
```

Garis yang menghubungkan `SETTING_GRAFIK` ke master merupakan relasi Eloquent opsional; migration tidak menambahkan foreign key untuk kedua kolom tersebut. Relasi user pada tabel issue memiliki foreign key; untuk tugas/komplain relasi model ada tetapi migration tidak membuat foreign key.

## 2.7 Integrasi Eksternal

- **Endpoint AI opsional:** `AI_ENDPOINT`, `AI_MODEL`, `AI_TIMEOUT`, `AI_API_KEY`. Service mengenali bentuk Ollama (`/api/generate` atau `/api/chat`) atau format OpenAI-compatible; TLS menggunakan CA file `storage/app/ai-ca.pem`. Request mengirim data chart, konteks, dan prompt; hasil AI tidak disimpan ke database.
- **Chart.js CDN:** halaman `grafik` juga memuat Chart.js 4.4.1 dari `cdn.jsdelivr.net`; dashboard memuat salinan lokal. Dengan demikian, halaman grafik bergantung pada ketersediaan CDN.
- **Spreadsheet dan PDF:** pustaka Composer digunakan untuk membaca/menulis file secara lokal; tidak ditemukan integrasi ke layanan spreadsheet/cloud.
- Konfigurasi mail/AWS/Slack terdapat di skeleton Laravel, tetapi tidak ditemukan alur bisnis aplikasi yang menggunakannya.

---

# BAB III — MODUL DAN FUNGSIONALITAS

| No | Modul | Fungsionalitas | Role Pengguna | Keterangan |
|---:|---|---|---|---|
| 1 | Autentikasi | Login email/password, opsi ingat saya, logout | Guest / semua akun | Login memeriksa keberadaan email dan password; pemeriksaan `aktif` dinonaktifkan di controller |
| 2 | Dashboard T&R | Filter entitas/tanggal, ringkasan target, realisasi, capaian, detail akun dan grafik aktif | Semua user login | Menggunakan roll-up akun dan kemungkinan konsolidasi entitas |
| 3 | Target & Realisasi Akun | Input target/realisasi rentang tanggal; lihat, filter, edit, hapus baris harian | Semua user login | Data disimpan per kombinasi entitas-akun-tanggal |
| 4 | Import Realisasi Akun | Upload, preview, validasi per baris, unduh template/error, konfirmasi simpan | `super admin`, `admin` | File maks. 10 MB, format xlsx/xls/csv |
| 5 | Target & Realisasi Akun Lain | Target/realisasi per tanggal, daftar, filter, edit, hapus | Semua user login | Aturan input target dan realisasi berbeda dari akun utama |
| 6 | Import Realisasi Akun Lain | Alur preview/konfirmasi Excel/CSV dan template/error | `super admin`, `admin` | Akun lain tidak memiliki hierarki akun |
| 7 | Grafik | Menampilkan grafik aktif dan filter periode/entitas | Semua user login | Chart.js; data berasal dari route API pengaturan grafik |
| 8 | Pengaturan Grafik | CRUD konfigurasi, aktif/nonaktif, urutan, filter akun/entitas, jenis/periode/mode | `super admin`, `admin` | API grafik menangani mode `single`, antar entitas/akun, pie, dan hierarki |
| 9 | Analisis T&R | Tren bulanan, MoM/YoY, banding entitas, per akun, drill-down, anomali, proyeksi, heatmap; ekspor Excel/PDF | `super admin`, `admin` | Ekspor tidak memiliki cabang khusus untuk tab proyeksi dan heatmap |
| 10 | Analisis Dashboard | Membentuk chart pohon akun dan ringkasan untuk entitas/periode | `super admin`, `admin` | Route `/dashboard/analisis`; tidak tampak sebagai tautan menu utama |
| 11 | Entitas | CRUD kode/nama entitas dan relasi induk; pencarian/paginasi | `super admin`, `admin` | Tidak dapat menghapus entitas yang punya cabang atau data T&R |
| 12 | Akun | CRUD hierarki akun, operasi, grup, urutan, status aktif | `super admin`, `admin` | Tidak dapat menghapus akun induk/data; nonaktifkan jika masih dipakai |
| 13 | Akun Lain | CRUD akun tambahan, pencarian/filter status | `super admin`, `admin` | Master terpisah dari hierarki `akun` |
| 14 | Produk dan Penjualan | CRUD produk; catat penjualan dengan nomor otomatis dan total `qty × harga_satuan` | `super admin`, `admin` | Penjualan tidak ditemukan terhubung ke perhitungan T&R |
| 15 | Issue | CRUD uraian/tanggal/status dan filter periode/pengguna | `super admin`, `admin` | Status: Open, Proses, Selesai, Batal |
| 16 | Tugas | CRUD uraian/tanggal/status dan filter periode/pengguna | `super admin`, `admin` | `kd_user` diisi saat pembuatan; tidak diubah saat edit |
| 17 | Komplain | CRUD tanggal, uraian, kategori, prioritas, sumber, status; filter | `super admin`, `admin` | Status sama dengan Issue/Tugas; nilai kategori/prioritas/sumber berupa teks |
| 18 | Konversi tanggal Hijriah | AJAX/form konversi dua arah menggunakan data pemetaan; CRUD baris dan input satu rentang bulan | Konversi: semua user login; pengelolaan data: admin | Tabel yang dirujuk belum memiliki migration di repository (**Perlu Verifikasi**) |
| 19 | Pengguna dan penugasan entitas | CRUD pengguna, level, status, password, relasi banyak-ke-banyak entitas | `super admin`, `admin` | Relasi tersimpan, tetapi pembatasan akses entitas tidak diterapkan oleh route/controller |
| 20 | Analisis AI | Endpoint untuk mengirim prompt dan data grafik ke layanan AI | `super admin`, `admin` | Konfigurasi endpoint wajib; UI pada `dashboard.blade-ai.php` tidak dipakai controller dashboard aktif |

---

# BAB IV — PANDUAN ALUR PENGGUNAAN

## 4.1 Login dan Logout

**Tujuan:** masuk ke area aplikasi yang dilindungi autentikasi.

**Langkah:**
1. Buka `/login`, masukkan email dan password.
2. Centang **Ingat saya** bila ingin menggunakan autentikasi persisten.
3. Tekan **Masuk**. Jika berhasil, sesi diperbarui dan aplikasi menuju dashboard atau halaman tujuan sebelumnya.
4. Untuk keluar, gunakan **Logout** di bagian bawah navigasi.

**Berhasil/gagal:** email yang tidak terdaftar dan pasangan password yang salah menghasilkan pesan kesalahan. Validasi request mensyaratkan email valid dan password minimal 5 karakter (pesan validasi menyebut minimal 6, sehingga teks dan aturan tidak konsisten). Status `aktif=false` tidak menghentikan login karena blok pemeriksaannya dikomentari.

## 4.2 Dashboard

**Persyaratan:** login; agar ringkasan informatif, data akun, entitas, dan target/realisasi harus tersedia.

**Langkah:** buka **Dashboard**, pilih entitas dan tanggal awal/akhir, lalu terapkan filter. Periode awal dan akhir default ke bulan berjalan. Jika akhir lebih awal dari awal, controller menukar kedua tanggal. Entitas default dipilih dari data realisasi terbesar atau fallback kode `101`.

**Hasil:** tabel akun bertingkat memperlihatkan target, realisasi, dan capaian; bagian laba/rugi menggunakan konfigurasi pohon akun. Grafik aktif dimuat dari pengaturan. Entitas induk dapat dikonsolidasikan dengan anak ketika tidak memiliki realisasi sendiri pada rentang tersebut.

**Catatan:** seeder hanya menyediakan entitas `C0`–`C8`, sedangkan fallback dashboard adalah `101`; bila database kosong atau tidak memiliki `101`, entitas default dapat tidak sesuai dengan master yang tersedia. Akses entity tidak difilter berdasarkan relasi entitas milik user.

## 4.3 Data Target & Realisasi Akun

### Input target

1. Buka **Input Target**.
2. Pilih entitas dan akun aktif.
3. Isi tanggal awal/akhir, mode `bulanan` atau `harian`, nilai target, dan keterangan opsional.
4. Simpan; aplikasi membuat atau memperbarui satu baris untuk setiap tanggal dalam rentang, di dalam transaksi database.

Pada mode **bulanan**, nilai dibagi rata ke setiap hari dan pembulatan sisa ditempatkan pada hari terakhir. Pada mode **harian**, nilai yang dimasukkan diulang penuh untuk setiap hari. Target yang sudah ada pada tanggal yang sama ditimpa.

### Input realisasi

1. Buka **Input Realisasi**, pilih entitas, akun, dan rentang tanggal.
2. Form mengambil nilai target/realisasi per tanggal dari endpoint range untuk membantu pengisian.
3. Isi realisasi tiap tanggal dan simpan.

Validasi server menerima nilai nonnegatif dan rentang akhir tidak boleh sebelum awal. Nilai tanggal yang tidak dikirim dianggap `0`; baris yang sudah ada diperbarui, selainnya dibuat. Berbeda dari akun lain, alur ini tidak menolak penggantian realisasi yang sudah ada.

### Lihat, ubah, dan hapus

Di **Data Target & Realisasi**, gunakan filter entitas, akun, tipe, dan tanggal; daftar default tahun berjalan dan dipaginasi. Aksi **Edit** mengubah satu baris tanggal (entitas/akun/tanggal/nilai/keterangan). Aksi **Hapus** menghapus baris itu secara permanen. Akun nonaktif yang sudah dipakai tetap dapat dipertahankan ketika edit.

## 4.4 Data Target & Realisasi Akun Lain

1. Buka **Input Target Akun Lain**, pilih entitas, akun aktif, rentang, mode, nilai, dan keterangan.
2. Mode bulanan membagi total per hari; mode harian mengulang nilai per hari.
3. Jika sudah ada target bernilai positif pada salah satu tanggal rentang, penyimpanan ditolak dan tanggal yang bermasalah ditampilkan.
4. Buka **Input Realisasi Akun Lain**, pilih rentang dan isi nilai per tanggal berdasarkan preview.
5. Semua tanggal harus memiliki nilai dan sudah mempunyai target positif; tanpa target, realisasi ditolak.
6. Nilai realisasi positif yang sudah ada tidak dapat dikosongkan menjadi nol melalui alur input massal (baris dilewati dan dilaporkan). Nilai positif baru dapat mengganti nilai lama.
7. Daftar, edit, dan hapus bekerja per baris. Edit menolak duplikat kombinasi entitas-akun-tanggal.

## 4.5 Impor Realisasi dari Spreadsheet

**Hak akses:** admin atau super admin. **Persyaratan file:** xlsx/xls/csv sampai 10 MB dan pilih entitas.

1. Unduh template melalui tombol template pada halaman impor.
2. Isi kolom heading `kd_akun`, `tanggal`, `nilai_target`, `nilai_realisasi` (akun utama) atau `kd_akun_lain`, `tanggal`, `nilai_target`, `nilai_realisasi` (akun lain).
3. Upload file. Sistem membaca baris heading, melewati baris kosong, memvalidasi master akun, tanggal (`dd/mm/yyyy`, `yyyy-mm-dd`, atau `dd-mm-yyyy`), angka, dan duplikat di dalam file.
4. Periksa preview. Baris valid dan baris error ditampilkan; error dapat diunduh.
5. Tekan konfirmasi untuk menyimpan semua baris valid dalam satu transaksi. Baris yang cocok dengan key unik akan diperbarui; nilai kosong tidak menimpa nilai lama, tetapi pada baris baru kolom kosong menjadi nol.
6. Keterangan data diisi cap `[IMPORT]` beserta email dan waktu impor. File sementara dan sesi cache dihapus setelah konfirmasi; sesi preview kedaluwarsa setelah 30 menit.

Pada impor akun utama, akun harus aktif dan tidak memiliki anak. Pada impor akun lain, tidak ada hierarki dan pengecekan status aktif tidak dilakukan oleh parser. Parser tidak menerapkan batas minimal nol untuk angka seperti form manual. Validasi hak akses entitas memanggil method `bolehAksesEntitas` hanya jika tersedia; method tersebut tidak ditemukan pada model `User`, sehingga pembatasan tersebut tidak aktif pada kode saat ini.

**Kondisi gagal:** file/entitas tidak valid ditolak oleh validasi; file yang tidak dapat dibaca memberi pesan error; sesi kedaluwarsa meminta upload ulang; error simpan dicatat di log dan ditampilkan sebagai pesan gagal.

## 4.6 Grafik dan Pengaturannya

**Lihat grafik:** buka **Grafik**, tentukan tanggal awal/akhir dan entitas pada filter halaman, lalu terapkan. Halaman menampilkan setting grafik aktif yang mempunyai data. Jika belum ada setting aktif, halaman menampilkan keadaan kosong.

**Kelola grafik (admin):**
1. Masuk ke **Setting Grafik**, pilih tambah atau edit.
2. Isi kode unik, judul, jenis grafik, periode, mode perbandingan, akun/grup/entitas, akun terpilih/top-N bila relevan, urutan, opsi, dan status aktif.
3. Simpan. Dari daftar, admin dapat edit, hapus, atau toggle aktif/nonaktif.
4. Preview dan grafik aktif meminta JSON dari API; kesalahan API dicatat ke log dan dikembalikan sebagai respons 500.

Jenis grafik yang diterima form adalah `line`, `bar`, `area`, `pie`, `doughnut`. Service `GrafikService` yang terpisah mengenal jenis data lain, tetapi tidak ditemukan pemanggilnya pada controller/route saat ini. API yang dipakai halaman grafik berada di `SettingGrafikController`; ia juga menerima mode seperti `single`, antar-entitas, pie, hierarki anak, dan perbandingan akun.

## 4.7 Analisis

**Hak akses:** route `/analisis` hanya untuk admin/super admin walaupun tautannya muncul di navigasi semua pengguna.

1. Buka tab analisis yang diinginkan.
2. Pilih entitas dan rentang tanggal, lalu terapkan filter.
3. Pilih satu dari delapan tab:
   - **Tren Bulanan:** target, realisasi, capaian per bulan.
   - **MoM & YoY:** perubahan realisasi dibanding bulan sebelumnya dan bulan sama tahun sebelumnya.
   - **Perbandingan Entitas:** nilai lintas entitas.
   - **Per Akun:** nilai, capaian, kontribusi menurut akun.
   - **Drill-Down:** pohon akun dengan agregat.
   - **Deteksi Anomali:** nilai realisasi dengan skor-z absolut lebih dari 2,5; maksimal 50 hasil.
   - **Proyeksi:** proyeksi akhir bulan dari rata-rata realisasi harian dan kebutuhan harian menuju target.
   - **Heatmap:** ringkasan entitas dan bulan.
4. Gunakan **Export Excel** atau **Export PDF** untuk tab yang didukung oleh switch ekspor.

Proyeksi membatasi tanggal akhir hingga hari ini. Ekspor secara eksplisit menangani tren, MoM/YoY, perbandingan, per akun, anomali, dan drill-down. Untuk tab proyeksi/heatmap, controller ekspor jatuh ke cabang tren; jangan menganggap hasil ekspor tab tersebut adalah konten tab yang sedang dilihat.

`/dashboard/analisis` merupakan halaman berbeda: controller memakai `AnalisisService` untuk membentuk chart per akun dari data dan menunjukkan ringkasan. Route ini juga hanya untuk admin/super admin.

## 4.8 Master Data dan CRUD Administrasi

Modul-modul berikut hanya tersedia bagi admin/super admin. Pola umum: buka daftar, gunakan pencarian/filter yang tersedia, pilih **Tambah**, isi form, simpan; edit memperbarui record, hapus menghapus permanen kecuali ada guard relasi.

| Modul | Langkah dan aturan khusus |
|---|---|
| Entitas | Isi kode, nama, induk opsional, aktif. Kode unik; tidak dapat menghapus induk yang masih memiliki anak atau entitas dengan data T&R. |
| Akun | Isi kode, nama, induk opsional, urutan numerik bertingkat (contoh `1,2`), operasi `+`/`-`, grup, status `Y`/`N`, keterangan. Kode unik; induk tidak boleh sama dengan dirinya; akun yang masih memiliki anak/data T&R tidak dapat dihapus. |
| Akun lain | Isi kode, nama, keterangan, status. Kode unik; status default aktif saat create/update jika tidak dikirim. |
| Produk | Isi kode, nama, harga dan keterangan. Harga numerik nonnegatif. |
| Penjualan | Pilih tanggal, entitas cabang, produk, jumlah, harga satuan, keterangan. Nomor dibuat `PJ-YYYYMMDD-XXXX`; total dihitung dari jumlah × harga satuan. Data ini terpisah dari T&R. |
| Issue | Isi tanggal, uraian, status; bulan/tahun dihitung dari tanggal dan pembuat diisi dari user aktif. Filter status/tahun/bulan/user tersedia. |
| Tugas | Isi tanggal, uraian dan status; bulan/tahun dihitung, pembuat diisi saat create. |
| Komplain | Isi tanggal, uraian, kategori, prioritas, sumber, status; bulan/tahun dihasilkan otomatis. |
| Users | Isi nama, email, level, status aktif, entitas terkait, dan password (wajib saat create; saat edit opsional tetapi harus dikonfirmasi jika diisi). Tidak dapat menghapus diri sendiri atau super admin aktif terakhir. |

Status Issue/Tugas/Komplain: `0 Open`, `1 Proses`, `2 Selesai`, `3 Batal`.

## 4.9 Konversi Tanggal Hijriah

**Penggunaan konversi:** halaman form `/konversi/` menyediakan arah Masehi→Hijriah atau Hijriah→Masehi; endpoint `/konversi/ajax?tanggal=YYYY-MM-DD` menyediakan pencarian Masehi→Hijriah. Hasil hanya tersedia jika pemetaan tanggal telah ada pada tabel `konversi_tanggal`.

**Pengelolaan pemetaan (admin):** di menu **Konversi Tanggal**, filter/cari baris, tambah satu rentang bulan, edit satu hari, atau hapus satu/beberapa hari. Input rentang menerima paling banyak 30 hari, nama bulan Hijriah harus cocok dengan daftar yang dikenal, tahun 1400–1500, dan tanggal Masehi/Hijriah tidak boleh duplikat.

Untuk input satu bulan, sistem menomori hari Hijriah dari 1 sesuai urutan tanggal Masehi yang diberikan; tanggal 29/30, jeda kalender, dan kecocokan astronomis tidak dihitung otomatis. Hasil tidak ditemukan akan dikembalikan sebagai array kosong/pesan “tidak ditemukan”.

**Perlu Verifikasi:** route `/konversi/` memanggil view `konversi.form`, tetapi file view tersebut tidak ada pada daftar source. Lebih mendasar, repository tidak memiliki migration atau seeder untuk tabel `konversi_tanggal`. Ketersediaan tabel/data di lingkungan target belum dapat dipastikan dari source.

## 4.10 AI

Endpoint `POST /ai/analisis` memvalidasi prompt (maks. 2.000 karakter), konteks opsional (maks. 1.000), dan objek data grafik dengan label/dataset. Jika `AI_ENDPOINT` kosong, API mengembalikan `success=false`. Jika terkonfigurasi, payload dikirim dengan format yang dipilih berdasarkan URL endpoint. Timeout default 120 detik.

**Catatan penggunaan:** `DashboardController` mengembalikan view `dashboard`, sedangkan tombol/modal dan JavaScript AI berada pada `dashboard.blade-ai.php`. View AI tersebut tidak dipilih oleh controller aktif. Karena itu, integrasi backend tersedia tetapi pemanggilan dari UI dashboard aktif belum terbukti terhubung.

## 4.11 Penanganan Error dan Validasi

- FormRequest atau `$request->validate()` menolak input tidak valid dan mengembalikan pesan validasi ke halaman.
- Layout menampilkan ringkasan error validasi dan pesan flash error/success.
- Route yang tidak memenuhi role menghasilkan HTTP 403; halaman/data yang tidak ditemukan mengikuti 404 Laravel.
- Endpoint AJAX dapat menghasilkan JSON; akun tak ditemukan pada preview akun utama menghasilkan 404.
- Impor dan API grafik mencatat exception ke log dan mengembalikan pesan kegagalan.
- Tidak ditemukan konfigurasi handler exception khusus pada bootstrap; penanganan umum Laravel digunakan.

---

# BAB V — BUSINESS PROCESS FLOW

## 5.1 Alur Utama Aplikasi dan Role

```mermaid
flowchart TD
    A[Pengguna membuka aplikasi] --> B{Sudah login?}
    B -- Tidak --> C[Form login]
    C --> D{Email/password valid?}
    D -- Tidak --> E[Tampilkan pesan validasi/login]
    E --> C
    D -- Ya --> F[Regenerasi session]
    B -- Ya --> G[Dashboard]
    F --> G
    G --> H{Level super admin/admin?}
    H -- Tidak --> I[Dashboard, grafik, input dan data T&R]
    H -- Ya --> J[Menu admin: master, impor, grafik, analisis, user]
    I --> K[Logout]
    J --> K
    K --> L[Invalidate session dan token CSRF]
```

Pemeriksaan status aktif akun tidak menjadi cabang proses login karena blok tersebut dikomentari.

## 5.2 Pencatatan Target dan Realisasi Akun Utama

```mermaid
flowchart TD
    A[Pengguna login] --> B[Pilih entitas, akun aktif, rentang tanggal]
    B --> C{Target atau realisasi?}
    C -- Target --> D[Pilih mode dan nilai total]
    D --> E{Mode}
    E -- Bulanan --> F[Bagi rata per hari; sisa pada hari terakhir]
    E -- Harian --> G[Ulangi nilai untuk setiap hari]
    F --> H[Transaksi database: update target yang ada atau insert]
    G --> H
    C -- Realisasi --> I[Ambil preview tanggal, target dan realisasi]
    I --> J[Validasi nilai harian nonnegatif]
    J --> K[Transaksi database: update atau insert per hari]
    H --> L[Daftar Target & Realisasi]
    K --> L
    L --> M{Edit atau hapus satu baris?}
    M -- Edit --> N[Validasi dan update satu record]
    M -- Hapus --> O[Delete permanen satu record]
    M -- Tidak --> P[Selesai]
```

## 5.3 Akun Lain

```mermaid
flowchart TD
    A[Pengguna login] --> B[Pilih entitas, akun lain aktif dan rentang]
    B --> C{Target sudah ada dengan nilai positif?}
    C -- Ya --> D[Tolak input target dan tampilkan tanggal]
    C -- Tidak --> E[Hitung nilai harian]
    E --> F[Transaksi updateOrCreate target harian]
    F --> G[Input realisasi]
    G --> H{Semua tanggal punya nilai dan target positif?}
    H -- Tidak --> I[Tolak dan tampilkan tanggal bermasalah]
    H -- Ya --> J[Transaksi update realisasi]
    J --> K{Realisasi lama positif dan input baru nol/kosong?}
    K -- Ya --> L[Lewati baris; laporkan tanggal]
    K -- Tidak --> M[Simpan nilai]
    L --> N[Ringkasan proses]
    M --> N
```

## 5.4 Import Spreadsheet

```mermaid
flowchart TD
    A[Admin pilih entitas dan file] --> B{Format dan ukuran valid?}
    B -- Tidak --> C[Tampilkan error validasi]
    B -- Ya --> D[Simpan file sementara]
    D --> E[Baca heading dan baris]
    E --> F[Validasi master, tanggal, angka, duplikat]
    F --> G[Simpan hasil valid/error di cache 30 menit]
    G --> H[Preview]
    H --> I{Konfirmasi?}
    I -- Tidak --> J[Unduh template/error atau tinggalkan sesi]
    I -- Ya --> K{Token tersedia dan pemilik sama?}
    K -- Tidak --> L[403 atau sesi kadaluarsa]
    K -- Ya --> M[Transaksi simpan semua baris valid]
    M --> N[Hapus cache dan file sementara]
    N --> O[Tampilkan jumlah baru/diperbarui]
```

## 5.5 Grafik dan Analisis

```mermaid
flowchart TD
    A[Admin membuat/mengubah setting grafik] --> B[Validasi setting dan simpan]
    B --> C[Dashboard/Grafik mengambil setting aktif]
    C --> D[Browser meminta endpoint JSON per setting]
    D --> E[Controller memfilter tanggal, entitas, akun dan mode]
    E --> F[Agregasi target/realisasi]
    F --> G[Chart.js menampilkan grafik]
    H[Admin membuka Analisis] --> I[Pilih tab, entitas, rentang]
    I --> J[Service menjalankan perhitungan tab]
    J --> K[View menampilkan tabel/grafik]
    K --> L[Ekspor Excel/PDF untuk tab yang ditangani]
```

## 5.6 Proses Role dan Otorisasi

```mermaid
flowchart LR
    A[Request halaman] --> B{Middleware auth}
    B -- Guest --> C[Redirect ke login]
    B -- Login --> D{Route memakai middleware level?}
    D -- Tidak --> E[Route dapat diakses semua user login]
    D -- Ya --> F{level super admin/admin?}
    F -- Ya --> G[Controller dijalankan]
    F -- Tidak --> H[HTTP 403]
```

`user_entitas` dan helper `kdEntitasDiizinkan()` tidak dipakai sebagai pemeriksaan pada route/controller yang ditelusuri; akses entitas tidak menjadi filter pada flow aktual.

---

# BAB VI — HAK AKSES DAN ROLE

## 6.1 Role yang Didefinisikan

`User::LEVELS` mendefinisikan `super admin`, `admin`, `analis`, `owner`, dan `user`. Middleware level hanya membedakan `super admin` dan `admin` sebagai grup administrasi. Tidak ditemukan route yang secara khusus memberi hak berbeda antara super admin dan admin.

## 6.2 Matriks Akses Route

| Area | super admin | admin | analis | owner | user |
|---|:---:|:---:|:---:|:---:|:---:|
| Dashboard | Ya | Ya | Ya | Ya | Ya |
| Lihat grafik | Ya | Ya | Ya | Ya | Ya |
| Input/lihat/edit/hapus T&R utama | Ya | Ya | Ya | Ya | Ya |
| Input/lihat/edit/hapus T&R akun lain | Ya | Ya | Ya | Ya | Ya |
| Konversi Hijriah (form/AJAX) | Ya | Ya | Ya | Ya | Ya |
| Master entitas/akun/akun lain | Ya | Ya | Tidak | Tidak | Tidak |
| Produk/penjualan/issue/tugas/komplain | Ya | Ya | Tidak | Tidak | Tidak |
| Impor kedua jenis realisasi | Ya | Ya | Tidak | Tidak | Tidak |
| Setting grafik dan manajemen user | Ya | Ya | Tidak | Tidak | Tidak |
| `/analisis`, `/dashboard/analisis`, `/ai/analisis` | Ya | Ya | Tidak | Tidak | Tidak |
| Master konversi tanggal | Ya | Ya | Tidak | Tidak | Tidak |

Semua area di atas tetap memerlukan login, kecuali form login. Tabel mencerminkan middleware route, bukan link yang terlihat di sidebar. Sidebar menampilkan link **Analisis** dan link impor kepada semua user; pengguna non-admin yang mengikutinya akan menerima 403.

## 6.3 Batasan dan Perbedaan Hak

- `User::isAdmin()` bernilai benar untuk `super admin` dan `admin`; dipakai untuk menampilkan bagian menu administrasi.
- `User::isAnalis()`, `isOwner()`, `isSuperAdmin()`, dan `kdEntitasDiizinkan()` tersedia sebagai helper, tetapi tidak ditemukan sebagai otorisasi route pada flow modul.
- `user_entitas` dapat menyimpan entitas yang ditugaskan kepada user, tetapi query daftar/input dan controller tidak membatasi data dengan daftar tersebut. Semua user login dapat memilih entitas yang dikirim dari master.
- Form admin dapat menetapkan level mana pun yang terdaftar, termasuk `super admin`; tidak ditemukan aturan agar admin biasa tidak dapat membuat/mengubah super admin.
- Field status aktif user dapat diubah, tetapi status itu tidak dipakai untuk menolak login.

---

# BAB VII — DATABASE DAN PENGELOLAAN DATA

## 7.1 Tabel Aplikasi

| Tabel | Fungsi dan kolom utama | Relasi / aturan |
|---|---|---|
| `users` | Identitas login: `name`, `email`, `password`, `level`, `aktif`, remember token, timestamp | Email unik; password di-hash melalui cast model |
| `user_entitas` | Penugasan user-entitas | FK ke `users` dan `entitas`; kombinasi unik; helper belum diterapkan sebagai pembatas akses |
| `entitas` | Master entitas: kode, nama, `induk`, keterangan | Kode string sebagai PK; induk ke entitas; delete restrict pada induk terkait |
| `akun` | Master akun bertingkat: kode, nama, induk, `urutan`, operasi, grup, aktif | Kode string sebagai PK; self-FK induk; `+`/`-`; kode migration 5 karakter |
| `target_realisasi` | Nilai harian target/realisasi, entitas, akun, tanggal, keterangan | FK entitas/akun; unik `(kd_entitas,kd_akun,tanggal)` |
| `akun_lain` | Master akun terpisah tanpa hierarki | Kode string sebagai PK |
| `target_realisasi_akun_lain` | Nilai harian target/realisasi akun lain | FK entitas/akun lain; unik `(kd_entitas,kd_akun_lain,tanggal)` |
| `produk` | Master kode, nama, harga, keterangan | Kode string sebagai PK |
| `penjualan` | Nomor transaksi, tanggal, entitas, produk, qty, harga, total, pembuat | Nomor unik; FK entitas/produk/user; total dihitung controller |
| `issue` | Uraian, user, tanggal, bulan, tahun, status | FK `kd_user` ke user, null saat user dihapus |
| `tugas` | Uraian, user, tanggal, bulan, tahun, status | `kd_user` string(5), tidak ada FK migration; model memiliki relasi User |
| `komplain` | Uraian, kategori, prioritas, sumber, user, tanggal, bulan, tahun, status | `kd_user` string(5), tidak ada FK migration; model memiliki relasi User |
| `setting_grafik` | Kode/judul, jenis/mode/periode, filter, opsi JSON, urutan, aktif | Kode unik; kolom akun/entitas tidak memiliki FK migration |
| `konversi_tanggal` | Dipakai untuk pemetaan tanggal Masehi dan Hijriah | **Tidak ditemukan migration atau seeder di repository** |

Model `TargetRealisasi` juga memasukkan kolom `sumber` ke `$fillable`, tetapi migration `target_realisasi` tidak membuat kolom itu. Tidak ditemukan penggunaan `sumber` pada alur pencatatan utama saat ini.

## 7.2 Tabel Infrastruktur Laravel

Migration juga membuat tabel bawaan framework:

- `password_reset_tokens` (tidak ditemukan UI/alur reset password aplikasi).
- `sessions` (menyimpan session bila driver database digunakan).
- `cache`, `cache_locks` (termasuk kebutuhan cache draft impor bila driver database digunakan).
- `jobs`, `job_batches`, `failed_jobs` (infrastruktur queue; tidak ditemukan job aplikasi khusus pada source yang ditelusuri).

## 7.3 Penyimpanan dan Pengambilan Data

- Model target utama menyimpan satu record per hari dengan unique key entitas-akun-tanggal. Target/realisasi manual memakai transaksi database saat menghasilkan rentang tanggal.
- Service akun membaca baris mentah, menjumlahkan child account ke parent, lalu mengirim roll-up ke dashboard atau analisis. Nilai yang dibaca sebagai `null` diperlakukan sebagai nol pada agregasi.
- Akun lain disimpan pada tabel tersendiri, dengan validasi dan perlindungan overwrite pada controller input realisasi.
- User dan entitas berelasi many-to-many melalui `user_entitas`; saat user disimpan/diperbarui, relasi di-sync dalam transaksi.
- Impor menggunakan temporary file di disk lokal serta hasil preview pada cache; commit data dilakukan dalam satu transaksi.
- `penjualan.total` disimpan sebagai angka desimal dan dihitung dari `qty × harga_satuan`; tabel ini tidak masuk dalam query dashboard finansial yang ditemukan.
- Hapus T&R dan sebagian besar CRUD adalah hard delete. Penghapusan entitas/akun mempunyai pemeriksaan dependensi di controller dan constraint foreign key database.

## 7.4 Validasi Penting

- Kode master harus unik; foreign key pilihan entitas/akun/produk harus merujuk ke master.
- Tanggal akhir harus sama atau setelah tanggal awal pada form rentang.
- Nilai target/realisasi form manual harus numerik dan minimal nol.
- Target/realisasi main dapat ditulis per hari; record unik mencegah duplikat kombinasi yang sama.
- Impor mendukung parsing angka bertanda titik/koma dan prefiks `Rp`; parser memperbolehkan angka negatif, tidak seperti validasi form manual.
- Pemetaan Hijriah menolak rentang lebih dari 30 hari, tanggal Masehi/Hijriah duplikat, bulan tak dikenal, dan tahun di luar 1400–1500.

---

# BAB VIII — CATATAN TEKNIS DAN KETERBATASAN

## 8.1 Temuan Aktual

1. **Migration tabel kalender tidak tersedia.** `KonversiTanggal`, controller, dan query memakai tabel `konversi_tanggal`, tetapi tidak ditemukan migration/seeder pembuatnya. Fitur kalender dan query daftar T&R yang melakukan join setelah mendeteksi tabel berpotensi gagal bila skema belum disediakan di luar repository. **Perlu Verifikasi** pada database target.
2. **View konversi form tidak ditemukan.** Route `GET /konversi/` mengembalikan `view('konversi.form')`; tidak ada file `resources/views/konversi/form.blade.php` pada repository. Endpoint AJAX terpisah tetap didefinisikan.
3. **UI AI dashboard belum terhubung oleh view aktif.** Controller mengembalikan `dashboard.blade.php`; tombol dan JavaScript AI ada di `dashboard.blade-ai.php`. Backend AI tersedia, tetapi UI tersebut tidak dipakai dashboard aktif.
4. **Tautan sidebar dan middleware berbeda.** Link impor dan Analisis tampil di luar pemeriksaan `isAdmin()`, tetapi route-nya berada di grup `level:super admin,admin`; role lain dapat melihat link namun mendapatkan 403.
5. **Penugasan entitas bukan pembatas akses.** Helper `kdEntitasDiizinkan()` dan tabel `user_entitas` ada, tetapi tidak digunakan oleh controller/rute untuk memfilter data. Pengecekan impor juga bergantung pada method `bolehAksesEntitas` yang tidak ditemukan pada `User`.
6. **Status aktif user tidak ditegakkan saat autentikasi.** Pemeriksaan ada dalam komentar, sehingga user nonaktif tetap dapat mencoba login dan berhasil bila kredensial benar.
7. **Schema/field user operasional tidak konsisten.** `issue.kd_user` bertipe unsigned integer dan memiliki FK, sementara `tugas.kd_user` serta `komplain.kd_user` bertipe `string(5)` tanpa FK. Model ketiganya merelasikan `kd_user` ke `users.id`; ID user di atas lima karakter berisiko tidak cocok/terpotong pada dua tabel tersebut.
8. **Akun input manual dan import berbeda.** Form manual menampilkan semua akun aktif dan hanya memvalidasi status aktif. Import akun utama menolak akun yang memiliki anak. Service juga menyediakan aturan akun leaf untuk API pilihan, tetapi aturan itu tidak diberlakukan oleh validasi `storeTarget`/`storeRealisasi`.
9. **Fallback entitas berbeda dari seed.** Dashboard dan analisis utama memakai `101` sebagai fallback, sedangkan `EntitasSeeder` membuat `C0` hingga `C8`. Perlu memastikan master produksi memiliki kode yang sesuai.
10. **Ekspor tab tidak lengkap.** UI menawarkan export untuk tab aktif, tetapi switch ekspor tidak menangani `proyeksi` dan `heatmap`; keduanya jatuh ke data tren.
11. **Teks validasi password tidak konsisten.** Rule minimal 5 karakter sementara pesan kustom menyebut minimal 6.
12. **Konversi bulan Hijriah adalah pemetaan manual.** Input rentang menomori hari mulai 1 dan memetakan rentang Masehi secara berurutan; tidak ada kalkulasi kalender astronomis otomatis.
13. **AI memerlukan dependensi operasional.** Endpoint harus ditentukan, kredensial API key mungkin diperlukan, timeout default 120 detik dan sertifikat `storage/app/ai-ca.pem` dipakai untuk verifikasi TLS. Kegagalan layanan menghasilkan respons error dan log.
14. **Chart di `/grafik` memerlukan CDN eksternal.** Halaman tersebut memuat Chart.js dari jsDelivr selain aset lokal yang dipakai layout/dashboard.
15. **Service grafik duplikatif/tidak terpakai.** `GrafikService` berisi banyak generator grafik, tetapi pencarian referensi menunjukkan controller/view memakai `SettingGrafikController::apiData`, bukan service itu. Jenis grafik pada form `line/bar/area/pie/doughnut` dan pilihan mode perbandingan juga bukan daftar `jenis_grafik` internal di `GrafikService`.
16. **Cakupan pengujian minimal.** File test yang ada hanya tes contoh: satu tes route `/` dan satu tes boolean. Tes route mengharapkan status 200, sementara route `/` untuk guest mengalihkan ke login; ekspektasi tersebut tidak selaras dengan implementasi route. Tidak ditemukan tes khusus modul, integrasi database, impor, role, atau perhitungan.
17. **Seeder grafik tidak dijalankan oleh seeder utama.** `SettingGrafikSeeder` menyediakan konfigurasi awal, tetapi `DatabaseSeeder` hanya memanggil seeder entitas dan akun. Grafik awal tidak dijamin tersedia kecuali seeder grafik dijalankan terpisah atau setting dibuat lewat UI.
18. **README belum menjadi panduan sistem.** README berisi deskripsi dan petunjuk generik Laravel, bukan instalasi khusus Bindaud, konfigurasi akun, skema kalender, atau alur bisnis.

## 8.2 Fitur yang Terlihat Terimplementasi

Route, controller, model, service, dan view implementasi ditemukan untuk autentikasi, dashboard, CRUD target/realisasi dua jenis akun, impor spreadsheet dua jenis, setting grafik/API grafik, analisis dan ekspor sebagian tab, master data, penjualan, issue/tugas/komplain, pengelolaan user, dan konversi tanggal. Keberhasilan operasional tetap bergantung pada database, konfigurasi, dan data yang sesuai.

## 8.3 Fitur yang Belum Dapat Dipastikan / Belum Terhubung

- Ketersediaan tabel serta data `konversi_tanggal` di lingkungan target.
- Ketersediaan entitas berkode `101` pada database yang digunakan.
- Ketersediaan endpoint AI, model, key, dan CA certificate; selain itu UI dashboard AI aktif belum tersambung.
- Penggunaan dashboard analisis `/dashboard/analisis` dari navigasi pengguna; route dan view ada, tetapi tidak ditemukan link di layout.
- Alur reset password, email, queue job bisnis, notifikasi, atau integrasi AWS/Slack; konfigurasi skeleton ada tetapi alur pemakaiannya tidak ditemukan.
- Penggunaan relasi `user_entitas` untuk pembatasan data.
- Penggunaan `GrafikService` dan field `target_realisasi.sumber`.
- Ketepatan analisis historis/proyeksi secara bisnis; source menerapkan perhitungan tertentu, tetapi tidak ditemukan test pembanding atau spesifikasi bisnis.

## 8.4 Rekomendasi Pengembangan (Bukan Kondisi Saat Ini)

- Tambahkan migration dan seed/strategi pengisian `konversi_tanggal`; pastikan deployment menjalankannya.
- Selaraskan route/menu terhadap role, dan tetapkan kebijakan akses entitas sebelum mengandalkan assignment `user_entitas`.
- Tegakkan status aktif akun pada login dan selaraskan pesan password dengan rule validasi.
- Selaraskan tipe `kd_user` pada issue/tugas/komplain dengan `users.id`, kemudian tambahkan foreign key yang sesuai.
- Selaraskan daftar akun leaf antara form manual, API pilihan, dan impor.
- Lengkapi ekspor proyeksi/heatmap atau sembunyikan tombol ekspor untuk tab yang belum didukung.
- Tentukan satu implementasi generator grafik yang aktif, dan hapus atau integrasikan service yang tidak digunakan setelah verifikasi.
- Hubungkan UI AI aktif hanya jika fitur memang dikehendaki, dokumentasikan konfigurasi endpoint/CA, dan lindungi data yang dikirim ke pihak eksternal.
- Tambahkan test terarah untuk autentikasi/role, CRUD dan guard hapus, konsolidasi, distribusi nilai, impor preview-konfirmasi, serta tab analisis.
- Ganti README generik dengan petunjuk instalasi, konfigurasi, migration/seed, role, dan batasan aplikasi yang sudah diverifikasi.

---

**Acuan implementasi utama:** `routes/web.php`, `app/Http/Controllers`, `app/Http/Requests`, `app/Services`, `app/Models`, `database/migrations`, `database/seeders`, dan `resources/views`. Dokumen ini tidak mengubah atau menyatakan bahwa konfigurasi produksi telah diverifikasi.
