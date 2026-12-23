**PROPOSAL PERANCANGAN SISTEM**

**BANTUIN! Sistem Penyewaan Jasa Teknisi dan Tenaga Bantuan Berbasis Lokasi**

![Logo](images/image1.png)

Disusun oleh:

1. M. HAFIZH YUDHA PERKASA 062540833324
2. MUH. FARIED ROMADHON 062540833326
3. MUHAMMAD DARWIS 062540833327
4. RAFLI SAPUTRA 062540833334

Dosen Pengampu:

Dr. Ir. Hetty Meileni, S.Kom., M.T.

**PROGRAM STUDI MANAJEMEN INFORMATIKA**

**POLITEKNIK NEGERI SRIWIJAYA**

**2026**

# KATA PENGANTAR

Puji syukur penulis panjatkan ke hadirat Tuhan Yang Maha Esa karena atas rahmat dan karunia-Nya, penulis dapat menyelesaikan proposal perancangan sistem yang berjudul “Bantuin! Sistem Penyewaan Jasa Teknisi dan Tenaga Bantuan Berbasis Lokasi”. Proposal ini disusun untuk memenuhi tugas mata kuliah Analisis dan Perancangan Sistem Terstruktur.

Proposal ini membahas rancangan sistem informasi berbasis web yang mempertemukan pengguna dengan teknisi dan tenaga bantuan lokal secara cepat, transparan, dan terstruktur. Pembahasan disusun secara bertahap, dimulai dari pendahuluan yang memuat latar belakang, rumusan masalah, batasan masalah, tujuan dan manfaat, serta sistematika penulisan, kemudian dilanjutkan dengan tinjauan pustaka yang memuat teori umum, teori judul, teori khusus, dan teori program. Selanjutnya, metodologi penelitian memuat profil sistem, analisis sistem, dan tahapan pengembangan; hasil dan pembahasan memuat rancangan sistem beserta prototipe; serta penutup memuat kesimpulan dan saran.

Penulis mengucapkan terima kasih kepada dosen pengampu mata kuliah Analisis dan Perancangan Sistem Terstruktur atas bimbingan dan arahan yang diberikan, serta kepada seluruh pihak yang telah membantu dalam penyusunan proposal ini.

Penulis menyadari bahwa proposal ini masih memiliki kekurangan. Oleh karena itu, kritik dan saran yang membangun sangat diharapkan demi penyempurnaan di masa mendatang. Semoga proposal ini dapat bermanfaat bagi pembaca.

# DAFTAR ISI

- [KATA PENGANTAR](#kata-pengantar)
- [DAFTAR ISI](#daftar-isi)
- [DAFTAR GAMBAR](#daftar-gambar)
- [DAFTAR TABEL](#daftar-tabel)
- [BAB I PENDAHULUAN](#bab-i-pendahuluan)
  - [1.1 Latar Belakang](#11-latar-belakang)
  - [1.2 Rumusan Masalah](#12-rumusan-masalah)
  - [1.3 Batasan Masalah](#13-batasan-masalah)
  - [1.4 Tujuan dan Manfaat](#14-tujuan-dan-manfaat)
    - [1.4.1 Tujuan](#141-tujuan)
    - [1.4.2 Manfaat](#142-manfaat)
  - [1.5 Sistematika Penulisan](#15-sistematika-penulisan)
- [BAB II TINJAUAN PUSTAKA](#bab-ii-tinjauan-pustaka)
  - [2.1 Teori Umum](#21-teori-umum)
    - [2.1.1 Pengertian Sistem dan Sistem Informasi](#211-pengertian-sistem-dan-sistem-informasi)
    - [2.1.2 Pengertian Basis Data](#212-pengertian-basis-data)
    - [2.1.3 Pengertian Internet dan Website](#213-pengertian-internet-dan-website)
    - [2.1.4 Pengertian Perangkat Keras dan Perangkat Lunak](#214-pengertian-perangkat-keras-dan-perangkat-lunak)
  - [2.2 Teori Judul](#22-teori-judul)
    - [2.2.1 Pengertian Jasa dan Teknisi](#221-pengertian-jasa-dan-teknisi)
    - [2.2.2 Pengertian Layanan Berbasis Lokasi](#222-pengertian-layanan-berbasis-lokasi)
    - [2.2.3 Pengertian Sistem Pemesanan Jasa Berbasis Web](#223-pengertian-sistem-pemesanan-jasa-berbasis-web)
  - [2.3 Teori Khusus](#23-teori-khusus)
    - [2.3.1 Pengertian Data Flow Diagram (DFD)](#231-pengertian-data-flow-diagram-dfd)
    - [2.3.2 Pengertian Flowchart](#232-pengertian-flowchart)
    - [2.3.3 Pengertian Entity Relationship Diagram (ERD)](#233-pengertian-entity-relationship-diagram-erd)
    - [2.3.4 Pengertian Kamus Data](#234-pengertian-kamus-data)
    - [2.3.5 Pengertian Blockchart](#235-pengertian-blockchart)
    - [2.3.6 Pengertian SDLC Waterfall](#236-pengertian-sdlc-waterfall)
  - [2.4 Teori Program](#24-teori-program)
    - [2.4.1 Pengertian Visual Studio Code](#241-pengertian-visual-studio-code)
    - [2.4.2 Pengertian HTML](#242-pengertian-html)
    - [2.4.3 Pengertian CSS](#243-pengertian-css)
    - [2.4.4 Pengertian PHP](#244-pengertian-php)
    - [2.4.5 Pengertian MySQL](#245-pengertian-mysql)
    - [2.4.6 Pengertian XAMPP](#246-pengertian-xampp)
    - [2.4.7 Pengertian Composer](#247-pengertian-composer)
    - [2.4.8 Pengertian Konsep MVC (Model-View-Controller)](#248-pengertian-konsep-mvc-model-view-controller)
    - [2.4.9 Pengertian Laravel](#249-pengertian-laravel)
    - [2.4.10 Pengertian Leaflet dan OpenStreetMap](#2410-pengertian-leaflet-dan-openstreetmap)
- [BAB III METODOLOGI PENELITIAN](#bab-iii-metodologi-penelitian)
  - [3.1 Profil Sistem](#31-profil-sistem)
  - [3.2 Lokasi dan Waktu Penelitian](#32-lokasi-dan-waktu-penelitian)
  - [3.3 Spesifikasi Minimum](#33-spesifikasi-minimum)
    - [3.3.1 Perangkat Keras](#331-perangkat-keras)
    - [3.3.2 Perangkat Lunak](#332-perangkat-lunak)
    - [3.3.3 Keterangan](#333-keterangan)
  - [3.4 Analisis Sistem](#34-analisis-sistem)
    - [3.4.1 Sistem yang Sedang Berjalan](#341-sistem-yang-sedang-berjalan)
    - [3.4.2 Sistem yang Akan Dibangun](#342-sistem-yang-akan-dibangun)
  - [3.5 SDLC Waterfall](#35-sdlc-waterfall)
    - [3.5.1 Analisis Kebutuhan (*Requirement Analysis*)](#351-analisis-kebutuhan-requirement-analysis)
    - [3.5.2 Perancangan Sistem (*System Design*)](#352-perancangan-sistem-system-design)
    - [3.5.3 Implementasi (*Implementation*)](#353-implementasi-implementation)
    - [3.5.4 Pengujian (*Testing*)](#354-pengujian-testing)
    - [3.5.5 Pemeliharaan (*Maintenance*)](#355-pemeliharaan-maintenance)
- [BAB IV HASIL DAN PEMBAHASAN](#bab-iv-hasil-dan-pembahasan)
  - [4.1 Analisis Sistem](#41-analisis-sistem)
  - [4.2 Perancangan Sistem](#42-perancangan-sistem)
    - [4.2.1 Context Diagram](#421-context-diagram)
    - [4.2.2 Data Flow Diagram (DFD)](#422-data-flow-diagram-dfd)
    - [4.2.3 Flowchart](#423-flowchart)
    - [4.2.4 Entity Relationship Diagram (ERD)](#424-entity-relationship-diagram-erd)
    - [4.2.5 Blockchart](#425-blockchart)
    - [4.2.6 Kamus Data](#426-kamus-data)
    - [4.2.7 Rancangan Halaman Aplikasi](#427-rancangan-halaman-aplikasi)
  - [4.3 Build Prototype](#43-build-prototype)
    - [4.3.1 Tampilan Halaman Login](#431-tampilan-halaman-login)
    - [4.3.2 Tampilan Halaman Beranda Pengguna](#432-tampilan-halaman-beranda-pengguna)
    - [4.3.3 Tampilan Halaman Pencarian Teknisi](#433-tampilan-halaman-pencarian-teknisi)
    - [4.3.4 Tampilan Halaman Pemesanan dan Pembayaran](#434-tampilan-halaman-pemesanan-dan-pembayaran)
    - [4.3.5 Tampilan Halaman Teknisi](#435-tampilan-halaman-teknisi)
    - [4.3.6 Tampilan Halaman Admin](#436-tampilan-halaman-admin)
- [BAB V PENUTUP](#bab-v-penutup)
  - [5.1 Kesimpulan](#51-kesimpulan)
  - [5.2 Saran](#52-saran)
- [DAFTAR PUSTAKA](#daftar-pustaka)

# DAFTAR GAMBAR

- Gambar 2.1 Simbol DFD
- Gambar 2.2 Simbol Flowchart
- Gambar 2.3 Simbol ERD
- Gambar 2.4 Jenis Relasi ERD
- Gambar 2.5 Simbol Kamus Data
- Gambar 2.6 Tahapan SDLC Waterfall
- Gambar 3.1 Alur Sistem yang Berjalan
- Gambar 3.2 Alur Sistem yang Akan Dibangun
- Gambar 4.1 Context Diagram Sistem Bantuin!
- Gambar 4.2 DFD Level 0 Sistem Bantuin!
- Gambar 4.3 Flowchart Pengguna
- Gambar 4.4 Flowchart Teknisi
- Gambar 4.5 Flowchart Admin
- Gambar 4.6 Entity Relationship Diagram Sistem Bantuin!
- Gambar 4.7 Blockchart Sistem Bantuin!
- Gambar 4.8 Rancangan Halaman Login
- Gambar 4.9 Rancangan Halaman Beranda Pengguna
- Gambar 4.10 Rancangan Halaman Pencarian Teknisi
- Gambar 4.11 Rancangan Halaman Pemesanan dan Pembayaran
- Gambar 4.12 Rancangan Halaman Verifikasi Mitra
- Gambar 4.13 Halaman Login Pengguna
- Gambar 4.14 Halaman Login Mitra
- Gambar 4.15 Halaman Login Admin
- Gambar 4.16 Halaman Registrasi Pengguna
- Gambar 4.17 Validasi Registrasi Saat Isian Belum Lengkap
- Gambar 4.18 Registrasi Pengguna Berhasil
- Gambar 4.19 Halaman Registrasi Mitra
- Gambar 4.20 Registrasi Mitra Menunggu Verifikasi
- Gambar 4.21 Halaman Beranda Pengguna
- Gambar 4.22 Form Pemesanan Terjadwal
- Gambar 4.23 Konfirmasi Pesanan Berhasil Dibuat
- Gambar 4.24 Halaman Pesanan Aktif dan Dana Ditampung
- Gambar 4.25 Konfirmasi Penyelesaian Pesanan
- Gambar 4.26 Form Rating dan Ulasan
- Gambar 4.27 Halaman Teknisi Belum Terverifikasi
- Gambar 4.28 Pesanan Masuk pada Halaman Teknisi
- Gambar 4.29 Unggah Bukti Penyelesaian Pesanan
- Gambar 4.30 Pesanan Menunggu Konfirmasi Pelanggan
- Gambar 4.31 Pendapatan dan Bagi Hasil Teknisi
- Gambar 4.32 Halaman Utama Admin
- Gambar 4.33 Verifikasi Berkas Mitra
- Gambar 4.34 Pemantauan Transaksi dan Pencairan Dana

# DAFTAR TABEL

- Tabel 2.1 Simbol-simbol pada Block Chart
- Tabel 3.1 Profil Sistem Bantuin!
- Tabel 3.2 Kendala Sistem yang Berjalan
- Tabel 3.3 Aktor dan Peran dalam Sistem
- Tabel 3.4 Kebutuhan Fungsional
- Tabel 3.5 Kebutuhan Non-fungsional
- Tabel 3.6 Perbandingan Sistem yang Berjalan dan Sistem yang Akan Dibangun
- Tabel 3.7 Hasil Pengujian Fungsional dengan Data Dummy
- Tabel 4.1 Hasil Analisis Kendala dan Solusi Sistem
- Tabel 4.2 Entitas Eksternal dan Aliran Data
- Tabel 4.3 Kamus Data Akun
- Tabel 4.4 Kamus Data Teknisi
- Tabel 4.5 Kamus Data Kategori
- Tabel 4.6 Kamus Data Pesanan
- Tabel 4.7 Kamus Data Pembayaran
- Tabel 4.8 Kamus Data Ulasan

# BAB I PENDAHULUAN

## 1.1 Latar Belakang

Latar belakang pengembangan Bantuin! berawal dari kebutuhan masyarakat akan jasa teknisi dan tenaga bantuan untuk keperluan sehari-hari, seperti perbaikan instalasi listrik, servis pendingin ruangan (AC), dan perbaikan perangkat komputer. Kebutuhan tersebut dialami oleh banyak rumah tangga maupun individu, tetapi proses pencarian teknisi umumnya masih dilakukan secara manual, misalnya melalui WhatsApp, rekomendasi dari mulut ke mulut, atau media sosial.

Metode pencarian tradisional tersebut menimbulkan beberapa kendala. Informasi mengenai ketersediaan teknisi tidak diperoleh secara *real-time*, tarif jasa sering kali belum jelas di awal pemesanan, dan masyarakat kesulitan membandingkan reputasi serta lokasi teknisi terdekat. Pembayaran yang dilakukan secara tunai juga tidak disertai bukti digital sehingga riwayat layanan sulit ditelusuri. Berdasarkan permasalahan tersebut, diusulkan Bantuin! sebagai sistem berbasis web yang mempertemukan pengguna dengan teknisi dan tenaga bantuan lokal secara cepat, transparan, dan terstruktur.

## 1.2 Rumusan Masalah

Berdasarkan latar belakang tersebut, rumusan masalah dalam penelitian ini adalah sebagai berikut.

1.  Bagaimana merancang sistem yang memudahkan pengguna mencari teknisi berdasarkan kategori jasa dan lokasi serta mengetahui ketersediaannya?

2.  Bagaimana menyajikan informasi tarif jasa sejak awal pemesanan agar biaya yang harus dikeluarkan pengguna jelas?

3.  Bagaimana menyediakan sarana untuk membandingkan reputasi, keahlian, dan lokasi teknisi terdekat dalam satu tempat?

4.  Bagaimana mendokumentasikan proses pemesanan, jadwal, dan pembayaran sehingga tersedia bukti transaksi dan riwayat layanan?

5.  Bagaimana menerapkan verifikasi dan penilaian kualitas teknisi serta skema bagi hasil dengan mitra pada sistem?

## 1.3 Batasan Masalah

Agar pembahasan terarah, penelitian ini dibatasi pada hal-hal berikut.

1.  Sistem yang dirancang berbasis web dan melibatkan tiga aktor, yaitu pengguna (*customer*), teknisi (mitra), dan admin.

2.  Kategori jasa yang menjadi contoh dalam perancangan adalah instalasi listrik, servis pendingin ruangan (AC), dan perbaikan perangkat komputer.

3.  Cakupan wilayah layanan adalah Kota Palembang, dan pencarian teknisi terdekat memanfaatkan peta Leaflet dengan data OpenStreetMap serta perhitungan jarak rumus Haversine.

4.  Skema bagi hasil yang dirancang adalah komisi platform sebesar 10% dan pendapatan mitra sebesar 90% dari tarif jasa, dengan pembayaran ditampung terlebih dahulu oleh sistem.

5.  Penelitian mencakup analisis, perancangan, pembuatan prototipe, dan pengujian dengan data dummy; pembayaran masih simulasi dan sistem belum dioperasikan secara nyata.

## 1.4 Tujuan dan Manfaat

### 1.4.1 Tujuan

Tujuan pengembangan sistem Bantuin! adalah mempermudah pengguna dalam mencari, memesan, dan membayar jasa teknisi sesuai dengan kebutuhan dan lokasi mereka. Penelitian ini bertujuan untuk:

1.  merancang fitur pencarian teknisi berbasis kategori dan lokasi beserta informasi tarif dan keahlian teknisi;

2.  merancang proses pemesanan terjadwal dan pembayaran terpusat yang menghasilkan catatan transaksi dan riwayat layanan;

3.  merancang fitur rating dan ulasan serta proses verifikasi teknisi oleh admin sebagai acuan kualitas layanan; dan

4.  merancang skema keterlibatan dan bagi hasil dengan mitra, dari pendaftaran hingga pencairan pendapatan.

### 1.4.2 Manfaat

Manfaat yang diharapkan dari penelitian ini adalah sebagai berikut.

1.  Bagi pengguna: memperoleh layanan teknisi yang lebih mudah dicari, memiliki tarif yang jelas, dan tercatat riwayatnya.

2.  Bagi teknisi (mitra): memperoleh sarana untuk memperkenalkan keahlian, menerima pesanan, dan memperoleh pendapatan secara transparan melalui bagi hasil.

3.  Bagi admin atau pengelola: memiliki sistem untuk memverifikasi mitra, mengelola kategori jasa, dan memantau transaksi.

4.  Bagi penulis dan pembaca: menambah pemahaman tentang analisis dan perancangan sistem informasi terstruktur serta menjadi referensi bagi penelitian sejenis.

## 1.5 Sistematika Penulisan

Sistematika penulisan proposal ini disusun sebagai berikut.

1.  BAB I PENDAHULUAN: berisi latar belakang, rumusan masalah, batasan masalah, tujuan dan manfaat, dan sistematika penulisan.

2.  BAB II TINJAUAN PUSTAKA: berisi teori umum, teori judul, teori khusus, dan teori program yang mendukung perancangan sistem.

3.  BAB III METODOLOGI PENELITIAN: berisi profil sistem, visi & misi, lokasi dan waktu penelitian, spesifikasi minimum, analisis sistem yang berjalan dan yang diusulkan, identifikasi aktor, keterlibatan mitra, skema bagi hasil, kebutuhan fungsional dan non-fungsional, serta tahapan SDLC *Waterfall*.

4.  BAB IV HASIL DAN PEMBAHASAN: berisi analisis sistem, rancangan *context diagram*, DFD, *flowchart*, ERD, *blockchart*, kamus data, rancangan halaman, dan tampilan prototipe.

5.  BAB V PENUTUP: berisi kesimpulan dan saran.

# BAB II TINJAUAN PUSTAKA

## 2.1 Teori Umum

### 2.1.1 Pengertian Sistem dan Sistem Informasi

Sistem adalah kumpulan unsur, komponen, atau variabel yang terorganisasi, saling berinteraksi, saling bergantung, dan terpadu (Padmawati et al., 2017). Pengertian lain menyebutkan bahwa sistem merupakan kumpulan bagian yang saling terhubung dan bekerja bersama untuk mencapai tujuan yang telah ditentukan (Tjandra et al., 2026). Informasi adalah data yang telah diklasifikasikan, diolah, atau diinterpretasikan untuk digunakan dalam proses pengambilan keputusan (Padmawati et al., 2017).

Sistem informasi adalah sistem di dalam suatu organisasi yang mempertemukan kebutuhan pengolahan transaksi harian dengan kegiatan manajerial dan strategis untuk menyediakan laporan yang diperlukan (Padmawati et al., 2017). Pada Bantuin!, sistem informasi berperan mengelola data pengguna, teknisi, pesanan, pembayaran, dan penilaian layanan dalam satu platform.

### 2.1.2 Pengertian Basis Data

Basis data adalah kumpulan informasi yang disimpan di dalam komputer secara sistematik sehingga dapat diperiksa menggunakan program komputer untuk memperoleh informasi, sekaligus pengorganisasian data pada media penyimpanan untuk mempermudah pengaksesan data (Padmawati et al., 2017). Pengaturan data dalam bentuk terstruktur, seperti tabel pada basis data, bertujuan menjaga integritas data dan meningkatkan efisiensi pengaksesan informasi (Tjandra et al., 2026). Basis data pada Bantuin! digunakan untuk menyimpan data akun, profil teknisi, tarif, pesanan, pembayaran, dan ulasan.

### 2.1.3 Pengertian Internet dan Website

Komputer dan internet berperan penting dalam kehidupan sehari-hari, baik untuk efektivitas pengolahan data maupun sebagai media administrasi (Azzahra & Wahyuningrum, 2023). Salah satu teknologi internet adalah *website*, yaitu kumpulan informasi dalam bentuk halaman web yang berisi teks, gambar, dan suara, baik statis maupun dinamis (Azzahra & Wahyuningrum, 2023). Setiap halaman *website* disimpan pada server yang terhubung dengan jaringan internet dan dapat diakses melalui peramban (*web browser*) menggunakan alamat URL (Tjandra et al., 2026). *Website* juga dapat dimanfaatkan untuk menyediakan layanan pemesanan servis secara *online* (Dharma et al., 2018).

### 2.1.4 Pengertian Perangkat Keras dan Perangkat Lunak

Dalam pembangunan sistem informasi berbasis web, kebutuhan teknis dibedakan menjadi perangkat keras (*hardware*) dan perangkat lunak (*software*). Perangkat keras mencakup perangkat fisik seperti prosesor, memori, dan penyimpanan, sedangkan perangkat lunak mencakup sistem operasi, server lokal, sistem basis data, dan bahasa pemrograman yang digunakan (Dharma et al., 2018; Padmawati et al., 2017).

## 2.2 Teori Judul

### 2.2.1 Pengertian Jasa dan Teknisi

Jasa (*service*) adalah suatu tindakan atau kinerja yang dapat diberikan kepada pihak lain. Berdasarkan tingkat kontak dengan konsumen, jasa diklasifikasikan menjadi *high contact service*, yaitu konsumen terlibat langsung di dalam proses layanan, dan *low contact service*, yaitu kontak dengan konsumen tidak terlalu tinggi (Dharma et al., 2018). Layanan teknisi, seperti perbaikan instalasi listrik, servis AC, dan perbaikan komputer, termasuk jasa dengan tingkat kontak tinggi karena pengguna terlibat sejak pemesanan hingga pekerjaan selesai. Pada sistem pemesanan jasa servis berbasis web, teknisi berperan sebagai salah satu aktor yang memperbarui status pekerjaan dan dapat datang ke lokasi pelanggan (Dharma et al., 2018).

### 2.2.2 Pengertian Layanan Berbasis Lokasi

Layanan berbasis lokasi (*Location Based Service*/LBS) memanfaatkan informasi lokasi pengguna. Teknologi *Global Positioning System* (GPS) memberikan layanan berupa informasi lokasi atau petunjuk lokasi sehingga dapat digunakan untuk membangun aplikasi pencarian rute terdekat (Rahman, 2016). Pada aplikasi berbasis web, titik lokasi dan rute dari posisi pengguna ke tujuan dapat ditampilkan pada peta *online* (Azzahra & Wahyuningrum, 2023). Pada Bantuin!, prinsip ini digunakan agar pengguna dapat memilih teknisi berdasarkan jarak.

### 2.2.3 Pengertian Sistem Pemesanan Jasa Berbasis Web

Sistem pemesanan jasa berbasis web memungkinkan pelanggan memesan layanan tanpa datang langsung ke tempat usaha, memantau status pekerjaan, dan melihat riwayat layanan (Dharma et al., 2018). Pada sistem jasa digital lainnya, fitur pemesanan *online*, perhitungan biaya otomatis, *invoice* digital, dan pemantauan status secara *real-time* digunakan untuk mengurangi kesalahan pencatatan dan meningkatkan transparansi informasi biaya kepada pelanggan (Tjandra et al., 2026). Konsep ini menjadi dasar Bantuin! dalam mengelola pemesanan, pembayaran, dan riwayat layanan teknisi.

## 2.3 Teori Khusus

### 2.3.1 Pengertian Data Flow Diagram (DFD)

*Data Flow Diagram* (DFD) adalah cara untuk menggambarkan model aliran data, yaitu dari mana data berasal, proses apa yang dilalui, apa yang dihasilkan, dan di mana data disimpan (Padmawati et al., 2017). DFD merepresentasikan perpindahan dan pengolahan data dari sumbernya hingga dimanfaatkan sistem sehingga membantu mengidentifikasi potensi masalah dan menyederhanakan kompleksitas sistem dalam bentuk diagram yang mudah dipahami (Tjandra et al., 2026). Perancangan biasanya dimulai dari diagram konteks, kemudian diuraikan menjadi DFD (Padmawati et al., 2017). Komponen DFD adalah sebagai berikut.

1.  Sumber/tujuan data (entitas eksternal): pihak di luar sistem tempat data berasal atau tujuan data dihasilkan, misalnya pengguna, teknisi, dan admin.

2.  Proses: kegiatan yang mengolah data masuk menjadi data keluaran, misalnya pencarian teknisi, pemesanan, dan pembayaran.

3.  Aliran data: perpindahan data antara entitas, proses, dan penyimpanan data, misalnya data pesanan dan bukti pembayaran.

4.  Penyimpanan data: tempat data disimpan di dalam sistem, misalnya data teknisi dan data pesanan.

Simbol komponen DFD menurut notasi De Marco dan Yourdon ditunjukkan pada Gambar 2.1 (DeMarco, 1979; Sukamto & Shalahuddin, 2018).

![Simbol DFD notasi De Marco dan Yourdon](images/image2.png)

Gambar 2.1 Simbol DFD

Sumber: Diadaptasi dari DeMarco (1979) dan Sukamto & Shalahuddin (2018)

### 2.3.2 Pengertian Flowchart

Bagan alir (*flowchart*) adalah bagan yang menunjukkan alir di dalam program atau prosedur sistem secara logika (Padmawati et al., 2017). Bagan alir yang menggambarkan proses dengan komputer terdiri atas dua jenis (Dharma et al., 2018), yaitu sebagai berikut.

1.  *System flowmap*: bagan yang memperlihatkan urutan proses dalam sistem dengan menunjukkan media input, output, serta jenis media penyimpanan dalam proses pengolahan data.

2.  *Program flowmap*: bagan yang memperlihatkan urutan instruksi yang digambarkan dengan simbol tertentu untuk memecahkan masalah dalam suatu program.

Simbol dasar yang dipakai pada bagan alir ditunjukkan pada Gambar 2.2 (International Organization for Standardization, 1985; Kristanto, 2018).

![Simbol flowchart](images/image3.png)

Gambar 2.2 Simbol *Flowchart*

Sumber: Diadaptasi dari International Organization for Standardization (1985) dan Kristanto (2018)

### 2.3.3 Pengertian Entity Relationship Diagram (ERD)

*Entity Relationship Diagram* (ERD) adalah diagram yang menggambarkan keterkaitan antartabel beserta kolom (*field*) di dalamnya pada suatu basis data sistem (Padmawati et al., 2017). ERD digunakan dalam desain basis data untuk menggambarkan hubungan antara entitas beserta atributnya sehingga membantu pengembang memahami struktur dan keterkaitan data serta aturan bisnis (Tjandra et al., 2026). Unsur dan jenis relasi ERD adalah sebagai berikut.

1.  Entitas: objek yang datanya disimpan di dalam basis data.

2.  Relasi: hubungan antarentitas.

3.  Atribut: kolom atau keterangan yang melekat pada entitas.

4.  Alur: garis penghubung antarunsur pada diagram.

5.  Jenis relasi: satu ke satu (*one to one*), satu ke banyak (*one to many*), banyak ke satu (*many to one*), dan banyak ke banyak (*many to many*).

Simbol unsur ERD ditunjukkan pada Gambar 2.3, sedangkan contoh tiap jenis relasi ditunjukkan pada Gambar 2.4 (Chen, 1976; Sukamto & Shalahuddin, 2018).

![Simbol ERD](images/image4.png)

Gambar 2.3 Simbol ERD

Sumber: Diadaptasi dari Chen (1976) dan Sukamto & Shalahuddin (2018)

![Jenis relasi ERD](images/image5.png)

Gambar 2.4 Jenis Relasi ERD

Sumber: Diadaptasi dari Chen (1976) dan Sukamto & Shalahuddin (2018)

### 2.3.4 Pengertian Kamus Data

Kamus data (data dictionary) adalah kumpulan daftar elemen data yang mengalir pada sistem perangkat lunak sehingga masukan dan keluaran dapat dipahami secara umum oleh semua pihak yang terlibat (Sukamto & Shalahuddin, 2018). Kamus data juga dijelaskan sebagai katalog fakta tentang data dan kebutuhan informasi dari suatu sistem informasi yang dibuat berdasarkan arus data pada diagram aliran data, dengan fungsi untuk menjelaskan struktur dan komposisi data yang tersimpan maupun yang mengalir di dalam sistem (Universitas Dian Nuswantoro, n.d.). Pada tahap perancangan, kamus data dipakai untuk merancang masukan, laporan, dan basis data.

Penulisan kamus data menggunakan notasi tertentu agar struktur data dapat diuraikan secara seragam. Simbol yang digunakan adalah @ sebagai penanda atribut kunci, = yang berarti terdiri dari, + untuk penggabungan elemen data, \[ \] untuk alternatif, { } untuk repetisi, \| sebagai pemisah alternatif di dalam tanda \[ \], dan ( ) untuk elemen yang bersifat opsional (Sukamto & Shalahuddin, 2018; Universitas Dian Nuswantoro, n.d.). Simbol kamus data ditunjukkan pada Gambar 2.5 (Sukamto & Shalahuddin, 2018).

![Simbol kamus data](images/image6.png)

Gambar 2.5 Simbol Kamus Data

Sumber: Diadaptasi dari Sukamto & Shalahuddin (2018) dan Universitas Dian Nuswantoro (n.d.)

### 2.3.5 Pengertian Blockchart

*Block chart* berfungsi untuk memodelkan masukan, keluaran, proses, maupun transaksi dengan menggunakan simbol-simbol tertentu. Pembuatan *block chart* harus memudahkan pemakai dalam memahami alur dari sistem atau transaksi (Kristanto, 2018).

*Block chart* juga dijelaskan sebagai bagan yang memodelkan masukan, keluaran, referensi, *master*, proses, ataupun transaksi dalam simbol-simbol tertentu. Bagan ini pada dasarnya tidak berorientasi pada fungsi, waktu, ataupun aliran data, tetapi lebih ke arah proses (Universitas Dian Nuswantoro, 2000).

Simbol-simbol yang digunakan pada *block chart* ditunjukkan pada Tabel 2.1 (Kristanto, 2018; Universitas Dian Nuswantoro, 2000).

Tabel 2.1 Simbol-simbol pada *Block Chart*

| **No.** | **Simbol**                                                                                | **Keterangan**                                                                                   |
|---------|-------------------------------------------------------------------------------------------|--------------------------------------------------------------------------------------------------|
| 1\.     | ![](images/image7.png)  | Menandakan dokumen, bisa dalam bentuk surat, formulir, buku/bendel/berkas, atau cetakan.         |
| 2\.     | ![](images/image8.png)   | Multi dokumen.                                                                                   |
| 3\.     | ![](images/image9.png)  | Proses manual.                                                                                   |
| 4\.     | ![](images/image10.png)  | Proses yang dilakukan oleh komputer.                                                             |
| 5\.     | ![](images/image11.png) | Menandakan dokumen yang diarsipkan (arsip manual).                                               |
| 6\.     | ![](images/image12.png) | Data penyimpanan (data storage).                                                                 |
| 7\.     | ![](images/image13.png) | Proses apa saja yang tidak terdefinisi, termasuk aktivitas fisik.                                |
| 8\.     | ![](images/image14.png) | Terminasi yang mewakili simbol tertentu untuk digunakan pada aliran lain pada halaman yang lain. |
| 9\.     | ![](images/image15.png) | Terminasi yang mewakili simbol tertentu untuk digunakan pada aliran lain pada halaman yang sama. |
| 10\.    | ![](images/image16.png)  | Terminasi yang menandakan awal dan akhir dari suatu aliran.                                      |
| 11\.    | ![](images/image17.png) | Pengambilan keputusan (decision).                                                                |
| 12\.    | ![](images/image18.png) | Layar peraga (monitor).                                                                          |

Sumber: Kristanto (2018); Universitas Dian Nuswantoro (2000)

### 2.3.6 Pengertian SDLC Waterfall

*System Development Life Cycle* (SDLC) adalah kerangka tahapan yang dilalui dalam pengembangan sistem, mulai dari pengumpulan kebutuhan sampai sistem dipelihara (Sukamto & Shalahuddin, 2018; Saravanos, 2025). Dalam banyak literatur, istilah SDLC dan *waterfall* bahkan dipakai secara bergantian (Saravanos, 2025). Model *waterfall* atau model air terjun adalah model pengembangan yang bersifat sekuensial linier. Setiap tahap dikerjakan berurutan dan baru dimulai setelah tahap sebelumnya selesai, seperti air yang mengalir turun dari satu tingkat ke tingkat berikutnya (Sukamto & Shalahuddin, 2018).

Gagasan model ini umumnya dikaitkan dengan makalah Royce (1970) yang membagi pengembangan sistem besar ke dalam tujuh langkah, dari kebutuhan sistem sampai operasi. Istilah *waterfall* sendiri tidak muncul dalam makalah tersebut, dan Royce justru mengingatkan bahwa satu kali jalan tanpa pengulangan berisiko bagi sistem besar (Saravanos, 2025). Dalam buku dan jurnal yang lebih baru, model ini biasanya disederhanakan menjadi lima tahap (Petersen et al., 2009; Sommerville, 2011), seperti ditunjukkan pada Gambar 2.6. Tahapan tersebut adalah sebagai berikut.

1.  Analisis kebutuhan: kebutuhan pengguna dan batasan sistem dikumpulkan, kemudian didokumentasikan sebagai spesifikasi sistem (Sommerville, 2011; Petersen et al., 2009).

2.  Perancangan sistem: kebutuhan dialokasikan ke dalam arsitektur sistem, lalu dirancang bagian-bagiannya seperti proses, basis data, dan antarmuka (Sommerville, 2011).

3.  Implementasi: rancangan diwujudkan menjadi program, dan tiap unit program diperiksa agar sesuai dengan spesifikasinya (Sommerville, 2011).

4.  Pengujian: unit-unit program digabungkan dan diuji sebagai satu sistem utuh untuk memastikan seluruh kebutuhan telah terpenuhi (Sommerville, 2011).

5.  Pemeliharaan: sistem dipasang dan dipakai, serta diperbaiki atau dikembangkan ketika ditemukan kesalahan atau muncul kebutuhan baru (Sommerville, 2011).

![Tahapan SDLC waterfall](images/image19.png)

Gambar 2.6 Tahapan SDLC Waterfall

Sumber: Diadaptasi dari Sommerville (2011) dan Sukamto & Shalahuddin (2018)

Kelebihan model ini adalah alurnya jelas, dokumentasi tiap tahap lengkap, dan perencanaan di awal memudahkan pengelolaan jadwal serta biaya sehingga cocok untuk kebutuhan yang stabil (Saravanos, 2025). Kekurangannya, model ini kaku terhadap perubahan kebutuhan dan hasil sistem baru dapat dilihat di tahap akhir. Karena itu, Sommerville (2011) menyarankan model ini dipakai hanya bila kebutuhan sudah dipahami dengan baik dan kecil kemungkinan berubah drastis (dikutip dalam Saravanos, 2025).

## 2.4 Teori Program

### 2.4.1 Pengertian Visual Studio Code

Visual Studio Code adalah perangkat lunak yang digunakan sebagai kode editor pemrograman, misalnya untuk menulis kode HTML, PHP, JavaScript, dan CSS pada pengembangan sistem informasi berbasis web (Azzahra & Wahyuningrum, 2023). Visual Studio Code juga dijelaskan sebagai editor kode lintas platform yang menyediakan IntelliSense untuk membantu penulisan kode, dukungan *debugging* dan Git untuk mengelola perubahan kode, serta ekstensi untuk menambah bahasa pemrograman dan alat bantu lain (Microsoft, n.d.).

### 2.4.2 Pengertian HTML

*Hypertext Markup Language* (HTML) adalah standar bahasa yang digunakan untuk membuat halaman web. HTML melakukan penandaan (*mark-up*) terhadap dokumen teks untuk menentukan format atau gaya teks yang ditampilkan pada halaman web (Dharma et al., 2018). HTML juga disebut sebagai fondasi dasar web yang mendefinisikan makna dan struktur konten, sedangkan istilah *markup* merujuk pada penandaan teks, gambar, dan konten lain agar dapat ditampilkan di peramban web (MDN Web Docs, n.d.-b).

### 2.4.3 Pengertian CSS

*Cascading Style Sheets* (CSS) adalah bahasa *stylesheet* yang dipakai untuk menjelaskan tampilan dokumen yang ditulis dalam HTML atau XML, termasuk cara elemen ditampilkan di layar, kertas, atau media lain (MDN Web Docs, n.d.-a). Pada pengembangan sistem informasi berbasis web, CSS digunakan bersama HTML, PHP, dan JavaScript untuk membangun tampilan halaman (Azzahra & Wahyuningrum, 2023; Dharma et al., 2018). Untuk mempermudah pembuatan tampilan, dapat digunakan *Bootstrap*, yaitu *framework* CSS yang memudahkan pengembang membangun *website* yang menarik dan responsif (Padmawati et al., 2017).

### 2.4.4 Pengertian PHP

PHP (*PHP: Hypertext Preprocessor*) adalah bahasa pemrograman skrip yang dirancang untuk membangun aplikasi web. Ketika dipanggil dari peramban, program PHP diproses oleh *interpreter* di server web dan diterjemahkan menjadi dokumen HTML yang kemudian ditampilkan kembali ke peramban (Padmawati et al., 2017). PHP digunakan secara luas untuk pembuatan dan pengembangan situs web serta dapat digunakan bersamaan dengan HTML. Bahasa ini pertama kali diciptakan oleh Rasmus Lerdorf pada tahun 1994 dan awalnya bernama *Personal Home Page Tools* (Dharma et al., 2018).

### 2.4.5 Pengertian MySQL

MySQL adalah salah satu jenis server basis data yang banyak digunakan untuk membangun aplikasi web yang menggunakan basis data sebagai sumber dan pengolahan datanya (Padmawati et al., 2017). MySQL juga dijelaskan sebagai program pembuat basis data yang bersifat *open source*, sehingga dapat digunakan siapa saja dan dijalankan pada berbagai platform, baik Windows maupun Linux (Dharma et al., 2018). Pada penelitian terkait, MySQL dipakai untuk mengelola basis data dengan phpMyAdmin sebagai pengelola yang terhubung ke server web lokal (Azzahra & Wahyuningrum, 2023).

### 2.4.6 Pengertian XAMPP

XAMPP adalah perangkat lunak yang digunakan sebagai server web lokal (dengan Apache) untuk pengembangan dan perancangan *website*, serta menghubungkan MySQL dan phpMyAdmin pada server lokal tersebut (Azzahra & Wahyuningrum, 2023). XAMPP juga digunakan sebagai salah satu perangkat lunak pendukung dalam pembangunan aplikasi pemesanan jasa servis berbasis web (Dharma et al., 2018).

### 2.4.7 Pengertian Composer

Composer adalah alat bantu yang digunakan pada proyek PHP untuk memasang *framework* dan pustaka pendukung. Pada pengembangan *website* menggunakan Laravel, *framework* tambahan dipasang dengan bantuan Composer (Azzahra & Wahyuningrum, 2023). Dokumentasi resminya menyebut Composer sebagai alat pengelola dependensi pada PHP: pengembang cukup mendeklarasikan pustaka yang dibutuhkan proyek, lalu Composer yang memasang dan memperbarui pustaka tersebut (Composer, n.d.).

### 2.4.8 Pengertian Konsep MVC (Model-View-Controller)

*Model-View-Controller* (MVC) adalah konsep yang memisahkan aplikasi menjadi tiga komponen logika. *Model* mewakili basis data, *view* mengatur antarmuka pengguna, dan *controller* menghubungkan *model* dengan *view*. Konsep MVC membuat penulisan kode lebih terstruktur (Santoso et al., 2021). MVC juga dijelaskan sebagai pola desain perangkat lunak yang menekankan pemisahan antara logika bisnis dan tampilan, sehingga pembagian kerja menjadi lebih baik dan pemeliharaan lebih mudah (MDN Web Docs, n.d.-c).

### 2.4.9 Pengertian Laravel

Laravel adalah *framework* PHP yang menggunakan konsep MVC sehingga mempermudah pemrogram dalam mengembangkan aplikasi. Laravel menyediakan templat tata letak yang ringan, banyak pustaka berorientasi objek, serta alat perintah (*command line*) yang membantu membangun *website* atau aplikasi berbasis web, sehingga pengembangan *website* berskala besar menjadi lebih mudah dan cepat (Santoso et al., 2021). Laravel juga telah digunakan untuk membangun sistem informasi berbasis peta bersama HTML, PHP, JavaScript, dan CSS (Azzahra & Wahyuningrum, 2023).

### 2.4.10 Pengertian Leaflet dan OpenStreetMap

Leaflet adalah pustaka JavaScript sumber terbuka untuk menampilkan peta interaktif, menambahkan penanda, dan menampilkan informasi pada peta (Leaflet, n.d.). OpenStreetMap adalah proyek peta dunia terbuka yang datanya disusun oleh kontributor dan dapat digunakan dengan mencantumkan atribusi (OpenStreetMap, n.d.). Pada Bantuin!, Leaflet 1.9.4 menampilkan lokasi teknisi di atas peta OpenStreetMap tanpa memerlukan API key, sedangkan jarak teknisi dari pengguna dihitung di server dengan rumus Haversine. Lokasi teknisi diperoleh dari titik pusat kecamatan yang diisi saat pendaftaran, sehingga jarak yang ditampilkan bersifat perkiraan.

# BAB III METODOLOGI PENELITIAN

## 3.1 Profil Sistem

Bantuin! adalah sistem informasi berbasis web yang mempertemukan pengguna dengan teknisi (mitra) di Kota Palembang. Pengguna dapat mencari teknisi menurut kategori jasa dan lokasi, melihat tarif jasa, memesan, membayar, lalu memberi penilaian dalam satu *platform*. Sistem ini dirancang karena masyarakat masih sulit menemukan teknisi yang kompeten dan berpengalaman tanpa bergantung pada rekomendasi secara manual.

Bagi teknisi, Bantuin! menjadi sarana untuk memperkenalkan keahlian dan memperluas jangkauan layanan. Teknisi yang mendaftar diperiksa lebih dulu oleh admin, sehingga pengguna memilih dari teknisi yang identitas dan kompetensinya sudah diverifikasi. Ringkasan profil sistem disajikan pada Tabel 3.1.

Tabel 3.1 Profil Sistem Bantuin!

| **Item**         | **Keterangan**                                                                                                         |
|------------------|------------------------------------------------------------------------------------------------------------------------|
| Nama sistem      | Bantuin!                                                                                                               |
| Judul            | Sistem Penyewaan Jasa Teknisi dan Tenaga Bantuan Berbasis Lokasi                                                       |
| Jenis sistem     | Sistem informasi berbasis web                                                                                          |
| Aktor            | Pengguna (customer), teknisi (mitra), dan admin                                                                        |
| Kategori jasa    | Instalasi listrik, servis pendingin ruangan (AC), dan perbaikan perangkat komputer                                     |
| Wilayah layanan  | Kota Palembang                                                                                                         |
| Pencarian lokasi | Leaflet dan OpenStreetMap, jarak dengan rumus Haversine                                                                |
| Bagi hasil       | Komisi platform 10% dan pendapatan mitra 90% dari tarif jasa                                                           |
| Alur pembayaran  | Pembayaran ditampung dulu oleh sistem, baru dicairkan ke mitra                                                         |
| Teknologi        | Visual Studio Code, HTML, CSS dengan Bootstrap, PHP, MySQL dengan phpMyAdmin, XAMPP, Composer, konsep MVC, dan Laravel |
| Cakupan          | Analisis, perancangan, implementasi, dan pengujian sistem dengan data dummy                                            |

**Visi**

Menjadi platform layanan teknisi digital yang memudahkan masyarakat menemukan tenaga profesional dan terpercaya sesuai kebutuhan.

**Misi**

1.  mempermudah pengguna mencari teknisi berdasarkan bidang keahlian dan lokasi;

2.  menghubungkan pengguna dengan teknisi yang sesuai dengan kebutuhan pekerjaan;

3.  membantu teknisi memperluas jangkauan layanan dan memperkenalkan kompetensinya;

4.  membuat proses pencarian, pemesanan, dan pembayaran jasa teknisi lebih praktis dan tercatat; serta

5.  mendorong penggunaan teknologi digital agar masyarakat lebih mudah memperoleh layanan teknis.

## 3.2 Lokasi dan Waktu Penelitian

Penelitian ini dilaksanakan secara daring melalui internet tanpa kunjungan lapangan. Penulis menyusun rancangan sistem Bantuin! di Program Studi Manajemen Informatika, Politeknik Negeri Sriwijaya. Wilayah layanan yang dirancang adalah Kota Palembang. Wilayah ini dipilih karena sesuai dengan tujuan perancangan, yaitu membantu pengguna menemukan teknisi berdasarkan kategori jasa dan lokasi terdekat pada peta Leaflet dan OpenStreetMap.

Penelitian berlangsung pada 1 November sampai dengan 31 Desember 2026. Dalam periode tersebut, penulis mengidentifikasi masalah, mengamati secara tidak langsung proses pencarian dan pemesanan jasa teknisi di internet, mengumpulkan data pendukung, menganalisis kebutuhan, merancang sistem, membangun prototipe, dan mengujinya dengan data dummy. Seluruh kegiatan dilakukan daring, mencakup analisis, perancangan, implementasi, dan pengujian.

## 3.3 Spesifikasi Minimum

Bantuin! berbentuk *website* yang dapat dibuka dari komputer, laptop, tablet, atau *smartphone* melalui *web browser* dan koneksi internet. Spesifikasi berikut adalah kebutuhan minimum di sisi perangkat pengguna, teknisi, dan admin yang mengakses sistem. Prototipe telah diuji dengan data dummy pada laptop berspesifikasi di atas batas minimum, dengan hasil yang diuraikan pada 3.5.4.

### 3.3.1 Perangkat Keras

Perangkat keras minimum yang dibutuhkan untuk mengakses Bantuin! adalah sebagai berikut.

1.  prosesor *dual-core* 1,5 GHz atau setara;

2.  memori (RAM) minimal 4 GB;

3.  ruang penyimpanan kosong minimal 500 MB;

4.  perangkat berupa komputer, laptop, tablet, atau *smartphone*; dan

5.  koneksi internet minimal 1 Mbps.

### 3.3.2 Perangkat Lunak

Perangkat lunak minimum yang dibutuhkan adalah sebagai berikut.

1.  sistem operasi Windows 10 atau yang lebih baru, Linux, Android, atau iOS yang masih didukung oleh *browser*;

2.  *web browser* Google Chrome, Mozilla Firefox, Microsoft Edge, atau Safari versi terbaru yang masih mendapat dukungan;

3.  HTML5 dan CSS3 yang didukung *browser* untuk menampilkan struktur dan tampilan halaman;

4.  JavaScript dalam keadaan aktif agar fitur interaktif berjalan;

5.  *cookies* aktif untuk proses autentikasi dan pengelolaan sesi; dan

6.  izin akses lokasi pada *browser* agar jarak teknisi dari pengguna dapat ditampilkan pada peta Leaflet dan OpenStreetMap.

### 3.3.3 Keterangan

Spesifikasi di atas menjadi kebutuhan awal agar pengguna dapat mengakses Bantuin! secara daring. Pengguna tidak perlu mengunduh atau memasang aplikasi tambahan. Tampilan sistem dirancang responsif sehingga menyesuaikan ukuran layar perangkat.

Pertimbangan tersebut sejalan dengan Parlakkılıç (2022), yang melalui survei terhadap 130 mahasiswa menemukan hubungan yang kuat antara desain responsif dan *usability* situs web akademik. Dari sisi kinerja, Rochim et al. (2023) mengukur waktu respons tiga versi halaman web, yaitu *native web*, *mobile web*, dan *progressive web app*. Hasil penelitian itu menunjukkan bahwa waktu respons patut diperhatikan pada sistem berbasis web seperti Bantuin!.

## 3.4 Analisis Sistem

Analisis sistem dilakukan untuk memahami proses pencarian dan pemesanan jasa teknisi yang berjalan saat ini beserta masalah yang dialami pengguna. Hasil analisis menjadi dasar penyusunan sistem yang akan dibangun.

### 3.4.1 Sistem yang Sedang Berjalan

Pada sistem yang berjalan, layanan jasa teknisi berlangsung secara langsung tanpa sistem terpusat. Alurnya sebagai berikut.

1.  pengguna yang membutuhkan perbaikan mencari rekomendasi teknisi dari keluarga atau media sosial;

2.  pengguna menghubungi teknisi melalui WhatsApp untuk berkonsultasi mengenai biaya dan ketersediaan;

3.  pengguna menyetujui biaya dan jadwal, lalu memilih teknisi untuk datang;

4.  teknisi datang ke lokasi dan melakukan pekerjaan perbaikan; dan

5.  pengguna membayar secara tunai di tempat, lalu layanan selesai tanpa bukti digital dan riwayat terpusat.

Pada alur tersebut, informasi yang diperoleh pengguna terbatas pada percakapan WhatsApp dan rekomendasi. Tidak ada halaman khusus yang memuat profil dan portofolio teknisi secara terstruktur, sehingga keputusan memilih teknisi lebih banyak bergantung pada rekomendasi orang lain atau keterangan dari teknisi sendiri.

Karena pembayaran dilakukan secara tunai, bukti pembayaran dan riwayat layanan tidak tersimpan dalam satu sistem digital. Akibatnya, pengguna sulit menelusuri layanan yang pernah dipakai.

Alur sistem yang berjalan digambarkan pada Gambar 3.1.

![Gambar 3.1 Alur Sistem yang Berjalan](images/image20.jpeg)

Gambar 3.1 Alur Sistem yang Berjalan

Dari proses tersebut, penulis menemukan enam kendala yang dirangkum pada Tabel 3.2.

Tabel 3.2 Kendala Sistem yang Berjalan

| **No** | **Kendala**                                                                                                                                                                         |
|--------|-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| 1      | **Pencarian belum terpusat.** Pengguna mencari lewat WhatsApp, rekomendasi lisan, atau media sosial, dan tidak punya satu tempat yang memuat pilihan teknisi.                       |
| 2      | **Ketersediaan tidak terlihat.** Pengguna tidak dapat melihat ketersediaan secara *real-time* dan harus menghubungi teknisi lebih dulu untuk tahu apakah ia dapat menerima pesanan. |
| 3      | **Tarif jasa belum jelas di awal.** Perkiraan biaya baru diketahui setelah pengguna bertanya langsung kepada teknisi.                                                               |
| 4      | **Reputasi, keahlian, dan lokasi sulit dibandingkan.** Portofolio, pengalaman, penilaian pengguna sebelumnya, dan jarak teknisi tidak tersaji dalam satu tempat.                    |
| 5      | **Pembayaran tunai tanpa bukti digital.** Jadwal, pesanan, dan pembayaran tidak tercatat sehingga riwayat layanan sulit ditelusuri.                                                 |
| 6      | **Kualitas teknisi belum diperiksa pihak pengelola.** Tidak ada verifikasi identitas dan kompetensi, sehingga kualitas hanya dinilai dari rekomendasi.                              |

Keenam kendala menunjukkan bahwa sistem yang berjalan belum memberi informasi yang cukup kepada pengguna sebelum memesan. Diperlukan sistem yang menyajikan keahlian, portofolio, tarif jasa, lokasi, dan riwayat transaksi secara terstruktur.

### 3.4.2 Sistem yang Akan Dibangun

#### 3.4.2.1 Gambaran Umum

Sistem yang akan dibangun adalah Bantuin!, sistem informasi berbasis web untuk penyewaan jasa teknisi dan tenaga bantuan berdasarkan lokasi. Seluruh proses berlangsung dalam satu *platform* dengan alur sebagai berikut.

1.  pengguna masuk ke sistem, lalu mencari teknisi berdasarkan kategori jasa dan lokasi terdekat yang dihitung dengan rumus Haversine dan ditampilkan pada peta OpenStreetMap;

2.  sistem menampilkan daftar teknisi beserta keahlian, tarif jasa, jarak, ketersediaan, rating, dan portofolio sehingga pengguna dapat membandingkannya;

3.  pengguna memilih teknisi, menentukan jadwal, membuat pesanan setelah melihat tarif jasa, lalu membayar melalui sistem (simulasi);

4.  dana ditampung lebih dulu oleh sistem;

5.  teknisi menerima atau menolak pesanan. Jika ditolak, dana dikembalikan; jika diterima, teknisi mengerjakannya dan mengunggah bukti berupa foto atau video;

6.  setelah layanan selesai, dana dibagi sesuai skema bagi hasil dan pendapatan dicairkan kepada mitra, lalu pengguna memberi rating dan ulasan; dan

7.  sistem menyimpan riwayat pesanan, pembayaran, dan ulasan sebagai bukti transaksi.

Alur tersebut ditunjukkan pada Gambar 3.2. Alur ini terpusat pada satu sistem yang menghubungkan pengguna, teknisi, dan admin. Peran admin, yaitu memverifikasi mitra, mengelola kategori jasa, dan memantau transaksi, dijelaskan pada 3.4.2.2.

![Gambar 3.2 Alur Sistem yang Akan Dibangun](images/image21.jpeg)

Gambar 3.2 Alur Sistem yang Akan Dibangun

#### 3.4.2.2 Identifikasi Aktor

Bantuin! memiliki tiga aktor. Peran masing-masing aktor di dalam sistem dirinci pada Tabel 3.3.

Tabel 3.3 Aktor dan Peran dalam Sistem

| **Aktor**           | **Aktivitas di sistem**                                                                                                                                                                                                                     |
|---------------------|---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| Pengguna (customer) | Mendaftar dan masuk ke sistem; mencari teknisi menurut kategori jasa dan lokasi; melihat profil, tarif jasa, ketersediaan, dan rating teknisi; membuat pesanan dengan jadwal; membayar; melihat riwayat layanan; memberi rating dan ulasan. |
| Teknisi (mitra)     | Mendaftar sebagai mitra dan melengkapi dokumen persyaratan; mengatur profil, tarif jasa, dan ketersediaan; menerima dan mengerjakan pesanan; melihat pendapatan dan pencairannya.                                                           |
| Admin               | Memverifikasi pendaftaran mitra; mengelola kategori jasa; memantau transaksi yang berlangsung di sistem.                                                                                                                                    |

#### 3.4.2.3 Keterlibatan Mitra

Keterlibatan mitra dijelaskan dari awal sampai akhir dalam empat tahap. Pada tahap pendaftaran, teknisi membuat akun mitra dan melengkapi sertifikat kompetensi, KTP, ijazah, data pendukung lain, serta video portofolio. Pada tahap verifikasi, admin memeriksa dokumen tersebut, dan teknisi baru dapat beraktivitas di sistem setelah lolos pemeriksaan.

Pada tahap menerima pesanan, teknisi yang sudah terverifikasi tampil di hasil pencarian pengguna dan menerima pesanan sesuai jadwal. Bukti pesanan berupa foto atau video tersimpan di sistem. Pada tahap terakhir, yaitu pencairan, pendapatan mitra dari tarif jasa dicairkan setelah dana yang ditampung sistem dibagi menurut skema pada 3.4.2.4. Setiap tahap tercatat di sistem sehingga mitra dan admin dapat menelusurinya.

Pola ini juga dipakai pada sistem pemesanan jasa tukang berbasis web, yang mendaftarkan tukang sebagai mitra pada *platform* dan meneruskan pesanan setelah dikonfirmasi admin (Safitri & Erlansyah, 2022).

#### 3.4.2.4 Skema Bagi Hasil

Bantuin! menerapkan bagi hasil dengan komisi platform sebesar 10% dan pendapatan mitra sebesar 90% dari tarif jasa. Pembayaran dari pengguna tidak langsung diterima teknisi. Sistem menampung dana lebih dulu, kemudian mencairkan bagian mitra setelah layanan selesai. Prinsip ini serupa dengan layanan *escrow* pada transaksi lelang daring, ketika pihak ketiga menahan pembayaran pembeli dan melepaskannya kepada penjual setelah pembeli menyatakan puas (Hu et al., 2004).

Sebagai ilustrasi perhitungan, jika tarif jasa sebuah pesanan Rp200.000, komisi platform adalah Rp20.000 dan pendapatan mitra Rp180.000. Angka ini hanya contoh untuk menjelaskan perhitungan dan bukan tarif sebenarnya. Pada prototipe, pembayaran dan pencairan masih berupa simulasi pencatatan status (ditampung, dicairkan, atau dikembalikan) tanpa payment gateway.

#### 3.4.2.5 Kebutuhan Fungsional

Kebutuhan fungsional Bantuin! disusun dari kendala pada Tabel 3.2. Kebutuhan ini menjadi acuan proses pada DFD dan rancangan antarmuka di Bab IV.

Tabel 3.4 Kebutuhan Fungsional

| **Kode** | **Kebutuhan**                                                                                       | **Aktor**                |
|----------|-----------------------------------------------------------------------------------------------------|--------------------------|
| KF-01    | Pendaftaran akun dan masuk ke sistem                                                                | Pengguna, teknisi, admin |
| KF-02    | Pencarian teknisi berdasarkan kategori jasa dan lokasi terdekat pada peta Leaflet dan OpenStreetMap | Pengguna                 |
| KF-03    | Penampilan ketersediaan teknisi                                                                     | Pengguna, teknisi        |
| KF-04    | Penampilan tarif jasa sejak awal pemesanan                                                          | Pengguna                 |
| KF-05    | Profil teknisi berisi keahlian, lokasi, rating, dan portofolio yang dapat dibandingkan              | Pengguna                 |
| KF-06    | Pemesanan terjadwal                                                                                 | Pengguna                 |
| KF-07    | Penyimpanan bukti pesanan berupa foto atau video                                                    | Pengguna, teknisi        |
| KF-08    | Pembayaran terpusat (simulasi) dengan dana ditampung dulu dan catatan transaksi                     | Pengguna                 |
| KF-09    | Riwayat pesanan dan pembayaran                                                                      | Pengguna, teknisi        |
| KF-10    | Rating dan ulasan setelah layanan selesai                                                           | Pengguna                 |
| KF-11    | Pendaftaran mitra dengan unggah dokumen dan video portofolio                                        | Teknisi                  |
| KF-12    | Verifikasi pendaftaran mitra                                                                        | Admin                    |
| KF-13    | Penerimaan atau penolakan pesanan oleh teknisi                                                      | Teknisi                  |
| KF-14    | Perhitungan bagi hasil 10% dan 90% serta pencairan pendapatan mitra                                 | Teknisi, admin           |
| KF-15    | Pengelolaan kategori jasa                                                                           | Admin                    |
| KF-16    | Pemantauan transaksi                                                                                | Admin                    |

#### 3.4.2.6 Kebutuhan Non-fungsional

Kebutuhan non-fungsional menetapkan mutu yang diharapkan dari sistem. Rinciannya tersaji pada Tabel 3.5.

Tabel 3.5 Kebutuhan Non-fungsional

| **Kode** | **Aspek**              | **Keterangan**                                                                                                                                                       |
|----------|------------------------|----------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| KNF-01   | Responsif              | Tampilan menyesuaikan ukuran layar komputer, laptop, tablet, dan *smartphone* (3.3).                                                                                 |
| KNF-02   | Kemudahan penggunaan   | Alur mencari, memesan, dan membayar mudah diikuti pengguna tanpa pelatihan khusus.                                                                                   |
| KNF-03   | Keamanan data          | Dokumen pribadi mitra, seperti KTP dan ijazah, serta data transaksi hanya dapat diakses pihak yang berwenang melalui autentikasi dan pembagian hak akses tiap aktor. |
| KNF-04   | Waktu respons          | Halaman pencarian dan peta ditargetkan tampil dalam waktu kurang dari 3 detik.                                                                                       |
| KNF-05   | Konsistensi data       | Data pesanan, pembayaran, dan bagi hasil tercatat konsisten dan dapat ditelusuri.                                                                                    |
| KNF-06   | Ketersediaan           | Sistem diakses melalui web browser. Tampilan peta membutuhkan koneksi internet untuk memuat data OpenStreetMap.                                                      |
| KNF-07   | Kemudahan pemeliharaan | Kode disusun dengan konsep MVC pada Laravel agar lebih terstruktur (Santoso et al., 2021).                                                                           |

#### 3.4.2.7 Perbandingan dengan Sistem yang Berjalan

Perbedaan sistem yang berjalan dan sistem yang akan dibangun terlihat dari proses pencarian sampai penilaian layanan, seperti dirangkum pada Tabel 3.6.

Tabel 3.6 Perbandingan Sistem yang Berjalan dan Sistem yang Akan Dibangun

| **Aspek**                   | **Sistem yang berjalan**                                                    | **Bantuin!**                                                                                 |
|-----------------------------|-----------------------------------------------------------------------------|----------------------------------------------------------------------------------------------|
| Pencarian teknisi           | Lewat rekomendasi orang lain, media sosial, atau WhatsApp.                  | Lewat *website* berdasarkan kategori jasa dan lokasi pada peta OpenStreetMap.                |
| Informasi teknisi           | Diperoleh dari komunikasi pribadi atau rekomendasi.                         | Profil, keahlian, dan video portofolio dapat dilihat sebelum memesan.                        |
| Pemilihan teknisi           | Sulit membandingkan karena lokasi, reputasi, dan pengalaman tidak terpusat. | Profil, lokasi, tarif jasa, rating, dan ulasan tersaji dalam satu *platform*.                |
| Ketersediaan dan tarif jasa | Harus ditanyakan langsung kepada teknisi.                                   | Ditampilkan di sistem sebelum pengguna memesan.                                              |
| Pemesanan                   | Lewat komunikasi langsung tanpa pencatatan terpusat.                        | Pesanan dan jadwal tercatat di sistem.                                                       |
| Pembayaran                  | Umumnya tunai tanpa bukti transaksi yang terintegrasi.                      | Ditampung dulu oleh sistem, lalu dibagi dengan komisi platform 10% dan pendapatan mitra 90%. |
| Verifikasi teknisi          | Belum ada pemeriksaan oleh pengelola.                                       | Admin memverifikasi dokumen mitra sebelum mitra beraktivitas.                                |
| Riwayat dan penilaian       | Belum ada pencatatan digital terpusat.                                      | Riwayat layanan tersimpan dan pengguna dapat memberi rating dan ulasan.                      |

Dengan demikian, Bantuin! diusulkan sebagai jawaban atas keterbatasan pencarian dan pemesanan jasa teknisi yang masih manual. Rancangannya menekankan informasi teknisi yang jelas, pencarian berdasarkan lokasi, tarif jasa yang transparan, verifikasi mitra, serta pencatatan pemesanan dan pembayaran secara digital.

## 3.5 SDLC Waterfall

Penulis memakai *System Development Life Cycle* (SDLC) dengan model *Waterfall*. Model ini dipilih karena tahapannya berurutan, mulai dari analisis kebutuhan sampai pemeliharaan, dan hasil tiap tahap menjadi dasar tahap berikutnya. Urutan tersebut membantu penulis menjaga arah perancangan Bantuin! dari awal. Tahapan serupa diuraikan dalam kajian tentang rancangan sistem informasi (Sumbodo & Mustofa, 2025). Model *Waterfall* terdiri atas lima tahap berikut.

### 3.5.1 Analisis Kebutuhan (*Requirement Analysis*)

Pada tahap ini penulis mengidentifikasi masalah dalam pencarian dan pemesanan jasa teknisi, yaitu pencarian lewat WhatsApp dan rekomendasi, minimnya informasi portofolio, tarif jasa yang tidak jelas, informasi lokasi dan ketersediaan yang terbatas, serta pencatatan transaksi yang belum terpusat. Hasilnya berupa kebutuhan sistem untuk tiga aktor, yaitu pengguna (customer), teknisi (mitra), dan admin, sebagaimana diuraikan pada 3.4.

### 3.5.2 Perancangan Sistem (*System Design*)

Kebutuhan yang sudah dianalisis diterjemahkan menjadi rancangan sistem pada Bab IV. Rancangan itu berupa *context diagram*, *Data Flow Diagram* (DFD), *flowchart*, *Entity Relationship Diagram* (ERD), dan rancangan antarmuka. Perancangan memperhatikan pencarian berdasarkan kategori dan lokasi dengan peta Leaflet dan OpenStreetMap, profil dan portofolio teknisi, tarif jasa, pemesanan, pembayaran, serta rating dan ulasan.

### 3.5.3 Implementasi (*Implementation*)

Implementasi adalah penerjemahan rancangan menjadi program melalui penulisan kode. Teknologi yang digunakan adalah HTML, CSS dengan Bootstrap, PHP, Laravel, MySQL dengan phpMyAdmin, dan Composer. Visual Studio Code menjadi editor kode, sedangkan XAMPP menjadi server lokal. Pada tahap ini penulis membangun prototipe Bantuin! dan mengisinya dengan data dummy, yaitu 1 akun admin, 3 akun pengguna, 5 akun teknisi, 3 kategori jasa, dan 5 pesanan contoh. Data dummy dipakai agar pengujian tidak memakai data pribadi yang sebenarnya.

### 3.5.4 Pengujian (*Testing*)

Pengujian dilakukan setelah prototipe selesai dibangun untuk memastikan setiap fitur berjalan sesuai kebutuhan pada Tabel 3.4. Pengujian dilakukan dengan data dummy pada server lokal, berupa pengujian otomatis (feature test PHPUnit, 29 pengujian dengan 242 asersi dinyatakan lulus) dan uji coba manual black box melalui browser pada laptop. Hasil pengujian disajikan pada Tabel 3.7.

Tabel 3.7 Hasil Pengujian Fungsional dengan Data Dummy

| **No** | **Fitur yang diuji**                               | **Data dummy**                                                                | **Hasil yang diharapkan**                                          | **Hasil** |
|--------|----------------------------------------------------|-------------------------------------------------------------------------------|--------------------------------------------------------------------|-----------|
| 1      | Pendaftaran dan masuk (KF-01)                      | Email pengguna01@bantuin.test dan kata sandi dummy                            | Akun terdaftar dan pengguna masuk ke halaman utama                 | Berhasil  |
| 2      | Pendaftaran mitra (KF-11)                          | Akun teknisi dummy dengan berkas contoh KTP, sertifikat, dan video portofolio | Berkas tersimpan dan status mitra menunggu verifikasi              | Berhasil  |
| 3      | Verifikasi mitra (KF-12)                           | Akun mitra dummy berstatus menunggu                                           | Status berubah menjadi terverifikasi dan mitra tampil di pencarian | Berhasil  |
| 4      | Pencarian teknisi (KF-02)                          | Kategori servis AC dan titik lokasi uji di Kota Palembang                     | Daftar teknisi tampil berurutan menurut jarak terdekat             | Berhasil  |
| 5      | Profil, tarif, dan ketersediaan (KF-03 s.d. KF-05) | Profil teknisi dummy servis AC dengan tarif Rp150.000                         | Keahlian, portofolio, rating, tarif, dan ketersediaan tampil       | Berhasil  |
| 6      | Pemesanan terjadwal (KF-06, KF-13)                 | Jadwal dummy satu hari setelah pesanan dibuat                                 | Pesanan tersimpan dan dapat diterima atau ditolak teknisi          | Berhasil  |
| 7      | Pembayaran (KF-08)                                 | Pembayaran dummy Rp200.000                                                    | Status pembayaran menjadi ditampung                                | Berhasil  |
| 8      | Bagi hasil dan pencairan (KF-14)                   | Tarif jasa Rp200.000                                                          | Komisi platform Rp20.000 dan pendapatan mitra Rp180.000            | Berhasil  |
| 9      | Rating dan ulasan (KF-10)                          | Rating 5 dan ulasan dummy                                                     | Rating dan ulasan tersimpan serta tampil di profil teknisi         | Berhasil  |
| 10     | Riwayat dan bukti pesanan (KF-07, KF-09)           | Pesanan dummy selesai dengan foto bukti contoh                                | Riwayat pesanan, pembayaran, dan bukti tersimpan                   | Berhasil  |

Kesepuluh skenario pada Tabel 3.7 berjalan sesuai hasil yang diharapkan.

### 3.5.5 Pemeliharaan (*Maintenance*)

Pemeliharaan berlangsung setelah sistem diterapkan agar sistem tetap berjalan baik, misalnya dengan memperbaiki kesalahan program, menyesuaikan fitur, dan mengembangkan sistem menurut kebutuhan pengguna. Dalam penelitian ini, pemeliharaan dilakukan terbatas pada perbaikan kesalahan yang ditemukan saat pengujian dengan data dummy, antara lain pesanan yang belum tersimpan ke basis data, status ketersediaan teknisi yang belum sinkron, dan nama berkas yang bertumpuk pada halaman verifikasi admin. Kesalahan tersebut telah diperbaiki.

Penerapan model *Waterfall* pada Bantuin! dengan demikian mencakup seluruh tahap, mulai dari analisis kebutuhan, perancangan, implementasi, dan pengujian sampai pemeliharaan terbatas. Hasil pengujian dengan data dummy menunjukkan bahwa fitur utama yang diuji berjalan sesuai kebutuhan.

# BAB IV HASIL DAN PEMBAHASAN

Bab ini menyajikan hasil analisis sistem Bantuin! dan rancangan aliran datanya. Pembahasan disusun berdasarkan kendala pada Tabel 3.2 dan kebutuhan fungsional pada Tabel 3.4.

## 4.1 Analisis Sistem

Hasil analisis pada 3.4 menunjukkan bahwa proses pencarian dan pemesanan jasa teknisi yang berjalan masih manual, tersebar, dan tidak tercatat. Setiap kendala dijawab dengan kebutuhan fungsional tertentu, yang kemudian dikelompokkan menjadi proses pada DFD seperti ditunjukkan pada Tabel 4.1.

Tabel 4.1 Hasil Analisis Kendala dan Solusi Sistem

| **Kendala**                                       | **Solusi pada Bantuin!**                                                                   | **Kebutuhan**                         | **Proses DFD** |
|---------------------------------------------------|--------------------------------------------------------------------------------------------|---------------------------------------|----------------|
| Pencarian belum terpusat                          | Pencarian teknisi berdasarkan kategori jasa dan lokasi dalam satu platform                 | KF-02, KF-15                          | 3.0, 4.0       |
| Ketersediaan tidak terlihat                       | Teknisi memperbarui ketersediaan yang ditampilkan kepada pengguna                          | KF-03                                 | 3.0, 4.0       |
| Tarif jasa belum jelas di awal                    | Tarif jasa ditampilkan sebelum pesanan dibuat                                              | KF-04                                 | 3.0, 4.0, 5.0  |
| Reputasi, keahlian, dan lokasi sulit dibandingkan | Profil, portofolio, jarak, rating, dan ulasan teknisi ditampilkan bersama                  | KF-05, KF-10                          | 4.0, 7.0       |
| Pembayaran tunai tanpa bukti digital              | Pemesanan terjadwal, pembayaran terpusat, bagi hasil, bukti transaksi, dan riwayat layanan | KF-06 s.d. KF-09, KF-13, KF-14, KF-16 | 5.0, 6.0, 8.0  |
| Kualitas teknisi belum diperiksa                  | Admin memverifikasi dokumen dan video portofolio calon mitra                               | KF-11, KF-12                          | 2.0            |

Selain keenam kendala tersebut, KF-01 (pendaftaran akun dan masuk ke sistem) ditangani oleh proses 1.0 sebagai dasar pembagian hak akses setiap aktor.

Sistem berinteraksi dengan tiga aktor pada Tabel 3.3, yaitu pengguna, teknisi (mitra), dan admin. Ketiganya menjadi entitas eksternal pada diagram. Data yang masuk dan keluar pada setiap entitas dirangkum pada Tabel 4.2.

Tabel 4.2 Entitas Eksternal dan Aliran Data

| **Entitas**         | **Data masuk ke sistem**      | **Data keluar dari sistem**      |
|---------------------|-------------------------------|----------------------------------|
| Pengguna (customer) | data registrasi               | informasi registrasi             |
|                     | data login                    | informasi data login             |
|                     | kriteria pencarian            | daftar teknisi                   |
|                     | data pilihan teknisi          | profil teknisi                   |
|                     | data pesanan                  | status pesanan                   |
|                     | data jadwal                   | informasi jadwal                 |
|                     | data pembayaran               | bukti transaksi                  |
|                     | data konfirmasi selesai       | informasi pengembalian dana      |
|                     | data rating                   | informasi rating                 |
|                     | data ulasan                   | informasi ulasan                 |
|                     | \-                            | informasi riwayat layanan        |
| Teknisi (mitra)     | data login                    | informasi data login             |
|                     | data pendaftaran mitra        | status verifikasi                |
|                     | data profil                   | informasi profil                 |
|                     | data tarif                    | informasi tarif                  |
|                     | data ketersediaan             | informasi ketersediaan           |
|                     | data konfirmasi pesanan       | informasi pesanan masuk          |
|                     | data status pengerjaan        | informasi status pesanan         |
|                     | data bukti pengerjaan         | informasi riwayat layanan        |
|                     | permintaan pendapatan         | informasi pendapatan             |
|                     | \-                            | informasi pencairan              |
| Admin               | data login                    | informasi data login             |
|                     | data validasi registrasi      | informasi validasi registrasi    |
|                     | data hasil verifikasi         | informasi data pendaftaran mitra |
|                     | data kategori jasa            | informasi kategori jasa          |
|                     | permintaan rekap bagi hasil   | rekap bagi hasil                 |
|                     | data pencairan                | informasi pencairan              |
|                     | permintaan pantauan transaksi | pantauan transaksi               |

## 4.2 Perancangan Sistem

Perancangan sistem pada bagian ini menggunakan *context diagram* dan *Data Flow Diagram* (DFD) dengan notasi De Marco dan Yourdon pada Gambar 2.1.

### 4.2.1 Context Diagram

*Context diagram* menggambarkan Bantuin! sebagai satu proses utama beserta hubungannya dengan tiga entitas eksternal, yaitu pengguna, teknisi (mitra), dan admin, seperti ditunjukkan pada Gambar 4.1. Setiap entitas dihubungkan dengan satu panah data masuk dan satu panah data keluar, dan rincian datanya dituliskan di samping panah serta dirangkum pada Tabel 4.2.

![Context Diagram Sistem Bantuin! dengan tiga entitas: Pengguna, Teknisi (mitra), dan Admin](images/image22.png)

Gambar 4.1 Context Diagram Sistem Bantuin!

Pengguna mengirim data registrasi, data login, kriteria pencarian, data pilihan teknisi, data pesanan, data jadwal, data pembayaran, data konfirmasi selesai, data rating, dan data ulasan. Sistem membalasnya dengan informasi registrasi, informasi data login, daftar teknisi, profil teknisi, status pesanan, informasi jadwal, bukti transaksi, informasi pengembalian dana, informasi riwayat layanan, informasi rating, dan informasi ulasan. Teknisi (mitra) mengirim data login, data pendaftaran mitra, data profil, data tarif, data ketersediaan, data konfirmasi pesanan, data status pengerjaan, data bukti pengerjaan, dan permintaan pendapatan. Sistem membalasnya dengan informasi data login, status verifikasi, informasi profil, informasi tarif, informasi ketersediaan, informasi pesanan masuk, informasi status pesanan, informasi riwayat layanan, informasi pendapatan, dan informasi pencairan. Admin mengirim data login, data validasi registrasi, data hasil verifikasi, data kategori jasa, permintaan rekap bagi hasil, data pencairan, dan permintaan pantauan transaksi. Sistem membalasnya dengan informasi data login, informasi validasi registrasi, informasi data pendaftaran mitra, informasi kategori jasa, rekap bagi hasil, informasi pencairan, dan pantauan transaksi.

### 4.2.2 Data Flow Diagram (DFD)

DFD menguraikan proses pada *context diagram* menjadi proses yang lebih rinci, lengkap dengan penyimpanan datanya.

#### 4.2.2.1 DFD Level 0

DFD Level 0 terdiri atas delapan proses dan enam penyimpanan data, yaitu Akun, Teknisi, Kategori, Pesanan, Pembayaran, dan Ulasan, seperti ditunjukkan pada Gambar 4.2.

Proses 1.0 mengelola pendaftaran dan *login*. Proses 2.0 menerima berkas calon mitra dan mencatat hasil verifikasi admin. Proses 3.0 menyimpan profil, tarif, ketersediaan, dan kategori jasa. Proses 4.0 menggabungkan data tersebut dengan ulasan untuk menampilkan daftar teknisi.

Proses 5.0 mencatat pesanan, pengerjaannya, dan konfirmasi selesai dari pengguna. Proses 6.0 menerima pembayaran, menampung dana, menghitung bagi hasil, mengembalikan dana kepada pengguna jika pesanan ditolak teknisi, dan mencatat pencairan pendapatan mitra yang dilakukan admin setelah pengguna mengonfirmasi pesanan selesai. Proses 7.0 menyimpan rating dan ulasan untuk pesanan yang selesai. Proses 8.0 menyajikan riwayat layanan kepada pengguna dan teknisi serta pantauan transaksi kepada admin.

![DFD Level 0 Sistem Bantuin!](images/image23.png)

Gambar 4.2 DFD Level 0 Sistem Bantuin!

### 4.2.3 *Flowchart*

*Flowchart* Bantuin! dibagi menjadi tiga sesuai peran, yaitu pengguna, teknisi, dan admin.

#### 4.2.3.1 *Flowchart* Pengguna

Pengguna *login*, mencari teknisi, memilih jadwal, membuat pesanan, dan membayar. Setelah pekerjaan selesai, pengguna memberi rating dan ulasan.

![](images/image24.png)

Gambar 4.3 Flowchart Pengguna

#### 4.2.3.2 *Flowchart* Teknisi

Teknisi yang belum terverifikasi mengunggah dokumen dan menunggu pemeriksaan admin. Jika ditolak, sistem menampilkan status penolakan. Teknisi terverifikasi mengatur profil, tarif, dan ketersediaan, menerima atau menolak pesanan, mengerjakannya, mengunggah bukti, lalu memperoleh bagi hasil setelah pelanggan mengonfirmasi pekerjaan selesai.

![](images/image25.png)

Gambar 4.4 Flowchart Teknisi

#### 4.2.3.3 *Flowchart* Admin

Setelah login, admin memverifikasi mitra, mengelola kategori jasa, atau memantau transaksi dan mencairkan dana pesanan yang sudah selesai.

![](images/image26.png)

Gambar 4.5 Flowchart Admin

### 4.2.4 *Entity Relationship Diagram* (ERD)

ERD berikut menggunakan simbol pada Gambar 2.3, yaitu persegi panjang untuk entitas, belah ketupat untuk relasi, elips untuk atribut, dan garis penghubung. Kunci utama (*primary key*) ditandai dengan satu garis bawah, sedangkan kunci tamu (*foreign key*) ditandai dengan dua garis bawah.

![](images/image27.png)

Gambar 4.6 Entity Relationship Diagram Sistem Bantuin!

Satu akun dapat memiliki satu data teknisi dan membuat banyak pesanan. Satu kategori menaungi banyak teknisi, dan satu teknisi dapat menerima banyak pesanan. Setiap pesanan memiliki paling banyak satu pembayaran dan satu ulasan.

### 4.2.5 *Blockchart*

*Blockchart* berikut menggabungkan alur pendaftaran mitra, pemesanan, pembayaran, penilaian, dan pemantauan transaksi antara pengguna, sistem, teknisi, dan admin. Alur dimulai dari pendaftaran teknisi. Jika verifikasi ditolak, sistem menampilkan status penolakan. Jika pesanan ditolak teknisi, dana dikembalikan kepada pengguna.

![](images/image28.png)

Gambar 4.7 Blockchart Sistem Bantuin!

### 4.2.6 Kamus Data

Kamus data menjelaskan struktur tiap entitas pada ERD. PK berarti kunci utama dan FK berarti kunci tamu.

akun = @id_akun + nama + email + password + no_hp + peran

Tabel 4.3 Kamus Data Akun

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan**         |
|----------------|----------|------------|------------------------|
| id_akun        | INT      | 11         | PK                     |
| nama           | VARCHAR  | 100        | Nama lengkap           |
| email          | VARCHAR  | 100        | Email untuk login      |
| password       | VARCHAR  | 255        | Kata sandi terenkripsi |
| no_hp          | VARCHAR  | 15         | Nomor telepon          |
| peran          | VARCHAR  | 10         | pengguna/teknisi/admin |

teknisi = @id_teknisi + id_akun + id_kategori + keahlian + tarif + lokasi + ketersediaan + dokumen + video_portofolio + status_verifikasi

Tabel 4.4 Kamus Data Teknisi

| **Nama Field**    | **Tipe** | **Ukuran** | **Keterangan**                 |
|-------------------|----------|------------|--------------------------------|
| id_teknisi        | INT      | 11         | PK                             |
| id_akun           | INT      | 11         | FK ke Akun                     |
| id_kategori       | INT      | 11         | FK ke Kategori                 |
| keahlian          | VARCHAR  | 150        | Keahlian teknisi               |
| tarif             | DECIMAL  | 12,2       | Tarif jasa                     |
| lokasi            | VARCHAR  | 100        | Koordinat lokasi               |
| ketersediaan      | VARCHAR  | 20         | tersedia/tidak                 |
| dokumen           | VARCHAR  | 255        | Path dokumen persyaratan       |
| video_portofolio  | VARCHAR  | 255        | Path video                     |
| status_verifikasi | VARCHAR  | 20         | Menunggu/terverifikasi/ditolak |

kategori = @id_kategori + nama_kategori + tarif_acuan + aktif

Tabel 4.5 Kamus Data Kategori

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan**                      |
|----------------|----------|------------|-------------------------------------|
| id_kategori    | INT      | 11         | PK                                  |
| nama_kategori  | VARCHAR  | 50         | Nama kategori jasa                  |
| tarif_acuan    | DECIMAL  | 12,2       | Tarif acuan kategori (boleh kosong) |
| aktif          | TINYINT  | 1          | Status aktif kategori               |

pesanan = @id_pesanan + id_akun + id_teknisi + jadwal + alamat + total_tarif + status + bukti

Tabel 4.6 Kamus Data Pesanan

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan**                      |
|----------------|----------|------------|-------------------------------------|
| id_pesanan     | INT      | 11         | PK                                  |
| id_akun        | INT      | 11         | FK ke Akun (pemesan)                |
| id_teknisi     | INT      | 11         | FK ke Teknisi                       |
| jadwal         | DATETIME | \-         | Jadwal pengerjaan                   |
| alamat         | VARCHAR  | 255        | Alamat atau detail pekerjaan        |
| total_tarif    | DECIMAL  | 12,2       | Tarif jasa pesanan                  |
| status         | VARCHAR  | 20         | menunggu/dikerjakan/ditolak/selesai |
| bukti          | VARCHAR  | 255        | Path foto/video                     |

pembayaran = @id_pembayaran + id_pesanan + jumlah + komisi + pendapatan_mitra + status + tanggal_bayar

Tabel 4.7 Kamus Data Pembayaran

| **Nama Field**   | **Tipe** | **Ukuran** | **Keterangan**                   |
|------------------|----------|------------|----------------------------------|
| id_pembayaran    | INT      | 11         | PK                               |
| id_pesanan       | INT      | 11         | FK ke Pesanan                    |
| jumlah           | DECIMAL  | 12,2       | Jumlah dibayar                   |
| komisi           | DECIMAL  | 12,2       | 10% dari tarif                   |
| pendapatan_mitra | DECIMAL  | 12,2       | 90% dari tarif                   |
| status           | VARCHAR  | 20         | ditampung/dicairkan/dikembalikan |
| tanggal_bayar    | DATETIME | \-         | Waktu pembayaran                 |

ulasan = @id_ulasan + id_pesanan + rating + komentar + tanggal

Tabel 4.8 Kamus Data Ulasan

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan**   |
|----------------|----------|------------|------------------|
| id_ulasan      | INT      | 11         | PK               |
| id_pesanan     | INT      | 11         | FK ke Pesanan    |
| rating         | INT      | 11         | Nilai 1 sampai 5 |
| komentar       | TEXT     | \-         | Isi ulasan       |
| tanggal        | DATETIME | \-         | Waktu ulasan     |

### 4.2.7 Rancangan Halaman Aplikasi

Bagian ini menyajikan rancangan tata letak halaman utama Bantuin!.

#### 4.2.7.1 Rancangan Halaman *Login*

![](images/image29.png)

Gambar 4.8 Rancangan Halaman Login

Rancangan halaman login memuat pilihan masuk atau daftar, pilihan peran, isian email dan kata sandi, serta tombol masuk.

#### 4.2.7.2 Rancangan Halaman Beranda Pengguna

![](images/image30.png)

Gambar 4.9 Rancangan Halaman Beranda Pengguna

Rancangan beranda pengguna memuat menu, filter pencarian, daftar teknisi, dan peta.

#### 4.2.7.3 Rancangan Halaman Pencarian Teknisi

![](images/image31.png)

Gambar 4.10 Rancangan Halaman Pencarian Teknisi

Rancangan pencarian teknisi memuat filter kategori, lokasi, dan ketersediaan, serta kartu teknisi berisi rating, jarak, dan tarif.

#### 4.2.7.4 Rancangan Halaman Pemesanan dan Pembayaran

![](images/image32.png)

Gambar 4.11 Rancangan Halaman Pemesanan dan Pembayaran

Rancangan pemesanan memuat teknisi, tarif, jadwal, detail pekerjaan, dan tombol konfirmasi pembayaran.

#### 4.2.7.5 Rancangan Halaman Verifikasi Mitra

![](images/image33.png)

Gambar 4.12 Rancangan Halaman Verifikasi Mitra

Rancangan verifikasi mitra memuat daftar pendaftar, dokumen, video, serta tombol tolak dan setujui.

## 4.3 *Build Prototype*

Bagian ini memuat tampilan prototipe Bantuin! yang dibangun berdasarkan rancangan pada 4.2.

### 4.3.1 Tampilan Halaman *Login*

Halaman login menyediakan pilihan peran Customer, Mitra, dan Admin. Pengguna dan teknisi juga dapat mendaftar akun baru, sedangkan akun admin tidak dibuka untuk pendaftaran publik.

![](images/image34.png)

Gambar 4.13 Halaman Login Pengguna

![](images/image35.png)

Gambar 4.14 Halaman Login Mitra

![](images/image36.png)

Gambar 4.15 Halaman Login Admin

![](images/image37.png)

Gambar 4.16 Halaman Registrasi Pengguna

![](images/image38.png)

Gambar 4.17 Validasi Registrasi Saat Isian Belum Lengkap

![](images/image39.png)

Gambar 4.18 Registrasi Pengguna Berhasil

![](images/image40.png)

Gambar 4.19 Halaman Registrasi Mitra

![](images/image41.png)

Gambar 4.20 Registrasi Mitra Menunggu Verifikasi

### 4.3.2 Tampilan Halaman Beranda Pengguna

Beranda pengguna menampilkan daftar teknisi terverifikasi beserta peta sebaran lokasinya.

![](images/image42.png)

Gambar 4.21 Halaman Beranda Pengguna

### 4.3.3 Tampilan Halaman Pencarian Teknisi

Pencarian teknisi dilakukan pada halaman beranda. Pengguna dapat menyaring menurut kategori jasa, titik lokasi, dan ketersediaan. Daftar teknisi menampilkan jarak, rating, tarif jasa, dan ketersediaan, diurutkan dari jarak terdekat dan ditandai pada peta OpenStreetMap, sebagaimana terlihat pada gambar Halaman Beranda Pengguna.

### 4.3.4 Tampilan Halaman Pemesanan dan Pembayaran

Pengguna mengisi jadwal dan detail pekerjaan, lalu mengonfirmasi pembayaran simulasi. Dana tercatat ditampung sampai pengguna mengonfirmasi pekerjaan selesai, kemudian pengguna dapat memberi rating dan ulasan.

![](images/image43.png)

Gambar 4.22 Form Pemesanan Terjadwal

![](images/image44.png)

Gambar 4.23 Konfirmasi Pesanan Berhasil Dibuat

![](images/image45.png)

Gambar 4.24 Halaman Pesanan Aktif dan Dana Ditampung

![](images/image46.png)

Gambar 4.25 Konfirmasi Penyelesaian Pesanan

![](images/image47.png)

Gambar 4.26 Form Rating dan Ulasan

### 4.3.5 Tampilan Halaman Teknisi

Halaman teknisi menampilkan status verifikasi, ketersediaan, pendapatan, dan pesanan masuk. Teknisi dapat menerima atau menolak pesanan, mengunggah bukti pengerjaan, serta melihat lokasi pelanggan pada peta. Fitur Live Tracking pada prototipe masih berupa simulasi, bukan pelacakan GPS sebenarnya.

![](images/image48.png)

Gambar 4.27 Halaman Teknisi Belum Terverifikasi

![](images/image49.png)

Gambar 4.28 Pesanan Masuk pada Halaman Teknisi

![](images/image50.png)

Gambar 4.29 Unggah Bukti Penyelesaian Pesanan

![](images/image51.png)

Gambar 4.30 Pesanan Menunggu Konfirmasi Pelanggan

![](images/image52.png)

Gambar 4.31 Pendapatan dan Bagi Hasil Teknisi

### 4.3.6 Tampilan Halaman Admin

Halaman admin digunakan untuk memverifikasi dokumen dan video portofolio calon mitra, mengelola kategori jasa, memantau transaksi, serta mencairkan dana pesanan yang sudah selesai.

![](images/image53.png)

Gambar 4.32 Halaman Utama Admin

![](images/image54.png)

Gambar 4.33 Verifikasi Berkas Mitra

![](images/image55.png)

Gambar 4.34 Pemantauan Transaksi dan Pencairan Dana

# BAB V PENUTUP

## 5.1 Kesimpulan

Berdasarkan hasil analisis, perancangan, pembuatan prototipe, dan pengujian sistem Bantuin! yang telah diuraikan pada bab-bab sebelumnya, dapat ditarik kesimpulan sebagai berikut.

1.  Kemudahan mencari teknisi dirancang melalui pencarian berdasarkan kategori jasa dan lokasi dalam satu *platform* berbasis web. Daftar teknisi terverifikasi diurutkan dari jarak terdekat, ditandai pada peta Leaflet dan OpenStreetMap, serta disertai informasi ketersediaannya.

2.  Kejelasan biaya dipenuhi dengan menampilkan tarif jasa pada daftar dan profil teknisi, sehingga pengguna mengetahui tarif sebelum pesanan dibuat.

3.  Reputasi, keahlian, dan lokasi teknisi dapat dibandingkan dalam satu tempat melalui profil yang memuat keahlian, portofolio, jarak, *rating*, dan ulasan.

4.  Proses pemesanan, jadwal, dan pembayaran didokumentasikan melalui pemesanan terjadwal dan pembayaran terpusat yang masih berupa simulasi. Dana ditampung sampai pengguna mengonfirmasi pekerjaan selesai, sedangkan bukti pengerjaan, transaksi, dan riwayat layanan tersimpan di dalam sistem.

5.  Kualitas teknisi dijaga melalui verifikasi dokumen dan video portofolio oleh admin serta pemberian *rating* dan ulasan oleh pengguna. Skema bagi hasil diterapkan dengan komisi *platform* sebesar 10% dan pendapatan mitra sebesar 90% dari tarif jasa.

Pengujian prototipe dengan data *dummy* pada server lokal menunjukkan bahwa 29 pengujian otomatis dengan 242 asersi dinyatakan lulus dan kesepuluh skenario pada Tabel 3.7 berjalan sesuai hasil yang diharapkan. Hasil ini terbatas pada lingkungan pengujian karena sistem belum dioperasikan secara nyata.

## 5.2 Saran

Berdasarkan keterbatasan penelitian ini, saran untuk pengembangan sistem Bantuin! selanjutnya adalah sebagai berikut.

1.  Mengintegrasikan sistem dengan layanan *payment gateway* agar pembayaran, penampungan dana, pengembalian dana, dan pencairan pendapatan mitra dapat dilakukan secara nyata.

2.  Mengembangkan fitur *Live Tracking* yang masih berupa simulasi menjadi pelacakan berbasis GPS, dengan tetap memperhatikan persetujuan dan privasi pengguna lokasi.

3.  Melakukan uji coba langsung bersama calon pengguna dan teknisi di Kota Palembang untuk menilai kemudahan penggunaan dan kesesuaian fitur dengan kebutuhan.

4.  Memperkuat perlindungan data pribadi, khususnya dokumen mitra dan data transaksi, melalui pengujian keamanan sebelum sistem diterapkan.

5.  Menambah kategori jasa dan memperluas wilayah layanan secara bertahap setelah sistem berjalan stabil.

# DAFTAR PUSTAKA

Azzahra, F., & Wahyuningrum, D. (2023). Pemanfaatan WebGIS untuk visualisasi sebaran UMKM batik disertai rute realtime di Kota Yogyakarta. *Journal of Geospatial Information Science and Engineering, 6*(2), 58–67. <https://doi.org/10.22146/jgise.86549>

Chen, P. P.-S. (1976). The entity-relationship model—Toward a unified view of data. *ACM Transactions on Database Systems, 1*(1), 9–36. https://doi.org/10.1145/320434.320440

Composer. (n.d.). *Introduction*. <https://getcomposer.org/doc/00-intro.md>

DeMarco, T. (1979). *Structured analysis and system specification*. Yourdon Press.

Dharma, I. M. Y., Ananda, I. N. G. W. N., & Alzaki, M. R. (2018). Rancang bangun aplikasi pemesanan jasa service komputer berbasis web. *Jurnal Teknik Informatika, 10*(3). <https://ejurnal.ulbi.ac.id/index.php/informatika/article/download/442/284>

Hu, X., Lin, Z., Whinston, A. B., & Zhang, H. (2004). Hope or hype: On the viability of escrow services as trusted third parties in online auction environments. *Information Systems Research, 15*(3), 236–249. <https://doi.org/10.1287/isre.1040.0027>

International Organization for Standardization. (1985). *Information processing—Documentation symbols and conventions for data, program and system flowcharts, program network charts and system resources charts* (ISO Standard No. 5807:1985). <https://www.iso.org/standard/11955.html>

Kristanto, A. (2018). *Perancangan sistem informasi dan aplikasinya*. Gava Media.

Leaflet. (n.d.). Leaflet API reference. https://leafletjs.com/reference.html

MDN Web Docs. (n.d.-a). *CSS: Cascading Style Sheets*. Mozilla. <https://developer.mozilla.org/en-US/docs/Web/CSS>

MDN Web Docs. (n.d.-b). *HTML: HyperText Markup Language*. Mozilla. <https://developer.mozilla.org/en-US/docs/Web/HTML>

MDN Web Docs. (n.d.-c). *MVC*. Mozilla. <https://developer.mozilla.org/en-US/docs/Glossary/MVC>

Microsoft. (n.d.). *Core editor features*. Visual Studio Code. <https://code.visualstudio.com/docs/editing/getting-started/overview>

Padmawati, N., Raharja, M. A., & Kusuma, A. T. A. P. (2017). Sistem informasi manajemen akademik TKK berbasis web (Studi kasus: TKK Tegaljaya-Dalung). *Jurnal Teknologi Informasi dan Komputer, 3*(2), 142–149. <https://jurnal.undhirabali.ac.id/index.php/jutik/article/download/291/pdf>

Parlakkılıç, A. (2022). Evaluating the effects of responsive design on the usability of academic websites in the pandemic. *Education and Information Technologies, 27*, 1307–1322. <https://doi.org/10.1007/s10639-021-10650-9>

Petersen, K., Wohlin, C., & Baca, D. (2009). The waterfall model in large-scale development. In *Product-focused software process improvement* (pp. 386–400). Springer.

OpenStreetMap. (n.d.). About OpenStreetMap. <https://www.openstreetmap.org/about>

Rahman, D. N. (2016). Rancang bangun aplikasi location based service untuk pencarian rute terdekat bengkel resmi Honda pada wilayah Surabaya berbasis Android. *Jurnal Manajemen Informatika, 5*(2), 74–82. <https://ejournal.unesa.ac.id/index.php/jurnal-manajemen-informatika/article/view/16252/14761>

Rochim, R. V., Rahmatulloh, A., El Akbar, R. R., & Rizal, R. (2023). Performance comparison of response time native, mobile and progressive web application technology. *Innovation in Research of Informatics, 5*(1), 36–43. <https://doi.org/10.26555/innovatics.v5i1.7045>

Royce, W. W. (1970). Managing the development of large software systems. *Proceedings of IEEE WESCON, 26*, 1–9. https://faculty.washington.edu/hazeline/misc/reserve/royce_waterfall.pdf

Safitri, E., & Erlansyah, D. (2022). Sistem informasi pemesanan jasa tukang online berbasis website. *Jurnal Jupiter, 14*(2), 216–226. <https://jurnal.polsri.ac.id/index.php/jupiter/article/download/5073/2183/13264>

Santoso, G. B., Sinaga, T. M., & Zuhdi, A. (2021). MVC implementation in Laravel framework for development web-based e-commerce applications. *Intelmatics, 1*(1). <https://doi.org/10.25105/itm.v1i1.7867>

Saravanos, A. (2025). *A brief history of the waterfall model: Past, present, and future* \[Preprint\]. arXiv. <https://arxiv.org/abs/2510.03894>

Sommerville, I. (2011). *Software engineering* (9th ed.). Addison-Wesley.

Sukamto, R. A., & Shalahuddin, M. (2018). *Rekayasa perangkat lunak terstruktur dan berorientasi objek* (Edisi revisi). Informatika.

Sumbodo, M., & Mustofa. (2025). Analisis metode System Development Life Cycle (SDLC) dalam rancangan sistem informasi. *IKRAITH-Informatika, 9*(3), 255–262. <https://journals.upi-yai.ac.id/index.php/ikraith-informatika/article/view/6316/4971>

Tjandra, F., Widjaja, F., Oktaviani, L., Hillary, T., & Vanessa. (2026). Analisis perancangan sistem laundry berbasis online pada Laundry Arta. *Global Research on Economy, Business, Communication and Information, 4*(1), 77–90. <https://doi.org/10.46806/grebuci.v4i1.2365>

Universitas Dian Nuswantoro. (2000). *Bab 5: Block chart diagram* \[Bahan ajar\]. <http://kuliah.dinus.ac.id/ika/prc5.html>

Universitas Dian Nuswantoro. (n.d.). *Bab 7: Kamus data (data dictionary)* \[Bahan ajar\]. Repository Universitas Dian Nuswantoro. <https://repository.dinus.ac.id/docs/ajar/handout-7_Kamus_Data.pdf>
