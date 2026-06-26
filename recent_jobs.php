<?php 
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {

	include "DB_connection.php";
	include "app/Model/Task.php";
	include "app/Model/User.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title>TVIMS | Recent Jobs Done</title>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include "inc/header.php" ?>

<div class="body">

	<?php include "inc/nav.php" ?>

	<div class="page-wrap">

		<div class="page-header">

			<h1>Recent Jobs Done</h1>

			<p>
				Log completed repairs and review recently finished maintenance activities.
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

			<form action="php/submit_recent_job.php" method="POST">

				<div class="form-group">
					<label>Vehicle No.</label>
					<input type="text" name="vehicle_id" required>
				</div>

				<div class="form-group">
					<label>Job Title</label>
					<input type="text" name="job_title" required>
				</div>

				<div class="form-group">
					<label>Service Provider</label>
					<input type="text" name="provider" required>
				</div>

				<div class="form-group">
					<label>Date Completed</label>
					<input type="date" name="date_completed" required>
				</div>

				<div class="form-group">
					<label>Cost</label>
					<input type="number" name="cost" min="0" step="0.01">
				</div>

				<div class="form-group">
					<label>Job Description</label>
					<textarea name="description" required></textarea>
				</div>

				<button type="submit" class="btn">Submit Job</button>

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
