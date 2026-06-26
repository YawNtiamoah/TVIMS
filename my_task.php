<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id'])) {
	include "DB_connection.php";
	include "app/Model/Task.php";
	include "app/Model/User.php";

	// Make sure admin_id is set in session for employee
	$admin_id = isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : null;

	// Pass admin_id to match function signature
	// $tasks = get_all_tasks_by_id($conn, $_SESSION['id'], $admin_id); 
	$tasks = get_all_tasks_by_id($conn, $_SESSION['id']);

?>

<!DOCTYPE html>
<html>
<head>
	<title>My Tasks</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<?php include "inc/header.php" ?>
	<div class="body">
		<?php include "inc/nav.php" ?>

		<section class="section-1">
			<h2 class="title" style="font-family:'Playfair Display', serif; color:#ff1a1a; margin-bottom:20px;">
				<i class="fa fa-tasks" aria-hidden="true"></i> My Tasks
			</h2>

			<?php if(isset($_GET['success'])) { ?>
				<div class="success" role="alert">
					<?php echo stripcslashes($_GET['success']); ?>
				</div>
			<?php } ?>

			<?php if ($tasks != 0) { ?>
				<div class="table-container">
					<table class="main-table">
						<thead>
							<tr>
								<th>#</th>
								<th>Title</th>
								<th>Description</th>
								<th>Status</th>
								<th>Due Date</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php $i=0; foreach ($tasks as $task) { ?>
							<tr>
								<td><?=++$i?></td>
								<td><?=$task['title']?></td>
								<td><?=$task['description']?></td>
								<td>
									<?php 
										$status = strtolower($task['status']);
										$badgeClass = '';
										if ($status == 'completed') $badgeClass = 'badge-completed';
										elseif ($status == 'in progress') $badgeClass = 'badge-progress';
										elseif ($status == 'pending') $badgeClass = 'badge-pending';
										elseif ($status == 'overdue') $badgeClass = 'badge-overdue';
									?>
									<span class="<?=$badgeClass?>"><?=$task['status']?></span>
								</td>
								<td><?=$task['due_date']?></td>
								<td>
									<a href="edit-task-employee.php?id=<?=$task['id']?>" class="edit-btn">
										<i class="fa fa-pencil" aria-hidden="true"></i> Edit
									</a>
								</td>
							</tr>	
							<?php } ?>
						</tbody>
					</table>
				</div>
			<?php } else { ?>
				<h3 style="text-align:center; margin-top:50px; color:#ccc;">No Tasks Found</h3>
			<?php } ?>
		</section>
	</div>

	<script type="text/javascript">
		var active = document.querySelector("#navList li:nth-child(2)");
		active.classList.add("active");
	</script>
</body>
</html>

<?php } else { 
	$em = "First Login";
	header("Location: index.php?error=$em");
	exit();
}	
?>
