<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            /* Variabel mode terang */
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #333333;
            --text-secondary: #666666;
            --border-color: #e0e0e0;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --input-bg: #f8f9fa;
            --transition: all 0.3s ease;
        }

        /* Variabel mode gelap */
        .dark-mode {
            --primary-color: #5d7cf0;
            --primary-dark: #4a68e6;
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --text-color: #f0f0f0;
            --text-secondary: #b0b0b0;
            --border-color: #333333;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            --input-bg: #2a2a2a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: var(--transition);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            transition: var(--transition);
        }

        .container {
            width: 100%;
            max-width: 450px;
            padding: 0 20px;
        }

        .login-card {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 40px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color), #7209b7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 28px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            color: var(--text-color);
        }

        .header p {
            color: var(--text-secondary);
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
        }

        .input-container {
            position: relative;
        }

        .input-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 18px;
            z-index: 1;
        }

        .input-container input {
            width: 100%;
            padding: 16px 50px 16px 50px;
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            font-size: 16px;
            background-color: var(--input-bg);
            color: var(--text-color);
        }

        .input-container input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        }

        .password-toggle {
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 18px;
            z-index: 2;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
            transform: none;
        }

        .mode-toggle {
            position: absolute;
            top: 30px;
            right: 30px;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 50px;
            width: 60px;
            height: 30px;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 0 5px;
        }

        .toggle-circle {
            width: 22px;
            height: 22px;
            background-color: var(--primary-color);
            border-radius: 50%;
            transform: translateX(0);
        }

        .dark-mode .toggle-circle {
            transform: translateX(30px);
        }

        .toggle-icon {
            position: absolute;
            left: 8px;
            color: #f1c40f;
            font-size: 14px;
        }

        .toggle-icon.moon {
            left: auto;
            right: 8px;
            color: #b0b0b0;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: var(--text-secondary);
            font-size: 14px;
        }

        .footer a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Animasi loading untuk spinner */
        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 25px;
            }

            .header h1 {
                font-size: 24px;
            }

            .mode-toggle {
                top: 20px;
                right: 20px;
            }
        }

        /* Animasi untuk logo saat hover */
        .logo:hover {
            transform: rotate(15deg);
        }

        /* Hilangkan ikon bawaan browser (Chrome, Edge, Safari) */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none;
        }

        input[type="password"]::-webkit-credentials-auto-fill-button,
        input[type="password"]::-webkit-clear-button,
        input[type="password"]::-webkit-inner-spin-button,
        input[type="password"]::-webkit-outer-spin-button {
            display: none;
            appearance: none;
        }
    </style>
</head>

<body>
    <div class="mode-toggle" id="modeToggle">
        <i class="fas fa-sun toggle-icon"></i>
        <i class="fas fa-moon toggle-icon moon"></i>
        <div class="toggle-circle"></div>
    </div>

    @if (session('error'))
        <script>
            // Fungsi untuk mendapatkan tema saat ini
            function getCurrentTheme() {
                return document.body.classList.contains('dark-mode') ? 'dark' : 'light';
            }

            // Konfigurasi SweetAlert berdasarkan tema
            const swalTheme = getCurrentTheme() === 'dark' ? 'dark' : 'light';
            const swalBackground = getCurrentTheme() === 'dark' ? '#1e1e1e' : '#ffffff';
            const swalTextColor = getCurrentTheme() === 'dark' ? '#f0f0f0' : '#333333';

            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '{{ session('error') }}',
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: getCurrentTheme() === 'dark' ? '#5d7cf0' : '#4361ee',
                background: swalBackground,
                color: swalTextColor,
                customClass: {
                    popup: 'swal2-popup-custom',
                    title: 'swal2-title-custom',
                    confirmButton: 'swal2-confirm-custom'
                }
            })
        </script>
    @endif

    <div class="container">
        <div class="login-card">
            <div class="header">
                <div class="logo">
                    <i class="fas fa-user-lock"></i>
                </div>
                <h1>Masuk ke Akun</h1>
                <p>Silakan masukkan kredensial Anda</p>
            </div>

            <form id="loginForm" method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-container">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Masukkan username" required
                            autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-btn" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>

            <div class="footer">
                <p style="margin-top: 15px; font-size: 12px;">&copy; {{ date('Y') }} Sistem Login. Villa din House.
                </p>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk mendapatkan tema saat ini
        function getCurrentTheme() {
            return document.body.classList.contains('dark-mode') ? 'dark' : 'light';
        }

        // Fungsi untuk mendapatkan konfigurasi SweetAlert berdasarkan tema
        function getSwalConfig() {
            const isDarkMode = getCurrentTheme() === 'dark';

            return {
                theme: isDarkMode ? 'dark' : 'light',
                background: isDarkMode ? '#1e1e1e' : '#ffffff',
                color: isDarkMode ? '#f0f0f0' : '#333333',
                confirmButtonColor: isDarkMode ? '#5d7cf0' : '#4361ee'
            };
        }

        // Toggle mode terang/gelap
        const modeToggle = document.getElementById('modeToggle');
        const body = document.body;

        // Cek preferensi mode pengguna
        const prefersDarkMode = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const savedMode = localStorage.getItem('themeMode');

        // Set mode awal
        if (savedMode === 'dark' || (!savedMode && prefersDarkMode)) {
            body.classList.add('dark-mode');
        }

        modeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');

            // Simpan preferensi mode ke localStorage
            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('themeMode', 'dark');
            } else {
                localStorage.setItem('themeMode', 'light');
            }
        });

        // Toggle tampilkan/sembunyikan password
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');

        passwordToggle.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Ubah ikon mata
            const eyeIcon = passwordToggle.querySelector('i');
            if (type === 'text') {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });

        // Validasi form sebelum submit
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const loginBtn = document.getElementById('loginBtn');

            // Validasi sederhana
            if (!username || !password) {
                e.preventDefault();

                const swalConfig = getSwalConfig();

                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    html: !username && !password ?
                        'Username dan password harus diisi!' :
                        !username ?
                        'Username harus diisi!' : 'Password harus diisi!',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: swalConfig.confirmButtonColor,
                    background: swalConfig.background,
                    color: swalConfig.color,
                    theme: swalConfig.theme
                });
            } else {
                // Tampilkan loading
                loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                loginBtn.disabled = true;
            }
        });

        // Fungsi untuk menampilkan error dengan SweetAlert
        function showErrorAlert(message) {
            const swalConfig = getSwalConfig();

            return Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: message,
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: swalConfig.confirmButtonColor,
                background: swalConfig.background,
                color: swalConfig.color,
                theme: swalConfig.theme
            });
        }

        // Fungsi untuk menampilkan success dengan SweetAlert
        function showSuccessAlert(message) {
            const swalConfig = getSwalConfig();

            return Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: message,
                confirmButtonText: 'OK',
                confirmButtonColor: swalConfig.confirmButtonColor,
                background: swalConfig.background,
                color: swalConfig.color,
                theme: swalConfig.theme
            });
        }

        // Fungsi untuk menampilkan info dengan SweetAlert
        function showInfoAlert(title, message) {
            const swalConfig = getSwalConfig();

            return Swal.fire({
                icon: 'info',
                title: title,
                text: message,
                confirmButtonText: 'Mengerti',
                confirmButtonColor: swalConfig.confirmButtonColor,
                background: swalConfig.background,
                color: swalConfig.color,
                theme: swalConfig.theme
            });
        }

        // Animasi untuk logo saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            const logo = document.querySelector('.logo');
            logo.style.transform = 'scale(0)';

            setTimeout(() => {
                logo.style.transition = 'transform 0.5s ease';
                logo.style.transform = 'scale(1)';
            }, 300);

            // Contoh penggunaan fungsi alert
            // showInfoAlert('Selamat Datang', 'Silakan login untuk mengakses sistem');
        });
    </script>
</body>

</html>
