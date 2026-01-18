<?php

session_start();

$_SESSION['csrf'] = bin2hex(random_bytes(10));
$csrf = $_SESSION['csrf'];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="validation.php" method="post">
        <input type="hidden" name="csrf" value="<?php echo $csrf;?>">
        <input type="password" name="pass" >
        <button type="submit">login</button>
    </form>
</body>
</html>