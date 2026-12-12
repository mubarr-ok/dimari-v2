# DIMARI UI Design

Dokumen ini merangkum arah visual yang sudah dipakai aplikasi. Gunakan sebagai acuan saat mengubah halaman atau komponen agar tampilan tetap konsisten.

## Identitas

DIMARI adalah ruang belajar digital marketing dengan suasana teknologi yang energik dan jelas. Latar gelap memberi kontras pada konten, sementara ungu dan sian menjadi penanda utama. Magenta dipakai sebagai aksen untuk elemen yang perlu perhatian.

**Dials:** ENERGY 3 · RHYTHM 2 · MOTION 2

## Palet warna

| Token | Nilai | Penggunaan |
| --- | --- | --- |
| `--primary` | `#cc00ff` | Judul, progres, dan penekanan utama |
| `--secondary` | `#00ccff` | Link, navigasi aktif, dan informasi pendukung |
| `--accent` | `#ff00aa` | Identitas admin dan penekanan terbatas |
| `--bg` | `#0a0a15` | Latar halaman |
| `--bg2` | `#0f0f20` | Latar permukaan sekunder |
| `--bg3` | `#13132a` | Kartu, navigasi, dan panel |
| `--text` | `#e0e0f0` | Teks utama |
| `--text-muted` | `#7878aa` | Teks pendukung |
| `--success` | `#00ff88` | Status berhasil |
| `--warning` | `#ffaa00` | Status perhatian |
| `--error` | `#ff4466` | Status gagal atau aksi berisiko |

Pertahankan latar gelap sebagai tampilan utama. Gunakan aksen untuk membedakan status dan hierarki, bukan sebagai dekorasi pada setiap elemen. Pastikan kontras teks tetap terbaca saat token warna berubah.

## Tipografi

| Font | Peran |
| --- | --- |
| Orbitron | Judul, nama DIMARI, dan angka utama |
| Rajdhani | Teks isi, label, tombol, dan navigasi |
| Space Mono | Skor, nomor modul, dan data ringkas |

Gunakan ukuran isi dasar 16 px dengan line-height 1.6. Batasi huruf kapital dan letter-spacing lebar pada label pendek seperti navigasi atau kode peran.

## Bentuk dan permukaan

- Radius standar 12 px; radius kecil 8 px.
- Gunakan border tipis untuk memisahkan kartu dan panel dari latar.
- Simpan glow ungu atau sian untuk fokus visual utama, seperti identitas, progres, atau skor.
- Hindari memberi shadow besar dan glow pada semua kartu sekaligus.

## Pola halaman

| Area | Susunan |
| --- | --- |
| Navigasi | Bar tetap di atas, identitas di kiri, navigasi di tengah, akun di kanan. Tampilkan keadaan aktif dengan border dan warna sian. |
| Dashboard | Ringkasan progres lebih dulu, lalu modul dan leaderboard sebagai bagian pendukung. |
| Materi | Daftar modul menjadi navigasi samping; konten belajar mengambil ruang utama. Pada layar kecil, susun menjadi satu kolom. |
| Kuis | Tampilkan modul aktif, kemajuan soal, dan status pengerjaan dengan jelas. Hasil serta ulasan memakai hierarki yang sama. |
| Forum | Susun diskusi sebagai utas yang mudah dipindai, dengan kategori dan identitas penulis yang terbaca. |
| Admin dan mentor | Utamakan tabel dan form yang padat informasi; gunakan warna peran hanya sebagai penanda. |
| Profil | Kelompokkan informasi akun, progres, avatar, dan pengaturan dalam bagian yang terpisah. |

## Interaksi dan aksesibilitas

- Setiap aksi harus punya label yang jelas serta keadaan hover, aktif, nonaktif, dan fokus keyboard.
- Jangan gunakan warna saja untuk menyampaikan status. Sertakan teks atau ikon yang menjelaskan status.
- Jaga kontrol sentuh setidaknya 44 × 44 px.
- Hormati `prefers-reduced-motion`; transisi tidak boleh menghalangi pembacaan atau navigasi.
- Uji kontras teks pada setiap kombinasi warna, terutama teks sekunder di atas latar gelap.

## Responsif

CSS saat ini memakai breakpoint 768 px dan 480 px. Pada layar sempit, navigasi, tabel, form, dan grid harus mengalir ke bawah tanpa scroll horizontal. Untuk perangkat sentuh, gunakan umpan balik aktif dan jangan mengandalkan hover.

## Sumber token

Token visual utama berada di `resources/css/app.css`. Aturan forum, pencapaian, dan layout mobile berada di `resources/css/forum.css`, `resources/css/achievements.css`, dan `resources/css/mobile-optimizations.css`.
