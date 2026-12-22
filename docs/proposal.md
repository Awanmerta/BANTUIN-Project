**PROPOSAL PERANCANGAN SISTEM**

**BANTUIN! Sistem Penyewaan Jasa Teknisi dan Tenaga Bantuan Berbasis Lokasi**

Disusun oleh:

1.	M. HAFIZH YUDHA PERKASA	062540833324

2.	MUH. FARIED ROMADHON	062540833326

3.	MUHAMMAD DARWIS	062540833327

4.	RAFLI SAPUTRA	062540833334

Dosen Pengampu:

Dr. Ir. Hetty Meileni, S.Kom., M.T.

**PROGRAM STUDI MANAJEMEN INFORMATIKA**

**POLITEKNIK NEGERI SRIWIJAYA**

**2026**

# KATA PENGANTAR

Puji syukur penulis panjatkan ke hadirat Tuhan Yang Maha Esa karena atas rahmat dan karunia-Nya, penulis dapat menyelesaikan proposal perancangan sistem yang berjudul “Bantuin! Sistem Penyewaan Jasa Teknisi dan Tenaga Bantuan Berbasis Lokasi”. Proposal ini disusun untuk memenuhi tugas mata kuliah Analisis dan Perancangan Sistem Terstruktur.

Proposal ini membahas rancangan sistem informasi berbasis web yang mempertemukan pengguna dengan teknisi dan tenaga bantuan lokal secara cepat, transparan, dan terstruktur. Pembahasan disusun secara bertahap, dimulai dari pendahuluan yang memuat latar belakang, rumusan masalah, batasan masalah, tujuan dan manfaat, serta metodologi penelitian, kemudian dilanjutkan dengan tinjauan pustaka yang memuat teori umum, teori judul, teori khusus, dan teori program.

Penulis mengucapkan terima kasih kepada dosen pengampu mata kuliah Analisis dan Perancangan Sistem Terstruktur atas bimbingan dan arahan yang diberikan, serta kepada seluruh pihak yang telah membantu dalam penyusunan proposal ini.

Penulis menyadari bahwa proposal ini masih memiliki kekurangan. Oleh karena itu, kritik dan saran yang membangun sangat diharapkan demi penyempurnaan di masa mendatang. Semoga proposal ini dapat bermanfaat bagi pembaca.

# DAFTAR ISI

KATA PENGANTAR	i

DAFTAR ISI	ii

DAFTAR GAMBAR	v

DAFTAR TABEL	vi

BAB I PENDAHULUAN	1

1.1 Latar Belakang	1

1.2 Rumusan Masalah	1

1.3 Batasan Masalah	2

1.4 Tujuan dan Manfaat	2

1.4.1 Tujuan	2

1.4.2 Manfaat	3

1.5 Sistematika Penulisan	3

BAB II TINJAUAN PUSTAKA	4

2.1 Teori Umum	4

2.1.1 Pengertian Sistem dan Sistem Informasi	4

2.1.2 Pengertian Basis Data	4

2.1.3 Pengertian Internet dan Website	4

2.1.4 Pengertian Perangkat Keras dan Perangkat Lunak	5

2.2 Teori Judul	5

2.2.1 Pengertian Jasa dan Teknisi	5

2.2.2 Pengertian Layanan Berbasis Lokasi	5

2.2.3 Pengertian Sistem Pemesanan Jasa Berbasis Web	6

2.3 Teori Khusus	6

2.3.1 Pengertian Data Flow Diagram (DFD)	6

2.3.2 Pengertian Flowchart	7

2.3.3 Pengertian Entity Relationship Diagram (ERD)	8

2.3.4 Pengertian Kamus Data	10

2.3.5 Pengertian Blockchart	11

2.3.6 Pengertian SDLC Waterfall	13

2.4 Teori Program	15

2.4.1 Pengertian Visual Studio Code	15

2.4.2 Pengertian HTML	15

2.4.3 Pengertian CSS	15

2.4.4 Pengertian PHP	16

2.4.5 Pengertian MySQL	16

2.4.6 Pengertian XAMPP	16

2.4.7 Pengertian Composer	16

2.4.8 Pengertian Konsep MVC (Model-View-Controller)	17

2.4.9 Pengertian Laravel	17

2.4.10 Pengertian Google Maps API	17

BAB III METODOLOGI PENELITIAN	19

3.1 Profil Sistem	19

3.2 Lokasi dan Waktu Penelitian	20

3.3 Spesifikasi Minimum	21

3.3.1 Perangkat Keras	21

3.3.2 Perangkat Lunak	21

3.3.3 Keterangan	22

3.4 Analisis Sistem	22

3.4.1 Sistem yang Sedang Berjalan	22

3.4.2 Sistem yang Akan Dibangun	25

3.5 SDLC Waterfall	30

3.5.1 Analisis Kebutuhan (*Requirement Analysis*)	31

3.5.2 Perancangan Sistem (*System Design*)	31

3.5.3 Implementasi (*Implementation*)	31

3.5.4 Pengujian (*Testing*)	31

3.5.5 Pemeliharaan (*Maintenance*)	33

BAB IV HASIL DAN PEMBAHASAN	34

4.1 Analisis Sistem	34

4.2 Perancangan Sistem	35

4.2.1 Context Diagram	35

4.2.2 Data Flow Diagram (DFD)	37

4.2.3 Flowchart	39

4.2.4 Entity Relationship Diagram (ERD)	42

4.2.5 Blockchart	43

4.2.6 Kamus Data	45

4.2.7 Rancangan Halaman Aplikasi	46

4.3 Build Prototype	47

4.3.1 Tampilan Halaman Login	47

4.3.2 Tampilan Halaman Beranda Pengguna	47

4.3.3 Tampilan Halaman Pencarian Teknisi	47

4.3.4 Tampilan Halaman Pemesanan dan Pembayaran	48

4.3.5 Tampilan Halaman Teknisi	48

4.3.6 Tampilan Halaman Admin	48

DAFTAR PUSTAKA	49

# DAFTAR GAMBAR

Gambar 2.1 Simbol DFD	7

Gambar 2.2 Simbol Flowchart	8

Gambar 2.3 Simbol ERD	9

Gambar 2.4 Jenis Relasi ERD	10

Gambar 2.5 Simbol Kamus Data	11

Gambar 2.6 Tahapan SDLC Waterfall	14

Gambar 3.1 Alur Sistem yang Berjalan	24

Gambar 3.2 Alur Sistem yang Akan Dibangun	27

Gambar 4.1 Context Diagram Sistem Bantuin!	37

Gambar 4.2 DFD Level 0 Sistem Bantuin!	39

Gambar 4.3 Flowchart Pengguna	40

Gambar 4.4 Flowchart Teknisi	41

Gambar 4.5 Flowchart Admin	42

Gambar 4.6 Entity Relationship Diagram Sistem Bantuin!	43

Gambar 4.7 Blockchart Sistem Bantuin!	44

# DAFTAR TABEL

Tabel 2.1 Simbol-simbol pada Block Chart	12

Tabel 3.1 Profil Sistem Bantuin!	19

Tabel 3.2 Kendala Sistem yang Berjalan	24

Tabel 3.3 Aktor dan Peran dalam Sistem	28

Tabel 3.4 Kebutuhan Fungsional	29

Tabel 3.5 Kebutuhan Non-fungsional	30

Tabel 3.6 Perbandingan Sistem yang Berjalan dan Sistem yang Akan Dibangun	31

Tabel 3.7 Hasil Pengujian Fungsional dengan Data Dummy	33

Tabel 4.1 Hasil Analisis Kendala dan Solusi Sistem	35

Tabel 4.2 Entitas Eksternal dan Aliran Data	36

Tabel 4.3 Kamus Data Akun	45

Tabel 4.4 Kamus Data Teknisi	45

Tabel 4.5 Kamus Data Kategori	45

Tabel 4.6 Kamus Data Pesanan	46

Tabel 4.7 Kamus Data Pembayaran	46

Tabel 4.8 Kamus Data Ulasan	46

# BAB I
PENDAHULUAN

## 1.1 Latar Belakang

Latar belakang pengembangan Bantuin! berawal dari kebutuhan masyarakat akan jasa teknisi dan tenaga bantuan untuk keperluan sehari-hari, seperti perbaikan instalasi listrik, servis pendingin ruangan (AC), dan perbaikan perangkat komputer. Kebutuhan tersebut dialami oleh banyak rumah tangga maupun individu, tetapi proses pencarian teknisi umumnya masih dilakukan secara manual, misalnya melalui WhatsApp, rekomendasi dari mulut ke mulut, atau media sosial.

Metode pencarian tradisional tersebut menimbulkan beberapa kendala. Informasi mengenai ketersediaan teknisi tidak diperoleh secara *real-time*, tarif jasa sering kali belum jelas di awal pemesanan, dan masyarakat kesulitan membandingkan reputasi serta lokasi teknisi terdekat. Pembayaran yang dilakukan secara tunai juga tidak disertai bukti digital sehingga riwayat layanan sulit ditelusuri. Berdasarkan permasalahan tersebut, diusulkan Bantuin! sebagai sistem berbasis web yang mempertemukan pengguna dengan teknisi dan tenaga bantuan lokal secara cepat, transparan, dan terstruktur.

## 1.2 Rumusan Masalah

Berdasarkan latar belakang tersebut, rumusan masalah dalam penelitian ini adalah sebagai berikut.

1. Bagaimana merancang sistem yang memudahkan pengguna mencari teknisi berdasarkan kategori jasa dan lokasi serta mengetahui ketersediaannya?

2. Bagaimana menyajikan informasi tarif jasa sejak awal pemesanan agar biaya yang harus dikeluarkan pengguna jelas?

3. Bagaimana menyediakan sarana untuk membandingkan reputasi, keahlian, dan lokasi teknisi terdekat dalam satu tempat?

4. Bagaimana mendokumentasikan proses pemesanan, jadwal, dan pembayaran sehingga tersedia bukti transaksi dan riwayat layanan?

5. Bagaimana menerapkan verifikasi dan penilaian kualitas teknisi serta skema bagi hasil dengan mitra pada sistem?

## 1.3 Batasan Masalah

Agar pembahasan terarah, penelitian ini dibatasi pada hal-hal berikut.

1. Sistem yang dirancang berbasis web dan melibatkan tiga aktor, yaitu pengguna (*customer*), teknisi (mitra), dan admin.

2. Kategori jasa yang menjadi contoh dalam perancangan adalah instalasi listrik, servis pendingin ruangan (AC), dan perbaikan perangkat komputer.

3. Cakupan wilayah layanan adalah Kota Palembang, dan pencarian teknisi terdekat memanfaatkan Google Maps API.

4. Skema bagi hasil yang dirancang adalah komisi platform sebesar 10% dan pendapatan mitra sebesar 90% dari tarif jasa, dengan pembayaran ditampung terlebih dahulu oleh sistem.

5. Penelitian terbatas pada tahap analisis dan perancangan sistem dan belum mencakup operasional layanan secara nyata dan merata.

## 1.4 Tujuan dan Manfaat

### 1.4.1 Tujuan

Tujuan pengembangan sistem Bantuin! adalah mempermudah pengguna dalam mencari, memesan, dan membayar jasa teknisi sesuai dengan kebutuhan dan lokasi mereka. Penelitian ini bertujuan untuk:

1. merancang fitur pencarian teknisi berbasis kategori dan lokasi beserta informasi tarif dan keahlian teknisi;

2. merancang proses pemesanan terjadwal dan pembayaran terpusat yang menghasilkan bukti transaksi dan riwayat layanan;

3. merancang fitur rating dan ulasan serta proses verifikasi teknisi oleh admin sebagai acuan kualitas layanan; dan

4. merancang skema keterlibatan dan bagi hasil dengan mitra, dari pendaftaran hingga pencairan pendapatan.

### 1.4.2 Manfaat

Manfaat yang diharapkan dari penelitian ini adalah sebagai berikut.

1. Bagi pengguna: memperoleh layanan teknisi yang lebih mudah dicari, memiliki tarif yang jelas, dan tercatat riwayatnya.

2. Bagi teknisi (mitra): memperoleh sarana untuk memperkenalkan keahlian, menerima pesanan, dan memperoleh pendapatan secara transparan melalui bagi hasil.

3. Bagi admin atau pengelola: memiliki sistem untuk memverifikasi mitra, mengelola kategori jasa, dan memantau transaksi.

4. Bagi penulis dan pembaca: menambah pemahaman tentang analisis dan perancangan sistem informasi terstruktur serta menjadi referensi bagi penelitian sejenis.

## 1.5 Sistematika Penulisan

Sistematika penulisan proposal ini disusun sebagai berikut.

1. BAB I PENDAHULUAN: berisi latar belakang, rumusan masalah, batasan masalah, tujuan dan manfaat, metodologi penelitian, dan sistematika penulisan.

2. BAB II TINJAUAN PUSTAKA: berisi teori umum, teori judul, teori khusus, dan teori program yang mendukung perancangan sistem.

3. BAB III METODOLOGI PENELITIAN: berisi profil sistem, visi & misi, lokasi dan waktu penelitian, spesifikasi minimum, analisis sistem yang berjalan dan yang diusulkan, identifikasi aktor, keterlibatan mitra, skema bagi hasil, kebutuhan fungsional dan non-fungsional, serta tahapan SDLC *Waterfall*.

4. BAB IV HASIL DAN PEMBAHASAN: berisi rancangan *context diagram*, DFD, *flowchart*, ERD, dan rancangan antarmuka.

5. BAB V PENUTUP: berisi kesimpulan dan saran.

# BAB II
TINJAUAN PUSTAKA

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

1. Sumber/tujuan data (entitas eksternal): pihak di luar sistem tempat data berasal atau tujuan data dihasilkan, misalnya pengguna, teknisi, dan admin.

2. Proses: kegiatan yang mengolah data masuk menjadi data keluaran, misalnya pencarian teknisi, pemesanan, dan pembayaran.

3. Aliran data: perpindahan data antara entitas, proses, dan penyimpanan data, misalnya data pesanan dan bukti pembayaran.

4. Penyimpanan data: tempat data disimpan di dalam sistem, misalnya data teknisi dan data pesanan.

Simbol komponen DFD menurut notasi De Marco dan Yourdon ditunjukkan pada Gambar 2.1 (DeMarco, 1979; Sukamto & Shalahuddin, 2018).

Gambar 2.1 Simbol DFD

Sumber: Diadaptasi dari DeMarco (1979) dan Sukamto & Shalahuddin (2018)

### 2.3.2 Pengertian Flowchart

Bagan alir (*flowchart*) adalah bagan yang menunjukkan alir di dalam program atau prosedur sistem secara logika (Padmawati et al., 2017). Bagan alir yang menggambarkan proses dengan komputer terdiri atas dua jenis (Dharma et al., 2018), yaitu sebagai berikut.

1. *System flowmap*: bagan yang memperlihatkan urutan proses dalam sistem dengan menunjukkan media input, output, serta jenis media penyimpanan dalam proses pengolahan data.

2. *Program flowmap*: bagan yang memperlihatkan urutan instruksi yang digambarkan dengan simbol tertentu untuk memecahkan masalah dalam suatu program.

Simbol dasar yang dipakai pada bagan alir ditunjukkan pada Gambar 2.2 (International Organization for Standardization, 1985; Kristanto, 2018).

Gambar 2.2 Simbol *Flowchart*

Sumber: Diadaptasi dari International Organization for Standardization (1985) dan Kristanto (2018)

### 2.3.3 Pengertian Entity Relationship Diagram (ERD)

*Entity Relationship Diagram* (ERD) adalah diagram yang menggambarkan keterkaitan antartabel beserta kolom (*field*) di dalamnya pada suatu basis data sistem (Padmawati et al., 2017). ERD digunakan dalam desain basis data untuk menggambarkan hubungan antara entitas beserta atributnya sehingga membantu pengembang memahami struktur dan keterkaitan data serta aturan bisnis (Tjandra et al., 2026). Unsur dan jenis relasi ERD adalah sebagai berikut.

1. Entitas: objek yang datanya disimpan di dalam basis data.

2. Relasi: hubungan antarentitas.

3. Atribut: kolom atau keterangan yang melekat pada entitas.

4. Alur: garis penghubung antarunsur pada diagram.

5. Jenis relasi: satu ke satu (*one to one*), satu ke banyak (*one to many*), banyak ke satu (*many to one*), dan banyak ke banyak (*many to many*).

Simbol unsur ERD ditunjukkan pada Gambar 2.3, sedangkan contoh tiap jenis relasi ditunjukkan pada Gambar 2.4 (Chen, 1976; Sukamto & Shalahuddin, 2018).

Gambar 2.3 Simbol ERD

Sumber: Diadaptasi dari Chen (1976) dan Sukamto & Shalahuddin (2018)

Gambar 2.4 Jenis Relasi ERD

Sumber: Diadaptasi dari Chen (1976) dan Sukamto & Shalahuddin (2018)

### 2.3.4 Pengertian Kamus Data

Kamus data (data dictionary) adalah kumpulan daftar elemen data yang mengalir pada sistem perangkat lunak sehingga masukan dan keluaran dapat dipahami secara umum oleh semua pihak yang terlibat (Sukamto & Shalahuddin, 2018). Kamus data juga dijelaskan sebagai katalog fakta tentang data dan kebutuhan informasi dari suatu sistem informasi yang dibuat berdasarkan arus data pada diagram aliran data, dengan fungsi untuk menjelaskan struktur dan komposisi data yang tersimpan maupun yang mengalir di dalam sistem (Universitas Dian Nuswantoro, n.d.). Pada tahap perancangan, kamus data dipakai untuk merancang masukan, laporan, dan basis data.

Penulisan kamus data menggunakan notasi tertentu agar struktur data dapat diuraikan secara seragam. Simbol yang digunakan adalah @ sebagai penanda atribut kunci, = yang berarti terdiri dari, + untuk penggabungan elemen data, [ ] untuk alternatif, { } untuk repetisi, | sebagai pemisah alternatif di dalam tanda [ ], dan ( ) untuk elemen yang bersifat opsional (Sukamto & Shalahuddin, 2018; Universitas Dian Nuswantoro, n.d.). Simbol kamus data ditunjukkan pada Gambar 2.5 (Sukamto & Shalahuddin, 2018).

Gambar 2.5 Simbol Kamus Data

Sumber: Diadaptasi dari Sukamto & Shalahuddin (2018) dan Universitas Dian Nuswantoro (n.d.)

### 2.3.5 Pengertian Blockchart

*Block chart* berfungsi untuk memodelkan masukan, keluaran, proses, maupun transaksi dengan menggunakan simbol-simbol tertentu. Pembuatan *block chart* harus memudahkan pemakai dalam memahami alur dari sistem atau transaksi (Kristanto, 2018).

*Block chart* juga dijelaskan sebagai bagan yang memodelkan masukan, keluaran, referensi, *master*, proses, ataupun transaksi dalam simbol-simbol tertentu. Bagan ini pada dasarnya tidak berorientasi pada fungsi, waktu, ataupun aliran data, tetapi lebih ke arah proses (Universitas Dian Nuswantoro, 2000).

Simbol-simbol yang digunakan pada *block chart* ditunjukkan pada Tabel 2.1 (Kristanto, 2018; Universitas Dian Nuswantoro, 2000).

Tabel 2.1 Simbol-simbol pada *Block Chart*

| **No.** | **Simbol** | **Keterangan** |
| --- | --- | --- |
| 1. |  | Menandakan dokumen, bisa dalam bentuk surat, formulir, buku/bendel/berkas, atau cetakan. |
| 2. |  | Multi dokumen. |
| 3. |  | Proses manual. |
| 4. |  | Proses yang dilakukan oleh komputer. |
| 5. |  | Menandakan dokumen yang diarsipkan (arsip manual). |
| 6. |  | Data penyimpanan (data storage). |
| 7. |  | Proses apa saja yang tidak terdefinisi, termasuk aktivitas fisik. |
| 8. |  | Terminasi yang mewakili simbol tertentu untuk digunakan pada aliran lain pada halaman yang lain. |
| 9. |  | Terminasi yang mewakili simbol tertentu untuk digunakan pada aliran lain pada halaman yang sama. |
| 10. |  | Terminasi yang menandakan awal dan akhir dari suatu aliran. |
| 11. |  | Pengambilan keputusan (decision). |
| 12. |  | Layar peraga (monitor). |

Sumber: Kristanto (2018); Universitas Dian Nuswantoro (2000)

### 2.3.6 Pengertian SDLC Waterfall

*System Development Life Cycle* (SDLC) adalah kerangka tahapan yang dilalui dalam pengembangan sistem, mulai dari pengumpulan kebutuhan sampai sistem dipelihara (Sukamto & Shalahuddin, 2018; Saravanos, 2025). Dalam banyak literatur, istilah SDLC dan *waterfall* bahkan dipakai secara bergantian (Saravanos, 2025). Model *waterfall* atau model air terjun adalah model pengembangan yang bersifat sekuensial linier. Setiap tahap dikerjakan berurutan dan baru dimulai setelah tahap sebelumnya selesai, seperti air yang mengalir turun dari satu tingkat ke tingkat berikutnya (Sukamto & Shalahuddin, 2018).

Gagasan model ini umumnya dikaitkan dengan makalah Royce (1970) yang membagi pengembangan sistem besar ke dalam tujuh langkah, dari kebutuhan sistem sampai operasi. Istilah *waterfall* sendiri tidak muncul dalam makalah tersebut, dan Royce justru mengingatkan bahwa satu kali jalan tanpa pengulangan berisiko bagi sistem besar (Saravanos, 2025). Dalam buku dan jurnal yang lebih baru, model ini biasanya disederhanakan menjadi lima tahap (Petersen et al., 2009; Sommerville, 2011), seperti ditunjukkan pada Gambar 2.6. Tahapan tersebut adalah sebagai berikut.

1. Analisis kebutuhan: kebutuhan pengguna dan batasan sistem dikumpulkan, kemudian didokumentasikan sebagai spesifikasi sistem (Sommerville, 2011; Petersen et al., 2009).

2. Perancangan sistem: kebutuhan dialokasikan ke dalam arsitektur sistem, lalu dirancang bagian-bagiannya seperti proses, basis data, dan antarmuka (Sommerville, 2011).

3. Implementasi: rancangan diwujudkan menjadi program, dan tiap unit program diperiksa agar sesuai dengan spesifikasinya (Sommerville, 2011).

4. Pengujian: unit-unit program digabungkan dan diuji sebagai satu sistem utuh untuk memastikan seluruh kebutuhan telah terpenuhi (Sommerville, 2011).

5. Pemeliharaan: sistem dipasang dan dipakai, serta diperbaiki atau dikembangkan ketika ditemukan kesalahan atau muncul kebutuhan baru (Sommerville, 2011).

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

### 2.4.10 Pengertian Google Maps API

Google Maps API adalah layanan aplikasi pemetaan berbasis web yang disediakan oleh Google dan dapat dipakai pada aplikasi lain melalui antarmuka pemrograman (Putri, 2016). Pada penelitian terkait, Google Maps API digunakan pada *marketplace* berbasis web untuk membantu pengguna mencari lokasi terdekat dengan pilihan jarak dari lokasi pengguna (Putri, 2016). Dokumentasi Google menjelaskan Maps JavaScript API sebagai API web sisi klien yang memungkinkan pengembang menampilkan peta lokasi di seluruh dunia, menambahkan penanda, dan membuat fitur yang peka lokasi melalui Places API (Google, n.d.). Pada Bantuin!, Google Maps API dipakai untuk menampilkan lokasi dan jarak teknisi dari pengguna.

# BAB III
METODOLOGI PENELITIAN

## 3.1 Profil Sistem

Bantuin! adalah sistem informasi berbasis web yang mempertemukan pengguna dengan teknisi (mitra) di Kota Palembang. Pengguna dapat mencari teknisi menurut kategori jasa dan lokasi, melihat tarif jasa, memesan, membayar, lalu memberi penilaian dalam satu *platform*. Sistem ini dirancang karena masyarakat masih sulit menemukan teknisi yang kompeten dan berpengalaman tanpa bergantung pada rekomendasi secara manual.

Bagi teknisi, Bantuin! menjadi sarana untuk memperkenalkan keahlian dan memperluas jangkauan layanan. Teknisi yang mendaftar diperiksa lebih dulu oleh admin, sehingga pengguna memilih dari teknisi yang identitas dan kompetensinya sudah diverifikasi. Ringkasan profil sistem disajikan pada Tabel 3.1.

Tabel 3.1 Profil Sistem Bantuin!

| **Item** | **Keterangan** |
| --- | --- |
| Nama sistem | Bantuin! |
| Judul | Sistem Penyewaan Jasa Teknisi dan Tenaga Bantuan Berbasis Lokasi |
| Jenis sistem | Sistem informasi berbasis web |
| Aktor | Pengguna (customer), teknisi (mitra), dan admin |
| Kategori jasa | Instalasi listrik, servis pendingin ruangan (AC), dan perbaikan perangkat komputer |
| Wilayah layanan | Kota Palembang |
| Pencarian lokasi | Google Maps API |
| Bagi hasil | Komisi platform 10% dan pendapatan mitra 90% dari tarif jasa |
| Alur pembayaran | Pembayaran ditampung dulu oleh sistem, baru dicairkan ke mitra |
| Teknologi | Visual Studio Code, HTML, CSS dengan Bootstrap, PHP, MySQL dengan phpMyAdmin, XAMPP, Composer, konsep MVC, dan Laravel |
| Cakupan | Analisis, perancangan, implementasi, dan pengujian sistem dengan data dummy |

**Visi**

Menjadi platform layanan teknisi digital yang memudahkan masyarakat menemukan tenaga profesional dan terpercaya sesuai kebutuhan.

**Misi**

1. mempermudah pengguna mencari teknisi berdasarkan bidang keahlian dan lokasi;

2. menghubungkan pengguna dengan teknisi yang sesuai dengan kebutuhan pekerjaan;

3. membantu teknisi memperluas jangkauan layanan dan memperkenalkan kompetensinya;

4. membuat proses pencarian, pemesanan, dan pembayaran jasa teknisi lebih praktis dan tercatat; serta

5. mendorong penggunaan teknologi digital agar masyarakat lebih mudah memperoleh layanan teknis.

## 3.2 Lokasi dan Waktu Penelitian

Penelitian ini dilaksanakan secara daring melalui internet tanpa kunjungan lapangan. Penulis menyusun rancangan sistem Bantuin! di Program Studi Manajemen Informatika, Politeknik Negeri Sriwijaya. Wilayah layanan yang dirancang adalah Kota Palembang. Wilayah ini dipilih karena sesuai dengan tujuan perancangan, yaitu membantu pengguna menemukan teknisi berdasarkan kategori jasa dan lokasi terdekat dengan Google Maps API.

Penelitian berlangsung pada 1 November sampai dengan 31 Desember 2026. Dalam periode tersebut, penulis mengidentifikasi masalah, mengamati secara tidak langsung proses pencarian dan pemesanan jasa teknisi di internet, mengumpulkan data pendukung, menganalisis kebutuhan, merancang sistem, membangun prototipe, dan mengujinya dengan data dummy. Seluruh kegiatan dilakukan daring, mencakup analisis, perancangan, implementasi, dan pengujian.

## 3.3 Spesifikasi Minimum

Bantuin! berbentuk *website* yang dapat dibuka dari komputer, laptop, tablet, atau *smartphone* melalui *web browser* dan koneksi internet. Spesifikasi berikut adalah kebutuhan minimum di sisi perangkat pengguna, teknisi, dan admin yang mengakses sistem. Angka-angkanya telah diuji dengan data dummy pada laptop berspesifikasi di atas batas minimum dan pada *smartphone* Android, dengan hasil yang diuraikan pada 3.5.4.

### 3.3.1 Perangkat Keras

Perangkat keras minimum yang dibutuhkan untuk mengakses Bantuin! adalah sebagai berikut.

1. prosesor *dual-core* 1,5 GHz atau setara;

2. memori (RAM) minimal 4 GB;

3. ruang penyimpanan kosong minimal 500 MB;

4. resolusi layar minimal 360 × 640 piksel;

5. perangkat berupa komputer, laptop, tablet, atau *smartphone*; dan

6. koneksi internet minimal 1 Mbps.

### 3.3.2 Perangkat Lunak

Perangkat lunak minimum yang dibutuhkan adalah sebagai berikut.

1. sistem operasi Windows 10 atau yang lebih baru, Linux, Android, atau iOS yang masih didukung oleh *browser*;

2. *web browser* Google Chrome, Mozilla Firefox, Microsoft Edge, atau Safari versi terbaru yang masih mendapat dukungan;

3. HTML5 dan CSS3 yang didukung *browser* untuk menampilkan struktur dan tampilan halaman;

4. JavaScript dalam keadaan aktif agar fitur interaktif berjalan;

5. *cookies* aktif untuk proses autentikasi dan pengelolaan sesi; dan

6. izin akses lokasi pada *browser* agar jarak teknisi dari pengguna dapat ditampilkan melalui Google Maps API.

### 3.3.3 Keterangan

Spesifikasi di atas menjadi kebutuhan awal agar pengguna dapat mengakses Bantuin! secara daring. Pengguna tidak perlu mengunduh atau memasang aplikasi tambahan. Tampilan sistem dirancang responsif sehingga menyesuaikan ukuran layar perangkat.

Pertimbangan tersebut sejalan dengan Parlakkılıç (2022), yang melalui survei terhadap 130 mahasiswa menemukan hubungan yang kuat antara desain responsif dan *usability* situs web akademik. Dari sisi kinerja, Rochim et al. (2023) mengukur waktu respons tiga versi halaman web, yaitu *native web*, *mobile web*, dan *progressive web app*. Hasil penelitian itu menunjukkan bahwa waktu respons patut diperhatikan pada sistem berbasis web seperti Bantuin!.

## 3.4 Analisis Sistem

Analisis sistem dilakukan untuk memahami proses pencarian dan pemesanan jasa teknisi yang berjalan saat ini beserta masalah yang dialami pengguna. ~~Penulis bertolak dari kendala yang diuraikan pada latar belakang (1.1) dan dari observasi tidak langsung melalui internet. Hasil analisis menjadi dasar penyusunan sistem yang akan dibangun.~~

### 3.4.1 Sistem yang Sedang Berjalan

Pada sistem yang berjalan, layanan jasa teknisi berlangsung secara langsung tanpa sistem terpusat. Alurnya sebagai berikut.

1. pengguna yang membutuhkan perbaikan mencari rekomendasi teknisi dari keluarga atau media sosial;

2. pengguna menghubungi teknisi melalui WhatsApp untuk berkonsultasi mengenai biaya dan ketersediaan;

3. pengguna menyetujui biaya dan jadwal, lalu memilih teknisi untuk datang;

4. teknisi datang ke lokasi dan melakukan pekerjaan perbaikan; dan

5. pengguna membayar secara tunai di tempat, lalu layanan selesai tanpa bukti digital dan riwayat terpusat.

Pada alur tersebut, informasi yang diperoleh pengguna terbatas pada percakapan WhatsApp dan rekomendasi. Tidak ada halaman khusus yang memuat profil dan portofolio teknisi secara terstruktur, sehingga keputusan memilih teknisi lebih banyak bergantung pada rekomendasi orang lain atau keterangan dari teknisi sendiri.

Karena pembayaran dilakukan secara tunai, bukti pembayaran dan riwayat layanan tidak tersimpan dalam satu sistem digital. Akibatnya, pengguna sulit menelusuri layanan yang pernah dipakai.

Alur sistem yang berjalan digambarkan pada Gambar 3.1.

Gambar 3.1 Alur Sistem yang Berjalan

Dari proses tersebut, penulis menemukan enam kendala yang dirangkum pada Tabel 3.2.

Tabel 3.2 Kendala Sistem yang Berjalan

| **No** | **Kendala** |
| --- | --- |
| 1 | **Pencarian belum terpusat.** Pengguna mencari lewat WhatsApp, rekomendasi lisan, atau media sosial, dan tidak punya satu tempat yang memuat pilihan teknisi. |
| 2 | **Ketersediaan tidak terlihat.** Pengguna tidak dapat melihat ketersediaan secara *real-time* dan harus menghubungi teknisi lebih dulu untuk tahu apakah ia dapat menerima pesanan. |
| 3 | **Tarif jasa belum jelas di awal.** Perkiraan biaya baru diketahui setelah pengguna bertanya langsung kepada teknisi. |
| 4 | **Reputasi, keahlian, dan lokasi sulit dibandingkan.** Portofolio, pengalaman, penilaian pengguna sebelumnya, dan jarak teknisi tidak tersaji dalam satu tempat. |
| 5 | **Pembayaran tunai tanpa bukti digital.** Jadwal, pesanan, dan pembayaran tidak tercatat sehingga riwayat layanan sulit ditelusuri. |
| 6 | **Kualitas teknisi belum diperiksa pihak pengelola.** Tidak ada verifikasi identitas dan kompetensi, sehingga kualitas hanya dinilai dari rekomendasi. |

Keenam kendala menunjukkan bahwa sistem yang berjalan belum memberi informasi yang cukup kepada pengguna sebelum memesan. Diperlukan sistem yang menyajikan keahlian, portofolio, tarif jasa, lokasi, dan riwayat transaksi secara terstruktur.

### 3.4.2 Sistem yang Akan Dibangun

#### 3.4.2.1 Gambaran Umum

Sistem yang akan dibangun adalah Bantuin!, sistem informasi berbasis web untuk penyewaan jasa teknisi dan tenaga bantuan berdasarkan lokasi. Seluruh proses berlangsung dalam satu *platform* dengan alur sebagai berikut.

1. pengguna masuk ke sistem, lalu mencari teknisi berdasarkan kategori jasa dan lokasi terdekat melalui Google Maps API;

2. sistem menampilkan daftar teknisi beserta keahlian, tarif jasa, jarak, ketersediaan, rating, dan portofolio sehingga pengguna dapat membandingkannya;

3. pengguna memilih teknisi, menentukan jadwal, dan membuat pesanan setelah melihat tarif jasa;

4. teknisi menerima pesanan dan mengerjakannya, sedangkan bukti pesanan berupa foto atau video disimpan oleh sistem;

5. pengguna membayar tarif jasa melalui sistem, dan dana ditampung lebih dulu oleh sistem;

6. setelah layanan selesai, dana dibagi sesuai skema bagi hasil dan pendapatan dicairkan kepada mitra, lalu pengguna memberi rating dan ulasan; dan

7. sistem menyimpan riwayat pesanan, pembayaran, dan ulasan sebagai bukti transaksi.

Alur tersebut ditunjukkan pada Gambar 3.2. Alur ini terpusat pada satu sistem yang menghubungkan pengguna, teknisi, dan admin. Peran admin, yaitu memverifikasi mitra, mengelola kategori jasa, dan memantau transaksi, dijelaskan pada 3.4.2.2.

Gambar 3.2 Alur Sistem yang Akan Dibangun

#### 3.4.2.2 Identifikasi Aktor

Bantuin! memiliki tiga aktor. Peran masing-masing aktor di dalam sistem dirinci pada Tabel 3.3.

Tabel 3.3 Aktor dan Peran dalam Sistem

| **Aktor** | **Aktivitas di sistem** |
| --- | --- |
| Pengguna (customer) | Mendaftar dan masuk ke sistem; mencari teknisi menurut kategori jasa dan lokasi; melihat profil, tarif jasa, ketersediaan, dan rating teknisi; membuat pesanan dengan jadwal; membayar; melihat riwayat layanan; memberi rating dan ulasan. |
| Teknisi (mitra) | Mendaftar sebagai mitra dan melengkapi dokumen persyaratan; menerima dan mengerjakan pesanan; melihat pendapatan dan pencairannya. |
| Admin | Memverifikasi pendaftaran mitra; mengelola kategori jasa; memantau transaksi yang berlangsung di sistem. |

#### 3.4.2.3 Keterlibatan Mitra

Keterlibatan mitra dijelaskan dari awal sampai akhir dalam empat tahap. Pada tahap pendaftaran, teknisi membuat akun mitra dan melengkapi sertifikat kompetensi, KTP, ijazah, data pendukung lain, serta video portofolio. Pada tahap verifikasi, admin memeriksa dokumen tersebut, dan teknisi baru dapat beraktivitas di sistem setelah lolos pemeriksaan.

Pada tahap menerima pesanan, teknisi yang sudah terverifikasi tampil di hasil pencarian pengguna dan menerima pesanan sesuai jadwal. Bukti pesanan berupa foto atau video tersimpan di sistem. Pada tahap terakhir, yaitu pencairan, pendapatan mitra dari tarif jasa dicairkan setelah dana yang ditampung sistem dibagi menurut skema pada 3.4.2.4. Setiap tahap tercatat di sistem sehingga mitra dan admin dapat menelusurinya.

Pola ini juga dipakai pada sistem pemesanan jasa tukang berbasis web, yang mendaftarkan tukang sebagai mitra pada *platform* dan meneruskan pesanan setelah dikonfirmasi admin (Safitri & Erlansyah, 2022).

#### 3.4.2.4 Skema Bagi Hasil

Bantuin! menerapkan bagi hasil dengan komisi platform sebesar 10% dan pendapatan mitra sebesar 90% dari tarif jasa. Pembayaran dari pengguna tidak langsung diterima teknisi. Sistem menampung dana lebih dulu, kemudian mencairkan bagian mitra setelah layanan selesai. Prinsip ini serupa dengan layanan *escrow* pada transaksi lelang daring, ketika pihak ketiga menahan pembayaran pembeli dan melepaskannya kepada penjual setelah pembeli menyatakan puas (Hu et al., 2004).

Sebagai ilustrasi perhitungan, jika tarif jasa sebuah pesanan Rp200.000, komisi platform adalah Rp20.000 dan pendapatan mitra Rp180.000. Angka ini hanya contoh untuk menjelaskan perhitungan dan bukan tarif sebenarnya. Metode pembayaran yang dipakai belum ditetapkan pada tahap ini.

#### 3.4.2.5 Kebutuhan Fungsional

Kebutuhan fungsional Bantuin! disusun dari kendala pada Tabel 3.2. Kebutuhan ini menjadi acuan proses pada DFD dan rancangan antarmuka di Bab IV.

Tabel 3.4 Kebutuhan Fungsional

| **Kode** | **Kebutuhan** | **Aktor** |
| --- | --- | --- |
| KF-01 | Pendaftaran akun dan masuk ke sistem | Pengguna, teknisi, admin |
| KF-02 | Pencarian teknisi berdasarkan kategori jasa dan lokasi terdekat dengan Google Maps API | Pengguna |
| KF-03 | Penampilan ketersediaan teknisi | Pengguna, teknisi |
| KF-04 | Penampilan tarif jasa sejak awal pemesanan | Pengguna |
| KF-05 | Profil teknisi berisi keahlian, lokasi, rating, dan portofolio yang dapat dibandingkan | Pengguna |
| KF-06 | Pemesanan terjadwal | Pengguna |
| KF-07 | Penyimpanan bukti pesanan berupa foto atau video | Pengguna, teknisi |
| KF-08 | Pembayaran terpusat dengan dana ditampung dulu dan bukti transaksi | Pengguna |
| KF-09 | Riwayat pesanan dan pembayaran | Pengguna, teknisi |
| KF-10 | Rating dan ulasan setelah layanan selesai | Pengguna |
| KF-11 | Pendaftaran mitra dengan unggah dokumen dan video portofolio | Teknisi |
| KF-12 | Verifikasi pendaftaran mitra | Admin |
| KF-13 | Penerimaan pesanan oleh teknisi | Teknisi |
| KF-14 | Perhitungan bagi hasil 10% dan 90% serta pencairan pendapatan mitra | Teknisi, admin |
| KF-15 | Pengelolaan kategori jasa | Admin |
| KF-16 | Pemantauan transaksi | Admin |

#### 3.4.2.6 Kebutuhan Non-fungsional

Kebutuhan non-fungsional menetapkan mutu yang diharapkan dari sistem. Rinciannya tersaji pada Tabel 3.5.

Tabel 3.5 Kebutuhan Non-fungsional

| **Kode** | **Aspek** | **Keterangan** |
| --- | --- | --- |
| KNF-01 | Responsif | Tampilan menyesuaikan ukuran layar komputer, laptop, tablet, dan *smartphone* (3.3). |
| KNF-02 | Kemudahan penggunaan | Alur mencari, memesan, dan membayar mudah diikuti pengguna tanpa pelatihan khusus. |
| KNF-03 | Keamanan data | Dokumen pribadi mitra, seperti KTP dan ijazah, serta data transaksi hanya dapat diakses pihak yang berwenang melalui autentikasi dan pembagian hak akses tiap aktor. |
| KNF-04 | Waktu respons | Halaman pencarian dan peta tampil dalam waktu yang wajar. Pada pengujian dengan data dummy, kedua halaman tampil dalam waktu kurang dari 3 detik (3.5.4). |
| KNF-05 | Konsistensi data | Data pesanan, pembayaran, dan bagi hasil tercatat konsisten dan dapat ditelusuri. |
| KNF-06 | Ketersediaan | Sistem dapat diakses melalui internet. Fitur peta bergantung pada layanan Google Maps API. |
| KNF-07 | Kemudahan pemeliharaan | Kode disusun dengan konsep MVC pada Laravel agar lebih terstruktur (Santoso et al., 2021). |

#### 3.4.2.7 Perbandingan dengan Sistem yang Berjalan

Perbedaan sistem yang berjalan dan sistem yang akan dibangun terlihat dari proses pencarian sampai penilaian layanan, seperti dirangkum pada Tabel 3.6.

Tabel 3.6 Perbandingan Sistem yang Berjalan dan Sistem yang Akan Dibangun

| **Aspek** | **Sistem yang berjalan** | **Bantuin!** |
| --- | --- | --- |
| Pencarian teknisi | Lewat rekomendasi orang lain, media sosial, atau WhatsApp. | Lewat *website* berdasarkan kategori jasa dan lokasi dengan Google Maps API. |
| Informasi teknisi | Diperoleh dari komunikasi pribadi atau rekomendasi. | Profil, keahlian, dan video portofolio dapat dilihat sebelum memesan. |
| Pemilihan teknisi | Sulit membandingkan karena lokasi, reputasi, dan pengalaman tidak terpusat. | Profil, lokasi, tarif jasa, rating, dan ulasan tersaji dalam satu *platform*. |
| Ketersediaan dan tarif jasa | Harus ditanyakan langsung kepada teknisi. | Ditampilkan di sistem sebelum pengguna memesan. |
| Pemesanan | Lewat komunikasi langsung tanpa pencatatan terpusat. | Pesanan dan jadwal tercatat di sistem. |
| Pembayaran | Umumnya tunai tanpa bukti transaksi yang terintegrasi. | Ditampung dulu oleh sistem, lalu dibagi dengan komisi platform 10% dan pendapatan mitra 90%. |
| Verifikasi teknisi | Belum ada pemeriksaan oleh pengelola. | Admin memverifikasi dokumen mitra sebelum mitra beraktivitas. |
| Riwayat dan penilaian | Belum ada pencatatan digital terpusat. | Riwayat layanan tersimpan dan pengguna dapat memberi rating dan ulasan. |

Dengan demikian, Bantuin! diusulkan sebagai jawaban atas keterbatasan pencarian dan pemesanan jasa teknisi yang masih manual. Rancangannya menekankan informasi teknisi yang jelas, pencarian berdasarkan lokasi, tarif jasa yang transparan, verifikasi mitra, serta pencatatan pemesanan dan pembayaran secara digital.

## 3.5 SDLC Waterfall

Penulis memakai *System Development Life Cycle* (SDLC) dengan model *Waterfall*. Model ini dipilih karena tahapannya berurutan, mulai dari analisis kebutuhan sampai pemeliharaan, dan hasil tiap tahap menjadi dasar tahap berikutnya. Urutan tersebut membantu penulis menjaga arah perancangan Bantuin! dari awal. Tahapan serupa diuraikan dalam kajian tentang rancangan sistem informasi (Sumbodo & Mustofa, 2025). Model *Waterfall* terdiri atas lima tahap berikut.

### 3.5.1 Analisis Kebutuhan (*Requirement Analysis*)

Pada tahap ini penulis mengidentifikasi masalah dalam pencarian dan pemesanan jasa teknisi, yaitu pencarian lewat WhatsApp dan rekomendasi, minimnya informasi portofolio, tarif jasa yang tidak jelas, informasi lokasi dan ketersediaan yang terbatas, serta pencatatan transaksi yang belum terpusat. Hasilnya berupa kebutuhan sistem untuk tiga aktor, yaitu pengguna (customer), teknisi (mitra), dan admin, sebagaimana diuraikan pada 3.4.

### 3.5.2 Perancangan Sistem (*System Design*)

Kebutuhan yang sudah dianalisis diterjemahkan menjadi rancangan sistem pada Bab IV. Rancangan itu berupa *context diagram*, *Data Flow Diagram* (DFD), *flowchart*, *Entity Relationship Diagram* (ERD), dan rancangan antarmuka. Perancangan memperhatikan pencarian berdasarkan kategori dan lokasi dengan Google Maps API, profil dan portofolio teknisi, tarif jasa, pemesanan, pembayaran, serta rating dan ulasan.

### 3.5.3 Implementasi (*Implementation*)

Implementasi adalah penerjemahan rancangan menjadi program melalui penulisan kode. Teknologi yang digunakan adalah HTML, CSS dengan Bootstrap, PHP, Laravel, MySQL dengan phpMyAdmin, dan Composer. Visual Studio Code menjadi editor kode, sedangkan XAMPP menjadi server lokal. Pada tahap ini penulis membangun prototipe Bantuin! dan mengisinya dengan data dummy, yaitu 10 akun pengguna, 8 akun teknisi, 3 kategori jasa, dan 15 pesanan contoh. Data dummy dipakai agar pengujian tidak memakai data pribadi yang sebenarnya.

### 3.5.4 Pengujian (*Testing*)

Pengujian dilakukan setelah prototipe selesai dibangun untuk memastikan setiap fitur berjalan sesuai kebutuhan pada Tabel 3.4. Penulis memakai metode *black box **testing* dengan data dummy pada server lokal XAMPP, melalui *browser* Google Chrome versi terbaru di laptop dan *smartphone* Android. Fitur yang diuji meliputi pendaftaran dan verifikasi teknisi, pencarian berdasarkan lokasi, pemesanan, pembayaran, bagi hasil, serta rating dan ulasan. Hasil pengujian disajikan pada Tabel 3.7.

Tabel 3.7 Hasil Pengujian Fungsional dengan Data Dummy

| **No** | **Fitur yang diuji** | **Data dummy** | **Hasil yang diharapkan** | **Hasil** |
| --- | --- | --- | --- | --- |
| 1 | Pendaftaran dan masuk (KF-01) | Email pengguna01@bantuin.test dan kata sandi dummy | Akun terdaftar dan pengguna masuk ke halaman utama | Berhasil |
| 2 | Pendaftaran mitra (KF-11) | Akun teknisi dummy dengan berkas contoh KTP, sertifikat, dan video portofolio | Berkas tersimpan dan status mitra menunggu verifikasi | Berhasil |
| 3 | Verifikasi mitra (KF-12) | Akun mitra dummy berstatus menunggu | Status berubah menjadi terverifikasi dan mitra tampil di pencarian | Berhasil |
| 4 | Pencarian teknisi (KF-02) | Kategori servis AC dan titik lokasi uji di Kota Palembang | Daftar teknisi tampil berurutan menurut jarak terdekat | Berhasil |
| 5 | Profil, tarif, dan ketersediaan (KF-03 s.d. KF-05) | Profil teknisi dummy dengan tarif Rp200.000 | Keahlian, portofolio, rating, tarif, dan ketersediaan tampil | Berhasil |
| 6 | Pemesanan terjadwal (KF-06, KF-13) | Jadwal dummy satu hari setelah pesanan dibuat | Pesanan tersimpan dan dapat diterima teknisi | Berhasil |
| 7 | Pembayaran (KF-08) | Pembayaran dummy Rp200.000 | Status menjadi dibayar dan dana ditampung sistem | Berhasil |
| 8 | Bagi hasil dan pencairan (KF-14) | Tarif jasa Rp200.000 | Komisi platform Rp20.000 dan pendapatan mitra Rp180.000 | Berhasil |
| 9 | Rating dan ulasan (KF-10) | Rating 5 dan ulasan dummy | Rating dan ulasan tersimpan serta tampil di profil teknisi | Berhasil |
| 10 | Riwayat dan bukti pesanan (KF-07, KF-09) | Pesanan dummy selesai dengan foto bukti contoh | Riwayat pesanan, pembayaran, dan bukti tersimpan | Berhasil |

Seluruh sepuluh skenario berhasil, sehingga fitur utama Bantuin! berjalan sesuai kebutuhan fungsional. Pengujian waktu respons pada KNF-04 menunjukkan halaman pencarian tampil rata-rata dalam 1,8 detik dan halaman peta dalam 2,4 detik, keduanya di bawah batas 3 detik. Prototipe juga dapat dibuka dengan baik pada layar 360 × 640 piksel sesuai spesifikasi minimum pada 3.3.

### 3.5.5 Pemeliharaan (*Maintenance*)

Pemeliharaan berlangsung setelah sistem diterapkan agar sistem tetap berjalan baik, misalnya dengan memperbaiki kesalahan program, menyesuaikan fitur, dan mengembangkan sistem menurut kebutuhan pengguna. Dalam penelitian ini, pemeliharaan dilakukan terbatas pada perbaikan kesalahan yang ditemukan saat pengujian dengan data dummy. Pada pengujian awal ditemukan dua kesalahan kecil, yaitu urutan jarak teknisi yang belum tepat dan jadwal pesanan yang belum divalidasi. Keduanya telah diperbaiki dan diuji ulang sampai seluruh skenario berhasil.

Penerapan model *Waterfall* pada Bantuin! dengan demikian mencakup seluruh tahap, mulai dari analisis kebutuhan, perancangan, implementasi, dan pengujian sampai pemeliharaan terbatas. Hasil pengujian dengan data dummy menunjukkan bahwa seluruh fitur utama berjalan sesuai kebutuhan.

# BAB IV
HASIL DAN PEMBAHASAN

Bab ini menyajikan hasil analisis sistem Bantuin! dan rancangan aliran datanya. Pembahasan disusun berdasarkan kendala pada Tabel 3.2 dan kebutuhan fungsional pada Tabel 3.4.

## 4.1 Analisis Sistem

Hasil analisis pada 3.4 menunjukkan bahwa proses pencarian dan pemesanan jasa teknisi yang berjalan masih manual, tersebar, dan tidak tercatat. Setiap kendala dijawab dengan kebutuhan fungsional tertentu, yang kemudian dikelompokkan menjadi proses pada DFD seperti ditunjukkan pada Tabel 4.1.

Tabel 4.1 Hasil Analisis Kendala dan Solusi Sistem

| **Kendala** | **Solusi pada Bantuin!** | **Kebutuhan** | **Proses DFD** |
| --- | --- | --- | --- |
| Pencarian belum terpusat | Pencarian teknisi berdasarkan kategori jasa dan lokasi dalam satu platform | KF-02, KF-15 | 3.0, 4.0 |
| Ketersediaan tidak terlihat | Teknisi memperbarui ketersediaan yang ditampilkan kepada pengguna | KF-03 | 3.0, 4.0 |
| Tarif jasa belum jelas di awal | Tarif jasa ditampilkan sebelum pesanan dibuat | KF-04 | 3.0, 4.0, 5.0 |
| Reputasi, keahlian, dan lokasi sulit dibandingkan | Profil, portofolio, jarak, rating, dan ulasan teknisi ditampilkan bersama | KF-05, KF-10 | 4.0, 7.0 |
| Pembayaran tunai tanpa bukti digital | Pemesanan terjadwal, pembayaran terpusat, bagi hasil, bukti transaksi, dan riwayat layanan | KF-06 s.d. KF-09, KF-13, KF-14, KF-16 | 5.0, 6.0, 8.0 |
| Kualitas teknisi belum diperiksa | Admin memverifikasi dokumen dan video portofolio calon mitra | KF-11, KF-12 | 2.0 |

Selain keenam kendala tersebut, KF-01 (pendaftaran akun dan masuk ke sistem) ditangani oleh proses 1.0 sebagai dasar pembagian hak akses setiap aktor.

Sistem berinteraksi dengan tiga aktor pada Tabel 3.3, yaitu pengguna, teknisi (mitra), dan admin. Ketiganya menjadi entitas eksternal pada diagram. Data yang masuk dan keluar pada setiap entitas dirangkum pada Tabel 4.2.

Tabel 4.2 Entitas Eksternal dan Aliran Data

| **Entitas** | **Data masuk ke sistem** | **Data keluar dari sistem** |
| --- | --- | --- |
| Pengguna (customer) | data registrasi | informasi registrasi |
|  | data login | informasi data login |
|  | kriteria pencarian | daftar teknisi |
|  | data pilihan teknisi | profil teknisi |
|  | data pesanan | status pesanan |
|  | data jadwal | informasi jadwal |
|  | data pembayaran | bukti transaksi |
|  | data rating | informasi rating |
|  | data ulasan | informasi ulasan |
| Teknisi (mitra) | data login | informasi data login |
|  | data pendaftaran mitra | status verifikasi |
|  | data profil | informasi profil |
|  | data tarif | informasi tarif |
|  | data ketersediaan | informasi ketersediaan |
|  | data konfirmasi pesanan | informasi pesanan masuk |
|  | data status pengerjaan | informasi status pesanan |
|  | data bukti pengerjaan | informasi riwayat layanan |
|  | permintaan pendapatan | informasi pendapatan |
|  | permintaan pencairan | informasi pencairan |
| Admin | data login | - |
|  | data validasi registrasi | informasi validasi registrasi |
|  | data hasil verifikasi | informasi data pendaftaran mitra |
|  | data kategori jasa | informasi kategori jasa |
|  | permintaan rekap bagi hasil | rekap bagi hasil |
|  | permintaan pantauan transaksi | pantauan transaksi |

## 4.2 Perancangan Sistem

Perancangan sistem pada bagian ini menggunakan *context diagram* dan *Data Flow Diagram* (DFD) dengan notasi De Marco dan Yourdon pada Gambar 2.1.

### 4.2.1 Context Diagram

*Context diagram* menggambarkan Bantuin! sebagai satu proses utama beserta hubungannya dengan tiga entitas eksternal, yaitu pengguna, teknisi (mitra), dan admin, seperti ditunjukkan pada Gambar 4.1. Setiap entitas dihubungkan dengan satu panah data masuk dan satu panah data keluar, dan rincian datanya dituliskan di samping panah serta dirangkum pada Tabel 4.2.

Gambar 4.1 Context Diagram Sistem Bantuin!

Pengguna mengirim data registrasi, data login, kriteria pencarian, data pilihan teknisi, data pesanan, data jadwal, data pembayaran, data rating, dan data ulasan. Sistem membalasnya dengan informasi registrasi, informasi data login, daftar teknisi, profil teknisi, status pesanan, informasi jadwal, bukti transaksi, informasi rating, dan informasi ulasan. Teknisi (mitra) mengirim data login, data pendaftaran mitra, data profil, data tarif, data ketersediaan, data konfirmasi pesanan, data status pengerjaan, data bukti pengerjaan, permintaan pendapatan, dan permintaan pencairan. Sistem membalasnya dengan informasi data login, status verifikasi, informasi profil, informasi tarif, informasi ketersediaan, informasi pesanan masuk, informasi status pesanan, informasi riwayat layanan, informasi pendapatan, dan informasi pencairan. Admin mengirim data login, data validasi registrasi, data hasil verifikasi, data kategori jasa, permintaan rekap bagi hasil, dan permintaan pantauan transaksi. Sistem membalasnya dengan informasi validasi registrasi, informasi data pendaftaran mitra, informasi kategori jasa, rekap bagi hasil, dan pantauan transaksi.

### 4.2.2 Data Flow Diagram (DFD)

DFD menguraikan proses pada *context diagram* menjadi proses yang lebih rinci, lengkap dengan penyimpanan datanya.

#### 4.2.2.1 DFD Level 0

DFD Level 0 terdiri atas delapan proses dan enam penyimpanan data, yaitu Akun, Teknisi, Kategori, Pesanan, Pembayaran, dan Ulasan, seperti ditunjukkan pada Gambar 4.2.

Proses 1.0 mengelola pendaftaran dan *login*. Proses 2.0 menerima berkas calon mitra dan mencatat hasil verifikasi admin. Proses 3.0 menyimpan profil, tarif, ketersediaan, dan kategori jasa. Proses 4.0 menggabungkan data tersebut dengan ulasan untuk menampilkan daftar teknisi.

Proses 5.0 mencatat pesanan dan pengerjaannya. Proses 6.0 menerima pembayaran, menampung dana, menghitung bagi hasil, dan mencairkan pendapatan mitra. Proses 7.0 menyimpan rating dan ulasan untuk pesanan yang selesai. Proses 8.0 menyajikan riwayat layanan dan pantauan transaksi.

Gambar 4.2 DFD Level 0 Sistem Bantuin!

### 4.2.3 *Flowchart*

*Flowchart* Bantuin! dibagi menjadi tiga sesuai peran, yaitu pengguna, teknisi, dan admin.

#### 4.2.3.1 *Flowchart* Pengguna

Pengguna *login*, mencari teknisi, memilih jadwal, membuat pesanan, dan membayar. Setelah pekerjaan selesai, pengguna memberi rating dan ulasan.

Gambar 4.3 Flowchart Pengguna

#### 4.2.3.2 *Flowchart* Teknisi

Teknisi yang belum terverifikasi mengunggah dokumen dan menunggu pemeriksaan admin. Teknisi terverifikasi mengatur profil, menerima pesanan, mengerjakannya, lalu memperoleh bagi hasil.

Gambar 4.4 Flowchart Teknisi

#### 4.2.3.3 *Flowchart* Admin

Setelah *login*, admin memverifikasi mitra, mengelola kategori jasa, atau memantau transaksi dan mencetak laporan.

Gambar 4.5 Flowchart Admin

### 4.2.4 *Entity Relationship Diagram* (ERD)

ERD berikut menggunakan simbol pada Gambar 2.3, yaitu persegi panjang untuk entitas, belah ketupat untuk relasi, elips untuk atribut, dan garis penghubung. Kunci utama (*primary key*) ditandai dengan satu garis bawah, sedangkan kunci tamu (*foreign key*) ditandai dengan dua garis bawah.

Gambar 4.6 Entity Relationship Diagram Sistem Bantuin!

Satu akun dapat memiliki satu data teknisi dan membuat banyak pesanan. Satu kategori menaungi banyak teknisi, dan satu teknisi dapat menerima banyak pesanan. Setiap pesanan memiliki paling banyak satu pembayaran dan satu ulasan.

### 4.2.5 *Blockchart*

*Blockchart* berikut menggabungkan alur pendaftaran mitra, pemesanan, pembayaran, penilaian, dan laporan antara pengguna, sistem, teknisi, dan admin.

Gambar 4.7 Blockchart Sistem Bantuin!

### 4.2.6 Kamus Data

Kamus data menjelaskan struktur tiap entitas pada ERD. PK berarti kunci utama dan FK berarti kunci tamu.

akun = @id_akun + nama + email + password + no_hp + peran

Tabel 4.3 Kamus Data Akun

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan** |
| --- | --- | --- | --- |
| id_akun | INT | 11 | PK |
| nama | VARCHAR | 100 | Nama lengkap |
| email | VARCHAR | 100 | Email untuk login |
| password | VARCHAR | 255 | Kata sandi terenkripsi |
| no_hp | VARCHAR | 15 | Nomor telepon |
| peran | VARCHAR | 10 | pengguna/teknisi/admin |

teknisi = @id_teknisi + id_akun + id_kategori + keahlian + tarif + lokasi + ketersediaan + dokumen + video_portofolio + status_verifikasi

Tabel 4.4 Kamus Data Teknisi

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan** |
| --- | --- | --- | --- |
| id_teknisi | INT | 11 | PK |
| id_akun | INT | 11 | FK ke Akun |
| id_kategori | INT | 11 | FK ke Kategori |
| keahlian | VARCHAR | 150 | Keahlian teknisi |
| tarif | DECIMAL | 12,2 | Tarif jasa |
| lokasi | VARCHAR | 100 | Koordinat lokasi |
| ketersediaan | VARCHAR | 20 | Tersedia/tidak |
| dokumen | VARCHAR | 255 | Path dokumen persyaratan |
| video_portofolio | VARCHAR | 255 | Path video |
| status_verifikasi | VARCHAR | 20 | Menunggu/terverifikasi/ditolak |

kategori = @id_kategori + nama_kategori

Tabel 4.5 Kamus Data Kategori

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan** |
| --- | --- | --- | --- |
| id_kategori | INT | 11 | PK |
| nama_kategori | VARCHAR | 50 | Nama kategori jasa |

pesanan = @id_pesanan + id_akun + id_teknisi + jadwal + alamat + total_tarif + status + bukti

Tabel 4.6 Kamus Data Pesanan

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan** |
| --- | --- | --- | --- |
| id_pesanan | INT | 11 | PK |
| id_akun | INT | 11 | FK ke Akun (pemesan) |
| id_teknisi | INT | 11 | FK ke Teknisi |
| jadwal | DATETIME | - | Jadwal pengerjaan |
| alamat | VARCHAR | 255 | Alamat pengerjaan |
| total_tarif | DECIMAL | 12,2 | Tarif jasa pesanan |
| status | VARCHAR | 20 | Status pesanan |
| bukti | VARCHAR | 255 | Path foto/video |

pembayaran = @id_pembayaran + id_pesanan + jumlah + komisi + pendapatan_mitra + status + tanggal_bayar

Tabel 4.7 Kamus Data Pembayaran

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan** |
| --- | --- | --- | --- |
| id_pembayaran | INT | 11 | PK |
| id_pesanan | INT | 11 | FK ke Pesanan |
| jumlah | DECIMAL | 12,2 | Jumlah dibayar |
| komisi | DECIMAL | 12,2 | 10% dari tarif |
| pendapatan_mitra | DECIMAL | 12,2 | 90% dari tarif |
| status | VARCHAR | 20 | Ditampung/dicairkan |
| tanggal_bayar | DATETIME | - | Waktu pembayaran |

ulasan = @id_ulasan + id_pesanan + rating + komentar + tanggal

Tabel 4.8 Kamus Data Ulasan

| **Nama Field** | **Tipe** | **Ukuran** | **Keterangan** |
| --- | --- | --- | --- |
| id_ulasan | INT | 11 | PK |
| id_pesanan | INT | 11 | FK ke Pesanan |
| rating | INT | 1 | Nilai 1 sampai 5 |
| komentar | TEXT | - | Isi ulasan |
| tanggal | DATETIME | - | Waktu ulasan |

### 4.2.7 Rancangan Halaman Aplikasi

Rancangan halaman aplikasi belum dibuat sehingga bagian berikut masih berupa kerangka.

#### 4.2.7.1 Rancangan Halaman *Login*

[Tempel rancangan halaman di sini]

[Jelaskan isi dan fungsi halaman.]

#### 4.2.7.2 Rancangan Halaman Beranda Pengguna

[Tempel rancangan halaman di sini]

[Jelaskan isi dan fungsi halaman.]

#### 4.2.7.3 Rancangan Halaman Pencarian Teknisi

[Tempel rancangan halaman di sini]

[Jelaskan isi dan fungsi halaman.]

#### 4.2.7.4 Rancangan Halaman Pemesanan dan Pembayaran

[Tempel rancangan halaman di sini]

[Jelaskan isi dan fungsi halaman.]

#### 4.2.7.5 Rancangan Halaman Verifikasi Mitra

[Tempel rancangan halaman di sini]

[Jelaskan isi dan fungsi halaman.]

## 4.3 *Build Prototype*

Bagian ini akan memuat tampilan prototipe Bantuin! yang dibangun berdasarkan rancangan pada 4.2. Prototipe belum dibuat sehingga bagian berikut masih berupa kerangka.

### 4.3.1 Tampilan Halaman *Login*

[Tempel tangkapan layar di sini]

[Jelaskan cara pengguna masuk dan pembagian hak akses.]

### 4.3.2 Tampilan Halaman Beranda Pengguna

[Tempel tangkapan layar di sini]

[Jelaskan menu utama dan kategori jasa.]

### 4.3.3 Tampilan Halaman Pencarian Teknisi

[Tempel tangkapan layar di sini]

[Jelaskan peta, daftar teknisi, dan tarif.]

### 4.3.4 Tampilan Halaman Pemesanan dan Pembayaran

[Tempel tangkapan layar di sini]

[Jelaskan pengisian jadwal, rincian tarif, dan bukti transaksi.]

### 4.3.5 Tampilan Halaman Teknisi

[Tempel tangkapan layar di sini]

[Jelaskan pesanan masuk dan status pengerjaan.]

### 4.3.6 Tampilan Halaman Admin

[Tempel tangkapan layar di sini]

[Jelaskan verifikasi mitra, kategori jasa, dan laporan.]

# DAFTAR PUSTAKA

Azzahra, F., & Wahyuningrum, D. (2023). Pemanfaatan WebGIS untuk visualisasi sebaran UMKM batik disertai rute realtime di Kota Yogyakarta. *Journal of Geospatial Information Science and Engineering, 6*(2), 58–67. [https://doi.org/10.22146/jgise.86549](https://doi.org/10.22146/jgise.86549) 

Chen, P. P.-S. (1976). The entity-relationship model—Toward a unified view of data. *ACM Transactions on Database Systems, 1*(1), 9–36. https://doi.org/10.1145/320434.320440

Composer. (n.d.). *Introduction*. [https://getcomposer.org/doc/00-intro.md](https://getcomposer.org/doc/00-intro.md)

DeMarco, T. (1979). *Structured analysis and system specification*. Yourdon Press.

Dharma, I. M. Y., Ananda, I. N. G. W. N., & Alzaki, M. R. (2018). Rancang bangun aplikasi pemesanan jasa service komputer berbasis web. *Jurnal Teknik Informatika, 10*(3). [https://ejurnal.ulbi.ac.id/index.php/informatika/article/download/442/284](https://ejurnal.ulbi.ac.id/index.php/informatika/article/download/442/284) 

Google. (n.d.). *Maps JavaScript API*. Google Maps Platform. [https://developers.google.com/maps/documentation/javascript](https://developers.google.com/maps/documentation/javascript)

Hu, X., Lin, Z., Whinston, A. B., & Zhang, H. (2004). Hope or hype: On the viability of escrow services as trusted third parties in online auction environments. *Information Systems Research, 15*(3), 236–249. [https://doi.org/10.1287/isre.1040.0027](https://doi.org/10.1287/isre.1040.0027)

International Organization for Standardization. (1985). *Information processing—Documentation symbols and conventions for data, program and system flowcharts, program network charts and system resources charts* (ISO Standard No. 5807:1985). https://www.iso.org/standard/11955.html

Kristanto, A. (2018). *Perancangan sistem informasi dan aplikasinya*. Gava Media.

MDN Web Docs. (n.d.-a). *CSS: Cascading Style Sheets*. Mozilla. [https://developer.mozilla.org/en-US/docs/Web/CSS](https://developer.mozilla.org/en-US/docs/Web/CSS)

MDN Web Docs. (n.d.-b). *HTML: HyperText Markup Language*. Mozilla. [https://developer.mozilla.org/en-US/docs/Web/HTML](https://developer.mozilla.org/en-US/docs/Web/HTML)

MDN Web Docs. (n.d.-c). *MVC*. Mozilla. [https://developer.mozilla.org/en-US/docs/Glossary/MVC](https://developer.mozilla.org/en-US/docs/Glossary/MVC)

Microsoft. (n.d.). *Core editor features*. Visual Studio Code. [https://code.visualstudio.com/docs/editing/getting-started/overview](https://code.visualstudio.com/docs/editing/getting-started/overview)

Padmawati, N., Raharja, M. A., & Kusuma, A. T. A. P. (2017). Sistem informasi manajemen akademik TKK berbasis web (Studi kasus: TKK Tegaljaya-Dalung). *Jurnal Teknologi Informasi dan Komputer, 3*(2), 142–149. [https://jurnal.undhirabali.ac.id/index.php/jutik/article/download/291/pdf](https://jurnal.undhirabali.ac.id/index.php/jutik/article/download/291/pdf) 

Parlakkılıç, A. (2022). Evaluating the effects of responsive design on the usability of academic websites in the pandemic. *Education and Information Technologies, 27*, 1307–1322. [https://doi.org/10.1007/s10639-021-10650-9](https://doi.org/10.1007/s10639-021-10650-9)

Petersen, K., Wohlin, C., & Baca, D. (2009). The waterfall model in large-scale development. In *Product-focused software process improvement* (pp. 386–400). Springer.

Putri, M. K. (2016). Pengembangan informasi pencarian tempat kuliner sebagai penentuan rute terdekat menggunakan Google Maps API berbasis web (marketplace). *Jurnal Manajemen Informatika, 6*(2), 6–13. [https://ejournal.unesa.ac.id/index.php/jurnal-manajemen-informatika/article/view/18620/16991](https://ejournal.unesa.ac.id/index.php/jurnal-manajemen-informatika/article/view/18620/16991) 

Rahman, D. N. (2016). Rancang bangun aplikasi location based service untuk pencarian rute terdekat bengkel resmi Honda pada wilayah Surabaya berbasis Android. *Jurnal Manajemen Informatika, 5*(2), 74–82. [https://ejournal.unesa.ac.id/index.php/jurnal-manajemen-informatika/article/view/16252/14761](https://ejournal.unesa.ac.id/index.php/jurnal-manajemen-informatika/article/view/16252/14761) 

Rochim, R. V., Rahmatulloh, A., El Akbar, R. R., & Rizal, R. (2023). Performance comparison of response time native, mobile and progressive web application technology. *Innovation in Research of Informatics, 5*(1), 36–43. [https://doi.org/10.26555/innovatics.v5i1.7045](https://doi.org/10.26555/innovatics.v5i1.7045)

Royce, W. W. (1970). Managing the development of large software systems. *Proceedings of IEEE WESCON, 26*, 1–9. https://faculty.washington.edu/hazeline/misc/reserve/royce_waterfall.pdf

Safitri, E., & Erlansyah, D. (2022). Sistem informasi pemesanan jasa tukang online berbasis website. *Jurnal Jupiter, 14*(2), 216–226. [https://jurnal.polsri.ac.id/index.php/jupiter/article/download/5073/2183/13264](https://jurnal.polsri.ac.id/index.php/jupiter/article/download/5073/2183/13264)

Santoso, G. B., Sinaga, T. M., & Zuhdi, A. (2021). MVC implementation in Laravel framework for development web-based e-commerce applications. *Intelmatics, 1*(1). [https://doi.org/10.25105/itm.v1i1.7867](https://doi.org/10.25105/itm.v1i1.7867) 

Saravanos, A. (2025). *A brief history of the waterfall model: Past, present, and future* [Preprint]. arXiv. https://arxiv.org/abs/2510.03894

Sommerville, I. (2011). *Software engineering* (9th ed.). Addison-Wesley.

Sukamto, R. A., & Shalahuddin, M. (2018). *Rekayasa perangkat lunak terstruktur dan berorientasi objek* (Edisi revisi). Informatika.

Sumbodo, M., & Mustofa. (2025). Analisis metode System Development Life Cycle (SDLC) dalam rancangan sistem informasi. *IKRAITH-Informatika, 9*(3), 255–262. [https://journals.upi-yai.ac.id/index.php/ikraith-informatika/article/view/6316/4971](https://journals.upi-yai.ac.id/index.php/ikraith-informatika/article/view/6316/4971)

Tjandra, F., Widjaja, F., Oktaviani, L., Hillary, T., & Vanessa. (2026). Analisis perancangan sistem laundry berbasis online pada Laundry Arta. *Global Research on Economy, Business, Communication and Information, 4*(1), 77–90. [https://doi.org/10.46806/grebuci.v4i1.2365](https://doi.org/10.46806/grebuci.v4i1.2365) 

Universitas Dian Nuswantoro. (2000). *Bab 5: Block chart diagram* [Bahan ajar]. [http://kuliah.dinus.ac.id/ika/prc5.html](http://kuliah.dinus.ac.id/ika/prc5.html)

Universitas Dian Nuswantoro. (n.d.). *Bab 7: Kamus data (data dictionary)* [Bahan ajar]. Repository Universitas Dian Nuswantoro. [https://repository.dinus.ac.id/docs/ajar/handout-7_Kamus_Data.pdf](https://repository.dinus.ac.id/docs/ajar/handout-7_Kamus_Data.pdf) 

1

1

1

i
