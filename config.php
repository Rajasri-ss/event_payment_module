<?php
// Razorpay API credentials
$razorpay_config = [
    'api_key' => 'your_razor_pay_api_key', 
    'api_secret' => 'your_api_secret_key', // Please double-check this key carefully
];

// SMTP Configuration for PHPMailer (Gmail)
$smtp_config = [
    'host' => 'smtp.gmail.com',
    'username' => 'your_email',
    'password' => 'your_gmail_app_password', // Use App Password, not your Gmail password
    'port' => 587,
    'secure' => 'tls',
];
?>
