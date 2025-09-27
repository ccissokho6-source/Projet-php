
<?php
require "connect.php";

$image="";

 session_start();
    if(!isset($_SESSION['admin'])||$_SESSION['admin']!==true){
        header("location:connexion.php");
        exit;
    };



if(isset($_POST['envoyer'])){
    $titre=$_POST['titre'];
    $prix=$_POST['prix'];
    $categorie=$_POST['categorie'];
    $text=$_POST['text'];

    $targetDir="./images/";
    if(!is_dir($targetDir)){
        mkdir($targetDir,0777,true);
    }
    $imagename=basename($_FILES['file']['name']);
    $targetFile=$targetDir.$imagename;
   
    $check=getimagesize($_FILES["file"]["tmp_name"]);
    if($check!==false){
        if(move_uploaded_file($_FILES["file"]["tmp_name"],$targetFile)){
            echo("image ajouter avec succes <br>");
            echo"<img src='$targetFile'width='300'>";

        }else{
            echo"erreur";
        }
    }

    $sql="insert into gestion_produit(image,titre,text,prix,categorie)
      values   ('$targetFile','$titre','$text','$prix','$categorie')";
    if(mysqli_query($con,$sql)){
        echo "produit ajouter avec succes";
    }else{
        echo "erreur sql:".mysqli_error($con);
    }

  };




 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajouter.css">
</head>
<body>




</body>
</html>