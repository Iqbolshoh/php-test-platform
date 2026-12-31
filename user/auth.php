<?php
session_start();

include '../config.php';
$query = new Database();
$query->checkUserSession('user');

$current_user = $query->select('users', '*', 'id = ?', [$_SESSION['user_id']], 'i')[0] ?? null;
$_SESSION['first_name'] = $current_user['first_name'] ?? '';
$_SESSION['last_name'] = $current_user['last_name'] ?? '';

// Topics owned by the signed-in user: every topic and question query is scoped to them
$owned_subject_ids = array_map('intval', array_column(
    $query->select('subjects', 'id', 'user_id = ?', [(int) $_SESSION['user_id']], 'i') ?: [],
    'id'
));
$owned_ids_sql = $owned_subject_ids ? implode(',', $owned_subject_ids) : '0';
