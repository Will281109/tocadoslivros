<?php
require_once __DIR__ . '/../lib/conexao.php';
require_once __DIR__ . '/../config.php';
start_session();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pass=$_POST['password']??'';
 if($pass && hash_equals($pass,ADMIN_PASSWORD)){$_SESSION['admin']=1;header('Location: books_new.php');exit;}
 $err='Senha inválida';
}
?><form method=post><h1>Admin</h1><?php if(isset($err))echo $err;?><br><input type=password name=password><button>Entrar</button></form>