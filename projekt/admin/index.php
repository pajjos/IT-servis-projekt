<?php
// projekt/admin/index.php
session_start();

// HLÍDAČ: Pokud není uživatel přihlášen, pošle se na login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Administrace</title>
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
        <div class="jumbotron">
            <h1>Vítejte v administraci!</h1>
            <p>Zde budete spravovat zákazníky a zakázky.</p>
            <p>
                <a href="customers.php" class="btn btn-primary btn-lg">Správa zákazníků</a>
                <a href="servis.php" class="btn btn-success btn-lg">Servisní zakázky</a>
            </p>
        </div>
    </div>
</body>
</html>