@extends('layouts.app')

@section('title', 'Homepage - Desa Trawas')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="height: 100vh; background: linear-gradient(to bottom, #e6f2ff, #ffffff); text-align: center;">
        <div>
            <h2 style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; color: #555; letter-spacing: 2px;">
                Selamat Datang di
            </h2>
            <h1 style="font-family: 'Merriweather', serif; font-size: 5rem; font-weight: 700; text-transform: uppercase; color: #003366;">
                DESA TRAWAS
            </h1>
        </div>
    </div>

    <!-- Carousel desktop -->
    <div id="beritaCarouselDesktop" class="carousel slide d-none d-md-block bg-dark" data-bs-ride="carousel" data-bs-interval="3000" style="padding: 10px 50px 10px 50px; font-family: 'Poppins', sans-serif;">
        <h4 class="text-center" style="color: rgb(232, 246, 255); font-family: 'Merriweather', serif; font-weight: 200; padding: 5px;">Berita Terkini</h4>
        <div class="carousel-inner">
        @foreach($berita->chunk(2) as $chunkIndex => $chunk)
            <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                <div class="row justify-content-center">
                    @foreach($chunk as $news)
                        <div class="col-md-6">
                            <div class="card h-100" style="border-radius: 2rem;">
                                <img src="{{ asset('storage/' . $news->gambar) }}" 
                                     class="card-img-top" 
                                     alt="{{ $news->judul }}" 
                                     style="height: 200px; object-fit: cover; border-radius: 2rem;">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $news->judul }}</h5>
                                    <a href="{{ route('berita.detail', $news->id) }}" class="btn" style="background-color: #003366; color: rgb(232, 246, 255);">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        </div>

        <!-- Controls desktop -->
        <button class="carousel-control-prev" type="button" data-bs-target="#beritaCarouselDesktop" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#beritaCarouselDesktop" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Mobile Carousel -->
    <div id="beritaCarouselMobile" class="carousel slide d-block d-md-none w-100" data-bs-ride="carousel" data-bs-interval="2250" style="padding: 15px;">
        <div class="carousel-inner w-100">
            @foreach($berita as $index => $news)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <div class="card h-100">
                        <img src="{{ asset('storage/' . $news->gambar) }}" class="card-img-top"
                            alt="{{ $news->judul }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $news->judul }}</h5>
                            <a href="{{ route('berita.detail', $news->id) }}" class="btn btn-primary">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    <!-- Controls mobile -->
        <button class="carousel-control-prev" type="button" data-bs-target="#beritaCarouselMobile" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#beritaCarouselMobile" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
@endsection
