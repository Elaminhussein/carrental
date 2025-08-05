<?php
date_default_timezone_set('Africa/Nairobi');

// === 1. Credentials ===
$consumerKey = 'CKRsDUGmnDZcATuKAOOUhdVbxAiUdcy6Is5iJ21WYlGX3pzU';
$consumerSecret = 'pHA0QJlkwjpHU0dA3fLg9hLtIoRJKUBU61dNXbz5UZ7p6SRXiQurRyIwi4QSpdq0';

// === 2. Generate Access Token ===
$headers = ['Content-Type: application/json; charset=utf8'];
$access_token_url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

$curl = curl_init($access_token_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ':' . $consumerSecret);
$result = curl_exec($curl);
if (curl_errno($curl)) {
    die('Access token error: ' . curl_error($curl));
}
curl_close($curl);

$access_token = json_decode($result)->access_token;

// === 3. STK Push Request ===
$stk_push_url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

$BusinessShortCode = '174379'; // Test Shortcode
$Passkey = 'bfb279f9aa9bdbcf15e97dd71a467cd2bfb279f9aa9bdbcf15e97dd71a467cd2'; // Test passkey
$Timestamp = date('YmdHis');
$Password = base64_encode($BusinessShortCode . $Passkey . $Timestamp);

$PartyA = '254711209548'; // Change this to your actual phone number in format 2547...
$PartyB = $BusinessShortCode;
$PhoneNumber = $PartyA;
$Amount = 1;
$AccountReference = 'Kaizen Test';
$TransactionDesc = 'Test Payment';

// === 4. Initiate the Push ===
$curl_post_data = [
    'BusinessShortCode' => $BusinessShortCode,
    'Password' => $Password,
    'Timestamp' => $Timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $Amount,
    'PartyA' => $PartyA,
    'PartyB' => $PartyB,
    'PhoneNumber' => $PhoneNumber,
    'CallBackURL' => 'https://mydomain.com/callback.php',
    'AccountReference' => $AccountReference,
    'TransactionDesc' => $TransactionDesc
];

$headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $access_token
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $stk_push_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));

$response = curl_exec($curl);
if (curl_errno($curl)) {
    echo 'STK Push error: ' . curl_error($curl);
} else {
    echo 'Response: ' . $response;
}
curl_close($curl);
?>
