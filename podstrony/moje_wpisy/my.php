<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="my.css">
</head>
<body>
 <div id="main"> 
     <div id="menu">  
        <a href="../../index.php"><div class="menu1">Strona główna</div></a>
        <a href="../artykuły/article.php"><div class="menu1">Dodaj artykuł</div></a>
        </div>
<div id="tlo">
<?php
session_start();
 require('../../conect.php');
                    $autor =$_SESSION['autor'];
                    $query = "SELECT * FROM `articles` inner join users on articles.id_user=users.id_user where articles.id_user=$autor";
                    $result = mysqli_query($connection, $query);
                    if($result)
                    {   
                        while($row = mysqli_fetch_assoc($result))
                        {
                            $autor = $row['id_user'];
                            $tytuł = $row['title'];
                            $_SESSION['title'] = $tytuł;
                            $data = $row['create_date'];
                            $name = $row['name'];
                            $tresc = $row['article']; 
                            $_SESSION['tresc'] = $tresc;
                            
                            
                            $id_a = $row['id_a'];
                            $_SESSION['id_a'] = $id_a;
                            echo '<div id="center">';
                                echo '<div id="post">';
                                    echo '<div id="gora">';
                                        echo '<div id="tytul">'.$tytuł.'</div>';
                                        echo '<div id="data">'.$data.'</div>';
                                        echo '<div id="nick">'.$name.'</div>';
                                        
                                            if($_SESSION['autor']==$autor || $_SESSION['admin']==1)
                                            {
                                                echo '<div id="ikona">';
                                                echo "<a href=podstrony/edycja/edit.php?status=$id_a ><img src=../../zdjecia/edycja.png> </a>";
                                                echo "<a href=podstrony/usun/delete.php?status=$id_a ><img src=../../zdjecia/usun.jpg  c></a>";
                                                 echo '</div>';
                                            }
                                   
                                        
                                    echo '</div>';
                                    echo '<div id="srodek">'.$tresc.'</div>';
                                echo '</div>';
                            echo'</div><br>';
                         }
                       
                    }   
?>
</div>
                </div>
</body>
</html>