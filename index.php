<?php
// index.php
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Landing Page</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
          href="assets/css/style.css">

</head>
<body>

<!-- HERO -->
<section class="hero">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">

        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="#">

                <img src="assets/images/logo.jpg"
                     alt="Logo"
                     class="logo-img">

            </a>

            <!-- TOGGLE -->
            <button class="navbar-toggler bg-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse justify-content-end"
                 id="navbarNav">

                <ul class="navbar-nav">

                    <li class="nav-item">

                        <a class="nav-link active"
                           href="#">

                            Home

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="#about">

                            About Us

                        </a>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- HERO CONTENT -->
    <div class="hero-content">

        <h1>
            WELCOME TO ASYER MUSIC COURSE
        </h1>

        <!-- BUTTON LOGIN -->
        <a href="auth/login.php"
           class="btn-custom">

            LOGIN

        </a>

    </div>

</section>

<!-- ABOUT -->
<section id="about" class="about-section">

    <div class="container">

        <div class="row align-items-center">

            <!-- IMAGE -->
            <div class="col-md-6 mb-4">

                <img src="assets/images/logo.jpg"
                     alt="About"
                     class="img-fluid about-img">

            </div>

            <!-- TEXT -->
            <div class="col-md-6">

                <h2>About Our Company</h2>

                <p>
                    Asyer Music Course adalah suatu lembaga pelatihan musik yang berdiri sejak 27 juni 2019, 
                    kami membuka kelas seperti : Vokal, Piano, Gitar, Bass, Drum, Biola, Saxophone, Flute 
                    dengan genre Klasik dan Pop. 
                </p>

                <p>
                    Kelas bersifat privat (one on one) baik di lembaga maupun ke rumah murid.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>