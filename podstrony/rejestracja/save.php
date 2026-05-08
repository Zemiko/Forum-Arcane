<?php
 if(isset($_POST['name']))
{
     if(!empty($_POST['name'])&&!empty($_POST['login']&&!empty($_POST['password'])))
    {
         if($_POST['password']==$_POST['secpass'])
        {
            session_start();
            require('../../conect.php');
            $n = $_POST['name'];
            $l = $_POST['login'];
            $p = $_POST['password'];
            $l = mysqli_real_escape_string($connection, $l);
            $p = hash('sha256', $p);
            $query = "select * from users where login='$l'";
            $result = mysqli_query($connection, $query);
             if(mysqli_num_rows($result)!=0)
            {

                header("Location:register.php?status=2");

            }
       
             else
            {
                
             $query = "insert into users values('', '$n', '$l', '$p')";
             $result = mysqli_query($connection, $query);
             if($result)
                {
                    $query = "select * from users where login='$l' and password='$p'";
                    $result = mysqli_query($connection, $query);
                    if($result  && mysqli_num_rows($result)==1)
                    { 
                    $row = mysqli_fetch_assoc($result);
                    $_SESSION['id']=$row;
                    $id = $_SESSION['id'];
                    $i = $id['id_user'] ;
                    $query = "select * from users where id_user=$i";
                    $result =mysqli_query($connection, $query);
                        if($result)
                        {
                            $_SESSION['autor']=$i;
                            $_SESSION['seria']= 1;
                            header("Location:../../index.php");                  
                        }
                
                     }
            }   }
        }  
        else 
        header("Location:register.php?status=3");   
    }
    else
    header("Location:register.php?status=1");   
}
?>