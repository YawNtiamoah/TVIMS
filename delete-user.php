<?php 
session_start();
// Prevent browser caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role']) && isset($_SESSION['id']) && $_SESSION['role'] == "admin") {
	include "DB_connection.php";
	include "app/Model/User.php";
	include "app/Model/Task.php";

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

	// Delete all tasks assigned to the user before deleting the user
	$sql = "DELETE FROM tasks WHERE assigned_to = ?";
	$stmt = $conn->prepare($sql);
	$stmt->execute([$id]);

	$data = array($id, "employee"); 
	delete_user($conn, $data);

	$sm = "Deleted User Successfully";
	header("Location: user.php?success=$sm");
	exit();

} else { 
	$em = "First Login";
	header("Location: index.php?error=$em");
	exit();
}	
?>
