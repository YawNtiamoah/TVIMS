<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
	include "DB_connection.php";
	include "app/Model/User.php";

	if (!isset($_GET['id'])) {
		header("Location: user.php");
		exit();
	}
	 $id = $_GET['id'];
	$user = get_user_by_id($conn, $id); 

	if ($user == 0) {
		header("Location: user.php");
		exit();
	}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Edit User</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous"> -->
</head>
<body>
	<!-- <input type="checkbox" id="checkbox"> -->
	<?php include "inc/header.php" ?>
	<div class="body">
		<?php include "inc/nav.php" ?>
		<section class="section-1">

		<h4 class="title">Edit User </h4><br>
		<form class="form-1"
				method="POST" 
				action="app/update-user.php">
						<?php if(isset($_GET['error'])) {?>
				<div class="danger" role="alert">
				 <?php echo stripcslashes($_GET['error']); ?>
				</div>
			<?php } ?>

			<?php if(isset($_GET['success'])) {?>
				<div class="success" role="alert">
				 <?php echo stripcslashes($_GET['success']); ?>
				</div>
			<?php } ?>
			<div class="input-holder">
				<label>Full name</label>
				<input type="text" name="full_name" class="input-1" placeholder="Full Name" value="<?=$user['full_name']?>"><br>
			</div>
			<div class="input-holder">
				<label>Username</label>
				<input type="text" name="user_name" class="input-1" value="<?=$user['username']?>" placeholder="Username"><br>
			</div>
			<div class="input-holder">
				<label>Password</label>
				<input type="password" name="password" class="input-1" placeholder="************"><br>
			</div>
			<input type="text" name="id" value="<?=$user['id']?>" hidden> <br>

			<button class="edit-btn">Update</button>
		</form>
		</section>
	</div>
<script type="text/javascript">
	var active = document.querySelector("#navList li:nth-child(2)");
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









