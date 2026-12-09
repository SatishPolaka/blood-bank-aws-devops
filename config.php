<?php

$host     = "blood-bank-db.c2xaso06yoce.us-east-1.rds.amazonaws.com";
$user     = "admin";
$password = "admin123";
$dbname   = "customers";

mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect($host, $user, $password, $dbname);

if ($con) {
    session_set_save_handler(
        function($path, $name) { return true; },
        function() { return true; },
        function($id) use ($con) {
            $id = mysqli_real_escape_string($con, $id);
            $r  = mysqli_query($con, "SELECT session_data FROM php_sessions WHERE session_id='$id' AND session_expiry > " . time());
            $row = $r ? mysqli_fetch_assoc($r) : null;
            return $row ? $row['session_data'] : '';
        },
        function($id, $data) use ($con) {
            $id      = mysqli_real_escape_string($con, $id);
            $data    = mysqli_real_escape_string($con, $data);
            $expiry  = time() + 3600;
            mysqli_query($con, "REPLACE INTO php_sessions (session_id, session_data, session_expiry) VALUES ('$id','$data',$expiry)");
            return true;
        },
        function($id) use ($con) {
            $id = mysqli_real_escape_string($con, $id);
            mysqli_query($con, "DELETE FROM php_sessions WHERE session_id='$id'");
            return true;
        },
        function($max) use ($con) {
            mysqli_query($con, "DELETE FROM php_sessions WHERE session_expiry < " . time());
            return true;
        }
    );
}

session_start();
