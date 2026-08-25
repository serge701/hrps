<?php 
include 'head.php'; 
include '../conex.php';

if(isset($_POST['delete'])){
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

if(isset($_POST['edit'])){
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
              <span class="d-ib">Vacations / Half Days Reports
                <small> All, Administrator.</small>
              </span>
            </h1>
            <p class="title-bar-description">
              <small>Requested vacation periods, days off & Half days requests. <a href="index.php" target="_blank"></a></small>
            </p>
        </div>
		<div class="row gutter-xs">
            <div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Associate Name</font>:</h5><form method="POST" action="">
                <p>
                  <input class="form-control" name="sso" type="text" placeholder="ie: 28221920 or 2822...">
                </p>
              </div>
            </div>
			<div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Status Name</font>:</h5>
                <p>
                 <select name="status" id="form-control-6" class="form-control">
				<option value="">Select status...</option>
					<option value="Pending Approval"><font color="yellow">Pending Approval</font></option>
					<option value="Approved"><font color="yellow">Approved</font></option>
					<option value="Cancelled"><font color="yellow">Cancelled</font></option>
				</select>
                </p>
              </div>
            </div>
			<div class="col-xs-6 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Type</font>:</h5>
                <p>
                  <select name="type" id="form-control-6" class="form-control">
				<option value="">Select type...</option>
					<option value="Vacation"><font color="yellow">Office Vacation Days</font></option>
					<option value="Personal"><font color="yellow"></font>Office Personal Days</option>
					<option value="Sick"><font color="yellow">Office Sick Days</font></option>
					<option value="Office Holiday"><font color="yellow">Office Holidays</font></option>
					<option value="Dock Vacation"><font color="yellow">Dock Vacation Day</font></option>
					<option value="Dock Personal"><font color="yellow">Dock Personal Day</font></option>
					<option value="Dock Holiday"><font color="yellow">Dock Holiday Day</font></option>
					<option value="Half Dock Vacation Day"><font color="yellow">Dock Half Vacation Day</font></option>
					<option value="Half Dock Personal Day"><font color="yellow">Dock Half Personal Day</font></option>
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
					<div class="card-header">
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
						  <th>Associate</th>
						  <th>Date Requested</th>
						  <th>Type</th>
						  <th>From</th>
						  <th>To</th>
						  <th>Status</th>
						  <th>Approved By</th>
						  <th>Approval Date</th>
						  <th>Off - BD</th>
						  <th>1 Approver</th>
						  <th>2 Approver</th>
						  <th>Associate Comments</th>
						  <th>Supervisor Comments</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						if (isset($_POST['md04'])){
						$sso=$_POST['sso'];
						$type=$_POST['type'];
						$status=$_POST['status'];
						
						$result = mysqli_query($conn,"SELECT t1.*, t2.a_name AS name, t2.reports AS r1, t2.reports2 AS r2 FROM vacations t1 INNER JOIN associates t2 ON t1.associate = t2.a_number WHERE t2.a_name like '%$sso%' AND t1.type like '%$type%' AND t1.status like '%$status%' ORDER BY t1.id ASC");
						while($row = mysqli_fetch_array($result)) {
						//
						if (strpos($row['type'], 'Half') !== false) {
						$type="info";
						$to	="<font color='yellow'>N/A</font>";					
						}else{
						$type="primary";
						$to=$row['toz'];							
						}
						//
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
								$to	="<font color='yellow'>".$row['payment']."</font>";
								$days_between="<font color='#00FF00'>1/2</font>";
								$countz1="<font color='#00FF00'>1/2</font>";
								break;	
							default:
								$type="default";
								$to	="<font color='yellow'>".$row['payment']."</font>";
								$days_between="<font color='#00FF00'>1/2</font>";
								$countz1="<font color='#00FF00'>1/2</font>";
						}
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
						<td><?php echo $row['associate']." - <font color='cyan'>".$row['name']; ?></font></td>
						<td><?php echo $row['creation_date']; ?></td>
						<td><span class="badge badge-<?php echo $type; ?>"><?php echo $row['type']; ?></span></td>
						<td><?php echo $row['fromz']; ?></td>
						<td><?php echo $to; ?></td>
						<td><span class="badge badge-<?php echo $color; ?>"><?php echo $row['status']; ?></span></td>
						<td><font color=<?php echo $col; ?>><?php echo $aby; ?></font></td>
						<td><font color=<?php echo $col; ?>><?php echo $adate; ?></font></td>
						<td><?php echo $days_between." - ".$countz1; ?></td>
						<td><?php echo $row['r1']; ?></td>
						<td><?php echo $row['r2']; ?></td>
						<td><?php echo $row['comments']; ?></td>
						<td><?php echo $row['ac_comments']; ?></td>
						<!--<td><button class="btn btn-info btn-icon sq-24"  type="button"><span class="icon icon-pencil"></span></button> <button class="btn btn-danger btn-icon sq-24" type="button"><span class="icon icon-calendar-times-o"></span></button></td>-->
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