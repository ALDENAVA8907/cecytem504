<?php
include("conexion.php");

$sql = "SELECT * FROM noticias ORDER BY fecha DESC";
$resultado = mysqli_query($conexion, $sql);

while($fila = mysqli_fetch_assoc($resultado)){
    echo "<div class='noticia'>";
    echo "<h2>".$fila['titulo']."</h2>";
    echo "<p>".$fila['contenido']."</p>";
    if($fila['imagen']){
        echo "<img src='".$fila['imagen']."' alt='Imagen de noticia'>";
    }
    echo "<p><small>Publicado el: ".$fila['fecha']."</small></p>";
    echo "</div>";
}
?>
