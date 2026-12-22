<?php
require_once 'partials/db_connect.php';
redirect(empty($_SESSION['admin_id']) ? 'login.php' : 'dashboard.php');
