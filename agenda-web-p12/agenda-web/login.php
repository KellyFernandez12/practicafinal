<?php
session_start();
if (isset($_SESSION['uid'])) { header('Location: index.php'); exit; }
require __DIR__ . '/conexion.php';
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
$correo=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $correo=mb_strtolower(trim($_POST['correo']??'')); $clave=$_POST['clave']??'';
    $stmt=$mysqli->prepare('SELECT id,nombre,clave_hash FROM usuarios WHERE correo=?');
    $stmt->bind_param('s',$correo); $stmt->execute(); $usuario=$stmt->get_result()->fetch_assoc(); $stmt->close();
    if ($usuario && password_verify($clave,$usuario['clave_hash'])) {
        session_regenerate_id(true); $_SESSION['uid']=(int)$usuario['id']; $_SESSION['nombre']=$usuario['nombre'];
        header('Location: index.php'); exit;
    }
    $error='Correo o contraseña incorrectos.';
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Iniciar sesión</title><link rel="stylesheet" href="css/estilos.css"></head><body><main class="contenedor"><h1>AgendaWeb</h1><?php if(isset($_GET['registrado'])):?><div class="alert ok">Cuenta creada. Ya puedes iniciar sesión.</div><?php endif;?><?php if(isset($_GET['salio'])):?><div class="alert ok">Cerraste sesión. ¡Hasta pronto!</div><?php endif;?><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><label>Correo<input type="email" name="correo" value="<?=e($correo)?>" autocomplete="username" required></label><label>Contraseña<input type="password" name="clave" autocomplete="current-password" required></label><button>Entrar</button></form><p>¿No tienes cuenta? <a href="registro.php">Crear cuenta</a></p></main></body></html>
