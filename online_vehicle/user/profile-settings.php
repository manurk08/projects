<!-- <php 
require_once '../config/db.php'; 
if(!isset($_SESSION['user_id'])) header("Location: login.php");
$u = $conn->query("SELECT * FROM users WHERE id = ".$_SESSION['user_id'])->fetch_assoc();

if(isset($_POST['update'])){
    $n = $_POST['name']; $p = $_POST['phone'];
    $conn->query("UPDATE users SET name='$n', phone='$p' WHERE id=".$_SESSION['user_id']);
    header("Location: profile-settings.php?success=1");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Settings | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --p-green: #2d6a4f; }
        body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
        .settings-card { background: white; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-save { background: var(--p-green); color: white; border-radius: 10px; padding: 10px 30px; border: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="settings-card p-5 mx-auto" style="max-width: 600px;">
            <h3 class="fw-bold mb-4">Account Settings</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">FULL NAME</label>
                    <input type="text" name="name" class="form-control p-3 shadow-sm" value="<?= $u['name'] ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">PHONE NUMBER</label>
                    <input type="text" name="phone" class="form-control p-3 shadow-sm" value="<?= $u['phone'] ?>">
                </div>
                <button type="submit" name="update" class="btn-save w-100 shadow">SAVE CHANGES</button>
            </form>
        </div>
    </div>
</body>
</html>
 -->

<?php
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/auth.php"); exit(); }
$user_id = $_SESSION['user_id'];

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $profile_pic = $_FILES['profile_pic']['name'];

    if (!empty($profile_pic)) {
        $target_dir = "../assets/uploads/profiles/";
        $file_ext = pathinfo($profile_pic, PATHINFO_EXTENSION);
        $new_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_dir . $new_name);
        
        $conn->query("UPDATE users SET name='$name', phone='$phone', profile_pic='$new_name' WHERE id=$user_id");
    } else {
        $conn->query("UPDATE users SET name='$name', phone='$phone' WHERE id=$user_id");
    }
    echo "<script>alert('Profile Updated!');</script>";
}

$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Profile Setup | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --p-green: #2d6a4f; }
        body { background: #f0f7f4; font-family: 'Plus Jakarta Sans', sans-serif; }
        .profile-card { max-width: 600px; margin: 50px auto; background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .img-preview { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid var(--p-green); }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-card text-center">
            <a href="dashboard.php" class="text-success text-decoration-none d-block mb-4"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
            <h3 class="fw-bold mb-4">Profile Setup</h3>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <img src="../assets/uploads/profiles/<?= $user['profile_pic'] ?>" id="preview" class="img-preview mb-3">
                    <input type="file" name="profile_pic" class="form-control" onchange="previewImg(this)">
                </div>
                <div class="mb-3 text-start"><label class="form-label fw-bold">Full Name</label><input type="text" name="name" class="form-control" value="<?= $user['name'] ?>"></div>
                <div class="mb-4 text-start"><label class="form-label fw-bold">Phone</label><input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>"></div>
                <button type="submit" name="update_profile" class="btn btn-success w-100 py-3 rounded-3" style="background: var(--p-green);">Save Changes</button>
            </form>
        </div>
    </div>
    <script>
        function previewImg(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) { document.getElementById('preview').src = e.target.result; }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>