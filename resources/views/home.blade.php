                                                                                                                                                                           
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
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
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 10px 0;
        }
        
        .navbar-brand img {
            height: 80px;
            width: 120px;
        }
        
        .login-btn {
            background-color: #FF9933;
            color: white;
            border-radius: 20px;
            padding: 8px 20px;
            font-weight: 600;
            border: none;
        }
        
        .login-btn:hover {
            background-color: #F07800;
            color: white;
        }
        
        .hero-section {
            background: linear-gradient(rgba(0, 51, 102, 0.7), rgba(0, 51, 102, 0.7)), url({{ asset('images/bg1.png') }}) center/cover no-repeat;
            color: white;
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
            color: #FF9933;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 30px;
        }
        
        .action-btn {
            background-color: #FF9933;
            color: white;
            border: none;
            border-radius: 25px;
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
            color: white;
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
                <img src="{{ asset('images/logo.png') }}" class="me-2" alt="Vocademy Logo" class="img-fluid">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="productsDropdown">
                            <li><a class="dropdown-item" href="#">Bootcamp</a></li>
                            <li><a class="dropdown-item" href="#">Mentoring</a></li>
                            <li><a class="dropdown-item" href="#">Workshops</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="#">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold" href="#">About Us</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <div class="dark-mode-toggle me-3">
                        <i class="fas fa-sun"></i>
                        <i class="fas fa-moon"></i>
                    </div>
                    <button class="login-btn">Masuk/Daftar</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 hero-content">
                    <h1 class="hero-title">Transformasi diri bersama Vocademy!</h1>
                    <div class="hashtag">#VokasiTransformasi</div>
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
    <section class="info-section">
        <div class="container">
            <h2 class="info-title">Ada Apa di <span style="color: #FF9933;">Vocademy</span> ?</h2>
            <!-- Additional content will go here -->
        </div>
    </section>
</body>
</html>

                                                        
                                                    