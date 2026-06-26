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
		SELECT f.id, f.vehicle_id, f.fault_category, f.priority, f.date_reported, f.reported_by, f.description, f.status, u.full_name
		FROM vehicle_faults f
		LEFT JOIN users u ON f.submitted_by = u.id
		ORDER BY f.date_reported DESC, f.created_at DESC
	");
	$stmt->execute();
	$reported_faults = $stmt->fetchAll(PDO::FETCH_ASSOC);

	function fault_status_badge($status) {
		$status = strtolower(trim((string) $status));
		if ($status === 'resolved') return 'badge-completed';
		if ($status === 'in progress') return 'badge-progress';
		return 'badge-pending';
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>TVIMS | Reported Faults</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include "inc/header.php" ?>
<div class="body">
	<?php include "inc/nav.php" ?>
	<div class="page-wrap">
		<div class="page-header">
			<h1>Reported Faults</h1>
			<p>Track reported faults and move repair work from open to resolved.</p>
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

		<div class="form-card service-history-card maintenance-record-card">
			<?php if (!empty($reported_faults)) { ?>
				<div class="maintenance-table-wrap">
					<table class="maintenance-table">
						<thead>
							<tr>
								<th>Vehicle No.</th>
								<th>Category</th>
								<th>Priority</th>
								<th>Date Reported</th>
								<th>Reported By</th>
								<th>Status</th>
								<th>Submitted By</th>
								<?php if ($_SESSION['role'] == "admin") { ?>
									<th>Action</th>
								<?php } ?>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($reported_faults as $fault) { ?>
								<tr>
									<td><?= htmlspecialchars($fault['vehicle_id'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($fault['fault_category'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($fault['priority'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($fault['date_reported'] ?: 'N/A') ?></td>
									<td><?= htmlspecialchars($fault['reported_by'] ?? 'N/A') ?></td>
									<td>
										<span class="<?= fault_status_badge($fault['status'] ?? '') ?>">
											<?= htmlspecialchars($fault['status'] ?? 'N/A') ?>
										</span>
									</td>
									<td><?= htmlspecialchars($fault['full_name'] ?? 'N/A') ?></td>
									<?php if ($_SESSION['role'] == "admin") { ?>
										<td>
											<?php if (($fault['status'] ?? '') === 'Open') { ?>
												<form class="fault-action-form" action="php/update_fault_status.php" method="POST">
													<input type="hidden" name="fault_id" value="<?= (int) $fault['id'] ?>">
													<input type="hidden" name="action" value="start">
													<button type="submit" class="fault-action-btn">
														<i class="fa fa-play"></i>
														Start Repair
													</button>
												</form>
											<?php } elseif (($fault['status'] ?? '') === 'In Progress') { ?>
												<details class="fault-resolve-details">
													<summary>
														<i class="fa fa-check"></i>
														Resolve
													</summary>
													<form class="fault-resolve-form" action="php/update_fault_status.php" method="POST">
														<input type="hidden" name="fault_id" value="<?= (int) $fault['id'] ?>">
														<input type="hidden" name="action" value="resolve">
														<input type="text" name="provider" placeholder="Service provider" required>
														<input type="date" name="date_completed" required>
														<input type="number" name="cost" placeholder="Cost" min="0" step="0.01">
														<textarea name="description" placeholder="Repair note" required><?= htmlspecialchars($fault['description'] ?? '') ?></textarea>
														<button type="submit" class="fault-action-btn">
															<i class="fa fa-check-circle"></i>
															Mark Resolved
														</button>
													</form>
												</details>
											<?php } else { ?>
												<span class="fault-done-label">
													<i class="fa fa-check-circle"></i>
													Done
												</span>
											<?php } ?>
										</td>
									<?php } ?>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			<?php } else { ?>
				<p class="empty-state">No vehicle faults reported yet.</p>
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
