<?php
/**
 * EduNova — Logout Handler
 */
session_start();
unset($_SESSION['student'], $_SESSION['confirmation']);
session_regenerate_id(true);
header('Location: index.php');
exit;
