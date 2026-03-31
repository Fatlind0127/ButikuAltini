<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
logoutUser();
header('Location: ' . STORE_URL . '/index.php');
exit;
