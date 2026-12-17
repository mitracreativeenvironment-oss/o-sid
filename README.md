# O-SID — Mitra Creative Environment

Repository ini adalah implementasi dan pengembangan sistem informasi desa berbasis **[OpenSID](https://github.com/OpenSID/OpenSID)** yang dikelola oleh **Mitra Creative Environment** (`mitracreativeenvironment-oss/o-sid`), dilengkapi dengan tema kustom **`mce_soputan`** untuk kebutuhan portal desa modern, responsif, dan informatif (implementasi awal untuk **Desa Boyongpante**, Kec. Sinonsayang, Kab. Minahasa Selatan, Sulawesi Utara).

---

## Fitur & Kustomisasi Utama (`desa/themes/mce_soputan`)

- **Hero & Slider Interaktif**:
  - Efek transisi cross-fade + scale/blur halus antar slide artikel, serta animasi gerak kontinu (*Ken Burns* + *ambient drift*) ketika data slider belum diisi.
  - Ticker **Sekilas Info** terpasang di bagian atas hero dengan tampilan glassmorphism transparan.
- **Header & Navigasi**:
  - Header dock di bagian bawah hero saat awal dimuat dan otomatis menempel di atas (*sticky*) saat halaman digulir.
  - Latar belakang header dan menu transparan (`backdrop-filter`) dengan animasi canvas **Node / Constellation**.
- **Grid Ikon Fitur Dinamis**:
  - Tersusun satu baris dengan slider **Flickity** otomatis dan tombol navigasi manual saat jumlah ikon melebihi lebar layar.
  - Ikon otomatis tampil **hitam-putih (grayscale)** apabila menu/tautannya belum diaktifkan di OpenSID, dan berwarna penuh ketika menu aktif.
- **Responsif Mobile**:
  - Header mobile dilengkapi tombol menu drawer, tanggal/jam, cuaca, pencarian artikel, statistik pengunjung, pemilih warna tema, dan tautan login, serta navigasi bawah (*bottom bar*).
- **Halaman 404 / Menu Belum Terdaftar**:
  - Tampilan kartu error modern dengan ilustrasi SVG dan tombol navigasi cepat kembali ke beranda.

---

## Alur Pengelolaan Repository (Git)

Repository lokal ini terhubung dengan dua remote:

| Remote | URL | Fungsi |
| :--- | :--- | :--- |
| `origin` | `git@github.com-osid:mitracreativeenvironment-oss/o-sid.git` | Repository utama yang dikelola (**Mitra Creative Environment**) |
| `upstream` | `https://github.com/OpenSID/OpenSID.git` | Repository resmi **OpenSID** untuk mengambil pembaruan inti |

### 1. Menyimpan Perubahan ke GitHub (`origin`)
```powershell
git add .
git commit -m "Deskripsi perubahan"
git push origin umum
```

### 2. Mengambil Pembaruan dari OpenSID Asli (`upstream`)
```powershell
git fetch upstream
git merge upstream/umum
git push origin umum
```

### 3. Kebijakan `.gitignore`
Folder `desa/*` diabaikan agar konfigurasi database, berkas unggahan warga, dan cache lokal tidak ikut terunggah, **kecuali** tema kustom:
- `!desa/themes/`
- `!desa/themes/mce_soputan/`
- `!desa/themes/mce_soputan/**`

---

## Persyaratan & Instalasi Lokal

- **PHP** 8.1+ / 8.2+ (dengan ekstensi `mysqli`, `gd`, `mbstring`, `curl`, `zip`, `intl`)
- **MySQL / MariaDB**
- **Web Server** (Apache / Nginx / Laragon)

Langkah singkat:
1. Clone repository ini pada branch `umum`.
2. Salin atau sesuaikan konfigurasi desa di folder `desa/config/`.
3. Aktifkan tema **`mce_soputan`** melalui panel admin OpenSID (**Admin Web → Tema**).
4. Bersihkan cache aplikasi & view (`storage/framework/cache/data` dan `storage/framework/views`) setelah perubahan tema atau menu.

---

## Lisensi & Kredit

Proyek ini dibangun di atas **[OpenSID](https://github.com/OpenSID/OpenSID)** yang dirilis di bawah lisensi **GNU General Public License v3.0 (GPL-3.0)**.  
Kustomisasi tema dan pengelolaan repository ini dipelihara oleh **Mitra Creative Environment**.
