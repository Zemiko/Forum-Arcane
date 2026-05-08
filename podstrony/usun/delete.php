<?php

    session_start();
     require('../../conect.php');
     if($_SESSION['admin']==1)
     {
               
        $id_a = $_GET['status'];
        $query = "delete from articles where id_a=$id_a";
        $result = mysqli_query($connection, $query);
        if($result)
        {
            header("Location:../../index.php"); 
        }
    }
   
    $query = "select * from articles inner join users on articles.id_user=users.id_user";
    $result = mysqli_query($connection, $query);
    if($result)
    {   
     
        $id=$_SESSION['id'];
        $i = $id['id_user'] ;
        
       
        $query="select * from articles inner join users on articles.id_user=users.id_user where users.login='admin' or articles.id_user='$i'";
        $result = mysqli_query($connection, $query);
        if($result)
        {
           while($row = mysqli_fetch_assoc($result))
           {
                        $art = $row['id_a'];
                        $id_a = $_GET['status'];
                        if($art=$id_a)
                        {
                         
                             $query = "delete from articles where id_a=$id_a";
                            $result = mysqli_query($connection, $query);
                            if($result)
                            {
                                header("Location:../../index.php"); 
                            }
                            
                        }
              }
        }
    }
    
?>