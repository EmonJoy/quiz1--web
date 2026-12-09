<?php
session_start();
function clean($data){
    $data= trim($data);
    $data=stripslashes($data);
    return $data;

}

$name = $email =$remember = "";
$nameErr = $mailErr = $rememberErr = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = clean($_POST["name"] ?? "");
    $email = clean($_POST["email"] ?? "");
    $remember = clean($_POST["remember"] ?? "");

    if($name ==""){
        $nameErr = "Name must not be empty";
    }elseif(!preg_match("/^[a-zA-Z-' ]*$/", $name)){
        $nameErr="only letter and space allowed";
    }

    if($email==""){
        $mailErr = "email must not be empty";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $mailErr="Invalid format";
    }

    if($remember == ""){
        $rememberErr= "must be ticked!";

    }

    if(!$nameErr && !$mailErr && !$rememberErr)
    {
        $_SESSION["name"] = $name;
        $_SESSION["mail"] = $email;
        $_SESSION["remember"] = $remember;

        // 7days cookie

        if(isset($_POST["remember"]))
        {
            setcookie("remember",$remember, time()+ (86400*7), "/");
        }else{
            setcookie("remember", "", time()-3600, "/");
        }
        header("Location: confirm.php");
        exit;
    }

}

?>

<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Name: <input type="text" name="name">
    <span class="error"><?php echo $nameErr ?></span>
    <br><br>
    email: <input type="text" name="email">
    <span class="error"><?php echo $mailErr ?>
    <br><br>

    <select name="workshop" >
        <option>Web development</option>
        <option>AI</option>
        <option>Cyber security</option>
    </select><br><br>

    Save my work: <input type="checkbox" name="remember" <?php if (isset($_COOKIE["remember"])) echo "checked"; ?>>
    <span class="error"> <?php echo $rememberErr ?>
    <br><br>

    <button type="submit">Submit</button>

    </form>
</body>
</html>
