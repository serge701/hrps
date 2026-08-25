<?php 
include 'head.php'; 
include '../conex.php';

if(isset($_POST['approve'])){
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

if(isset($_POST['cancel'])){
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
              <span class="d-ib">Manage / Approve Vacations or Half Days
                <small> Supervisor View.</small>
              </span>
            </h1>
            <p class="title-bar-description">
              <small>Approve vacation periods, days off & Half days requests. <a href="index.php" target="_blank"></a></small>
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
						  <th>ACT</th>
						  <th>Requested</th>
						  <th>Associate</th>
						  <th>Type</th>
						  <th>From</th>
						  <th>From*</th>
						  <th>To</th>
						  <th>Days</th>
						  <th>Status</th>
						  <th>Approved By</th>
						  <th>Approval Date</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						if($user=="600008580" or $user=="600118820"){
						$queryex="t1.id";	
						}else{
						$queryex="t2.reports='$user'";	
						}
						$result = mysqli_query($conn,"SELECT t1.fromztime, t1.payment, t1.id, t1.`type`, t1.associate, t1.fromz, t1.toz, t1.`status`, t1.creation_date, t1.approval_date, t1.approved_by, t2.a_number, t2.a_name FROM vacations t1 INNER JOIN associates t2 ON associate = t2.a_number WHERE ".$queryex." ");
						while($row = mysqli_fetch_array($result)) {
						//
						if (strpos($row['type'], 'Half') !== false) {
						$type="info";
						$to	="<font color='yellow'>".$row['payment']."</font>";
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
						<td><a href="apvacrev.php?id=<?php echo $row['id']; ?>"><button class="btn btn-success btn-icon sq-24"  type="button"><span class="icon icon-pencil"></span></button></a></td>
						<td><?php echo date("m/d/Y", strtotime($row['creation_date'])); ?></td>
						<td><?php echo "<font color='orange'>".$row['associate']."</font> - <font color='cyan'>".$row['a_name']."</font>"; ?></td>
						<td><span class="badge badge-<?php echo $type; ?>"><?php echo $row['type']; ?></span></td>
						<td><?php echo $row['fromz']; ?></td>
						<td><?php echo $row['fromztime']; ?></td>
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
