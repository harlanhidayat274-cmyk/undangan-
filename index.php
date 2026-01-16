<?php 
include 'koneksi.php'; 

// Proses Simpan Ucapan
if(isset($_POST['kirim_ucapan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    
    $query = "INSERT INTO ucapan (nama, pesan) VALUES ('$nama', '$pesan')";
    if(mysqli_query($conn, $query)) {
        header("Location: index.php#ucapan");
        exit;
    }
}
$ambil_ucapan = mysqli_query($conn, "SELECT * FROM ucapan ORDER BY waktu DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Undangan Riko & Puspa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sacramento&family=Work+Sans:wght@400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="style.css?v=1.1" />
    <style>
        /* Awalnya scroll dimatikan */
        body { overflow: hidden; } 
    </style>
</head>
<body>
    <audio id="backsound" loop>
        <source src="https://www.bensound.com/bensound-music/bensound-love.mp3" type="audio/mpeg">
    </audio>

    <section class="hero" id="hero">
        <div class="hero-box text-center">
            <h4 class="text-uppercase tracking-widest mb-3">Undangan Pernikahan</h4>
            
            <div class="mb-4">
                <h2 class="font-sacramento display-3 mb-0">Ripan</h2>
                <p class="small text-muted mb-3">Putra dari Bapak .... & Ibu Nurhasanah</p>
                <h2 class="font-sacramento display-4 mb-0">&</h2>
                <h2 class="font-sacramento display-3 mb-0">Devi</h2>
                <p class="small text-muted">Putri dari Bapak Suhadi & Ibu Walinah</p>
            </div>

            <p class="fs-5">Sabtu, 1 Juli 2026</p>
            <button onclick="bukaUndangan()" class="btn btn-gold mt-3">Buka Undangan</button>
        </div>
    </section>

    <div id="konten-undangan" style="display:none;">
        
        <section id="event" class="event-section">
  <h2 class="event-title">Informasi Acara</h2>

  <p class="event-address">
    Alamat: JL.sri Krena gg.Kemangi kp.bayur Bandar Lampung
    
  </p>

  <a href="https://maps.app.goo.gl/1XKikNadbBQhc54r5" target="_blank" class="btn-map">
    Klik untuk membuka peta
  </a>

  <p class="event-note">
    Diharapkan untuk tidak salah alamat dan tanggal. Manakala tiba di tujuan namun
    tidak ada tanda-tanda sedang dilangsungkan pernikahan, boleh jadi Anda salah
    jadwal atau salah tempat.
  </p>

  <div class="event-cards">
    <!-- Akad -->
    <div class="event-card">
      <h3>AKAD NIKAH</h3>
      <p> 08.00 – 10.00</p>
      <p> Minggu, 25 januari 2026</p>
      <small>
        Saat acara akad diharapkan untuk kondusif menjaga kekhidmatan dan
        kekhusyukan seluruh prosesi.
      </small>
    </div>

    <!-- Resepsi -->
    <div class="event-card">
      <h3>RESEPSI</h3>
      <p> 11.00 – selesai</p>
      <p> Minggu, 25januari 2026</p>
      <small>
        Saat acara resepsi diharapkan untuk kondusif menjaga kekhidmatan dan
        kekhusyukan seluruh prosesi.
      </small>
    </div>
  </div>
</section>


        <section class="gift-section">
  <h2 class="gift-title">Gift</h2>

  <p>Tanpa mengurangi rasa hormat,bagi Bapak ibu /Saoudara/i yang ingin memberikan tanda kasih untuk kami dapat melalui</p>

  <div class="gift-card">
    <h3>sea bank</h3>
    <p>89000076455363</p>
    <button>Salin</button>
  </div>
</section>



        <section id="ucapan" class="py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="comment-section">
                            <h2 class="text-center font-sacramento display-5 mb-4">Ucapan & Doa</h2>
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                                </div>
                                <div class="mb-3">
                                    <textarea name="pesan" class="form-control" rows="3" placeholder="Tulis doa restu..." required></textarea>
                                </div>
                                <button type="submit" name="kirim_ucapan" class="btn btn-gold w-100">Kirim Ucapan</button>
                            </form>
                            
                            <div class="mt-5" style="max-height: 400px; overflow-y: auto;">
                                <?php while($data = mysqli_fetch_array($ambil_ucapan)) : ?>
                                    <div class="comment-box shadow-sm">
                                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($data['nama']); ?></h6>
                                        <p class="small mb-0 text-muted">"<?php echo htmlspecialchars($data['pesan']); ?>"</p>
                                        <small style="font-size: 0.7rem; color: var(--gold);"><?php echo $data['waktu']; ?></small>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        function bukaUndangan() {
            // 1. Putar Musik
            const musik = document.getElementById('backsound');
            musik.play().catch(e => console.log("Musik butuh interaksi user"));

            // 2. Munculkan Konten Utama
            document.getElementById('konten-undangan').style.display = "block";

            // 3. Beri efek transisi pada hero lalu hapus
            const hero = document.getElementById('hero');
            hero.style.opacity = "0";
            setTimeout(() => {
                hero.style.display = "none";
                document.body.style.overflow = "auto"; // Aktifkan scroll
                // Scroll ke section acara secara halus
                document.getElementById('acara').scrollIntoView({ behavior: 'smooth' });
            }, 1000);
        }
    </script>
</body>
</html>