<?php
require_once 'functions.php';
$regions = getDistinctColumn('region');
$soils = getDistinctColumn('soil');
$seasons = getDistinctColumn('season');
$vitamins = getDistinctColumn('vitamin');
$searchFilters = [
    'region' => $_GET['region'] ?? '',
    'soil' => $_GET['soil'] ?? '',
    'season' => $_GET['season'] ?? '',
    'vitamin' => $_GET['vitamin'] ?? '',
    'search' => $_GET['search'] ?? ''
];
$crops = searchCrops($searchFilters);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KrishiDisha | Agricultural Intelligence</title>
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
                    <li class="nav-item"><a class="nav-link" href="profit.php">Profit Calculator</a></li>
                    <li class="nav-item"><a class="nav-link" href="consultation.php">Consultation</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin Panel</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <header class="hero py-5 text-white text-center">
        <div class="container">
            <h1>KrishiDisha</h1>
            <p class="lead">A database-driven agricultural learning and decision support platform.</p>
            <a class="btn btn-light btn-lg" href="#search">Explore Crops</a>
        </div>
    </header>
    <section class="container my-5" id="search">
        <div class="row gy-4">
            <div class="col-lg-4">
                <div class="card shadow-sm p-4">
                    <h4>Search Filters</h4>
                    <form method="get" action="index.php">
                        <div class="mb-3">
                            <label class="form-label">Region</label>
                            <select name="region" class="form-select">
                                <option value="">Any</option>
                                <?php foreach ($regions as $region): ?>
                                    <option value="<?= $region ?>" <?= $region === $searchFilters['region'] ? 'selected' : '' ?>><?= $region ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Soil Type</label>
                            <select name="soil" class="form-select">
                                <option value="">Any</option>
                                <?php foreach ($soils as $soil): ?>
                                    <option value="<?= $soil ?>" <?= $soil === $searchFilters['soil'] ? 'selected' : '' ?>><?= $soil ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Season</label>
                            <select name="season" class="form-select">
                                <option value="">Any</option>
                                <?php foreach ($seasons as $season): ?>
                                    <option value="<?= $season ?>" <?= $season === $searchFilters['season'] ? 'selected' : '' ?>><?= $season ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vitamin</label>
                            <select name="vitamin" class="form-select">
                                <option value="">Any</option>
                                <?php foreach ($vitamins as $vitamin): ?>
                                    <option value="<?= $vitamin ?>" <?= $vitamin === $searchFilters['vitamin'] ? 'selected' : '' ?>><?= $vitamin ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Crop name or keyword" value="<?= htmlspecialchars($searchFilters['search']) ?>">
                        </div>
                        <button class="btn btn-success w-100" type="submit">Search Crops</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <h3>Crop Encyclopedia</h3>
                <p>Browse detailed agricultural data including scientific name, origin, availability, nutrition, and profitability.</p>
                <div class="row g-4">
                    <?php if (empty($crops)): ?>
                        <div class="col-12">
                            <div class="alert alert-warning">No crops match the selected filters.</div>
                        </div>
                    <?php endif; ?>
                    <?php foreach ($crops as $crop): ?>
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm">
                                <img src="<?= htmlspecialchars($crop['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($crop['name']) ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($crop['name']) ?></h5>
                                    <p class="card-text"><strong>Region:</strong> <?= htmlspecialchars($crop['region']) ?> | <strong>Season:</strong> <?= htmlspecialchars($crop['season']) ?></p>
                                    <p class="card-text"><strong>Vitamin:</strong> <?= htmlspecialchars($crop['vitamin']) ?></p>
                                    <a href="crop.php?id=<?= $crop['id'] ?>" class="btn btn-outline-success">View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-light py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <div class="feature-box p-4 shadow-sm bg-white rounded">
                        <h5>Crop Recommendation</h5>
                        <p>Find crops that match Bangladesh regions, soil type, and season.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box p-4 shadow-sm bg-white rounded">
                        <h5>Disease Intelligence</h5>
                        <p>View crop diseases with symptoms, solutions, and prevention guidance.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box p-4 shadow-sm bg-white rounded">
                        <h5>Nutrition Guidance</h5>
                        <p>Explore vitamin-based crop suggestions and recipes for nutrient retention.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="py-4 text-center text-white bg-success">
        <div class="container">&copy; <?= date('Y') ?> KrishiDisha. Database-driven agriculture learning platform.</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>