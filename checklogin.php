<?php
session_start();
?>

<?php
include 'conex.php';

$username = $_POST['username'];
$password = $_POST['password'];
 
$sql = "SELECT * FROM associates WHERE a_number = '$username' and a_status = '1' and shift <> 'External'";

$result = $conn->query($sql);
//$site= "LIDC";

if ($result->num_rows > 0) 
	{
		$row = $result->fetch_array(MYSQLI_ASSOC);
	
		if ($password==$row['a_password']) 
		{ 
			
				$_SESSION['logged'] = true;
				$_SESSION['usernamezz'] = $username;
				$_SESSION['started'] = time();
				$_SESSION['expired'] = $_SESSION['started'] + (5 * 60);
				
				//grabar ultima fecha de inicio de sesion.
				$date=date("Y-m-d H:i:s");
				$sql = "UPDATE associates SET a_lastlogin='$date' WHERE a_number = '$username' or a_email = '$username' ";
				if ($conn->query($sql) === TRUE) 
				{
					//echo "Record updated successfully";
				} 
				else 
				{
					//echo "Error updating record: " . $conn->error;
				}
				//FIN -> grabar ultima fecha de inicio de sesion.	
				echo 1;
				//header('Location: app/index.php'); 
				
		} 
		else 
		{ 
			echo 0; 
		}
	}
	else
	{
		echo -1;
	}
		
 mysqli_close($conn); 
 ?>