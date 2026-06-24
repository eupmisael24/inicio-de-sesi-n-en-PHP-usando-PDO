<?php

session_start(); 

if( isset($_SESSION['user_id'])){
    header("Location: /");
}

require 'database.php'; 

$message = ''; 

if(!empty($_POST['email'])&& !empty($_POST['password'])):

    //Enter the new user in the database 

    $sql = "INSERT INTO users (email, password) VALUES (:email, :password)"; 
    $stmt = $conn->prepare($sql); 

    $stmt->bindValue(':email', $_POST['email']); 
    $stmt->bindValue(':password', password_hash($_POST['password'], PASSWORD_BCRYPT));

    if( $stmt->execute() ):
        $message = 'Nuevo usuario creado con éxito';
    else:
        $message = 'Disculpe, debe de haber ocurrido un problema al crear la cuenta';
    endif;

endif;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Regístrese a continuación</title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link href='http://fonts.googleapis.com/css?family=Comfortaa' rel='stylesheet' type='text/css'>
</head>
<body>

    <div class="header">
        <a href="/">App: NetFaceBloc</a>
    </div>

    <?php if(!empty($message)): ?>
        <p><?= $message ?></p>
    <?php endif; ?>

    <h1>Registro</h1>
    <span>or <a href="login.php">Iniciar sesión</a></span>

    <form action="register.php" method="POST">

        <input type="text" placeholder="Ingrese su email" name="email">
        <input type="password" placeholder="Ingrese password" name="password">
        <input type="password" placeholder="Confirme password" name="confirm_password">
        <input type="submit">

    </form>

</body>
</html>