<?php
 if(isset($_POST['tekst']))
 {
    
     if(!empty($_POST['tekst']))
    {
        session_start();
        require('../../conect.php');
            $t = $_POST['title'];
            $a = $_POST['tekst'];
            $date = date("Y-m-d H:i:s");
            
          
            $id=$_SESSION['id'];
            $i = $id['id_user'] ;
            $query = "select * from articles where article='$a' and title='$t'";
           $result = mysqli_query($connection, $query);
            if(mysqli_num_rows($result)!=0)
            {
                
                header("Location:article.php?status=1");
            }

            else
           {
                
               $query = "insert into articles values('', '$t', '$a ', '$date', '$i')";
               $result = mysqli_query($connection, $query);
                
               if($result)
               {
               
                header("Location:../../index.php");
                
                }
            
            }




    }
    else{
       
     
    }
 }






?>