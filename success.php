<?php
/**
 * ================================================================
 * success.php
 * Shown after a booking has been saved successfully.
 * ================================================================
 */
session_start();

$booking = $_SESSION['booking_success'] ?? null;
unset($_SESSION['booking_success']);

// If someone lands here directly without a booking, still show a friendly page
$fullname  = $booking['fullname']     ?? null;
$dest      = $booking['destination']  ?? null;
$package   = $booking['package_name'] ?? null;
$total     = $booking['total_amount'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking Confirmed | TravelEase</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="success-wrapper">
    <div class="success-card">
        <div class="check-circle"><i class="fas fa-check"></i></div>
        <h2>Booking Confirmed!</h2>
        <p>Your booking has been confirmed successfully.
        <?php if ($fullname): ?>
            Thank you, <strong><?= htmlspecialchars($fullname) ?></strong> — our travel expert
            will contact you shortly regarding your <strong><?= htmlspecialchars($package) ?></strong>
            trip to <strong><?= htmlspecialchars($dest) ?></strong>
            <?php if ($total !== null): ?>
                (Total: <strong>₹<?= number_format((float)$total, 2) ?></strong>).
            <?php endif; ?>
        <?php endif; ?>
        </p>
        <a href="index.php" class="btn btn-primary"><i class="fas fa-house"></i> Back to Home</a>
    </div>
</div>

</body>
</html>
