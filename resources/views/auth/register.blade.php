<!-- File: register.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Vocademy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @vite(['resources/js/app.js'])
</head>

<body>
    <div class="container-fluid p-0">
        <div class="row g-0 h-100">
            <!-- Bagian Kiri - Logo dan Tagline -->
            <div class="col-md-6 d-flex flex-column justify-content-center align-items-center text-center p-5 bg-light">
                <img src="{{ asset('images/registerlogo.png') }}" alt="Vocademy Logo" class="img mb-2">
            </div>

            <!-- Bagian Kanan - Form Registrasi -->
            <div class="col-md-6 text-white d-flex flex-column justify-content-center p-5 min-vh-100"
                style="background-color: #003366;">
                <div class="mx-auto" style="max-width: 400px; width: 100%;">
                    <h1 class="text-center mb-2 fw-bold">Buat Akun</h1>
                    <p class="text-center mb-5">Masukan informasi berikut ini untuk memulai membuat akun Vocademy!</p>

                    <form method="POST" action="{{ route('submit-register') }}">
                        @csrf

                        <!-- Email Field -->
                        <div class="mb-4">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-white border-end-0">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="email" class="form-control bg-dark text-white" id="email" name="email"
                                    placeholder="e.g : johndoe@email.com" required>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-white border-end-0">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input type="password" class="form-control bg-dark text-white" id="password"
                                    name="password" placeholder="********" required>
                                <button class="input-group-text bg-dark text-white border-start-0" type="button"
                                    onclick="togglePassword('password')">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirm password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-white border-end-0">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input type="password" class="form-control bg-dark text-white"
                                    id="password_confirmation" name="password_confirmation" placeholder="********"
                                    required>
                                <button class="input-group-text bg-dark text-white border-start-0" type="button"
                                    onclick="togglePassword('password_confirmation')">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Username Field -->
                        <div class="mb-5">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-white border-end-0">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" class="form-control bg-dark text-white" id="username" name="username"
                                    placeholder="John Doe" required>
                            </div>
                        </div>

                        <!-- Sign Up Button -->
                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-warning text-white fw-bold py-2 rounded-pill">
                                Sign up
                            </button>
                        </div>

                        <!-- Login and Help Links -->
                        <div class="text-center">
                            <a href="/login" class="text-warning text-decoration-none">Already have account?</a>
                        </div>
                        <div class="text-center">
                            <a href="/dashboard" class="text-warning text-decoration-none">Have problem?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @vite(['resources/js/app.js'])

    <script>
        function togglePassword(id) {
            const passwordInput = document.getElementById(id);
            const icon = passwordInput.nextElementSibling.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }

    </script>
</body>

</html>
