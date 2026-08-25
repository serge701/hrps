<?php 
include'head.php'; 
include '../conex.php';
$zid=$_GET['id'];

$result5 = mysqli_query($conn,"SELECT t1.payment, t1.ac_comments, t1.comments, t1.id, t1.`type`, t1.associate, t1.fromz, t1.toz, t1.`status`, t1.creation_date, t1.approval_date, t1.approved_by, t2.a_number, t2.a_name, t2.a_email FROM vacations t1 INNER JOIN associates t2 ON associate = t2.a_number WHERE t1.id='$zid' ");
while($row = mysqli_fetch_array($result5)) {
	if (strpos($row['type'], 'Half') !== false) {
	$type="info";
	$to	=$row['payment'];
	$days_between="1/2";
	$countz1="1/2";
	}else{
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
	$type="primary";
	$to=$row['toz'];							
	}
	if($row['status']=='Approved'){
	$button="Disabled";	
	}else{
	$button="";		
	}
$type=$row['type'];
$associate=$row['associate'];
$fromz=$row['fromz'];
$toz=$row['toz'];
$status=$row['status'];
$creation=$row['creation_date'];
$comments=$row['comments'];
$number=$row['a_number'];
$name=$row['a_name'];
$em=$row['a_email'];
$comz=$row['ac_comments'];
}

//Approval:
if(isset($_POST['approve'])){
	

$ac_comm=str_replace('\'', '', $_POST['ac_comments']);
$datez=date('Y-m-d H:i:s');


$result3 = mysqli_query($conn,"SELECT * FROM vacations WHERE id='".$zid."'");
while($row = mysqli_fetch_array($result3)) {
	$a=$row['type'];
	$ass=$row['associate'];
	$f=$row['fromz'];
	$t=$row['toz'];
	if (strpos($a, 'Half') !== false) {
	$countz=.5;
	}else{
	$varF = $row['fromz'];
	$varT = $row['toz'];						
	$start = strtotime($varF);
	$end = strtotime($varT);
	
	$count = 0;

	while(date('Y-m-d', $start) < date('Y-m-d', $end)){
	  $count += date('N', $start) < 6 ? 1 : 0;
	  $start = strtotime("+1 day", $start);
	}
	$countz=$count+1;
	}
}

$sql = "UPDATE vacations SET status = 'Approved',  total='".$countz."', ac_comments='".$ac_comm."', approval_date='".$datez."', approved_by='".$user."' WHERE id='".$zid."'";

	if (mysqli_query($conn, $sql)) {
		
//MAIL
$toz = "Cynthia.Salazar@penske.com,  ".$em." ";
$subject = "HRPS - Vacation/Half Day Request Approved";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1><font color='#00ff00'>HRPS - Vacation period or half day request Approved!.</font></h1></p>
<h3>Status: <font color='green'>Approved</font><br>
ID: <font color='cyan'>".$zid."</font><br>
Type: <font color='cyan'>".$a."</font><br>
Approved By: <font color='cyan'>".$user." - ".$user_name."</font><br>
Associate: <font color='cyan'>".$number." - ".$name."</font><br>
From: <font color='cyan'>".$f. "</font> - To: <font color='cyan'>".$t."</font><br>
Comments: <font color='cyan'>".$ac_comm. "</font></h3><br>
Please login into the system in the following link o review: http://ninubo.com<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: serjav86@gmail.com' . "\r\n";
mail($toz,$subject,$message,$headers);		
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "Vacation period approved succesfully!.",
	text: "Saved on '.$datez.'",
	showConfirmButton: false,
	timer: 3000
	})
	</script>';
	echo "<meta http-equiv='refresh' content='3;url=apvac.php' />";
	} else {
	$_SESSION['msg']='Error saving to DB.';
	echo "Error<br>" . mysqli_error($conn);
	}
}
//Cancellation
if(isset($_POST['cancel'])){
$ac_comm=$_POST['ac_comments'];

$datez=date('Y-m-d H:i:s');

$sql = "UPDATE vacations SET status = 'Cancelled',  ac_comments='".$ac_comm."', approval_date='".$datez."', approved_by='".$user."' WHERE id='".$zid."'";

	if (mysqli_query($conn, $sql)) {
//MAIL
$tozz = "Cynthia.Salazar@penske.com,  ".$em." ";
$subject = "HRPS - Vacation/Half Day Request Denied";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1><font color='#ff0000'>HRPS - Vacation period or half day request Denied/Cancelled</font></h1></p>
<h3>Status: <font color='red'>Denied/Cancelled</font><br>
ID: <font color='cyan'>".$zid."</font><br>
Type: <font color='cyan'>".$type."</font><br>
Cancelled By: <font color='cyan'>".$user." - ".$user_name."</font><br>
Requested By: <font color='cyan'>".$number." - ".$name."</font><br>
From: <font color='cyan'>".$fromz. "</font> - To: <font color='cyan'>".$toz."</font><br>
Comments: <font color='cyan'>".$ac_comm. "</font></h3><br>
Please login into the system in the following link o review: http://ninubo.com<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: serjav86@gmail.com' . "\r\n";
mail($tozz,$subject,$message,$headers);				
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "warning",
	title: "Vacation period cancelled succesfully!.",
	text: "Saved on '.$datez.'",
	showConfirmButton: false,
	timer: 3000
	})
	</script>';
	echo "<meta http-equiv='refresh' content='3;url=apvac.php' />";
	} else {
	$_SESSION['msg']='Error saving to DB.';
	echo "Error: " . $sql2 . "<br>" . mysqli_error($conn);
	}
}
//Get info from associate from database:


?>
    <div class="layout-content">
        <div class="layout-content-body">
          <div class="title-bar">
		  <h1 class="title-bar-title">
              <span class="d-ib">Vacation or Half Day request approval for: <font color="yellow"><?php echo $name." / ".$number; ?></font></span>
            </h1><p class="title-bar-description"><small>You can approve or cancel Vacation / Half Day requests here:</small></p>
          </div>
			<div class="row gutter-xs">
            <div class="col-md-4">
              <div class="panel panel-body text-center" data-toggle="match-height">
			  <form class="form form-horizontal" action="" method="POST">
			  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">Type:</label>
                    <div class="col-sm-9">
                      <input readonly id="form-control-1" class="form-control" name="type" type="text" value="<?php echo $type; ?>">
                    </div>
               </div>
			   <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">Status:</label>
                    <div class="col-sm-9">
                      <input readonly id="form-control-1" class="form-control" name="" type="text" value="<?php echo $status; ?>">
                    </div>
               </div>
			   <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">From:</label>
                    <div class="col-sm-9">
                      <input readonly id="form-control-1" class="form-control" name="" type="text" value="<?php echo $fromz; ?>">
                    </div>
               </div>
			   <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">To:</label>
                    <div class="col-sm-9">
                      <input readonly id="form-control-1" class="form-control" name="" type="text" value="<?php echo $to; ?>">
                    </div>
               </div>
			   <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">Total Days Out:</label>
                    <div class="col-sm-9">
                      <input readonly id="form-control-1" class="form-control" name="" type="text" value="<?php echo $days_between; ?> - Business Days: <?php echo $countz1; ?>">
                    </div>
               </div>
				<div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">Comments on Approval or Denial:</label>
                    <div class="col-sm-9">
                    <textarea required id="form-control-8" name="ac_comments" class="form-control" rows="3" placeholder="Approval or Denial comments..."><?php echo $comz; ?></textarea>
					</div>
                </div>
				  <button <?php echo $button; ?> class="btn btn-success" name="approve" type="submit">Approve Request</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button class="btn btn-danger" name="cancel" type="submit">Deny Request</button>
                </form>
              </div>
            </div>
			<div class="col-md-8">
              <div class="panel panel-body text-center" data-toggle="match-height">
			  <h4 align="left">Approved vacations of associates that report to you:</h4>
			  <div class="card-body">
			  
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>ID</th>
						  <th>Unix Time</th>
						  <th>Associate</th>
						  <th>Type</th>
						  <th>From</th>
						  <th>To</th>
						  <th>Days</th>
						  <th>Status</th>
						  <th>Approved By</th>
						  <th>Approval Date</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						$result = mysqli_query($conn,"SELECT t1.id, t1.`type`, t1.associate, t1.fromz, t1.fromztime, t1.toz, t1.`status`, t1.creation_date, t1.approval_date, t1.approved_by, t2.a_number, t2.a_name FROM vacations t1 INNER JOIN associates t2 ON associate = t2.a_number WHERE t2.reports='$user' and status='Approved'");
						while($row = mysqli_fetch_array($result)) {
						//
						if (strpos($row['type'], 'Half') !== false) {
						$type="info";
						$to	="<font color='yellow'>N/A</font>";
						$days_between="<font color='#00FF00'>1/2</font>";						
						}else{
						$varF = $row['fromz'];
						$varT = $row['toz'];						
						$start = strtotime($varF);
						$end = strtotime($varT);
						$days_between = ceil(abs($end - $start) / 86400)+1;
						$type="primary";
						$to=$row['toz'];							
						}
						//
						if($row['approval_date']==NULL){
						$adate="- - -";
						$aby="- - -";	
						$col="yellow";		
						}else{
						$adate=$row['approval_date'];
						$aby=$row['approved_by'];
						$col="#00FF00";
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
						//Convert Dates:
						

						?>
						<tr>
						<td><?php echo $row['id']; ?></td>
						<td><?php echo $row['fromztime']; ?></td>
						<td><?php echo "<font color='cyan'>".$row['a_name']."</font>"; ?></td>
						<td><span class="badge badge-<?php echo $type; ?>"><?php echo $row['type']; ?></span></td>
						<td><?php echo $row['fromz']; ?></td>
						<td><?php echo $to; ?></td>
						<td><?php echo $days_between; ?></td>
						<td><span class="badge badge-<?php echo $color; ?>"><?php echo $row['status']; ?></span></td>
						<td><font color=<?php echo $col; ?>><?php echo $aby; ?></font></td>
						<td><font color=<?php echo $col; ?>><?php echo $adate; ?></font></td>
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
<?php 
include 'foot.php'; ?>
<script>
function startTime() {
  var today = new Date();
  var h = today.getHours();
  var m = today.getMinutes();
  var s = today.getSeconds();
  m = checkTime(m);
  s = checkTime(s);
  document.getElementById('txt').innerHTML =
  h + ":" + m + ":" + s;
  var t = setTimeout(startTime, 500);
}
function checkTime(i) {
  if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
  return i;
}
</script>
<script>
    $('#sandbox-container div').datepicker({
        keyboardNavigation: false,
        forceParse: false,
        daysOfWeekDisabled: "0,6"
    });
	</script>