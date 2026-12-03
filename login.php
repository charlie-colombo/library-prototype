<?php
session_start();
if(isset($_SESSION['user']))
{
	 header('Location: account.php');
}
?>




<!DOCTYPE html>
<html>
<body>

<h2>Login form</h2>

<form  method="GET">
  <label >Username:</label><br>
  <input type="text"  name="username" ><br>
  <label >Password:</label><br>
  <input type="password"  name="password" ><br><br>
 
  <input type="submit" value="Submit">
</form> 

</body>
</html>

<?php

//echo "I was called by the action property of the tag form|";
if(isset($_GET['username']))
{
$username = $_GET['username'];
$password = $_GET['password'];

//echo "$username <br> $password";

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "myapp";

// Create connection
$conn = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}


$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

// Process the result set
if (mysqli_num_rows($result) > 0) {
  // Output data of each row
  while($row = mysqli_fetch_assoc($result)) {
	  if($row["username"]==$username && $row["password"]==$password)
	  {
		$_SESSION['user'] = $username;
		$_SESSION['type'] = $row["type"];
		header('Location: account.php');  
	  }
   // echo "username: " . $row["username"]. " pass: " . $row["password"]. " " . $row["name"]. "<br>";
  }
} else {
  
}

/*
if($username == "user1" && $password=="1234")
{
	$_SESSION['user'] = $username;
	header('Location: account.php');
}
else
{
  echo "<h2> Wrong credentials </h2>";
}*/
}
?>