<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "employee") {
	include "DB_connection.php";
	include "app/Model/User.php";
	$user = get_user_by_id($conn, $_SESSION['id']);
?>

<!DOCTYPE html>
<html>
<head>
	<title>Edit Profile</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<?php include "inc/header.php"; ?>
	<div class="body">
		<?php include "inc/nav.php"; ?>
		
		<section class="section-1">
			<h4 class="title">
				Edit Profile 
				<a href="profile.php" class="btn">View Profile</a>
			</h4>

			<form class="form-1" method="POST" action="app/update-profile.php">
				
				<!-- Error message -->
				<?php if(isset($_GET['error'])) { ?>
					<div class="danger" role="alert">
						<?php echo htmlspecialchars($_GET['error']); ?>
					</div>
				<?php } ?>

				<!-- Success message -->
				<?php if(isset($_GET['success'])) { ?>
					<div class="success" role="alert">
						<?php echo htmlspecialchars($_GET['success']); ?>
					</div>
				<?php } ?>

				<div class="input-holder">
					<label>Full Name</label>
					<input 
						type="text" 
						name="full_name" 
						class="input-1" 
						placeholder="Full Name" 
						value="<?= htmlspecialchars($user['full_name']); ?>" 
						required>
				</div>

				<div class="input-holder">
					<label>Old Password</label>
					<input 
						type="password" 
						name="password" 
						class="input-1" 
						placeholder="Enter current password" 
						required>
				</div>

				<div class="input-holder">
					<label>New Password</label>
					<input 
						type="password"  
						name="new_password" 
						class="input-1" 
						placeholder="Enter new password" 
						required>
				</div>

				<div class="input-holder">
					<label>Confirm Password</label>
					<input 
						type="password"  
						name="confirm_password" 
						class="input-1" 
						placeholder="Confirm new password" 
						required>
				</div>

				<br>
				<button class="edit-btn" type="submit">Update Profile</button>
			</form>
		</section>
	</div>

	<script type="text/javascript">
		document.querySelector("#navList li:nth-child(3)")?.classList.add("active");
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
