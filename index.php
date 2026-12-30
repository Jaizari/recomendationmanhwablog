<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Zan's Manhwa Recomedation Blog</title>
    <link rel="icon" href="img/LogoVentzno.png" />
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
    <style>

      [data-bs-theme="dark"] #aboutme {
        background-color: var(--bs-info-bg-subtle) !important;
      }
      [data-bs-theme="dark"] #aboutme img {
        border-color: var(--bs-body-color) !important;
      }
    </style>
  </head>
  <body>
        <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
        ></script>

        <!-- nav begin -->
        <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
            <div class="container">
                <a class="navbar-brand" href="#">Zan's Manhwa Recomendation Blog</a>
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
                                <a class="nav-link" href="#aboutme">About Me</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="login.php" target="_blank">Login</a>
                            </li>
                            <!-- theme switcher begin -->
                            <li class="nav-item d-flex align-items-center gap-2 ms-lg-2 py-2 py-lg-0">
                                <button id="btnDark" type="button" class="btn btn-dark btn-sm" title="Tema Gelap">
                                    <i class="bi bi-moon-stars-fill"></i> 
                                <button id="btnLight" type="button" class="btn btn-danger btn-sm" title="Tema Terang">
                                    <i class="bi bi-brightness-high-fill"></i> 
                                </button>
                            </li>
                            <!-- theme switcher end -->
                    </ul>
                </div>
            </div>
        </nav>
        <!-- nav end -->
         
        <!-- hero begin -->
        <section id="hero" class="text-center p-5 bg-info-subtle text-sm-start" >
            <div class="container">
                <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                    <img src="img/kimgongja.jpg" class="img-fluid" width="300" />
                    <div>
                        <h1 class="fw-bold display-4">
                            Discover, Read, Repeat
                        </h1>
                        <h4 class="lead display-6">
                            Giving you some manhwa recommendations to keep you entertained in your free time
                        </h4>
                        <span id="tanggal"></span>
                        <span id="jam"></span>
                    </div>
                </div>
            </div>
        </section>
        <!-- hero end -->

        <!-- article begin -->
        <section id="article" class="text-center p-5">
            <div class="container">
                <h1 class="fw-bold display-4 pb-3">
                    Article
                </h1>
                <div>
                    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                        <?php
                            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                            $hasil = $conn->query($sql); 

                            while($row = $hasil->fetch_assoc())
                            {
                
                        ?>
                                <!-- col begin -->
                                <div class="col">
                                    <div class="card h-100">
                                        <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= $row['judul']?></h5>
                                            <p class="card-text">
                                                <?= $row['isi']?>
                                            </p>
                                        </div>
                                        <div class="card-footer">
                                            <small class="text-body-secondary">
                                                <?= $row['tanggal']?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <!-- col end -->
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
        </section>
        <!-- article end -->
         
        <!-- gallery begin -->
        <section id="gallery" class="text-center p-5 bg-info-subtle" >
            <div class="container">
                <h1 class="fw-bold display-4 pb-3">
                    Gallery
                </h1>
                <div id="carouselExample" class="carousel slide col-12 col-md-8 col-lg-6 mx-auto">
                    <div class="carousel-inner">
                        <?php
                            $sql = "SELECT * FROM gallery ORDER BY id";
                            $hasil = $conn->query($sql);
                            $aktif = "active";

                            while($row = $hasil->fetch_assoc())
                            {
                        ?>
                                <div class="carousel-item <?= $aktif ?>">
                                    <img src="img/<?= $row['gambar']?>" class="d-block w-100" alt="...">
                                </div>
                        <?php
                                $aktif = "";
                            }
                        ?>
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
                <h1 class="fw-bold display-4 pb-3">
                    Schedule Rilis Chapter Terbaru
                </h1>
                <div>
                    <div class="row g-4 justify-content-center">
                        <div class="col-6 col-sm-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-danger fw-bold">Senin</h5>
                                    <p class="card-text">
                                        Omniscient Reader Viewpoint
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-danger fw-bold">Selasa</h5>
                                    <p class="card-text">
                                        Myst Might Mayhem
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-danger fw-bold">Rabu</h5>
                                    <p class="card-text">
                                        Return of The Mount Hua Sect
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-8">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-danger fw-bold">Kamis & Jumat</h5>
                                    <p class="card-text">The Greatest Estate Developer</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-danger fw-bold">Sabtu</h5>
                                    <p class="card-text">Eternally Regressed Knight</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- schedule end -->

        <!-- about me begin -->
        <section id="aboutme" class="text-center p-5 bg-info">
            <div class="container">
                <h1 class="fw-bold display-4 pb-3">
                    About Me
                </h1>
                <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4">
                    <img src="img/LogoVentzno.png" alt="Foto profil" class="rounded-circle border border-4 border-white shadow flex-shrink-0" width="200" height="200" style="object-fit: cover;" />
                    <div class="text-sm-start">
                        <h4 class="fw-bold ">Zan Ventzno</h4>
                        <p class="mb-2">I’m a manhwa reader who started reading 7 years ago. I’ll be using this website to share some manhwa titles with you to help pass the time.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- about me end -->

        <!-- footer begin -->
        <footer class="text-center p-5">
            <div>
                <a href="https://www.instagram.com/ventznostore/" target="_blank"><i class="bi bi-instagram h2 p-2 text-body"></i></a>
                <a href="#"><i class="bi bi-tiktok h2 p-2 text-body"></i></a>
                <a href="https://x.com/JaaZaaRii" target="_blank"><i class="bi bi-twitter-x h2 p-2 text-body"></i></a>                
                <a href="#"><i class="bi bi-whatsapp h2 p-2 text-body"></i></a>
            </div>
            <div>
                Ventzno &copy; 2026
            </div>
        </footer>
        <!-- footer end -->

        <!-- Tombol Back to Top Begin -->
        <button
        id="backToTop"
        class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3"
        >
        <i class="bi bi-arrow-up" title="Back to Top"></i>
        </button>
        <!-- Tombol Back to Top End -->

        <script type="text/javascript">
            function tampilWaktu() {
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

            setInterval(tampilWaktu, 1000);
            
            
        </script>

        <script type="text/javascript">
            const btnDark = document.getElementById("btnDark");
            const btnLight = document.getElementById("btnLight");

            function setTheme(tema) {
                document.documentElement.setAttribute("data-bs-theme", tema);

                btnDark.classList.toggle("active", tema === "dark");
                btnLight.classList.toggle("active", tema === "light");

                try { localStorage.setItem("tema", tema); } catch (e) {}
            }

            btnDark.addEventListener("click", function () { setTheme("dark"); });
            btnLight.addEventListener("click", function () { setTheme("light"); });

            let temaTersimpan = "light";
            try { temaTersimpan = localStorage.getItem("tema") || "light"; } catch (e) {}
            setTheme(temaTersimpan);
        </script>

        <script type="text/javascript"> 
            const backToTop = document.getElementById("backToTop");

            window.addEventListener("scroll", function () 
            {
                if (window.scrollY > 300) 
                {
                    backToTop.classList.remove("d-none");
                    backToTop.classList.add("d-block");
                } 
                else 
                {
                backToTop.classList.remove("d-block");
                backToTop.classList.add("d-none");
                }
            });

            backToTop.addEventListener("click", function () 
            {
                window.scrollTo({ top: 0, behavior: "smooth" });
            });
</script>
    </body>
</html>