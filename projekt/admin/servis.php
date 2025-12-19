<?php
// admin/servis.php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php"); exit;
}

require_once "../config.php";
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Servisní zakázky</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
</head>
<body>

<nav class="navbar navbar-inverse"> <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                    <span class="sr-only">Menu</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">IT Servis Admin</a>
            </div>

            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav">
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'customers.php') ? 'active' : ''; ?>"><a href="customers.php">Zákazníci</a></li>
                    <li class="<?php echo (basename($_SERVER['PHP_SELF']) == 'servis.php') ? 'active' : ''; ?>"><a href="servis.php">Servis</a></li>
                </ul>
                
                <ul class="nav navbar-nav navbar-right">
                    <li><p class="navbar-text"><span class="glyphicon glyphicon-user"></span> <?php echo htmlspecialchars($_SESSION["username"]); ?></p></li>
                    <li><a href="../logout.php"><span class="glyphicon glyphicon-log-out"></span> Odhlásit</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid"> <div class="page-header clearfix">
            <h2 class="pull-left">Přehled servisních zakázek</h2>
            </div>

        <?php
        // SQL dotaz s JOINem - vytáhneme info o servisu A K TOMU jméno zákazníka
        $sql = "SELECT servis.*, zakaznici.jmeno, zakaznici.prijmeni 
                FROM servis 
                JOIN zakaznici ON servis.zakaznik_id = zakaznici.id 
                ORDER BY servis.datum_prijeti DESC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                echo '<table class="table table-bordered table-hover">';
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>ID</th>";
                            echo "<th>Zákazník</th>";
                            echo "<th>Zařízení</th>";
                            echo "<th>Závada</th>";
                            echo "<th>Stav</th>";
                            echo "<th>Cena</th>";
                            echo "<th>Datum přijetí</th>";
                            echo "<th>Akce</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while($row = mysqli_fetch_array($result)){
// Výchozí nastavení
$status_color = "label-default";
$status_text = $row['stav']; 

if($row['stav'] == 'Prijato') {
    $status_color = "label-primary";
    $status_text = "Přijato"; 
}
elseif($row['stav'] == 'Diagnostika') {
    $status_color = "label-info";
    $status_text = "Diagnostika";
}
elseif($row['stav'] == 'Ceka_na_dil') {
    $status_color = "label-warning";
    $status_text = "Čeká na díl"; 
}
elseif($row['stav'] == 'Hotovo') {
    $status_color = "label-success";
    $status_text = "Hotovo";
}
elseif($row['stav'] == 'Vydano') {
    $status_color = "label-default";
    $status_text = "Vydáno";
}
                        
                        echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['jmeno'] . " " . $row['prijmeni'] . "</td>";
                            echo "<td><b>" . $row['zarizeni'] . "</b></td>";
                            echo "<td>" . substr($row['popis_zavady'], 0, 50) . "...</td>"; // Zobrazí se jen kousek textu
echo "<td><span class='label " . $status_color . "'>" . $status_text . "</span></td>";
                            echo "<td>" . ($row['cena'] ? $row['cena'] . " Kč" : "-") . "</td>";
                            echo "<td>" . date("d.m.Y H:i", strtotime($row['datum_prijeti'])) . "</td>";
                            echo "<td>";
                                echo "<a href='update_ticket.php?id=". $row['id'] ."' class='btn btn-primary btn-xs'>Řešit</a>";
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                mysqli_free_result($result);
            } else{
                echo '<div class="alert alert-info">Zatím žádné zakázky. Jděte do Zákazníků a založte novou opravu.</div>';
            }
        } else{
            echo "Chyba DB: " . mysqli_error($link);
        }
        mysqli_close($link);
        ?>
    </div>
</body>
</html>