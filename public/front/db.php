<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=zeljkogaspar_begcargo;charset=utf8",
    "zeljkogaspar_zeljko2",
    "e*foy[;,-6w@",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
