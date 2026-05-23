@extends('layout.master')

@section('content')


    <main class="container my-5">
    <div class="row g-5"> <div class="col-md-7">
            <div class="shadow rounded overflow-hidden mb-3">
            </div>

            <div class="row g-2">
                <div class="col-3">
                    <img src="https://getlost.id/wp-content/uploads/2020/10/Pantai-Menganti_1793627032.jpg" id= mainImg class="img-fluid w-100 rounded shadow"alt="Pantai Pitris Ocean">
                </div>
                <div class="col-3">
                    <img src="https://www.joglowisata.com/wp-content/uploads/2019/03/pantai-menganti-kebumen.jpg" class="img-fluid rounded shadow-sm thumbnail" alt="Thumb 2" onclick="changeImage(this)">
                </div>
                <div class="col-3">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR5euDwKUc9_eZ0P6oRm_dj1xjYyCGWWnkinA&s" class="img-fluid rounded shadow-sm thumbnail" alt="Thumb 3" onclick="changeImage(this)">
                </div>
                <div class="col-3">
                    <img src="https://assets.pikiran-rakyat.com/crop/7x13:1252x733/720x0/webp/photo/2025/01/01/2284645694.jpg" class="img-fluid rounded shadow-sm thumbnail" alt="Thumb 4" onclick="changeImage(this)">
                </div>
            </div>
        </div>

            <div class="col-md-5">
    <h1 class="fw-bold text-success mb-0">Pantai Pitris Ocean</h1>
    <p class="text-muted"><i class="bi bi-geo-alt"></i> Desa Karangduwur, Kec. Ayah, Kebumen</p>
    <hr>

    <div class="card border-0 shadow-sm bg-light">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Deskripsi Wisata</h5>
            <p class="lh-lg text-secondary" style="text-align: justify;">
                Destinasi wisata yang tengah viral ini memiliki spot permainan unggulan Rainbow Slide terpanjang di Indonesia dan pertama di Kebumen
            Fasilitas yang tersedia di Pitris Ocean View antara lain area parkir, shuttle car, wahana permainan, villa dengan standart hotel bintang tiga, camping ground, resto, toko oleh-oleh, toilet, mushola, kamar mandi, saung, spot foto bangunan santorini, kolam renang, serta wahana unggulan rainbow slide.
            </p>
            
            <div class="mt-4 p-3 bg-white rounded shadow-sm">
    <h6 class="fw-bold text-success">Informasi Penting:</h6>
    <ul class="list-unstyled mb-0">
        <li class="mb-2">
            <i class="bi bi-geo-alt-fill text-danger"></i> <strong>Lokasi:</strong> Kec. Ayah, Kebumen
        </li>
        <li class="mb-2">
            <i class="bi bi-ticket-perforated-fill text-primary"></i> <strong>Harga Tiket Rainbow:</strong> Start Rp20.000
        </li>
        <li class="mb-2">
            <a href="https://instagram.com/pitrisoceanviewkebumen" target="_blank" class="text-decoration-none text-dark">
                <i class="bi bi-instagram text-danger"></i> <strong>Instagram:</strong> @pitrisoceanviewkebumen
                <div class="alert alert-info">
                    <strong>Tiket Masuk:</strong> Rp 10.000 / orang 
                </div>
            </a>
        </li>
    </ul>
            </div>
        </div>
    </div>
</div>
                <a href="https://maps.google.com" target="_blank" class="btn btn-primary w-100">Buka di Google Maps</a>
            </div>
        </div>
    </main>

</body>
</html>
@endsection