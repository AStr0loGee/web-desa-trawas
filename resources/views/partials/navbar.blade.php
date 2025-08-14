<!-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" style="margin-right: 0px;" href="{{ url('/') }}"><img src="{{ asset('/images/logo-trawas.jpg') }}" style="max-width: 40px; border-radius: 50%;" alt="Desa Trawas"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/sejarah') }}">Sejarah</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Potensi Desa</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ url('/umkm') }}">UMKM</a></li>
            <li><a class="dropdown-item" href="{{ url('/pariwisata') }}">Pariwisata</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/berita') }}">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/profil') }}">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/kontak') }}">Kontak & Lokasi</a></li>
      </ul>
    </div>
  </div>
</nav> -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <!-- Logo di kiri -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('/images/logo-trawas.jpg') }}" style="max-width: 40px; border-radius: 50%;" alt="Desa Trawas">
        </a>

        <!-- Burger menu di kanan -->
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu navigasi di tengah -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/sejarah') }}">Sejarah</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Potensi Desa</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ url('/umkm') }}">UMKM</a></li>
                        <li><a class="dropdown-item" href="{{ url('/pariwisata') }}">Pariwisata</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/berita') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/kontak') }}">Kontak & Lokasi</a></li>
            </ul>
        </div>
    </div>
</nav>