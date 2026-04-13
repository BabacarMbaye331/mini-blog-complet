<?php 
// src/db/connectDB.php

function connexionDB() {
    $mydb = 'mini_blog';
    $dns = 'mysql:host=localhost;dbname=$mydb;charset=utf8mb4';
    $user = 'root';
    $password = '';

    try {
        $connect = new PDO($dns, $user, $password , [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

    } catch (PDOException $e) {
        echo 'Erreur serveur ' + $e->getMessage();
    }
}