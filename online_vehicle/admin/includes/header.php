<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Drive Green</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --p-green: #2d6a4f; --sidebar-bg: #1b4332; --main-bg: #f8fafc; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--main-bg); margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; left: 0; top: 0; padding: 25px; color: white; z-index: 1000; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; text-decoration: none; display: block; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .glass-card { background: white; border-radius: 24px; padding: 35px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.03); }
        .btn-green { background: var(--p-green); color: white; border-radius: 12px; font-weight: 700; border: none; padding: 12px 25px; }
    </style>
</head>