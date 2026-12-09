<?php

session_start();

$host = "blood-bank-db.c2xaso06yoce.us-east-1.rds.amazonaws.com"; /* Host name */
$user = "admin"; /* User */
$password = "admin123"; /* Password */
$dbname = "customers"; /* Database name */

mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect($host, $user, $password,$dbname);
if (!$con) {
 $db_error = "Connection failed: " . mysqli_connect_error();
}
