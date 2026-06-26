<?php 
session_start();

// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Allow only admins
if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
?>

<!DOCTYPE html>
<html>
<head>
	<title>Add User</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<?php include "inc/header.php"; ?>
	<div class="body">
		<?php include "inc/nav.php"; ?>
		<section class="section-1">

			<h3 class="title">
				Add User 
				</h3><br>

			<form class="form-1" method="POST" action="app/add-user.php">
				
				<!-- Error message -->
				<?php if(isset($_GET['error'])): ?>
					<div class="danger" role="alert">
						<?= htmlspecialchars(stripslashes($_GET['error'])) ?>
					</div>
				<?php endif; ?>

				<!-- Success message -->
				<?php if(isset($_GET['success'])): ?>
					<div class="success" role="alert">
						<?= htmlspecialchars(stripslashes($_GET['success'])) ?>
					</div>
				<?php endif; ?>

				<div class="input-holder">
					<label>Full Name</label>
					<input type="text" name="full_name" class="input-1" placeholder="Full Name" required>
				</div>

				<div class="input-holder">
					<label>Username</label>
					<input type="text" name="user_name" class="input-1" placeholder="Username" minlength="3" required>
				</div>

				<div class="input-holder">
					<label>Password</label>
					<input type="password" name="password" class="input-1" placeholder="Password" minlength="6" required>
				</div>

				<div class="input-holder">
					<label>Role</label>
					<select name="role" class="input-1" required>
						<option value="">Select role</option>
						<option value="employee">Employee</option>
						<option value="admin">Admin</option>
					</select>
				</div>

				<br>
				<button class="edit-btn" type="submit">Add User</button>
			</form>
		</section>
	</div>

	<script type="text/javascript">
		// Highlight active nav item
		var active = document.querySelector("#navList li:nth-child(2)");
		if (active) active.classList.add("active");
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
