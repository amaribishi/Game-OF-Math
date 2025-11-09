<?php
session_start();
include 'config.php';

// Kontrollo nëse përdoruesi është kyçur tashmë
if (isset($_SESSION['user_id'])) {
    header('Location: welcome.php');
    exit();
}

// Përpunimi i formës së login-it
$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validimi
    if (empty($username) || empty($password)) {
        $error = 'Ju lutem plotësoni të gjitha fushat';
    } else {
        try {
            // Kontrollo nëse përdoruesi ekziston në databazë
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username OR email = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                // Verifiko fjalëkalimin
                if (password_verify($password, $user['password'])) {
                    // Login i suksesshëm
                    $_SESSION['user_id'] = $user['username']; // Përdor username si ID
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['logged_in'] = true;
                    
                    header('Location: welcome.php');
                    exit();
                } else {
                    $error = 'Emri i përdoruesit ose fjalëkalimi janë të pasaktë';
                }
            } else {
                $error = 'Emri i përdoruesit ose fjalëkalimi janë të pasaktë';
            }
        } catch (PDOException $e) {
            $error = 'Gabim në server. Ju lutem provoni përsëri.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hyr në Lojë - Math Challenge</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
            position: relative;
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
            position: relative;
        }

        .math-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
            position: relative;
        }

        .form-container {
            padding: 40px;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-field {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: #f9fafb;
        }

        .input-field:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
            background-color: white;
        }

        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
        }

        .input-icon:hover {
            color: #4f46e5;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #374151;
        }

        .remember-me input {
            width: 18px;
            height: 18px;
            accent-color: #4f46e5;
        }

        .forgot-password {
            color: #4f46e5;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: #7c3aed;
            text-decoration: underline;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 70, 229, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .auth-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 15px;
            color: #6b7280;
        }

        .auth-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: color 0.3s;
        }

        .auth-link a:hover {
            color: #7c3aed;
            text-decoration: underline;
        }

        .error-message {
            color: #dc2626;
            font-size: 14px;
            margin-top: 8px;
            display: <?php echo $error ? 'flex' : 'none'; ?>;
            align-items: center;
            gap: 8px;
            background-color: #fef2f2;
            padding: 12px 16px;
            border-radius: 10px;
            border-left: 4px solid #dc2626;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .success-message {
            color: #059669;
            font-size: 14px;
            margin-top: 8px;
            display: none;
            align-items: center;
            gap: 8px;
            background-color: #f0fdf4;
            padding: 12px 16px;
            border-radius: 10px;
            border-left: 4px solid #059669;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            border-radius: 2px;
            background: #e5e7eb;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        @media (max-width: 480px) {
            .container {
                max-width: 100%;
                border-radius: 15px;
            }
            
            .form-container {
                padding: 30px 25px;
            }
            
            .header {
                padding: 30px 25px;
            }
            
            .header h1 {
                font-size: 28px;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <i class="math-icon fas fa-calculator"></i>
            <h1>Hyr në Lojë</h1>
            <p>Bashohu në Math Challenge!</p>
        </div>
        
        <div class="form-container">
            <form method="POST" action="">
                <?php if ($error): ?>
                    <div class="error-message" id="serverError">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>
                
                <div class="input-group">
                    <label class="input-label" for="username">
                        <i class="fas fa-user"></i> EMRI I PËRDORUESIT OSE EMAIL
                    </label>
                    <input type="text" id="username" name="username" class="input-field" 
                           value="<?php echo htmlspecialchars($username); ?>" 
                           placeholder="Shkruaj emrin tënd" required>
                    <div class="error-message" id="usernameError"></div>
                </div>
                
                <div class="input-group">
                    <label class="input-label" for="password">
                        <i class="fas fa-lock"></i> FJALËKALIMI
                    </label>
                    <div class="input-with-icon">
                        <input type="password" id="password" name="password" class="input-field" 
                               placeholder="Shkruaj fjalëkalimin" required>
                        <button type="button" class="input-icon" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="error-message" id="passwordError"></div>
                </div>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Mbaj mend</span>
                    </label>
                    <a href="forgot_password.php" class="forgot-password">
                        Harrove fjalëkalimin?
                    </a>
                </div>
                
                <button type="submit" class="btn" id="loginBtn">
                    <span id="btnText">
                        <i class="fas fa-sign-in-alt"></i> HYR
                    </span>
                </button>
                
                <div class="auth-link">
                    Nuk ke llogari? 
                    <a href="register.php">Regjistrohu</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const usernameError = document.getElementById('usernameError');
            const passwordError = document.getElementById('passwordError');
            const serverError = document.getElementById('serverError');
            const loginBtn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            
            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                const icon = togglePassword.querySelector('i');
                icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
            });
            
            // Validimi në anën e klientit
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Validimi i emrit të përdoruesit
                const username = document.getElementById('username').value.trim();
                if (username.length < 3) {
                    usernameError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Emri i përdoruesit duhet të ketë të paktën 3 karaktere';
                    usernameError.style.display = 'flex';
                    isValid = false;
                } else {
                    usernameError.style.display = 'none';
                }
                
                // Validimi i fjalëkalimit
                const password = document.getElementById('password').value;
                if (password.length < 1) {
                    passwordError.innerHTML = '<i class="fas fa-exclamation-circle"></i> Ju lutem shkruani fjalëkalimin';
                    passwordError.style.display = 'flex';
                    isValid = false;
                } else {
                    passwordError.style.display = 'none';
                }
                
                if (isValid) {
                    // Fshi mesazhin e gabimit nga serveri nëse ekziston
                    if (serverError) {
                        serverError.style.display = 'none';
                    }
                    
                    // Shfaq loading state
                    loginBtn.disabled = true;
                    btnText.innerHTML = '<span class="loading"></span> Po hyr...';
                } else {
                    e.preventDefault();
                }
            });
            
            // Pastro gabimet kur përdoruesi fillon të shkruaj
            const inputs = form.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    const errorElement = this.id === 'username' ? usernameError : passwordError;
                    if (errorElement) {
                        errorElement.style.display = 'none';
                    }
                    
                    // Rivendos butonin nëse ishte disabled
                    if (loginBtn.disabled) {
                        loginBtn.disabled = false;
                        btnText.innerHTML = '<i class="fas fa-sign-in-alt"></i> HYR';
                    }
                });
            });
        });
    </script>
</body>
</html>