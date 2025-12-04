<?php
require_once '../config/config.php';
require_once '../includes/auth.php';

// Logout the user
$auth = new Auth();
$auth->logout();

// Redirect to admin login page
redirect('/admin/login.php');
