<?php
// projekt/install_admin.php
require_once "config.php";

// ZDE SI MŮŽEŠ ZMĚNIT ÚDAJE
$username = "admin";
$password = "admin123"; 
$username = "kolega";
$password = "tajneheslo"; 


// 1. Ověříme, zda uživatel už neexistuje
$sql_check = "SELECT id FROM users WHERE username = '$username'";
$result = mysqli_query($link, $sql_check);

if(mysqli_num_rows($result) > 0){
    die("CHYBA: Uživatel '$username' už existuje! <br>Pokud chceš vytvořit nového, změň jméno v souboru nebo smaž toho starého v databázi.");
}

// 2. Vytvoření hashe hesla
$param_password = password_hash($password, PASSWORD_DEFAULT);

// 3. Vložení do databáze
$sql = "INSERT INTO users (username, password) VALUES (?, ?)";

if($stmt = mysqli_prepare($link, $sql)){
    mysqli_stmt_bind_param($stmt, "ss", $username, $param_password);
    
    if(mysqli_stmt_execute($stmt)){
        echo "<h1 style='color:green'>HOTOVO!</h1>";
        echo "Uživatel: <b>$username</b><br>";
        echo "Heslo: <b>$password</b><br>";
        echo "Nyní můžeš jít na <a href='login.php'>přihlášení</a>.";
    } else{
        echo "Něco se pokazilo: " . mysqli_error($link);
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($link);
?>