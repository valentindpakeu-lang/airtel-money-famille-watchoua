<?php
require_once __DIR__ . '/../db.php';

function getAirtelConfig() {
    $conn = getConnection();
    $config = [];
    $result = $conn->query("SELECT setting_key, setting_value FROM api_settings");
    while ($row = $result->fetch_assoc()) {
        $config[$row['setting_key']] = $row['setting_value'];
    }
    $conn->close();
    return $config;
}

function getAirtelToken($config) {
    $url = $config['api_base_url'] . '/auth/oauth2/token';
    
    $data = [
        'client_id' => $config['client_id'],
        'client_secret' => $config['client_secret'],
        'grant_type' => 'client_credentials'
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200) {
        $result = json_decode($response, true);
        return $result['access_token'] ?? null;
    }
    return null;
}

function airtelDeposit($amount, $phone, $reference, $config, $token) {
    $url = $config['api_base_url'] . '/merchant/v1/payments/';
    
    $data = [
        'reference' => $reference,
        'subscriber_msisdn' => $phone,
        'transaction_amount' => (float)$amount,
        'currency' => $config['currency'],
        'country' => $config['country_code'],
        'transaction_id' => $reference,
        'service_provider' => $config['merchant_id']
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'X-Country: ' . $config['country_code'],
        'X-Currency: ' . $config['currency'],
        'Authorization: Bearer ' . $token,
        'api-key: ' . $config['api_key']
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'success' => ($httpCode == 200 || $httpCode == 201),
        'http_code' => $httpCode,
        'response' => json_decode($response, true)
    ];
}

function airtelWithdraw($amount, $phone, $reference, $config, $token) {
    // API de retrait Airtel (similaire mais avec endpoint différent)
    $url = $config['api_base_url'] . '/merchant/v1/payments/disburse/';
    
    $data = [
        'reference' => $reference,
        'subscriber_msisdn' => $phone,
        'amount' => (float)$amount,
        'currency' => $config['currency'],
        'country' => $config['country_code']
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token,
        'X-Country: ' . $config['country_code'],
        'X-Currency: ' . $config['currency']
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'success' => ($httpCode == 200 || $httpCode == 201),
        'http_code' => $httpCode,
        'response' => json_decode($response, true)
    ];
}

function airtelTransfer($amount, $fromPhone, $toPhone, $reference, $config, $token) {
    // API de transfert entre comptes
    $url = $config['api_base_url'] . '/merchant/v1/transfer/';
    
    $data = [
        'reference' => $reference,
        'from_msisdn' => $fromPhone,
        'to_msisdn' => $toPhone,
        'amount' => (float)$amount,
        'currency' => $config['currency'],
        'country' => $config['country_code']
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token,
        'X-Country: ' . $config['country_code'],
        'X-Currency: ' . $config['currency']
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'success' => ($httpCode == 200 || $httpCode == 201),
        'http_code' => $httpCode,
        'response' => json_decode($response, true)
    ];
}

function airtelAirtimeRecharge($amount, $phone, $reference, $config, $token) {
    // API de recharge de crédit téléphonique
    $url = $config['api_base_url'] . '/merchant/v1/airtime/';
    
    $data = [
        'reference' => $reference,
        'subscriber_msisdn' => $phone,
        'amount' => (float)$amount,
        'currency' => $config['currency'],
        'country' => $config['country_code']
    ];
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token,
        'X-Country: ' . $config['country_code'],
        'X-Currency: ' . $config['currency']
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'success' => ($httpCode == 200 || $httpCode == 201),
        'http_code' => $httpCode,
        'response' => json_decode($response, true)
    ];
}
?>