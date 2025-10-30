<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 20px; position: relative; overflow: hidden;
        }

        body::before {
            content: ''; position: absolute; inset: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="%23ffffff10" points="0,1000 1000,0 1000,1000"/></svg>');
            background-size: cover; z-index: 0;
        }

        .floating-books {
            position: absolute; font-size: 24px; opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }
        .floating-books:nth-child(1) { top: 10%; left: 5%; animation-delay: 0s; }
        .floating-books:nth-child(2) { top: 20%; right: 10%; animation-delay: 1s; }
        .floating-books:nth-child(3) { bottom: 30%; left: 15%; animation-delay: 2s; }
        .floating-books:nth-child(4) { bottom: 15%; right: 5%; animation-delay: 3s; }

        @keyframes float { 
            0%, 100% { transform: translateY(0); } 
            50% { transform: translateY(-20px); } 
        }

        .login-container {
            display: flex; width: 100%; max-width: 900px;
            background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(15px);
            border-radius: 20px; overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative; z-index: 1;
        }

        /* Tombol X */
        .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 1.2rem;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .close-btn:hover {
            background: rgba(255, 255, 255, 0.4);
            transform: scale(1.1);
        }

        /* Tombol Kembali */
        .back-btn {
            position: absolute;
            top: 15px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 1.2rem;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            transition: all 0.3s ease;
        }
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.4);
            transform: scale(1.1);
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
            padding: 50px;
            display: flex; flex-direction: column; justify-content: center;
            color: white; position: relative; overflow: hidden;
        }

        .login-left h1 { font-size: 2.5rem; margin-bottom: 15px; z-index: 1; position: relative; }
        .login-left p { font-size: 1.1rem; opacity: 0.9; margin-bottom: 30px; z-index: 1; position: relative; }

        .features { list-style: none; z-index: 1; position: relative; }
        .features li { margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .features i { background: rgba(255, 255, 255, 0.2); width: 30px; height: 30px;
                      border-radius: 50%; display: flex; align-items: center; justify-content: center; }

        .login-right {
            flex: 1; padding: 50px; background: white;
            display: flex; flex-direction: column; justify-content: center;
        }

        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header h2 { color: #333; font-size: 2rem; margin-bottom: 10px; }
        .login-header p { color: #666; }

        .login-form { display: flex; flex-direction: column; gap: 20px; }
        .form-group { position: relative; }
        .form-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #888; }

        .form-group input {
            width: 100%; padding: 15px 15px 15px 45px;
            border: 1px solid #ddd; border-radius: 10px;
            font-size: 1rem; transition: all 0.3s ease;
        }
        .form-group input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            outline: none;
        }

        .remember-forgot {
            display: flex; justify-content: space-between; align-items: center;
            font-size: 0.9rem;
        }
        .forgot { color: #667eea; text-decoration: none; }
        .forgot:hover { text-decoration: underline; }

        .login-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; border: none; padding: 15px;
            border-radius: 10px; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .login-btn:hover { transform: translateY(-2px); box-shadow: 0 7px 15px rgba(102, 126, 234, 0.4); }

        .register-link { text-align: center; margin-top: 20px; color: #666; }
        .register-link a { color: #667eea; text-decoration: none; font-weight: 600; }
        .register-link a:hover { text-decoration: underline; }

        .error-message, .success-message {
            padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center;
            border-left: 4px solid;
        }
        .error-message { background: rgba(255,107,107,0.1); color: #e74c3c; border-color: #e74c3c; }
        .success-message { background: rgba(46,204,113,0.1); color: #27ae60; border-color: #27ae60; }

        @media (max-width: 768px) {
            .login-container { flex-direction: column; }
            .login-left, .login-right { padding: 30px; }
            .floating-books { display: none; }
        }
    </style>
</head>
<body>
    <div class="floating-books">📚</div>
    <div class="floating-books">📖</div>
    <div class="floating-books">🔖</div>
    <div class="floating-books">📕</div>

    <div class="login-container">

        <!-- Tombol kembali -->
        <button class="back-btn" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>

        <!-- Tombol tutup -->
        <button class="close-btn" onclick="window.location.href='buku1.php'">
            <i class="fas fa-times"></i>
        </button>

        <div class="login-left">
            <h1>Selamat Datang Kembali!</h1>
            <p>Masuk ke akun Anda untuk mengakses koleksi buku digital kami.</p>
            <ul class="features">
                <li><i class="fas fa-check"></i> Akses ke ribuan buku digital</li>
                <li><i class="fas fa-check"></i> Pinjam buku dengan mudah</li>
                <li><i class="fas fa-check"></i> Simpan buku favorit</li>
                <li><i class="fas fa-check"></i> Riwayat peminjaman lengkap</li>
            </ul>
        </div>
        
        <div class="login-right">
            <div class="login-header">
                <h2>Masuk ke Akun</h2>
                <p>Silakan masukkan detail login Anda</p>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['registered']) && $_GET['registered'] == 'true'): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> Registrasi berhasil! Silakan login.
                </div>
            <?php endif; ?>
            
            <form method="post" class="login-form">
                <div class="form-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                
                <div class="form-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                
                <div class="remember-forgot">
                    <label class="remember">
                        <input type="checkbox"> Ingat saya
                    </label>
                    <a href="#" class="forgot">Lupa password?</a>
                </div>
                
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            
            <div class="register-link">
                <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>
