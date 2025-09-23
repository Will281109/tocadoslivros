<?php
// api/telegram.php
require_once __DIR__ . '/../lib/conexao.php';
// Seu token do Bot (copiado do BotFather)
$BOT_TOKEN = "8393651329:AAH89qqHsqXEjP-o7HM5F3MKqphzo-oYsw8";
// Recebe atualização do Telegram (mensagens dos usuários)
$input = file_get_contents("php://input");
$update = json_decode($input, true);
if (!$update) { exit('No update'); }

$chat_id = $update['message']['chat']['id'] ?? null;
$text    = trim($update['message']['text'] ?? '');

function sendMessage($chat_id, $text, $BOT_TOKEN){
  $url = "https://api.telegram.org/bot$BOT_TOKEN/sendMessage";
  $data = ['chat_id'=>$chat_id, 'text'=>$text, 'parse_mode'=>'HTML'];
  $ctx = stream_context_create(['http'=>[
    'header'=>"Content-Type: application/x-www-form-urlencoded\r\n",
    'method'=>'POST',
    'content'=>http_build_query($data),
  ]]);
  file_get_contents($url, false, $ctx);
}

if ($text === '/start'){
  sendMessage($chat_id, "📚 <b>Bem-vindo à Toca dos Livros!</b>\nDigite /livros para ver a lista.", $BOT_TOKEN);
}
elseif ($text === '/livros'){
  $pdo = db();
  $rows = $pdo->query("SELECT title, author, file_path_pdf FROM catalog WHERE active=1 ORDER BY id DESC")
              ->fetchAll(PDO::FETCH_ASSOC);
  if (!$rows){
    sendMessage($chat_id, "⚠️ Ainda não há livros cadastrados.", $BOT_TOKEN);
  } else {
    $msg = "📖 <b>Lista de livros:</b>\n\n";
    foreach ($rows as $r){
      $t = htmlspecialchars($r['title'] ?? '');
      $a = htmlspecialchars($r['author'] ?? '');
      $f = $r['file_path_pdf'] ?? '';
      $msg .= "• <b>$t</b> — $a\n🔗 <a href=\"$f\">Baixar PDF</a>\n\n";
    }
    sendMessage($chat_id, $msg, $BOT_TOKEN);
  }
}
else{
  sendMessage($chat_id, "❓ Não entendi. Digite /livros.", $BOT_TOKEN);
}