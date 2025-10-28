<?php
require 'functions.php';

$guid = $_GET['guid'] ?? '';
$holder = null;

if ($guid) {
    $stmt = $pdo->prepare("SELECT * FROM id_holders WHERE guid = ? LIMIT 1");
    $stmt->execute([$guid]);
    $holder = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="logo2.jpg">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <?php if ($holder): ?>
                    <h2 class="mb-4">✅ ID Verified</h2>
                    <img src="<?php echo htmlspecialchars($holder['image']); ?>" alt="Holder Image"
                        class="rounded-circle mb-3" width="150" height="150">
                    <h4><?php echo htmlspecialchars($holder['firstname'] . ' ' . $holder['middlename'] . ' ' . $holder['lastname']); ?>
                    </h4>
                    <p class="text-muted mb-0"><b><?php echo htmlspecialchars($holder['role']); ?></b></p>
                    <p class="text-muted">Registered on: <?php echo htmlspecialchars($holder['date_registered']); ?></p>
                <?php else: ?>
                    <h2 class="text-danger mb-3">❌ ID Not Found</h2>
                    <p class="text-muted">The provided ID could not be verified. Please check the QR code or contact the
                        issuing authority.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>