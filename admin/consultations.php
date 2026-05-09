<?php
require_once '../db.php';
require_once '../functions.php';
requireAdmin();
if (isset($_POST['reply']) && isset($_POST['consultation_id'])) {
    $reply = sanitize($_POST['reply']);
    $consultationId = intval($_POST['consultation_id']);
    mysqli_query($GLOBALS['conn'], "UPDATE consultations SET reply='$reply', status='answered' WHERE id=$consultationId");
    header('Location: consultations.php');
    exit;
}
$consultations = getAllConsultations();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Consultations | KrishiDisha Admin</title>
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
        <h2 class="mb-4">Manage Consultations</h2>
        <?php if ($consultations): ?>
            <div class="accordion" id="consultationAccordion">
                <?php foreach ($consultations as $consult): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?= $consult['id'] ?>">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $consult['id'] ?>">
                                <?= htmlspecialchars($consult['subject']) ?> - <?= htmlspecialchars($consult['user_name']) ?> <span class="badge bg-info ms-2"><?= htmlspecialchars($consult['status']) ?></span>
                            </button>
                        </h2>
                        <div id="collapse<?= $consult['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#consultationAccordion">
                            <div class="accordion-body">
                                <p><strong>User:</strong> <?= htmlspecialchars($consult['user_name']) ?> (<?= htmlspecialchars($consult['user_email']) ?>)</p>
                                <p><strong>Question:</strong><br><?= nl2br(htmlspecialchars($consult['message'])) ?></p>
                                <?php if ($consult['reply']): ?>
                                    <div class="alert alert-success"><strong>Reply:</strong> <?= nl2br(htmlspecialchars($consult['reply'])) ?></div>
                                <?php endif; ?>
                                <form method="post" action="consultations.php">
                                    <input type="hidden" name="consultation_id" value="<?= $consult['id'] ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Reply</label>
                                        <textarea name="reply" class="form-control" rows="3"><?= htmlspecialchars($consult['reply']) ?></textarea>
                                    </div>
                                    <button class="btn btn-success" type="submit">Save Reply</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No consultation requests available.</div>
        <?php endif; ?>
    </div>
    <footer class="py-4 text-center text-white bg-dark">
        <div class="container">&copy; <?= date('Y') ?> KrishiDisha Admin</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>