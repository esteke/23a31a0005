<?php
$pdo = new PDO("mysql:host=db;dbname=test_db", "user", "pass");
$users = $pdo->query("SELECT * FROM users")->fetchAll();

foreach ($users as $user) {
    echo $user['name'] . " (" . $user['email'] . ")<br>";
}
