<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Beasiswa PPA</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Favicons -->
    <link href="assets/img/dikti.png" rel="icon">
    <link href="assets/img/dikti.png" rel="apple-touch-icon">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>

<body class="antialiased">
    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top ">
        <div class="container d-flex align-items-center">

            <h1 class="logo me-auto"><a href="index.html">Beasiswa PPA</a></h1>

            <nav id="navbar" class="navbar">
                <ul>
                    <li><a class="nav-link scrollto active" href="#hero">Beranda</a></li>
                    <li><a class="nav-link scrollto" href="#about">Tentang</a></li>

                    {{-- <li><a class="getstarted scrollto" href="{{ route('register') }}">Register</a></li> --}}
                    <li><a class="getstarted scrollto" href="{{ route('login') }}">Masuk</a></li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header>
    <!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <section id="hero" class="d-flex align-items-center">

        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column justify-content-center pt-4 pt-lg-0 order-2 order-lg-1"
                    data-aos="fade-up" data-aos-delay="200">
                    <h1>SISTEM PENDUKUNG KEPUTUSAN</h1>
                    <h2>Metode Rank Order Centroid dan Multi-Attribute Utility Theory</h2>
                    <div class="d-flex justify-content-center justify-content-lg-start">
                        <a href="{{ route('dashboard') }}" class="btn-get-started scrollto">Mulai</a>

                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="200">
                    <img src="{{ asset('assets/img/hero-img.png') }}" class="img-fluid animated" alt="">
                </div>
            </div>
        </div>

    </section>
    <!-- End Hero -->

    <!-- ======= About Us Section ======= -->
    <section id="about" class="about">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Tentang Kami</h2>
            </div>

            <div class="row content">
                <div class="col-lg-6">
                    <p>
                        ROC adalah metode yang berfokus pada prioritas kriteria pertama, yang merupakan kriteria utama.
                        Pada metode
                        ini, kriteria dibobotkan sesuai dengan kepentingannya dengan memberikan bobot pada setiap
                        kriteria menurut
                        peringkat berdasarkan evaluasi prioritas. Dalam hal ini, kriteria ke satu lebih penting dari
                        kriteria ke
                        dua, kriteria ke dua lebih penting dari kriteria ke tiga, dan seterusnya sampai kriteria ke n.
                        <br><br>
                        Sedangkan MAUT adalah metode yang digunakan untuk membuat perbandingan kuantitatif ketika
                        menggabungkan
                        perkiraan biaya, dan risiko. Kriteria yang termasuk dalam alternatif dapat membantu memecahkan
                        masalah, dan
                        untuk menemukan alternatif yang diinginkan seseorang, nilai keunggulan yang telah ditentukan
                        dapat dikalikan
                        bersama. Metode MAUT menggunakan nilai dalam rentang 0-1 menggantikan beberapa kepentingan,
                        dengan nol
                        menjadi pilihan terburuk dan satu menjadi pilihan terbaik.
                    </p>

                </div>
                <div class="col-lg-6 pt-4 pt-lg-0">
                    <p>
                        Langkah-langkah dari Metode ROC dan MAUT adalah:
                    </p>
                    <ul>
                        <li><i class="ri-check-double-line"></i> Menentukan kriteria-kriteria yang akan dijadikan acuan.
                            dalam
                            pengambilan keputusan.
                        </li>
                        <li><i class="ri-check-double-line"></i> Menentukan nilai bobot dari tiap kriteria tersebut.
                        </li>
                        <li><i class="ri-check-double-line"></i> Membuat matriks keputusan.</li>
                        <li><i class="ri-check-double-line"></i> Membuat Nilai Utilitas Marjinal</li>
                        <li><i class="ri-check-double-line"></i> Membuat Nilai Utilitas Akhir</li>
                    </ul>
                    {{-- <a href="#" class="btn-learn-more">Learn More</a> --}}
                </div>
            </div>

        </div>
    </section>
    <!-- End About Us Section -->

    <!-- ======= Services Section ======= -->
    <section id="services" class="services section-bg">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Layanan</h2>
                <p>Selamat datang di bagian "Layanan" kami! Kami dengan bangga menyajikan beragam layanan berkualitas
                    tinggi
                    untuk memenuhi kebutuhan Anda. Berikut adalah beberapa layanan yang kami tawarkan.</p>
            </div>

            <div class="row">
                <div class="col-xl-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-box">
                        <div class="icon"><i class="bx bx-money"></i></div>
                        <h4><a href="">Bantuan Keuangan</a></h4>
                        <p>Beasiswa PPA memberikan bantuan keuangan kepada penerima beasiswa untuk membantu dalam biaya
                            pendidikan,
                            seperti biaya kuliah, buku, alat tulis, dan kebutuhan pendidikan lainnya.</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-md-0" data-aos="zoom-in"
                    data-aos-delay="200">
                    <div class="icon-box">
                        <div class="icon"><i class="bx bx-book"></i></div>
                        <h4><a href="">Pembinaan Akademik</a></h4>
                        <p>Program ini dapat menyediakan pembinaan akademik kepada penerima beasiswa, seperti bimbingan
                            studi,
                            mentoring, dan tutor untuk membantu meningkatkan prestasi akademik.</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-xl-0" data-aos="zoom-in"
                    data-aos-delay="300">
                    <div class="icon-box">
                        <div class="icon"><i class="bx bx-network-chart"></i></div>
                        <h4><a href="">Jaringan dan Kegiatan Komunitas</a></h4>
                        <p>Program ini dapat memfasilitasi pembentukan jaringan dan kegiatan komunitas antara penerima
                            beasiswa. Hal
                            ini bertujuan untuk memperluas jaringan sosial, memfasilitasi kolaborasi, dan menciptakan
                            lingkungan
                            pendukung untuk pertumbuhan pribadi dan akademik.</p>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4 mt-xl-0" data-aos="zoom-in"
                    data-aos-delay="400">
                    <div class="icon-box">
                        <div class="icon"><i class="bx bx-medal"></i></div>
                        <h4><a href="">Program Peningkatan Prestasi</a></h4>
                        <p>Beasiswa PPA sering kali mengadakan program-program peningkatan prestasi, seperti kompetisi,
                            proyek
                            riset, dan kegiatan akademik lainnya, untuk mendorong penerima beasiswa untuk mencapai
                            prestasi yang lebih
                            tinggi.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Services Section -->

    <!-- ======= Footer ======= -->
    <footer id="footer">

        <div class="footer-top">
            <div class="container">
                <div class="row">

                    <div class="col-lg-3 col-md-6 footer-contact">
                        <h3>Beasiswa PPA</h3>
                        <p>
                            Jl. Ketintang, Ketintang, <br>
                            Kec. Gayungan, Kota Surabaya,<br>
                            Jawa Timur, Indonesia
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Tautan Bermanfaat</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="">Beranda</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="">Tentang Kami</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="">Layanan</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Layanan Kami</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="">Bantuan Keuangan</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="">Pembinaan Akademik</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="">Jaringan dan Kegiatan
                                    Komunitas</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="">Program Peningkatan Prestasi</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Media Sosial Kami</h4>
                        <p>Bergabung dengan sosial media kita</p>
                        <div class="social-links mt-3">
                            <a href="" class="twitter"><i class="bx bxl-twitter"></i></a>
                            <a href="" class="facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="" class="instagram"><i class="bx bxl-instagram"></i></a>
                            <a href="" class="google-plus"><i class="bx bxl-skype"></i></a>
                            <a href="" class="linkedin"><i class="bx bxl-linkedin"></i></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="container footer-bottom clearfix">
            <div class="copyright">
                &copy; Copyright <strong><span>Beasiswa PPA</span></strong>. All Rights Reserved
            </div>
            <div class="credits">
                Designed by Skripsi 2023</a>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <main id="main">

    </main>

    <div id="preloader"></div>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
</body>

</html>
