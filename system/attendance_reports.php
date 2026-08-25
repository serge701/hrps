<?php 
include 'head.php'; 
include '../conex.php';

if(isset($_POST['manual'])){
$sso=$_POST['sso'];
$name=$_POST['name'];
$week=$_POST['week'];	
	
$id=$_POST['id'];	
$date=$_POST['date'];
$datez=date('F - d - D H:i:s');
$appt=$date." ".$_POST['appt'].":00";

$time=strtotime($appt);

$sql = "UPDATE attendance SET datetime_out='".$appt."', date_out='".$date."', time_out='".$_POST['appt'].":00"."', timestamp_out='".$time."', comment='1', manual_by='".$user."' WHERE id='".$id."'";

	if (mysqli_query($conn, $sql)) {
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "Manual Check-Out recorded succesfully!.",
	text: "Saved on '.$datez.'",
	showConfirmButton: false,
	timer: 3000
	})
	</script>';
	
	} else {
	$_SESSION['msg']='Error saving to DB.';
	echo "Error: " . $sql2 . "<br>" . mysqli_error($conn);
	}
}
if(isset($_POST['delete'])){
$id=$_POST['id'];
$datez=date('F - d - D H:i:s');

$sql = "DELETE FROM attendance WHERE id='".$id."'";
if (mysqli_query($conn, $sql)) {
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "Deleted Record succesfully!.",
	text: "Deleted on '.$datez.'",
	showConfirmButton: false,
	timer: 3000
	})
	</script>';
	} else {
	$_SESSION['msg']='Error saving to DB.';
	echo "Error: " . $sql2 . "<br>" . mysqli_error($conn);
	}
}
?>			
<div class="layout-content">
	<div class="layout-content-body">
        <div class="title-bar">
            <h1 class="title-bar-title">
              <span class="d-ib">Time & Attendance
                <small> Reports</small>
              </span>
            </h1>
            <p class="title-bar-description">
              <small>Time & Attendance reports for all employees <a href="index.php" target="_blank"></a></small>
            </p>
        </div>
		<div class="row gutter-xs">
            <div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Associate Name</font>:</h5><form method="POST" action="">
                <p>
                  <input class="form-control" name="name" type="text" placeholder="ie: Juan or Lopez...">
                </p>
              </div>
            </div>
			<div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Associate SSO</font>:</h5>
                <p>
                 <p>
                  <input class="form-control" name="sso" type="text" placeholder="ie: 6004566...">
                </p>
                </p>
              </div>
            </div>
			<div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Week</font>:</h5>
                <p>
                  <select name="week" id="form-control-6" class="form-control">
				<option value="">Select Week...</option>
				
					<option value="<?php echo date('W'); ?>"><font color="yellow">Current Week: <?php echo date('W'); ?></font></option>
					<option value="<?php echo date('W')-1; ?>"><font color="yellow">Last Week: <?php echo date('W')-01; ?></font></option>
					<option value="<?php echo date('W')-2; ?>"><font color="yellow">Two Before: <?php echo date('W')-2; ?></font></option>
					<option value="<?php echo date('W')-3; ?>"><font color="yellow">Three Before: <?php echo date('W')-3; ?></font></option>
					<option value="<?php echo date('W')-4; ?>"><font color="yellow">Four Before: : <?php echo date('W')-4; ?></font></option>
					<option value="<?php echo date('W')-5; ?>"><font color="yellow">Five Before: <?php echo date('W')-5; ?></font></option>
					<option value="<?php echo date('W')-6; ?>"><font color="yellow">Six Before: <?php echo date('W')-6; ?></font></option>
					<option value="<?php echo date('W')-7; ?>"><font color="yellow">Seven Before: <?php echo date('W')-7; ?></font></option>
					<option value="<?php echo date('W')-8; ?>"><font color="yellow">Eight Before: <?php echo date('W')-8; ?></font></option>
				</select>
                </p>
              </div>
            </div>
			<div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <p><br>
                <button name="md04" class="btn btn-info" type="submit">Search</button><br>
				<font color="yellow">(Run open to show all records)</font>
                </p>
				</form>
              </div>
            </div>
        </div>
        <div class="row gutter-xs">
            <div class="col-xs-12">
				<div class="card">
					<div class="card-body">
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>ID</th>
						  <th>Associate #</th>
						  <th>Associate Name</th>
						  <th>Week</th>
						  <th>Check In Time</th>
						  <th>Check Out Time</th>
						  <th>Total Time</th>
						  <th>Delete</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						if (isset($_POST['md04'])){
						$sso=$_POST['sso'];
						$name=$_POST['name'];
						$week=$_POST['week'];
						//IN
						$resultA = mysqli_query($conn,"SELECT sum(timestamp) AS A FROM attendance WHERE att_number like '%$sso%' AND att_name like '%$name%' AND week like '%$week%' AND id > '14431' ORDER BY id DESC");
						while($row = mysqli_fetch_array($resultA)) {
						$tota=$row['A'];
						}
						//OUT
						$resultB = mysqli_query($conn,"SELECT sum(timestamp_out) AS B FROM attendance WHERE att_number like '%$sso%' AND att_name like '%$name%' AND week like '%$week%' AND id > '14431' ORDER BY id DESC");
						while($row = mysqli_fetch_array($resultB)) {
						$totb=$row['B'];
						}
						$tot=round(((($tota-$totb)/60)/60),2)." Hours";
						$result = mysqli_query($conn,"SELECT * FROM attendance WHERE att_number like '%$sso%' AND att_name like '%$name%' AND week like '%$week%' AND id > '14431' ORDER BY id DESC");
						while($row = mysqli_fetch_array($result)) {
						$date_in=$row['datetime'];
						$date_out=$row['datetime_out'];
						//Condiciones para mostrar horas de terminacion y horas totales.
						if($date_out<>''){
						$boton="disabled";
						$date_out=$row['datetime_out'];
						$dout=date('F - d - D H:i:s',strtotime($date_out));
						$total_time=round(((($row['timestamp_out']-$row['timestamp'])/60)/60),2)." Hours";
						}else{
						$boton="";	
						$dout="<font color='#F7FE2E'><b>No Exit Recorded</b></font>";
						$total_time='<form action="" method="POST"><input type="text" name="id" value="'.$row['id'].'" hidden/><input type="text" name="sso" value="'.$sso.'" hidden/><input type="text" name="week" value="'.$week.'" hidden/><input type="text" name="name" value="'.$name.'" hidden/><input type="text" name="date" value="'.date('Y-m-d',strtotime($row['datetime'])).'" hidden/><input type="time" id="appt" name="appt" min="06:00" max="23:59" required/><button name="manual" type="submit" hidden></form>';
						}
						?>
						<tr>
						<td><?php echo $row['id']; ?></td>
						<td><font color="yellow"><?php echo $row['att_number']; ?></font></td>
						<td><font color="cyan"><?php echo $row['att_name']; ?></font></td>
						<td><font color="white"><?php echo $row['week']; ?></font></td>
						<td><?php echo date('F - d - D H:i:s',strtotime($row['datetime'])); ?></td>
						<td><?php echo $dout; ?></td>
						<td><?php echo  $total_time; ?></td>
						<td><form action="" method="POST"><input type="text" name="id" value="<?php echo $row['id']; ?>" hidden><button class="btn btn-danger btn-icon sq-24" name="delete" type="submit"><span class="icon icon-calendar-times-o"></span></button></form></td>
						</tr>
						<?php
						}
						mysqli_close($conn);
						
						}
						?>
												<?php
						if (isset($_POST['manual'])){
						$sso=$_POST['sso'];
						$name=$_POST['name'];
						$week=$_POST['week'];
						
						$result = mysqli_query($conn,"SELECT * FROM attendance WHERE att_number like '%$sso%' AND att_name like '%$name%' AND week like '%$week%' ORDER BY id DESC");
						while($row = mysqli_fetch_array($result)) {
						$date_in=$row['datetime'];
						$date_out=$row['datetime_out'];
						//Condiciones para mostrar horas de terminacion y horas totales.
						if($date_out<>''){
						$boton="disabled";
						$date_out=$row['datetime_out'];
						$dout=date('F - d - D H:i:s',strtotime($date_out));
						$total_time=round(((($row['timestamp_out']-$row['timestamp'])/60)/60),2)." Hours";
						}else{
						$boton="";	
						$dout="<font color='#F7FE2E'><b>No Exit Recorded</b></font>";
						$total_time='<form action="" method="POST"><input type="text" name="id" value="'.$row['id'].'" hidden/><input type="text" name="sso" value="'.$sso.'" hidden/><input type="text" name="week" value="'.$week.'" hidden/><input type="text" name="name" value="'.$name.'" hidden/><input type="text" name="date" value="'.date('Y-m-d',strtotime($row['datetime'])).'" hidden/><input type="time" id="appt" name="appt" min="06:00" max="23:59" required/><button name="manual" type="submit" hidden></form>';
						}
						?>
						<tr>
						<td><?php echo $row['id']; ?></td>
						<td><font color="yellow"><?php echo $row['att_number']; ?></font></td>
						<td><font color="cyan"><?php echo $row['att_name']; ?></font></td>
						<td><font color="white"><?php echo $row['week']; ?></font></td>
						<td><?php echo date('F - d - D H:i:s',strtotime($row['datetime'])); ?></td>
						<td><?php echo $dout; ?></td>
						<td><?php echo  $total_time; ?></td>
						<td><form action="" method="POST"><input type="text" name="id" value="<?php echo $row['id']; ?>" hidden><button class="btn btn-danger btn-icon sq-24" name="delete" type="submit"><span class="icon icon-calendar-times-o"></span></button></form></td>
						</tr>
						<?php
						}
						mysqli_close($conn);
						
						}
						?>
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
