// Storyboard: tiap adegan = satu klip rekaman. `title`/`desc` = penjelasan yang diberikan maskot.
const A = 'admin@margamulya.desa.id';
const cms = (id, url, label, steps, extra={}) => ({ id, url, label, group:'cms', admin:true, steps, ...extra });
const pub = (id, url, label, steps, extra={}) => ({ id, url, label, group:'pub', steps, ...extra });
const tbl = '.cms-table-wrapper';

export const scenes = [
 pub('home','/','Beranda',[
  {y:0, rect:'.mm-cari', title:'Pencarian cepat', desc:'Cari UMKM, surat, atau kabar langsung dari satu kolom.', hold:2.2, settle:900},
  {y:1404+450, scroll:1700, rect:'.hr__kaca', title:'Sehari di Marga Mulya', desc:'Cerita interaktif: gulir untuk melihat sehari di desa, subuh sampai malam.', hold:2.4, zoom:1.0},
  {y:1404+2500, scroll:1900, hold:0.4},
  {sel:'.mm-peta', scroll:1500, rect:'.mm-peta', title:'Peta interaktif', desc:'Sorot kantor desa, sawah, Nagrek, dan waduk lewat tombol filter.', hold:1.4},
  {click:'.mm-peta__daftar button:nth-child(3)', hold:1.2, after:300},
  {sel:'ul.mm-angka', scroll:1100, rect:'ul.mm-angka', title:'Angka desa', desc:'Jumlah warga dan angka kunci, langsung dari menu Statistik di CMS.', hold:2.2},
  {y:9558+250, scroll:1700, rect:'.mm-jelajah__jendela', title:'Kartu sorotan', desc:'Pintasan bergambar ke tiap sektor. Judul & foto diatur di CMS.', hold:2.2, zoom:1.0},
  {y:9558+1500, scroll:1500, hold:0.3},
  {sel:'.mm-utama', scroll:1500, rect:'.mm-utama', title:'Kabar terbaru', desc:'Tulisan terbit di CMS otomatis tampil di sini.', hold:2.0},
  {sel:'.mm-agenda', scroll:1300, rect:'.mm-agenda', title:'Agenda terdekat', desc:'Jadwal kegiatan warga, dikelola lewat menu Agenda.', hold:2.0},
  {sel:'.mm-lajur', scroll:1300, rect:'.mm-lajur', title:'Galeri berjalan', desc:'Potret desa bergerak otomatis, mengambil foto dari CMS Galeri.', hold:1.8},
  {sel:'.mm-form', scroll:1300, rect:'.mm-form', title:'Formulir pesan', desc:'Pesan warga langsung masuk ke kotak Pesan di CMS.', hold:2.2},
  {y:99999, scroll:1400, hold:0.5},
 ]),
 pub('profil','/profil','Profil Desa',[
  {y:0, rect:'.hl-metrik', title:'Angka kunci', desc:'Penduduk, luas, dan kepadatan desa dalam sekali lihat.', hold:2.0, settle:900},
  {sel:'.hl-panel', scroll:1300, rect:'.hl-panel', title:'Banding 12 desa', desc:'Pilih tolok ukur untuk membandingkan Marga Mulya dengan desa lain di Mauk.', hold:2.0},
  {sel:'.hl-mata', scroll:1200, rect:'.hl-mata', title:'Batas wilayah', desc:'Utara, selatan, barat, timur — diatur di Pengaturan CMS.', hold:2.0},
  {sel:'.hl-garis__item', scroll:1200, rect:'.hl-garis', title:'Sejarah desa', desc:'Garis waktu pemekaran desa, dari halaman Sejarah di CMS.', hold:2.0, zoom:1.15},
  {sel:'.hl-kartu', scroll:1300, rect:'.hl-kartu', title:'Status Indeks Desa', desc:'Skor IDM dan visi–misi pembangunan desa.', hold:2.0},
  {sel:'.hl-orang', scroll:1300, rect:'.hl-orang', title:'Aparatur desa', desc:'Susunan pemerintahan dari menu Aparatur di CMS.', hold:2.0},
  {sel:'.hl-budaya-grid', scroll:1300, rect:'.hl-budaya-grid', title:'Budaya & kesenian', desc:'Tradisi desa yang terus dirawat bersama.', hold:1.8},
 ]),
 pub('informasi','/informasi','Data Desa',[
  {y:0, rect:'.dt-ringkas', title:'Ringkasan data', desc:'Empat angka utama desa, tiap angka ada sumbernya.', hold:2.0, settle:900},
  {sel:'.dt-indeks', scroll:1300, rect:'.dt-indeks', title:'Indeks bagian', desc:'Lompat cepat ke tema: penduduk, pendidikan, kesehatan, ekonomi.', hold:2.0},
  {sel:'.dt-panel', scroll:1100, rect:'.dt-panel', title:'Grafik kependudukan', desc:'Rasio laki-laki dan perempuan dalam grafik interaktif.', hold:2.0},
  {sel:'.dt-kolom', scroll:1500, rect:'.dt-kolom', title:'Sebaran umur', desc:'Data kecamatan per kelompok usia.', hold:1.8},
  {sel:'.dt-cincin-panel', scroll:1500, rect:'.dt-cincin-panel', title:'Kesehatan', desc:'Angka stunting, posyandu, dan tenaga kesehatan.', hold:1.8, settle:1100},
  {sel:'.dt-mosaik', scroll:1500, rect:'.dt-mosaik', title:'Pertanian', desc:'Setiap petak mewakili luas lahan sawah.', hold:1.8},
  {sel:'#sumber', align:'top', scroll:1500, rect:'#sumber h2', title:'Sumber data', desc:'Rujukan resmi tiap tabel — transparan dan bisa dicek.', hold:1.8},
 ]),
 pub('layanan','/layanan','Layanan Surat',[
  {sel:'.ly-cek__grid', scroll:1500, rect:'.ly-cek__grid', title:'Cari surat & syaratnya', desc:'Pilih jenis surat, centang berkas yang sudah siap.', hold:1.2, settle:800},
  {click:'.ly-tab >> nth=2', hold:1.4, after:400},
  {y:1767+600, scroll:1500, rect:'.sj__peta', title:'Perjalanan sebuah surat', desc:'Dari rumah, RT/RW, sampai kantor desa — langkahnya digambar.', hold:2.0},
  {y:1767+2300, scroll:1800, hold:0.3},
  {sel:'.ly-tanya__kotak', scroll:1500, rect:'.ly-tanya__kotak', title:'Tanya petugas', desc:'Ragu soal berkas? Tinggal tanya lewat WhatsApp.', hold:2.0},
 ]),
 pub('kabar','/kabar','Kabar Desa',[
  {y:0, rect:'.wrt-ticker', title:'Pita berita', desc:'Judul kabar terbaru berjalan di bagian atas.', hold:1.8, settle:900},
  {sel:'.wrt-cover__img', scroll:1200, rect:'.wrt-cover__img', title:'Kabar utama', desc:'Tulisan yang diterbitkan terbaru jadi sampul.', hold:1.8, off:60},
  {sel:'nav.flex:has-text("Semua (8)")', scroll:1000, rect:'nav.flex:has-text("Semua (8)")', title:'Saring kategori', desc:'Pilih kategori untuk menyaring tulisan.', hold:1.8},
 ],{}),
 pub('kabar-detail','/kabar/puskesmas-keliling-45-warga','Satu Tulisan',[
  {y:0, rect:'h1.mm-serif', title:'Halaman tulisan', desc:'Judul, penulis, tanggal, foto, dan sumber — semua dari CMS.', hold:2.0, settle:900},
  {y:760, scroll:1800, hold:0.8},
 ]),
 pub('potensi','/potensi','Potensi & UMKM',[
  {y:330, scroll:900, rect:'div.mb-6:has(input[placeholder^="Ketik nama"])', title:'Cari & saring UMKM', desc:'Cari nama usaha atau produk, lalu saring per kategori.', hold:1.8, settle:900},
  {type:['input[placeholder^="Ketik nama"]','keripik'], hold:1.2},
  {y:800, scroll:1300, hold:0.4},
  {y:2408+700, scroll:1800, rect:'.lp__kaca', title:'Lapak-lapak usaha', desc:'Gulir menyusuri lapak; kontak WhatsApp tiap usaha tersedia.', hold:2.2, zoom:1.0},
  {y:2408+2700, scroll:1900, hold:0.3},
  {sel:'.us-ajak__kotak', scroll:1600, rect:'.us-ajak__kotak', title:'Ajak usaha baru', desc:'Warga bisa mengusulkan usahanya lewat pesan ke petugas.', hold:1.8},
 ]),
 pub('galeri','/galeri','Galeri',[
  {y:0, rect:'.glr-phone', title:'Galeri video', desc:'Pratinjau dokumentasi desa dalam bingkai ponsel.', hold:2.0, settle:900},
  {sel:'.glr-tile', scroll:1600, rect:'.glr-tile', title:'Foto & penampil', desc:'Klik foto untuk membuka penampil gambar layar penuh.', hold:1.2},
  {click:'.glr-tile', hold:1.6, after:700},
  {key:'Escape', hold:0.3},
 ]),
 pub('kontak','/kontak','Kontak',[
  {y:0, rect:'.ktk-kartu', title:'Jam & alamat', desc:'Jam pelayanan dan alamat kantor desa.', hold:2.0, settle:900},
  {sel:'form.flex', scroll:1200, rect:'form.flex', title:'Kirim pesan', desc:'Aspirasi warga tersimpan dan muncul di CMS.', hold:2.0},
  {y:99999, scroll:1200, hold:0.4},
 ]),
 // ---------- CMS ----------
 cms('cms-berita','/admin/berita','Kabar Desa',[
  {y:0, rect:'input.cms-input', title:'Cari & saring', desc:'Temukan tulisan dari judul atau kategori.', hold:1.6, settle:700},
  {sel:tbl, scroll:900, rect:tbl, title:'Daftar kabar', desc:'Status Draf/Terbit, ubah, dan hapus dalam satu tabel.', hold:2.0},
 ]),
 cms('cms-edit','/admin/berita/1/ubah','Kabar Desa › Ubah',[
  {y:0, rect:'input.cms-input', title:'Judul & alamat', desc:'Alamat halaman terisi otomatis dari judul.', hold:1.8, settle:700},
  {sel:'textarea >> nth=1', scroll:1200, rect:'textarea >> nth=1', title:'Isi tulisan', desc:'Editor mendukung format teks; HTML dibersihkan otomatis.', hold:2.0},
  {sel:'select.cms-select', scroll:1400, rect:'select.cms-select', title:'Status terbit', desc:'Simpan sebagai draf atau terbitkan ke situs.', hold:1.8},
 ]),
 cms('cms-galeri','/admin/galeri','Galeri Foto',[
  {y:0, rect:tbl, title:'Galeri foto', desc:'Unggah foto, atur kategori, tanggal, dan urutan tampil.', hold:2.2, settle:700},
 ]),
 cms('cms-kartu','/admin/kartu','Menu Sorotan',[
  {y:0, rect:tbl, title:'Menu sorotan beranda', desc:'Atur kartu bergambar di beranda: judul, foto, tautan.', hold:2.2, settle:700},
 ]),
 cms('cms-agenda','/admin/agenda','Agenda',[
  {y:0, rect:tbl, title:'Agenda kegiatan', desc:'Tambah jadwal; tampil di beranda dan Data Desa.', hold:2.2, settle:700},
 ]),
 cms('cms-umkm','/admin/umkm','UMKM Warga',[
  {y:0, rect:tbl, title:'UMKM warga', desc:'Kelola usaha, harga, foto, dan kontak WhatsApp.', hold:2.2, settle:700},
 ]),
 cms('cms-potensi','/admin/potensi','Potensi Desa',[
  {y:0, rect:tbl, title:'Potensi desa', desc:'Komoditas unggulan beserta angka utamanya.', hold:2.2, settle:700},
 ]),
 cms('cms-aparatur','/admin/aparatur','Aparatur',[
  {y:0, rect:tbl, title:'Aparatur desa', desc:'Susunan perangkat desa yang tampil di Profil.', hold:2.2, settle:700},
 ]),
 cms('cms-statistik','/admin/statistik','Data Statistik',[
  {y:0, rect:tbl, title:'Data statistik', desc:'Semua angka desa per tema, lengkap dengan sumber.', hold:1.2, settle:700, pick:'last'},
  {y:1500, scroll:1800, hold:0.3},
 ]),
 cms('cms-layanan','/admin/layanan','Layanan Surat',[
  {y:0, rect:tbl, title:'Layanan surat', desc:'Jenis surat, syarat, durasi, dan biaya.', hold:2.2, settle:700},
 ]),
 cms('cms-halaman','/admin/halaman','Halaman',[
  {y:0, rect:tbl, title:'Halaman statis', desc:'Sejarah, visi, dan misi desa diubah di sini.', hold:2.2, settle:700},
 ]),
 cms('cms-pesan','/admin/pesan','Pesan',[
  {y:0, rect:'main', title:'Kotak pesan', desc:'Pesan dari formulir kontak masuk di sini.', hold:2.2, settle:700},
 ]),
 cms('cms-pengaturan','/admin/pengaturan','Pengaturan',[
  {y:0, rect:'input.cms-input', title:'Identitas desa', desc:'Nama, kontak, jam layanan — berlaku di seluruh situs.', hold:2.0, settle:700},
  {sel:'textarea.cms-textarea', pick:'last', scroll:1800, rect:'textarea.cms-textarea', title:'Batas & catatan data', desc:'Batas wilayah dan catatan sumber data.', hold:1.8},
  {y:99999, scroll:1400, rect:'div.sticky', title:'Simpan sekali jalan', desc:'Satu tombol menyimpan seluruh perubahan.', hold:1.8},
 ]),
 // Masuk + Dasbor (klip tanpa sesi login)
 { id:'cms-masuk', url:'/admin/masuk', label:'Masuk CMS', group:'cms', fresh:true, steps:[
  {y:0, rect:'form', title:'Masuk aman', desc:'Akses CMS /admin dilindungi surel dan sandi.', hold:1.6, settle:700},
  {type:['input[name=email]',A], hold:0.2},
  {type:['input[type=password]','margamulya2026'], hold:0.3},
  {click:'button[type=submit]', after:1200, hold:0.3},
  {y:0, rect:'div.grid:has(a:has-text("Pesan Warga")) >> nth=-1', title:'Dasbor', desc:'Ringkasan jumlah kabar, pesan, UMKM, galeri, dan layanan.', hold:2.2, settle:600},
  {sel:'aside nav', rect:'aside nav', y:0, title:'Menu pengelolaan', desc:'Semua konten desa dikelola dari menu di samping.', hold:2.0, settle:300},
 ]},
];
