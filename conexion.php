<?php
$host = 'localhost';
$db   = 'coatlis_faith';
$user = 'root';
$pass = ''; // Asumo que no tienes contraseña en localhost
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    // Configura PDO para que lance excepciones en caso de error
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Configura el modo de "fetch" por defecto a un array asociativo
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Desactiva la emulación de sentencias preparadas (usa sentencias nativas)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     // Aquí creamos la variable $pdo
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // En un entorno de producción, nunca imprimas el error detallado.
     // Guárdalo en un log y muestra un mensaje genérico.
     // die("Error de conexión. Por favor, intente más tarde.");
     
     // Para depuración:
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>