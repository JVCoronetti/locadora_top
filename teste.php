<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=locadora", "root", "");
    echo "OK - conectou no banco";
} catch (Exception $e) {
    echo "ERRO: " . $e->getMessage();
}