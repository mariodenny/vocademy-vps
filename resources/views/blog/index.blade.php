<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <header>
        @include('core.header')
    </header>

    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="bg-gradient bg-primary text-white p-5 rounded-3 text-center">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-book-open me-3"></i>EduBlog
                </h1>
                <p class="lead">Platform terpercaya untuk informasi pendidikan, beasiswa, dan tips sukses studi</p>
            </div>
        </div>
    </div>

    <!-- Blog Articles -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 fw-bold">Artikel Terbaru</h2>
        </div>
    </div>

    <div class="row g-4">
        <!-- Article 1: Ekstensi D3 ke S1 -->
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success me-2">
                            <i class="fas fa-user-graduate me-1"></i>Pendidikan
                        </span>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>25 Mei 2025
                        </small>
                    </div>

                    <h3 class="card-title h4 fw-bold mb-3">
                        <a href="{{ route('blog.show', 'ekstensi-d3-ke-s1') }}" class="text-decoration-none text-dark">
                            Ekstensi D3 ke S1: Langkah Cerdas Melanjutkan Pendidikan ke Jenjang Lebih Tinggi
                        </a>
                    </h3>

                    <p class="card-text text-muted mb-4">
                        Bagi lulusan D3 (Diploma 3), melanjutkan pendidikan ke jenjang S1 bukanlah hal yang mustahil.
                        Program ekstensi D3 ke S1 kini banyak dibuka oleh perguruan tinggi di seluruh Indonesia...
                    </p>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('blog.show', 'ekstensi-d3-ke-s1') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-1"></i>Baca Selengkapnya
                        </a>
                        <div class="text-muted">
                            <i class="fas fa-clock me-1"></i>5 min read
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 2: Analytical Chemistry -->
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-info me-2">
                            <i class="fas fa-flask me-1"></i>Sains
                        </span>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>24 Mei 2025
                        </small>
                    </div>

                    <h3 class="card-title h4 fw-bold mb-3">
                        <a href="{{ route('blog.show', 'analytical-chemistry') }}"
                            class="text-decoration-none text-dark">
                            UNLOCKING THE INVINCIBLE: The Power of Analytical Chemistry
                        </a>
                    </h3>

                    <p class="card-text text-muted mb-4">
                        Analytical chemistry is the unsung hero behind countless innovations in science, medicine, and
                        industry.
                        From detecting trace contaminants in drinking water to ensuring the purity of pharmaceuticals...
                    </p>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('blog.show', 'analytical-chemistry') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-1"></i>Read More
                        </a>
                        <div class="text-muted">
                            <i class="fas fa-clock me-1"></i>3 min read
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 3: Beasiswa Terbaru -->
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-warning text-dark me-2">
                            <i class="fas fa-trophy me-1"></i>Beasiswa
                        </span>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>23 Mei 2025
                        </small>
                    </div>

                    <h3 class="card-title h4 fw-bold mb-3">
                        <a href="{{ route('blog.show', 'beasiswa-mei-2025') }}" class="text-decoration-none text-dark">
                            Daftar Beasiswa Terbaru Mei 2025: Peluang Emas Untuk Studi di Dalam dan Luar Negeri
                        </a>
                    </h3>

                    <p class="card-text text-muted mb-4">
                        Memasuki bulan Mei 2025, berbagai lembaga pemerintah dan swasta kembali membuka peluang beasiswa
                        untuk pelajar dan mahasiswa Indonesia. Mulai dari jenjang pendidikan dasar hingga program
                        pascasarjana...
                    </p>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('blog.show', 'beasiswa-mei-2025') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-1"></i>Baca Selengkapnya
                        </a>
                        <div class="text-muted">
                            <i class="fas fa-clock me-1"></i>8 min read
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Article 4: Beasiswa D3-S1 -->
        <div class="col-lg-6 col-md-12">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-danger me-2">
                            <i class="fas fa-star me-1"></i>Featured
                        </span>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>22 Mei 2025
                        </small>
                    </div>

                    <h3 class="card-title h4 fw-bold mb-3">
                        <a href="{{ route('blog.show', 'beasiswa-d3-s1-2025') }}"
                            class="text-decoration-none text-dark">
                            5 Beasiswa D3-S1 yang Tersedia pada Mei 2025 untuk Studi di Dalam dan Luar Negeri
                        </a>
                    </h3>

                    <p class="card-text text-muted mb-4">
                        Pada awal Mei 2025, pemerintah resmi meluncurkan sejumlah program beasiswa untuk jenjang D3
                        hingga S1.
                        Program ini sangat dibutuhkan oleh para lulusan SMA/SMK yang akan memulai perjalanan mereka...
                    </p>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('blog.show', 'beasiswa-d3-s1-2025') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-1"></i>Baca Selengkapnya
                        </a>
                        <div class="text-muted">
                            <i class="fas fa-clock me-1"></i>6 min read
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Newsletter Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="bg-light p-4 rounded-3 text-center">
                <h3 class="fw-bold mb-3">
                    <i class="fas fa-envelope me-2"></i>Dapatkan Update Terbaru
                </h3>
                <p class="mb-4">Subscribe untuk mendapatkan informasi beasiswa dan tips pendidikan terkini</p>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Masukkan email Anda">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-paper-plane"></i> Subscribe
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        @include('core.footer')
    </footer>
</body>

</html>
