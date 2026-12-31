<?php
session_start();

include '../config.php';
$query = new Database();
$query->checkUserSession('user');

$current_user = $query->select('users', '*', 'id = ?', [$_SESSION['user_id']], 'i')[0] ?? null;
$_SESSION['first_name'] = $current_user['first_name'] ?? '';
$_SESSION['last_name'] = $current_user['last_name'] ?? '';
