<?php 
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
	include "DB_connection.php";
	include "app/Model/User.php";

	$admin_id = $_SESSION['id'];

// Branch filter (default: all)
	$filter_loc = isset($_GET['loc']) ? trim($_GET['loc']) : 'all';

	// Fetch vehicles (always works for all + filtered)
	$stmt = $conn->prepare("
		SELECT * 
		FROM vehicles 
		WHERE (:loc = 'all' OR loc = :loc)
		ORDER BY id DESC
	");
	$stmt->bindParam(':loc', $filter_loc, PDO::PARAM_STR);
	$stmt->execute();
	$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

	$users = get_all_users($conn); 
?>


<!DOCTYPE html>
<html>
<head>
	<title>All Vehicles</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
	<style>
/* Modal overlay */
.modal {
	display: none;
	position: fixed;
	z-index: 100;
	inset: 0;
	background: rgba(0, 0, 0, 0.55);
	backdrop-filter: blur(3px);
	animation: fadeIn 0.25s ease-in-out;
}

/* Modal container */
.modal-content {
	background: #ffffff;
	margin: 60px auto;
	padding: 24px 28px 28px;
	border-radius: 12px;
	width: 75%;
	max-width: 900px;
	box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
	animation: slideUp 0.3s ease-in-out;
	position: relative;
}

/* Modal header */
.modal-content h3 {
	margin: 0 0 20px;
	font-size: 20px;
	font-weight: 600;
	color: #333;
	border-bottom: 1px solid #eee;
	padding-bottom: 10px;
}

/* Close button */
.close-modal {
	position: absolute;
	top: 14px;
	right: 18px;
	font-size: 26px;
	color: #999;
	cursor: pointer;
	transition: color 0.2s ease, transform 0.2s ease;
}
.close-modal:hover {
	color: #333;
	transform: scale(1.1);
}

/* Vehicle details table */
#veh-details table {
	width: 100%;
	border-collapse: separate;
	border-spacing: 0;
	font-size: 14px;
	color: #444;
}

#veh-details tr {
	transition: background-color 0.2s ease;
}

#veh-details tr:nth-child(even) {
	background-color: #f8f9fb;
}

#veh-details tr:hover {
	background-color: #eef3ff;
}

/* Label column */
#veh-details td:first-child {
	width: 30%;
	padding: 10px 12px;
	font-weight: 600;
	color: #555;
	background: #f3f5f9;
	border-top-left-radius: 6px;
	border-bottom-left-radius: 6px;
}

/* Value column */
#veh-details td:last-child {
	padding: 10px 12px;
	color: #222;
	border-top-right-radius: 6px;
	border-bottom-right-radius: 6px;
}

/* Table cell borders (soft) */
#veh-details td {
	border-bottom: 1px solid #e6e8ee;
}

/* Remove border from last row */
#veh-details tr:last-child td {
	border-bottom: none;
}

/* Animations */
@keyframes fadeIn {
	from { opacity: 0; }
	to { opacity: 1; }
}

@keyframes slideUp {
	from { transform: translateY(20px); opacity: 0; }
	to { transform: translateY(0); opacity: 1; }
}

/* Existing table alignment untouched */
table.main-table td {
	text-align: center;
}
</style>

</head>
<body>
<?php include "inc/header.php" ?>
<div class="body">
	<?php include "inc/nav.php" ?>
	<section class="section-1">
	<!-- Dropdown Filter -->
	<div class="dropdown">
		<button class="dropbtn">Filter by Branch</button>
		<div class="dropdown-content">
			<a href="all_vehicles.php?loc=all">All</a>
			<a href="all_vehicles.php?loc=Accra Branch">Accra</a>
			<a href="all_vehicles.php?loc=Motorway Branch">Motorway</a>
			<a href="all_vehicles.php?loc=Legon Branch">Legon</a>
			<a href="all_vehicles.php?loc=Tema Branch">Tema</a>
			<a href="all_vehicles.php?loc=Kumasi Branch">Kumasi</a>
			<a href="all_vehicles.php?loc=Tarkwa Branch">Tarkwa</a>	
			<a href="all_vehicles.php?loc=Takoradi Branch">Takoradi</a>
			<a href="all_vehicles.php?loc=Tamale Branch">Tamale</a>
		</div>
	</div>
<br>
	<h4 class="title-2">All Vehicles (<?= count($vehicles) ?>)</h4>
	<?php if(isset($_GET['success'])) {?>
		<div class="success" role="alert">
			<?= stripcslashes($_GET['success']); ?>
		</div>
	<?php } ?>

	<?php if ($vehicles != 0) { ?>
	<table class="main-table">
		<thead>
		<tr>
			<th>Registration</th>
			<th>Insurance Company</th>
			<th>Expiry Date</th>
			<th>Next Service</th>
			<th>Status</th>
			<th>Department</th>
			<th>Location</th>
			<th>Assigned To</th>
			<th>Action</th>
		</tr>
		</thead>
		<?php $i=0; foreach ($vehicles as $veh) { 
			$assigned_name = '';
			foreach ($users as $user) {
				if ($user['id'] == $veh['assigned_to']) $assigned_name = $user['full_name'];
			}
		?>
		<tr>
			<td><?=$veh['veh_reg']?></td>
			<td><?=$veh['ins_comp']?></td>
			<td><?=$veh['exp_date']?></td>
			<td><?=$veh['next_service']?></td>
			<td>
	<?php 
		$status = strtolower(trim($veh['veh_status']));
		$badgeClass = '';

		if ($status === 'active') $badgeClass = 'badge-completed';
		elseif ($status === 'under maintenance') $badgeClass = 'badge-progress';
		elseif ($status === 'out of service') $badgeClass = 'badge-pending';
		elseif ($status === 'disposed') $badgeClass = 'badge-overdue';
	?>
	<span class="<?= $badgeClass ?>"><?= $veh['veh_status'] ?></span>
</td>

			<td><?=$veh['department']?></td>
			<td><?=$veh['loc']?></td>
			<td><?=$assigned_name?></td>
			<td>
				<a class="vehicle-item expand-btn fa fa-plus" data-veh='<?= json_encode($veh) ?>' data-assigned="<?= $assigned_name ?>"></a>
									<a href="edit_veh.php?id=<?= $veh['id'] ?>" 
					   class="vehicle-item eedit expand-btn fa fa-pencil">
					</a>

			</td>
		</tr>	
		<?php } ?>
	</table>
	<?php } else { ?>
		<h3>No Vehicles Found</h3>
	<?php } ?>
	</section>
</div>

<!-- Modal -->
<div id="vehModal" class="modal">
	<div class="modal-content">
		<span class="close-modal">&times;</span>
		<h3>Vehicle Details</h3>
		<div id="veh-details"></div>
	</div>
</div>

<script type="text/javascript">
	// Modal logic (STRICTLY modal-related)

	var modal = document.getElementById("vehModal");
	var closeBtn = document.querySelector(".close-modal");

	closeBtn.onclick = function () {
		modal.style.display = "none";
	};

	window.onclick = function (event) {
		if (event.target === modal) {
			modal.style.display = "none";
		}
	};

	// Bind ONLY to the plus icon (fa-plus), not edit buttons
	document.querySelectorAll(".expand-btn.fa-plus").forEach(function (btn) {
		btn.addEventListener("click", function (e) {
			e.preventDefault();

			var veh = JSON.parse(this.dataset.veh);
			var assigned_name = this.dataset.assigned;

			var details = "<table style='width:100%;border-collapse:collapse'>";

			var labels = {
				veh_reg: "Registration Number",
				veh_chassis: "Chassis / VIN",
				veh_model: "Model",
				veh_type: "Type",
				veh_color: "Color",
				veh_year: "Year",
				fuel_type: "Fuel Type",
				veh_mileage: "Mileage",
				date_reg: "Date Registered",
				ins_comp: "Insurance Company",
				pol_num: "Policy Number",
				exp_date: "Insurance Expiry",
				road_cert_date: "Road Certificate Date",
				road_exp_date: "Road Expiry Date",
				last_service: "Last Service",
				next_service: "Next Service",
				veh_status: "Status",
				department: "Department",
				loc: "Location",
				assigned_to: "Assigned To"
			};

			for (var key in labels) {
				if (veh.hasOwnProperty(key)) {
					var value = veh[key] || "-";
					if (key === "assigned_to") value = assigned_name;

					details += "<tr>";
					details += "<td style='border:1px solid #ddd;padding:6px;width:30%;font-weight:bold'>" + labels[key] + "</td>";
					details += "<td style='border:1px solid #ddd;padding:6px'>" + value + "</td>";
					details += "</tr>";
				}
			}

			details += "</table>";

			document.getElementById("veh-details").innerHTML = details;
			modal.style.display = "block";
		});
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
