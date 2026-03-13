<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Foto | Galeri Modern</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-emerald: #10b981;
            --dark-emerald: #064e3b;
            --soft-emerald: #ecfdf5;
        }

        body { 
            background-color: #f0fdf4; 
            font-family: 'Inter', sans-serif;
            color: #334155;
        }

        .btn-back {
            background: white;
            border-radius: 50px;
            padding: 8px 20px;
            color: var(--primary-emerald);
            font-weight: 600;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .btn-back:hover { 
            background: var(--primary-emerald); 
            color: white; 
            transform: translateX(-5px);
        }

        /* Image Display Section */
        .img-container {
            background: #1e293b;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .img-detail { 
            width: 100%; 
            max-height: 600px; 
            object-fit: contain; 
            display: block;
        }

        /* Side Card Section */
        .detail-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            border: 1px solid rgba(16, 185, 129, 0.1);
            height: 100%;
        }

        .comment-box { 
            height: 400px; 
            overflow-y: auto; 
            padding-right: 10px;
        }
        
        /* Custom Scrollbar */
        .comment-box::-webkit-scrollbar { width: 5px; }
        .comment-box::-webkit-scrollbar-track { background: transparent; }
        .comment-box::-webkit-scrollbar-thumb { background: #d1fae5; border-radius: 10px; }

        .comment-item {
            background: white;
            border-radius: 15px;
            padding: 12px 15px;
            margin-bottom: 12px;
            border: 1px solid #f1f5f9;
            transition: 0.2s;
        }
        .comment-item:hover { border-color: var(--primary-emerald); }

        .input-comment {
            border-radius: 15px;
            padding: 12px 20px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
        }
        .input-comment:focus {
            border-color: var(--primary-emerald);
            box-shadow: none;
            background: white;
        }

        .btn-send {
            background: var(--primary-emerald);
            color: white;
            border-radius: 12px;
            padding: 0 20px;
            border: none;
            transition: 0.3s;
        }
        .btn-send:hover { background: var(--dark-emerald); }

        .uploader-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: var(--soft-emerald);
            border-radius: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container my-5 animate__animated animate__fadeIn">
        <a href="{{ url('/foto') }}" class="btn-back mb-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Galeri
        </a>
        
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="img-container mb-4">
                    <img src="{{ asset('storage/'.$foto->lokasi_file) }}" class="img-detail" alt="{{ $foto->judul_foto }}">
                </div>
                <div class="animate__animated animate__fadeInUp">
                    <h2 class="fw-bold text-dark mb-2">{{ $foto->judul_foto }}</h2>
                    <p class="text-muted lead" style="font-size: 1rem;">{{ $foto->deskripsi_foto }}</p>
                    
                    <div class="uploader-info">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person-fill text-success"></i>
                        </div>
                        <div>
                            <p class="mb-0 small text-secondary">Kontributor</p>
                            <p class="mb-0 fw-bold text-dark">{{ $foto->user->nama_lengkap }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card detail-card shadow-sm">
                    <div class="card-body p-4 d-flex flex-column" style="height: 100%;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0"><i class="bi bi-chat-left-text me-2 text-success"></i>Komentar</h5>
                            <span class="badge bg-success rounded-pill">{{ $foto->komentars->count() }}</span>
                        </div>
                        
                        <div class="comment-box flex-grow-1">
                            @forelse($foto->komentars as $komentar)
                                <div class="comment-item animate__animated animate__fadeInRight">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="fw-bold text-success small">@ {{ $komentar->user->username }}</span>
                                        <span class="text-muted small" style="font-size: 0.65rem;">
                                            <i class="bi bi-clock me-1"></i>{{ $komentar->tanggal_komentar }}
                                        </span>
                                    </div>
                                    <p class="mb-0 text-dark small">{{ $komentar->isi_komentar }}</p>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="bi bi-chat-dots text-light-green display-4 d-block mb-2" style="color: #d1fae5;"></i>
                                    <p class="text-muted small">Belum ada diskusi. Jadilah yang pertama!</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-4">
                            <form action="{{ route('foto.komentar', $foto->foto_id) }}" method="POST">
                                @csrf
                                <div class="input-group gap-2">
                                    <input type="text" name="isi_komentar" class="form-control input-comment" placeholder="Tulis pendapatmu..." required>
                                    <button class="btn btn-send" type="submit">
                                        <i class="bi bi-send-fill"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>