<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ingresar — <?=APP_NAME?></title>
<link rel="stylesheet" href="<?=APP_URL?>/public/css/app.css">
</head>
<body class="login-bg">
<div class="login-box">
  <div class="login-logo">🎓</div>
  <h1 class="login-title"><?=APP_NAME?></h1>
  <p class="login-sub">Panel de Administración</p>
  <?php if(!empty($error)): ?><div class="alert err"><?=htmlspecialchars($error)?></div><?php endif?>
  <form method="POST" action="<?=APP_URL?>/login">
    <div class="fg"><label>Correo electrónico</label>
      <input type="email" name="email" required autofocus placeholder="admin@certificados.com" value="<?=htmlspecialchars($_POST['email']??'')?>">
    </div>
    <div class="fg"><label>Contraseña</label>
      <input type="password" name="password" required placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-primary w100">Ingresar al sistema</button>
  </form>
  <p class="login-hint">Demo: admin@certificados.com / <b>admin123</b></p>
</div>
</body></html>
