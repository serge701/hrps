<?php 
include 'head.php'; 
include '../conex.php';

//Approved vacations OFFICE
$result7 = mysqli_query($conn,"SELECT sum(total) AS x FROM vacations WHERE associate = ".$user." and type in ('Vacation', 'Half Office Vacation Day') and status='Approved' ");
while($row = mysqli_fetch_array($result7)) {
	$av=$row['x'];
	}

$result9 = mysqli_query($conn,"SELECT sum(total) AS y FROM vacations WHERE associate = ".$user." and type = 'Sick' and status='Approved' ");
while($row = mysqli_fetch_array($result9)) {
	$as=$row['y'];
	}

$result10 = mysqli_query($conn,"SELECT sum(total) AS z FROM vacations WHERE associate = ".$user." and type in ('Personal', 'Half Office Personal Day') and status='Approved' ");
while($row = mysqli_fetch_array($result10)) {
	$ap=$row['z'];
	}
	
//ohdays
$result1oh = mysqli_query($conn,"SELECT sum(total) AS zoh FROM vacations WHERE associate = ".$user." and type = 'Office Holiday' and status='Approved' ");
while($row = mysqli_fetch_array($result1oh)) {
	$oh=$row['zoh'];
	}
//	ohdays	
	
//Approved vacations OFFICE
$result777 = mysqli_query($conn,"SELECT sum(total) AS xx FROM vacations WHERE associate = ".$user." and type in ('Half Dock Vacation Day','Dock Vacation') and status='Approved' ");
while($row = mysqli_fetch_array($result777)) {
	$avd=$row['xx'];
	}

$result888 = mysqli_query($conn,"SELECT sum(total) AS yy FROM vacations WHERE associate = ".$user." and type = 'Dock Holiday' and status='Approved' ");
while($row = mysqli_fetch_array($result888)) {
	$asd=$row['yy'];
	}

$result999 = mysqli_query($conn,"SELECT sum(total) AS zz FROM vacations WHERE associate = ".$user." and type in ('Half Dock Personal Day','Dock Personal') and status='Approved' ");
while($row = mysqli_fetch_array($result999)) {
	$apd=$row['zz'];
	}
//office	
$avdays=$vdays-$av;
$asdays=$sdays-$as;
$apdays=$pdays-$ap;
$ohdayz=$ohdays-$oh;
//dock	
$avdaysd=$vdaysd-$avd;
$asdaysd=$sdaysd-$asd;
$apdaysd=$pdaysd-$apd;


//VACATION DAY REQUEST
if(isset($_POST['vacation'])){
$from=$_POST['from'];
$tt=strtotime($from);
$to=$_POST['to'];
			$startz = strtotime($from);
			$endz = strtotime($to);
			$days_between = ceil(abs($endz - $startz) / 86400)+1;
			$count1 = 0;
			while(date('Y-m-d', $startz) < date('Y-m-d', $endz)){
			  $count1 += date('N', $startz) < 6 ? 1 : 0;
			  $startz = strtotime("+1 day", $startz);
			}
			$countz1=$count1+1;
$date=date('Y-m-d H:i:s');
$pay="Normal";
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$from' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if($countz1<=$avdays){

$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, toz, creation_date) VALUES ('$pay', 'Vacation', '$user', '$from', '$tt', '$to', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Vacation Day(s) Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Vacation' Day(s) Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Vacation' request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Vacations</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
From: <font color='cyan'>".$from. "</font> - To: <font color='cyan'>".$to."</font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.' ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);

	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Vacation period request sent to approval process!",
				showConfirmButton: false,
				timer: 3000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "warning",
				title: "You only have '.$avdays.' vacation days available, you cannot request more days than that, please try again...",
				showConfirmButton: false,
				timer: 5000
				})
				</script>';	
	}
	//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}
}
if(isset($_POST['dockvacation'])){
$from=$_POST['from'];
$tt=strtotime($from);
$to=$_POST['to'];
			$startz = strtotime($from);
			$endz = strtotime($to);
			$days_between = ceil(abs($endz - $startz) / 86400)+1;
			$count1 = 0;
			while(date('Y-m-d', $startz) < date('Y-m-d', $endz)){
			  $count1 += date('N', $startz) < 6 ? 1 : 0;
			  $startz = strtotime("+1 day", $startz);
			}
			$countz1=$count1+1;
$date=date('Y-m-d H:i:s');
$pay="Normal";
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$from' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if($countz1<=$avdaysd){

$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, toz, creation_date) VALUES ('$pay', 'Dock Vacation', '$user', '$from', '$tt', '$to', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Dock Vacation Day(s) Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Dock Vacation' Day(s) Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Dock Vacation' request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Dock Vacations</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
From: <font color='cyan'>".$from. "</font> - To: <font color='cyan'>".$to."</font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);

	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Dock Vacation period request sent to approval process!",
				showConfirmButton: false,
				timer: 3000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "warning",
				title: "You only have '.$avdaysd.' dock vacation days available, you cannot request more days than that, please try again...",
				showConfirmButton: false,
				timer: 5000
				})
				</script>';	
	}
	//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}
}
//PERSONAL DAY REQUEST
if(isset($_POST['personal'])){
$from=$_POST['from'];
$tt=strtotime($from);
$to=$_POST['to'];
			$startz = strtotime($from);
			$endz = strtotime($to);
			$days_between = ceil(abs($endz - $startz) / 86400)+1;
			$count1 = 0;
			while(date('Y-m-d', $startz) < date('Y-m-d', $endz)){
			  $count1 += date('N', $startz) < 6 ? 1 : 0;
			  $startz = strtotime("+1 day", $startz);
			}
			$countz1=$count1+1;

$date=date('Y-m-d H:i:s');
$pay="Normal";
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$from' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if($countz1<=$apdays){

$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, toz, creation_date) VALUES ('$pay', 'Personal', '$user', '$from', '$tt', '$to', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Personal Day(s) Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Personal' Day(s) Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Personal' days request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Personal</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
From: <font color='cyan'>".$from. "</font> - To: <font color='cyan'>".$to."</font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);	
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Personal days period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
		echo '<script type="text/javascript">
				Swal.fire({
					position: "center",
					type: "warning",
					title: "You only have '.$apdays.' personal days available, you cannot request more days than that, please try again...",
					showConfirmButton: false,
					timer: 5000
					})
					</script>';	
		}
	//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}	
}
//dockPersonal
if(isset($_POST['dockpersonal'])){
$from=$_POST['from'];
$tt=strtotime($from);
$to=$_POST['to'];
			$startz = strtotime($from);
			$endz = strtotime($to);
			$days_between = ceil(abs($endz - $startz) / 86400)+1;
			$count1 = 0;
			while(date('Y-m-d', $startz) < date('Y-m-d', $endz)){
			  $count1 += date('N', $startz) < 6 ? 1 : 0;
			  $startz = strtotime("+1 day", $startz);
			}
			$countz1=$count1+1;

$date=date('Y-m-d H:i:s');
$pay="Normal";
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$from' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if($countz1<=$apdaysd){

$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, toz, creation_date) VALUES ('$pay', 'Dock Personal', '$user', '$from', '$tt', '$to', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Dock Personal Day(s) Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Dock Personal' Day(s) Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Dock Personal' days request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Dock Personal</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
From: <font color='cyan'>".$from. "</font> - To: <font color='cyan'>".$to."</font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);	
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Dock Personal days period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
		echo '<script type="text/javascript">
				Swal.fire({
					position: "center",
					type: "warning",
					title: "You only have '.$apdaysd.' dock personal days available, you cannot request more days than that, please try again...",
					showConfirmButton: false,
					timer: 5000
					})
					</script>';	
		}
	//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}	
}
//SICK DAY REQUEST
if(isset($_POST['sick'])){
$from=$_POST['from'];
$tt=strtotime($from);
$to=$_POST['to'];
			$startz = strtotime($from);
			$endz = strtotime($to);
			$days_between = ceil(abs($endz - $startz) / 86400)+1;
			$count1 = 0;
			while(date('Y-m-d', $startz) < date('Y-m-d', $endz)){
			  $count1 += date('N', $startz) < 6 ? 1 : 0;
			  $startz = strtotime("+1 day", $startz);
			}
			$countz1=$count1+1;
$date=date('Y-m-d H:i:s');
$pay="Normal";
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$from' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if($countz1<=$asdays){
	
$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, toz, creation_date) VALUES ('$pay', 'Sick', '$user', '$from', '$tt', '$to', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Sick Day(s) Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Sick' Day(s) Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Sick' days request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Sick</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
From: <font color='cyan'>".$from. "</font> - To: <font color='cyan'>".$to."</font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);	
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Sick days period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
		echo '<script type="text/javascript">
				Swal.fire({
					position: "center",
					type: "warning",
					title: "You only have '.$asdays.' Sick days available, you cannot request more days than that, please try again...",
					showConfirmButton: false,
					timer: 5000
					})
					</script>';	
		}
		//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}	
}

//dock holiday
if(isset($_POST['dockholiday'])){
$from=$_POST['from'];
$tt=strtotime($from);
$to=$_POST['to'];
			$startz = strtotime($from);
			$endz = strtotime($to);
			$days_between = ceil(abs($endz - $startz) / 86400)+1;
			$count1 = 0;
			while(date('Y-m-d', $startz) < date('Y-m-d', $endz)){
			  $count1 += date('N', $startz) < 6 ? 1 : 0;
			  $startz = strtotime("+1 day", $startz);
			}
			$countz1=$count1+1;
$date=date('Y-m-d H:i:s');
$pay="Normal";
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$from' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if($countz1<=$asdaysd){
	
$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, toz, creation_date) VALUES ('$pay', 'Dock Holiday', '$user', '$from', '$tt', '$to', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Dock Holiday Day(s) Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Dock Holiday' Day(s) Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Dock Holiday' days request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Dock Holiday</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
From: <font color='cyan'>".$from. "</font> - To: <font color='cyan'>".$to."</font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);	
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Dock Holiday days period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
		echo '<script type="text/javascript">
				Swal.fire({
					position: "center",
					type: "warning",
					title: "You only have '.$asdaysd.' Dock Holiday days available, you cannot request more days than that, please try again...",
					showConfirmButton: false,
					timer: 5000
					})
					</script>';	
		}
		//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}	
}
//OFFICE holiday
if(isset($_POST['officeholiday'])){
$from=$_POST['from'];
$tt=strtotime($from);
$to=$_POST['to'];
			$startz = strtotime($from);
			$endz = strtotime($to);
			$days_between = ceil(abs($endz - $startz) / 86400)+1;
			$count1 = 0;
			while(date('Y-m-d', $startz) < date('Y-m-d', $endz)){
			  $count1 += date('N', $startz) < 6 ? 1 : 0;
			  $startz = strtotime("+1 day", $startz);
			}
			$countz1=$count1+1;
$date=date('Y-m-d H:i:s');
$pay="Normal";
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$from' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if($countz1<=$ohdayz){
	
$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, toz, creation_date) VALUES ('$pay', 'Office Holiday', '$user', '$from', '$tt', '$to', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Office Holiday(s) Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Office Holiday(s) Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Office Holiday' days request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Office Holiday</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
From: <font color='cyan'>".$from. "</font> - To: <font color='cyan'>".$to."</font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);	
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Office Holiday days period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
		echo '<script type="text/javascript">
				Swal.fire({
					position: "center",
					type: "warning",
					title: "You only have '.$ohdayz.' Office Holiday days available, you cannot request more days than that, please try again...",
					showConfirmButton: false,
					timer: 5000
					})
					</script>';	
		}
		//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}	
}

//halfdv
if(isset($_POST['halfdv'])){
$halfdate=$_POST['halfdate'];
$tt=strtotime($halfdate);
$date=date('Y-m-d H:i:s');
$pay=$_POST['payment'];
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$halfdate' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if(.5<=$avdaysd){

$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, creation_date) VALUES ('$pay', 'Half Dock Vacation Day', '$user', '$halfdate', '$tt', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Half Vacation Day Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Half Dock Vacation Day' Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Half Dock Vacation Day' day request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Half Dock Vacation Day</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
When: <font color='cyan'>".$halfdate. " </font><br>
Half: <font color='cyan'>".$pay. " </font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);	
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Half Dock Vacation day request sent to approval process!",
				showConfirmButton: false,
				timer: 3000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
			echo '<script type="text/javascript">
					Swal.fire({
						position: "center",
						type: "warning",
						title: "You only have '.$avdaysd.' Half Dock Vacation days available, you cannot request more days than that, please try again...",
						showConfirmButton: false,
						timer: 5000
						})
						</script>';	
			}
	//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}		
}

// Se agrega Half Office Vacation Days por Cynthia Salazar 5/Nov/2024:
if(isset($_POST['halfov'])){
$halfdate=$_POST['halfdate'];
$tt=strtotime($halfdate);
$date=date('Y-m-d H:i:s');
$pay=$_POST['payment'];
//If already a NON Cancelled request with same 'from', avoid sending it.
$resultNON = mysqli_query($conn,"SELECT fromz FROM vacations WHERE associate = ".$user." and fromz='$halfdate' and status <> 'Cancelled' ");
$NON=mysqli_num_rows($resultNON);
if($NON<1){
//
if(.5<=$avdays){

$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, creation_date) VALUES ('$pay', 'Half Office Vacation Day', '$user', '$halfdate', '$tt', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Half Office Vacation Day Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Half Office Vacation Day' Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Half Office Vacation Day' day request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Half Office Vacation Day</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
When: <font color='cyan'>".$halfdate. " </font><br>
Half: <font color='cyan'>".$pay. " </font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);	
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Half Office Vacation day request sent to approval process!",
				showConfirmButton: false,
				timer: 3000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
			echo '<script type="text/javascript">
					Swal.fire({
						position: "center",
						type: "warning",
						title: "You only have '.$avdaysd.' Half Office Vacation days available, you cannot request more days than that, please try again...",
						showConfirmButton: false,
						timer: 5000
						})
						</script>';	
			}
	//Si ya existen request con mismo FROM, falla aqui:
	}else{
	echo '<script type="text/javascript">
			Swal.fire({
			position: "center",
			type: "warning",
			title: "You already have a request open with the same starting day, please ask your supervisor to cancel the existing request.",
			showConfirmButton: false,
			timer: 5000
			})
			</script>';
	}		
}


if(isset($_POST['halfdp'])){
$halfdate=$_POST['halfdate'];
$tt=strtotime($halfdate);
$date=date('Y-m-d H:i:s');
$pay=$_POST['payment'];

if(.5<=$apdaysd){
	
$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, creation_date) VALUES ('$pay', 'Half Dock Personal Day', '$user', '$halfdate', '$tt', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Half Dock Personal Day Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Half Dock Personal Day' Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Half Dock Personal Day' day request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Half Dock Personal Day</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
When: <font color='cyan'>".$halfdate. " </font><br>
Half: <font color='cyan'>".$pay. " </font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);		
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Half Dock Personal Day day request sent to approval process!",
				showConfirmButton: false,
				timer: 3000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
			echo '<script type="text/javascript">
					Swal.fire({
						position: "center",
						type: "warning",
						title: "You only have '.$apdaysd.' Half Dock Personal days available, you cannot request more days than that, please try again...",
						showConfirmButton: false,
						timer: 5000
						})
						</script>';	
			}
}
//halfpd
if(isset($_POST['halfpd'])){
$halfdate=$_POST['halfdate'];
$tt=strtotime($halfdate);
$date=date('Y-m-d H:i:s');
$pay=$_POST['payment'];;

if(.5<=$apdays){
	
$sql = "INSERT INTO vacations (payment, type, associate, fromz, fromztime, creation_date) VALUES ('$pay', 'Half Office Personal Day', '$user', '$halfdate', '$tt', '$date')";

if ($conn->query($sql) === TRUE) {
//MAIL
$toz = $email;
$subject = "HRPS - Half Office Personal Day Request Sent";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - 'Half Office Personal Day' Request Sent</h1></p>
<h2><font color='#01FD01'>A 'Half Office Personal Day' day request has been sent to approval process:</font></h2>
<h3>Status: <font color='yellow'>Pending Approval</font><br>
Type: <font color='cyan'>Half Office Personal Day</font><br>
Approver: <font color='cyan'>".$approver."</font><br>
Associate: <font color='cyan'>".$user."</font> - <font color='cyan'>".$user_name."</font><br>
When: <font color='cyan'>".$halfdate. " </font><br>
Half: <font color='cyan'>".$pay. " </font></h3><br>
To approve; please login into the system in the following link: http://www.pskemwbl.com/hrps/<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: , '.$app1_email.', '.$app2_email.', ' . "\r\n";
$headers .= 'Bcc: serjav86@gmail.com, ' . "\r\n";
mail($toz,$subject,$message,$headers);		
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Half Office Personal Day day request sent to approval process!",
				showConfirmButton: false,
				timer: 3000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}
	}else{
			echo '<script type="text/javascript">
					Swal.fire({
						position: "center",
						type: "warning",
						title: "You only have '.$apdays.' Half Office Personal days available, you cannot request more days than that, please try again...",
						showConfirmButton: false,
						timer: 5000
						})
						</script>';	
			}
}


$result8 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number = '$user' ");
	while($row = mysqli_fetch_array($result8)) {
	$reports=$row['reports'];
	}
if($reports==''){
	$approver="<font color='yellow'>Not Assigned, (Please ask your HR coordinator to register your supervisor in the system).</font>";
	}else{
	$result9 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number = '$reports' ");
		while($rowz = mysqli_fetch_array($result9)) {
		$approver="<font color='#00ff00'>".$rowz['a_name']."</font>";	
		}
	}	
				
?>
<div id="modalDividerVerticalhdv" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h4 class="modal-title">Half Dock Vacation Day Request Form:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
                <p class="small text-muted">Select the date of your Half Day Off <font color="red">*</font>:</p>
                <div class="input-with-icon">
                  <input autocomplete="off" required class="form-control" name="halfdate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="dd-M-yyyy" data-date-autoclose="true" >
                  <span class="icon icon-calendar input-icon"></span>
                </div>
				<div class="form-group">
				<label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="AM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">First Half of Shift</span>
                </label>
				</div>
				<div class="form-group">
                <label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="PM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">Second Half of Shift</span>
                </label>
				</div>
				<button class="btn btn-warning" name="halfdv" type="submit">Send Half Day Request</button>
				</form>
          </div>
        </div>
      </div>
    </div>
	
<div id="modalDividerVerticalhod" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h4 class="modal-title">Half Office Vacation Day Request Form:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
                <p class="small text-muted">Select the date of your Half Day Off <font color="red">*</font>:</p>
                <div class="input-with-icon">
                  <input autocomplete="off" required class="form-control" name="halfdate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="dd-M-yyyy" data-date-autoclose="true" >
                  <span class="icon icon-calendar input-icon"></span>
                </div>
				<div class="form-group">
				<label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="AM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">First Half of Shift</span>
                </label>
				</div>
				<div class="form-group">
                <label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="PM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">Second Half of Shift</span>
                </label>
				</div>
				<button class="btn btn-warning" name="halfov" type="submit">Send Half Day Request</button>
				</form>
          </div>
        </div>
      </div>
    </div>	
	
	<div id="modalDividerVerticalhdp" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-success">
            <h4 class="modal-title">Half Dock Personal Day Request Form:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
                <p class="small text-muted">Select the date of your Half Day Off <font color="red">*</font>:</p>
                <div class="input-with-icon">
                  <input autocomplete="off" required class="form-control" name="halfdate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="dd-M-yyyy" data-date-autoclose="true" >
                  <span class="icon icon-calendar input-icon"></span>
                </div>
				<div class="form-group">
				<label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="AM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">First Half of Shift</span>
                </label>
				</div>
				<div class="form-group">
                <label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="PM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">Second Half of Shift</span>
                </label>
				</div>
				<button class="btn btn-success" name="halfdp" type="submit">Send Half Day Request</button>
				</form>
          </div>
        </div>
      </div>
    </div>
	<div id="modalDividerVerticalhpd" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-success">
            <h4 class="modal-title">Half Office Personal Day Request Form:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
                <p class="small text-muted">Select the date of your Half Day Off <font color="red">*</font>:</p>
                <div class="input-with-icon">
                  <input autocomplete="off" required class="form-control" name="halfdate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="dd-M-yyyy" data-date-autoclose="true" >
                  <span class="icon icon-calendar input-icon"></span>
                </div>
				<div class="form-group">
				<label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="AM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">First Half of Shift</span>
                </label>
				</div>
				<div class="form-group">
                <label class="custom-control custom-control-primary custom-radio">
                          <input required class="custom-control-input" type="radio" name="payment" value="PM">
                          <span class="custom-control-indicator"></span>
                          <span class="custom-control-label">Second Half of Shift</span>
                </label>
				</div>
				<button class="btn btn-success" name="halfpd" type="submit">Send Half Day Request</button>
				</form>
          </div>
        </div>
      </div>
    </div>
	<div id="modalDividerVertical1" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-body">
            <div class="row pos-r">
              <div class="col-sm-12 p-x-lg" data-toggle="match-height">
                <h5><font color="yellow">Request Vacation Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your vacation period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input autocomplete="off" required class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="from">
                  <span class="input-group-addon">to</span>
                  <input autocomplete="off" class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="to">
                </div><br>
				<button class="btn btn-warning" name="vacation" type="submit">Send Vacation Period Request</button>
				</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	<div id="modalDividerVertical2" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-body">
            <div class="row pos-r">
              <div class="col-sm-12 p-x-lg" data-toggle="match-height">
                <h5><font color="yellow">Request Personal Days Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your personal days period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input autocomplete="off" required class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="from">
                  <span class="input-group-addon">to</span>
                  <input autocomplete="off" class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="to">
                </div><br>
				<button class="btn btn-primary" name="personal" type="submit">Send Personal days Request</button>
				</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	<div id="modalDividerVertical3" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-body">
            <div class="row pos-r">
              <div class="col-sm-12 p-x-lg" data-toggle="match-height">
                <h5><font color="yellow">Request Sick Days Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your Sick Days period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input autocomplete="off" required class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="from">
                  <span class="input-group-addon">to</span>
                  <input autocomplete="off" class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="to">
                </div><br>
				<button class="btn btn-success" name="sick" type="submit">Send Sick days Period Request</button>
				</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	<div id="modalDividerVerticaldv" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-body">
            <div class="row pos-r">
              <div class="col-sm-12 p-x-lg" data-toggle="match-height">
                <h5><font color="yellow">Request Dock Vacation Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your Dock Vacation period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input autocomplete="off" required class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="from">
                  <span class="input-group-addon">to</span>
                  <input autocomplete="off" class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="to">
                </div><br>
				<button class="btn btn-warning" name="dockvacation" type="submit">Send Dock Vacation Period Request</button>
				</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	<div id="modalDividerVerticaldp" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-body">
            <div class="row pos-r">
              <div class="col-sm-12 p-x-lg" data-toggle="match-height">
                <h5><font color="yellow">Request Dock Personal Days Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your Dock Personal days period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input autocomplete="off" required class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="from">
                  <span class="input-group-addon">to</span>
                  <input autocomplete="off" class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="to">
                </div><br>
				<button class="btn btn-primary" name="dockpersonal" type="submit">Send Dock Personal days Request</button>
				</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	<div id="modalDividerVerticaldh" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-body">
            <div class="row pos-r">
              <div class="col-sm-12 p-x-lg" data-toggle="match-height">
                <h5><font color="yellow">Request Dock Holiday Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your Dock Holiday period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input autocomplete="off" required class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="from">
                  <span class="input-group-addon">to</span>
                  <input autocomplete="off" class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="to">
                </div><br>
				<button class="btn btn-success" name="dockholiday" type="submit">Send Dock Holiday Period Request</button>
				</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	
	<div id="modalDividerVerticaloh" tabindex="-1" role="dialog" class="modal fade">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-body">
            <div class="row pos-r">
              <div class="col-sm-12 p-x-lg" data-toggle="match-height">
                <h5><font color="yellow">Request Office Holiday Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your Office Holiday period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input autocomplete="off" required class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="from">
                  <span class="input-group-addon">to</span>
                  <input autocomplete="off" class="form-control" type="text" value="<?php echo date("d-M-Y", strtotime("+ 1 day")); ?>" name="to">
                </div><br>
				<button class="btn btn-info" name="officeholiday" type="submit">Send Office Holiday Period Request</button>
				</form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	
    <div class="layout-content">
        <div class="layout-content-body">
          <div class="title-bar">
		  <h1 class="title-bar-title">
              <span class="d-ib">Request Vacation Period or Half a Day</span>
            </h1>
            <p class="title-bar-description">
              <small>Your supervisor / approver: <?php echo $approver; ?></small>
            </p>
          </div>
		  <div class="row gutter-xs">
            <div class="row gutter-xs">
            <div class="col-xs-6 col-md-4">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Office Vacation Days</font></h5>
                <p>
                  <small class="text-muted"><font color="white">Available vacation days:</font> <?php echo $avdays; ?></small>
                </p>
                <button class="btn btn-warning" type="button" data-toggle="modal" data-target="#modalDividerVertical1" >Request Vacation Days</button>
				<?php if($position=="Operations Manager" or $position=="Operations Supervisor"){
				$diz1= "";
				$diz2= "";
				}else{
				$diz1= "<!--";
				$diz2= "-->";
				}
				?>
				
				<?php echo $diz1; ?><br>or:<br>
				
				<button class="btn btn-warning" type="button" data-toggle="modal" data-target="#modalDividerVerticalhod">Request Half Office Vacation Day</button><?php echo $diz2; ?>
              </div>
            </div>
            <div class="col-xs-6 col-md-4">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Office Personal Days</font></h5>
                <p>
                  <small class="text-muted"><font color="white">Available Personal days:</font> <?php echo $apdays; ?></small>
                </p>
                <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#modalDividerVertical2">Request Personal Days</button><br>or:<br>
				<button class="btn btn-primary" type="button" data-toggle="modal" data-target="#modalDividerVerticalhpd">Request Half Office Personal Day</button>
              </div>
            </div>
            <!--<div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Office Sick Days</font></h5>
                <p>
                  <small class="text-muted"><font color="white">Available Sick days:</font> <?php echo $asdays; ?></small>
                </p>
                <button class="btn btn-success" type="button" data-toggle="modal" data-target="#modalDividerVertical3">Request Sick Days</button><br>
              </div>-->
			<div class="col-xs-6 col-md-4">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Office Holiday</font></h5>
                <p>
                  <small class="text-muted"><font color="white">Available Office Holidays:</font> <?php echo $ohdayz; ?></small>
                </p>
                <button class="btn btn-info" type="button" data-toggle="modal" data-target="#modalDividerVerticaloh">Request Office Holidays</button><br>
              </div>
            </div>  
            </div>
			</div>
			<div class="row gutter-xs">
			<div class="col-xs-6 col-md-4">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="cyan">Dock Vacation Days</font></h5>
                <p>
                  <small class="text-muted"><font color="white">Available vacation days:</font> <?php echo $avdaysd; ?></small>
                </p>
                <button class="btn btn-warning" type="button" data-toggle="modal" data-target="#modalDividerVerticaldv" >Request Dock Vacation Days</button><br>or:<br>
				<button class="btn btn-warning" type="button" data-toggle="modal" data-target="#modalDividerVerticalhdv">Request Half Dock Vacation Days</button>
              </div>
            </div>
            <div class="col-xs-6 col-md-4">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="cyan">Dock Personal Days</font></h5>
                <p>
                  <small class="text-muted"><font color="white">Available Dock Personal days:</font> <?php echo $apdaysd; ?></small>
                </p>
                <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#modalDividerVerticaldp">Request Dock Personal Days</button><br>or:<br>
				<button class="btn btn-primary" type="button" data-toggle="modal" data-target="#modalDividerVerticalhdp">Request Half Dock Personal Days</button>
              </div>
            </div>
            <div class="col-xs-6 col-md-4">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="cyan">Dock Holiday Days</font></h5>
                <p>
                  <small class="text-muted"><font color="white">Available Holiday days:</font> <?php echo $asdaysd; ?></small>
                </p>
                <button class="btn btn-success" type="button" data-toggle="modal" data-target="#modalDividerVerticaldh">Request Dock Holiday Days</button>
              </div>
            </div>
			</div>
		   <div class="row gutter-xs">
		   <div class="col-xs-12">
				<div class="card">
					<div class="card-header"><h4>My requested days:</h4>
						<div class="card-actions">
						<button type="button" class="card-action card-toggler" title="Collapse"></button>
						<button type="button" class="card-action card-reload" title="Reload"></button>
						<button type="button" class="card-action card-remove" title="Remove"></button>
						</div>
					</div>
					<div class="card-body">
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>ID</th>
						  <th>Date Requested</th>
						  <th>Type</th>
						  <th>From</th>
						  <th>To</th>
						  <th>Status</th>
						  <th>Approved By</th>
						  <th>Approval Date</th>
						  <th>Off - BD</th>
						  <th>Supervisor Comments</th>
						  <!--<th>Actions</th>-->
						  </tr>
						</thead>
						<tbody>
						<?php
						$result = mysqli_query($conn,"SELECT * FROM vacations WHERE associate = '$user' ORDER BY id ASC");
						while($row = mysqli_fetch_array($result)) {
						
						$typ = $row['type'];
						switch ($typ) {
							case "Vacation":
								$type="primary";
								$varF = $row['fromz'];
								$varT = $row['toz'];						
								$start = strtotime($varF);
								$end = strtotime($varT);
								$days_between = ceil(abs($end - $start) / 86400)+1;
								$count1 = 0;
								while(date('Y-m-d', $start) < date('Y-m-d', $end)){
								  $count1 += date('N', $start) < 6 ? 1 : 0;
								  $start = strtotime("+1 day", $start);
								}
								$countz1=$count1+1;
								$to=$row['toz'];	
								break;
							case "Dock Vacation":
								$type="primary";
								$varF = $row['fromz'];
								$varT = $row['toz'];						
								$start = strtotime($varF);
								$end = strtotime($varT);
								$days_between = ceil(abs($end - $start) / 86400)+1;
								$count1 = 0;
								while(date('Y-m-d', $start) < date('Y-m-d', $end)){
								  $count1 += date('N', $start) < 6 ? 1 : 0;
								  $start = strtotime("+1 day", $start);
								}
								$countz1=$count1+1;
								$to=$row['toz'];	
								break;	
							case "Sick":
								$type="success";
								$varF = $row['fromz'];
								$varT = $row['toz'];						
								$start = strtotime($varF);
								$end = strtotime($varT);
								$days_between = ceil(abs($end - $start) / 86400)+1;
								$count1 = 0;
								while(date('Y-m-d', $start) < date('Y-m-d', $end)){
								  $count1 += date('N', $start) < 6 ? 1 : 0;
								  $start = strtotime("+1 day", $start);
								}
								$countz1=$count1+1;
								$to=$row['toz'];
								break;
							case "Dock Holiday":
								$type="success";
								$varF = $row['fromz'];
								$varT = $row['toz'];						
								$start = strtotime($varF);
								$end = strtotime($varT);
								$days_between = ceil(abs($end - $start) / 86400)+1;
								$count1 = 0;
								while(date('Y-m-d', $start) < date('Y-m-d', $end)){
								  $count1 += date('N', $start) < 6 ? 1 : 0;
								  $start = strtotime("+1 day", $start);
								}
								$countz1=$count1+1;
								$to=$row['toz'];
								break;
							case "Office Holiday":
								$type="success";
								$varF = $row['fromz'];
								$varT = $row['toz'];						
								$start = strtotime($varF);
								$end = strtotime($varT);
								$days_between = ceil(abs($end - $start) / 86400)+1;
								$count1 = 0;
								while(date('Y-m-d', $start) < date('Y-m-d', $end)){
								  $count1 += date('N', $start) < 6 ? 1 : 0;
								  $start = strtotime("+1 day", $start);
								}
								$countz1=$count1+1;
								$to=$row['toz'];
								break;									
							case "Personal":
								$type="warning";
								$varF = $row['fromz'];
								$varT = $row['toz'];						
								$start = strtotime($varF);
								$end = strtotime($varT);
								$days_between = ceil(abs($end - $start) / 86400)+1;
								$count1 = 0;
								while(date('Y-m-d', $start) < date('Y-m-d', $end)){
								  $count1 += date('N', $start) < 6 ? 1 : 0;
								  $start = strtotime("+1 day", $start);
								}
								$countz1=$count1+1;
								$to=$row['toz'];
								break;
							case "Dock Personal":
								$type="warning";
								$varF = $row['fromz'];
								$varT = $row['toz'];						
								$start = strtotime($varF);
								$end = strtotime($varT);
								$days_between = ceil(abs($end - $start) / 86400)+1;
								$count1 = 0;
								while(date('Y-m-d', $start) < date('Y-m-d', $end)){
								  $count1 += date('N', $start) < 6 ? 1 : 0;
								  $start = strtotime("+1 day", $start);
								}
								$countz1=$count1+1;
								$to=$row['toz'];
								break;	
							case "Half Dock Vacation Day":
								$type="info";
								$to	="<font color='yellow'>N/A</font>";
								$days_between="<font color='#00FF00'>1/2</font>";
								$countz1="<font color='#00FF00'>1/2</font>";
								break;	
							default:
								$type="default";
								$to	="<font color='yellow'>N/A</font>";
								$days_between="<font color='#00FF00'>1/2</font>";
								$countz1="<font color='#00FF00'>1/2</font>";
						}
						
						//
						if($row['approval_date']==NULL){
						$adate="Not Yet Approved";
						$aby="Not Yet Approved";	
						$col="yellow";		
						}else{
						$adate=$row['approval_date'];
						$aby=$row['approved_by'];
						$col="#00ff00";
						}
						//Switch
						$status = $row['status'];
						switch ($status) {
							case "Pending Approval":
								$color="warning";
								break;
							case "Approved":
								$color="success";
								break;
							case "Cancelled":
								$color="danger";
								break;
							default:
								$color="info";
						}
						?>
						<tr>
						<td><?php echo $row['id']; ?></td>
						<td><?php echo $row['creation_date']; ?></td>
						<td><span class="badge badge-<?php echo $type; ?>"><?php echo $row['type']; ?></span></td>
						<td><?php echo $row['fromz']; ?></td>
						<td><?php echo $to; ?></td>
						<td><span class="badge badge-<?php echo $color; ?>"><?php echo $row['status']; ?></span></td>
						<td><font color=<?php echo $col; ?>><?php echo $aby; ?></font></td>
						<td><font color=<?php echo $col; ?>><?php echo $adate; ?></font></td>
						<td><?php echo $days_between." - ".$countz1; ?></td>
						<td><?php echo $row['ac_comments']; ?></td>
						<!--<td><button class="btn btn-info btn-icon sq-24"  type="button"><span class="icon icon-pencil"></span></button> <button class="btn btn-danger btn-icon sq-24" type="button"><span class="icon icon-calendar-times-o"></span></button></td>-->
						</tr>
						<?php
						}
						mysqli_close($conn); ?>
						</tbody>
					</table>
					</div>
				</div>
				</div>
			</div>
			</div>
          </div>
        </div>
	</div>
<?php 
include 'foot.php'; ?>