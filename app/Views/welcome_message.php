<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SDN 2 Tulang Bawang Udik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    body {
  background-color: #fdfce7;
}

.navbar-custom {
  background-color: #0e4839;
}
.navbar-brand img {
  height: 30px;
  margin-right: 10px;
}
.nav-link {
  color: white !important;
  font-weight: bold;
}
.btn-custom {
  margin-left: 10px;
  font-weight: bold;
  color: rgb(18, 18, 18);
}
.carousel-caption {
  background-color: rgba(0, 0, 0, 0.5);
  padding: 10px;
}
.footer-custom {
  background-color: #0e4839;
  color: white;
}
.konten {
  background-color: #fdfce7;
}
.h {
  color: #0e4839;
}

iframe {
  width: 600px;
  height: 300px;
}
.card-hover {
      transition: transform 0.3s, box-shadow 0.3s;
    }

.card-hover:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      z-index: 1;
    }

@media (max-width: 768px) {
  .carousel-caption h5 {
    font-size: 1rem;
  }
  iframe {
    width: 360px;
    height: 200px;
  }
}

  </style>
</head>
<body>

  <nav class="navbar navbar-dark navbar-expand-lg navbar-custom sticky-top" data-aos="fade-down">
    <div class="container-fluid">
      <a class="navbar-brand text-white d-flex align-items-center fw-bold " href="#">
       <img src="<?= base_url('img/logo.png') ?>" class="w-50"> SDN 21 TULANG BAWANG UDIK
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tantang</a></li>
          <li class="nav-item"><a class="nav-link" href="#momen">Momen</a></li>
          <li class="nav-item"><a class="nav-link" href="#alamat">Kontak</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('user/siswa') ?>">Data Siswa</a></li>
        </ul>
        <div class="d-flex">
          <?php if (logged_in()) : ?>
          <a class="btn btn-danger text-light btn-sm btn-custom" href="<?= base_url('logout') ?>">LOGOUT</a>
          <?php else : ?>
            <a class="btn btn-warning btn-sm btn-custom" href="login">MASUK</a>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <div id="carouselSekolah" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="<?= base_url('img/sdtubau.jpg') ?>" class="d-block w-100" alt="Event Sekolah 1">
        <div class="carousel-caption d-none d-md-block fs-1">
          <h5>Selamat datang di SDN 2 Tulang Bawang Udik</h5>
        </div>
      </div>
      <div class="carousel-item">
        <img src="<?= base_url('img/pengajar.jpg') ?>" class="d-block w-100" alt="Event Sekolah 2">
        <div class="carousel-caption d-none d-md-block fs-1">
          <h5>Tenaga pengajar yang bagus</h5>
        </div>
      </div>
      <div class="carousel-item">
        <img src="<?= base_url('img/siswa.jpg') ?>" class="d-block w-100" alt="Event Sekolah 2">
        <div class="carousel-caption d-none d-md-block fs-1">
          <h5>Siswa yang aktif</h5>
        </div>
      </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselSekolah" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselSekolah" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

<h2 class="fw-bold h text-center mt-5 mb-2" id="tentang" data-aos="zoom-in">Tentang </h2>
  <div class="container py-5" data-aos="fade-left">
    <div class="row align-items-start">
      <div class="col-lg-6 mb-4">
        <div class="ratio ratio-16x9">
          <img src="<?= base_url('img/sdtubau.jpg') ?>" alt="">
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <h5 class="fw-bold mb-3">SDN 21 Tulang Bawang Udik</h5>
        <p>SDN 21 TULANG BAWANG UDIK merupakan salah satu sekolah jenjang SD berstatus Negeri yang berada di wilayah Kec.
           Tulang Bawang Udik, Kab. Tulang Bawang Barat, Lampung. SDN 21 TULANG BAWANG UDIK didirikan pada tanggal 11 Desember
            1980 dengan Nomor SK Pendirian 03/SE/1980 yang berada dalam naungan Kementerian Pendidikan dan Kebudayaan. Kepala
             Sekolah SDN 21 TULANG BAWANG UDIK saat ini adalah Nispa Syuri,s. Pd. I. Operator yang bertanggung jawab adalah 
             Denti Ulandari,s. Pd.</p>
        <p>Melaksanakan proses belajar mengajar dan bimbingan belajar secara efektif. <br>Memberi motivasi dan membantu setiap siswa untuk mengenali potensi dirinya  sehingga dapat berkembang secara optimal.
      Menumbuhkan penghayatan dan pengalaman agama, pancasila dan budaya bangsa, sehingga tercermin dalam perilaku dan kepribadian siswa. <br>
    Membekali kemampuan siswa guna melanjutkan pendidikanya ke jenjang yang lebih atau ke masyarakat.  </p>
      </div>
    </div>
  </div>

  <h2 class="fw-bold h text-center mt-5 mb-2" id="momen" data-aos="zoom-in">Moment </h2>
<div class="container py-5">
  <div class="row g-4">
    
    <div class="col-12 col-md-4" data-aos="zoom-in" >
      <div class="card card-hover h-100 flex-row flex-md-column">
        <img src="<?= base_url('img/siswa.jpg') ?>" class="card-img-top w-100 h-100 w-md-100" alt="Gambar 1">
      </div>
    </div>

    <div class="col-12 col-md-4" data-aos="zoom-in" >
      <div class="card card-hover h-100 flex-row flex-md-column">
        <img src="<?= base_url('img/pengajar.jpg') ?>" class="card-img-top w-100 h-100 w-md-100" alt="Gambar 1">
      </div>
    </div>

    <div class="col-12 col-md-4" data-aos="zoom-in">
      <div class="card card-hover h-100 flex-row flex-md-column">
        <img src="<?= base_url('img/sdtubau.jpg') ?>" class="card-img-top w-100 h-100 w-md-100" alt="Gambar 1">
      </div>
    </div>

    <div class="col-12 col-md-4" data-aos="zoom-in" >
      <div class="card card-hover h-100 flex-row flex-md-column">
        <img src="<?= base_url('img/peramuka.jpg') ?>" class="card-img-top w-100 h-100 w-md-100" alt="Gambar 1">
      </div>
    </div>

    <div class="col-12 col-md-4" data-aos="zoom-in" >
      <div class="card card-hover h-100 flex-row flex-md-column">
        <img src="<?= base_url('img/pelepasan.jpg') ?>" class="card-img-top w-100 h-100 w-md-100" alt="Gambar 1">
      </div>
    </div>

    <div class="col-12 col-md-4" data-aos="zoom-in">
      <div class="card card-hover h-100 flex-row flex-md-column">
        <img src="<?= base_url('img/rekreasi.jpg') ?>" class="card-img-top w-100 h-100 w-md-100" alt="Gambar 1">
      </div>
    </div>

  </div>
</div>

   <h2 class="fw-bold h text-center" id="alamat" data-aos="fade-right">Alamat SDN 21 Tulang Bawang Udik</h2>
  <div class="subtitle text-center" data-aos="fade-right">SDN 21 Tulang Bawang Udik beralamat di Gunung Katun Malay, Kecamatan Tulang Bawang Udik, Kabupaten Tulang Bawang Barat, Lampung.</div>
  <div class="container py-5">
    <div class="row align-items-start">
      <div class="col-lg-6 mb-4">
        <div class="ratio ratio-16x9">
          <div class="map">
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3977.060786567185!2d105.11716297479092!3d-4.583109395391496!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3f4b0078a8239b%3A0xe78588fd08e8656f!2sSDN%2021%20TULANG%20BAWANG%20TENGAH!5e0!3m2!1sid!2sid!4v1748148162380!5m2!1sid!2sid" 
     style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" data-aos="fade-right"></iframe>
</div>
        </div>
      </div>

      <div class="col-lg-6 wrap-kontak" data-aos="fade-right">
        <h4 class="fw-bold mb-3" >Kontak</h4>
        <p class=" "><img src="<?= base_url('img/map.png') ?>" width="20px">SDN 21 Tulang Bawang Udik beralamat di Gunung Katun Malay, Kecamatan Tulang Bawang Udik <br> <br>
         <img src="<?= base_url('img/phone.png') ?>" width="20px">085789910963<br> <br>
         <img src="<?= base_url('img/email.png') ?>" width="20px">   nispa71yes@gmail.com</p>
      </div>
    </div>
  </div>

<footer class="footer-custom text-white pt-3 pb-4 mt-5">
  <div class="container text-md-left">
    <div class="row text-md-left text-center">

    <div class="row mt-4">
      <div class="col-12 text-center">
        <p class="mb-0">&copy; 2025 SDN 2 Tulang Bawang Udik.</p>
      </div>
    </div>
  </div>
</footer>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
  AOS.init();
</script>
</body>
</html>
