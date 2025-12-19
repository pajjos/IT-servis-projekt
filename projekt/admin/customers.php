<?php
// admin/customers.php
session_start();

// 1. Ochrana: Pokud není přihlášen
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php");
    exit;
}

// 2. Připojení k DB
require_once "../config.php";
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Zákazníci</title>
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

    <div class="container">
        <div class="page-header clearfix">
            <h2 class="pull-left">Seznam zákazníků</h2>
            <a href="create_customer.php" class="btn btn-success pull-right">+ Přidat zákazníka</a>
        </div>

        <?php
        // 3. Načtení dat z databáze
        $sql = "SELECT * FROM zakaznici ORDER BY id DESC";
        
        if($result = mysqli_query($link, $sql)){
            if(mysqli_num_rows($result) > 0){
                echo '<table class="table table-bordered table-striped">';
                    echo "<thead>";
                        echo "<tr>";
                            echo "<th>ID</th>";
                            echo "<th>Jméno a Příjmení</th>";
                            echo "<th>Telefon</th>";
                            echo "<th>Město</th>";
                            echo "<th>E-mail</th>";
                            echo "<th>Akce</th>";
                        echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
while($row = mysqli_fetch_array($result)){
                        echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['jmeno'] . " " . $row['prijmeni'] . "</td>";
                            echo "<td>" . $row['telefon'] . "</td>";
                            echo "<td>" . $row['mesto'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>";
                                echo "<a href='update_customer.php?id=". $row['id'] ."' class='btn btn-primary btn-xs'>Upravit</a> ";
                                
                                echo "<a href='delete_customer.php?id=". $row['id'] ."' class='btn btn-danger btn-xs'>Smazat</a> ";
                                
                                echo "<a href='create_ticket.php?zakaznik_id=". $row['id'] ."' class='btn btn-warning btn-xs'>+ Nová oprava</a>";
                            echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                echo "</table>";
                mysqli_free_result($result);
            } else{
                echo '<div class="alert alert-warning">Zatím nebyli přidáni žádní zákazníci.</div>';
            }
        } else{
            echo "Chyba databáze: " . mysqli_error($link);
        }
        mysqli_close($link);
        ?>
    </div>
</body>
</html>