<?php
session_start();

require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

include('config.php');

header('Content-Type: application/json');

$api = new Api(trim($razorpay_config['api_key']), trim($razorpay_config['api_secret']));

$input = json_decode(file_get_contents('php://input'), true);

if (
    !$input ||
    !isset($input['razorpay_order_id'], $input['razorpay_payment_id'], $input['razorpay_signature'])
) {
    echo json_encode(['success' => false, 'message' => 'Incomplete payment data received']);
    exit;
}

try {
    $attributes = [
        'razorpay_order_id' => $input['razorpay_order_id'],
        'razorpay_payment_id' => $input['razorpay_payment_id'],
        'razorpay_signature' => $input['razorpay_signature'],
    ];

    $api->utility->verifyPaymentSignature($attributes);

    // Payment verified successfully, save payment_id in session
    $_SESSION['payment_id'] = $input['razorpay_payment_id'];

    echo json_encode(['success' => true, 'message' => 'Payment verified']);
} catch (SignatureVerificationError $e) {
    echo json_encode(['success' => false, 'message' => 'Signature verification failed: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Unexpected error: ' . $e->getMessage()]);
}
?>
