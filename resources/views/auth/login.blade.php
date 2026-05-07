<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
        }
        .login-header h3 {
            margin: 0;
            font-weight: 700;
        }
        .login-header p {
            margin: 8px 0 0;
            opacity: 0.85;
            font-size: 14px;
        }
        .login-body {
            padding: 35px 30px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            color: #ffffff;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #0a58ca, #084298);
            color: #ffffff;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            border-radius: 8px 0 0 8px;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 8px 8px 0;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <i class="bi bi-building" style="font-size: 48px;"></i>
            <h3>Sistem Manajemen Karyawan</h3>
            <p>Silakan masuk untuk melanjutkan</p>
        </div>
        <div class="login-body">
            <div id="alertError" class="alert alert-danger d-none" role="alert"></div>

            <form id="formLogin">
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" placeholder="Masukkan email" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" placeholder="Masukkan password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-login" id="btnLogin">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>
        </div>
    </div>

    <script>
        const API_URL = '{{ url("/api") }}';

        document.addEventListener('DOMContentLoaded', function() {
            const token = localStorage.getItem('access_token');
            if (token) {
                window.location.href = '{{ route("dashboard") }}';
                return;
            }

            document.getElementById('formLogin').addEventListener('submit', async function(e) {
                e.preventDefault();

                const btnLogin = document.getElementById('btnLogin');
                const alertError = document.getElementById('alertError');

                btnLogin.disabled = true;
                btnLogin.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
                alertError.classList.add('d-none');

                try {
                    const response = await fetch(API_URL + '/login', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            email: document.getElementById('email').value,
                            password: document.getElementById('password').value,
                        }),
                    });

                    const result = await response.json();

                    if (result.status) {
                        localStorage.setItem('access_token', result.data.access_token);
                        window.location.href = '{{ route("dashboard") }}';
                    } else {
                        alertError.textContent = result.message;
                        alertError.classList.remove('d-none');
                    }
                } catch (error) {
                    alertError.textContent = 'Terjadi kesalahan koneksi';
                    alertError.classList.remove('d-none');
                }

                btnLogin.disabled = false;
                btnLogin.innerHTML = '<i class="bi bi-box-arrow-in-right"></i> Masuk';
            });
        });
    </script>
</body>
</html>
