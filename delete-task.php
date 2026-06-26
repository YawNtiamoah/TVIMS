<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
	include "DB_connection.php";
	include "app/Model/Task.php";

	if (!isset($_GET['id'])) {
		header("Location: tasks.php");
		exit();
	}

	$id = $_GET['id'];
	$admin_id = $_SESSION['id'];
	$task = get_task_by_id($conn, $id, $admin_id); 

	if ($task == 0) {
		header("Location: tasks.php");
		exit();
	}

	$data = array($id, $admin_id); 
	delete_task($conn, $data);

	$sm = "Task Successfully Deleted";
	header("Location: tasks.php?success=$sm");
	exit();

} else { 
	$em = "First Login";
	header("Location: index.php?error=$em");
	exit();
}	
?>
```
