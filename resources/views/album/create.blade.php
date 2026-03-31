<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Album Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); 
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
        }
        
        .form-card { 
            max-width: 550px; 
            margin: 60px auto; 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
        }

        .form-label {
            color: #495057;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 0.25 row rgba(79, 172, 254, 0.25);
        }

        .btn-primary {
            background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
            border: none;
            font-weight: 600;
            border-radius: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
            background: linear-gradient(to right, #00f2fe 0%, #4facfe 100%);
        }

        .btn-light {
            background: #f8f9fa;
            color: #6c757d;
            border-radius: 10px;
            font-weight: 600;
        }

        .header-icon {
            font-size: 2.5rem;
            color: #4facfe;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="text-center">
                <div class="header-icon">
                    <i class="fa-solid fa-images"></i>
                </div>
                <h4 class="fw-bold mb-1">Buat Album Baru</h4>
                <p class="text-muted mb-4 small">Simpan momen berharga Anda dalam satu wadah.</p>
            </div>

            <form action="{{ route('album.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="fa-solid fa-tag me-1"></i> Nama Album
                    </label>
                    <input type="text" name="nama_album" class="form-control" placeholder="Contoh: Liburan Musim Panas 2024" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        <i class="fa-solid fa-pen-nib me-1"></i> Deskripsi Album
                    </label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Ceritakan sedikit tentang koleksi foto ini..." required></textarea>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary py-3">
                        <i class="fa-solid fa-cloud-arrow-up me-2"></i> Simpan Album
                    </button>
                    <a href="{{ url('/album') }}" class="btn btn-light py-3">
                        <i class="fa-solid fa-xmark me-2"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>