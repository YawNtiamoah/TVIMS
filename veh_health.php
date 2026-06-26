<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['id'])) {
    header("Location: index.php?error=First Login");
    exit();
}

include "DB_connection.php";
include "app/Model/Task.php";
include "app/Model/User.php";

// Auth check
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['id'];

/* ===== FETCH USER VEHICLE ===== */
$vehicle = get_user_vehicle($conn, $user_id);

if (!$vehicle) {
    die("No vehicle assigned to you");
}

/* ===== FETCH FULL VEHICLE DATA (ADDED veh_model) ===== */
$stmt = $conn->prepare("
    SELECT 
        veh_reg,
        veh_status,
        veh_mileage,
        last_service,
        next_service,
        veh_model,
        created_at
    FROM vehicles
    WHERE assigned_to = ?
    LIMIT 1
");
$stmt->execute([$user_id]);
$veh = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$veh) {
    die("Vehicle data unavailable");
}

/* ===== SERVICE DAYS ===== */
$days_to_service = get_days_to_next_service($conn, $user_id);

/* ===== TYRE HEALTH ===== */
$tyre_health = get_tyre_health($conn, $user_id);

/* ===== BATTERY HEALTH ===== */
$battery_health = get_battery_health($conn, $user_id);

/* ===== BRAKE HEALTH ===== */
$brake_health = get_brake_health($conn, $user_id);

/* ===== STATUS COLOR ===== */
$status_color = get_status_color($veh['veh_status']);

$vehicle_image = get_vehicle_image_file($veh['veh_model']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVIMS | Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <!-- Header -->
    <?php include "inc/header.php" ?>

    <!-- === MAIN FLEX BODY (fixes layout) === -->
    <div class="body">
        <!-- Sidebar (nav) -->
        <?php include "inc/nav.php" ?>

       
<div class="vehicle-health">

    <div class="vh-header">
        <div class="vh-reg"><?= htmlspecialchars($veh['veh_reg']) ?></div>

        <div class="vh-status">
            <span><?= htmlspecialchars($veh['veh_status']) ?></span>
          <div class="status-dot 
    <?= $veh['veh_status'] === 'Active' ? 'status-active' : '' ?>
    <?= $veh['veh_status'] === 'Under Maintenance' ? 'status-maintenance' : '' ?>
    <?= $veh['veh_status'] === 'Disposed' ? 'status-disposed' : '' ?>">
</div>

        </div>
    </div>

    <div class="vh-body">
        <div>
            <p><span class="label">Mileage:</span> <?= number_format((int)$veh['veh_mileage']) ?> km</p><br>
            <p><span class="label">Last Service:</span> <?= $veh['last_service'] ?: 'N/A' ?></p><br>
            <p><span class="label">Next Service:</span> <?= $veh['next_service'] ?: 'N/A' ?></p><br>

            <p>
                <span class="label">Service Status:</span>
                <?php if ($days_to_service === 'X'): ?>
                    <span style="color:#e74c3c;font-weight:700;">Overdue</span>
                <?php elseif ($days_to_service === null): ?>
                    Not Available
                <?php elseif ($days_to_service > 30): ?>
                    <span style="color:#2ecc71;font-weight:700;">Good (<?= $days_to_service ?> days)</span>
                <?php else: ?>
                    <span style="color:#f39c12;font-weight:700;">Due Soon (<?= $days_to_service ?> days)</span>
                <?php endif; ?>
            </p><br>
            <p><span class="label">Tyres:</span>
                <?php if ($tyre_health === null): ?>
                    Not Available
                <?php elseif ($tyre_health > 60): ?>
                    <span style="color:#2ecc71;font-weight:700;">Good (<?= $tyre_health ?>%)</span>
                <?php elseif ($tyre_health > 25): ?>
                    <span style="color:#f39c12;font-weight:700;">Worn (<?= $tyre_health ?>%)</span>
                <?php else: ?>
                    <span style="color:#e74c3c;font-weight:700;">Replace Immediately (<?= $tyre_health ?>%)</span>
                <?php endif; ?>
            </p><br>
            <p><span class="label">Battery:</span>
                <?php if ($battery_health === null): ?>
                    Not Available
                <?php elseif ($battery_health > 60): ?>
                    <span style="color:#2ecc71;font-weight:700;">Good (<?= $battery_health ?>%)</span>
                <?php elseif ($battery_health > 25): ?>
                    <span style="color:#f39c12;font-weight:700;">Degrading (<?= $battery_health ?>%)</span>
                <?php else: ?>
                    <span style="color:#e74c3c;font-weight:700;">Replace Soon (<?= $battery_health ?>%)</span>
                <?php endif; ?>
            </p><br>
            <p><span class="label">Brakes:</span>
                <?php if ($brake_health === null): ?>
                    Not Available
                <?php elseif ($brake_health > 60): ?>
                    <span style="color:#2ecc71;font-weight:700;">Good (<?= $brake_health ?>%)</span>
                <?php elseif ($brake_health > 25): ?>
                    <span style="color:#f39c12;font-weight:700;">Worn (<?= $brake_health ?>%)</span>
                <?php else: ?>
                    <span style="color:#e74c3c;font-weight:700;">Replace Immediately (<?= $brake_health ?>%)</span>
                <?php endif; ?>
            </p><br>
        </div>

        <div>
            <img class="vh-vehicle-image"
                 src="img/<?= htmlspecialchars($vehicle_image) ?>"
                 alt="<?= htmlspecialchars($veh['veh_model'] ?: 'Vehicle') ?>">
        </div>

    </div>

</div>

</body>
</html>
