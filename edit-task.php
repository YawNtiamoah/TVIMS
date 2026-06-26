<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
	include "DB_connection.php";
	include "app/Model/Task.php";
	include "app/Model/User.php";

	if (!isset($_GET['id'])) {
		header("Location: tasks.php");
		exit();
	}

	$id = $_GET['id'];
	$task = get_task_by_id($conn, $id, $_SESSION['id']); 

	if ($task == 0) {
		header("Location: tasks.php");
		exit();
	}

	$users = get_all_users($conn); 
?>

<!DOCTYPE html>
<html>
<head>
	<title>Edit Request</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<?php include "inc/header.php" ?>
	<div class="body">
		<?php include "inc/nav.php" ?>
		<section class="section-1">
			<h4 class="title">Edit Request <a href="tasks.php" class="btn">Requests</a></h4>
			
			<form class="form-1" method="POST" action="app/update-task.php">
				<?php if(isset($_GET['error'])) { ?>
					<div class="danger" role="alert">
						<?php echo stripcslashes($_GET['error']); ?>
					</div>
				<?php } ?>

				<?php if(isset($_GET['success'])) { ?>
					<div class="success" role="alert">
						<?php echo stripcslashes($_GET['success']); ?>
					</div>
				<?php } ?>

				<div class="input-holder">
					<label>Title</label>
					<input type="text" name="title" class="input-1" value="<?=$task['title']?>"><br>
				</div>

				<div class="input-holder">
					<label>Description</label> 
					<textarea name="description" rows="5" class="input-1"><?=$task['description']?></textarea><br>
				</div>

				<div class="input-holder">
					<label>Due Date</label> 
					<input type="date" name="due_date" class="input-1" value="<?=$task['due_date']?>"><br>
				</div>

				<div class="input-holder">
					<label>Assigned To</label>
					<select name="assigned_to" class="input-1">
						<option value="0">Select Employee</option>
						<?php 
						if ($users != 0) { 
							foreach ($users as $user) { 
								if ($task['assigned_to'] == $user['id']) { ?>
									<option selected value="<?=$user['id']?>"><?=$user['full_name']?></option>
								<?php } else { ?>
									<option value="<?=$user['id']?>"><?=$user['full_name']?></option>
								<?php } 
							} 
						} 
						?>
					</select><br>
				</div>

				<input type="hidden" name="id" value="<?=$task['id']?>">
				<input type="hidden" name="admin_id" value="<?=$_SESSION['id']?>"><br>

				<button class="edit-btn">Update</button>
			</form>
		</section>
	</div>

	<script type="text/javascript">
		var active = document.querySelector("#navList li:nth-child(4)");
		active.classList.add("active");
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
