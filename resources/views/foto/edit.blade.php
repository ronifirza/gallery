<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Foto | GaleriRoni</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); 
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
        }
        
        .card { 
            border: none; 
            border-radius: 24px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            background: white;
            overflow: hidden;
        }

        .edit-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 30px;
            color: white;
            text-align: center;
        }

        .img-container {
            position: relative;
            display: inline-block;
            padding: 8px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .img-preview { 
            border-radius: 10px; 
            max-height: 220px; 
            width: 100%;
            object-fit: contain;
            border: 1px solid #eee;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.15);
            border-color: #4facfe;
        }

        .btn-update {
            background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px 25px;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
            color: white;
            opacity: 0.9;
        }

        .btn-cancel {
            color: #6c757d;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-cancel:hover {
            color: #ff6b6b;
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card">
                    <div class="edit-header">
                        <i class="fa-solid fa-pen-to-square fs-1 mb-2"></i>
                        <h4 class="fw-bold mb-0">Edit Informasi Foto</h4>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('foto.update', $foto->foto_id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="text-center">
                                <label class="form-label d-block text-muted mb-2">Pratinjau Foto</label>
                                <div class="img-container">
                                    <img src="{{ asset('storage/' . $foto->lokasi_file) }}" class="img-preview" alt="Preview">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="judul_foto" class="form-label">
                                    <i class="fa-solid fa-heading me-1 text-primary"></i> Judul Foto
                                </label>
                                <input type="text" name="judul_foto" class="form-control" value="{{ $foto->judul_foto }}" placeholder="Masukkan judul baru" required>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi_foto" class="form-label">
                                    <i class="fa-solid fa-align-left me-1 text-primary"></i> Deskripsi
                                </label>
                                <textarea name="deskripsi_foto" class="form-control" rows="3" placeholder="Ceritakan tentang foto ini..." required>{{ $foto->deskripsi_foto }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="album_id" class="form-label">
                                    <i class="fa-solid fa-folder-tree me-1 text-primary"></i> Pindahkan ke Album
                                </label>
                                <select name="album_id" class="form-select" required>
                                    @foreach($albums as $album)
                                        <option value="{{ $album->album_id }}" {{ $foto->album_id == $album->album_id ? 'selected' : '' }}>
                                            {{ $album->nama_album }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <a href="{{ route('foto.index') }}" class="btn-cancel">
                                    <i class="fa-solid fa-xmark me-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-update">
                                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>