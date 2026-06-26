<?php 
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {

	include "DB_connection.php";
	include "app/Model/Task.php";
	include "app/Model/User.php";

	$users = get_all_users($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title>TVIMS | Report Vehicle Fault</title>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include "inc/header.php" ?>

<div class="body">

	<?php include "inc/nav.php" ?>

	<div class="page-wrap">

		<div class="page-header">

			<h1>Report Vehicle Fault</h1>

			<p>
				Quickly report vehicle faults and notify maintenance personnel for immediate action.
			</p>

		</div>

		<?php if(isset($_GET['success'])) { ?>
			<div class="success" role="alert">
				<?= htmlspecialchars(stripslashes($_GET['success'])) ?>
			</div>
		<?php } ?>

		<?php if(isset($_GET['error'])) { ?>
			<div class="danger" role="alert">
				<?= htmlspecialchars(stripslashes($_GET['error'])) ?>
			</div>
		<?php } ?>

		<div class="form-card invoice-form-card maintenance-form-card">

			<form action="php/submit_vehicle_fault.php" method="POST">

				<div class="form-group">
					<label>Vehicle No.</label>
					<input type="text" name="vehicle_id" required>
				</div>

				<div class="form-group">
					<label>Fault Category</label>
					<input type="text" name="fault_category" required>
				</div>

				<div class="form-group">
					<label>Fault Priority</label>
					<select name="priority" required>
						<option value="">Select Priority</option>
						<option value="Low">Low</option>
						<option value="Medium">Medium</option>
						<option value="High">High</option>
						<option value="Critical">Critical</option>
					</select>
				</div>

				<div class="form-group">
					<label>Date Reported</label>
					<input type="date" name="date_reported" required>
				</div>

				<div class="form-group">
					<label>Reported By</label>
					<select name="reported_by" required>
						<option value="">Select user</option>
						<?php foreach ($users as $user) { ?>
							<option value="<?= htmlspecialchars($user['full_name']) ?>">
								<?= htmlspecialchars($user['full_name']) ?>
							</option>
						<?php } ?>
					</select>
				</div>

				<div class="form-group">
					<label>Fault Description</label>
					<textarea name="description" required></textarea>
				</div>

				<button type="submit" class="btn">Submit Fault</button>

			</form>

		</div>

	</div>

</div>

</body>
</html>

<?php 
} else { 
	$em = "First Login";
	header("Location: index.php?error=$em");
	exit();
}
?>
