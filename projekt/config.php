<?php
/* config.php - Nastavení připojení k databázi */

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'root'); 
define('DB_NAME', 'it_servis');
 
/* Pokus o připojení */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Kontrola spojení
if($link === false){
    die("CHYBA: Nepodařilo se připojit k databázi. " . mysqli_connect_error());
}

mysqli_set_charset($link, "utf8mb4");
?>