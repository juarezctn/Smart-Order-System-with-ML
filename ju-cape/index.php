<?php
// index.php — redirect to login or dashboard
require_once 'classes/Auth.php';
$auth = new Auth();
if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
