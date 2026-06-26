<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
	include "DB_connection.php";
	include "app/Model/User.php";

	$admin_id = $_SESSION['id']; // Ensure any future filtering for admin-specific logic
	$users = get_all_users($conn); // Users remain shared among admins
?>

<!DOCTYPE html>
<html>
<head>
	<title>Manage Users</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<?php include "inc/header.php" ?>
	<div class="body">
		<?php include "inc/nav.php" ?>
		<section class="section-1">
		<h4 class="title">
    Add User
    <a href="add-user.php" class="add-user-btn">
        <img src="img/addusernew.png" alt="Add User">
    </a>
</h4>

		 <?php if(isset($_GET['success'])) {?>
				<div class="success" role="alert">
				 <?php echo stripcslashes($_GET['success']); ?>
				</div>
			<?php } ?>
		<?php if ($users != 0) { ?>
		<table class="main-table">
			<thead>
			<tr>
				<th>#</th>
				<th>Fullname</th>
				<th>Username</th>
				<th>role</th>
				<th>Action</th>
			</tr>
			</thead>
			<?php $i=0; foreach ($users as $key => $user) { ?>
			<tr>
				<td><?=++$i?></td>
				<td><?=$user['full_name']?></td>
				<td><?=$user['username']?></td>
				<td><?=$user['role']?></td>
				<td>
					<a href="edit-user.php?id=<?=$user['id']?>" class="vehicle-item eeditt expand-btn fa fa-pencil"></a>
					<a href="delete-user.php?id=<?=$user['id']?>" class="vehicle-item eedit expand-btn fa fa-window-close-o"></a>
				</td>
			</tr>	
			<?php	} ?>
		</table>
		<?php }else { ?>
			<h3>Empty</h3>
		<?php }?>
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
