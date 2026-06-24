<?php 

session_start(); 

require 'database.php'; 

if( isset($_SESSION['user_id'])){

    $records = $conn->prepare('SELECT id,email,password FROM users WHERE id = :id');
    $records->bindParam(':id', $_SESSION['user_id']); 
    $records->execute(); 
    $results = $records->fetch(PDO::FETCH_ASSOC); 

    $user = NULL; 

    IF( count($results) > 0){
        $user = $results; 
    }

}

?> 

<!DOCTYPE html> 
<html> 
<head> 
    <title>Bienvenido a este sitio web</title> 
    <link rel="stylesheet" type= "text/css" href="assets/css/style.css"> 
    <link href='http://fonts.googleapis.com/css?family=Comfortaa' rel='stylesheet' type='text/css'>
</head>
<body> 

    <div class="header"> 
        <a href="/">App: NetFaceBloc</a>
</div> 

<?php if( !empty($user)): ?> 

    <br />Bienvenida<?= $user['email']; ?> 
    <br /><br />¡Has iniciado sesión exitosamente!
    <br /><br /> 
    <a href="logout.php">Salir?</a> 

    <?php else: ?> 

        <h1>Por favor inicie sesión o registrese</h1> 
        <a href="login.php">Iniciar sesión</a> or 
        <a href="register.php">Registro</a> 

        <?php endif; ?>

    </body> 
    </html>