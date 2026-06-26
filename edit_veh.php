<?php 
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role'], $_SESSION['id']) && $_SESSION['role'] === "admin") {

    require_once "DB_connection.php";
    require_once "app/Model/User.php";

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        header("Location: vehicles.php?error=Vehicle not specified");
        exit();
    }

    $veh_id = (int) $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM vehicles WHERE id = ?");
    $stmt->execute([$veh_id]);
    $vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$vehicle) {
        header("Location: vehicles.php?error=Vehicle not found");
        exit();
    }

    $users = get_all_users($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Vehicle</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "inc/header.php"; ?>
<div class="body">
<?php include "inc/nav.php"; ?>

<section class="section-1">
<h3 class="title">Edit Vehicle Information</h3>

<form class="form-1 two-col-form" method="POST" action="app/update-vehicle.php">
<input type="hidden" name="vehicle_id" value="<?= $vehicle['id'] ?>">

<div class="row">
<div class="input-holder">
<label>Registration Number</label>
<input type="text" name="veh_reg" class="input-1" value="<?= htmlspecialchars($vehicle['veh_reg']) ?>">
</div>
<div class="input-holder">
<label>Chassis Number / VIN</label>
<input type="text" name="veh_chassis" class="input-1" value="<?= htmlspecialchars($vehicle['veh_chassis']) ?>">
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Vehicle Model</label>
<input type="text" name="veh_model" class="input-1" value="<?= htmlspecialchars($vehicle['veh_model']) ?>">
</div>
<div class="input-holder">
<label>Vehicle Type</label>
<select name="veh_type" class="input-1">
<?php foreach (['SUV','Truck','Bus','Sedan'] as $t): ?>
<option value="<?= $t ?>" <?= $vehicle['veh_type']===$t ? 'selected' : '' ?>><?= $t ?></option>
<?php endforeach; ?>
</select>
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Vehicle Color</label>
<input type="text" name="veh_color" class="input-1" value="<?= htmlspecialchars($vehicle['veh_color']) ?>">
</div>
<div class="input-holder">
<label>Year of Manufacture</label>
<input type="text" name="veh_year" class="input-1" value="<?= htmlspecialchars($vehicle['veh_year']) ?>">
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Fuel Type</label>
<select name="fuel_type" class="input-1">
<?php foreach (['Petrol','Diesel'] as $f): ?>
<option value="<?= $f ?>" <?= $vehicle['fuel_type']===$f ? 'selected' : '' ?>><?= $f ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="input-holder">
<label>Mileage</label>
<input type="text" name="veh_mileage" class="input-1" value="<?= htmlspecialchars($vehicle['veh_mileage']) ?>">
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Date of Registration</label>
<input type="date" name="date_reg" class="input-1" value="<?= $vehicle['date_reg'] ?>">
</div>
<div class="input-holder">
<label>Insurance Company</label>
<input type="text" name="ins_comp" class="input-1" value="<?= htmlspecialchars($vehicle['ins_comp']) ?>">
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Policy Number</label>
<input type="text" name="pol_num" class="input-1" value="<?= htmlspecialchars($vehicle['pol_num']) ?>">
</div>
<div class="input-holder">
<label>Insurance Expiry Date</label>
<input type="date" name="exp_date" class="input-1" value="<?= $vehicle['exp_date'] ?>">
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Roadworthy Certification Date</label>
<input type="date" name="road_cert_date" class="input-1" value="<?= $vehicle['road_cert_date'] ?>">
</div>
<div class="input-holder">
<label>Roadworthy Expiry Date</label>
<input type="date" name="road_exp_date" class="input-1" value="<?= $vehicle['road_exp_date'] ?>">
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Last Service Date</label>
<input type="date" name="last_service" class="input-1" value="<?= $vehicle['last_service'] ?>">
</div>
<div class="input-holder">
<label>Next Service Due</label>
<input type="date" name="next_service" class="input-1" value="<?= $vehicle['next_service'] ?>">
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Vehicle Status</label>
<select name="veh_status" class="input-1">
<?php foreach (['Active','Under Maintenance','Out of Service','Disposed'] as $s): ?>
<option value="<?= $s ?>" <?= $vehicle['veh_status']===$s ? 'selected' : '' ?>><?= $s ?></option>
<?php endforeach; ?>
</select>
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Department</label>
<select name="department" class="input-1">
<?php foreach (['HR','Accounts','Sales','NSD','NLD','Marketing','IT','Service'] as $d): ?>
<option value="<?= $d ?>" <?= $vehicle['department']===$d ? 'selected' : '' ?>><?= $d ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="input-holder">
<label>Location</label>
<select name="loc" class="input-1">
<?php foreach (['Accra Branch','Motorway Branch','Legon Branch','Tema Branch','Kumasi Branch','Tarkwa Branch','Takoradi Branch','Tamale Branch'] as $l): ?>
<option value="<?= $l ?>" <?= $vehicle['loc']===$l ? 'selected' : '' ?>><?= $l ?></option>
<?php endforeach; ?>
</select>
</div>
</div>

<br><br>

<div class="row">
<div class="input-holder">
<label>Assigned To</label>
<select name="assigned_to" class="input-1">
<?php foreach ($users as $user): ?>
<option value="<?= $user['id'] ?>" <?= $vehicle['assigned_to']==$user['id'] ? 'selected' : '' ?>>
<?= htmlspecialchars($user['full_name']) ?>
</option>
<?php endforeach; ?>
</select>
</div>
</div>

<div class="row">
<div class="input-holder">
<label>GPS Tracker ID (IMEI)</label>
<input type="text"
       name="tracker_id"
       class="input-1"
       placeholder="15-digit IMEI from SinoTrack device"
       value="<?= htmlspecialchars($vehicle['tracker_id'] ?? '') ?>">
</div>
</div>

<br><br>

<div class="action-buttons">
    <button type="submit" class="edit-btn">Update Vehicle</button>

    <button type="button" class="delete-btn" onclick="confirmDelete(<?= $vehicle['id'] ?>)">
        Delete Vehicle
    </button>
</div>

<script>
function confirmDelete(vehicleId) {
    if (confirm("Are you sure you want to delete this vehicle? This action cannot be undone.")) {
        window.location.href = "app/delete-vehicle.php?id=" + vehicleId;
    } else {
        window.location.href = "edit-veh.php?id=" + vehicleId;
    }
}
</script>


<br><br><br><br>
</form>
</section>
</div>
</body>
</html>

<?php 
} else {
    header("Location: index.php?error=First Login");
    exit();
}
?>
