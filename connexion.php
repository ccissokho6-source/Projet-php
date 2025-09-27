<?php

session_start ();

if(isset($_SESSION['afficher'])&&$_SESSION['afficher']===true){
    header("location:afficher.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username==="coumbis" && $password==="1234"){
        $_SESSION['admin']=true;
        header("location:afficher.php");
    }else{
        $error="idenfiants incorrects";
    }
}


?>










<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="connexion.css">
</head>
<body>



    <body>
    <div class="login-box">
        <h2>Connexion Admin</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Connexion</button>

            <a href="inscription.php" style="text-decoration: none;">S'inscrire</a>
         
        </form>
      
    </div>
    
</body>
</html>