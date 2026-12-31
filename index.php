<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Daily Journal</title>

  <link rel="icon" href="img/10.png" />

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />

  <style>
    .bg-pink-custom {
      background-color: #f8d7da;
      color: #212529;
    }

    .text-schedule-title {
      color: #dc3545;
    }
  </style>
</head>

<body>
  <!-- navbar -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">My Daily Journal</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
        aria-controls="navbarNav"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div
        class="collapse navbar-collapse justify-content-end"
        id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
          </li>
          <!-- Tambahan Menu Navigasi UTS -->
          <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about">About Me</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php" target="_blank">Login</a>
          </li>
          <!-- Theme Switcher -->
          <li class="nav-item d-flex align-items-center ms-lg-2">
            <button
              id="theme-toggle"
              type="button"
              class="btn btn-outline-secondary btn-sm"
              title="Ganti tema"
              aria-label="Ganti tema terang/gelap">
              <i id="theme-icon" class="bi bi-moon-stars-fill"></i>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- SECTION -->
  <section id="home" class="text-center p-5 bg-pink-custom text-sm-start">
    <div class="container">
      <div class="d-sm-flex align-items-center justify-content-between">
        <div>
          <h1 class="fw-bold display-5">
            Create Memories, Save Memories, Everyday
          </h1>
          <p class="lead my-4">
            Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali.
          </p>
          <span id="tanggal"></span>
          <span id="jam"></span>
        </div>
        <img
          class="img-fluid w-50 d-none d-sm-block rounded"
          src="img/home.jpeg"
          alt="Hero Image" />
      </div>
    </div>
  </section>

  <!-- article -->
  <section id="article" class="text-center p-5">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">article</h1>
      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);

        while ($row = $hasil->fetch_assoc()) {
        ?>
          <!-- Card 1 -->
          <!-- col begin -->
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="..." />
              <div class="card-body">
                <h5 class="card-title"><?= $row['judul'] ?></h5>
                <p class="card-text">
                  <?= $row['isi'] ?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= $row['tanggal'] ?></small>
              </div>
            </div>
          </div>
          <!-- col end -->
  
<?php
        }
?>
</section>
<!-- GALLERY -->
<section id="gallery" class="text-center p-5 bg-pink-custom">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">gallery</h1>
    <div id="carouselExample" class="carousel slide w-75 mx-auto">
      <div class="carousel-inner rounded shadow">
        <div class="carousel-item active">
          <img src="foto6.jpeg" class="d-block w-100" alt="Gallery 1" />
        </div>
        <div class="carousel-item">
          <img src="foto7.jpeg" class="d-block w-100" alt="Gallery 2" />
        </div>
        <div class="carousel-item">
          <img src="foto8.jpeg" class="d-block w-100" alt="Gallery 3" />
        </div>
      </div>
      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExample"
        data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExample"
        data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
</section>

<!-- SCHEDULE -->
<section id="schedule" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-4">schedule</h1>

    <div class="row g-4 justify-content-center">
      <!-- Senin -->
      <div class="col-6 col-sm-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title text-schedule-title fw-bold">Senin</h5>
            <p class="card-text text-muted small">
              Rekayasa Perangkat Lunak <br />
              07.00-09.30 WIB <br />
              H.3.11
            </p>
          </div>
        </div>
      </div>

      <!-- Selasa -->
      <div class="col-6 col-sm-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title text-schedule-title fw-bold">Selasa</h5>
            <p class="card-text text-muted small">
              Pendidikan Kewarganegaraan <br />
              18.30-20.10 WIB <br />
              Kulino
            </p>
          </div>
        </div>
      </div>

      <!-- Rabu -->
      <div class="col-6 col-sm-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title text-schedule-title fw-bold">Rabu</h5>
            <p class="card-text text-muted small">
              Technopreneurship Probabilitas Dan Statistik<br />
              07.00-08.40 WIB 09.30-12.00 WIB <br />
              H.5.7 H.4.3
            </p>
          </div>
        </div>
      </div>

      <!-- Kamis-Jumat  -->
      <div class="col-6 col-sm-8">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title text-schedule-title fw-bold">
              Kamis-Jumat
            </h5>
            <p class="card-text text-muted small">
              Pemrograman Berbasis Web <br />
              08.40-10.20 WIB <br />
              D.2.K
            </p>
          </div>
        </div>
      </div>

      <!-- Sabtu -->
      <div class="col-6 col-sm-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title text-schedule-title fw-bold">Sabtu</h5>
            <p class="card-text text-muted small">
              Mencari suasana yang tenang untuk belajar dan mengerjakan
              tugas kuliah di cafe atau di rumah <br />
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT ME -->
<section id="about" class="text-center p-5 bg-pink-custom">
  <div class="container">
    <h1 class="fw-bold display-4 pb-4">about me</h1>

    <div
      class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4 text-center text-sm-start">
      <!-- Foto Profil Lingkaran (1:1) -->
      <div>
        <img
          src="foto6.jpeg"
          alt="Foto Profil"
          class="rounded-circle shadow img-fluid"
          style="width: 220px; height: 220px; object-fit: cover" />
      </div>

      <!-- Informasi Profil -->
      <div class="col-sm-8 col-md-7">
        <p class="text-secondary lead">
          For me, life is not only about monotonous routines in front of the
          laptop screen or in the classroom. I really enjoy the moments when
          my feet step out to find a new atmosphere, explore the corners of
          the city that have never been visited, or just looking for
          tranquility in different places. Besides walking, water has always
          been the best medium for me to recharge my energy. The hobby of
          swimming not only maintains physical fitness, but also provides
          extraordinary mental tranquility. When the body slides in the
          water, all fatigue, the burden of the mind, and saturation
          instantly drifts away by the current. The combination of a small
          adventure through the city atmosphere and the freshness after
          swimming is my best recipe for maintaining a balance in life.
        </p>
        <p class="text-secondary small">
          Consequuntur placeat quos unde, maxime similique, dignissimos
          veritatis ut harum, ullam quaerat debitis quis officiis ipsa
          inventore. Quo ut ea id, nam libero dolores unde consectetur
          molestias cumque ratione voluptatum voluptas.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Logo Sosmed -->
<footer class="text-center p-4 bg-body-tertiary">
  <div>
    <a
      href="https://www.instagram.com/sflnrrzi_?psln=anRqcnhubGFmdXVr&utm_source=qr"
      class="text-dark h4 mx-2"><i class="bi bi-instagram"></i></a>
    <a href="https://twitter.com" class="text-dark h4 mx-2"><i class="bi bi-twitter-x"></i></a>
    <a href="https://whatsapp.com" class="text-dark h4 mx-2"><i class="bi bi-whatsapp"></i></a>
  </div>
  <div class="mt-2 text-secondary">Ahmad Saeful Nurrozi &copy; 2026</div>
</footer>

<!-- Tombol Back to Top -->
<button
  id="backToTop"
  class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none">
  <i class="bi bi-arrow-up" title="Back to Top"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
  // ===== 1. TANGGAL & JAM REAL-TIME =====
  function updateDateTime() {
    var sekarang = new Date();

    var elTanggal = document.getElementById("tanggal");
    var elJam = document.getElementById("jam");
    if (!elTanggal || !elJam) return;

    // Contoh hasil: "Rabu, 25 November 2026"
    elTanggal.textContent = sekarang.toLocaleDateString("id-ID", {
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric",
      timeZone: "Asia/Jakarta",
    });

    // Contoh hasil: "18.45.09 WIB"
    var jam = sekarang
      .toLocaleTimeString("id-ID", {
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: false,
        timeZone: "Asia/Jakarta",
      })
      .replace(/:/g, ".");
    elJam.textContent = jam + " WIB";
  }

  updateDateTime(); // tampil langsung saat halaman dibuka
  setInterval(updateDateTime, 1000); // perbarui setiap 1 detik

  // ===== 2. SCROLL TO TOP =====
  const backToTop = document.getElementById("backToTop");

  window.addEventListener("scroll", function() {
    if (window.scrollY > 300) {
      backToTop.classList.remove("d-none");
      backToTop.classList.add("d-block");
    } else {
      backToTop.classList.remove("d-block");
      backToTop.classList.add("d-none");
    }
  });

  backToTop.addEventListener("click", function() {
    window.scrollTo({
      top: 0,
      behavior: "smooth"
    });
  });

  // ===== 3. THEME SWITCHER (TERANG / GELAP) =====
  var themeToggle = document.getElementById("theme-toggle");
  var themeIcon = document.getElementById("theme-icon");

  // Ambil tema tersimpan; jika belum ada, ikuti pengaturan perangkat
  function getSavedTheme() {
    try {
      var tersimpan = localStorage.getItem("theme");
      if (tersimpan === "dark" || tersimpan === "light") return tersimpan;
    } catch (e) {}
    if (
      window.matchMedia &&
      window.matchMedia("(prefers-color-scheme: dark)").matches
    ) {
      return "dark";
    }
    return "light";
  }

  function saveTheme(theme) {
    try {
      localStorage.setItem("theme", theme);
    } catch (e) {}
  }

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-bs-theme", theme);
    if (theme === "dark") {
      themeIcon.className = "bi bi-sun-fill";
      themeToggle.title = "Ganti ke mode terang";
    } else {
      themeIcon.className = "bi bi-moon-stars-fill";
      themeToggle.title = "Ganti ke mode gelap";
    }
  }

  applyTheme(getSavedTheme());

  themeToggle.addEventListener("click", function() {
    var sekarang = document.documentElement.getAttribute("data-bs-theme");
    var berikutnya = sekarang === "dark" ? "light" : "dark";
    applyTheme(berikutnya);
    saveTheme(berikutnya);
  });
</script>
</body>

</html>