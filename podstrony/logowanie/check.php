<?php

if(isset($_POST['login']))
    {    session_start();
    
        require('../../conect.php');
        
        $l = $_POST['login'];
        $p = $_POST['password'];
        $p = hash('sha256', $p);
        $l = mysqli_real_escape_string($connection, $l);
        
        $query = "select * from users where login='$l' and password='$p'";
        $result = mysqli_query($connection, $query);
         
    
        if($result  && mysqli_num_rows($result)==1)
        { 
          
            
            $row = mysqli_fetch_assoc($result);
            $_SESSION['id']=$row;
            $id = $_SESSION['id'];
            $i = $id['id_user'] ;
            if($l=="admin")
            {
                $_SESSION['admin'] = 1;
                header("Location:../../index.php");
            }
            $query = "select * from users where id_user=$i";
            $result =mysqli_query($connection, $query);
                if($result)
                {
                    
                   
                        $_SESSION['autor']=$i;
                        $_SESSION['seria']= 1;        
                        header("Location:../../index.php");
                    
                }

        }
        else{
            
        header("Location:login.php?status=1");
        }
    }
?>