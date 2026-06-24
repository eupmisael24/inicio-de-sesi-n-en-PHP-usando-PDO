<?php

session_start();

if( isset($_SESSION['user_id']) ){
    header("Location: /");
}

require 'database.php';

if(!empty($_POST['email']) && !empty($_POST['password'])):

    $records = $conn->prepare('SELECT id,email,password FROM users WHERE email = :email');
    $records->bindParam(':email', $_POST['email']);
    $records->connect; 
    $records->execute();
    $results = $records->fetch(PDO::FETCH_ASSOC);

    $message = '';

    if(is_countable($results) > 0 && password_verify($_POST['password'], $results['password']) ){

        $_SESSION['user_id'] = $results['id'];
        header("Refresh:0; url=bienvenido.php");
        //header("Location: /");

    } else {
        $message = 'Disculpe, estos credenciales no son correctos';
    }

endif;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inicie sesión a continuación</title>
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

    <h1>Inicie sesión</h1>
    <span>or <a href="register.php">Regístrese aquí</a></span>

    <form action="login.php" method="POST">

        <input type="text" placeholder="Ingrese su email" name="email">
        <input type="password" placeholder="Y password" name="password">

        <input type="submit">

    </form>

</body>
</html>