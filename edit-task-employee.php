<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "employee") {
	include "DB_connection.php";
	include "app/Model/Task.php";
	include "app/Model/User.php";

	if (!isset($_GET['id'])) {
		header("Location: tasks.php");
		exit();
	}
	 $id = $_GET['id'];
	$task = get_task_by_id_employee($conn, $id, $_SESSION['id']);


	if ($task == 0) {
		header("Location: tasks.php");
		exit();
	}
	$users = get_all_users($conn); 
?>

<!DOCTYPE html>
<html>
<head>
	<title>Edit Task</title>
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
		<h4 class="title">Edit Task <a href="my_task.php" class="btn">Tasks</a></h4>
		<form class="form-1"
				method="POST" 
				action="app/update-task-employee.php">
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
				<label></label> 
				<p><b>Title: </b><?=$task['title']?></p>	
			</div>
			<div class="input-holder">
				<label></label> 
				<p><b>Description: </b><?=$task['description']?></p>	
			</div><br>
			<div class="input-holder">
				<label>Status</label>
				<select name="status" class="input-1">
					<option <?php if ( $task['status'] == "pending") echo "selected"; ?> >pending</option>
					<option <?php if ( $task['status'] == "in_progress") echo "selected"; ?> >in_progress</option>
					<option <?php if ( $task['status'] == "completed") echo "selected"; ?> >Completed</option>
				</select><br>
			</div>
			<input type="text" name="id" value="<?=$task['id']?>" hidden>

			<br><button class="edit-btn">Update</button>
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










