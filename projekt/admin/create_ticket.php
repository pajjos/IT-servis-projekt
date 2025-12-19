<?php
// admin/create_ticket.php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php"); exit;
}

require_once "../config.php";

$zarizeni = $popis = "";
$zakaznik_id = 0;
$jmeno_zakaznika = "";

// 1. Zjistíme ID zákazníka z URL
if(isset($_GET["zakaznik_id"])){
    $zakaznik_id = $_GET["zakaznik_id"];
    
    // Načteme jméno zákazníka pro kontrolu
    $sql_cust = "SELECT jmeno, prijmeni FROM zakaznici WHERE id = $zakaznik_id";
    $res_cust = mysqli_query($link, $sql_cust);
    $row_cust = mysqli_fetch_assoc($res_cust);
    $jmeno_zakaznika = $row_cust['jmeno'] . " " . $row_cust['prijmeni'];
}

// 2. Uložení formuláře
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $zakaznik_id = $_POST["zakaznik_id"];
    $zarizeni = trim($_POST["zarizeni"]);
    $popis = trim($_POST["popis"]);

    if(!empty($zarizeni) && !empty($popis)){
        $sql = "INSERT INTO servis (zakaznik_id, zarizeni, popis_zavady, stav, datum_prijeti) VALUES (?, ?, ?, 'Prijato', NOW())";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "iss", $zakaznik_id, $zarizeni, $popis);
            if(mysqli_stmt_execute($stmt)){
                header("location: servis.php"); 
                exit();
            } else {
                echo "Chyba: " . mysqli_error($link);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Příjem do opravy</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="page-header">
            <h2>Příjem zařízení do servisu</h2>
            <p>Zákazník: <strong><?php echo $jmeno_zakaznika; ?></strong></p>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <input type="hidden" name="zakaznik_id" value="<?php echo $zakaznik_id; ?>">
            
            <div class="form-group">
                <label>Zařízení (Typ a model)</label>
                <input type="text" name="zarizeni" class="form-control" placeholder="např. Notebook Lenovo ThinkPad" required>
            </div>

            <div class="form-group">
                <label>Popis závady</label>
                <textarea name="popis" class="form-control" rows="5" placeholder="Popište problém..." required></textarea>
            </div>

            <input type="submit" class="btn btn-warning" value="Přijmout do opravy">
            <a href="customers.php" class="btn btn-default">Zrušit</a>
        </form>
    </div>
</body>
</html>