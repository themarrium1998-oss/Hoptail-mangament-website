<?php

$db_name = 'mysql:host=localhost;dbname=hospital_db';
$user_name = 'root';
$user_password = '';

try {
    $CONN = new PDO($db_name, $user_name, $user_password);

    if ($CONN) {
        echo "Connected successfully";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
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