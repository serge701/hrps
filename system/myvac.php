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
              <span class="d-ib">My requested Vacations / Half Days
                <small> Reports</small>
              </span>
            </h1>
            <p class="title-bar-description">
              <small>Requested vacation periods, days off & Half days requests. <a href="index.php" target="_blank"></a></small>
            </p>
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
						  <th>Date Requested</th>
						  <th>Type</th>
						  <th>From</th>
						  <th>To</th>
						  <th>Status</th>
						  <th>Approved By</th>
						  <th>Approval Date</th>
						  <th>Vacation Days</th>
						  <th>Associate Comments</th>
						  <th>Supervisor Comments</th>
						  <!--<th>Actions</th>-->
						  </tr>
						</thead>
						<tbody>
						<?php
						$result = mysqli_query($conn,"SELECT * FROM vacations WHERE associate = '$user' ORDER BY id ASC");
						while($row = mysqli_fetch_array($result)) {
						//
						if($row['type']=='Half Day'){
						$type="info";
						$to	="<font color='yellow'>N/A</font>";					
						}else{
						$type="primary";
						$to=$row['toz'];							
						}
						//
						if($row['type']=='Half Day'){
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
						<td><?php echo $days_between; ?></td>
						<td><?php echo $row['comments']; ?></td>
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
<?php 
include 'foot.php'; ?>
<script>
