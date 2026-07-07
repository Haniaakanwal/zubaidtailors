<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

define('FM_HOST', 'https://fm.idiosol.com'); 

define('FM_DB', 'TailoringDB');
define('FM_USER', 'DapiWeb');
define('FM_PASS', 'DapiWeb');
define('LAYOUT', 'APPOINTMENT');
define('SESSION_TTL', 14 * 60); 

function fmRequest($path, $method = 'GET', $body = null, $retried = false) {
    $token = getFmToken();
    

    $url = FM_HOST . "/fmi/data/v1/databases/" . FM_DB . $path;

    $ch = curl_init($url);
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ];

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if ($body) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $data = json_decode($response, true);
    $fmCode = $data['messages'][0]['code'] ?? null;

    if ($fmCode === '401') {
        return ['response' => ['data' => []], 'messages' => $data['messages']];
    }

    if ($fmCode === '952' && !$retried) {
        unset($_SESSION['fm_token']);
        unset($_SESSION['fm_expires_at']);
        return fmRequest($path, $method, $body, true);
    }

    if ($httpCode >= 400) {
        $msg = $data['messages'][0]['message'] ?? 'FileMaker request failed';
        throw new Exception("[FM $fmCode] $msg");
    }

    return $data;
}


function getFmToken() {
    if (isset($_SESSION['fm_token']) && isset($_SESSION['fm_expires_at']) && $_SESSION['fm_expires_at'] > time()) {
        return $_SESSION['fm_token'];
    }

    $url = FM_HOST . "/fmi/data/v1/databases/" . FM_DB . "/sessions";
    $ch = curl_init($url);
    
    $headers = [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode(FM_USER . ':' . FM_PASS)
    ];

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    
 curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
   
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    $data = json_decode($response, true);

    if ($httpCode >= 400) {
        $msg = $data['messages'][0]['message'] ?? 'FileMaker login failed';
        throw new Exception("Login Failed: " . $msg);
    }

    $token = $data['response']['token'];
    $_SESSION['fm_token'] = $token;
    $_SESSION['fm_expires_at'] = time() + SESSION_TTL;

    return $token;
}
?>