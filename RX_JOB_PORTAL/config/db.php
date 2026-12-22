<?php
// XAMPP defaults: user "root", empty password
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'rx_job_portal');
$conn->set_charset('utf8mb4');
