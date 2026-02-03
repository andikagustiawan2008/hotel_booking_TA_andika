<?php
require_once '../config/database.php';

// Destroy session
session_destroy();

// Redirect to home
redirect(SITE_URL);
?>
