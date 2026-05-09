<?php
require_once '../db.php';
require_once '../functions.php';
requireAdmin();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $crop_id = intval($_POST['crop_id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $symptoms = sanitize($_POST['symptoms'] ?? '');
    $solution = sanitize($_POST['solution'] ?? '');
    $image_url = sanitize($_POST['image_url'] ?? '');
    $diseaseId = intval($_POST['disease_id'] ?? 0);
    if ($diseaseId > 0) {
        mysqli_query($GLOBALS['conn'], "UPDATE diseases SET crop_id=$crop_id, name='$name', symptoms='$symptoms', solution='$solution', image_url='$image_url' WHERE id=$diseaseId");
        $message = 'Disease updated successfully.';
    } else {
        mysqli_query($GLOBALS['conn'], "INSERT INTO diseases (crop_id, name, symptoms, solution, image_url) VALUES ($crop_id, '$name', '$symptoms', '$solution', '$image_url')");
        $message = 'Disease added successfully.';
    }
}
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    mysqli_query($GLOBALS['conn'], "DELETE FROM diseases WHERE id=$deleteId");
    header('Location: diseases.php');
    exit;
}
$diseaseToEdit = null;
if (isset($_GET['edit'])) {
    $diseaseId = intval($_GET['edit']);
    $result = mysqli_query($GLOBALS['conn'], "SELECT * FROM diseases WHERE id=$diseaseId LIMIT 1");
    $diseaseToEdit = mysqli_fetch_assoc($result);
}
$crops = searchCrops([]);
$allDiseases = [];
$result = mysqli_query($GLOBALS['conn'], 'SELECT d.*, c.name AS crop_name FROM diseases d LEFT JOIN crops c ON d.crop_id = c.id ORDER BY d.id DESC');
while ($row = mysqli_fetch_assoc($result)) {
    $allDiseases[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Diseases | KrishiDisha Admin</title>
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
        <h2 class="mb-4">Manage Diseases</h2>
        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <div class="row gy-4">
            <div class="col-lg-5">
                <div class="card shadow-sm p-4">
                    <h5><?= $diseaseToEdit ? 'Edit Disease' : 'Add New Disease' ?></h5>
                    <form method="post" action="diseases.php">
                        <input type="hidden" name="disease_id" value="<?= $diseaseToEdit['id'] ?? 0 ?>">
                        <div class="mb-3">
                            <label class="form-label">Crop</label>
                            <select name="crop_id" class="form-select" required>
                                <option value="">Select crop</option>
                                <?php foreach ($crops as $crop): ?>
                                    <option value="<?= $crop['id'] ?>" <?= isset($diseaseToEdit['crop_id']) && $diseaseToEdit['crop_id'] == $crop['id'] ? 'selected' : '' ?>><?= htmlspecialchars($crop['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3"><label class="form-label">Disease Name</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($diseaseToEdit['name'] ?? '') ?>"></div>
                        <div class="mb-3"><label class="form-label">Symptoms</label><textarea name="symptoms" class="form-control" rows="4" required><?= htmlspecialchars($diseaseToEdit['symptoms'] ?? '') ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Solution</label><textarea name="solution" class="form-control" rows="4" required><?= htmlspecialchars($diseaseToEdit['solution'] ?? '') ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Image URL</label><input type="text" name="image_url" class="form-control" value="<?= htmlspecialchars($diseaseToEdit['image_url'] ?? '') ?>"></div>
                        <button class="btn btn-success w-100" type="submit">Save Disease</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card shadow-sm p-4">
                    <h5>Disease List</h5>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Crop</th>
                                <th>Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allDiseases as $disease): ?>
                                <tr>
                                    <td><?= htmlspecialchars($disease['crop_name'] ?: 'Deleted') ?></td>
                                    <td><?= htmlspecialchars($disease['name']) ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-primary" href="diseases.php?edit=<?= $disease['id'] ?>">Edit</a>
                                        <a class="btn btn-sm btn-danger" href="diseases.php?delete=<?= $disease['id'] ?>" onclick="return confirm('Delete this disease record?')">Delete</a>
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