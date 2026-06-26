<?php 
session_start();

// Prevent browser caching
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

	<title>TVIMS | Maintenance</title>

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<!-- MAIN CSS -->
	<link rel="stylesheet" href="css/style.css">

</head>

<body>

	<?php include "inc/header.php" ?>

	<div class="body">

		<?php include "inc/nav.php" ?>

		<section class="section-1 maintenance-dashboard-page">

			<div class="maint-hero">
				<h1>Maintenance</h1>
				<p>Service readiness, repair activity, and vehicle health records at a glance.</p>
			</div>

			<div class="maint-record-links">
				<a href="submitted_invoices.php" class="maint-record-link">
					<div class="maint-icon">
						<i class="fa fa-file-text-o"></i>
					</div>
					<div class="maint-card-content">
						<h3>Submitted Invoices</h3>
						<p>Review invoice records and uploaded servicing documents.</p>
					</div>
					<i class="fa fa-chevron-right maint-arrow"></i>
				</a>
				<a href="saved_recent_jobs.php" class="maint-record-link">
					<div class="maint-icon">
						<i class="fa fa-check-square-o"></i>
					</div>
					<div class="maint-card-content">
						<h3>Saved Recent Jobs</h3>
						<p>View completed jobs recorded by the maintenance team.</p>
					</div>
					<i class="fa fa-chevron-right maint-arrow"></i>
				</a>
				<a href="reported_faults.php" class="maint-record-link">
					<div class="maint-icon">
						<i class="fa fa-exclamation-triangle"></i>
					</div>
					<div class="maint-card-content">
						<h3>Reported Faults</h3>
						<p>Track open repairs, progress updates, and resolutions.</p>
					</div>
					<i class="fa fa-chevron-right maint-arrow"></i>
				</a>
			</div>

			<div class="maint-grid">

				<a href="rep_invoice.php" class="maint-card">
					<div class="maint-icon">
						<i class="fa fa-file-text-o"></i>
					</div>
					<div class="maint-card-content">
						<h3>Report Servicing Invoice</h3>
						<p>Submit servicing costs and supporting invoice records.</p>
					</div>
					<i class="fa fa-chevron-right maint-arrow"></i>
				</a>

				<a href="service_history.php" class="maint-card">
					<div class="maint-icon">
						<i class="fa fa-history"></i>
					</div>
					<div class="maint-card-content">
						<h3>Service History</h3>
						<p>Review completed service records and repair history.</p>
					</div>
					<i class="fa fa-chevron-right maint-arrow"></i>
				</a>

				<a href="recent_jobs.php" class="maint-card">
					<div class="maint-icon">
						<i class="fa fa-check-square-o"></i>
					</div>
					<div class="maint-card-content">
						<h3>Recent Jobs Done</h3>
						<p>Log finished maintenance activity and repair outcomes.</p>
					</div>
					<i class="fa fa-chevron-right maint-arrow"></i>
				</a>

				<a href="report_fault.php" class="maint-card">
					<div class="maint-icon">
						<i class="fa fa-exclamation-triangle"></i>
					</div>
					<div class="maint-card-content">
						<h3>Report Vehicle Fault</h3>
						<p>Record faults and flag vehicles that need attention.</p>
					</div>
					<i class="fa fa-chevron-right maint-arrow"></i>
				</a>

			</div>

		</section>

	</div>

	<script>

		// Highlight Maintenance menu
		var links = document.querySelectorAll("#navList a");

		links.forEach(function(link){

			if(link.getAttribute("href") === "maintenance.php"){
				link.parentElement.classList.add("active");
			}

		});

	</script>

</body>
</html>

<?php 

} else { 

	$em = "First Login";
	header("Location: index.php?error=$em");
	exit();

}

?>
