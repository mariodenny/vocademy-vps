<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard - Vocademy</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>
    <header>
        @include('core.header')
    </header>

    <main>
        <div class="container py-5">
            <!-- Carousel/Slider Section -->
            <div class="position-relative mb-5">
                <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="carousel-placeholder d-flex justify-content-center align-items-center">
                                <img src="{{ asset('images/banner.png') }}" class="img-fluid" alt="Banner 1">
                            </div>
                        </div>
                        <!-- Tambahkan item carousel lainnya jika perlu -->
                        <div class="carousel-item">
                            <div class="carousel-placeholder d-flex justify-content-center align-items-center">
                                <img src="{{ asset('images/banner2.png') }}" class="img-fluid" alt="Banner 2">
                            </div>
                        </div>
                    </div>

                    <!-- Carousel Controls -->
                    <button class="carousel-control-prev bg-dark rounded-circle shadow" type="button"
                        data-bs-target="#mainCarousel" data-bs-slide="prev"
                        style="width: 40px; height: 40px; top: 50%; transform: translateY(-50%); left: 10px;">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next bg-dark rounded-circle shadow" type="button"
                        data-bs-target="#mainCarousel" data-bs-slide="next"
                        style="width: 40px; height: 40px; top: 50%; transform: translateY(-50%); right: 10px;">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <!-- Categories Section -->
            <div class="mb-5">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 mb-3">
                    @foreach (['Finance', 'Data Analyst', 'Science', 'Language', 'Artificial Intelligence'] as $category)
                        <div class="col">
                            <div class="card h-100 border-0">
                                <div class="card-body category-card text-center p-3 rounded-pill">
                                    <h6 class="fw-bold">{{ $category }}</h6>
                                    <p class="text-muted small mb-0">Lebih dari 14.4k pembelajar</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Categories Section -->
            <div class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 mb-0">Top Categories</h2>
                    <a href="#" class="btn btn-warning rounded-pill px-3 fw-bold text-uppercase shadow-sm">See
                        All</a>
                </div>
                <div class="row row-cols-1 row-cols-md-4 g-4">
                    @for ($i = 1; $i <= 4; $i++)
                        <div class="col">
                            <div class="card border-0">
                                <div class="card-body card-placeholder"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Top Instructor Section -->
            <div class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 mb-0">Top Instructor</h2>
                    <a href="#" class="btn btn-warning rounded-pill px-3 fw-bold text-uppercase shadow-sm">See
                        All</a>
                </div>
                <div class="row row-cols-1 row-cols-md-4 g-4">
                    @for ($i = 1; $i <= 4; $i++)
                        <div class="col">
                            <div class="card border-0">
                                <div class="card-body card-placeholder"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Trusted By Section -->
            <div class="text-center mb-5">
                <p class="mb-4 h3">Trusted by over 100 companies and one hundred of learners around</p>
                <div class="row align-items-center justify-content-center g-4">
                    <div class="col-4 col-md-2">
                        <img src="{{ asset('images/partners/wilmar.png') }}" alt="Wilmar" class="img-fluid"
                            style="max-height: 100px;">
                    </div>
                    <div class="col-4 col-md-2">
                        <img src="{{ asset('images/partners/bpom.png') }}" alt="BPOM" class="img-fluid"
                            style="max-height: 100px;">
                    </div>
                    <div class="col-4 col-md-2">
                        <img src="{{ asset('images/partners/mind_id.png') }}" alt="Mind ID" class="img-fluid"
                            style="max-height: 100px;">
                    </div>
                    <div class="col-4 col-md-2">
                        <img src="{{ asset('images/partners/unilever.png') }}" alt="Unilever" class="img-fluid"
                            style="max-height: 100px;">
                    </div>
                    <div class="col-4 col-md-2">
                        <img src="{{ asset('images/partners/pertamina.png') }}" alt="Pertamina" class="img-fluid"
                            style="max-height: 200px;">
                    </div>
                    <div class="col-4 col-md-2">
                        <img src="{{ asset('images/partners/ptpn.png') }}" alt="PTPN" class="img-fluid"
                            style="max-height: 100px;">
                    </div>
                    {{-- <div class="col-4 col-md-2">
                        <img src="{{ asset('images/partners/chaeron.png') }}" alt="PTPN" class="img-fluid"
                            style="max-height: 40px;">
                    </div> --}}
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div class="testimonials-section py-5 mb-5">
            <div class="container">
                <div class="position-relative">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h4 mb-0">What Our Customer Say About Us</h2>
                        <div>
                            <button class="btn btn-warning rounded-circle me-2 shadow" type="button"
                                data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                                <i class="bi bi-chevron-left text-white"></i>
                            </button>
                            <button class="btn btn-warning rounded-circle shadow" type="button"
                                data-bs-target="#testimonialCarousel" data-bs-slide="next">
                                <i class="bi bi-chevron-right text-white"></i>
                            </button>
                        </div>
                    </div>

                    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <div class="card testimonial-card border-0 h-100 shadow-sm">
                                            <div class="card-body bg-light rounded p-4">
                                                <p class="text-muted mb-4">"Belajarnya gampang dimengerti, materinya
                                                    lengkap banget. Cocok buat yang baru mulai di dunia IT."</p>
                                                <div class="d-flex align-items-center">
                                                    <div class="testimonial-avatar rounded-circle me-3"></div>
                                                    <div>
                                                        <h6 class="mb-0">Denny</h6>
                                                        <small class="text-muted">Laravel Developer</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card testimonial-card border-0 h-100 shadow-sm">
                                            <div class="card-body bg-light rounded p-4">
                                                <p class="text-muted mb-4">"Platform ini bener-bener bantu gue upgrade
                                                    skill. Sekarang gue lebih pede apply kerjaan!"</p>
                                                <div class="d-flex align-items-center">
                                                    <div class="testimonial-avatar rounded-circle me-3"></div>
                                                    <div>
                                                        <h6 class="mb-0">Sarah</h6>
                                                        <small class="text-muted">UI/UX Designer</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card testimonial-card border-0 h-100 shadow-sm">
                                            <div class="card-body bg-light rounded p-4">
                                                <p class="text-muted mb-4">"Instrukturnya responsif dan ngajarnya asik.
                                                    Belajar online tapi serasa di kelas beneran."</p>
                                                <div class="d-flex align-items-center">
                                                    <div class="testimonial-avatar rounded-circle me-3"></div>
                                                    <div>
                                                        <h6 class="mb-0">Andi</h6>
                                                        <small class="text-muted">Junior Web Developer</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Tambahkan carousel-item lagi jika testimoni lebih dari 3 -->
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </main>

    <footer>
        @include('core.footer')
    </footer>
</body>

</html>
