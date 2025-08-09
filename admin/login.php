<?php
session_start();

// Check if already logged in
if (isset($_SESSION['cms_logged_in']) && $_SESSION['cms_logged_in'] === true) {
    header('Location: index.php');
    exit();
}

$error_message = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    try {
        require_once '../includes/database.php';
        $db = getDB();
        $connection = $db->getConnection();
        
        // Check if users table exists
        $stmt = $connection->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() > 0) {
            // Use database authentication
            $stmt = $connection->prepare("SELECT id, username, email, password_hash, full_name, role FROM users WHERE (username = ? OR email = ?) AND is_active = 1");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Set session variables
                $_SESSION['cms_logged_in'] = true;
                $_SESSION['cms_user_id'] = $user['id'];
                $_SESSION['cms_user'] = $user['full_name'] ?: $user['username'];
                $_SESSION['cms_user_email'] = $user['email'];
                $_SESSION['cms_user_role'] = $user['role'];
                $_SESSION['cms_login_time'] = time();
                
                // Update last login
                $stmt = $connection->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);
                
                // Redirect to admin dashboard
                header('Location: index.php');
                exit();
            } else {
                $error_message = 'Ungültige Anmeldedaten. Bitte versuchen Sie es erneut.';
            }
        } else {
            // Fallback to hardcoded credentials if users table doesn't exist
            if ($username === 'admin@devi-manpower.com' && $password === 'Phoenix2025!') {
                $_SESSION['cms_logged_in'] = true;
                $_SESSION['cms_user'] = $username;
                $_SESSION['cms_login_time'] = time();
                
                header('Location: index.php');
                exit();
            } else {
                $error_message = 'Ungültige Anmeldedaten. Bitte versuchen Sie es erneut.';
            }
        }
    } catch (Exception $e) {
        // Fallback to hardcoded credentials if database error
        if ($username === 'admin@devi-manpower.com' && $password === 'Phoenix2025!') {
            $_SESSION['cms_logged_in'] = true;
            $_SESSION['cms_user'] = $username;
            $_SESSION['cms_login_time'] = time();
            
            header('Location: index.php');
            exit();
        } else {
            $error_message = 'Datenbankfehler. Bitte versuchen Sie es erneut.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVI CMS - Login</title>
    <meta name="description" content="Content Management System Login für DEVI Career Solutions">
    <link rel="stylesheet" href="../styles.css">
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2563eb 0%, #059669 50%, #0d9488 100%);
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/><circle cx="10" cy="60" r="0.5" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            text-align: center;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .login-logo {
            margin-bottom: 2.5rem;
        }
        
        .login-logo img {
            width: 120px;
            height: auto;
            margin-bottom: 1rem;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }
        
        .login-logo h1 {
            color: #1e40af;
            margin: 0;
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #2563eb, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .login-logo span {
            color: #64748b;
            font-size: 1rem;
            font-weight: 500;
            margin-top: 0.5rem;
            display: block;
        }
        
        .login-form {
            text-align: left;
        }
        
        .form-group {
            margin-bottom: 1.8rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }
        
        .form-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }
        
        .form-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            background: white;
        }
        
        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #2563eb, #059669);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .login-btn:hover::before {
            left: 100%;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .login-footer {
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(229, 231, 235, 0.5);
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .login-footer p {
            margin: 0.5rem 0;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            margin-top: 1rem;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: rgba(37, 99, 235, 0.1);
        }
        
        .back-link:hover {
            color: #1e40af;
            background: rgba(37, 99, 235, 0.15);
            transform: translateX(-5px);
        }
        
        .error-message {
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #dc2626;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            border: 1px solid #fecaca;
            font-weight: 500;
        }
        
        .error-message i {
            margin-right: 0.5rem;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 1rem;
            }
            
            .login-card {
                padding: 2rem;
            }
            
            .login-logo h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <img src="../Logo.png" alt="DEVI Career Solutions GmbH Logo">
                <h1>DEVI CMS</h1>
                <span>Content Management System</span>
            </div>
            
            <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error_message); ?></span>
            </div>
            <?php endif; ?>
            
            <form class="login-form" method="post" action="">
                <div class="form-group">
                    <label for="username">Benutzername</label>
                    <input type="text" id="username" name="username" class="form-input" required 
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Passwort</label>
                    <input type="password" id="password" name="password" class="form-input" required>
                </div>
                
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Anmelden
                </button>
            </form>
            
            <div class="login-footer">
                <p>DEVI Career Solutions GmbH</p>
                <p>Content Management System</p>
                <a href="../index.html" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Zurück zur Website
                </a>
            </div>
        </div>
    </div>
</body>
</html> 