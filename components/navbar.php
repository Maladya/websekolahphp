<nav class="navbar navbar-expand-lg bg-info">
  <div class="container-fluid my-3">
    <a class="navbar-brand" href="#">SMKN 4 TASIKMALAYA</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" 
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="d-flex justify-content-around">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Berandaaaawsaswaaaaawa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="profil.php">Profil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="eskul.php">Ekstrakurikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="galeri.php">Galeri</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- CSS Animasi Nav -->
<style>
  .nav-link {
    position: relative;
    transition: all 0.3s ease;
  }

  /* Efek warna teks */
  .nav-link:hover {
    color: #fff !important;
    transform: translateY(-3px);
  }

  /* Efek underline animasi */
  .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: 0;
    left: 0;
    background-color: white;
    transition: width 0.3s ease;
  }

  .nav-link:hover::after {
    width: 100%;
  }
</style>
