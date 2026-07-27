<?php
// backend/conexion.php
declare(strict_types=1);

try {
    $databaseUrl = getenv('DATABASE_URL');

    if ($databaseUrl) {
        // MODO NUBE (Render): PostgreSQL
        $driver = 'pgsql';
        $partes = parse_url($databaseUrl);
        $host = $partes['host'];
        $port = $partes['port'] ?? 5432;
        $dbname = ltrim($partes['path'], '/');
        $user = $partes['user'];
        $pass = $partes['pass'];
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require", $user, $pass);
    } else {
        // MODO LOCAL: SQLite
        $driver = 'sqlite';
        $pdo = new PDO('sqlite:' . __DIR__ . '/../migajero.sqlite');
        $pdo->exec("PRAGMA foreign_keys = ON");
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Definición adaptada según el motor
    $idCol = $driver === 'pgsql' ? 'id SERIAL PRIMARY KEY' : 'id INTEGER PRIMARY KEY AUTOINCREMENT';

    $pdo->exec("CREATE TABLE IF NOT EXISTS resultados_test (
        $idCol,
        nombre_amigo TEXT NOT NULL,
        puntaje_total INTEGER NOT NULL,
        nivel_obtenido TEXT NOT NULL,
        respuestas_json TEXT NOT NULL,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}