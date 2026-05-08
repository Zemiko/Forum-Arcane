<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <div id="main">
        
        <div id="header">
        </div>
        <div id="tlo"> 
            <div id="menu">
               
            <?php
                session_start();
                if(!isset($_SESSION['seria']))
                {
                    
                    $_SESSION['seria']= 0;
                }
   
                if($_SESSION['seria']==0)
                {
                    $_SESSION['autor']=0;
                    $_SESSION['admin']=0;
            ?>      
                    <a href="index.php"><div class="menu1">Strona głowna</div></a>
                    <a href="podstrony/artykuły/article.php"><div class="menu2">Dodaj artykuł</div></a>
                    <a href="podstrony/rejestracja/register.php"><div class="menu2" > Rejestracja</div></a>
                    <a href="podstrony/logowanie/login.php"><div class="menu2">Login</div></a>
                    
                    <?php
                }
                        if($_SESSION['seria']==1)
                        {   
                    ?>

                        
                        <a href="index.php"><div class="menu1">Strona głowna</div></a>
                        <a href="podstrony/artykuły/article.php"><div class="menu2">Dodaj artykuł</div></a>
                        <a href="podstrony/moje_wpisy/my.php"><div class="menu2">Moje wpisy</div></a>
                        <a href="podstrony/wylogowanie/log_out.php"><div class="menu2">Wyloguj</div></a>
                
                    <?php
                   
           
                    }
                    ?>
   
            
        </div>
    
        
                  
                
            <?php
                require('conect.php');
                
                    
                    $query = "SELECT * FROM `articles` inner join users on articles.id_user=users.id_user";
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
                                                echo "<a href=podstrony/edycja/edit.php?status=$id_a ><img src=zdjecia/edycja.png> </a>";
                                                echo "<a href=podstrony/usun/delete.php?status=$id_a ><img src=zdjecia/usun.jpg  c></a>";
                                                 echo '</div>';
                                            }
                                   
                                        
                                    echo '</div>';
                                    echo '<div id="srodek">'.$tresc.'</div>';
                                echo '</div>';
                            echo'</div><br>';
                         }
                    }   

                    
                    $_SESSION['id_a'] = $id_a;
 
            
                
            ?>
            
        
            
            <div id="footer">
                <h2>///////////////////////////////// Zajączkowski Dominik ////////////////////////////// </h2>                                     
                
            </div>
        </div>
    </div> 
</body>
</html>