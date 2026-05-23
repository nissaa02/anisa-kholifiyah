@extends('layout.master')

@section('content')

   
     <header class="hero-wisata text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Jelajahi Keindahan Wisata Kebumen</h1>
            <p class="lead">Dari Pantai Menganti yang eksotis hingga megahnya Goa Jatijajar.</p>
        </div>
    </header>
    
    <main class="container my-5">
    <h2 class="mb-4 text-success border-start border-4 border-success ps-3">Rekomendasi Wisata</h2>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="text-success fw-bold">Wisata Populer</h5>
                    <hr>
                    <h3 class="h6 card-title fw-bold">Pantai Menganti</h3>
                    <p class="card-text text-muted small">Sering dijuluki New Zealand-nya Jawa Tengah.</p>
                    <a href="{{ route('pantai')}}" class="btn btn-outline-success btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="text-primary fw-bold">Wisata Hits</h5>
                    <hr>
                    <h3 class="h6 card-title fw-bold">Pitris Ocean View</h3>
                    <p class="card-text text-muted small">Rainbow slide terpanjang dengan pemandangan laut selatan.</p>
                    <a href="{{ route('pantai-pitris-ocean')}}" class="btn btn-outline-success btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4"> 
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="text-warning fw-bold">Sering Dikunjungi</h5>
                    <hr>
                    <h3 class="h6 card-title fw-bold">Goa Jatijajar</h3>
                    <p class="card-text text-muted small">Goa kapur legendaris dengan sendang yang jernih.</p>
                    <a href="{{ route('goa-jatijajar')}}" class="btn btn-outline-success btn-sm">Lihat Detail</a>
                </div>
            </div>
            </div>
         
@endsection
    