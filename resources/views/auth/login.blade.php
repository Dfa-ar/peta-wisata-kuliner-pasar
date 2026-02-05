<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WebGIS Pasar & Kuliner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f0f2f5; /* Warna background abu muda yang bersih */
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); /* Bayangan lembut */
            overflow: hidden;
        }
        .login-header {
            background: white;
            padding: 30px 20px 10px;
            text-align: center;
        }
        .logo-img {
            height: 50px; /* Sesuaikan tinggi logo */
            margin-bottom: 15px;
        }
        .btn-primary {
            /* Menggunakan warna biru yang senada dengan logo */
            background-color: #0d6efd; 
            border: none;
            padding: 10px;
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card">
                <div class="login-header">
                    <img src="{{ asset('images/logo-webgis.png') }}" alt="Logo WebGIS" class="logo-img">
                    <h5 class="fw-bold text-dark">Selamat Datang Kembali!</h5>
                    <p class="text-muted small mb-0">Silakan login untuk melanjutkan.</p>
                </div>

                <div class="card-body p-4 pt-2">
                    @if ($errors->any())
                        <div class="alert alert-danger small p-2">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="nama@email.com" required value="{{ old('email') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="********" required>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary rounded-pill">
                                Masuk Sekarang <i class="fas fa-sign-in-alt ms-2"></i>
                            </button>
                        </div>

                        <div class="text-center small">
                            <span class="text-muted">Belum punya akun?</span>
                            <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">Daftar sebagai Turis</a>
                        </div>
                         <div class="text-center mt-3">
                            <a href="{{ route('home') }}" class="small text-muted text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Kembali ke Peta Utama</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>