<?php
session_start();

if (empty($_SESSION)) {
    
    print "<script>location.href='../login/index.php';</script>";
} else {
    
    print "<script>location.href='../projetophp/index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-rbsA2VBKQhgwzxH7pPCaAqO46MgnOM8OzW1RWuH61DGLwZJEdK2Kadq2F9CUGG65" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand">Sistema X</a>
            <?php
                
                if (isset($_SESSION["nome"])) {
                    print "Olá, " . $_SESSION["nome"];
                    print "<a href='../login/logout.php' class='btn btn-danger'>Sair</a>";
                }
            ?>
        </div>
    </nav>
</body>
</html>