<?php

require "db.php";

function clean($data){
    return trim($data);
}

$name = $email = $phone = $dept = "";
$pass = $cpass = "";

$nameErr = $emailErr = $phoneErr = $deptErr = $passErr = $cpassErr = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = clean($_POST["name"] ?? "");
    $email = clean($_POST["email"] ?? "");
    $phone = clean($_POST["phone"] ?? "");
    $dept = $_POST["dept"] ?? "";
    $pass = $_POST["password"] ?? "";
    $cpass = $_POST["cpassword"] ?? "";

    if($name == ""){
        $nameErr = "Name must not be blank";
    }elseif(!preg_match("/^[a-zA-Z ]+$/", $name)){
        $nameErr = "Must be A to Z chars";
    }

    if($email == ""){
        $emailErr = "Email must needed";
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $emailErr = "Invalid email format";
    }

    if($phone == ""){
        $phoneErr = "Phone number must needed";
    }

    if($dept == ""){
        $deptErr = "Dept is not selected";
    }

    if($pass == ""){
        $passErr = "Pass needed";
    }

    if($cpass == ""){
        $cpassErr = "Confirm password needed";
    }elseif($pass != $cpass){
        $cpassErr = "Password does not match";
    }

    if($nameErr == "" && $emailErr == "" && $phoneErr == "" &&
       $deptErr == "" && $passErr == "" && $cpassErr == ""){

        $sql_for_email = "SELECT * FROM students WHERE email='$email'";
        $result = mysqli_query($conn, $sql_for_email);

        if(mysqli_num_rows($result) > 0){

            $emailErr = "Email already registered!";

        }else{

            $sql = "INSERT INTO students (name, email, phone, dept, password)
                    VALUES ('$name', '$email', '$phone', '$dept', '$pass')";

            $sql_runner = mysqli_query($conn, $sql);

            if($sql_runner){
                header("Location: students.php?added=1");
                exit;
            }else{
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        .err { color: red; font-size: 14px; }
    </style>
</head>
<body>

<h2>Student Registration</h2>
<a href="students.php">View All Students</a><br><br>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Name:<br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    <span class="err"><?php echo $nameErr; ?></span><br><br>

    Email:<br>
    <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <span class="err"><?php echo $emailErr; ?></span><br><br>

    Phone:<br>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
    <span class="err"><?php echo $phoneErr; ?></span><br><br>

    Department:<br>
    <select name="dept">
        <option value="">-- Select --</option>
        <option value="CSE" <?php if ($dept == "CSE") echo "selected"; ?>>CSE</option>
        <option value="EEE" <?php if ($dept == "EEE") echo "selected"; ?>>EEE</option>
        <option value="BBA" <?php if ($dept == "BBA") echo "selected"; ?>>BBA</option>
    </select>
    <span class="err"><?php echo $deptErr; ?></span><br><br>

    Password:<br>
    <input type="password" name="password">
    <span class="err"><?php echo $passErr; ?></span><br><br>

    Confirm Password:<br>
    <input type="password" name="cpassword">
    <span class="err"><?php echo $cpassErr; ?></span><br><br>

    <input type="submit" value="Register">
</form>

</body>
</html>
