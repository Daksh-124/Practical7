<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

echo "<h2>Welcome, " . $_SESSION['username'] . "!</h2>";

if(isset($_COOKIE['username'])){
    echo "<p>Cookie says you are " . $_COOKIE['username'] . "</p>";
}
?>

<a href="logout.php">Logout</a>
