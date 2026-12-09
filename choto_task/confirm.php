<?php

session_start();
if(!isset($_SESSION["nameS"])){
    header("Location: register.php");
    exit();
}

?>

<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>

    <h3>Confirmed</h3>
    <p> <?php echo htmlspecialchars($_SESSION["name"]) ?>  </p><br><br>
    <p> <?php echo htmlspecialchars($_SESSION["email"]) ?>  </p><br><br>
    <p> <?php echo htmlspecialchars($_SESSION["remember"]) ?>  </p><br><br>

</body>
</html>
