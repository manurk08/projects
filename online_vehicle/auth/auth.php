<?php
require_once '../config/db.php';

// Handle Registration
if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']); // Capturing Phone for Admin Panel
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        // Insert with 'phone' column
        $sql = "INSERT INTO users (name, email, phone, password, role) VALUES ('$name', '$email', '$phone', '$pass', 'user')";
        if($conn->query($sql)) {
            $success = "Account created! Please login.";
        } else {
            $error = "System Error: " . $conn->error;
        }
    }
}

// Handle Login
if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if(password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_role'] = $row['role'];
            
            // Redirect based on role
            if($row['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/index.php");
            }
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login / Join | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --p-green: #2d6a4f; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8faf9; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-card { background: white; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.08); overflow: hidden; width: 900px; max-width: 95%; min-height: 600px; display: flex; }
        .auth-cover { background: var(--p-green) url('../assets/images/landrover.jpg') center/cover; width: 50%; position: relative; }
        .auth-cover::after { content: ''; position: absolute; inset: 0; background: linear-gradient(to top, #1b4332 0%, transparent 100%); opacity: 0.9; }
        .auth-text { position: absolute; bottom: 40px; left: 40px; right: 40px; color: white; z-index: 2; }
        .auth-form { width: 50%; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
        .btn-green { background: var(--p-green); color: white; border-radius: 12px; padding: 12px; font-weight: 700; width: 100%; border: none; }
        .btn-green:hover { background: #1b4332; color: white; }
        .nav-pills .nav-link { color: #999; font-weight: 700; background: #f1f1f1; margin-right: 10px; border-radius: 10px; }
        .nav-pills .nav-link.active { background: var(--p-green); color: white; }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="auth-cover d-none d-md-block">
        <div class="auth-text">
            <h2 class="fw-800 display-6">Drive Green.</h2>
            <p class="mb-0 opacity-75">Join India's largest eco-friendly vehicle rental network today.</p>
        </div>
    </div>
    
    <div class="auth-form">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Welcome</h3>
            <a href="../user/index.php" class="text-muted text-decoration-none small"><i class="fa fa-home"></i> Home</a>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small rounded-3"><?= $error ?></div>
        <?php endif; ?>
        <?php if(isset($success)): ?>
            <div class="alert alert-success py-2 small rounded-3"><?= $success ?></div>
        <?php endif; ?>

        <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-login-tab" data-bs-toggle="pill" data-bs-target="#pills-login" type="button">Login</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-register-tab" data-bs-toggle="pill" data-bs-target="#pills-register" type="button">Sign Up</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-login">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control" placeholder="hello@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" name="login" class="btn-green shadow-lg">SECURE LOGIN</button>
                </form>
            </div>

            <div class="tab-pane fade" id="pills-register">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">FULL NAME</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-muted">EMAIL</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-muted">MOBILE</label>
                            <input type="text" name="phone" class="form-control" placeholder="9876543210" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">PASSWORD</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="register" class="btn-green shadow-lg">CREATE ACCOUNT</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>