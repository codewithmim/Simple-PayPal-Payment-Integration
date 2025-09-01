<?php
define('HOST', 'sql12.freesqldatabase.com');
define('DB_NAME', 'sql12796925');
define('USER', 'sql12796925');
define('PASS', 'CHqeHZUCmJ');

try {
  $connection = new PDO("mysql:host=".HOST.";dbname=".DB_NAME, USER, PASS);

  $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  echo "Connected successfully";
} catch (PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}




?>