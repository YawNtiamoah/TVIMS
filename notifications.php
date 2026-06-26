<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {
	include "DB_connection.php";
	include "app/Model/Notification.php";
	// include "app/Model/User.php";

	$notifications = get_all_my_notifications($conn, $_SESSION['id']); 

?>

<!DOCTYPE html>
<html>
<head>
	<title>My Tasks</title>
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
		<h4 class="title">All Notifications</h4>
		 <?php if(isset($_GET['success'])) {?>
				<div class="success" role="alert">
				 <?php echo stripcslashes($_GET['success']); ?>
				</div>
			<?php } ?>
		<?php if ($notifications != 0) { ?>
		
		<table class="main-table">
			<thead>
			<tr>
				<th>#</th>
				<th>Message</th>
				<th>Type</th>
				<th>Date</th>

			</tr>
			</thead>
			<?php $i=0; foreach ($notifications as $notification) { ?>
			<tr>
				<td><?=++$i?></td>
				<td><?=$notification['message']?></td>
				<td><?=$notification['type']?></td>
				<td><?=$notification['date']?></td>
			</tr>	
			<?php	} ?>
		</table>
	
		<?php }else { ?>
			<h3 class="no-data">You have no new notifications</h3>
		<?php }?>
		</section>
	</div>
<script type="text/javascript">
	var active = document.querySelector("#navList li:nth-child(4)");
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










