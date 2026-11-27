<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Usuario: " . $_POST['usuario'];
} else {
    echo "No se recibió ningún usuario";
}
?>
<form method="POST" action="post.php">
    <input type="text" name="usuario">
    <button>Enviar</button>
</form>