<?php
session_start();

session_unset();
session_destroy();

// balik ke dashboard
header("Location: index.php");
exit;
?>
