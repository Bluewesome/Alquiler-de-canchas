<?php
// Desactivar toda notificación de error
error_reporting(E_ERROR);

$nombre_consulta=$_POST['Name'];
$email_consulta=$_POST['Email'];
$mensaje_consulta=$_POST['Mensaje'];

$destino="contacto@alquilerdecanchas.com.ar";

$asunto="enviada desde www.alquilerdecanchas.com.ar";

$cuerpo="Nombre: ".$nombre_consulta."\r\n";
$cuerpo.="Email: ".$email_consulta."\r\n";
$cuerpo.="Mensaje: ".$mensaje_consulta;

$remitente="From:$nombre_consulta <$email_consulta>";

mail($destino, $asunto, $cuerpo, $remitente);

header("Location:index.php?m=ok#contact");

?>
