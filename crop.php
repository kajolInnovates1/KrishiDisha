<?php
require_once 'functions.php';
$crop = null;
$cropId = intval($_GET['id'] ?? 0);
if ($cropId > 0) {
    $crop = getCropById($cropId);
}
if (!$crop) {
    header('Location: index.php');
    exit;
}
$diseases = getDiseasesByCrop($crop['id']);
$countryInfo = getCountryInfo($crop['id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($crop['name']) ?> | KrishiDisha</title>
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
                    <li class="nav-item"><a class="nav-link" href="profit.php">Profit Calculator</a></li>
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
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <img src="<?= htmlspecialchars($crop['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($crop['name']) ?>">
                    <div class="card-body">
                        <h2><?= htmlspecialchars($crop['name']) ?></h2>
                        <p><strong>Scientific name:</strong> <?= htmlspecialchars($crop['scientific_name']) ?></p>
                        <p><strong>Origin:</strong> <?= htmlspecialchars($crop['origin']) ?></p>
                        <p><strong>Availability:</strong> <?= htmlspecialchars($crop['availability']) ?></p>
                        <p><strong>Varieties:</strong> <?= htmlspecialchars($crop['variety']) ?></p>
                        <p><strong>Season:</strong> <?= htmlspecialchars($crop['season']) ?> | <strong>Soil:</strong> <?= htmlspecialchars($crop['soil']) ?></p>
                        <p><strong>Vitamin:</strong> <?= htmlspecialchars($crop['vitamin']) ?></p>
                        <p><strong>Export / Import:</strong> <?= htmlspecialchars($crop['export_import']) ?></p>
                        <p><?= nl2br(htmlspecialchars($crop['history'])) ?></p>
                        <h5>Recipe / Nutrient tip</h5>
                        <p><?= nl2br(htmlspecialchars($crop['recipe'])) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4 p-4">
                    <h5>Country demand & profitability</h5>
                    <?php if ($countryInfo): ?>
                        <?php foreach ($countryInfo as $row): ?>
                            <div class="mb-3 border-bottom pb-2">
                                <strong><?= htmlspecialchars($row['country']) ?></strong>
                                <p class="mb-1"><strong>Availability:</strong> <?= htmlspecialchars($row['availability']) ?></p>
                                <p class="mb-1"><strong>Demand:</strong> <?= htmlspecialchars($row['demand']) ?></p>
                                <p class="mb-0"><strong>Profitability:</strong> <?= htmlspecialchars($row['profitability']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No country data available.</p>
                    <?php endif; ?>
                </div>
                <div class="card shadow-sm p-4">
                    <h5>Crop diseases</h5>
                    <?php if ($diseases): ?>
                        <?php foreach ($diseases as $disease): ?>
                            <div class="mb-3">
                                <h6><?= htmlspecialchars($disease['name']) ?></h6>
                                <p><strong>Symptoms:</strong> <?= nl2br(htmlspecialchars($disease['symptoms'])) ?></p>
                                <p><strong>Solution:</strong> <?= nl2br(htmlspecialchars($disease['solution'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No disease records found for this crop.</p>
                    <?php endif; ?>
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