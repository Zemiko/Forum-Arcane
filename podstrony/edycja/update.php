<?php
        session_start();
        require('../../conect.php');
        $id = $_SESSION['id_a'];
        $query = "select * from users inner join articles on articles.id_user=users.id_user";
        $result =mysqli_query($connection, $query);
        if($result){
        $result = mysqli_query($connection, $query);
                    if($result){
                     $id_a = $_SESSION['id_a'];
                     $tytuł = $_POST['title'];
                     $data = date("Y-m-d H:i:s");
                    $tresc = $_POST['tresc'];
                    $query = "update articles set title='$tytuł' , article='$tresc' , create_date='$data' where id_a=$id";
                    $result = mysqli_query($connection, $query);
                    if($result)
                      {
                    
                        header("Location:../../index.php");
                     } }
                 }
  ?>