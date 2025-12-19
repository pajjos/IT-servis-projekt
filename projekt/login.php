<?php
// projekt/login.php
session_start();

// Pokud už je přihlášen, pošleme ho rovnou do adminu
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: admin/index.php");
    exit;
}

require_once "config.php";

$username = $password = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    
    // SQL dotaz pro nalezení uživatele
    $sql = "SELECT id, username, password FROM users WHERE username = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "s", $username);
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_store_result($stmt);
            
            if(mysqli_stmt_num_rows($stmt) == 1){
                mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                if(mysqli_stmt_fetch($stmt)){
                    // Ověření hesla
                    if(password_verify($password, $hashed_password)){
                        session_start();
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["username"] = $username;
                        
                        // PŘESMĚROVÁNÍ DO ADMINU
                        header("location: admin/index.php");
                    } else{
                        $error = "Zadané heslo není správné.";
                    }
                }
            } else{
                $error = "Uživatel s tímto jménem neexistuje.";
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Přihlášení - IT Servis</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>
        .wrapper{ width: 350px; margin: 0 auto; margin-top: 100px; padding: 20px; border: 1px solid #ccc; border-radius: 10px; background: #f9f9f9;}
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>IT Servis - Vstup</h2>
        <p>Prosím přihlašte se.</p>
        
        <?php 
        if(!empty($error)){
            echo '<div class="alert alert-danger">'.$error.'</div>';
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Uživatelské jméno</label>
                <input type="text" name="username" class="form-control" required>
            </div>    
            <div class="form-group">
                <label>Heslo</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary btn-block" value="Přihlásit se">
            </div>
        </form>
        <div style="margin-top: 20px; text-align: center; border-top: 1px solid #eee; padding-top: 15px;">
            <p class="text-muted">Hledáte stav své zakázky?</p>
            <a href="index.php" class="btn btn-default">
                <span class="glyphicon glyphicon-home"></span> Zpět na hlavní stránku
            </a>
        </div>
    </div>
</body>
</html>