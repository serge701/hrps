<?php
include 'head.php';
include '../conex.php';

// Shown small (25px) in the table below -- use the generated thumbnail
// if one exists, instead of loading the full-size original per row.
function avatar_thumb_url($avatarPath) {
	if (!$avatarPath || strpos($avatarPath, 'images/associates/') !== 0) {
		return $avatarPath;
	}
	$thumbRel = 'images/associates/thumbs/' . pathinfo($avatarPath, PATHINFO_FILENAME) . '.jpg';
	return is_file(__DIR__ . '/' . $thumbRel) ? $thumbRel : $avatarPath;
}

if(isset($_POST['recorda'])){
$sso=$_POST['sso'];
$reason=$_POST['reason'];
$points=$_POST['points'];
$comments=$_POST['comments'];
$date=date('Y-m-d H:i:s');
//ifs
if ($points<>NULL){
$pointz=$points;	
}else{	

	switch ($reason) {
	  case "Tardy Excused":
		$pointz=0;
		break;
	  case "Absent Excused":
		$pointz=0;
		break;
	  case "Tardy Un-excused":
		$pointz=.5;
		break;
	  case "Absent Un-excused":
		$pointz=1;
		break;	
	  default:
		$pointz=1;
	}
}

$sql = "INSERT INTO disciplinary (associate, reason, points, cby, date_created, comments) VALUES ('$sso', '$reason', '$pointz', '$user', '$date', '$comments')";

if ($conn->query($sql) === TRUE) {
//MAIL RDA
$toz = $email;
$subject = "HRPS - Disciplinary Action Recorded";

$message = "
<html>
<head>
<title>HRPS System Notification</title>
</head>
<body style='background-color:#333333;'><center>
<p><h1>HRPS - Disciplinary Action Recorded</h1></p>
<h2><font color='cyan'>A Disciplinary Action has been recorded:</font></h2>
<h3>Status: <font color='yellow'>Sent</font><br>
Reason: <font color='cyan'>".$reason."</font><br>
Points: <font color='cyan'>".$pointz."</font><br>
Associate: <font color='cyan'>".$sso."</font> - <font color='cyan'>".$user_name."</font><br><br>
To generate/print Disciplinary Action Form; please click the following link: http://www.pskemwbl.com/app/examples/s_pending3.php?id=".$id1."<br><br><br><font color='yellow'>(This is an auto-generated message, please do not reply)</font>
</center></body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// More headers. From is required, rest other headers are optional
$headers .= 'From: <hrps@system.com>' . "\r\n";
$headers .= 'Cc: serjav86@gmail.com, '.$app1_email.', '.$app2_email.', Cynthia.Salazar@penske.com' . "\r\n";

mail($toz,$subject,$message,$headers);	
//END-MAIL RDA
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "New D.A. added successfully!",
				showConfirmButton: false,
				timer: 2000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}

}

?>
<div id="AddNewEmployee" tabindex="-1" role="dialog" class="modal fade">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-danger">
            <h4 class="modal-title">Record Disciplinary Action:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
              <div class="form-group">
                    <label class="control-label"><font color="yellow">Select Associate/SSO:</font></label>
                      <select id="form-control-21" class="form-control" name="sso" required>
					  <option value="">Select an associate...</option>
						<?php
						$result2 = mysqli_query($conn,"SELECT * FROM associates WHERE id and shift <> 'External' ORDER BY a_name ASC");
						while($row = mysqli_fetch_array($result2)) {
						?>
                        <option value="<?php echo $row['a_number']; ?>"><?php echo $row['a_name']." / ".$row['a_number']; ?></option>
						<?php
						}
						?>
                      </select>
               </div>
			  <div class="form-group">
                    <label class="control-label"><font color="yellow">Reason:</font></label>
                      <select id="form-control-21" class="custom-select" name="reason" required>
                        <option value="">Select a reason...</option>
                        <option value="Tardy Excused">Tardy Excused (0)</option>
						<option value="Absent Excused">Absent Excused (0)</option>
						<option value="Tardy Un-excused">Tardy Un-excused (0.5)</option>
						<option value="Absent Un-excused">Absent Un-excused (1.0)</option>
                      </select>
               </div>
              <div class="form-group">
                    <label class="control-label">Override Points:</label>
                      <select id="form-control-21" class="custom-select" name="points">
                        <option value="">Select a reason...</option>
                        <option value="0"> 0 </option>
						<option value=".5"> 0.5 </option>
						<option value="1"> 1 </option>
						<option value="1.5"> 1.5 </option>
                      </select>
               </div>
              <div class="form-group">
                <label class="control-label">Comments:</label>
                <textarea class="form-control" type="text" name="comments"></textarea>
              </div>
              <button class="btn btn-danger btn-block btn-next" name="recorda" type="submit">Record DA</button>
            </form>
          </div>
        </div>
    </div>
</div>			
<div class="layout-content">
	<div class="layout-content-body">
        <div class="title-bar">
            <h1 class="title-bar-title">
              <span class="d-ib">Disciplinary Action Menu
                <small> Penske LIDC</small>
              </span>
            </h1>
            <p class="title-bar-description">
              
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
				  <button class="btn btn-danger btn-sm btn-labeled" data-toggle="modal" data-target="#AddNewEmployee" type="button">
                  <span class="btn-label">
                  <span class="icon icon-plus icon-lg icon-fw"></span>
                  </span>Record Disciplinary Action</button>
					</div>
					<div class="card-body">
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>Pic / ID</th>
						  <th>Associate # / Name</th>
						  <th>Associate Status</th>
						  <th>Department</th>
						  <th><font color="yellow">Reason</font></th>
						  <th><font color="yellow">Points Set</font></th>
						  <th><font color="yellow">Recorded By</font></th>
						  <th><font color="yellow">Date Recorded</font></th>
						  <th><font color="yellow">Comments</font></th>
						  <th>Form</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						$result = mysqli_query($conn,"SELECT t1.*, t1.id AS zid,t1.comments AS com, t2.* FROM disciplinary t1 INNER JOIN associates t2 ON t1.associate = t2.a_number ORDER BY t1.id ASC");
						while($row = mysqli_fetch_array($result)) {
						if($row['a_status']==1){
						$status="Active";	
						$badge="success";
						}else{
						$status="Inactive";
						$badge="warning";
						}
						?>
						<tr>
						<td><img src="<?php echo htmlspecialchars(avatar_thumb_url($row['avatar']), ENT_QUOTES, 'UTF-8'); ?>" width="25">  <?php echo $row['zid']; ?></td>
						<td><font color="yellow"><?php echo $row['a_number']."</font> / <font color='white'>".$row['a_name']; ?></font></td>
						<td><span class="badge badge-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
						<td><?php echo $row['a_department']; ?></td>
						<td><?php echo $row['reason']; ?></td>
						<td><font color="cyan"><?php echo $row['points']; ?></font></td>
						<td><?php echo $row['cby']; ?></td>
						<td><?php echo $row['date_created']; ?></td>
						<td><?php echo $row['com']; ?></td>
						<td><a href="http://www.pskemwbl.com/app/examples/s_pending3.php?id=<?php echo $row['zid']; ?>" target="_blank"><button class="btn btn-success btn-icon sq-24" type="button"><span class="icon icon-file-pdf-o"></span></button></a></td>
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
