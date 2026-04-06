<?php
/**
 * PharmaPlus — Logout
 */
require_once 'includes/config.php';
logoutUser();
header('Location: index.php');
exit;
