<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Tesla | Admin</title>
    <link rel="icon" href="img/tesla logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <!-- jQuery (untuk fitur pencarian AJAX) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  </head>
  <body class="min-vh-100 d-flex flex-column">
    <!-- nav begin -->
    <nav class="navbar navbar-expand-sm bg-black sticky-top" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand fw-bold" target="_blank" href=".">Tesla Electric</a>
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
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="admin.php?page=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-body-emphasis" href="admin.php?page=article">Article</a>
            </li>
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle text-danger fw-bold"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <?= htmlspecialchars($_SESSION['username']) ?>
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- content begin -->
    <section id="content" class="p-5 flex-grow-1">
      <div class="container">
        <?php
        //halaman yang boleh dibuka lewat parameter page (daftar putih)
        $halaman_valid = ["dashboard", "article"];

        if (isset($_GET['page']) && in_array($_GET['page'], $halaman_valid)) {
            $page = $_GET['page'];
        } else {
            $page = "dashboard";
        }

        echo '<h4 class="lead display-6 pb-2 border-bottom border-danger-subtle">' . ucfirst($page) . '</h4>';
        include($page . ".php");
        ?>
      </div>
    </section>
    <!-- content end -->

    <!-- footer begin -->
    <footer class="text-center p-3 bg-black text-white">
      <div>
        <a href="https://www.instagram.com/ryza.rh?srtk=bzY5NnNuNGdoaTF3"><i class="bi bi-instagram h2 p-2 text-white"></i></a>
        <a href="https://x.com/Tesla?s=20"><i class="bi bi-twitter h2 p-2 text-white"></i></a>
        <a href="https://wa.me/qr/AASKCYSGW5PNA1"><i class="bi bi-whatsapp h2 p-2 text-white"></i></a>
      </div>
      <div>Muhammad Reyza Rohman - A11202516553 &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script>
      // Ikuti tema (Dark/Light) yang dipilih di halaman utama
      try {
        document.documentElement.setAttribute("data-bs-theme", localStorage.getItem("theme") || "light");
      } catch (e) {}
    </script>
  </body>
</html>
