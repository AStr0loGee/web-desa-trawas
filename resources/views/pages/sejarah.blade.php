@extends('layouts.app')

@section('content')
<div class="container">
  <!-- judul -->
   <br>
   <br>
    <h2 class="mb-4 text-center" style="font-family: 'Merriweather', serif; color: #003366; font-weight: 700;">{{ $sejarah->judul }}</h2>
    <hr>

    <!-- Tanggal -->
    <p class="text-muted" style="font-family: 'Merriweather', serif;">
        @if($sejarah->updated_at != $sejarah->created_at)
            Diperbarui pada: {{ $sejarah->updated_at->translatedFormat('d F Y H:i') }}
        @else
            Dibuat pada: {{ $sejarah->created_at->translatedFormat('d F Y H:i') }}
        @endif
    </p>

    <!-- Cerita -->
    <div style="font-family: 'Poppins', sans-serif; text-align: justify; background-color: #f2f7ff; padding: 15px; border-radius: 10px; max-width: 800px; margin: 0 auto; white-space: pre-line;"> {{-- supaya format paragraf tetap --}}
        {!! nl2br(e($sejarah->isi)) !!}
    </div><br><br>

    <div class="text-center mb-4">
      @if($sejarah->narasumber_foto)
        <img src="{{ asset('uploads/sejarah/' . $sejarah->narasumber_foto) }}" 
             alt="Foto Narasumber" 
             class="img-fluid text"
             style="max-width:150px; border-radius:5px;">
      @endif

      <p class="mt-3"><strong>Narasumber:</strong> {{ $sejarah->narasumber }}</p>
    </div>
</div>
@endsection
