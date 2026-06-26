<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {
	include "DB_connection.php";
	include "app/Model/Task.php";
	include "app/Model/User.php";

	$stmt = $conn->prepare("
		SELECT i.vehicle_id, i.provider, i.amount, i.description, i.invoice_image, i.created_at, u.full_name
		FROM service_invoices i
		LEFT JOIN users u ON i.submitted_by = u.id
		ORDER BY i.created_at DESC
	");
	$stmt->execute();
	$service_invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>TVIMS | Submitted Invoices</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include "inc/header.php" ?>
<div class="body">
	<?php include "inc/nav.php" ?>
	<div class="page-wrap">
		<div class="page-header">
			<h1>Submitted Invoices</h1>
			<p>Review servicing invoice submissions and supporting records.</p>
		</div>

		<div class="form-card service-history-card maintenance-record-card">
			<?php if (!empty($service_invoices)) { ?>
				<div class="maintenance-table-wrap">
					<table class="maintenance-table">
						<thead>
							<tr>
								<th>Vehicle No.</th>
								<th>Provider</th>
								<th>Amount</th>
								<th>Description</th>
								<th>Image</th>
								<th>Submitted By</th>
								<th>Date Submitted</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($service_invoices as $invoice) { ?>
								<tr>
									<td><?= htmlspecialchars($invoice['vehicle_id'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($invoice['provider'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars(number_format((float)$invoice['amount'], 2)) ?></td>
									<td><?= htmlspecialchars($invoice['description'] ?? 'N/A') ?></td>
									<td>
										<?php if (!empty($invoice['invoice_image'])) { ?>
											<a href="<?= htmlspecialchars($invoice['invoice_image']) ?>" target="_blank" class="fault-action-btn">View Image</a>
										<?php } else { ?>
											N/A
										<?php } ?>
									</td>
									<td><?= htmlspecialchars($invoice['full_name'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($invoice['created_at'] ?? 'N/A') ?></td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			<?php } else { ?>
				<p class="empty-state">No service invoices submitted yet.</p>
			<?php } ?>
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
