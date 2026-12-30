<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Tesla</title>
    <link rel="icon" href="img/tesla logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Tesla Electric</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="#aboutme">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <div class="d-flex gap-2 ms-lg-3 mb-2 mb-lg-0">
            <button id="btnDark" type="button" class="btn btn-dark btn-sm" aria-pressed="false">
              <i class="bi bi-moon-stars-fill"></i> Dark
            </button>
            <button id="btnLight" type="button" class="btn btn-danger btn-sm" aria-pressed="true">
              <i class="bi bi-brightness-high-fill"></i> Light
            </button>
          </div>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-black text-white text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/milan-csizmadia-d0V_DQO_xUM-unsplash.jpg" class="img-fluid" width="400" alt="Tesla Future Car" />
          <div>
            <h1 class="fw-bold display-4">
              Drive The Future, Go Electric
            </h1>
            <h4 class="lead display-6">
              Mengenal teknologi bersama Tesla, mengemudi dengan santai
            </h4>
              <p id="datetime" class="small"></p>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-body-emphasis">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          //query untuk membaca semua data article, yang terbaru tampil paling awal
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          //perulangan: satu baris data = satu card
          while ($row = $hasil->fetch_assoc()) {
          ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100 shadow">
              <img src="img/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" style="height: 260px; object-fit: cover;" />
              <div class="card-body">
                <h5 class="card-title text-body-emphasis"><?= htmlspecialchars($row['judul']) ?></h5>
                <p class="card-text text-body-emphasis">
                  <?= htmlspecialchars($row['isi']) ?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"><?= htmlspecialchars($row['tanggal']) ?></small>
              </div>
            </div>
          </div>
          <!-- col end -->
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-black text-white">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/bram-van-oost-4xM5cytsdMo-unsplash.jpg" class="d-block w-100" alt="Gallery 1" />
            </div>
            <div class="carousel-item">
              <img src="img/lazaro-rodriguez-ZmM_jPI-q10-unsplash.jpg" class="d-block w-100" alt="Gallery 2" />
            </div>
            <div class="carousel-item">
              <img src="img/stephen-mease-5hbzWe6ens4-unsplash.jpg" class="d-block w-100" alt="Gallery 3" />
            </div>
            <div class="carousel-item">
              <img src="img/josh-sorenson-dkEShdYwnZ0-unsplash.jpg" class="d-block w-100" alt="Gallery 4" />
            </div>
            <div class="carousel-item">
              <img src="img/tesla-cybertruck-hero-configurator-1.jpg" class="d-block w-100" alt="Gallery 5" />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

       <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-body-emphasis">schedule</h1>
        <div class="row row-cols-2 row-cols-sm-3 g-4">
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body">
                <h5 class="card-title fw-bold text-danger">Senin</h5>
                <p class="card-text text-body-emphasis">
                  Riset model Tesla Model S, Model 3, Model X, Model Y, Cybertruck, dan Robotaxi Cybercab beserta karakter masing-masing.
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body">
                <h5 class="card-title fw-bold text-danger">Selasa</h5>
                <p class="card-text text-body-emphasis">
                  Belajar dasar teknologi mobil listrik misal baterai, motor listrik, dan cara kerja regenerative braking.
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body">
                <h5 class="card-title fw-bold text-danger">Rabu</h5>
                <p class="card-text text-body-emphasis">
                  Mengikuti perkembangan fitur Autopilot dan pembaruan perangkat lunak Tesla lewat berita dan video.
                </p>
              </div>
            </div>
          </div>
          <div class="col col-sm-8">
            <div class="card h-100 shadow">
              <div class="card-body">
                <h5 class="card-title fw-bold text-danger">Kamis-Jumat</h5>
                <p class="card-text text-body-emphasis">
                  Menyusun catatan jurnal mingguan, merapikan dokumentasi foto mobil favorit, serta berdiskusi dengan teman tentang tren kendaraan listrik.
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body">
                <h5 class="card-title fw-bold text-danger">Sabtu</h5>
                <p class="card-text text-body-emphasis">
                  Mengunjungi pameran otomotif atau showroom untuk mengamati desain mobil listrik secara langsung.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->
 
    <!-- about me begin -->
    <section id="aboutme" class="text-center p-5 bg-black text-white">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">about me</h1>
        <div class="d-flex flex-column flex-sm-row align-items-center gap-4">
          <img
            src="img/IMG_20260630_203007.jpg"
            class="img-fluid rounded-circle flex-shrink-0"
            width="230"
            height="230"
            alt="Foto profil Muhammad Reyza Rohman"
          />
          <div>
            <p>
              Halo, saya Reyza, mahasiswa Teknik Informatika yang sedang belajar Pemrograman Berbasis Web. Saya tertarik pada teknologi dan mobil listrik, terutama inovasi yang dihadirkan Tesla. Website ini saya buat sebagai jurnal belajar sekaligus tempat mengumpulkan informasi tentang model-model Tesla yang saya sukai.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- about me end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/ryza.rh?srtk=bzY5NnNuNGdoaTF3"><i class="bi bi-instagram h2 p-2 text-body-emphasis"></i></a>
        <a href="https://x.com/Tesla?s=20"><i class="bi bi-twitter h2 p-2 text-body-emphasis"></i></a>
        <a href="https://wa.me/qr/AASKCYSGW5PNA1"><i class="bi bi-whatsapp h2 p-2 text-body-emphasis"></i></a>
      </div>
      <div>
        Muhammad Reyza Rohman - A11202516553 &copy; 2026
      </div>
    </footer>
    <!-- footer end -->

  <!-- scroll to top begin -->
    <button
      id="btnTop"
      type="button"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 align-items-center justify-content-center p-0"
      style="display: none; width: 48px; height: 48px; z-index: 1040"
      aria-label="Kembali ke atas"
    >
      <i class="bi bi-arrow-up"></i>
    </button>
    <!-- scroll to top end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script>
      // ===== 1. Tanggal dan jam =====
      const elDatetime = document.getElementById("datetime");

      function pad(n) {
        return String(n).padStart(2, "0");
      }

      function updateDateTime() {
        const now = new Date();
        const tanggal = `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()}`;
        const jam = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        elDatetime.textContent = `${tanggal} ${jam}`;
      }

      updateDateTime();
      setInterval(updateDateTime, 1000);

      // ===== 2. Scroll to top =====
      const btnTop = document.getElementById("btnTop");

      // Tombol muncul setelah halaman di-scroll lebih dari 200px
      window.addEventListener("scroll", function () {
        btnTop.style.display = window.scrollY > 200 ? "flex" : "none";
      });

      btnTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      // ===== 3. Theme switcher (Dark / Light) =====
      const btnDark = document.getElementById("btnDark");
      const btnLight = document.getElementById("btnLight");
      const navbar = document.querySelector("nav");
      // elemen ikon footer ikut berubah
      const textDarkEls = document.querySelectorAll(".text-dark");

      function applyTheme(mode) {
        const isDark = mode === "dark";

        // Bootstrap 5.3: data-bs-theme mengubah warna background & teks body, navbar, card
        document.documentElement.setAttribute("data-bs-theme", mode);
        navbar.setAttribute("data-bs-theme", mode);

        // Teks/ikon bawaan text-dark: terang saat Dark, gelap saat Light
        textDarkEls.forEach(function (el) {
          if (isDark) {
            el.classList.replace("text-dark", "text-light");
          } else {
            el.classList.replace("text-light", "text-dark");
          }
        });

        btnDark.setAttribute("aria-pressed", isDark);
        btnLight.setAttribute("aria-pressed", !isDark);

        try {
          localStorage.setItem("theme", mode);
        } catch (e) {}
      }

      btnDark.addEventListener("click", function () {
        applyTheme("dark");
      });
      btnLight.addEventListener("click", function () {
        applyTheme("light");
      });

      // Ingat pilihan terakhir (default: light)
      let savedTheme = "light";
      try {
        savedTheme = localStorage.getItem("theme") || "light";
      } catch (e) {}
      applyTheme(savedTheme);
    </script>
  </body>
</html>
