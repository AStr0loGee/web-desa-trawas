@extends('layouts.app')

@section('content')
<br>
<br>
    <div class="container">
        <h2 class="mb-4 text-center" style="font-family: 'Merriweather', serif; color: #003366; font-weight: 700;">Kontak & Lokasi Desa</h2>
        <hr>
  </div>

  <!-- Google Map -->
  <div class="mb-5" style="padding: 2.5rem; border-radius: 12px; font-family: 'Merriweather', serif;" >
    <h4 style="font-family: 'Merriweather', serif; color: #003366; font-weight: 700;">Lokasi Desa Trawas</h4>
    <div class="ratio ratio-16x9">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15816.519829668769!2d112.58049023191488!3d-7.669174877558531!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e78778df81f4beb%3A0x9aa1d71a81dea52c!2sTrawas%2C%20Kec.%20Trawas%2C%20Kabupaten%20Mojokerto%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1755083290979!5m2!1sid!2sid" 
        width="600" 
        height="450" 
        style="border-radius:20px;"
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>

  <!-- Kontak Admin -->
  <div class="container py-5" >

    <h2 class="text-center mb-5" style="font-family: 'Merriweather', serif; color: #003366; font-weight: 700;">Kontak Desa</h2>

    <div class="row">
        {{-- Kontak Utama --}}
        <div class="col-md-6 mb-4" style="font-family: 'Poppins', sans-serif;">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h5 style="color: rgb(232, 246, 255);">Kontak Utama</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Nama Admin</th>
                                <td>{{ $kontakUtama->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>No. HP</th>
                                <td>{{ $kontakUtama->no_hp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $kontakUtama->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $kontakUtama->alamat ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Kontak Darurat --}}
        <div class="col-md-6 mb-4" style="font-family: 'Poppins', sans-serif;">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h5 style="color: rgb(232, 246, 255);">Kontak Darurat</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th>Nama Admin</th>
                                <td>{{ $kontakDarurat->nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>No. HP</th>
                                <td>{{ $kontakDarurat->no_hp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $kontakDarurat->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $kontakDarurat->alamat ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
