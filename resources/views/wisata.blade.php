@extends('layout.master')

@section('content')


    <header class="hero-wisata text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Eksplorasi Destinasi Kebumen</h1>
            <p class="lead">Temukan tempat terbaik untuk petualangan Trip mu selanjutnya!.</p>
        </div>
    </header>

    <section class="container my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Pilih Kategori Wisata</h2>
            <div class="mt-3">
               <div class="mt-3">
    <a href="wisata.php" class="btn btn-success rounded-pill px-4">Favorit</a>
    <a href=" {{route ('wisata-pantai')}} " class="btn btn-outline-success rounded-pill px-4">Pantai Kebumen</a>
    <a href="curug-kebumen" class="btn btn-outline-success rounded-pill px-4">Curug Kebumen</a>
</div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://image.idntimes.com/post/20220522/20220522-204508-4439fd7c67a33b9b7d49baed91e06faa-efd33a89ee94ed77762fe8076e5b5c36.jpg?tr=w-1200,f-webp,q-75&width=1200&format=webp&quality=75r" class="card-img-top" alt="Pantai Menganti">
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Pantai</span>
                        <h5 class="card-title fw-bold">Pantai Menganti</h5>
                        <p class="card-text text-muted">Nikmati keindahan tebing hijau dan pasir putih yang memukau.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="https://www.instagram.com/mengantikebumen/" target="_blank" class="btn btn-outline-danger btn-sm">
                              <i class="bi bi-instagram"></i> Instagram
                            </a>
                            <small class="text-muted"><i class="bi bi-geo-alt"></i> Ayah, Kebumen</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://travelspromo.com/wp-content/uploads/2019/04/Patung-patung-diorama-di-Goa-Jatijajar-Ika-Yuni-Anggrahini-1200x750.jpg" class="card-img-top" alt="Goa Jatijajar">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Goa</span>
                        <h5 class="card-title fw-bold">Goa Jatijajar</h5>
                        <p class="card-text text-muted">Goa alam dengan stalaktit dan stalagmit yang menakjubkan.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="https://instagram.com/goajatijajar" target="_blank" class="btn btn-outline-danger btn-sm">
                              <i class="bi bi-instagram"></i> Instagram
                            </a>
                            <small class="text-muted">Ayah, Kebumen</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://image.idntimes.com/post/20230130/whatsapp-image-2023-01-30-at-202923-28598b7784be39d2a0e7a69c686d02c1-9d914481869f2a3edbe08d8e35838865.jpg?tr=w-1200,f-webp,q-75&width=1200&format=webp&quality=75" class="card-img-top" alt="Benteng Van Der Wijck">
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">Sejarah</span>
                        <h5 class="card-title fw-bold">Benteng Van Der Wijck</h5>
                        <p class="card-text text-muted">Benteng peninggalan kolonial Belanda yang masih kokoh.</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="https://www.instagram.com/official_bentengvanderwijck/" target="_blank" class="btn btn-outline-danger btn-sm">
                              <i class="bi bi-instagram"></i> Instagram
                            </a>
                            <small class="text-muted">Gombong, Kebumen</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
    </section>

    <footer class="bg-dark text-white text-center py-4">
    <p class="mb-0">&copy2026 Pesona Kebumen</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection