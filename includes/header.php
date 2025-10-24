<?php 
require_once "includes/function.php";
if(!(isset($_SESSION['adminid']))){
    header('Location: index.php');
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Civil status registration System</title>
    <link rel="stylesheet" href="assets/admin_dashboard.css">
</head>
<body>
    <header class="header">
        <a href="dashboard.php" class="logo">civil status System</a>
        <nav class="nav-items">
            <a href="registerbirth.php">register birth</a>
            <a href="registermarriage.php">register marriage</a>
              <a href="includes/logout.php">Logout</a>
        </nav>
    </header>