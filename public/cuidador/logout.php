<?php

ob_start();
include '../admin/inc/config.php';
include('../admin/inc/CSRF_Protect.php');

CSRF_Protect::setSession();
unset($_SESSION['user']);
CSRF_Protect::setCookie(strtotime('-1 hour'));

header('location: ' . BASE_URL . 'cuidador/login.php');
