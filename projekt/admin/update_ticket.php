<?php
// admin/update_ticket.php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php"); exit;
}

require_once "../config.php";

$id = $status = $cena = $popis = "";
$error = "";

// 1. ULOŽENÍ ZMĚN
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST["id"];
    $stav = $_POST["stav"];
    $cena = $_POST["cena"]; // Může být prázdné nebo 0
    $popis = $_POST["popis_zavady"];

    // Pokud je stav Hotovo nebo Vydáno a chybí datum vyřízení, doplníme ho
    $sql = "UPDATE servis SET stav=?, cena=?, popis_zavady=?, datum_vyrizeni=IF(stav IN ('Hotovo','Vydano'), NOW(), NULL) WHERE id=?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "sdsi", $stav, $cena, $popis, $id);
        
        if(mysqli_stmt_execute($stmt)){
            header("location: servis.php"); 
            exit();
        } else {
            $error = "Chyba: " . mysqli_error($link);
        }
    }
} 
// 2. NAČTENÍ DAT
else {
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        $id = trim($_GET["id"]);
        
        // Musíme načíst i jméno zákazníka
        $sql = "SELECT servis.*, zakaznici.jmeno, zakaznici.prijmeni 
                FROM servis 
                JOIN zakaznici ON servis.zakaznik_id = zakaznici.id 
                WHERE servis.id = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "i", $id);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                if($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                    $stav = $row["stav"];
                    $cena = $row["cena"];
                    $popis = $row["popis_zavady"];
                    $zarizeni = $row["zarizeni"];
                    $zakaznik = $row["jmeno"] . " " . $row["prijmeni"];
                } else {
                    header("location: servis.php"); exit();
                }
            }
        }
    } else {
        header("location: servis.php"); exit();
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Detail zakázky</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>.wrapper{ width: 600px; margin: 0 auto; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="page-header">
            <h2>Řešení zakázky č. <?php echo $id; ?></h2>
            <p class="lead">Zákazník: <strong><?php echo $zakaznik; ?></strong></p>
            <p>Zařízení: <strong><?php echo $zarizeni; ?></strong></p>
        </div>
        
        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post">
            
            <div class="form-group">
                <label>Stav opravy</label>
                <select name="stav" class="form-control">
                    <option value="Prijato" <?php if($stav=='Prijato') echo 'selected'; ?>>Přijato</option>
                    <option value="Diagnostika" <?php if($stav=='Diagnostika') echo 'selected'; ?>>Diagnostika (zjišťování závady)</option>
                    <option value="Ceka_na_dil" <?php if($stav=='Ceka_na_dil') echo 'selected'; ?>>Čeká se na náhradní díl</option>
                    <option value="Hotovo" <?php if($stav=='Hotovo') echo 'selected'; ?>>Hotovo (připraveno k vyzvednutí)</option>
                    <option value="Vydano" <?php if($stav=='Vydano') echo 'selected'; ?>>Vydáno zákazníkovi (uzavřeno)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Cena opravy (Kč)</label>
                <input type="number" name="cena" class="form-control" value="<?php echo $cena; ?>">
            </div>

            <div class="form-group">
                <label>Popis závady / Poznámka technika</label>
                <textarea name="popis_zavady" class="form-control" rows="5"><?php echo $popis; ?></textarea>
            </div>

            <input type="hidden" name="id" value="<?php echo $id; ?>"/>
            <input type="submit" class="btn btn-primary" value="Uložit změny">
            <a href="servis.php" class="btn btn-default">Zpět</a>
        </form>
    </div>
</body>
</html>