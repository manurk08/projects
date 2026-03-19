<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/db.php';

$error = "";
if (isset($_POST['login_admin'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 

    // Look into the ADMINS table specifically
    $result = $conn->query("SELECT * FROM admins WHERE email='$email' LIMIT 1");
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            
            // Update last login time
            $conn->query("UPDATE admins SET last_login = NOW() WHERE id = " . $admin['id']);
            
            header("Location: dashboard.php");
            exit();
        } else { $error = "Invalid Password"; }
    } else { $error = "Admin Record Not Found"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drive Green | Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #061d13 0%, #1b4332 100%);
            height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Inter', sans-serif; color: white;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            padding: 50px; width: 100%; max-width: 450px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white; border-radius: 12px; padding: 12px 20px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            color: white; border-color: #52b788; box-shadow: none;
        }
        .btn-submit {
            background: #52b788; color: #081c15; font-weight: 800;
            border-radius: 12px; padding: 14px; width: 100%; border: none;
            transition: 0.3s; margin-top: 20px;
        }
        .btn-submit:hover { background: #74c69d; transform: translateY(-2px); }
        .logo-circle {
            width: 70px; height: 70px; background: #52b788;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; margin: 0 auto 20px; font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="text-center">
            <div class="logo-circle"><i class="fa fa-leaf text-dark"></i></div>
            <h2 class="fw-bold mb-1">Welcome Back</h2>
            <p class="text-white-50 small mb-4">Drive Green Admin Console</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger border-0 bg-danger text-white small rounded-3"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="small text-white-50 mb-2">IDENTIFICATION</label>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="small text-white-50 mb-2">ACCESS KEY</label>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button type="submit" name="login_admin" class="btn-submit">VERIFY & ENTER</button>
        </form>
    </div>
</body>
</html>