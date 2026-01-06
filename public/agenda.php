<?php

ob_start();
include 'admin/inc/config.php';
include('admin/inc/CSRF_Protect.php');

$guestRoutes = [
    '/agenda/login',
    '/agenda/login.php',
    '/agenda/esqueci-minha-senha',
    '/agenda/esqueci-minha-senha.php',
];
if (!isset($_SESSION['user']) and !in_array($_SERVER['REQUEST_URI'], $guestRoutes)) {
    header('location: ' . AGENDA_URL . 'login.php');
} else {
    header('location: ' . AGENDA_URL . 'index.php');
}
