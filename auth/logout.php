<?php require '../includes/db.php';
$_SESSION = []; session_destroy(); session_start(); session_regenerate_id(true);
flash('Bạn đã đăng xuất.'); redirect('index.php');
