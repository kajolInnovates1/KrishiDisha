<?php
require_once '../db.php';
require_once '../functions.php';
requireAdmin();
$cropCount = mysqli_fetch_assoc(mysqli_query($GLOBALS['conn'], 'SELECT COUNT(*) AS total FROM crops'))['total'];
$diseaseCount = mysqli_fetch_assoc(mysqli_query($GLOBALS['conn'], 'SELECT COUNT(*) AS total FROM diseases'))['total'];
$consultCount = mysqli_fetch_assoc(mysqli_query($GLOBALS['conn'], 'SELECT COUNT(*) AS total FROM consultations'))['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | KrishiDisha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Admin Panel</a>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="crops.php">Crops</a></li>
                    <li class="nav-item"><a class="nav-link" href="diseases.php">Diseases</a></li>
                    <li class="nav-item"><a class="nav-link" href="consultations.php">Consultations</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h2 class="mb-4">Admin Dashboard</h2>
        <div class="row gy-4">
            <div class="col-md-4">
                <div class="card shadow-sm p-4">
                    <h5>Total Crops</h5>
                    <p class="display-6"><?= $cropCount ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-4">
                    <h5>Total Diseases</h5>
                    <p class="display-6"><?= $diseaseCount ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm p-4">
                    <h5>Consultation Requests</h5>
                    <p class="display-6"><?= $consultCount ?></p>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <a class="btn btn-success me-2" href="crops.php">Manage Crops</a>
            <a class="btn btn-primary me-2" href="diseases.php">Manage Diseases</a>
            <a class="btn btn-warning" href="consultations.php">Manage Consultations</a>
        </div>
    </div>
    <footer class="py-4 text-center text-white bg-dark">
        <div class="container">&copy; <?= date('Y') ?> KrishiDisha Admin</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>