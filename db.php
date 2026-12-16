<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "health_db");
if (!$conn) die("Connection failed");
?>