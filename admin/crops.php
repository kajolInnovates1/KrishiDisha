<?php
require_once '../db.php';
require_once '../functions.php';
requireAdmin();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $scientific = sanitize($_POST['scientific_name'] ?? '');
    $origin = sanitize($_POST['origin'] ?? '');
    $availability = sanitize($_POST['availability'] ?? '');
    $history = sanitize($_POST['history'] ?? '');
    $variety = sanitize($_POST['variety'] ?? '');
    $global_demand = sanitize($_POST['global_demand'] ?? '');
    $export_import = sanitize($_POST['export_import'] ?? '');
    $region = sanitize($_POST['region'] ?? '');
    $soil = sanitize($_POST['soil'] ?? '');
    $season = sanitize($_POST['season'] ?? '');
    $vitamin = sanitize($_POST['vitamin'] ?? '');
    $recipe = sanitize($_POST['recipe'] ?? '');
    $profitability = sanitize($_POST['profitability'] ?? '');
    $image_url = sanitize($_POST['image_url'] ?? '');
    $cropId = intval($_POST['crop_id'] ?? 0);
    if ($cropId > 0) {
        mysqli_query($GLOBALS['conn'], "UPDATE crops SET name='$name', scientific_name='$scientific', origin='$origin', availability='$availability', history='$history', variety='$variety', global_demand='$global_demand', export_import='$export_import', region='$region', soil='$soil', season='$season', vitamin='$vitamin', recipe='$recipe', profitability='$profitability', image_url='$image_url' WHERE id=$cropId");
        $message = 'Crop updated successfully.';
    } else {
        mysqli_query($GLOBALS['conn'], "INSERT INTO crops (name, scientific_name, origin, availability, history, variety, global_demand, export_import, region, soil, season, vitamin, recipe, profitability, image_url) VALUES ('$name','$scientific','$origin','$availability','$history','$variety','$global_demand','$export_import','$region','$soil','$season','$vitamin','$recipe','$profitability','$image_url')");
        $message = 'Crop added successfully.';
    }
}
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    mysqli_query($GLOBALS['conn'], "DELETE FROM crops WHERE id=$deleteId");
    header('Location: crops.php');
    exit;
}
$cropToEdit = null;
if (isset($_GET['edit'])) {
    $cropToEdit = getCropById(intval($_GET['edit']));
}
$crops = searchCrops([]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Crops | KrishiDisha Admin</title>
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
        <h2 class="mb-4">Manage Crops</h2>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <div class="row gy-4">
            <div class="col-lg-5">
                <div class="card shadow-sm p-4">
                    <h5><?= $cropToEdit ? 'Edit Crop' : 'Add New Crop' ?></h5>
                    <form method="post" action="crops.php">
                        <input type="hidden" name="crop_id" value="<?= $cropToEdit['id'] ?? 0 ?>">
                        <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($cropToEdit['name'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Scientific Name</label><input type="text" name="scientific_name" class="form-control" value="<?= htmlspecialchars($cropToEdit['scientific_name'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Origin</label><input type="text" name="origin" class="form-control" value="<?= htmlspecialchars($cropToEdit['origin'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Availability</label><input type="text" name="availability" class="form-control" value="<?= htmlspecialchars($cropToEdit['availability'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Region</label><input type="text" name="region" class="form-control" value="<?= htmlspecialchars($cropToEdit['region'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Soil</label><input type="text" name="soil" class="form-control" value="<?= htmlspecialchars($cropToEdit['soil'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Season</label><input type="text" name="season" class="form-control" value="<?= htmlspecialchars($cropToEdit['season'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Vitamin</label><input type="text" name="vitamin" class="form-control" value="<?= htmlspecialchars($cropToEdit['vitamin'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Recipe</label><textarea name="recipe" class="form-control" rows="3"><?= htmlspecialchars($cropToEdit['recipe'] ?? '') ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Global Demand</label><textarea name="global_demand" class="form-control" rows="2"><?= htmlspecialchars($cropToEdit['global_demand'] ?? '') ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Export/Import Status</label><input type="text" name="export_import" class="form-control" value="<?= htmlspecialchars($cropToEdit['export_import'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Profitability</label><input type="text" name="profitability" class="form-control" value="<?= htmlspecialchars($cropToEdit['profitability'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Image URL</label><input type="text" name="image_url" class="form-control" value="<?= htmlspecialchars($cropToEdit['image_url'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">History / Notes</label><textarea name="history" class="form-control" rows="4"><?= htmlspecialchars($cropToEdit['history'] ?? '') ?></textarea></div>
                        <button class="btn btn-success w-100" type="submit">Save Crop</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card shadow-sm p-4">
                    <h5>Crop List</h5>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Region</th>
                                <th>Season</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($crops as $crop): ?>
                                <tr>
                                    <td><?= htmlspecialchars($crop['name']) ?></td>
                                    <td><?= htmlspecialchars($crop['region']) ?></td>
                                    <td><?= htmlspecialchars($crop['season']) ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" href="crops.php?edit=<?= $crop['id'] ?>">Edit</a>
                                        <a class="btn btn-sm btn-danger" href="crops.php?delete=<?= $crop['id'] ?>" onclick="return confirm('Delete this crop?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer class="py-4 text-center text-white bg-dark">
        <div class="container">&copy; <?= date('Y') ?> KrishiDisha Admin</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>