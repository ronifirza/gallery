<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | GaleriRoni</title>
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

        .card-register { 
            border: none; 
            border-radius: 24px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            background: white;
            overflow: hidden;
        }

        .register-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            padding: 40px 20px;
            color: white;
            text-align: center;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #495057;
            margin-bottom: 8px;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            color: #4facfe;
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(79, 172, 254, 0.15);
            border-color: #4facfe;
        }

        .has-icon .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        .btn-register {
            background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
            font-weight: 700;
            border-radius: 12px;
            padding: 14px;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3);
            color: white;
            opacity: 0.9;
        }

        .login-link {
            color: #4facfe;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        .alert-custom {
            border-radius: 12px;
            border: none;
            background-color: #fff5f5;
            color: #e53e3e;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card card-register">
                    <div class="register-header">
                        <i class="fa-solid fa-user-plus fs-1 mb-3"></i>
                        <h3 class="fw-bold mb-1">Buat Akun Baru</h3>
                        <p class="mb-0 opacity-75">Bergabunglah dengan komunitas GaleriRoni</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        @if ($errors->any())
                            <div class="alert alert-custom py-3 mb-4 shadow-sm">
                                <div class="d-flex">
                                    <i class="fa-solid fa-circle-exclamation mt-1 me-3"></i>
                                    <ul class="mb-0 small ps-0" style="list-style: none;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form action="{{ url('/register') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <div class="input-group has-icon">
                                        <span class="input-group-text"><i class="fa-solid fa-at"></i></span>
                                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="username" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <div class="input-group has-icon">
                                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-group has-icon">
                                    <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
                                    <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" placeholder="Nama sesuai identitas" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group has-icon">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 5 karakter" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Alamat</label>
                                <div class="input-group">
                                    <span class="input-group-text align-items-start pt-2"><i class="fa-solid fa-location-dot"></i></span>
                                    <textarea name="alamat" class="form-control" rows="3" placeholder="Tulis alamat lengkap Anda..." required>{{ old('alamat') }}</textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-register w-100 mb-3">
                                <i class="fa-solid fa-rocket me-2"></i> Daftar Sekarang
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="small text-muted mb-0">
                                Sudah punya akun? <a href="{{ url('/login') }}" class="login-link">Login di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>