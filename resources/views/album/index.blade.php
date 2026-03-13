<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Album | Galeri Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-green: #10b981;
            --dark-green: #064e3b;
            --light-green: #ecfdf5;
        }

        body { 
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .navbar { 
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand { color: var(--dark-green) !important; letter-spacing: 1px; }

        .btn-emerald { 
            background-color: var(--primary-green); 
            color: white; 
            border-radius: 10px;
            transition: all 0.3s;
        }
        .btn-emerald:hover { background-color: var(--dark-green); color: white; transform: scale(1.05); }

        .card-album { 
            border: none; 
            border-radius: 20px; 
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        }

        .card-album:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .folder-icon-wrapper {
            width: 50px;
            height: 50px;
            background: var(--light-green);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .badge-count {
            background: var(--dark-green);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .page-title {
            color: var(--dark-green);
            position: relative;
            display: inline-block;
        }
        .page-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 50%;
            height: 4px;
            background: var(--primary-green);
            border-radius: 2px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/foto') }}">
                <i class="bi bi-intersect me-2"></i>GALERIKU
            </a>
            <div class="ms-auto">
                <a href="{{ url('/foto') }}" class="btn btn-link text-success text-decoration-none me-3">Galeri</a>
                <a href="{{ url('/album/create') }}" class="btn btn-emerald px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Baru
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="mb-5 animate__animated animate__fadeIn">
            <h2 class="fw-bold page-title">Koleksi Album</h2>
            <p class="text-muted">Kelola momen indah dalam folder yang rapi.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm animate__animated animate__headShake" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row">
            @forelse($albums as $album)
            <div class="col-md-6 col-lg-4 mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="card card-album h-100 p-4">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="folder-icon-wrapper">
                                <i class="bi bi-folder-fill text-success fs-3"></i>
                            </div>
                            <form action="{{ route('album.destroy', $album->album_id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm" onclick="return confirm('Hapus album ini?')">
                                    <i class="bi bi-trash text-danger"></i>
                                </button>
                            </form>
                        </div>
                        
                        <h5 class="fw-bold mb-2 text-dark">{{ $album->nama_album }}</h5>
                        <p class="text-muted mb-4" style="font-size: 0.9rem; min-height: 40px;">
                            {{ Str::limit($album->deskripsi, 100) }}
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge-count">{{ $album->fotos_count }} Item</span>
                            <a href="#" class="text-success fw-semibold text-decoration-none small">Lihat Detail <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 animate__animated animate__fadeIn">
                <img src="https://illustrations.popsy.co/emerald/empty-folder.svg" alt="empty" style="width: 200px;" class="mb-4">
                <h5 class="text-muted">Belum ada album yang dibuat.</h5>
                <a href="{{ url('/album/create') }}" class="btn btn-emerald mt-3 px-4">Buat Sekarang</a>
            </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>