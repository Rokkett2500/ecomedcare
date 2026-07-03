<?php 
// include('connection.php');

// ── Fetch all data ───────────────────────────────────────────────────────────
$config     = $conn->query("SELECT * FROM config WHERE config_id = 1")->fetch_assoc();
$carousels  = $conn->query("SELECT * FROM carousel")->fetch_all(MYSQLI_ASSOC);
$keunggulans = $conn->query("SELECT * FROM keunggulan")->fetch_all(MYSQLI_ASSOC);
$layanans   = $conn->query("SELECT * FROM layanan")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($config['config_judul']) ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <!-- Favicon -->
    <link href="assets/teahouse/img/favicon.ico" rel="icon">
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Libraries Stylesheet -->
    <link href="assets/teahouse/lib/animate/animate.min.css" rel="stylesheet">
    <link href="assets/teahouse/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/teahouse/css/bootstrap.min.css" rel="stylesheet">
    <!-- Template Stylesheet -->
    <link href="assets/teahouse/css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar Start -->
    <div class="container-fluid bg-white sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-2 py-lg-0">
                <a href="index.html" class="navbar-brand">
                    <h3 class="text-primary pt-3"><?= htmlspecialchars($config['config_judul']) ?></h3>
                </a>
                <button type="button" class="navbar-toggler ms-auto me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto">
                        <a href="main_home.php" class="nav-item nav-link <?= $_SESSION['url'] == 'index' ? 'active' : '' ?>">Home</a>
                        <a href="main_request.php" class="nav-item nav-link <?= $_SESSION['url'] == 'request' ? 'active' : '' ?>">Request</a>
                        <a href="auth_login.php" class="nav-item nav-link">Log In</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->