<?php
// TEMP: se quiser ver erros na tela durante o debug, descomente as 2 linhas abaixo
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

require_once __DIR__ . '/../lib/conexao.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = db();

// Lê tudo e faz o "mapeamento" de nomes no PHP
$rows = $pdo->query("SELECT * FROM catalog WHERE active=1 ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);

$out = [];
foreach ($rows as $r) {
  // tenta vários campos de arquivo e padroniza em 'file'
  $file = $r['file']
       ?? $r['file_path_pdf']
       ?? $r['arquivo']
       ?? $r['caminho_do_arquivo_pdf']
       ?? ''; // <-- aqui estava faltando um valor!

  // normaliza separador para URL
  $file = str_replace('\\', '/', $file);

  $out[] = [
    'id'     => isset($r['id']) ? (int)$r['id'] : 0,
    // aceita tanto title/author quanto titulo/autor
    'title'  => $r['title']  ?? $r['titulo'] ?? '',
    'author' => $r['author'] ?? $r['autor']  ?? '',
    'file'   => $file
  ];
}

echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);