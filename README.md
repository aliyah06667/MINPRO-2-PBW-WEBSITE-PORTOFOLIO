# MINI PROJECT PEMOGRAMAN BERBASIS WEB (2) "PORTOFOLIO"

<img width="1897" height="862" alt="Screenshot 2026-02-28 211144" src="https://github.com/user-attachments/assets/20ea2249-5e3d-4d6a-8b5e-4770deec39d5" />

## Dibuat Oleh

Nama   : Aliyah Azzah Sekedang

NIM    : 2409116021

<details>
<summary><h2>📁 DESKRIPSI PROGRAM<h2></summary>
  
Website portfolio pribadi ini merupakan pengembangan dari tugas sebelumnya yang kini telah dibuat **dinamis menggunakan PHP dan database MySQL**.  

Website ini berfungsi sebagai personal branding platform yang menampilkan:
- Profil diri
- Professional skills
- Pengalaman
- Recent projects
- Certificates  

Seluruh data tersebut **tidak lagi ditulis langsung di kode**, melainkan diambil dari database sehingga lebih fleksibel dan mudah dikelola.

---
</details>

<details>
<summary><h2>📁 TEKNOLOGI YANG DIGUNAKAN<h2></summary>

Website ini dibuat menggunakan beberapa teknologi berikut:

- **HTML** : struktur halaman website  
- **CSS** : mengatur tampilan dan desain  
- **Bootstrap 5** : layout responsif dan komponen UI  
- **PHP** : menghubungkan website dengan database  
- **MySQL** : penyimpanan data  
- **JavaScript** : interaksi tambahan  
- **Google Fonts** : typography (Poppins, Pinyon Script, dll)

---
</details>

<details>
<summary><h2>📁 STRUKTUR FOLDER<h2></summary>

<img width="225" height="583" alt="image" src="https://github.com/user-attachments/assets/79639029-66a6-4009-b9f0-e5fa09909e3c" />


### Penjelasan:
- **index.php** : file utama yang menampilkan seluruh halaman dan mengambil data dari database  
- **config.php** : file koneksi ke database MySQL  
- **style.css** : file custom styling  
- **images/** : folder untuk menyimpan seluruh aset gambar  

---
</details>

<details>
<summary><h2>📁 STRUKTUR DATABASE<h2></summary>

Database yang digunakan bernama: ***portfolio_db***

Terdiri dari beberapa tabel:

### 1. **profile**
Menyimpan data utama pengguna
- name
- role
- description
- email
- image

### 2. **skills**
Menyimpan daftar skill
- name
- level

### 3. **projects**
Menyimpan data recent projects
- title
- image

### 4. **certificates**
Menyimpan data sertifikat
- title
- image

---
</details>

<details>
<summary><h2>📁 TAMPILAN SETIAP SECTION WEBSITE<h2></summary>

### 1️⃣ Navbar
Navbar berada di bagian paling atas dan bersifat fixed sehingga letaknya akan tetap di atas saat halaman di-scroll.

<img width="1899" height="67" alt="Screenshot 2026-02-28 213912" src="https://github.com/user-attachments/assets/efa228e0-6455-4555-a635-b271620d780b" /><br>

Berisi:
- Nama pemilik portfolio
- Menu navigasi:
  - Home
  - About Me
  - Certificates
- Icon dari Bootstrap Icons
  
Navbar akan menjadi hamburger menu (3 garis) pada saat dibuka dengan tampilan layar kecil.

### 2️⃣ Hero Section
Menampilkan section pertama kali muncul saat website dibuka.

<img width="1919" height="1018" alt="Screenshot 2026-02-28 212149" src="https://github.com/user-attachments/assets/963c80ed-a9a2-4579-b0f7-1143212f72df" /><br>

Berisi:
- Judul “Welcome To My Portfolio”
- Role / Jabatan (diambil dari Vue.js)
- Background image full screen
- Card dengan efek shadow dan rounded corner
  
### 3️⃣ About Us Section
Menampilkan data diri saya dalam bentuk beberapa kolom.

<img width="1919" height="1018" alt="Screenshot 2026-02-28 212117" src="https://github.com/user-attachments/assets/09a155e6-c9f1-4447-af94-eb56da14593c" /><br>

Berisi:
- Sisi Kiri:
  - Foto identity card
  - Deskripsi diri
  - Informasi kontak

- Sisi Kanan:
  - Professional Skills (progress bar)
  - Experience (daftar pengalaman)
  Layout menggunakan Bootstrap Grid System.
    
### 4️⃣ Certificates Section
Section ini terdiri dari dua bagian:

***Recent Projects***

<img width="1915" height="1019" alt="Screenshot 2026-02-28 212726" src="https://github.com/user-attachments/assets/32018a9b-4224-4b7d-b384-c11d8a2b0624" />
<br>
  
***Certificates***

<img width="1917" height="1023" alt="Screenshot 2026-02-28 212657" src="https://github.com/user-attachments/assets/2416404e-ac25-487b-a05b-8316298b097a" />
<br>

Ditampilkan dalam bentuk card grid (3 kolom pada layar besar).

Setiap card berisi:
- Gambar
- Judul
- Tombol “View Details”

### 5️⃣ Footer

Footer sederhana di bagian bawah halaman dengan warna gradient hijau dan teks copyright.

<img width="1899" height="82" alt="Screenshot 2026-02-28 221956" src="https://github.com/user-attachments/assets/3157c900-0aa4-49a8-8165-dad6bd3aa63c" />
---
</details>

<details>
<summary><h2>📁 PENJELASAN KODE UTAMA<h2></summary>

### 🔹 1. Koneksi Database (config.php)

~~~ Javascript
$conn = mysqli_connect("localhost", "root", "", "portfolio_db");
~~~

Kode ini digunakan untuk menghubungkan website dengan database MySQL.

Penjelasan:

- `localhost` : alamat server database (Laragon/XAMPP)
- `root` : username default MySQL
- `""` : password (kosong jika belum diatur)
- `portfolio_db` : nama database

Jika koneksi gagal, maka akan menampilkan pesan error.

### 🔹 2. Mengambil Data dari Database

~~~ Javascript
$profile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profile LIMIT 1"));
~~~

Kode ini digunakan untuk mengambil satu data profile dari database.

Penjelasan:

- `mysqli_query()` : menjalankan query SQL
- `SELECT * FROM profile` : mengambil data dari tabel profile
- `LIMIT 1` : hanya mengambil satu data
- `mysqli_fetch_assoc()` : mengubah hasil query menjadi array associative

~~~ Javascript
$skills = mysqli_query($conn, "SELECT * FROM skills");
$projects = mysqli_query($conn, "SELECT * FROM projects");
$certificates = mysqli_query($conn, "SELECT * FROM certificates");
~~~

Kode di atas digunakan untuk mengambil data dari masing-masing tabel.

### 🔹 3. Menampilkan Data Profile
~~~ Javascript
<?php echo $profile['name']; ?>
<?php echo $profile['role']; ?>
<?php echo $profile['description']; ?>
<?php echo $profile['email']; ?>
~~~

Kode ini digunakan untuk menampilkan data dari database ke halaman website.

Penjelasan:

- `$profile['name']` : mengambil nilai dari kolom name
- `echo` : menampilkan data ke HTML

### 🔹 4. Menampilkan Data Berulang (Looping)
~~~ Javascript
<?php while ($skill = mysqli_fetch_assoc($skills)) { ?>
~~~

Kode ini digunakan untuk menampilkan data secara berulang.

Penjelasan:

- `while` : perulangan selama data masih ada
- `mysqli_fetch_assoc()` : mengambil data satu per satu

Contoh penggunaan:

~~~ Javascript
<div class="mb-3">
  <span><?php echo $skill['name']; ?></span>
  <div class="progress">
    <div class="progress-bar" style="width: <?php echo $skill['level']; ?>%">
      <?php echo $skill['level']; ?>%
    </div>
  </div>
</div>
~~~ 

### 🔹 5. Menampilkan Data Projects
~~~ Javascript
<?php while ($project = mysqli_fetch_assoc($projects)) { ?>
~~~

Menampilkan data project dalam bentuk card.

~~~ Javascript
<img src="<?php echo $project['image']; ?>" class="cert-img">
<h6><?php echo $project['title']; ?></h6>
~~~ 

Penjelasan:

- Data diambil dari tabel projects
- Gambar ditampilkan dari path yang tersimpan di database

### 🔹 6. Menampilkan Data Certificates
~~~ Javascript
<?php while ($cert = mysqli_fetch_assoc($certificates)) { ?>
~~~ 

Digunakan untuk menampilkan daftar sertifikat.

~~~ Javascript
<img src="<?php echo $cert['image']; ?>" class="cert-img">
<h6><?php echo $cert['title']; ?></h6>
~~~ 

Penjelasan:

- Data diambil dari tabel certificates
- Ditampilkan dalam 1 kolom agar gambar lebih besar dan jelas

### 🔹 7. Struktur HTML + PHP
~~~ Javascript
<img src="<?php echo $profile['image']; ?>">
~~~ 

Penjelasan:

- HTML digunakan sebagai struktur tampilan
- PHP digunakan untuk menyisipkan data dari database

### 🔹 8. Tombol View Details
~~~ Javascript
<a href="<?php echo $project['image']; ?>" target="_blank" class="btn custom-btn">
  View Details
</a>
~~~ 

Penjelasan:

- href mengambil link dari database
- target="_blank" membuka di tab baru

### 🔹 9. Integrasi Bootstrap
~~~ Javascript
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
~~~ 

Bootstrap digunakan untuk:

- Grid system (row, col)
- Komponen UI (navbar, button, dll)
- Responsiveness

### 🔹 10. Struktur Section Website
~~~ Javascript
<section id="home" class="hero-section">
<section id="about" class="about-section">
<section id="certificates" class="cert-section">
~~~

Penjelasan:

- id digunakan untuk navigasi (scroll dari navbar)
- class digunakan untuk styling di CSS
