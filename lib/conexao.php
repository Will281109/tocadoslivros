<?php
require_once __DIR__ . '/../config.php';

function tg_send_document($chatId,$filePath,$caption=''){
  $token = TELEGRAM_BOT_TOKEN;
  $url   = "https://api.telegram.org/bot{$token}/sendDocument";
  $post  = ['chat_id'=>$chatId,'caption'=>$caption,'document'=>new CURLFile($filePath)];
  $ch = curl_init($url);
  curl_setopt_array($ch, [CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>$post, CURLOPT_RETURNTRANSFER=>true]);
  $resp = curl_exec($ch); curl_close($ch);
  return json_decode($resp, true);
}