<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $foto->judul_foto }} | GaleriRoni</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            background: #f0f2f5; 
            font-family: 'Inter', sans-serif;
            color: #1c1e21;
        }

        .btn-back {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            color: #4facfe;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-back:hover {
            transform: translateX(-5px);
            background: #4facfe;
            color: white;
        }

        /* Image Section */
        .img-container {
            background: #000;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            line-height: 0;
        }

        .img-detail { 
            width: 100%; 
            max-height: 600px; 
            object-fit: contain; 
            transition: transform 0.5s;
        }

        /* Sidebar & Comments */
        .card-detail {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .comment-box { 
            height: 400px; 
            overflow-y: auto; 
            padding-right: 10px;
        }

        /* Custom Scrollbar */
        .comment-box::-webkit-scrollbar {
            width: 6px;
        }
        .comment-box::-webkit-scrollbar-thumb {
            background: #dee2e6;
            border-radius: 10px;
        }

        .comment-item {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #f0f2f5;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.8rem;
        }

        .input-comment {
            border-radius: 12px;
            padding: 12px;
            border: 2px solid #f0f2f5;
            transition: 0.3s;
        }

        .input-comment:focus {
            border-color: #4facfe;
            box-shadow: none;
        }

        .btn-send {
            border-radius: 12px;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            border: none;
            padding: 0 20px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <a href="{{ url('/foto') }}" class="btn-back mb-4">
            <i class="fa-solid fa-arrow-left-long me-2"></i> Kembali ke Galeri
        </a>
        
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="img-container">
                    <img src="{{ asset('storage/'.$foto->lokasi_file) }}" class="img-detail" alt="{{ $foto->judul_foto }}">
                </div>
                <div class="mt-4 bg-white p-4 rounded-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="fw-bold mb-0">{{ $foto->judul_foto }}</h2>
                        <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">
                            <i class="fa-regular fa-calendar-lines me-1"></i> {{ $foto->tanggal_unggah }}
                        </span>
                    </div>
                    <p class="text-muted fs-5">{{ $foto->deskripsi_foto }}</p>
                    <hr class="my-4 opacity-50">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3">
                            {{ strtoupper(substr($foto->user->nama_lengkap, 0, 1)) }}
                        </div>
                        <div>
                            <p class="mb-0 small text-muted">Diunggah oleh</p>
                            <h6 class="mb-0 fw-bold">{{ $foto->user->nama_lengkap }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-detail h-100">
                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="fw-bold mb-4">
                            <i class="fa-solid fa-comments text-primary me-2"></i>
                            Komentar <span class="text-muted small">({{ $foto->komentars->count() }})</span>
                        </h5>
                        
                        <div class="comment-box flex-grow-1">
                            @forelse($foto->komentars as $komentar)
                                <div class="comment-item">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="user-avatar me-2" style="width: 25px; height: 25px; font-size: 0.6rem;">
                                            {{ strtoupper(substr($komentar->user->username, 0, 1)) }}
                                        </div>
                                        <strong class="text-dark small me-auto">{{ $komentar->user->username }}</strong>
                                        <span class="text-muted" style="font-size: 0.65rem;">
                                            {{ \Carbon\Carbon::parse($komentar->tanggal_komentar)->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="mb-0 small text-secondary" style="line-height: 1.5;">
                                        {{ $komentar->isi_komentar }}
                                    </p>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="fa-regular fa-comment-dots fs-1 text-light mb-3"></i>
                                    <p class="text-muted small">Belum ada diskusi di sini.<br>Jadilah yang pertama berkomentar!</p>
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <form action="{{ route('foto.komentar', $foto->foto_id) }}" method="POST">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="isi_komentar" class="form-control input-comment" placeholder="Tulis komentar..." required>
                                    <button class="btn btn-send text-white" type="submit">
                                        <i class="fa-solid fa-paper-plane"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>