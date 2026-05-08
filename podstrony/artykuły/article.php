<!DOCTYPE html>
<html>
<head>
  <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
  <script>tinymce.init({ selector:'textarea' });</script>
  <link rel="stylesheet" href="tlo.css">
</head>
<body>
    <div id="tlo">
        <div id="pozycja">
            <h1>DODAWANIE ARTYKUŁU</h1>
    <form method="post" action="add.php">
    <h2>Tytuł wpisu<input type="tekst" size="20"name="title" id="litera"></h2>
    <label><textarea cols="30" rows="10" name="tekst"></textarea></label>
    
    <input type="submit" value="Dodaj wpis" class="click">
</form>
<h3><a href="../../index.php">Powrót</a></h3>
</div>
</div>

<?php
session_start();
if($_SESSION['autor']==0)
{
    header("Location:../logowanie/login.php");
}
 if(isset($_GET['status']))
 {

    if($_GET['status']==1)
    {
        ?>
        <script>
    //alert( " źle uzupełnione lub taki sam artykuł już jest na stronie");
    </script>
    <?php
    }
}

?>

</body>
</html>