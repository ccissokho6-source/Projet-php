<?php
require "connect.php";

    session_start();
    if(!isset($_SESSION['admin'])||$_SESSION['admin']!==true){
        header("location:connexion.php");
        exit;
    };

   echo"<h1>Gestion des produits</h1>";
 

 $result=mysqli_query($con,"select*from gestion_produit ORDER BY date_ajout ASC");
 ?>
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="afficher.css">
</head>
<body>
   
    <a href="admin.php">ajouter un produits</a>
    <a href="logout.php" style="float:right;">Deconnexion</a>
</body>
</html>
<?php
 if($result&&mysqli_num_rows($result)>0){

 echo"<table border=1,cellpadding=50>
    <tr>
        <th>id</th>
        <th>image</th>
        <th>titre</th>
        <th>Description</th>
        <th>prix</th>
        <th>categorie</th>
        <th>Date d'ajout</th>s
        <th>supprimer</th>
        <th>modifier</th>
    </tr>";

 while($row=mysqli_fetch_assoc($result)){
    echo"<tr>";
    echo "<td>".$row['id'] ."</td>";
    echo  "<td><img src='./image".$row['image']."' width='120px''></td>";
    echo "<td>".$row['titre']. "</td>";
    echo "<td>".$row['text'] ."</td>";
    echo "<td> ".$row['prix'] ." </td>";
    echo "<td> categorie:".$row['categorie'] ."</td>";
    echo "<td> :".$row['date_ajout'] ."</td>";


    echo "<td>
     <a href='modifier.php?id=".$row['id']."'>modifier</a>
      </td>";
     echo "<td>
     <a  href='supprimer.php?id=".$row['id']."'onclick=\"return confirm('voulez vous vraiment supprimer ce produit ?');\">supprimer</a>
      </td>";
      echo "</tr>";
 }
  echo "</table>";
}



?>