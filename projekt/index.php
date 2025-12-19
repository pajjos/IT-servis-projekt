<?php
// index.php - Veřejná část pro zákazníky
require_once "config.php";

$cislo_zakazky = $prijmeni = "";
$chyba = "";
$vysledek = null;

// Pokud uživatel odeslal formulář
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    $cislo_zakazky = trim($_POST["id"]);
    $prijmeni = trim($_POST["prijmeni"]);

    if(empty($cislo_zakazky) || empty($prijmeni)){
        $chyba = "Zadejte prosím číslo zakázky i vaše příjmení.";
    } else {
        // Hledáme zakázku, která má dané ID a zároveň patří k zákazníkovi s daným příjmením
        $sql = "SELECT servis.*, zakaznici.jmeno, zakaznici.prijmeni 
                FROM servis 
                JOIN zakaznici ON servis.zakaznik_id = zakaznici.id 
                WHERE servis.id = ? AND zakaznici.prijmeni = ?";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "is", $cislo_zakazky, $prijmeni);
            
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                
                if(mysqli_num_rows($result) == 1){
                    $vysledek = mysqli_fetch_assoc($result);
                } else {
                    $chyba = "Zakázka nebyla nalezena. Zkontrolujte číslo a příjmení.";
                }
            } else {
                $chyba = "Chyba databáze.";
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
    <title>Sledování zakázky - IT Servis</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>
        body { background-color: #f5f5f5; }
        .search-box { 
            max-width: 500px; 
            margin: 50px auto; 
            background: white; 
            padding: 30px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            border-radius: 8px;
        }
        .result-box {
            max-width: 600px; 
            margin: 20px auto;
        }
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>

    <nav class="navbar navbar-inverse">
        <div class="container">
            <div class="navbar-header">
                <a class="navbar-brand" href="index.php">💻 IT Servis</a>
            </div>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="login.php"><span class="glyphicon glyphicon-log-in"></span> Vstup pro techniky</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        
        <div class="text-center">
            <h1>Stav vaší opravy</h1>
            <p class="lead">Zadejte číslo zakázky a své příjmení pro ověření stavu.</p>
        </div>

        <div class="search-box">
            <?php if(!empty($chyba)) echo '<div class="alert alert-danger text-center">'.$chyba.'</div>'; ?>
            
            <form action="index.php" method="post">
                <div class="form-group">
                    <label>Číslo zakázky (ID)</label>
                    <input type="number" name="id" class="form-control" placeholder="Např. 1" value="<?php echo htmlspecialchars($cislo_zakazky); ?>" required>
                </div>
                <div class="form-group">
                    <label>Vaše příjmení</label>
                    <input type="text" name="prijmeni" class="form-control" placeholder="Např. Novák" value="<?php echo htmlspecialchars($prijmeni); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Vyhledat zakázku</button>
            </form>
        </div>

        <?php if($vysledek): ?>
            <div class="result-box panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Detail zakázky č. <?php echo $vysledek['id']; ?></h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Zákazník:</strong> <?php echo htmlspecialchars($vysledek['jmeno'] . " " . $vysledek['prijmeni']); ?></p>
                            <p><strong>Zařízení:</strong> <?php echo htmlspecialchars($vysledek['zarizeni']); ?></p>
                            <p><strong>Přijato dne:</strong> <?php echo date("d.m.Y", strtotime($vysledek['datum_prijeti'])); ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <h3>Stav: 
                                <?php 
                                    $s = $vysledek['stav'];
                                    $color = "default";
                                    if($s == 'Prijato') $color = "primary";
                                    if($s == 'Diagnostika') $color = "info";
                                    if($s == 'Hotovo') $color = "success";
                                    
                                    echo "<span class='label label-$color'>$s</span>";
                                ?>
                            </h3>
                            <h2>Cena: <?php echo ($vysledek['cena'] > 0) ? $vysledek['cena']." Kč" : "---"; ?></h2>
                        </div>
                    </div>
                    <hr>
                    <p><strong>Popis servisu:</strong><br> <?php echo nl2br(htmlspecialchars($vysledek['popis_zavady'])); ?></p>
                    
                    <?php if($s == 'Hotovo'): ?>
                        <div class="alert alert-success text-center" style="margin-top:20px;">
                            <strong>Hotovo!</strong> Vaše zařízení je připraveno k vyzvednutí.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>