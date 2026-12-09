<?php


require "db.php";

// ekahne amra db theke shob info niye result er moddhe rakhsi
$sql = "SELECT id, name, email, phone, dept FROM students ORDER BY id DESC";

$result = mysqli_query($conn, $sql);




?>

<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<h2>Registred Student<h2>

	<?php
	    if(isset($_GET["added"])){
					echo "Student added";
					}


	?>

	<table border="1">
	    <tr>
					<th>ID</th>
					<th>Name</th>
					<th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
					</tr>
	    <?php while($row=mysqli_fetch_assoc($result)) { ?>
					<tr>

									<td> <?php echo $row["name"];?> </td>
									<td> <?php echo $row["email"];?> </td>
									<td> <?php echo $row["phone"];?> </td>
									<td> <?php echo $row["dept"];?> </td>

					</tr>
					<?php } ?>
	</table>
</body>
</html>
