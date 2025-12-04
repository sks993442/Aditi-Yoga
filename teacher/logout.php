<?php
require_once '../config/config.php';

// Clear all session data
session_unset();
session_destroy();

// Redirect to teacher login page
redirect('/teacher/login.php');
?>
