<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($titulo??'Admin')?> — <?=APP_NAME?></title>
<link rel="stylesheet" href="<?=APP_URL?>/public/css/app.css">
</head>
<body>
<nav class="nav">
  <a class="brand" href="<?=APP_URL?>/admin">🎓 <?=APP_NAME?></a>
  <div class="nav-links">
    <a href="<?=APP_URL?>/admin">Eventos</a>
    <a href="<?=APP_URL?>/admin/plantillas">🖼 Plantillas</a>
    <a href="<?=APP_URL?>/admin/firmantes">✍️ Firmantes</a>
    <a href="<?=APP_URL?>/validar" target="_blank">🔍 Validación</a>
    <span class="nav-sep"></span>
    <span class="nav-user">👤 <?=htmlspecialchars(Auth::user()['nombre'])?></span>
    <a href="<?=APP_URL?>/logout" class="btn btn-sm btn-outline-w">Salir</a>
  </div>
</nav>
<div class="main">
<?php if(!empty($_SESSION['ok'])): ?>
  <div class="alert ok"><?=$_SESSION['ok']?></div><?php unset($_SESSION['ok']); endif?>
<?php if(!empty($_SESSION['error'])): ?>
  <div class="alert err"><?=$_SESSION['error']?></div><?php unset($_SESSION['error']); endif?>
<?php if(!empty($_SESSION['warn'])): ?>
  <div class="alert warn"><?=$_SESSION['warn']?></div><?php unset($_SESSION['warn']); endif?>
<?php echo $content ?? '' ?>
</div>
<footer class="footer">© <?=date('Y')?> <?=APP_NAME?></footer>
</body>
</html>
