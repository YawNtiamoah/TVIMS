<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
	include "DB_connection.php";
	include "app/Model/User.php";

	$filter_status = isset($_GET['status']) ? $_GET['status'] : 'all';

	if ($filter_status == 'all') {
		$stmt = $conn->prepare("SELECT * FROM vehicles ORDER BY id DESC");
	} else {
		$stmt = $conn->prepare("SELECT * FROM vehicles WHERE veh_status = :status ORDER BY id DESC");
		$stmt->bindParam(':status', $filter_status, PDO::PARAM_STR);
	}
	$stmt->execute();
	$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

	$users = get_all_users($conn);

	function h($value) {
		return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
	}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Vehicle Tracking</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
	<style>
		.modal { display: none; position: fixed; z-index: 100; inset: 0; background: rgba(0,0,0,0.55); backdrop-filter: blur(3px); animation: fadeIn 0.25s ease-in-out; }
		.modal-content { background: #fff; margin: 60px auto; padding: 24px 28px 28px; border-radius: 12px; width: 75%; max-width: 900px; box-shadow: 0 20px 40px rgba(0,0,0,0.25); animation: slideUp 0.3s ease-in-out; position: relative; }
		.modal-content h3 { margin: 0 0 20px; font-size: 20px; font-weight: 600; color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px; }
		.close-modal { position: absolute; top: 14px; right: 18px; font-size: 26px; color: #999; cursor: pointer; transition: color 0.2s ease, transform 0.2s ease; }
		.close-modal:hover { color: #333; transform: scale(1.1); }
		#veh-details table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 14px; color: #444; }
		#veh-details tr { transition: background-color 0.2s ease; }
		#veh-details tr:nth-child(even) { background-color: #f8f9fb; }
		#veh-details tr:hover { background-color: #eef3ff; }
		#veh-details td:first-child { width: 30%; padding: 10px 12px; font-weight: 600; color: #555; background: #f3f5f9; border-top-left-radius: 6px; border-bottom-left-radius: 6px; }
		#veh-details td:last-child { padding: 10px 12px; color: #222; border-top-right-radius: 6px; border-bottom-right-radius: 6px; }
		#veh-details td { border-bottom: 1px solid #e6e8ee; }
		#veh-details tr:last-child td { border-bottom: none; }
		.tracking-title-row { display: flex; justify-content: space-between; align-items: center; gap: 14px; margin-bottom: 10px; }
		.tracking-title-row .title-2 { margin: 0; }
		.tracker-empty { color: #777; font-size: 12px; }
		@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
		@keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
		table.main-table td { text-align: center; }
		@media (max-width: 760px) {
			.tracking-title-row { align-items: flex-start; flex-direction: column; }
		}
	</style>
</head>
<body>
<?php include "inc/header.php" ?>
<div class="body">
	<?php include "inc/nav.php" ?>
	<section class="section-1">

	<div class="dropdown">
		<button class="dropbtn">Filter by Status</button>
		<div class="dropdown-content">
			<a href="veh_stat.php?status=all">All</a>
			<a href="veh_stat.php?status=Active">Active</a>
			<a href="veh_stat.php?status=Under Maintenance">Under Maintenance</a>
			<a href="veh_stat.php?status=Out of Service">Out of Service</a>
			<a href="veh_stat.php?status=Disposed">Disposed</a>
		</div>
	</div>

	<div class="tracking-title-row">
		<h4 class="title-2">Vehicle Tracking (<?= count($vehicles) ?>)</h4>
		<button class="edit-btn" onclick="openGpsMap(null, null)">
			<i class="fa fa-map-marker"></i> View All on Map
		</button>
	</div>

	<?php if ($vehicles) { ?>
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
			<th>Tracker ID</th>
			<th>Assigned To</th>
			<th>Action</th>
		</tr>
		</thead>
		<?php foreach ($vehicles as $veh) {
			$assigned_name = '';
			foreach ($users as $user) {
				if ($user['id'] == $veh['assigned_to']) $assigned_name = $user['full_name'];
			}
		?>
		<tr>
			<td><?= h($veh['veh_reg']) ?></td>
			<td><?= h($veh['ins_comp']) ?></td>
			<td><?= h($veh['exp_date']) ?></td>
			<td><?= h($veh['next_service']) ?></td>
			<td>
				<?php
					$status = strtolower(trim($veh['veh_status']));
					$badgeClass = '';
					if ($status === 'active') $badgeClass = 'badge-completed';
					elseif ($status === 'under maintenance') $badgeClass = 'badge-progress';
					elseif ($status === 'out of service') $badgeClass = 'badge-pending';
					elseif ($status === 'disposed') $badgeClass = 'badge-overdue';
				?>
				<span class="<?= h($badgeClass) ?>"><?= h($veh['veh_status']) ?></span>
			</td>
			<td><?= h($veh['department']) ?></td>
			<td><?= h($veh['loc']) ?></td>
			<td>
				<?php if (!empty($veh['tracker_id'])) { ?>
					<?= h($veh['tracker_id']) ?>
				<?php } else { ?>
					<span class="tracker-empty">Not assigned</span>
				<?php } ?>
			</td>
			<td><?= h($assigned_name) ?></td>
			<td>
				<a class="vehicle-item expand-btn fa fa-plus"
				   data-veh='<?= h(json_encode($veh)) ?>'
				   data-assigned="<?= h($assigned_name) ?>"></a>
				<a href="edit_veh.php?id=<?= (int) $veh['id'] ?>"
				   class="vehicle-item eedit expand-btn fa fa-pencil"></a>
				<?php if (!empty($veh['tracker_id'])) { ?>
				<a href="#" class="vehicle-item fa fa-map-marker"
				   style="color:#ff1a1a; font-size:18px; margin-left:6px;"
				   title="Track on Map"
				   onclick="event.preventDefault(); openGpsMap(<?= (int) $veh['id'] ?>, <?= json_encode($veh['veh_reg']) ?>)">
				</a>
				<?php } ?>
			</td>
		</tr>
		<?php } ?>
	</table>
	<?php } else { ?>
		<h3>No Vehicles Found</h3>
	<?php } ?>
	</section>
</div>

<div id="vehModal" class="modal">
	<div class="modal-content">
		<span class="close-modal">&times;</span>
		<h3>Vehicle Details</h3>
		<div id="veh-details"></div>
	</div>
</div>

<div id="gpsMapModal" class="gps-modal">
	<div class="gps-modal-header">
		<span id="gpsMapTitle">Live GPS Tracking</span>
		<button class="gps-close-btn" onclick="closeGpsMap()">&times;</button>
	</div>
	<div id="gpsLoadingBar" class="gps-loading">
		<i class="fa fa-spinner fa-spin" style="margin-right:10px;"></i>
		Loading GPS data...
	</div>
	<div id="gpsMap"></div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var modal = document.getElementById("vehModal");
var closeBtn = document.querySelector(".close-modal");

closeBtn.onclick = function () { modal.style.display = "none"; };
window.onclick = function (event) { if (event.target === modal) modal.style.display = "none"; };

document.querySelectorAll(".expand-btn.fa-plus").forEach(function(btn) {
	btn.addEventListener("click", function(e) {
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
			tracker_id: "GPS Tracker ID (IMEI)",
			assigned_to: "Assigned To"
		};
		for (var key in labels) {
			if (veh.hasOwnProperty(key)) {
				var value = veh[key] || "-";
				if (key === "assigned_to") value = assigned_name;
				details += "<tr><td style='border:1px solid #ddd;padding:6px;width:30%;font-weight:bold'>" + labels[key] + "</td>";
				details += "<td style='border:1px solid #ddd;padding:6px'>" + value + "</td></tr>";
			}
		}
		details += "</table>";
		document.getElementById("veh-details").innerHTML = details;
		modal.style.display = "block";
	});
});

var gpsMap = null;
var gpsMarkers = [];
var gpsLayer = null;

function openGpsMap(vehId, vehReg) {
	document.getElementById("gpsMapModal").style.display = "flex";
	document.getElementById("gpsMapTitle").textContent = vehReg
		? "Tracking: " + vehReg
		: "All Vehicles - Live GPS";
	document.getElementById("gpsLoadingBar").style.display = "flex";

	if (!gpsMap) {
		gpsMap = L.map("gpsMap", { zoomControl: true }).setView([7.9465, -1.0232], 7);
		gpsLayer = L.tileLayer(
			"https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
			{ attribution: "&copy; OpenStreetMap contributors" }
		).addTo(gpsMap);
	}

	gpsMarkers.forEach(function(m) { gpsMap.removeLayer(m); });
	gpsMarkers = [];

	var url = "app/get_gps_locations.php";
	if (vehId) url += "?veh_id=" + vehId;

	fetch(url)
		.then(function(r) { return r.json(); })
		.then(function(data) {
			document.getElementById("gpsLoadingBar").style.display = "none";

			if (data && data.error) {
				alert("GPS Server Error: " + data.error);
				return;
			}

			if (!data || data.length === 0) {
				alert(
					vehReg
					? "No GPS data available for " + vehReg + ".\nCheck that the Tracker ID is correctly set and the device is registered in Traccar."
					: "No vehicles have GPS tracker IDs assigned.\nEdit each vehicle and enter its SinoTrack device IMEI in the Tracker ID field."
				);
				return;
			}

			var bounds = [];

			data.forEach(function(v) {
				var dotColor = v.online ? "#2ecc71" : "#e74c3c";
				var dotLabel = v.online ? "Online" : "Offline";
				var icon = L.divIcon({
					className: "",
					html: "<div style=\"background:" + dotColor + ";width:16px;height:16px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 6px rgba(0,0,0,0.5)\"></div>",
					iconSize: [16, 16],
					iconAnchor: [8, 8],
					popupAnchor: [0, -10]
				});
				var updatedStr = v.updated ? new Date(v.updated).toLocaleString() : "Unknown";
				var popup = "<div style=\"font-size:14px;line-height:1.7\">"
					+ "<b style=\"font-size:16px\">" + v.veh_reg + "</b><br>"
					+ "Status: <b style=\"color:" + dotColor + "\">" + dotLabel + "</b><br>"
					+ "Speed: <b>" + v.speed + " km/h</b><br>"
					+ "Location: " + v.address + "<br>"
					+ "<small>Last update: " + updatedStr + "</small>"
					+ "</div>";
				var marker = L.marker([v.lat, v.lng], { icon: icon })
					.addTo(gpsMap)
					.bindPopup(popup);

				gpsMarkers.push(marker);
				bounds.push([v.lat, v.lng]);
			});

			if (bounds.length === 1) {
				gpsMap.setView(bounds[0], 15);
				gpsMarkers[0].openPopup();
			} else if (bounds.length > 1) {
				gpsMap.fitBounds(bounds, { padding: [50, 50] });
			}

			setTimeout(function() { gpsMap.invalidateSize(); }, 200);
		})
		.catch(function() {
			document.getElementById("gpsLoadingBar").style.display = "none";
			alert("Failed to reach the GPS data endpoint.\nCheck that app/get_gps_locations.php exists and the server is running.");
		});
}

function closeGpsMap() {
	document.getElementById("gpsMapModal").style.display = "none";
}

document.addEventListener("keydown", function(e) {
	if (e.key === "Escape") closeGpsMap();
});
</script>
</body>
</html>
<?php
} else {
	header("Location: index.php?error=First Login");
	exit();
}
?>
