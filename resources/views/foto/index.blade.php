<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto | Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-emerald: #10b981;
            --dark-emerald: #064e3b;
            --soft-emerald: #ecfdf5;
        }

        body { background-color: #f0fdf4; font-family: 'Inter', sans-serif; }

        .navbar { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        }

        .navbar-brand { color: var(--dark-emerald) !important; letter-spacing: 1px; }

        .btn-emerald { 
            background-color: var(--primary-emerald); 
            color: white; 
            border-radius: 10px;
            transition: all 0.3s;
            border: none;
        }
        .btn-emerald:hover { background-color: var(--dark-emerald); color: white; transform: translateY(-2px); }

        .card-custom { 
            border: none; 
            border-radius: 20px; 
            overflow: hidden;
            background: white;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .card-custom:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.1);
        }

        .card-img-top { 
            height: 260px; 
            object-fit: cover; 
            transition: transform 0.5s;
        }
        
        .card-custom:hover .card-img-top { transform: scale(1.05); }

        .action-btn {
            background: var(--soft-emerald);
            color: var(--primary-emerald);
            border: none;
            border-radius: 8px;
            padding: 5px 12px;
            transition: 0.3s;
        }
        .action-btn:hover { background: var(--primary-emerald); color: white; }

        .user-badge {
            background: #f8fafc;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/foto') }}">
                <i class="bi bi-intersect me-1"></i>GALERIKU
            </a>
            <div class="d-flex align-items-center">
                <a href="{{ url('/foto/create') }}" class="btn btn-emerald btn-sm me-2 px-3 shadow-sm">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah
                </a>
                <a href="{{ url('/album') }}" class="btn btn-link text-success text-decoration-none me-3 fw-semibold">Album</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill border-0">
                        <i class="bi bi-power"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            @forelse($fotos as $foto)
                <div class="col-md-6 col-lg-4 mb-4 animate__animated animate__fadeInUp">
                    <div class="card card-custom h-100">
                        <div class="position-relative overflow-hidden">
                            <a href="{{ route('foto.show', $foto->foto_id) }}">
                                <img src="{{ asset('storage/' . $foto->lokasi_file) }}" class="card-img-top" alt="{{ $foto->judul_foto }}">
                            </a>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="user-badge"><i class="bi bi-person-circle me-1"></i>{{ $foto->user->nama_lengkap }}</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">{{ $foto->judul_foto }}</h5>
                            <p class="text-muted small mb-4">
                                {{ \Illuminate\Support\Str::limit($foto->deskripsi_foto, 85) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <div class="d-flex gap-2">
                                    <form action="{{ route('foto.like', $foto->foto_id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="action-btn">
                                            <i class="bi bi-heart-fill"></i> <span class="ms-1">{{ $foto->likes->count() }}</span>
                                        </button>
                                    </form>
                                    <a href="{{ route('foto.show', $foto->foto_id) }}" class="action-btn text-decoration-none">
                                        <i class="bi bi-chat-text-fill"></i> <span class="ms-1">{{ $foto->komentars->count() }}</span>
                                    </a>
                                </div>
                                <a href="{{ route('foto.show', $foto->foto_id) }}" class="btn btn-sm btn-light text-success rounded-circle">
                                    <i class="bi bi-arrow-right-short fs-5"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 animate__animated animate__fadeIn">
                    <img src="https://illustrations.popsy.co/emerald/taking-photos.svg" style="width: 250px;" class="mb-4">
                    <h4 class="text-muted fw-bold">Belum ada karya di sini.</h4>
                    <p class="text-secondary">Jadilah yang pertama mengunggah momen berharga!</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>