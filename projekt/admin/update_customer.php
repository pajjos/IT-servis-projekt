<?php
// admin/update_customer.php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php");
    exit;
}

require_once "../config.php";

// Proměnné
$jmeno = $prijmeni = $telefon = $email = $ulice = $mesto = $psc = "";
$error = "";

// 1. ZPRACOVÁNÍ FORMULÁŘE 
if(isset($_POST["id"]) && !empty($_POST["id"])){
    
    $id = $_POST["id"];
    $jmeno = trim($_POST["jmeno"]);
    $prijmeni = trim($_POST["prijmeni"]);
    $telefon = trim($_POST["telefon"]);
    $email = trim($_POST["email"]);
    $ulice = trim($_POST["ulice"]);
    $mesto = trim($_POST["mesto"]);
    $psc = trim($_POST["psc"]);

    if(empty($jmeno) || empty($prijmeni)){
        $error = "Jméno a příjmení jsou povinné.";
    } else {
        $sql = "UPDATE zakaznici SET jmeno=?, prijmeni=?, telefon=?, email=?, ulice=?, mesto=?, psc=? WHERE id=?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssssssii", $jmeno, $prijmeni, $telefon, $email, $ulice, $mesto, $psc, $id);
            
            if(mysqli_stmt_execute($stmt)){
                header("location: customers.php");
                exit();
            } else{
                $error = "Chyba: " . mysqli_error($link);
            }
            mysqli_stmt_close($stmt);
        }
    }
} 
// 2. NAČTENÍ DAT 
else {
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id =  trim($_GET["id"]);
        $sql = "SELECT * FROM zakaznici WHERE id = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $id);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                if(mysqli_num_rows($result) == 1){
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    // Naplníme proměnné daty z DB
                    $jmeno = $row["jmeno"];
                    $prijmeni = $row["prijmeni"];
                    $telefon = $row["telefon"];
                    $email = $row["email"];
                    $ulice = $row["ulice"];
                    $mesto = $row["mesto"];
                    $psc = $row["psc"];
                } else{
                    header("location: customers.php"); exit();
                }
            }
        }
        mysqli_stmt_close($stmt);
    } else{
        header("location: customers.php"); exit();
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Upravit zákazníka</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="page-header">
            <h2>Upravit zákazníka</h2>
        </div>
        
        <?php if(!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>

        <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Jméno</label>
                    <input type="text" name="jmeno" class="form-control" value="<?php echo $jmeno; ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Příjmení</label>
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
                <label>Ulice</label>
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

            <input type="hidden" name="id" value="<?php echo $id; ?>"/>
            <input type="submit" class="btn btn-primary" value="Uložit změny">
            <a href="customers.php" class="btn btn-default">Zrušit</a>
        </form>
    </div>
</body>
</html>