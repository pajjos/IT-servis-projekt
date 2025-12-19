<?php
// admin/delete_customer.php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: ../login.php"); exit;
}

require_once "../config.php";

// Pokud uživatel potvrdil smazání
if(isset($_POST["id"]) && !empty($_POST["id"])){
    
    $sql = "DELETE FROM zakaznici WHERE id = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        $param_id = trim($_POST["id"]);
        
        if(mysqli_stmt_execute($stmt)){
            // Smazáno, vracíme se na seznam
            header("location: customers.php");
            exit();
        } else{
            echo "Oops! Něco se pokazilo.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);

} else{
    // Pokud chybí ID v URL
    if(empty(trim($_GET["id"]))){
        header("location: customers.php"); exit();
    }
}
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Smazat zákazníka</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style>.wrapper{ width: 500px; margin: 0 auto; margin-top: 50px; }</style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="page-header">
                        <h1>Smazat záznam</h1>
                    </div>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="alert alert-danger">
                            <input type="hidden" name="id" value="<?php echo trim($_GET["id"]); ?>"/>
                            <p>Opravdu chcete smazat tohoto zákazníka?</p>
                            <p><strong>Pozor:</strong> Smazáním zákazníka se smažou i všechny jeho servisní zakázky!</p>
                            <br>
                            <p>
                                <input type="submit" value="Ano, smazat" class="btn btn-danger">
                                <a href="customers.php" class="btn btn-default">Ne, zrušit</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>