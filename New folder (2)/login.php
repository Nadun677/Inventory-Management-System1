<?php 

session_start();

$_SESSION['asanalogin'] = true;

header('Location: /dashboard.php');

?>