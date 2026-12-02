<?php
$status_pesan = "";
$nama_tamu = isset($_GET['to']) && trim($_GET['to']) !== ''
    ? htmlspecialchars(trim($_GET['to']), ENT_QUOTES, 'UTF-8')
    : 'Bapak/Ibu/Saudara/i';

$file_word = __DIR__ . '/daftar_ucapan.doc';

function tulisKeWord($file_path, $nama, $kehadiran, $pesan, $waktu) {
    $nama_aman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
    $hadir_aman = htmlspecialchars($kehadiran, ENT_QUOTES, 'UTF-8');
    $pesan_aman = nl2br(htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'));
    $waktu_aman = htmlspecialchars($waktu, ENT_QUOTES, 'UTF-8');

    $baris_baru = "
        <tr>
            <td>{$nama_aman}</td>
            <td align=\"center\">{$hadir_aman}</td>
            <td>{$pesan_aman}</td>
            <td>{$waktu_aman}</td>
        </tr>\n";

    if (!file_exists($file_path)) {
        $header_dokumen = '
        <html xmlns:o="urn:schemas-microsoft-com:office:office"
              xmlns:w="urn:schemas-microsoft-com:office:word"
              xmlns="http://www.w3.org/TR/REC-html40">
        <head><meta charset="UTF-8"><title>Daftar Ucapan &amp; RSVP</title></head>
        <body style="font-family: Calibri, sans-serif;">
            <h2 style="text-align:center;">Daftar Konfirmasi Kehadiran &amp; Ucapan Tamu</h2>
            <table border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse;">
                <tr style="background-color:#d4af37; color:#000; font-weight:bold;">
                    <th>Nama Tamu</th>
                    <th>Kehadiran</th>
                    <th>Ucapan &amp; Doa</th>
                    <th>Waktu Input</th>
                </tr>';
        $footer_dokumen = "\n            </table>\n        </body>\n        </html>";
        return file_put_contents($file_path, $header_dokumen . $baris_baru . $footer_dokumen, LOCK_EX) !== false;
    }

    $konten_lama = file_get_contents($file_path);
    $penutup_tabel = "</table>";
    $posisi = strripos($konten_lama, $penutup_tabel);

    if ($posisi !== false) {
        $konten_baru = substr($konten_lama, 0, $posisi) . $baris_baru . "            " . substr($konten_lama, $posisi);
        return file_put_contents($file_path, $konten_baru, LOCK_EX) !== false;
    }

    return file_put_contents($file_path, $baris_baru, FILE_APPEND | LOCK_EX) !== false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_ucapan'])) {
    $nama = trim($_POST['nama'] ?? '');
    $kehadiran = trim($_POST['kehadiran'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    $allowed_kehadiran = ['Hadir', 'Tidak Hadir', 'Masih Ragu'];

    if ($nama === '' || $pesan === '') {
        $status_pesan = '<p class="msg-error">Nama dan ucapan wajib diisi.</p>';
    } elseif (!in_array($kehadiran, $allowed_kehadiran, true)) {
        $status_pesan = '<p class="msg-error">Pilihan kehadiran tidak valid.</p>';
    } else {
        date_default_timezone_set('Asia/Jakarta');
        $waktu_sekarang = date('d M Y, H:i');

        if (!tulisKeWord($file_word, $nama, $kehadiran, $pesan, $waktu_sekarang)) {
            $status_pesan = '<p class="msg-error">Gagal menulis ke file Word. Periksa izin folder.</p>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan</title>
    <!-- CSS terpisah di file style.css -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="bg-glow"></div>

    <div class="container">
        <!-- Kartu Cover 3D -->
        <div class="card-3d-wrapper" id="cardWrapper">
            <div class="card-3d" id="card3D">
                <p class="subtitle">The Wedding Of</p>
                <h1 class="couple-name">Akmal &amp; Sevi</h1>
                <p class="event-date-cover">Sabtu, 12 Desember 2026</p>

                <div class="guest-box">
                    <p>Kepada Yth.</p>
                    <h3><?= $nama_tamu; ?></h3>
                </div>

                <button class="btn-open" id="btnOpen">Buka Undangan</button>
            </div>
        </div>

        <!-- Konten Undangan (Muncul setelah tombol diklik) -->
        <div class="invitation-content <?= ($_SERVER['REQUEST_METHOD'] === 'POST') ? 'active' : ''; ?>" id="invitationContent">

            <!-- Detail Acara -->
            <div class="section-box">
                <h2>Rangkaian Acara</h2>
                <p>Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan kami pada:</p>

                <div class="event-grid">
                    <div class="event-card">
                        <h3>Akad Nikah</h3>
                        <p>Sabtu, 12 Desember 2026</p>
                        <p>Pukul 08.00 - 10.00 WIB</p>
                        <p class="event-place">Masjid Agung Al-Azhar, Jakarta</p>
                    </div>
                    <div class="event-card">
                        <h3>Resepsi</h3>
                        <p>Sabtu, 12 Desember 2026</p>
                        <p>Pukul 11.00 - 14.00 WIB</p>
                        <p class="event-place">Grand Ballroom Hotel Mulia, Jakarta</p>
                    </div>
                </div>
            </div>

            <!-- Galeri Foto & Lokasi Maps -->
            <div class="section-box">
                <h2>Momen &amp; Lokasi</h2>
                <p>Beberapa potret perjalanan kami serta peta lokasi acara.</p>

                <div class="photo-grid">
                    <div class="photo-card">
                        <img src="foto1.jpg" alt="Foto Mempelai 1">
                    </div>
                    <div class="photo-card">
                        <img src="foto2.jpg" alt="Foto Mempelai 2">
                    </div>
                    <div class="photo-card">
                        <img src="foto3.jpg" alt="Foto Mempelai 3">
                    </div>
                </div>

                <div class="map-box">
                    <iframe
                        src="https://www.google.com/maps?q=Masjid+Agung+Al-Azhar+Jakarta&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>

                <a href="https://www.google.com/maps/search/?api=1&query=Masjid+Agung+Al-Azhar+Jakarta"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-map">
                    Buka di Google Maps
                </a>
            </div>

            <!-- Form RSVP (Simpan langsung ke daftar_ucapan.doc) -->
            <div class="section-box" id="ucapan">
                <h2>Konfirmasi &amp; Ucapan</h2>
                <p>Kirimkan doa restu serta konfirmasi kehadiran Anda.</p>

                <?= $status_pesan; ?>

                <form method="POST" action="" class="rsvp-form">
                    <input type="text" name="nama" placeholder="Nama Lengkap Anda" value="<?= ($nama_tamu !== 'Bapak/Ibu/Saudara/i') ? $nama_tamu : ''; ?>" required>

                    <select name="kehadiran" required>
                        <option value="Hadir">Saya Akan Hadir</option>
                        <option value="Tidak Hadir">Maaf, Tidak Bisa Hadir</option>
                        <option value="Masih Ragu">Masih Ragu</option>
                    </select>

                    <textarea name="pesan" rows="3" placeholder="Tuliskan ucapan &amp; doa untuk kedua mempelai..." required></textarea>

                    <button type="submit" name="kirim_ucapan">Kirim Ucapan</button>
                </form>
            </div>

        </div>
    </div>

    <script>
        const cardWrapper = document.getElementById('cardWrapper');
        const card3D = document.getElementById('card3D');
        const btnOpen = document.getElementById('btnOpen');
        const invitationContent = document.getElementById('invitationContent');

        cardWrapper.addEventListener('mousemove', (e) => {
            const rect = cardWrapper.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = ((y - centerY) / centerY) * -15;
            const rotateY = ((x - centerX) / centerX) * 15;

            card3D.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        cardWrapper.addEventListener('mouseleave', () => {
            card3D.style.transform = `rotateX(0deg) rotateY(0deg)`;
        });

        btnOpen.addEventListener('click', () => {
            invitationContent.classList.add('active');
            btnOpen.style.display = 'none';
            invitationContent.scrollIntoView({ behavior: 'smooth' });
        });

        if (invitationContent.classList.contains('active')) {
            btnOpen.style.display = 'none';
        }
    </script>

</body>
</html>