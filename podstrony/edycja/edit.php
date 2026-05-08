<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
    <script>tinymce.init({ selector:'textarea' });</script>
    <link rel="stylesheet" href="edityle.css">
</head>
<body>
    
<div id="pozycja">
    <h1>EDYTOWANIE POSTA</h1>
<?php

session_start();
require('../../conect.php');

$id_a = $_GET['status'];
$_SESSION['id_a'] = $id_a;
$query="select * from articles inner join users on articles.id_user=users.id_user where id_a=$id_a";
$result = mysqli_query($connection, $query);
if($result){

    $row = mysqli_fetch_assoc($result);
        
    $tytuł = $row['title'];
    $tresc = $row['article'];
        
        
    
        
        
       
        echo "<form action=update.php method=post>";
        echo "<input type='tekst' name='title' value= '$tytuł'>";
        echo "<textarea name='tresc' value=$tresc" ;
        echo "</textarea>";
        echo  "<input type=submit value=Zmień class='click'>";
        echo "</form>";
    
}    

?>
<h3><a href="../../index.php">Powrót</a></h3>
</div>
</body>
</html>


