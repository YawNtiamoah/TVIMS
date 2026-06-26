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

	<title>TVIMS | Report Servicing Invoice</title>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include "inc/header.php" ?>

<div class="body">

	<?php include "inc/nav.php" ?>

	<div class="page-wrap">

		<div class="page-header">

			<h1>Report Servicing Invoice</h1>

			<p>
				Submit invoices for completed vehicle servicing and maintain proper financial records.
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

		<div class="form-card invoice-form-card">

			<form action="php/submit_invoice.php" method="POST" enctype="multipart/form-data">

				<div class="form-group">
					<label>Vehicle No.</label>
					<input type="text" name="vehicle_id" required>
				</div>

				<div class="form-group">
					<label>Service Provider</label>
					<input type="text" name="provider" required>
				</div>

				<div class="form-group">
					<label>Invoice Amount</label>
					<input type="number" name="amount" required>
				</div>

				<div class="form-group">
					<label>Service Description</label>
					<textarea name="description" required></textarea>
				</div>

				<div class="form-group">
					<label>Invoice Image</label>
					<input type="file" name="invoice_image" accept="image/*">
				</div>

				<button type="submit" class="btn">Submit Invoice</button>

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
