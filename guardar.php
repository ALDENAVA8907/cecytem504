<?php
include("conexion.php");

$titulo = $_POST['titulo'];
$contenido = $_POST['contenido'];

$imagen = $_FILES['imagen']['name'];
$ruta_temp = $_FILES['imagen']['tmp_name'];
$ruta_destino = "uploads/" . $imagen;

if(!is_dir("uploads")){
    mkdir("uploads", 0777, true);
}

move_uploaded_file($ruta_temp, $ruta_destino);

$sql = "INSERT INTO noticias (titulo, contenido, imagen) VALUES ('$titulo', '$contenido', '$ruta_destino')";

if(mysqli_query($conexion, $sql)){
    echo "<script>alert('Noticia publicada correctamente'); window.location='index.html';</script>";
}else{
    echo "Error: " . mysqli_error($conexion);
}
?>
