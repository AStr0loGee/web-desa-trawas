<div class="list-group list-group-flush">
  <a href="{{ url('/admin') }}" class="list-group-item list-group-item-action">🏠 Dashboard</a>

  <a href="{{ url('/admin/berita') }}" class="list-group-item list-group-item-action">📰 Berita</a>
  <a href="{{ url('/admin/sejarah') }}" class="list-group-item list-group-item-action">📜 Sejarah</a>
  <a href="{{ url('/admin/umkms') }}" class="list-group-item list-group-item-action">🏪 UMKM</a>
  <a href="{{ url('/admin/pariwisatas') }}" class="list-group-item list-group-item-action">🏞️ Pariwisata</a>
  <a href="{{ url('/admin/profil') }}" class="list-group-item list-group-item-action">👥 Profil</a>
  <a href="{{ url('/admin/kontak/utama') }}" class="list-group-item list-group-item-action">📞 Kontak</a>

  <div class="mt-3 px-3">
    <small class="text-muted">Pengaturan</small>
  </div>
  <a href="{{ url('/') }}" class="list-group-item list-group-item-action">Lihat Situs Publik</a>
  <form action="{{ route('logout') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit" class="btn btn-danger">
        Logout
    </button>
  </form>

</div>
