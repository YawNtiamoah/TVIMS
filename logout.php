<?php
session_start();
session_unset(); // removes all session variables
session_destroy(); // destroys the session itself

// Optional: prevent caching (force browser to not keep old version)
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

header("Location: index.php");
exit();
