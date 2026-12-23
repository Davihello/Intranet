<?php
require __DIR__ . '/inc/bootstrap.php';
log_acao('logout');
$_SESSION = [];
session_destroy();
header('Location: login.php');
