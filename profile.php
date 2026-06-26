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
	<title>Profile</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->
</head>
<body>
	<?php include "inc/header.php" ?>
	<div class="body">
		<?php include "inc/nav.php" ?>
		<section class="section-1">
		<h4 class="title">Profile <a href="edit_profile.php" class="btn">Edit Profile</a></h4>
		<table class="main-table" style="max-width: 300px;">
			<tr>
				<td>Full Name</td>
				<td><?=$user['full_name']?></td>
			</tr>
			<tr>
				<td>User Name</td>
				<td><?=$user['username']?></td>
			</tr>
			<tr>
				<td>Joined At</td>
				<td><?=$user['created_at']?></td>
			</tr>
		</section>
	</div>

<script type="text/javascript">
	var active = document.querySelector("#navList li:nth-child(3)");
	active.classList.add("active");
</script>
</body>
</html>
<?php }else{ 
	$em = "First Login";
	header("Location: index.php?error=$em");
	exit();
}	
 ?>










