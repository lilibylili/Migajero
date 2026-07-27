<?php
// frontend/gracias.php
$nivel = htmlspecialchars($_GET['nivel'] ?? 'Desconocido');
$score = htmlspecialchars($_GET['score'] ?? '0');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del Diagnóstico Anti-Migajas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container resultado-box">
        <h1>📊 Resultado del Análisis 📊</h1>
        <div class="score-card">
            <p>Puntaje obtenido: <strong><?php echo $score; ?> / 80</strong></p>
            <h2>Veredicto oficial:</h2>
            <p class="badge-nivel"><?php echo $nivel; ?></p>
        </div>
        <p class="nota-final">Tus respuestas ya me llegaron, haste una limpia</p>
        <a href="index.php" class="btn-enviar" style="text-align: center; display: block; text-decoration: none; margin-top: 20px;">Volver a intentarlo (si crees que puedes cambiar)</a>
    </div>
</body>
</html>