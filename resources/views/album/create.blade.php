<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Album Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-green: #10b981;
            --soft-green: #dcfce7;
        }

        body { 
            background: #f0fdf4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-card { 
            width: 100%;
            max-width: 450px; 
            background: white; 
            padding: 40px; 
            border-radius: 24px; 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            border: 1px solid rgba(16, 185, 129, 0.1);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #f1f5f9;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        .btn-save {
            background-color: var(--primary-green);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-save:hover {
            background-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
        }

        .btn-cancel {
            background: #f8fafc;
            color: #64748b;
            border-radius: 12px;
            padding: 14px;
            text-decoration: none;
            text-align: center;
            font-weight: 500;
            display: block;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center">
        <div class="form-card animate__animated animate__zoomIn">
            <div class="text-center mb-4">
                <div class="d-inline-block p-3 rounded-circle mb-3" style="background: var(--soft-green);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#10b981" viewBox="0 0 16 16">
                        <path d="M1 4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4zm5 0v1h4V4H6z"/>
                    </svg>
                </div>
                <h4 class="fw-bold m-0">Buat Album Baru</h4>
                <p class="text-muted small">Kelompokkan foto-foto favorit Anda</p>
            </div>

            <form action="{{ route('album.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.5px; color: #64748b;">Nama Album</label>
                    <input type="text" name="nama_album" class="form-control" placeholder="Liburan ke Bali..." required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase" style="letter-spacing: 0.5px; color: #64748b;">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Ceritakan sedikit tentang album ini..." required></textarea>
                </div>
                
                <div class="d-grid gap-3">
                    <button type="submit" class="btn btn-save">Simpan Album</button>
                    <a href="{{ url('/album') }}" class="btn btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>