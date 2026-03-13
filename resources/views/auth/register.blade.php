<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bergabung | Galeri Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-emerald: #10b981;
            --dark-emerald: #064e3b;
            --bg-gradient: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        }

        body { 
            background: var(--bg-gradient);
            min-height: 100vh;
            padding: 50px 0;
            display: flex;
            align-items: center;
        }

        .register-card {
            border: none;
            border-radius: 28px;
            background: white;
            box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.15);
            overflow: hidden;
        }

        .register-header {
            background: var(--primary-emerald);
            padding: 30px;
            color: white;
            text-align: center;
        }

        .form-body { padding: 40px; }

        .form-label { font-size: 0.8rem; font-weight: 700; color: #64748b; letter-spacing: 0.5px; }

        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
        }

        .form-control:focus {
            background: white;
            border-color: var(--primary-emerald);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .btn-register {
            background: var(--primary-emerald);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            color: white;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: var(--dark-emerald);
            transform: scale(1.02);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="register-card animate__animated animate__zoomIn">
                    <div class="register-header">
                        <h3 class="fw-bold mb-1">Buat Akun Baru</h3>
                        <p class="mb-0 opacity-75">Mulai simpan kenangan Anda secara digital</p>
                    </div>

                    <div class="form-body">
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 py-2 mb-4 animate__animated animate__shakeX">
                                <ul class="mb-0 small">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ url('/register') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">USERNAME</label>
                                    <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">EMAIL</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">PASSWORD</label>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NAMA LENGKAP</label>
                                <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">ALAMAT</label>
                                <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-register w-100">Daftar Akun Sekarang</button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="small text-muted">Sudah punya akun? 
                                <a href="{{ url('/login') }}" class="text-emerald fw-bold text-decoration-none" style="color: var(--primary-emerald);">Login di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>