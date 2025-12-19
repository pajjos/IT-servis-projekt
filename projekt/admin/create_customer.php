<?php
// admin/create_customer.php
session_start();

// Ochrana přihlášení
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php");
    exit;
}

require_once "../config.php";

// Definice proměnných
$jmeno = $prijmeni = $telefon = $email = $ulice = $mesto = $psc = "";
$error = "";

// Když uživatel odešle formulář
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    // Načteme data z formuláře
    $jmeno = trim($_POST["jmeno"]);
    $prijmeni = trim($_POST["prijmeni"]);
    $telefon = trim($_POST["telefon"]);
    $email = trim($_POST["email"]);
    $ulice = trim($_POST["ulice"]);
    $mesto = trim($_POST["mesto"]);
    $psc = trim($_POST["psc"]);

    // Jednoduchá kontrola (jestli vyplnil aspoň jméno)
    if(empty($jmeno) || empty($prijmeni)){
        $error = "Prosím vyplňte jméno a příjmení.";
    } else {
        // Vložení do databáze
        $sql = "INSERT INTO zakaznici (jmeno, prijmeni, telefon, email, ulice, mesto, psc) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssssssi", $jmeno, $prijmeni, $telefon, $email, $ulice, $mesto, $psc);
            
            if(mysqli_stmt_execute($stmt)){
                // Úspěch -> přesměrujeme zpět na seznam
                header("location: customers.php");
                exit();
            } else{
                $error = "Chyba při ukládání: " . mysqli_error($link);
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Přidat zákazníka</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="page-header">
            <h2>Přidat nového zákazníka</h2>
        </div>
        
        <?php if(!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Jméno *</label>
                    <input type="text" name="jmeno" class="form-control" value="<?php echo $jmeno; ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Příjmení *</label>
                    <input type="text" name="prijmeni" class="form-control" value="<?php echo $prijmeni; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Telefon</label>
                    <input type="text" name="telefon" class="form-control" value="<?php echo $telefon; ?>">
                </div>
                <div class="col-md-6 form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $email; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Ulice a číslo popisné</label>
                <input type="text" name="ulice" class="form-control" value="<?php echo $ulice; ?>">
            </div>

            <div class="row">
                <div class="col-md-8 form-group">
                    <label>Město</label>
                    <input type="text" name="mesto" class="form-control" value="<?php echo $mesto; ?>">
                </div>
                <div class="col-md-4 form-group">
                    <label>PSČ</label>
                    <input type="number" name="psc" class="form-control" value="<?php echo $psc; ?>">
                </div>
            </div>

            <input type="submit" class="btn btn-primary" value="Uložit zákazníka">
            <a href="customers.php" class="btn btn-default">Zrušit</a>
        </form>
    </div>
</body>
</html>