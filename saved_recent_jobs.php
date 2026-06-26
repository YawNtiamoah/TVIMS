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
		SELECT r.vehicle_id, r.job_title, r.provider, r.date_completed, r.cost, u.full_name
		FROM recent_jobs r
		LEFT JOIN users u ON r.submitted_by = u.id
		ORDER BY r.date_completed DESC, r.created_at DESC
	");
	$stmt->execute();
	$recent_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>TVIMS | Saved Recent Jobs</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include "inc/header.php" ?>
<div class="body">
	<?php include "inc/nav.php" ?>
	<div class="page-wrap">
		<div class="page-header">
			<h1>Saved Recent Jobs</h1>
			<p>Review completed maintenance jobs submitted into the system.</p>
		</div>

		<div class="form-card service-history-card maintenance-record-card">
			<?php if (!empty($recent_jobs)) { ?>
				<div class="maintenance-table-wrap">
					<table class="maintenance-table">
						<thead>
							<tr>
								<th>Vehicle No.</th>
								<th>Job Title</th>
								<th>Provider</th>
								<th>Date Completed</th>
								<th>Cost</th>
								<th>Submitted By</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($recent_jobs as $job) { ?>
								<tr>
									<td><?= htmlspecialchars($job['vehicle_id'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($job['job_title'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($job['provider'] ?? 'N/A') ?></td>
									<td><?= htmlspecialchars($job['date_completed'] ?: 'N/A') ?></td>
									<td><?= $job['cost'] !== null ? htmlspecialchars(number_format((float)$job['cost'], 2)) : 'N/A' ?></td>
									<td><?= htmlspecialchars($job['full_name'] ?? 'N/A') ?></td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			<?php } else { ?>
				<p class="empty-state">No recent jobs saved yet.</p>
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
