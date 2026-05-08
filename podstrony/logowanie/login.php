<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stylki.css">
</head>
<body>
    <div id=tlo>
        <div id="login">
            <h1>LOGOWANIE</h1>
            <form method="post" action="check.php">
                <h2>Login: <input type="text" name="login"><br><br></h2>
                <h2>Hasło: <input type="password" name="password" ><br><br></h2>
                <div id="content">
                <div id="log">
                <input type="submit" value="Logowanie" class="click"> 
                </div>  
                    <?php
                        if(isset($_GET['status']))
                            {
           
                                 if($_GET['status']==1)
                                 {
                                     echo "<br>Podałeś nieprawidłowy login lub hasło";
                                 }
                            }
                    ?>
            </form>
                
                        <div id="reg">
            <form method="post" action="../rejestracja/register.php">
            <input type="submit" value="Rejestracja" class="click">
            </form>
                        </div>
                        </div>
            <h3><a href="../../index.php">Powrót</a></h3>
        </div>
    </div>
</body>
</html>