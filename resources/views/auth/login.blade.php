<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | GaleriRoni</title>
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
        .card-login { border: none; border-radius: 24px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: white; overflow: hidden; }
        .login-header { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 50px 20px; color: white; text-align: center; }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #495057; }
        .input-group-text { background-color: #f8f9fa; border-right: none; color: #4facfe; border-radius: 12px 0 0 12px; }
        .form-control { border-radius: 12px; padding: 12px 15px; border: 1px solid #dee2e6; }
        .has-icon .form-control { border-left: none; border-radius: 0 12px 12px 0; }
        .btn-login { background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%); border: none; color: white; font-weight: 700; border-radius: 12px; padding: 14px; transition: 0.3s; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(79, 172, 254, 0.3); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card card-login">
                    <div class="login-header">
                        <i class="fa-solid fa-camera-retro fs-1 mb-3"></i>
                        <h3 class="fw-bold mb-1">Selamat Datang</h3>
                        <p class="mb-0 opacity-75">Masuk ke akun GaleriRoni Anda</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        {{-- Menampilkan Error Jika Login Gagal --}}
                        @if($errors->any())
                            <div class="alert alert-danger border-0 small rounded-3 mb-4">
                                <i class="fa-solid fa-circle-exclamation me-2"></i> Username atau password salah.
                            </div>
                        @endif

                        <form action="{{ url('/login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <div class="input-group has-icon">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <div class="input-group has-icon">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-3">Masuk Sekarang</button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="small text-muted">Belum punya akun? <a href="{{ url('/register') }}" class="text-decoration-none fw-bold text-primary">Daftar di sini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>