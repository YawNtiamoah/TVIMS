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

	$active_repairs = $conn->query("SELECT COUNT(*) FROM vehicle_faults WHERE status IN ('Open', 'In Progress')")->fetchColumn();
	$completed_services = $conn->query("SELECT COUNT(*) FROM recent_jobs")->fetchColumn();
	$reported_faults = $conn->query("SELECT COUNT(*) FROM vehicle_faults")->fetchColumn();

if ($_SESSION['role'] != "admin") {
    $days_to_next_service = get_days_to_next_service($conn, $_SESSION['id']);
    $road_cert_date = get_days_to_road_cert_date($conn, $_SESSION['id']);
    $exp_date = get_days_to_exp_date($conn, $_SESSION['id']);
}


	if ($_SESSION['role'] == "admin") {
		$todaydue_task = count_tasks_due_today($conn, $_SESSION['id']); 
		$overdue_task = count_tasks_overdue($conn, $_SESSION['id']); 
		$nodeadline_task = count_tasks_nodeadline($conn, $_SESSION['id']); 
		$count_all_vehicles = count_all_vehicles($conn); 
		$count_suv = count_vehicle_by_type($conn, 'SUV');
		$count_truck = count_vehicle_by_type($conn, 'Truck');
		$count_bus = count_vehicle_by_type($conn, 'Bus');
		$count_sedan = count_vehicle_by_type($conn, 'Sedan');
		$count_due_service = count_vehicle_due_service($conn);
		$count_inactive = count_inactive($conn, 'Inactive');
		$count_notifications = count_notifications($conn);
		$count_upcoming_insurance = count_upcoming_insurance($conn);
		$count_upcoming_roadworthy = count_upcoming_roadworthy($conn);
		$num_users = count_users($conn, $_SESSION['id']);
	}else{
		$num_my_task = count_my_tasks($conn, $_SESSION['id']);
		$overdue_task = count_my_tasks_overdue($conn, $_SESSION['id']);
		$nodeadline_task = count_my_tasks_nodeadline($conn, $_SESSION['id']); 
		$pending = count_my_pending_tasks($conn, $_SESSION['id']); 
		$in_progress = count_my_in_progress_tasks($conn, $_SESSION['id']); 
		$completed = count_my_completed_tasks($conn, $_SESSION['id']); 
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>TVIMS | Dashboard</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
	<style>
		body {
			background: #f6f7f9;
		}

		.dash-topbar {
			position: sticky;
			top: 0;
			z-index: 1000;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 18px;
			min-height: 76px;
			padding: 14px clamp(18px, 4vw, 48px);
			background: rgba(255, 255, 255, 0.86);
			border-bottom: 1px solid rgba(217, 222, 232, 0.9);
			backdrop-filter: blur(18px) saturate(160%);
		}

		.dash-profile {
			display: flex;
			align-items: center;
			gap: 12px;
			min-width: 0;
		}

		.dash-profile img {
			width: 44px;
			height: 44px;
			border-radius: 50%;
			object-fit: cover;
			border: 2px solid #fff;
			box-shadow: 0 8px 22px rgba(17, 24, 39, 0.12);
		}

		.dash-profile strong {
			display: block;
			color: #111827;
			font-size: 15px;
			line-height: 1.1;
		}

		.dash-profile span {
			display: block;
			margin-top: 3px;
			color: #6b7280;
			font-size: 12px;
			text-transform: capitalize;
		}

		.dash-top-actions {
			display: flex;
			align-items: center;
			gap: 18px;
		}

		.dash-brand {
			font-size: 22px;
			font-weight: 800;
			letter-spacing: 0;
			color: #111827;
		}

		.dash-brand b {
			color: #e11d2e;
		}

		.dash-menu {
			position: relative;
		}

		.dash-menu-trigger {
			width: 44px;
			height: 44px;
			display: grid;
			place-items: center;
			padding: 0;
			border: 1px solid transparent;
			border-radius: 10px;
			background: transparent;
			color: #111827;
			cursor: pointer;
			box-shadow: none;
			transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 1.5s ease, background 1.5s ease, color 1.5s ease;
		}

		.dash-menu-trigger i {
			font-size: 20px;
			line-height: 1;
		}

		.dash-menu-trigger:hover,
		.dash-menu:focus-within .dash-menu-trigger {
			background: transparent;
			box-shadow: inset 0 12px 28px rgba(17, 24, 39, 0.10);
			color: #e11d2e;
			transform: translateY(6px) scale(0.98);
			transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease, color 0.18s ease;
		}

		.dash-menu-panel {
			position: absolute;
			top: calc(100% + 12px);
			right: 0;
			width: min(280px, calc(100vw - 36px));
			padding: 0;
			border: 1px solid rgba(217, 222, 232, 0.95);
			border-radius: 12px;
			background: rgba(255, 255, 255, 0.96);
			box-shadow: 0 24px 60px rgba(17, 24, 39, 0.16);
			backdrop-filter: blur(18px);
			opacity: 0;
			visibility: hidden;
			transform: translateY(-8px);
			transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
		}

		.dash-menu:hover .dash-menu-panel,
		.dash-menu:focus-within .dash-menu-panel {
			opacity: 1;
			visibility: visible;
			transform: translateY(0);
		}

		.dash-menu-panel a {
			display: flex;
			align-items: center;
			gap: 10px;
			width: 100%;
			box-sizing: border-box;
			padding: 11px 12px;
			border-radius: 8px;
			color: #1f2937;
			text-decoration: none;
			font-size: 14px;
			font-weight: 600;
			background: transparent;
			transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 1.5s ease, background 1.5s ease, color 1.5s ease;
		}

			.dash-menu-panel a:hover {
				background: transparent;
				box-shadow: inset 0 12px 28px rgba(17, 24, 39, 0.10);
				transform: translateY(6px) scale(0.98);
				transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease, color 0.18s ease;
			}

			.dash-menu-panel a.active,
			.dash-menu-panel a[aria-current="page"] {
				color: #e11d2e;
			}

			.dash-menu-panel i {
				width: 18px;
				text-align: center;
				color: #e11d2e;
		}

		.dash-page {
			min-height: calc(100vh - 76px);
			padding: clamp(24px, 4vw, 56px);
		}

		.dash-heading {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 18px;
			margin-bottom: clamp(24px, 4vw, 42px);
		}

		.dash-heading-copy {
			transform: translateY(-8px);
		}

		.dash-heading h1 {
			margin: 0;
			color: #111827;
			font-size: clamp(30px, 4vw, 54px);
			line-height: 1;
			font-weight: 800;
			letter-spacing: 0;
		}

		.dash-heading p {
			margin: 10px 0 0;
			color: #6b7280;
			font-size: 15px;
		}

		.dash-maint-carousel {
			position: relative;
			width: min(46vw, 760px);
			min-width: 420px;
			height: clamp(112px, 10vw, 150px);
			overflow: hidden;
			border: 1px solid rgba(217, 222, 232, 0.86);
			border-radius: 14px;
			background: rgba(255, 255, 255, 0.50);
			box-shadow: inset 0 12px 30px rgba(17, 24, 39, 0.045);
			backdrop-filter: blur(14px) saturate(150%);
			flex: 0 0 auto;
		}

		.dash-maint-track {
			height: 100%;
			display: flex;
			width: 300%;
			animation: maintenanceCarousel 15s infinite;
		}

		.dash-maint-slide {
			width: 33.333%;
			height: 100%;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: clamp(18px, 3vw, 48px);
			padding: clamp(20px, 2vw, 30px) clamp(28px, 3vw, 46px);
			color: #111827;
			text-decoration: none;
		}

		.dash-maint-icon {
			width: clamp(52px, 5vw, 78px);
			height: clamp(52px, 5vw, 78px);
			display: grid;
			place-items: center;
			border-radius: 14px;
			background: rgba(225, 29, 46, 0.08);
			color: #e11d2e;
			font-size: clamp(24px, 2.4vw, 36px);
			flex: 0 0 auto;
		}

		.dash-maint-copy {
			display: flex;
			align-items: baseline;
			justify-content: flex-end;
			gap: 12px;
			flex: 1;
			min-width: 0;
		}

		.dash-maint-count {
			color: #59000a;
			font-size: clamp(36px, 4vw, 58px);
			font-weight: 900;
			font-variant-numeric: tabular-nums;
			line-height: 1;
		}

		.dash-maint-label {
			color: #334155;
			font-size: clamp(15px, 1.2vw, 20px);
			font-weight: 750;
			line-height: 1.15;
			white-space: nowrap;
		}

		.dash-maint-dots {
			position: absolute;
			left: 50%;
			bottom: 12px;
			display: flex;
			gap: 6px;
			transform: translateX(-50%);
		}

		.dash-maint-dots span {
			width: 6px;
			height: 6px;
			border-radius: 50%;
			background: rgba(89, 0, 10, 0.18);
			animation: maintenanceDot 15s infinite;
		}

		.dash-maint-dots span:nth-child(2) {
			animation-delay: 5s;
		}

		.dash-maint-dots span:nth-child(3) {
			animation-delay: 10s;
		}

		@keyframes maintenanceCarousel {
			0%, 28% { transform: translateX(0); }
			33%, 61% { transform: translateX(-33.333%); }
			66%, 94% { transform: translateX(-66.666%); }
			100% { transform: translateX(0); }
		}

		@keyframes maintenanceDot {
			0%, 28% { background: #59000a; transform: scale(1.5); }
			33%, 100% { background: rgba(89, 0, 10, 0.18); transform: scale(1); }
		}

		.dash-dashboard-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(min(230px, 100%), 1fr));
			gap: 0;
			padding: 0;
		}

		.dash-dashboard-grid .dashboard-item {
			min-height: clamp(190px, 23vw, 270px);
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 18px;
			padding: clamp(24px, 3vw, 38px);
			border: 1px solid transparent;
			border-radius: 14px;
			background: transparent;
			box-shadow: none;
			font-family: "Inter", "Helvetica Neue", Arial, sans-serif;
			transition: transform 1.5s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 1.5s ease, background 1.5s ease;
		}

		.dash-dashboard-grid .dashboard-item:hover {
			background: transparent;
			box-shadow: inset 0 12px 28px rgba(17, 24, 39, 0.10);
			transform: translateY(6px) scale(0.98);
			transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
		}

		.dash-dashboard-grid .dashboard-icon,
		.dash-dashboard-grid .veh_health-img {
			width: clamp(92px, 9vw, 142px);
			height: clamp(92px, 9vw, 142px);
			margin: 0;
			object-fit: contain;
		}

		.dash-dashboard-grid .dashboard-item span {
			color: #111827;
			font-weight: 600;
			line-height: 1.3;
			text-align: center;
			letter-spacing: 0;
		}

		.dash-dashboard-grid .tile-text {
			display: flex;
			align-items: baseline;
			justify-content: center;
			gap: 7px;
			flex-wrap: wrap;
		}

		.dash-dashboard-grid .dashboard-item .tile-count {
			font-size: clamp(28px, 3vw, 44px);
			font-weight: 900;
			font-variant-numeric: tabular-nums;
			line-height: 1;
			color: #59000a;
		}

		.dash-dashboard-grid .dashboard-item .tile-label {
			font-size: clamp(15.5px, 1.16vw, 19px);
			font-weight: 650;
			color: #475569;
		}

		.dash-dashboard-grid .dashboard-item .tracking-label {
			font-size: clamp(17px, 1.35vw, 22px);
			font-weight: 700;
			color: #111827;
			max-width: 13ch;
			text-wrap: balance;
		}

		.dash-dashboard-grid .service-calendar {
			transform: scale(1.18);
			margin-bottom: 14px;
		}

		@media (max-width: 700px) {
			.dash-topbar {
				align-items: flex-start;
				padding: 12px 16px;
			}

			.dash-brand {
				display: none;
			}

			.dash-page {
				padding: 22px 16px 34px;
			}

			.dash-heading {
				align-items: flex-start;
				flex-direction: column;
			}

			.dash-maint-carousel {
				width: 100%;
				min-width: 0;
				height: 118px;
			}

			.dash-maint-slide {
				padding: 20px 22px;
			}

			.dash-maint-copy {
				justify-content: flex-start;
			}
		}

		@media (min-width: 701px) and (max-width: 1100px) {
			.dash-heading {
				align-items: flex-start;
				flex-direction: column;
			}

			.dash-maint-carousel {
				width: min(100%, 760px);
				min-width: 0;
				align-self: flex-end;
			}
		}
	</style>
</head>
<body>
	<header class="dash-topbar">
		<div class="dash-profile">
			<img src="img/user.png" alt="Profile picture">
			<div>
				<strong><?=htmlspecialchars($_SESSION['username'])?></strong>
				<span><?=htmlspecialchars($_SESSION['role'])?></span>
			</div>
		</div>

		<div class="dash-top-actions">
			<div class="dash-brand"><b>T</b>VIMS</div>
			<div class="dash-menu">
				<button class="dash-menu-trigger" type="button" aria-label="Open navigation menu">
					<i class="fa fa-th-large" aria-hidden="true"></i>
				</button>
				<div class="dash-menu-panel">
					<?php if ($_SESSION['role'] == "employee") { ?>
						<a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a>
						<a href="inventory.php"><i class="fa fa-book"></i><span>Legal</span></a>
						<a href="maintenance.php"><i class="fa fa-cog"></i><span>Maintenance</span></a>
						<a href="profile.php"><i class="fa fa-user"></i><span>Profile</span></a>
						<a href="notifications.php"><i class="fa fa-bell"></i><span>Notifications</span></a>
						<a href="logout.php"><i class="fa fa-sign-out"></i><span>Logout</span></a>
					<?php } else { ?>
						<a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a>
						<a href="user.php"><i class="fa fa-users"></i><span>Users</span></a>
						<a href="create_veh.php"><i class="fa fa-plus"></i><span>Add Vehicle</span></a>
						<a href="all_vehicles.php"><i class="fa fa-th"></i><span>Fleet</span></a>
						<a href="maintenance.php"><i class="fa fa-cog"></i><span>Maintenance</span></a>
						<a href="notifications.php"><i class="fa fa-bell"></i><span>Notifications</span></a>
						<a href="logout.php"><i class="fa fa-sign-out"></i><span>Logout</span></a>
					<?php } ?>
				</div>
			</div>
		</div>
	</header>

		<!-- Dashboard Section -->
		<main class="dash-page">
			<div class="dash-heading">
				<div class="dash-heading-copy">
					<h1>Dashboard</h1>
					<p>Fleet operations, compliance, and tracking at a glance.</p>
				</div>
				<?php if ($_SESSION['role'] == "admin") { ?>
					<section class="dash-maint-carousel" aria-label="Maintenance overview">
						<div class="dash-maint-track">
							<a href="report_fault.php?return_to=dashboard.php" class="dash-maint-slide">
								<span class="dash-maint-icon"><i class="fa fa-wrench"></i></span>
								<span class="dash-maint-copy">
									<span class="dash-maint-count"><?= $active_repairs ?></span>
									<span class="dash-maint-label">Active Repairs</span>
								</span>
							</a>
							<a href="service_history.php?return_to=dashboard.php" class="dash-maint-slide">
								<span class="dash-maint-icon"><i class="fa fa-check-circle"></i></span>
								<span class="dash-maint-copy">
									<span class="dash-maint-count"><?= $completed_services ?></span>
									<span class="dash-maint-label">Completed Services</span>
								</span>
							</a>
							<a href="report_fault.php?return_to=dashboard.php" class="dash-maint-slide">
								<span class="dash-maint-icon"><i class="fa fa-exclamation-triangle"></i></span>
								<span class="dash-maint-copy">
									<span class="dash-maint-count"><?= $reported_faults ?></span>
									<span class="dash-maint-label">Reported Faults</span>
								</span>
							</a>
						</div>
						<div class="dash-maint-dots" aria-hidden="true">
							<span></span>
							<span></span>
							<span></span>
						</div>
					</section>
				<?php } ?>
			</div>

			<?php if ($_SESSION['role'] == "admin") { ?>
				<div class="dashboard dash-dashboard-grid">
					<a  href="user.php" class="dashboard-item">
						<img src="img/users.svg" alt="SUV Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$num_users?></span><span class="tile-label">Users</span></span>
					</a>

					<a  href="all_vehicles.php" class="dashboard-item">
						<img src="img/allveh.svg" alt="allveh Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_all_vehicles?></span><span class="tile-label">Fleet Vehicles</span></span>
					</a>

					<a  href="suv.php" class="dashboard-item">
						<img src="img/suv.svg" alt="SUV Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_suv?></span><span class="tile-label">SUVs</span></span>
					</a>

					 <a href="truck.php" class="dashboard-item">
   					 <img src="img/truck.svg" alt="truck Icon" class="dashboard-icon">
    				 <span class="tile-text"><span class="tile-count"><?=$count_truck?></span><span class="tile-label">Trucks</span></span>
					 </a>


					<a  href="bus.php" class="dashboard-item">
						<img src="img/bus.svg" alt="bus Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_bus?></span><span class="tile-label">Buses</span></span>
					</a>

					<a  href="sedan.php" class="dashboard-item">
					<img src="img/sedan.svg" alt="Sedan Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_sedan?></span><span class="tile-label">Sedans</span></span>
					</a>

					<a  href="dfs.php" class="dashboard-item">
						<img src="img/dfs.svg" alt="dfs Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_due_service?></span><span class="tile-label">Service Due</span></span>
					</a>

					<a  href="inactive.php" class="dashboard-item">
						<img src="img/inactive.svg" alt="inactive Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_inactive?></span><span class="tile-label">Inactive</span></span>
					</a>

					<a  href="notifications.php" class="dashboard-item">
						<img src="img/notifs.svg" alt="notifs Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_notifications?></span><span class="tile-label">Alerts</span></span>
					</a>

					<a  href="ins_exp.php" class="dashboard-item">
						<img src="img/ins_exp.svg" alt="ins_exp Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_upcoming_insurance?></span><span class="tile-label">Insurance Due</span></span>
					</a>

					<a  href="road_exp.php" class="dashboard-item">
						<img src="img/road_exp.png" alt="ins_exp Icon" class="dashboard-icon">
						<span class="tile-text"><span class="tile-count"><?=$count_upcoming_roadworthy?></span><span class="tile-label">Roadworthy Due</span></span>
					</a>

					<a href="veh_stat.php" class="dashboard-item">
						<img src="img/veh_stat.svg" alt="ins_exp Icon" class="dashboard-icon">
						<span class="tracking-label">Vehicle Tracking</span>
					</a>
				</div>
			<?php }
				 else { ?>
				<div class="dashboard dash-dashboard-grid">
					<a href="veh_health.php" class="dashboard-item">
						<img src="img/veh_health.png" alt="ins_exp Icon" class="veh_health-img">
						<span>Vehicle Health</span> 		
					</a>


					<a href=".php" class="dashboard-item">
			    <div class="service-calendar">
			        <div class="rings">
			            <span></span>
			            <span></span>
			            <span></span>
			        </div>
			        <div class="page-curl"></div>
			       <div class="service-days">
					<?= $days_to_next_service !== null ? $days_to_next_service : '--'; ?>
				 </div>
			    </div><br><br><br><br>
			    <span>Days to next Service</span>
			</a>

					<a href=".php" class="dashboard-item">
						<img src="img/req_main.png" alt="notifs Icon" class="dashboard-icon">
						<span>Service | Maintenance Requests</span>
					</a>

					<a href=".php" class="dashboard-item">
						<img src="img/ser_his.png" alt="notifs Icon" class="dashboard-icon">
						<span>Service History</span>
					</a>
  
									<a href=".php" class="dashboard-item">
			    <div class="service-calendar">
			        <div class="rings">
			            <span></span>
			            <span></span>
			            <span></span>
			        </div>
			        <div class="page-curl"></div>
			       <div class="service-days">
					<?= $exp_date !== null ? $exp_date : '--'; ?>
				 </div>
			    </div><br><br><br><br>
			    <span>Days to Insurance renewal</span>
			</a>

								<a href=".php" class="dashboard-item">
			    <div class="service-calendar">
			        <div class="rings">
			            <span></span>
			            <span></span>
			            <span></span>
			        </div>
			        <div class="page-curl"></div>
			       <div class="service-days">
					<?= $road_cert_date !== null ? $road_cert_date : '--'; ?>
				 </div>
			    </div><br><br><br><br>
			    <span>Days to Roadworthy renewal</span>
			</a>
				</div>
			<?php } ?>
		</main>
		<script>
		document.addEventListener("DOMContentLoaded", () => {
			const current = location.pathname.split("/").pop();
			document.querySelectorAll(".dash-menu-panel a").forEach(link => {
				if (link.getAttribute("href") === current) {
					link.classList.add("active");
					link.setAttribute("aria-current", "page");
				}
			});

			document.querySelectorAll('a[href]').forEach(link => {
				const rawHref = link.getAttribute('href');
				if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) return;

			const url = new URL(rawHref, window.location.href);
			if (url.origin !== window.location.origin) return;
			if (!url.pathname.endsWith('.php')) return;
			if (url.pathname === window.location.pathname) return;
			if (url.pathname.includes('/app/') || url.pathname.includes('/php/')) return;
			if (/\/(logout|delete-[^/]+)\.php$/.test(url.pathname)) return;
			if (url.searchParams.has('return_to')) return;

			url.searchParams.set('return_to', 'dashboard.php');
			link.href = url.pathname + url.search + url.hash;
		});
	});
	</script>
</body>
</html>

<?php 
}else{ 
	$em = "First Login";
	header("Location: index.php?error=$em");
	exit();
}	
?>
