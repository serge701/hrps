<?php
	include '../conex.php';
	$result5 = mysqli_query($conn,"SELECT * FROM attendance_settings");
	while ($row2 = mysqli_fetch_assoc($result5)) 
	{
	$sdur1=$row2['sduration']*1000;
	$smes1=$row2['stext'];
	$udur1=$row2['uduration']*1000;
	$umes1=$row2['utext'];
	$span1=$row2['span'];
	}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Penske LIDC Check IN/OUT</title>
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" href="favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="favicon-16x16.png" sizes="16x16">
    <link rel="manifest" href="manifest.json">
    <link rel="mask-icon" href="safari-pinned-tab.svg" color="#00aced">
    <meta name="theme-color" content="#ffffff">
	<script src="sweetalerts2/sweetalert2.min.js"></script>
	<link rel="stylesheet" href="sweetalerts2/sweetalert2.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,700">
    <link rel="stylesheet" href="css/vendor.min.css">
    <link rel="stylesheet" href="css/elephant.min.css">
    <link rel="stylesheet" href="css/login-1.min.css">

	<meta http-equiv="refresh" content="7200">
  </head>
  <body>
     <div class="login">
      <div class="login-body">
        <a class="login-brand" href="index.php">
          <img class="img-responsive" src="images/Penske_Logo_3.png" alt="LIDC_Penske">
        </a>
        <h3 class="login-heading">CHECK IN / OUT</h3>
		<center><iframe src="http://free.timeanddate.com/clock/i6w1t4s3/n3484/szw210/szh210/hoc1b50a9/hbw6/cf100/hncfff/fac1b50a9/fdi76/mqc000/mql10/mqw4/mqd98/mhc000/mhl10/mhw4/mhd98/mmc000/mml10/mmw1/mmd98" frameborder="0" width="210" height="210"></iframe>
</center><br>
        <div class="login-form">
          <form method="post" action="">
            <div class="form-group">
              <center><label for="username">Please SWIPE or SCAN your ID CARD:</label></center>
              <input id="username" class="form-control" type="text" name="username" spellcheck="false" autocomplete="off" data-msg-required="Please enter your username." required autofocus>
			  <input type="submit" name="submit" value="Imprimir" hidden>
            </div>
            <center><h2><b><font color="Yellow">(<?php echo date('F j, Y')?>)<br><br><iframe src="http://free.timeanddate.com/clock/i6w1t4s3/n3484/fs36/fcfff/tct/pct/ftb" frameborder="1" width="245" height="44" allowTransparency="true"></iframe></font></b></h2></center>
          </form>
		<?php
		if(isset($_POST['submit'])){
		$username=$_POST['username'];
		$datez=date('F j, Y h:i:s a');
		//Check if employee number scanned exists in DB.
		$sql="SELECT * FROM associates WHERE a_number='".$username."' and a_status='1' ";
		$result=mysqli_query($conn,$sql);
		$rowcount=mysqli_num_rows($result);
		if($rowcount>=1){
		//Load employee info if it does exist.
		$result2 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number='".$username."'");
			while ($row = mysqli_fetch_assoc($result2)) 
		{
			$eid=$row['id'];
			$a_number=$row['a_number'];
			$ename=$row['a_name'];
			// Use the associate's actual stored photo path (any extension --
			// jpg/png/gif) instead of assuming "{number}.jpg", which broke
			// as soon as a non-jpg photo could be uploaded.
			$avatar=$row['avatar'] ?: 'img/3002121059.jpg';
			// Popup only displays this at 150px -- use the generated
			// thumbnail if there is one instead of a multi-MB original.
			if (strpos($avatar, 'images/associates/') === 0) {
				$thumbRel = 'images/associates/thumbs/' . pathinfo($avatar, PATHINFO_FILENAME) . '.jpg';
				if (is_file(__DIR__ . '/' . $thumbRel)) {
					$avatar = $thumbRel;
				}
			}
		}
			$datetime=date('Y-m-d H:i:s');
			$date=date('Y-m-d');
			$time=date('H:i:s');
			$timestamp=time();
			$today=date('Y-m-d');
			
		$sql3="SELECT * FROM attendance WHERE att_number='".$username."' and date='".$today."' and comment='' ORDER BY id DESC LIMIT 1";
		$result3=mysqli_query($conn,$sql3);
		$rowcount1=mysqli_num_rows($result3);
		$week=date('W');
		switch ($rowcount1) {
			case 0:
			$sql2 = "INSERT attendance (week, att_id, att_number, att_name, datetime, date, time, timestamp)
				VALUES ('".$week."','".$eid."', '".$a_number."', '".$ename."', '".$datetime."', '".$date."', '".$time."', '".$timestamp."')";	
				break;
			case $rowcount1>0:
			$sql2 = "UPDATE attendance SET comment='1', datetime_out='".$datetime."', date_out='".$date."', time_out='".$time."', timestamp_out='".$timestamp."' WHERE att_number='".$username."' ORDER BY id DESC LIMIT 1";
		$result4 = mysqli_query($conn,"SELECT * FROM attendance WHERE att_number='".$username."' and date='".$today."' and comment='' ORDER BY id DESC LIMIT 1");
			while ($row1 = mysqli_fetch_assoc($result4)) 
		{
		$last_timestamp=$row1['timestamp'];
		}
		$timecheck=$timestamp-$last_timestamp;
			break;
			
		}
		
		if(!isset($timecheck)){
		$timecheck=$span1+1;
		}else{
		$timecheck=$timecheck;
		}			
		if($timecheck>$span1){
		
		if (mysqli_query($conn, $sql2)) {
			echo '<script type="text/javascript">
			Swal.fire({
			  position: "center",
			  type: "success",
			  imageUrl: "'.$avatar.'",
			  imageWidth: 150,
			  title: "'.$ename.' '.$smes1.'",
			  text: "'.$datez.'",
			  showConfirmButton: false,
			  timer: '.$sdur1.'
			})
			</script>';
			echo "<br><center><font color='#02D4FC'>Last Associate Scanned:</font><br><font color='White'>".$username." on ".$datez."</font></center>";
		} else {
			$_SESSION['msg']='Error adding to DB. please contact your system administrator.';
			echo "Error: " . $sql2 . "<br>" . mysqli_error($conn);
		}
		}else{
		//Display as if checked correctly even thou' there was no registration.
		echo '<script type="text/javascript">
			Swal.fire({
			  position: "center",
			  type: "success",
			  imageUrl: "'.$avatar.'",
			  imageWidth: 150,
			  title: "'.$ename.' '.$smes1.'",
			  text: "'.$datez.'",
			  showConfirmButton: false,
			  timer: '.$sdur1.'
			})
			</script>';
			echo "<br><center><font color='#02D4FC'>Last Associate Scanned:</font><br><font color='White'>".$username." on ".$datez."</font></center>";	
		}
		//If not existent in DB, then send message.
		}else{
		echo '<script type="text/javascript">
			Swal.fire({
			  position: "center",
			  type: "warning",
			  title: "'.$umes1.'",
			  text: "Please check with your supervisor or administrator.",
			  showConfirmButton: false,
			  timer: '.$udur1.'
			})
			</script>';
		}

		}
		?>
        </div>
      </div>
      <div class="login-footer">
        <ul class="list-inline">
          <li>Designed & Supported by: <a href="https://ninubo.com" target="_blank">Ninubo.com</a> © | HRPS LIDC - <?php echo date('Y'); ?></li>
        </ul>
      </div>
    </div>
  </body>
</html>