<?php
require_once 'functions.php';
$resultText = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $area = floatval($_POST['area'] ?? 0);
    $yield = floatval($_POST['yield'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    if ($area > 0 && $yield > 0 && $price > 0) {
        $production = $area * $yield;
        $gross = $production * $price;
        $resultText = "Estimated production: " . number_format($production, 2) . " units. Estimated gross profit: " . number_format($gross, 2) . " BDT.";
    } else {
        $resultText = 'Please enter valid area, yield, and price values.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profit Calculator | KrishiDisha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">KrishiDisha</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="consultation.php">Consultation</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm p-4">
                    <h3>Crop Profit Calculator</h3>
                    <p>Estimate production and gross profit from crop area, yield, and market price.</p>
                    <?php if ($resultText): ?>
                        <div class="alert alert-info"><?= $resultText ?></div>
                    <?php endif; ?>
                    <form method="post" action="profit.php">
                        <div class="mb-3">
                            <label class="form-label">Area (in decimals or hectares)</label>
                            <input type="number" step="0.01" name="area" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Yield per unit area</label>
                            <input type="number" step="0.01" name="yield" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price per unit (BDT)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <button class="btn btn-success w-100" type="submit">Calculate</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <footer class="py-4 text-center text-white bg-success">
        <div class="container">&copy; <?= date('Y') ?> KrishiDisha</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>