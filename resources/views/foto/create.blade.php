<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Foto Baru | Galeri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-emerald: #10b981;
            --soft-emerald: #dcfce7;
        }

        body { 
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .form-container { 
            max-width: 600px; 
            margin: auto; 
            background: white; 
            padding: 40px; 
            border-radius: 30px; 
            box-shadow: 0 20px 40px rgba(6, 78, 59, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.1);
        }

        .form-label { font-weight: 700; color: #334155; font-size: 0.85rem; letter-spacing: 0.5px; }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 18px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            background: white;
            border-color: var(--primary-emerald);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        .btn-emerald {
            background-color: var(--primary-emerald);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-emerald:hover { background-color: #059669; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2); }

        .upload-info {
            background: #fff1f2;
            color: #be123c;
            padding: 10px;
            border-radius: 10px;
            font-size: 0.75rem;
            margin-top: 8px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container animate__animated animate__zoomIn">
            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">Unggah Karya Foto</h3>
                <p class="text-muted">Bagikan momen terbaikmu dengan dunia.</p>
            </div>

            <form action="{{ route('foto.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-uppercase">Judul Karya</label>
                    <input type="text" name="judul_foto" class="form-control" required placeholder="Masukkan judul foto...">
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-uppercase">Deskripsi</label>
                    <textarea name="deskripsi_foto" class="form-control" rows="3" required placeholder="Ceritakan kisah di balik foto ini..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label text-uppercase">Pilih Album</label>
                    <select name="album_id" class="form-select" required>
                        <option value="" selected disabled>-- Pilih Album Tujuan --</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->album_id }}">{{ $album->nama_album }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="form-label text-uppercase">File Gambar</label>
                    <input type="file" name="lokasi_file" class="form-control" required>
                    <span class="upload-info">
                        <i class="bi bi-info-circle me-1"></i> JPG, PNG, JPEG (Maks. 2MB)
                    </span>
                </div>

                <div class="row g-3">
                    <div class="col-8">
                        <button type="submit" class="btn btn-emerald w-100 shadow-sm">Simpan Ke Galeri</button>
                    </div>
                    <div class="col-4">
                        <a href="{{ url('/foto') }}" class="btn btn-light w-100 py-3 rounded-3 text-secondary fw-bold" style="border-radius:12px;">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>