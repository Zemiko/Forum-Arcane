<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../logowanie/stylki.css">
</head>
<body>
    <div id="tlo">
        <div id="login">
            <h1>REJESTRACJA</h1>
            
            <form method="post" action="save.php">
            <h2>Nazwa użytkownika: <input type="tekst" name="name" id="lewo"><br>
            <h2>Login: <input type="tekst" name="login" class="margin"><br>
            <h2>Hasło: <input type="password" name="password"class="margin"><br>
            <h2>Powtórz hasło: <input type="password" name="secpass"><br>
            <div id="content">
            <div id="log">
                <input type="submit" value="Rejestracja" class="click">
            </div>
            </form>

            <div id="reg">
                <form method="post" action="../logowanie/login.php">
                    <input type="submit" value="Mam konto" class="click">
                </form>
            </div>
            </div>
            <h3><a href="../../index.php">Powrót</a></h3>
        </div>
    </div>
<?php
 if(isset($_GET['status']))
 {
    
     if($_GET['status']==1){
    echo "Uzupełnij poprawnie wszystkie dane";

     }
     if($_GET['status']==2) echo "Ten login już istnieje";
     if($_GET['status']==3) echo "Hasła nie są takie same";  
 }
?>


</body>
</html>