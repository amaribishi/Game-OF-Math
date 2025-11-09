<?php
// config.php - Vendos këtë në fillim të register.php ose në skedar të veçantë
$servername = "127.0.0.1";
$db_username = "root"; // Ndryshova emrin e variables për të shmangur konfliktin
$password = "";
$dbname = "math_challenge";

// Krijo lidhjen
$conn = new mysqli($servername, $db_username, $password, $dbname);

// Kontrollo lidhjen
if ($conn->connect_error) {
    die("Lidhja dështoi: " . $conn->connect_error);
}

// Vendos encoding
$conn->set_charset("utf8mb4");

// Kontrollo nëse tabela users ekziston, nëse jo krijoje
$check_table = $conn->query("SHOW TABLES LIKE 'users'");
if ($check_table->num_rows == 0) {
    // Krijo tabelën
    $create_table = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if (!$conn->query($create_table)) {
        die("Gabim në krijimin e tabelës: " . $conn->error);
    }
}
$check_table->close();

// Procesimi i formës
$error = "";
$success = "";
$username = ""; // Shtova këtë për të inicializuar variablin
$email = "";    // Shtova këtë për të inicializuar variablin

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    
    // Validimi i të dhënave
    if (empty($username) || empty($email) || empty($password)) {
        $error = "Ju lutem plotësoni të gjitha fushat!";
    } elseif (strlen($username) < 3) {
        $error = "Emri i përdoruesit duhet të ketë të paktën 3 karaktere!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Ju lutem shkruani një email të vlefshëm!";
    } elseif (strlen($password) < 6) {
        $error = "Fjalëkalimi duhet të ketë të paktën 6 karaktere!";
    } else {
        // Kontrollo nëse ekziston përdoruesi
        $check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows > 0) {
            $error = "Ky përdorues ose email ekziston tashmë!";
        } else {
            // Fjalëkalimi ruhet me hash
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Shto përdoruesin e ri
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = "Regjistrimi u krye me sukses! Tani mund të hyni në llogarinë tuaj.";
                // Reset form data
                $username = $email = $password = "";
            } else {
                $error = "Gabim gjatë regjistrimit: " . $stmt->error;
            }
            
            $stmt->close();
        }
        $check->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regjistrohu - Math Challenge</title>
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
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px 25px;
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 8px;
            font-weight: 700;
            position: relative;
        }

        .header p {
            font-size: 16px;
            opacity: 0.9;
            position: relative;
        }

        .form-container {
            padding: 40px 30px 30px;
        }

        .input-group {
            margin-bottom: 25px;
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2d3748;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .input-group input:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #718096;
            cursor: pointer;
            font-size: 14px;
            padding: 5px;
        }

        .password-toggle:hover {
            color: #667eea;
        }

        .password-strength {
            height: 6px;
            background-color: #e2e8f0;
            margin-top: 8px;
            border-radius: 3px;
            overflow: hidden;
        }

        .strength-meter {
            height: 100%;
            width: 0;
            transition: all 0.4s ease;
            border-radius: 3px;
        }

        .strength-weak { background-color: #e53e3e; }
        .strength-medium { background-color: #dd6b20; }
        .strength-strong { background-color: #38a169; }

        .strength-text {
            font-size: 12px;
            color: #718096;
            margin-top: 5px;
            text-align: right;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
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
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
            color: #718096;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .message {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error-message {
            background: rgba(229, 62, 62, 0.1);
            color: #c53030;
            border-left: 4px solid #e53e3e;
        }

        .success-message {
            background: rgba(72, 187, 120, 0.1);
            color: #276749;
            border-left: 4px solid #38a169;
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .features {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
        }

        .feature {
            text-align: center;
            color: #718096;
            font-size: 12px;
        }

        .feature-icon {
            font-size: 20px;
            margin-bottom: 5px;
            display: block;
        }

        @media (max-width: 480px) {
            .container {
                max-width: 100%;
                margin: 10px;
            }
            
            .form-container {
                padding: 30px 20px 20px;
            }
            
            .header {
                padding: 25px 20px;
            }
            
            .header h1 {
                font-size: 28px;
            }
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧮 Regjistrohu</h1>
            <p>Bashohu në Math Challenge!</p>
        </div>
        
        <div class="form-container">
            <!-- Mesazhet e suksesit dhe gabimit -->
            <?php if (!empty($error)): ?>
                <div class="message error-message" id="serverError">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="message success-message" id="serverSuccess">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form id="registerForm" action="register.php" method="POST">
                <div class="input-group">
                    <label for="username">Emri i Përdoruesit</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" 
                        placeholder="Shkruaj emrin tënd"
                        required
                    >
                </div>
                
                <div class="input-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" 
                        placeholder="email@shembull.com"
                        required
                    >
                </div>
                
                <div class="input-group">
                    <label for="password">Fjalëkalimi</label>
                    <div class="password-container">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Shkruaj fjalëkalimin"
                            required
                        >
                        <button type="button" class="password-toggle" id="togglePassword">Shfaq</button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-meter" id="passwordStrength"></div>
                    </div>
                    <div class="strength-text" id="strengthText">Forca e fjalëkalimit</div>
                </div>
                
                <button type="submit" class="btn" id="submitBtn">
                    <span id="btnText">Regjistrohu</span>
                </button>
                
                <div class="login-link">
                    Ke tashmë një llogari? <a href="login.php">Hyr në llogari</a>
                </div>
            </form>

            <div class="form-footer">
                <div class="features">
                    <div class="feature">
                        <span class="feature-icon">🎯</span>
                        <div>Luaj & Mëso</div>
                    </div>
                    <div class="feature">
                        <span class="feature-icon">🏆</span>
                        <div>Shpallet Fitues</div>
                    </div>
                    <div class="feature">
                        <span class="feature-icon">⚡</span>
                        <div>Përvojë Interaktive</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const passwordStrength = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('strengthText');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');

            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                togglePassword.textContent = type === 'password' ? 'Shfaq' : 'Fsheh';
            });

            // Kontrolli i forcës së fjalëkalimit
            passwordInput.addEventListener('input', function() {
                const password = passwordInput.value;
                let strength = 0;
                let message = 'Forca e fjalëkalimit';
                let strengthClass = '';
                
                if (password.length >= 8) strength += 25;
                if (/[a-z]/.test(password)) strength += 25;
                if (/[A-Z]/.test(password)) strength += 25;
                if (/[0-9]/.test(password)) strength += 25;
                if (/[^a-zA-Z0-9]/.test(password)) strength += 25;
                
                strength = Math.min(strength, 100);
                
                passwordStrength.style.width = strength + '%';
                
                if (password.length === 0) {
                    message = 'Forca e fjalëkalimit';
                    strengthClass = '';
                } else if (strength < 50) {
                    message = 'Dobët';
                    strengthClass = 'strength-weak';
                } else if (strength < 75) {
                    message = 'Mesatar';
                    strengthClass = 'strength-medium';
                } else {
                    message = 'I fortë';
                    strengthClass = 'strength-strong';
                }
                
                passwordStrength.className = 'strength-meter ' + strengthClass;
                strengthText.textContent = message;
            });

            // Validimi i formës para dërgimit
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Validimi i emrit të përdoruesit
                const username = document.getElementById('username').value.trim();
                if (username.length < 3) {
                    isValid = false;
                }
                
                // Validimi i email-it
                const email = document.getElementById('email').value.trim();
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(email)) {
                    isValid = false;
                }
                
                // Validimi i fjalëkalimit
                const password = document.getElementById('password').value;
                if (password.length < 6) {
                    isValid = false;
                }
                
                if (isValid) {
                    // Shfaq loading state
                    submitBtn.disabled = true;
                    btnText.innerHTML = '<span class="loading"></span> Po regjistrohet...';
                }
            });

            // Fshi mesazhet e serverit pas 5 sekondash
            const serverError = document.getElementById('serverError');
            const serverSuccess = document.getElementById('serverSuccess');
            
            if (serverSuccess) {
                setTimeout(() => {
                    serverSuccess.style.display = 'none';
                }, 5000);
            }
            
            if (serverError) {
                setTimeout(() => {
                    serverError.style.display = 'none';
                }, 5000);
            }
        });
    </script>
</body>
</html>