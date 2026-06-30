<?php

$db_name = getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=hospital_db';
$user_name = getenv('DB_USERNAME') ?: 'root';
$user_password = getenv('DB_PASSWORD') ?: '';

try {
    $CONN = new PDO($db_name, $user_name, $user_password);
} catch (PDOException $e) {
    error_log('Connection failed: ' . $e->getMessage());
}

   function unique_id() {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $characters_length = strlen($characters);
    $random_string = '';
    for ($i = 0; $i < 20; $i++) {
        $random_string .= $characters[rand(0, $characters_length - 1)];
    }
    return $random_string;
   }
?>