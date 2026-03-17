<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: userform.html");
    exit;
}

$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$terms = $_POST['terms'] ?? null;

if (!$fullname || !$email || !$phone || !$password || !$terms) {
    die("Please fill all required fields and accept the terms.");
}

$_SESSION['fullName'] = $fullname;
$_SESSION['email'] = $email;
$_SESSION['phone'] = $phone;

header("Location: checkout.html");
exit;
?>
