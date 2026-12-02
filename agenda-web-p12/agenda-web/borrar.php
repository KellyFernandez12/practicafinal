<?php
require __DIR__.'/partes/sesion.php'; require __DIR__.'/conexion.php'; $id=(int)($_GET['id']??0);$stmt=$mysqli->prepare('DELETE FROM eventos WHERE id=? AND usuario_id=?');$stmt->bind_param('ii',$id,$usuarioId);$stmt->execute();$stmt->close();header('Location: index.php');exit;
