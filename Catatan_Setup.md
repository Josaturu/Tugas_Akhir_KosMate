# 📒 Catatan Setup Environment Development

> Catatan ini dibuat agar mudah dimengerti oleh programmer pemula.
> Semua langkah menggunakan **Windows** sebagai sistem operasi.

---

## Daftar Isi

1. [Setup Android SDK Manual (Tanpa Android Studio)](#1-setup-android-sdk-manual-tanpa-android-studio)
2. [Menjalankan Proyek Laravel yang Baru Di-clone](#2-menjalankan-proyek-laravel-yang-baru-di-clone)
3. [Setup Local Tunnel (Agar API Bisa Diakses dari HP)](#3-setup-local-tunnel-agar-api-bisa-diakses-dari-hp)

---

## 1. Setup Android SDK Manual (Tanpa Android Studio)

Android Studio itu berat dan memakan banyak ruang penyimpanan. Jika laptop Anda tidak kuat, Anda bisa menginstal **Android SDK secara manual** menggunakan Command Line Tools saja.

### Kebutuhan yang Harus Diinstal

| No | Software | Fungsi | Link Download |
|----|----------|--------|---------------|
| 1 | **Flutter SDK** | Framework utama untuk membuat aplikasi mobile | [flutter.dev](https://docs.flutter.dev/get-started/install/windows) |
| 2 | **Java JDK 17** | Dibutuhkan oleh Android SDK untuk berjalan | [Microsoft OpenJDK 17](https://learn.microsoft.com/en-us/java/openjdk/download#openjdk-17) |
| 3 | **Android Command Line Tools** | Pengganti Android Studio (versi ringan) | [developer.android.com](https://developer.android.com/studio) *(scroll ke bawah, cari "Command line tools only")* |

---

### Langkah 1: Instal Flutter SDK

1. Download file `.zip` Flutter SDK dari situs resminya.
2. Ekstrak ke folder yang mudah ditemukan, misalnya: `C:\Users\NamaAnda\flutter`.
3. Tambahkan ke **Environment Variables (PATH)**:
   - Tekan tombol `Windows` > ketik `Environment Variables` > pilih "Edit the system environment variables".
   - Klik **Environment Variables...** di kanan bawah.
   - Di bagian **User variables**, klik ganda **Path** > klik **New**.
   - Tambahkan: `C:\Users\NamaAnda\flutter\bin`
   - Klik OK semua.
4. Buka terminal baru (CMD), ketik `flutter doctor` untuk memastikan Flutter terbaca.

---

### Langkah 2: Instal Java JDK 17

1. Download file `.msi` dari link di atas (pilih Windows x64).
2. Buka file `.msi` dan klik Next terus sampai selesai.
3. Tambahkan **JAVA_HOME** ke Environment Variables:
   - Buka pengaturan **Environment Variables** (sama seperti langkah di atas).
   - Di bagian **System variables**, klik **New**.
     - Variable name: `JAVA_HOME`
     - Variable value: `C:\Program Files\Microsoft\jdk-17.x.x.x-hotspot` *(sesuaikan dengan versi Anda)*
   - Edit variabel **Path**, tambahkan baris baru: `%JAVA_HOME%\bin`
4. Sambungkan Flutter ke Java:
   ```
   flutter config --jdk-dir "C:\Program Files\Microsoft\jdk-17.x.x.x-hotspot"
   ```

> **💡 Tips:** Untuk mengetahui lokasi persis folder JDK, buka File Explorer dan masuk ke `C:\Program Files\Microsoft\`. Cari folder yang namanya berawalan `jdk-17`.

---

### Langkah 3: Instal Android SDK (Command Line Tools)

1. Download file `.zip` Command Line Tools dari link di atas.
2. Buat struktur folder berikut di drive C:
   ```
   C:\Android\
   └── cmdline-tools\
       └── latest\
           ├── bin\        ← (berisi sdkmanager.bat, dll)
           ├── lib\
           └── source.properties
   ```

   > ⚠️ **PENTING:** Saat mengekstrak file `.zip`, biasanya folder akan "berlipat ganda" menjadi `cmdline-tools\cmdline-tools\bin\...`. Pastikan Anda memindahkan isi folder `bin`, `lib`, dll langsung ke dalam folder `latest\`. Folder `bin` harus berada persis di: `C:\Android\cmdline-tools\latest\bin\`

3. Tambahkan **ANDROID_HOME** ke Environment Variables:
   - Buka pengaturan **Environment Variables**.
   - Di bagian **User variables**, klik **New**.
     - Variable name: `ANDROID_HOME`
     - Variable value: `C:\Android`
   - Edit variabel **Path**, tambahkan dua baris baru:
     - `C:\Android\cmdline-tools\latest\bin`
     - `C:\Android\platform-tools`

4. Buka terminal (CMD) baru, arahkan ke folder `C:\Android\cmdline-tools\latest\bin`, lalu download komponen SDK:
   ```
   sdkmanager --sdk_root=C:\Android "platform-tools"
   sdkmanager --sdk_root=C:\Android "platforms;android-36"
   sdkmanager --sdk_root=C:\Android "build-tools;28.0.3"
   ```

   > 💡 Angka versi (`android-36`, `28.0.3`) bisa berubah tergantung versi Flutter Anda. Jalankan `flutter doctor` untuk melihat versi yang diminta.

5. Sambungkan Flutter ke Android SDK:
   ```
   flutter config --android-sdk "C:\Android"
   ```

6. Setujui lisensi Android:
   ```
   flutter doctor --android-licenses
   ```
   *(Tekan `y` lalu Enter untuk setiap pertanyaan yang muncul)*

---

### Langkah 4: Verifikasi Semua Sudah Siap

Buka terminal baru dan jalankan:
```
flutter doctor
```

Hasil yang diharapkan (minimal):
```
[√] Flutter
[√] Windows Version
[√] Android toolchain    ← Ini yang paling penting!
[√] Connected device
[√] Network resources
```

> ⚠️ Tanda `[X]` pada **Chrome** dan **Visual Studio** boleh diabaikan jika Anda hanya membuat aplikasi Android.

---

### Langkah 5: Menyiapkan HP Fisik untuk Testing

Karena tidak menginstal Android Studio, Anda tidak punya Emulator. Gunakan **HP Android fisik** sebagai gantinya:

1. Buka **Pengaturan** di HP > **Tentang Ponsel** (About Phone).
2. Ketuk **Nomor Bentukan (Build Number)** sebanyak **7 kali** berturut-turut.
3. Kembali ke Pengaturan > cari **Opsi Pengembang** (Developer Options).
4. Aktifkan **USB Debugging**.
5. Sambungkan HP ke laptop menggunakan kabel USB.
6. Jika muncul pop-up izin di layar HP, pilih **"Izinkan / Allow"**.

---

## 2. Menjalankan Proyek Laravel yang Baru Di-clone

Ketika Anda baru saja mendownload atau meng-clone sebuah proyek Laravel dari GitHub, proyek tersebut **belum bisa langsung dijalankan**. Anda harus melakukan beberapa langkah persiapan terlebih dahulu.

### Kebutuhan yang Harus Sudah Terinstal

| No | Software | Fungsi | Cara Cek |
|----|----------|--------|----------|
| 1 | **PHP** | Bahasa pemrograman utama Laravel | Ketik `php -v` di terminal |
| 2 | **Composer** | Pengelola pustaka/library PHP | Ketik `composer -v` di terminal |
| 3 | **MySQL / MariaDB** | Database untuk menyimpan data | Bisa pakai Laragon, XAMPP, dll |

> 💡 Jika Anda menggunakan **Laragon**, semua kebutuhan di atas sudah terinstal otomatis.

---

### Langkah-Langkah Menjalankan Laravel

#### 1. Buka Terminal di Folder Proyek Laravel
Masuk ke folder proyek Laravel Anda melalui terminal (CMD).

#### 2. Pastikan Ekstensi PHP `zip` Aktif
Buka file `php.ini` yang digunakan oleh PHP Anda. Lokasi file bisa dilihat dari error message atau ketik `php --ini` di terminal.

Cari baris:
```ini
;extension=zip
```
Hapus tanda titik koma (`;`) menjadi:
```ini
extension=zip
```
Save file, lalu restart Laragon/XAMPP.

#### 3. Instal Dependensi (Library)
```
composer install
```
> Perintah ini mendownload semua pustaka/library yang dibutuhkan proyek. Tunggu sampai selesai 100% tanpa pesan merah.

#### 4. Buat File `.env`
Salin file `.env.example` menjadi `.env`:
```
copy .env.example .env
```

#### 5. Konfigurasi Database di File `.env`
Buka file `.env` dan ubah bagian database sesuai kebutuhan Anda:

**Jika ingin pakai MySQL (bisa dilihat di phpMyAdmin):**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```
> ⚠️ Anda harus membuat database `nama_database_anda` terlebih dahulu di phpMyAdmin secara manual.

**Jika ingin pakai SQLite (tanpa phpMyAdmin, file saja):**
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```
> Jika menggunakan SQLite, database akan disimpan di file `database/database.sqlite`. Data **tidak akan muncul di phpMyAdmin**.

#### 6. Generate App Key
```
php artisan key:generate
```

#### 7. Jalankan Migrasi Database
```
php artisan migrate
```
> Perintah ini membuat tabel-tabel yang dibutuhkan di dalam database Anda.

#### 8. (Opsional) Isi Data Awal (Seeder)
```
php artisan db:seed
```
> Perintah ini mengisi tabel dengan data contoh (jika tersedia di proyek).

#### 9. Jalankan Server Laravel
```
php artisan serve
```
> API/Website Anda sekarang berjalan di `http://127.0.0.1:8000`

---

### Ringkasan Perintah Laravel (Urutan Wajib)

```bash
composer install               # 1. Download semua library
copy .env.example .env          # 2. Buat file konfigurasi
php artisan key:generate        # 3. Buat kunci aplikasi
php artisan migrate             # 4. Buat tabel database
php artisan db:seed             # 5. (Opsional) Isi data awal
php artisan serve               # 6. Jalankan server
```

---

## 3. Setup Local Tunnel (Agar API Bisa Diakses dari HP)

Secara default, API Laravel yang berjalan di `http://127.0.0.1:8000` hanya bisa diakses dari laptop itu sendiri. Agar HP Anda (atau perangkat lain) bisa mengakses API tersebut, ada beberapa cara:

---

### Cara 1: WiFi yang Sama (Paling Mudah, Tanpa Install Apa-apa)

Jika HP dan laptop terhubung ke **WiFi / Hotspot yang sama**:

1. Buka CMD di laptop, ketik `ipconfig`, lalu cari **IPv4 Address** (contoh: `192.168.1.5`).
2. Jalankan Laravel dengan perintah:
   ```
   php artisan serve --host=0.0.0.0 --port=8000
   ```
3. Ubah Base URL di kode Flutter Anda menjadi:
   ```dart
   static const String baseUrl = "http://192.168.1.5:8000/api";
   ```
4. Selesai! HP bisa langsung mengakses API selama WiFi-nya sama.

> ⚠️ **Kekurangan:** Tidak bisa diakses jika HP dan laptop berbeda jaringan (misal HP pakai kuota data).

---

### Cara 2: LocalTunnel (`loca.lt`) — Gratis & Bisa Custom URL

**Kebutuhan:** Node.js harus sudah terinstal (`node -v` untuk mengecek).

1. Jalankan API Laravel:
   ```
   php artisan serve
   ```
2. Buka terminal baru, jalankan:
   ```
   npx localtunnel --port 8000 --subdomain kosmate-api
   ```
3. API Anda sekarang online di: `https://kosmate-api.loca.lt`
4. Base URL di Flutter:
   ```dart
   static const String baseUrl = "https://kosmate-api.loca.lt/api";
   ```

| Kelebihan | Kekurangan |
|-----------|------------|
| Gratis sepenuhnya | Kadang muncul halaman peringatan saat pertama diakses |
| Bisa custom subdomain (nama URL tetap) | Koneksi kadang tidak stabil |
| Tidak perlu daftar akun | Butuh Node.js |

> 💡 Jika perintah `npx` tidak dikenali, pastikan Node.js sudah masuk ke **PATH** di Environment Variables dan buka terminal baru.

---

### Cara 3: Ngrok — Populer & Stabil

**Kebutuhan:** Download [Ngrok](https://ngrok.com/download) dan buat akun gratis.

1. Jalankan API Laravel:
   ```
   php artisan serve
   ```
2. Buka terminal baru, arahkan ke folder tempat `ngrok.exe` berada, lalu jalankan:
   ```
   ngrok http 8000
   ```
3. Ngrok akan memberikan URL publik, contoh: `https://abcd-1234.ngrok-free.app`
4. Base URL di Flutter:
   ```dart
   static const String baseUrl = "https://abcd-1234.ngrok-free.app/api";
   ```

| Kelebihan | Kekurangan |
|-----------|------------|
| Sangat stabil | URL berubah setiap kali dimatikan (versi gratis) |
| Dashboard monitoring bawaan | Harus ubah kode Flutter setiap restart |
| Mudah digunakan | Perlu daftar akun |

---

### Cara 4: Cloudflare Tunnel — Paling Stabil & Cepat

**Kebutuhan:** Download [cloudflared](https://developers.cloudflare.com/cloudflare-one/connections/connect-networks/downloads/) (file `.exe` saja, tidak perlu instal).

1. Jalankan API Laravel:
   ```
   php artisan serve
   ```
2. Buka terminal baru, jalankan:
   ```
   cloudflared tunnel --url http://localhost:8000
   ```
3. Cloudflare akan memberikan URL publik, contoh: `https://xxx-yyy.trycloudflare.com`
4. Base URL di Flutter:
   ```dart
   static const String baseUrl = "https://xxx-yyy.trycloudflare.com/api";
   ```

| Kelebihan | Kekurangan |
|-----------|------------|
| Gratis sepenuhnya | URL berubah setiap kali dimatikan |
| Tidak perlu daftar akun | Harus ubah kode Flutter setiap restart |
| Paling stabil dan cepat | - |

---

### Cara 5: Expose (Khusus Laravel)

**Kebutuhan:** Composer harus sudah terinstal.

1. Instal Expose secara global:
   ```
   composer global require beyondcode/expose
   ```
2. Jalankan API Laravel:
   ```
   php artisan serve
   ```
3. Buka terminal baru, jalankan:
   ```
   expose share http://localhost:8000
   ```

| Kelebihan | Kekurangan |
|-----------|------------|
| Dibuat khusus untuk ekosistem Laravel | Perlu daftar akun untuk fitur lengkap |
| Mudah diinstal via Composer | Versi gratis memiliki batasan |

---

### Perbandingan Semua Metode Tunneling

| Metode | Gratis | Custom URL | Perlu Daftar | Stabilitas | Kemudahan |
|--------|--------|------------|--------------|------------|-----------|
| **WiFi Lokal** | ✅ | ❌ | ❌ | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐⭐ |
| **LocalTunnel** | ✅ | ✅ | ❌ | ⭐⭐⭐ | ⭐⭐⭐⭐ |
| **Ngrok** | ✅ | ❌ (Gratis) | ✅ | ⭐⭐⭐⭐ | ⭐⭐⭐⭐⭐ |
| **Cloudflare** | ✅ | ❌ | ❌ | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐ |
| **Expose** | ✅ (Terbatas) | ✅ | ✅ | ⭐⭐⭐⭐ | ⭐⭐⭐ |

> 💡 **Rekomendasi:**
> - Jika HP dan laptop WiFi-nya sama → Gunakan **WiFi Lokal** (Cara 1).
> - Jika butuh akses dari mana saja & URL tetap → Gunakan **LocalTunnel** (Cara 2).
> - Jika butuh koneksi paling stabil → Gunakan **Cloudflare Tunnel** (Cara 4).

---

## 📌 Catatan Penting

1. **Selalu buka terminal baru** setelah mengubah Environment Variables.
2. **Jangan lupa restart Laragon/XAMPP** setelah mengubah file `php.ini`.
3. **Base URL di kode Flutter harus selalu disesuaikan** dengan metode tunneling yang Anda gunakan.
4. **Simpan catatan ini** agar tidak perlu mencari ulang jika Anda lupa langkah-langkahnya di kemudian hari.
