<?php
$token   = "9051938471:AAFRBiiVk9i_qA21MexGfse2QSfKpw1r8dE";
$chat_id = $_POST['chat_id'] ?? '';
$text    = $_POST['text']    ?? '';

if (!$chat_id || !$text) { http_response_code(400); exit; }

$url = "https://api.telegram.org/bot{$token}/sendMessage";
$ch  = curl_init($url);
curl_setopt($ch, CURLOPT_POST,           true);
curl_setopt($ch, CURLOPT_POSTFIELDS,     http_build_query([
    'chat_id'    => $chat_id,
    'text'       => $text,
    'parse_mode' => 'HTML',
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
$res = curl_exec($ch);
curl_close($ch);

header('Content-Type: application/json');
echo $res;
