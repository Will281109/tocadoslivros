<?php
require_once __DIR__ . '/../lib/conexao.php';
start_session();
if (!($_SESSION['admin'] ?? 0)) {
 header('Location: login.php');
 exit;
}
$pdo = db();
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $title = $_POST['title'] ?? '';
 $author = $_POST['author'] ?? '';
 // cria a pasta de destino, se necessário
 $dir = __DIR__ . '/../storage/books/';
 if (!is_dir($dir)) {
 @mkdir($dir, 0777, true);
 }
 // upload do PDF
 $pdf = null;
 if (!empty($_FILES['pdf']['name'])) {
 if ($_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
 $name = uniqid('book_') . '.pdf';
 $dest = $dir . $name;
 if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $dest)) {
 die('Falha ao mover o arquivo para: ' . $dest);
 }
 // caminho relativo que vai para o banco
 $pdf = 'storage/books/' . $name;
 } else {
 die('Erro no upload (code=' . (int)$_FILES['pdf']['error'] . ').');
 }
 }
 // salva no banco
 $st = $pdo->prepare('INSERT INTO catalog (title, author, file_path_pdf) VALUES (?, ?, ?)');
 $st->execute([$title, $author, $pdf]);
 $msg = 'Livro cadastrado com sucesso.';
}
?>
<!doctype html>
<meta charset="utf-8">
<title>Novo Livro</title>
<style>
 body{font-family:system-ui;max-width:720px;margin:24px auto}
 label{display:block;margin-top:10px}
</style>
<h1>Novo Livro</h1>
<?php if ($msg): ?><p style="color:green"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data">
 <label>Título
 <input name="title" required style="width:100%">
 </label>
 <label>Autor
 <input name="author" style="width:100%">
 </label>
 <label>Arquivo PDF
 <input type="file" name="pdf" accept="application/pdf">
 </label>
 <br>
 <button>Salvar</button>
</form>
<p><a href="catalog.json.php" target="_blank">Ver catálogo (JSON)</a></p>