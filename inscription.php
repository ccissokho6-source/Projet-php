<?php

session_start ();

if(isset($_SESSION['admin'])&&$_SESSION['admin']===true){
    header("location:administrateur.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username==="coumbis" && $password==="1234"){
        $_SESSION['admin']=true;
        header("location:administrateur.php");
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
        <h2>Inscription</h2>
         <form action="">
                <div class="champs">
                    <label for="">Prenom</label>
                    <input type="name" placeholder="">
                </div>
                <div class="champs">
                    <label for="">Nom</label>
                    <input type="name" placeholder="">
                </div>
                <div class="champs">
                    <label for="">Adresse mail</label>
                    <input type="email" placeholder="exemple@gp.com">
                </div>
                <div class="champs">
                    <label for="">Mot de passe</label>
                    <input type="password" placeholder="************">

                    
                </div>

                <button class="btn">se connecter</button>

            </form>
      
    </div>
    
</body>
</html>