<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Album | GaleriRoni</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); 
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }

        .navbar { 
            background: white !important; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            background: -webkit-linear-gradient(#4facfe, #00f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .container { margin-top: 40px; }

        .card-album { 
            border: none; 
            border-radius: 20px; 
            transition: all 0.3s ease; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
            background: white;
        }

        .card-album:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 12px 25px rgba(0,0,0,0.1); 
        }

        .btn-primary {
            background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
            border: none;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            box-shadow: 0 5px 12px rgba(79, 172, 254, 0.4);
            transform: scale(1.02);
        }

        .btn-outline-primary {
            border: 2px solid #4facfe;
            color: #4facfe;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-outline-primary:hover {
            background: #4facfe;
            border-color: #4facfe;
        }

        .album-icon-wrapper {
            width: 50px;
            height: 50px;
            background: rgba(79, 172, 254, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4facfe;
            margin-bottom: 15px;
        }

        .badge-count {
            background: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 8px;
        }

        .btn-delete {
            color: #ff6b6b;
            transition: 0.2s;
            border: none;
            background: none;
        }

        .btn-delete:hover {
            color: #ee5253;
            transform: scale(1.2);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/foto') }}">
                <i class="fa-solid fa-camera-retro me-2"></i>GaleriRoni
            </a>
            <div class="d-flex gap-2">
                <a href="{{ url('/foto') }}" class="btn btn-outline-primary btn-sm px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Galeri
                </a>
                <a href="{{ url('/album/create') }}" class="btn btn-primary btn-sm px-3">
                    <i class="fa-solid fa-plus me-1"></i> Album Baru
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex flex-column mb-4">
            <h3 class="fw-bold mb-1">Koleksi Album Saya</h3>
            <p class="text-muted">Kelola folder foto Anda dengan lebih mudah</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            @forelse($albums as $album)
            <div class="col-md-4 mb-4">
                <div class="card card-album h-100 p-4">
                    <div class="card-body p-0">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="album-icon-wrapper">
                                <i class="fa-solid fa-folder-open fs-4"></i>
                            </div>
                            <form action="{{ route('album.destroy', $album->album_id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Hapus album ini?')">
                                    <i class="fa-solid fa-trash-can fs-5"></i>
                                </button>
                            </form>
                        </div>
                        
                        <h5 class="card-title fw-bold mt-2 text-dark">{{ $album->nama_album }}</h5>
                        <p class="text-muted small mb-4" style="min-height: 40px;">
                            {{ Str::limit($album->deskripsi, 80) }}
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="badge-count small">
                                <i class="fa-regular fa-image me-1"></i> {{ $album->fotos_count }} Foto
                            </span>
                            <a href="{{ route('album.show', $album->album_id) }}" class="text-primary text-decoration-none small fw-bold">
                                Lihat Album <i class="fa-solid fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <div class="mb-3">
                    <i class="fa-solid fa-folder-plus text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                </div>
                <h5 class="text-muted">Kamu belum memiliki album.</h5>
                <a href="{{ url('/album/create') }}" class="btn btn-primary mt-3 px-4 py-2">
                    Mulai Buat Album Pertama
                </a>
            </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>