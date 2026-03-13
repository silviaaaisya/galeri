<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Galeri Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-emerald: #10b981;
            --dark-emerald: #064e3b;
            --bg-gradient: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        }

        body { 
            background: var(--bg-gradient);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
        }

        .login-card {
            border: none;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 18px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-emerald);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .btn-emerald {
            background-color: var(--primary-emerald);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s;
        }

        .btn-emerald:hover {
            background-color: var(--dark-emerald);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background: #dcfce7;
            color: var(--primary-emerald);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="login-card animate__animated animate__fadeInDown">
                    <div class="text-center mb-4">
                        <div class="icon-box animate__animated animate__bounceIn animate__delay-1s">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h3 class="fw-bold text-dark">Selamat Datang</h3>
                        <p class="text-muted">Masuk untuk mengelola galeri Anda</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success border-0 small py-2 animate__animated animate__headShake">
                            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger border-0 small py-2 animate__animated animate__headShake">
                            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">USERNAME</label>
                            <input type="text" name="username" class="form-control" placeholder="username anda" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">PASSWORD</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-emerald w-100 mb-3">Masuk Sekarang</button>
                    </form>
                    
                    <div class="text-center">
                        <p class="small text-muted mb-0">Belum punya akun? 
                            <a href="{{ url('/register') }}" class="text-emerald fw-bold text-decoration-none" style="color: var(--primary-emerald);">Daftar di sini</a>
                        </p>
                    </div>
                </div>
                <p class="text-center mt-4 text-muted small animate__animated animate__fadeIn animate__delay-1s">
                    &copy; 2026 <span class="fw-bold text-success">GALERIKU</span> Premium.
                </p>
            </div>
        </div>
    </div>
</body>
</html>