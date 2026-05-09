<?php
require_once 'db.php';
require_once 'functions.php';
requireLogin();
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = sanitize($_POST['subject'] ?? '');
    $messageText = sanitize($_POST['message'] ?? '');
    if ($subject && $messageText) {
        $userId = $_SESSION['user']['id'];
        mysqli_query($conn, "INSERT INTO consultations (user_id, subject, message) VALUES ($userId, '$subject', '$messageText')");
        $message = 'Your consultation request has been submitted.';
    } else {
        $message = 'Please enter subject and message.';
    }
}
$consultations = getConsultationsByUser($_SESSION['user']['id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation | KrishiDisha</title>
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
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <div class="row gy-4">
            <div class="col-lg-6">
                <div class="card shadow-sm p-4">
                    <h4>Ask an expert</h4>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?= $message ?></div>
                    <?php endif; ?>
                    <form method="post" action="consultation.php">
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" rows="5" class="form-control" required></textarea>
                        </div>
                        <button class="btn btn-success w-100" type="submit">Send Request</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-sm p-4">
                    <h4>Your consultation history</h4>
                    <?php if ($consultations): ?>
                        <div class="list-group">
                            <?php foreach ($consultations as $consult): ?>
                                <div class="list-group-item">
                                    <h6><?= htmlspecialchars($consult['subject']) ?> <span class="badge bg-secondary float-end"><?= htmlspecialchars($consult['status']) ?></span></h6>
                                    <p><?= nl2br(htmlspecialchars($consult['message'])) ?></p>
                                    <?php if ($consult['reply']): ?>
                                        <div class="alert alert-light"><strong>Reply:</strong> <?= nl2br(htmlspecialchars($consult['reply'])) ?></div>
                                    <?php endif; ?>
                                    <small class="text-muted">Submitted on <?= htmlspecialchars($consult['created_at']) ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">No consultation requests yet.</div>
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