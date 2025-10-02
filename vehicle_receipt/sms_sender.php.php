<?php
require_once __DIR__ . '/africastalking/AfricasTalking.php';

function sendSMSAlert($phoneNumber, $message) {
    // Sandbox credentials from https://account.africastalking.com
    $username = "sandbox"; // or your production username
    $apiKey   = "atsk_c31a91c9521a2d68d9da88bd63fb21ba9c1cff927d078354dadd6ee5695887324ad98f5e"; // replace with your real API key

    $AT = new AfricasTalking\AfricasTalking($username, $apiKey);
    $sms = $AT->sms();

    try {
        $result = $sms->send([
            'to' => $phoneNumber,
            'message' => $message
        ]);
        return $result;
    } catch (Exception $e) {
        error_log("SMS sending failed: " . $e->getMessage());
        return false;
    }
}
