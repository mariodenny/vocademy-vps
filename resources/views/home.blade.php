<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css"> --}}
    <title>Home</title>
    @vite(['resources/js/app.js'])

    <style>
        /* Custom CSS */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #EFF5F6;
        }

        .navbar {
            background-color: #EFF5F6;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
        }

        .navbar-brand img {
            height: 80px;
            width: 120px;
        }

        .login-btn {
            background-color: #F88D19;
            color: white;
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
            border: none;
        }

        .login-btn:hover {
            background-color: orange;
            color: #EFF5F6;
        }

        .hero-section {
            background: linear-gradient(rgba(3, 43, 78, 0.7), rgba(3, 43, 78, 0.7)),
            url('{{ asset('images/bgimg-ls.png') }}') center/cover no-repeat;
            color: #EFF5F6;
            padding: 100px 0;
            position: relative;
        }

        .hero-content {
            padding: 50px 20px;
        }

        .hero-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hashtag {
            color: #F88D19;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .action-btn {
            background-color: #F88D19;
            color: #EFF5F6;
            border: none;
            border-radius: 15px;
            padding: 12px 25px;
            margin-right: 10px;
            margin-bottom: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background-color: #F07800;
            transform: translateY(-3px);
        }

        .info-section {
            background-color: #003366;
            color: #EFF5F6;
            padding: 50px 0;
            text-align: center;
        }

        .info-title {
            font-size: 2rem;
            margin-bottom: 30px;
        }

        .dark-mode-toggle {
            background-color: #f8f9fa;
            border-radius: 20px;
            padding: 5px;
            width: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dark-mode-toggle i {
            color: #003366;
            margin: 0 5px;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }

            .hashtag {
                font-size: 1.2rem;
            }
        }

    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('images/newlogovoc.png') }}" class="me-2" alt="Vocademy Logo" class="img-fluid"
                    style="height: 100px; width:100px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold" style="color: #003366;" href="#"
                            id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="productsDropdown">
                            <li><a class="dropdown-item" href="#" style="color: #003366;">Bootcamp</a></li>
                            <li><a class="dropdown-item" href="#" style="color: #003366;">Mentoring</a></li>
                            <li><a class="dropdown-item" href="#" style="color: #003366;">Workshops</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" style="color: #003366;" href="#">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="#" style="color: #003366;">About Us</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    {{-- <a href="#" class="dark-mode-toggle me-3">
                        <i class="fas fa-sun"></i>
                        <i class="fas fa-moon"></i>
                    </a> --}}
                    <a href="/login" class="login-btn">Masuk/Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 hero-content">
                    <h1 class="hero-title fw-bold">Transformasi diri bersama Vocademy!</h1>
                    <div class="hashtag fw-bold">#VokasiTransformasi</div>
                    <div>
                        <button class="action-btn">Bootcamp Vokasi</button>
                        <button class="action-btn">Vocation Bootcamp Mentor</button>
                        <button class="action-btn">Teaching and mentoring</button>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- Placeholder for your image -->
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="info-section" style="background-color: #002B50; padding: 80px 0;">
        <div class="container">
            <h2 class="info-title text-center text-white fw-bold">
                Ada Apa di <span style="color: #FF9933;">Vocademy</span> ?
            </h2>

            <div class="carousel-container mt-5">
                <div class="carousel-content"
                    style="background-color: #D9D9D9; border-radius: 30px; padding: 50px; text-align: center; max-width: 1000px; margin: 0 auto;">
                    <h1 class="text-center mb-4" style="color: #ffffff; font-weight: 600;">
                        Daftarkan Dirimu di Vocademy - Program telah dibuka
                    </h1>

                    <div class="d-flex justify-content-center flex-wrap gap-3 mb-5">
                        <button class="action-btn">Bootcamp Vokasi</button>
                        <button class="action-btn">Vocation Bootcamp Mentor</button>
                        <button class="action-btn">Teaching and mentoring</button>
                    </div>
                </div>

                <div class="carousel-controls d-flex justify-content-center mt-4 gap-3">
                    <button class="carousel-btn rounded-circle bg-transparent text-white border border-white"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn rounded-circle bg-transparent text-white border border-white"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
    <!-- Teaching and Mentoring Section -->
    <section class="teaching-section py-5" style="background-color: #003366; color: white;">
        <div class="container text-center">
            <h4 class="mb-3">Vocademy Learning System</h4>
            <h2 class="display-4 fw-bold mb-5">TEACHING AND MENTORING</h2>

            <div class="mb-5">
                <button class="btn btn-outline-warning rounded px-4 py-2 fw-bold">
                    What will you get😁</i>?
                </button>
            </div>

            <div class="row mt-5 g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('images/coursevokasiupdate.png') }}" alt="Course vokasi terupdate"
                            class="img-fluid mb-3">
                        <h4>Course Vokasi terupdate</h4>
                        <p>Course yang diberikan oleh mahasiswa vokasi untuk vokasi dan selalu update</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('images/komunitassupportive.png') }}" alt="Komunitas supportive"
                            class="img-fluid mb-3">
                        <h4>Komunitas Supportive</h4>
                        <p>Takut tersesat? tenang komunitas kita supportive dan superaktif, kamu ga sendirian</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('images/darivokasiuntukvokasi.png') }}" alt="Dari vokasi untuk vokasi"
                            class="img-fluid mb-2">
                        <h4>Dari vokasi untuk vokasi</h4>
                        <p><b>#VOCADEMY</b> dibuat dari hati oleh mahasiswa vokasi untuk vokasi</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <img src="{{ asset('images/sharingideas.png') }}" alt="Team Collaboration"
                            class="img-fluid mb-3">
                        <h4>Sharing Ideas</h4>
                        <p>Berbagi ide adalah hal yang kami jaga di komunitas <b>#VOCADEMY</b></p>
                    </div>
                </div>
            </div>

            {{-- <div class="pagination-dots mt-4 d-flex justify-content-center gap-2">
                <button class="btn btn-sm p-0 m-0">
                    <i class="fas fa-th-large text-primary"></i>
                </button>
                <button class="btn btn-sm p-0 m-0">
                    <i class="fas fa-table text-white"></i>
                </button>
                <button class="btn btn-sm p-0 m-0">
                    <i class="fas fa-columns text-white"></i>
                </button>
                <button class="btn btn-sm p-0 m-0">
                    <i class="fas fa-th text-white"></i>
                </button>
                <button class="btn btn-sm p-0 m-0">
                    <i class="fas fa-window-restore text-white"></i>
                </button>
            </div> --}}
        </div>
    </section>

    <!-- Community Benefits Section -->
    <section class="community-benefits py-5" style="background-color: #003366; color: white;">
        <div class="container text-center py-4">
            <h2 class="display-5 fw-bold mb-5">Keuntungan bergabung dengan Vocademy Community</h2>

            <div class="row mt-5 g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="benefit-card text-center">
                        <img src="{{ asset('images/internal-sharing.png') }}" alt="Internal Sharing"
                            class="img-fluid mb-3">
                        <h4 class="mb-3">Internal Sharing</h4>
                        <p>Dapatkan tips dan wawasan langsung dari mahasiswa yang telah memiliki pengalaman profesional
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="benefit-card text-center">
                        <img src="{{ asset('images/freebies.png') }}" alt="Freebies" class="img-fluid mb-3">
                        <h4 class="mb-3">Freebies</h4>
                        <p>Nikmati materi dan berbagai freebis untuk mendukung perjalananmu.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="benefit-card text-center">
                        <img src="{{ asset('images/komunitassupportive.png') }}" alt="Akses Request"
                            class="img-fluid mb-3">
                        <h4 class="mb-3">Akses Request</h4>
                        <p>Kesempatan mengajukan kebutuhan secara langsung dan komunitas akan membantu mewujudkannya</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('register') }}"
                    class="btn btn-warning btn-lg rounded-pill px-5 py-3 fw-bold text-white">Gabung Vocademy
                    Community</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section py-5" style="background-color: #003366; color: white;">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-5 col-sm-12 mb-2">
                    <div class="d-flex flex-column gap-3">
                        <div class="feature-card bg-warning p-3 rounded">
                            <h5 class="fw-bold">Vocation Focused Learning</h5>
                            <p class="small mb-0">Kurikulum dirancang khusus untuk meningkatkan keterampilan praktis
                                mahasiswa/i vokasi agar siap kerja.</p>
                        </div>

                        <div class="feature-card bg-warning p-3 rounded">
                            <h5 class="fw-bold">Kelas Terupdate dan Relevan</h5>
                            <p class="small mb-0">Materi pembelajaran selalu diperbarui sesuai tren industri dan
                                kebutuhan dunia kerja.</p>
                        </div>

                        <div class="feature-card bg-warning p-3 rounded">
                            <h5 class="fw-bold">Akses Mudah dan Fleksibel</h5>
                            <p class="small mb-0">Belajar bisa di mana saja dan kapan saja lewat platform digital yang
                                mudah diakses.</p>
                        </div>

                        <div class="feature-card bg-warning p-3 rounded">
                            <h5 class="fw-bold">Belajar Bareng Praktisi</h5>
                            <p class="small mb-0">Dapatkan ilmu langsung dari para profesional yang sudah berpengalaman
                                di bidangnya.</p>
                        </div>
                    </div>

                </div>
                <div class="col-md-7 col-sm-12">
                    <div class="ratio ratio-16x9 bg-warning rounded">
                        <iframe src="https://www.youtube.com/embed/EQZSXFO-X8A?autoplay=1&mute=1&rel=0&modestbranding=1"
                            title="YouTube video" allow="autoplay; encrypted-media" allowfullscreen>
                        </iframe>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section py-5" style="background-color: #003366; color: white;">
        <div class="container py-4">
            <div class="faq-badge d-inline-block bg-warning text-dark px-4 py-2 rounded-pill mb-3">
                <h5 class="fw-bold mb-0 text-white">Faq</h5>
            </div>

            <h3 class="mb-2">Pertanyaan yang sering diajukan</h3>
            <p class="mb-5">Silahkan melihat pertanyaan selengkapnya pada <a href="#"
                    class="text-warning text-decoration-none">dokumentasi</a> kami</p>

            <div class="row">
                <div class="col-md-6">
                    <div class="accordion mb-4" id="accordionFaq1">
                        <div class="accordion-item bg-transparent border-bottom border-light">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-transparent text-white collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqOne">
                                    Apa itu Vocademy?
                                </button>
                            </h2>
                            <div id="faqOne" class="accordion-collapse collapse" data-bs-parent="#accordionFaq1">
                                <div class="accordion-body text-white">
                                    Informasi tentang Vocademy akan ditampilkan di sini.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion mb-4" id="accordionFaq2">
                        <div class="accordion-item bg-transparent border-bottom border-light">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-transparent text-white collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqTwo">
                                    Apa saja produk kami?
                                </button>
                            </h2>
                            <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFaq2">
                                <div class="accordion-body text-white">
                                    Informasi tentang produk Vocademy akan ditampilkan di sini.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion mb-4" id="accordionFaq3">
                        <div class="accordion-item bg-transparent border-bottom border-light">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-transparent text-white collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqThree">
                                    Apa itu Vocademy Community?
                                </button>
                            </h2>
                            <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#accordionFaq3">
                                <div class="accordion-body text-white">
                                    Informasi tentang Vocademy Community akan ditampilkan di sini.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="accordion mb-4" id="accordionFaq4">
                        <div class="accordion-item bg-transparent border-bottom border-light">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-transparent text-white collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqFour">
                                    Apa itu Starter Mentoring Program?
                                </button>
                            </h2>
                            <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#accordionFaq4">
                                <div class="accordion-body text-white">
                                    Informasi tentang Starter Mentoring Program akan ditampilkan di sini.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion mb-4" id="accordionFaq5">
                        <div class="accordion-item bg-transparent border-bottom border-light">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-transparent text-white collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqFive">
                                    Siapa yang bisa bergabung di program kami?
                                </button>
                            </h2>
                            <div id="faqFive" class="accordion-collapse collapse" data-bs-parent="#accordionFaq5">
                                <div class="accordion-body text-white">
                                    Informasi tentang siapa yang bisa bergabung akan ditampilkan di sini.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion mb-4" id="accordionFaq6">
                        <div class="accordion-item bg-transparent border-bottom border-light">
                            <h2 class="accordion-header">
                                <button class="accordion-button bg-transparent text-white collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqSix">
                                    Bagaimana Cara Mendaftar?
                                </button>
                            </h2>
                            <div id="faqSix" class="accordion-collapse collapse" data-bs-parent="#accordionFaq6">
                                <div class="accordion-body text-white">
                                    Informasi tentang cara mendaftar akan ditampilkan di sini.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Connect Section -->
    <section class="connect-section py-5" style="background-color: #003366; color: white;">
        <div class="container py-4 text-center">
            <h2 class="mb-3">Tetap Terhubung dengan kami!</h2>
            <p class="mb-5">Ikuti kami untuk penawaran terbaik, konten menarik dan kesempatan eksklusif</p>

            <div class="social-icons d-flex justify-content-center gap-3 mb-5">
                <a href="#" class="social-icon bg-light rounded-circle"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-facebook-f text-primary"></i>
                </a>
                <a href="#" class="social-icon bg-light rounded-circle"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-twitter text-primary"></i>
                </a>
                <a href="#" class="social-icon bg-light rounded-circle"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-instagram text-primary"></i>
                </a>
                <a href="#" class="social-icon bg-light rounded-circle"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-linkedin-in text-primary"></i>
                </a>
                <a href="#" class="social-icon bg-light rounded-circle"
                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-youtube text-primary"></i>
                </a>
            </div>

            <div class="row justify-content-center mb-4">
                <div class="col-md-3 mb-3">
                    <div class="bg-light rounded" style="height: 80px;">
                        <!-- Partner logo placeholder -->
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="bg-light rounded" style="height: 80px;">
                        <!-- Partner logo placeholder -->
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="bg-light rounded" style="height: 80px;">
                        <!-- Partner logo placeholder -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-white text-black" style="background-color:#003366 ">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="footer-logo">
                <img src="{{ asset('images/newlogovoc.png') }}" alt="Vocademy Logo" class="img-fluid"
                    style="max-width: 30%">
            </div>
            <div class="copyright">
                &copy;2025 Vocademy
            </div>
        </div>
    </footer>
</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.min.js"
    integrity="sha384-VQqxDN0EQCkWoxt/0vsQvZswzTHUVOImccYmSyhJTp7kGtPed0Qcx8rK9h9YEgx+" crossorigin="anonymous">
</script>

</html>
