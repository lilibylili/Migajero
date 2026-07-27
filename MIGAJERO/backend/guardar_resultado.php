<?php
// backend/guardar_resultado.php
declare(strict_types=1);
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? 'El Inocente');
    $puntajeTotal = 0;
    $respuestas = $_POST['p'] ?? [];

    foreach ($respuestas as $opcionElegida) {
        $puntajeTotal += (int) $opcionElegida;
    }

    // Cálculo de niveles según las 20 preguntas (20 a 80 pts)
    if ($puntajeTotal <= 30) {
        $nivel = "Nivel ZZZ (Despierto / Basado)";
    } elseif ($puntajeTotal <= 45) {
        $nivel = "Nivel Ni bien ni mal (En riesgo de recaída)";
    } elseif ($puntajeTotal <= 60) {
        $nivel = "Nivel Palomo (Cae por un 'Hola, ¿cómo estás?')";
    } else {
        $nivel = "Nivel Asno (Le pagan por sufrir y recarga saldo a la ex)";
    }

    $jsonRespuestas = json_encode($respuestas);

    try {
        $stmt = $pdo->prepare("INSERT INTO resultados_test (nombre_amigo, puntaje_total, nivel_obtenido, respuestas_json) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $puntajeTotal, $nivel, $jsonRespuestas]);

        header("Location: ../frontend/gracias.php?nivel=" . urlencode($nivel) . "&score=" . $puntajeTotal);
        exit();
    } catch (PDOException $e) {
        die("Error al guardar en el diagnóstico: " . $e->getMessage());
    }
}