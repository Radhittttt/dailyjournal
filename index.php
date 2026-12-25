<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Jurnal Radhit</title>
    <link rel="icon" href="img/logo (1).png"/>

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
  </head>

  <body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">Jurnal Harian Radhit</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about-me">About Me</a>
            </li>
           <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
          </li>
            <li class="nav-item">
              <button class="btn btn-dark" onclick="dark()">
                <i class="bi bi-moon-stars-fill"></i>
              </button>
              <button class="btn btn-danger" onclick="light()">
                <i class="bi bi-sun-fill"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-secondary text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/foto.jpeg" class="img-fluid" width="300" alt="Foto saya" />
          <div>
            <h1>Welcome to my journal</h1>
            <h4>Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali</h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">

      	<?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
 
        ?>

      <!-- col begin -->
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- col end --> 
        <?php
        }
        ?>

      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-secondary text-sm-start">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Galeri</h1>

        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">

            <div class="carousel-item active">
              <img src="img/foto.jpeg" class="d-block w-100" alt="Foto galeri 1">
            </div>

            <div class="carousel-item">
              <img src="img/kluarga.jpeg" class="d-block w-100" alt="Foto galeri 2">
            </div>

            <div class="carousel-item">
              <img src="img/girl.jpeg" class="d-block w-100" alt="Foto galeri 3">
            </div>

          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>

          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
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
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>

        <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">

          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Senin</h5>
                <p class="card-text">
                  Pada pagi hari saya mengikuti perkuliahan sampai dengan jam 15.50.
                  Lalu saya kelas online pada jam 16.20-18.00 setelah itu saya bersiap siap.
                  Setelah itu saya berangkat bekerja sampai jam 24.00.
                </p>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Selasa</h5>
                <p class="card-text">
                  Di pagi hari saya mengikuti kelas sampai dengan jam 14.00,
                  lalu saya sampai rumah beristirahat sebentar lalu saya jam 18.00 berangkat kerja.
                </p>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Rabu</h5>
                <p class="card-text">
                  Hari Rabu saya kuliah sampai jam 15.00 lalu setelah saya pulang saya berolahraga sebentar,
                  lalu setelah itu pulang bersih bersih dan juga berangkat kerja pada jam 18.00.
                </p>
              </div>
            </div>
          </div>

          <div class="col col-sm-8">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Kamis-Jumat</h5>
                <p class="card-text">
                  Mengikuti perkuliahan sampai jam 12.00 lalu saya pulang dan beristirahat dan di setiap hari kamis saya abis maghrib ada pengajian rutin di rumah,
                  Lalu saya jam 18.00 berangkat bekerja sampai jam 12.00 dan pulang untuk beristirahat.
                </p>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Sabtu</h5>
                <p class="card-text">
                  Berkumpul bersama keluarga pada siang hari,
                  Lalu malam hari saya pun juga masih bekerja juga, saya libur hanya hari minggu.
                  Dan di hari minggu saya main dengan pasangan saya.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- about me begin -->
    <section id="about-me" class="text-center p-5 bg-secondary text-sm-start">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-center">About Me</h1>

        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4">

          <div class="text-center">
            <img src="img/foto.jpeg"
                 class="rounded-circle img-fluid"
                 width="180"
                 height="180"
                 style="width: 180px; height: 180px; object-fit: cover;"
                 alt="Foto profil Radhit">
          </div>

          <div style="max-width: 750px;">
            <h4 class="fw-bold">Radhitya Al-Quds Prasetyo</h4>

            <p>
              Halo, nama saya Radhitya Al-Quds Prasetyo.
              Saya merupakan mahasiswa Universitas Dian Nuswantoro
              Semarang, Fakultas Ilmu Komputer.
            </p>

            <p>
              Saya berkuliah dan juga mempunyai bisnis kopi dengan teman teman saya.
              Saya bekerja pada malam hari, namun saya tetap berkuliah pada pagi harinya.
            </p>

            <p>
              Di saat saya ada waktu kosong saya olahraga nge gym.
              Dan jika ada waktu kosong saya juga mnyelesaikan tugas tugas harian saya. 
            </p>
          </div>

        </div>
      </div>
    </section>
    <!-- about me end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
      </div>

      <div>
        Radhitya Al-Quds Prasetyo &copy; 2026
      </div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <script type="text/javascript">
      function tampilwaktu(){
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;
  
        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }

      setInterval(tampilwaktu,1000);
    </script>

    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0,behavior: "smooth"});
      });
    </script>

    <script type="text/javascript">
      function dark() {
        document.body.style.backgroundColor = "#212529";
        document.body.style.color = "white";

        document.querySelectorAll("section").forEach(function(item) {
          item.style.backgroundColor = "#212529";
          item.style.color = "white";
        });

        document.querySelectorAll(".card").forEach(function(item) {
          item.style.backgroundColor = "#343a40";
          item.style.color = "white";
        });

        document.querySelectorAll(".card-footer").forEach(function(item) {
          item.style.backgroundColor = "#343a40";
        });

        document.querySelector("footer").style.backgroundColor = "#212529";
        document.querySelector("footer").style.color = "white";
      }

      function light() {
        document.body.style.backgroundColor = "white";
        document.body.style.color = "#212529";

        document.querySelectorAll("section").forEach(function(item) {
          item.style.backgroundColor = "";
          item.style.color = "";
        });

        document.querySelectorAll(".card").forEach(function(item) {
          item.style.backgroundColor = "";
          item.style.color = "";
        });

        document.querySelectorAll(".card-footer").forEach(function(item) {
          item.style.backgroundColor = "";
        });

        document.querySelector("footer").style.backgroundColor = "";
        document.querySelector("footer").style.color = "";
      }
    </script>

  </body>
</html>
