<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js"> <!--<![endif]-->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Undangan Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Undangan Digital" />
    <meta name="keywords" content="undangan, digital, pernikahan" />
    <meta name="author" content="Undangan Digital" />


    <!-- Facebook and Twitter integration -->
    <meta property="og:title" content="" />
    <meta property="og:image" content="" />
    <meta property="og:url" content="" />
    <meta property="og:site_name" content="" />
    <meta property="og:description" content="" />
    <meta name="twitter:title" content="" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:url" content="" />
    <meta name="twitter:card" content="" />

    <link href='https://fonts.googleapis.com/css?family=Work+Sans:400,300,600,400italic,700' rel='stylesheet'
        type='text/css'>
    <link href="https://fonts.googleapis.com/css?family=Sacramento" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <!-- Icomoon Icon Fonts-->
    <link rel="stylesheet" href="{{ asset('assets/css/icomoon.css') }}">
    <!-- Bootstrap  -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">

    <!-- Owl Carousel  -->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
    <!-- Theme style  -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Modernizr JS -->
    <script src="{{ asset('assets/js/modernizr-2.6.2.min.js') }}"></script>
    <!-- FOR IE9 below -->
    <!--[if lt IE 9]>
 <script src="js/respond.min.js"></script>
 <![endif]-->

</head>

<body>

    <div class="fh5co-loader"></div>

    <div id="page">
        <nav class="fh5co-nav" role="navigation">
            <div class="container">
                <div class="row">
                    <div class="col-xs-2">
                        <div id="fh5co-logo"><a href="index.html">Wedding<strong>.</strong></a></div>
                    </div>
                    <div class="col-xs-10 text-right menu-1">
                        <ul>
                            <ul>
                                <li class="active"><a href="#fh5co-header">Home</a></li>
                                <li><a href="#fh5co-couple">Mempelai</a></li>
                                <li><a href="#fh5co-couple-story">Our Story</a></li>
                                <li><a href="#fh5co-gallery">Gallery</a></li>
                                <li><a href="#fh5co-started">RSVP</a></li>
                            </ul>

                        </ul>
                    </div>
                </div>

            </div>
        </nav>

        <header id="fh5co-header" class="fh5co-cover" role="banner"
            style="background-image:url('{{ asset('assets/images/img_bg_2.jpg') }}');"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2 text-center">
                        <div class="display-t">
                            <div class="display-tc animate-box" data-animate-effect="fadeIn">

                                <!-- NAMA TAMU -->
                                <h3 style="color:white;">
                                    Kepada Yth.
                                </h3>

                                <h2 style="color:white; margin-bottom:20px;">
                                    {{ $nama }}
                                </h2>

                                <p style="color:white; margin-bottom:30px;">
                                    Mohon maaf apabila ada kesalahan penulisan nama dan gelar
                                </p>

                                <!-- NAMA MEMPELAI -->
                                <h1>Muhammad Ali &amp; Sinta</h1>

                                <h2>Menuju Hari Bahagia</h2>

                                <!-- BUTTON -->
                                <p>
                                    <a href="#fh5co-started" class="btn btn-default btn-sm">

                                        Konfirmasi Kehadiran

                                    </a>
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div id="fh5co-couple">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading animate-box">
                        <h2>Assalamu’alaikum Wr. Wb.</h2>

                        <h3>Minggu, 20 Desember 2026</h3>

                        <p>
                            Dengan memohon rahmat dan ridho Allah SWT,
                            kami mengundang Bapak/Ibu/Saudara/i
                            untuk hadir di acara pernikahan kami.
                        </p>
                    </div>
                </div>
                <div class="couple-wrap animate-box">

                    <div class="couple-half">
                        <div class="groom">
                            <img src="{{ asset('assets/images/groom.jpg') }}" alt="Mempelai Pria"
                                class="img-responsive">
                        </div>

                        <div class="desc-groom">
                            <h3>Muhammad Ali</h3>

                            <p>
                                Putra Pertama dari <br>
                                Bapak Ahmad Ali & Ibu Sulastri
                            </p>
                        </div>
                    </div>

                    <p class="heart text-center">
                        <i class="icon-heart2"></i>
                    </p>

                    <div class="couple-half">
                        <div class="bride">
                            <img src="{{ asset('assets/images/bride.jpg') }}" alt="Mempelai Wanita"
                                class="img-responsive">
                        </div>

                        <div class="desc-bride">
                            <h3>Sinta Maharani</h3>

                            <p>
                                Putri Kedua dari <br>
                                Bapak Rahmat Hidayat & Ibu Nur Aisyah
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div id="fh5co-event" class="fh5co-bg"
            style="background-image: url('{{ asset('assets/images/img_bg_3.jpg') }}');">

            <div class="overlay"></div>

            <div class="container">

                <!-- HEADING -->
                <div class="row">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading animate-box">

                        <span>Save The Date</span>
                        <h2>Detail Acara</h2>

                        <p style="color: #fff;">
                            Dengan segala kerendahan hati,
                            kami mengundang Bapak/Ibu/Saudara/i
                            untuk hadir di hari bahagia kami.
                        </p>

                    </div>
                </div>

                <!-- EVENT -->
                <div class="row">

                    <div class="display-t">
                        <div class="display-tc">

                            <div class="col-md-10 col-md-offset-1">

                                <!-- AKAD -->
                                <div class="col-md-6 col-sm-6 text-center">

                                    <div class="event-wrap animate-box">

                                        <h3>Akad Nikah</h3>

                                        <div class="event-col">
                                            <i class="icon-clock"></i>

                                            <span>08:00 WIB</span>
                                            <span>Selesai</span>
                                        </div>

                                        <div class="event-col">
                                            <i class="icon-calendar"></i>

                                            <span>Minggu</span>
                                            <span>20 Desember 2026</span>
                                        </div>

                                        <p>
                                            Gedung Serbaguna Permata<br>
                                            Jl. Raya Sukabumi No. 123<br>
                                            Jawa Barat
                                        </p>

                                    </div>

                                </div>

                                <!-- RESEPSI -->
                                <div class="col-md-6 col-sm-6 text-center">

                                    <div class="event-wrap animate-box">

                                        <h3>Resepsi</h3>

                                        <div class="event-col">
                                            <i class="icon-clock"></i>

                                            <span>11:00 WIB</span>
                                            <span>15:00 WIB</span>
                                        </div>

                                        <div class="event-col">
                                            <i class="icon-calendar"></i>

                                            <span>Minggu</span>
                                            <span>20 Desember 2026</span>
                                        </div>

                                        <p>
                                            Gedung Serbaguna Permata<br>
                                            Jl. Raya Sukabumi No. 123<br>
                                            Jawa Barat
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- BUTTON MAPS -->
        <div class="row" style="margin-top:100px;">

            <div class="col-md-8 col-md-offset-2">

                <div class="maps-wrapper">

                    <!-- MAP -->
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.1011029052693!2d107.09425807288868!3d-6.250407161195053!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698fcffa71cfd7%3A0x51fb7b30eb70c253!2sMaster%20kitchen27!5e0!3m2!1sid!2sid!4v1779275780501!5m2!1sid!2sid"
                        width="850" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>

                    <!-- BUTTON -->
                    <div class="maps-button-wrapper">

                        <a href="https://maps.app.goo.gl/xxxxxxxx" target="_blank" class="maps-button-custom">

                            <i class="fa-solid fa-map-location-dot"></i>

                            Buka di Maps

                        </a>

                    </div>

                </div>

            </div>

        </div>


        <div id="fh5co-couple-story">

            <div class="container">

                <!-- HEADING -->
                <div class="row">

                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading animate-box">

                        <span>Perjalanan Cinta Kami</span>

                        <h2>Our Love Story</h2>

                        <p>
                            Di antara tanda-tanda (kebesaran)-Nya ialah bahwa Dia menciptakan pasangan-pasangan untukmu
                            dari (jenis) dirimu sendiri agar kamu merasa tenteram kepadanya. Dia menjadikan di antaramu
                            rasa cinta dan kasih sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat
                            tanda-tanda (kebesaran Allah) bagi kaum yang berpikir.
                        </p>

                    </div>

                </div>

                <!-- TIMELINE -->
                <div class="row">

                    <div class="col-md-12 col-md-offset-0">

                        <ul class="timeline animate-box">

                            <!-- CERITA 1 -->
                            <li class="animate-box">

                                <div class="timeline-badge"
                                    style="background-image: url('{{ asset('assets/images/couple-1.jpg') }}');">
                                </div>

                                <div class="timeline-panel">

                                    <div class="timeline-heading">

                                        <h3 class="timeline-title">
                                            Pertama Bertemu
                                        </h3>

                                        <span class="date">
                                            Januari 2022
                                        </span>

                                    </div>

                                    <div class="timeline-body">

                                        <p>
                                            Tidak ada yang menyangka,
                                            pertemuan sederhana itu menjadi awal
                                            dari perjalanan cinta kami.
                                        </p>

                                    </div>

                                </div>

                            </li>

                            <!-- CERITA 2 -->
                            <li class="timeline-inverted animate-box">

                                <div class="timeline-badge"
                                    style="background-image:url('{{ asset('assets/images/couple-2.jpg') }}');">
                                </div>

                                <div class="timeline-panel">

                                    <div class="timeline-heading">

                                        <h3 class="timeline-title">
                                            Menjalin Hubungan
                                        </h3>

                                        <span class="date">
                                            Agustus 2022
                                        </span>

                                    </div>

                                    <div class="timeline-body">

                                        <p>
                                            Seiring berjalannya waktu,
                                            kami saling mengenal,
                                            memahami,
                                            dan tumbuh bersama.
                                        </p>

                                    </div>

                                </div>

                            </li>

                            <!-- CERITA 3 -->
                            <li class="animate-box">

                                <div class="timeline-badge"
                                    style="background-image:url('{{ asset('assets/images/couple-3.jpg') }}');">
                                </div>

                                <div class="timeline-panel">

                                    <div class="timeline-heading">

                                        <h3 class="timeline-title">
                                            Lamaran
                                        </h3>

                                        <span class="date">
                                            Februari 2026
                                        </span>

                                    </div>

                                    <div class="timeline-body">

                                        <p>
                                            Dengan restu kedua keluarga,
                                            kami memutuskan melangkah
                                            menuju ikatan suci pernikahan.
                                        </p>

                                    </div>

                                </div>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

        <div id="fh5co-gallery" class="fh5co-section-gray">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading animate-box">
                        <span>Our Memories</span>

                        <h2>Wedding Gallery</h2>

                        <p>
                            Beberapa momen indah yang menjadi bagian
                            dari perjalanan cinta kami.
                        </p>
                    </div>
                </div>
                <div class="row row-bottom-padded-md">
                    <div class="col-md-12">
                        <ul id="fh5co-gallery-list">

                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-1.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-1.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>14 Photos</span>
                                        <h2>Two Glas of Juice</h2>
                                    </div>
                                </a>
                            </li>
                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-2.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-2.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>30 Photos</span>
                                        <h2>Timer starts now!</h2>
                                    </div>
                                </a>
                            </li>


                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-3.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-3.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>90 Photos</span>
                                        <h2>Beautiful sunset</h2>
                                    </div>
                                </a>
                            </li>
                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-4.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-4.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>12 Photos</span>
                                        <h2>Company's Conference Room</h2>
                                    </div>
                                </a>
                            </li>

                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-5.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-5.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>50 Photos</span>
                                        <h2>Useful baskets</h2>
                                    </div>
                                </a>
                            </li>
                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-6.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-6.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>45 Photos</span>
                                        <h2>Skater man in the road</h2>
                                    </div>
                                </a>
                            </li>

                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-7.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-7.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>35 Photos</span>
                                        <h2>Two Glas of Juice</h2>
                                    </div>
                                </a>
                            </li>

                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-8.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-8.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>90 Photos</span>
                                        <h2>Timer starts now!</h2>
                                    </div>
                                </a>
                            </li>
                            <li class="one-third animate-box" data-animate-effect="fadeIn"
                                style="background-image: url('{{ asset('assets/images/gallery-9.jpg') }}'); ">
                                <a href="{{ asset('assets/images/gallery-9.jpg') }}" class="gallery-popup">
                                    <div class="case-studies-summary">
                                        <span>56 Photos</span>
                                        <h2>Beautiful sunset</h2>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="fh5co-testimonial">

            <div class="container">

                <!-- HEADING -->
                <div class="row">

                    <div class="row animate-box">

                        <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">

                            <span>Doa Restu Anda</span>
                            <h2>Ucapan & Doa</h2>

                            <p>
                                Merupakan suatu kehormatan bagi kami
                                apabila Bapak/Ibu/Saudara/i
                                berkenan memberikan doa restu.
                            </p>

                        </div>

                    </div>

                </div>

                <!-- SLIDER UCAPAN -->
                <div class="row">

                    <div class="col-md-12 animate-box">

                        <div class="wrap-testimony">

                            <div class="owl-carousel-fullwidth">

                                <!-- UCAPAN 1 -->
                                <div class="item">

                                    <div class="testimony-slide active text-center">

                                        <figure>
                                            <img src="{{ asset('assets/images/couple-1.jpg') }}" alt="user">
                                        </figure>

                                        <span>
                                            Andi Saputra
                                        </span>

                                        <blockquote>

                                            <p>
                                                "Selamat menempuh hidup baru,
                                                semoga menjadi keluarga yang
                                                sakinah, mawaddah, warahmah."
                                            </p>

                                        </blockquote>

                                    </div>

                                </div>

                                <!-- UCAPAN 2 -->
                                <div class="item">

                                    <div class="testimony-slide active text-center">

                                        <figure>
                                            <img src="{{ asset('assets/images/couple-2.jpg') }}" alt="user">
                                        </figure>

                                        <span>
                                            Rizky & Keluarga
                                        </span>

                                        <blockquote>

                                            <p>
                                                "Semoga pernikahan ini menjadi
                                                awal kebahagiaan yang abadi
                                                hingga akhir hayat."
                                            </p>

                                        </blockquote>

                                    </div>

                                </div>

                                <!-- UCAPAN 3 -->
                                <div class="item">

                                    <div class="testimony-slide active text-center">

                                        <figure>
                                            <img src="{{ asset('assets/images/couple-3.jpg') }}" alt="user">
                                        </figure>

                                        <span>
                                            Sinta Maharani
                                        </span>

                                        <blockquote>

                                            <p>
                                                "Happy wedding!
                                                Semoga selalu diberi kebahagiaan,
                                                kesehatan, dan cinta yang tak terhingga."
                                            </p>

                                        </blockquote>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div id="fh5co-started" class="fh5co-bg"
            style="background-image:url({{ asset('assets/images/img_bg_4.jpg') }});">

            <div class="overlay"></div>

            <div class="container">

                <!-- HEADING -->
                <div class="row animate-box">

                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">

                        <h2>Konfirmasi Kehadiran</h2>

                        <p>
                            Merupakan suatu kehormatan bagi kami
                            apabila Bapak/Ibu/Saudara/i
                            dapat hadir dan memberikan doa restu.
                        </p>

                    </div>

                </div>

                <!-- FORM RSVP -->
                <div class="row animate-box">

                    <div class="col-md-10 col-md-offset-1">

                        <form class="form-inline">

                            <!-- NAMA -->
                            <div class="col-md-4 col-sm-4">

                                <div class="form-group">

                                    <label for="name" class="sr-only">
                                        Nama
                                    </label>

                                    <input type="text" class="form-control" id="name"
                                        placeholder="Nama Anda">

                                </div>

                            </div>

                            <!-- JUMLAH TAMU -->
                            <div class="col-md-4 col-sm-4">

                                <div class="form-group">

                                    <label for="guest" class="sr-only">
                                        Jumlah Tamu
                                    </label>

                                    <input type="number" class="form-control" id="guest"
                                        placeholder="Jumlah Tamu">

                                </div>

                            </div>

                            <!-- BUTTON -->
                            <div class="col-md-4 col-sm-4">

                                <button type="submit" class="btn btn-default btn-block">

                                    Kirim Konfirmasi

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <div id="fh5co-gift" class="fh5co-section-gray">

            <div class="container">

                <!-- HEADING -->
                <div class="row animate-box">

                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">

                        <span>Wedding Gift</span>

                        <h2>Amplop Digital</h2>

                        <p>
                            Doa restu Anda sangat berarti bagi kami.
                            Namun jika ingin memberikan tanda kasih,
                            dapat melalui fitur di bawah ini.
                        </p>

                    </div>

                </div>

                <!-- CARD -->
                <div class="row">

                    <!-- BCA -->
                    <div class="col-md-6 animate-box">

                        <div class="gift-card">

                            <img src="{{ asset('assets/images/bca.png') }}" alt="BCA" class="bank-logo">

                            <h3>Bank BCA</h3>

                            <h2 id="rekening-bca">
                                1234567890
                            </h2>

                            <p>a.n Muhammad Ali</p>

                            <button class="btn btn-default" onclick="copyRekening('1234567890')">

                                Salin Rekening

                            </button>

                        </div>

                    </div>

                    <!-- DANA -->
                    <div class="col-md-6 animate-box">

                        <div class="gift-card">

                            <img src="{{ asset('assets/images/dana.png') }}" alt="DANA" class="bank-logo">

                            <h3>DANA</h3>

                            <h2 id="rekening-dana">
                                081234567890
                            </h2>

                            <p>a.n Muhammad Ali</p>

                            <button class="btn btn-default" onclick="copyRekening('081234567890')">

                                Salin Nomor

                            </button>

                        </div>

                    </div>

                </div>


                <!-- QRIS -->
                <div class="row">

                    <div class="col-md-4 col-md-offset-4 animate-box">

                        <div class="gift-card text-center">

                            <img src="{{ asset('assets/images/qris.png') }}" alt="QRIS"
                                class="img-responsive center-block"
                                style="max-width:220px; margin-bottom:20px; border-radius:15px;">

                            <h3>QRIS Payment</h3>

                            <p>
                                Scan QRIS untuk memberikan
                                hadiah secara cashless.
                            </p>

                            <button class="btn btn-default" onclick="openQris()">

                                Perbesar QRIS

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <footer id="fh5co-footer" role="contentinfo">
            <div class="container">

                <div class="row copyright">

                    <div class="col-md-12 text-center">

                        <h2 style="font-family: 'Sacramento', cursive; font-size:40px;">
                            Muhammad Ali & Sinta
                        </h2>

                        <p>
                            Terima kasih atas doa dan restu yang diberikan.
                        </p>

                        <p>
                            Merupakan suatu kehormatan dan kebahagiaan bagi kami
                            apabila Bapak/Ibu/Saudara/i berkenan hadir
                            di hari bahagia kami.
                        </p>

                        <br>

                        <p>
                            © 2026 Wedding Invitation
                        </p>

                        <p>
                            Made with ❤️ by Muhammad Ali
                        </p>

                    </div>

                </div>

            </div>
        </footer>

    </div>

    <div class="gototop js-top">
        <a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
    </div>

    <!-- jQuery -->
    <script src=" {{ asset('assets/js/jquery.min.js') }}"></script>
    <!-- jQuery Easing -->
    <script src=" {{ asset('assets/js/jquery.easing.1.3.js') }}"></script>
    <!-- Bootstrap -->
    <script src=" {{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Waypoints -->
    <script src=" {{ asset('assets/js/jquery.waypoints.min.js') }}"></script>
    <!-- Carousel -->
    <script src=" {{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <!-- countTo -->
    <script src=" {{ asset('assets/js/jquery.countTo.js') }}"></script>

    <!-- Stellar -->
    <script src=" {{ asset('assets/js/jquery.stellar.min.js') }}"></script>
    <!-- Magnific Popup -->
    <script src=" {{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src=" {{ asset('assets/js/magnific-popup-options.js') }}"></script>

    <!-- // <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/0.0.1/prism.min.js"></script> -->
    <script src=" {{ asset('assets/js/simplyCountdown.js') }}"></script>
    <!-- Main -->
    <script src=" {{ asset('assets/js/main.js') }}"></script>

    <script>
        var d = new Date(new Date().getTime() + 200 * 120 * 120 * 2000);

        // default example
        simplyCountdown('.simply-countdown-one', {
            year: d.getFullYear(),
            month: d.getMonth() + 1,
            day: d.getDate()
        });

        //jQuery example
        $('#simply-countdown-losange').simplyCountdown({
            year: d.getFullYear(),
            month: d.getMonth() + 1,
            day: d.getDate(),
            enableUtc: false
        });
    </script>


    <script>
        $(document).ready(function() {

            $('.gallery-popup').magnificPopup({
                type: 'image',

                gallery: {
                    enabled: true
                }

            });

        });
    </script>


    <script>
        function openQris() {

            $.magnificPopup.open({
                items: {
                    src: '{{ asset('assets/images/qris.png') }}'
                },
                type: 'image'
            });

        }
    </script>

    <script>
        function copyRekening(rekening) {
            navigator.clipboard.writeText(rekening).then(function() {
                alert('Nomor rekening berhasil disalin: ' + rekening);
            }, function(err) {
                alert('Gagal menyalin nomor rekening: ', err);
            });
        }
    </script>

</body>

</html>
