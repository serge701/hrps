<?php 
include'head.php'; 
include '../conex.php';

//Submit Edit associate:
if(isset($_POST['empedit'])){
$id=$_POST['id'];		
$namez=$_POST['name'];$apass=$_POST['pass'];
$numberz=$_POST['number'];
$emailz=$_POST['email'];
$reportz=$_POST['reports'];
$reportz2=$_POST['reports2'];
$statusz=$_POST['status'];
$depz=$_POST['dep'];
$posz=$_POST['pos'];
$hiredatez=$_POST['hiredate'];
$commentsz=$_POST['comments'];
$datez=date('Y-m-d H:i:s');

$sql = "UPDATE associates SET reports2 = '".$reportz2."', a_password='".$apass."', a_name='".$namez."', a_number='".$numberz."', a_email='".$emailz."', reports='".$reportz."', a_department='".$depz."', a_position='".$posz."',  hire_date='".$hiredatez."', a_status='".$statusz."',comments='".$commentsz."', last_edited_by='".$user."', last_edited_date='".$datez."' WHERE id='".$id."'";

	if (mysqli_query($conn, $sql)) {
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "Associate changes saved succesfully!.",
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

//Days
if(isset($_POST['daysedit'])){
$id=$_POST['id'];		
$vd=$_POST['vdays'];
$pd=$_POST['pdays'];
$sd=$_POST['sdays'];
//DOCK
$vdd=$_POST['vdaysd'];
$pdd=$_POST['pdaysd'];
$sdd=$_POST['sdaysd'];


$datez=date('Y-m-d H:i:s');

$sql = "UPDATE associates SET v_days='".$vd."', p_days='".$pd."', s_days='".$sd."', v_daysd='".$vdd."', p_daysd='".$pdd."', s_daysd='".$sdd."' WHERE id='".$id."'";

	if (mysqli_query($conn, $sql)) {
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "Associate vacation days saved succesfully!.",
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

//Get info from associate from database:
$zid=$_GET['id'];
$result5 = mysqli_query($conn,"SELECT * FROM associates WHERE id = '$zid' ");
while($row = mysqli_fetch_array($result5)) {
$name=$row['a_name'];
$pass=$row['a_password'];
$number=$row['a_number'];
$email=$row['a_email'];
$status=$row['a_status'];
$dep=$row['a_department'];
$pos=$row['a_position'];
$role=$row['a_role'];
$hiredate=$row['hire_date'];
$reports=$row['reports'];
$reports2=$row['reports2'];
$comments=$row['comments'];
$vdays=$row['v_days'];
$pdays=$row['p_days'];
$sdays=$row['s_days'];
//office
$vdaysd=$row['v_daysd'];
$pdaysd=$row['p_daysd'];
$sdaysd=$row['s_daysd'];
}

//available days of associate//Approved vacations OFFICE
$result7 = mysqli_query($conn,"SELECT sum(total) AS x FROM vacations WHERE associate = ".$number." and type = 'Vacation' and status='Approved' ");
while($row = mysqli_fetch_array($result7)) {
	$av=$row['x'];
	}

$result9 = mysqli_query($conn,"SELECT sum(total) AS y FROM vacations WHERE associate = ".$number." and type = 'Sick' and status='Approved' ");
while($row = mysqli_fetch_array($result9)) {
	$as=$row['y'];
	}

$result10 = mysqli_query($conn,"SELECT sum(total) AS z FROM vacations WHERE associate = ".$number." and type = 'Personal' and status='Approved' ");
while($row = mysqli_fetch_array($result10)) {
	$ap=$row['z'];
	}
//Approved vacations OFFICE
$result777 = mysqli_query($conn,"SELECT sum(total) AS xx FROM vacations WHERE associate = ".$number." and type in ('Half Dock Vacation Day','Dock Vacation') and status='Approved' ");
while($row = mysqli_fetch_array($result777)) {
	$avd=$row['xx'];
	}

$result888 = mysqli_query($conn,"SELECT sum(total) AS yy FROM vacations WHERE associate = ".$number." and type = 'Dock Holiday' and status='Approved' ");
while($row = mysqli_fetch_array($result888)) {
	$asd=$row['yy'];
	}

$result999 = mysqli_query($conn,"SELECT sum(total) AS zz FROM vacations WHERE associate = ".$number." and type in ('Half Dock Personal Day','Dock Personal') and status='Approved' ");
while($row = mysqli_fetch_array($result999)) {
	$apd=$row['zz'];
	}
//office	
$avdays=$vdays-$av;
$asdays=$sdays-$as;
$apdays=$pdays-$ap;
//dock	
$avdaysd=$vdaysd-$avd;
$asdaysd=$sdaysd-$asd;
$apdaysd=$pdaysd-$apd;
//end
if($status==1){
	$stat="Active";
}else{
	$stat="Inactive";	
}
?>
    <div class="layout-content">
        <div class="layout-content-body">
          <div class="title-bar">
		  <h1 class="title-bar-title">
              <span class="d-ib">Associate / Employee Editing: <font color="yellow"><?php echo $name." / ".$number; ?></font></span>
            </h1><p class="title-bar-description"><small>You can edit any associate or employee information:</small></p>
          </div>
			<div class="row gutter-xs">
            <div class="col-xs-6 col-md-7">
              <div class="panel panel-body text-center" data-toggle="match-height">
			  <form class="form form-horizontal" action="" method="POST">
			  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">Associate ID (RO):</label>
                    <div class="col-sm-9">
                      <input readonly id="form-control-1" class="form-control" name="id" type="text" value="<?php echo $zid; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">Associate Name:</label>
                    <div class="col-sm-9">
                      <input id="form-control-1" class="form-control" name="name" type="text" value="<?php echo $name; ?>">
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">Associate Password:</label>
                    <div class="col-sm-9">
                      <input id="form-control-1" class="form-control" name="pass" type="text" value="<?php echo $pass; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-2">Associate Number:</label>
                    <div class="col-sm-9">
                      <input id="form-control-2" class="form-control" name="number" type="text" value="<?php echo $number; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-3">Associate E-mail:</label>
                    <div class="col-sm-9">
                      <input id="form-control-3" class="form-control" name="email" type="email" value="<?php echo $email; ?>">
                    </div>
                  </div>
				 <div class="form-group">
				<?php
				if($reports==''){
					$report_name="Not Assigned";
					}else{
					$result5 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number = '$reports' ");
						while($rowz = mysqli_fetch_array($result5)) {
						$report_name=$rowz['a_name'];	
						}
					}
				?>
                    <label class="col-sm-3 control-label" for="form-control-6">Reports To:</label>
                    <div class="col-sm-9">
					  <select required name="reports" id="form-control-6" class="form-control">
					  <option value="<?php echo $reports; ?>"><?php echo $report_name; ?></option>
						<?php
						$result3 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number <> '$number' ORDER BY a_name ASC");
						while($row = mysqli_fetch_array($result3)) {
						echo "<option value='".$row['a_number']."'><font color='yellow'>".$row['a_name']."</font></option>";
						}
						?>
					</select>
                    </div>
                  </div>
				  <div class="form-group">
				<?php
				if($reports2==''){
					$report_name="Not Assigned";
					}else{
					$result5 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number = '$reports2' ");
						while($rowz = mysqli_fetch_array($result5)) {
						$report_name=$rowz['a_name'];	
						}
					}
				?>
                    <label class="col-sm-3 control-label" for="form-control-6">Second Approver:</label>
                    <div class="col-sm-9">
					  <select required name="reports2" id="form-control-6" class="form-control">
					  <option value="<?php echo $reports; ?>"><?php echo $report_name; ?></option>
						<?php
						$result3 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number <> '$number' ORDER BY a_name ASC");
						while($row = mysqli_fetch_array($result3)) {
						echo "<option value='".$row['a_number']."'><font color='yellow'>".$row['a_name']."</font></option>";
						}
						?>
					</select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-6">Associate Status:</label>
                    <div class="col-sm-9">
                      <select required name="status" id="form-control-6" class="form-control">
						<option value="<?php echo $status; ?>"><?php echo $stat; ?></option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                      </select>
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-6">Associate Dept:</label>
                    <div class="col-sm-9">
					<select name="dep" id="form-control-6" class="form-control">
					  <option value="<?php echo $dep; ?>"><?php echo $dep; ?></option>
						<option value="Inventory Control">Inventory Control</option>
						<option value="Billing">Billing</option>
						<option value="Receiving Office">Receiving Office</option>
						<option value="Receiving Dock">Receiving Dock</option>
						<option value="Shipping">Shipping</option>
						<option value="Human Resources">Human Resources</option>
						<option value="Quality">Quality</option>
						<option value="SAP Power User">SAP Power User</option>
						<option value="Safety">Safety</option>
						<option value="Maintenance">Maintenance</option>
						<option value="DT Office">DT Office</option>
						<option value="DT Shipping">DT Shipping</option>
						<option value="MRT Receiving">MRT Receiving</option>
						<option value="MRT Shipping">MRT Shipping</option>
					</select>
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-6">Associate Position:</label>
                    <div class="col-sm-9">
					 <select name="pos" id="form-control-6" class="form-control">
					  <option value="<?php echo $pos; ?>"><?php echo $pos; ?></option>
						<option value="Warehouse Associate">Warehouse Associate</option>
						<option value="Transportation Clerk">Transportation Clerk</option>
						<option value="Operations Supervisor">Operations Supervisor</option>
						<option value="Operations Manager">Operations Manager</option>
						<option value="Senior Operations Manager">Senior Operations Manager</option>
						<option value="Coordinator">Coordinator</option>
						<option value="Lead Transportation Clerk">Lead Transportation Clerk</option>
						<option value="Lead Warehouse">Lead Warehouse</option>
					</select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-3">Hire Date:</label>
                    <div class="col-sm-9">
					  <input class="form-control" name="hiredate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="yyyy-mm-dd" data-date-autoclose="true" value="<?php echo $hiredate; ?>">
					</div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-8">Comments:</label>
                    <div class="col-sm-9">
                      <textarea id="form-control-8" name="comments" class="form-control" rows="3"><?php echo $comments; ?></textarea>
                    </div>
                  </div>
				  <button class="btn btn-info" name="empedit" type="submit">Save Changes</button>
                </form>
              </div>
            </div>
			<div class="col-md-5">
            <div class="col-xs-12 col-md-12">
              <div class="panel panel-body text-center" data-toggle="match-height">
			  <h4 align="center">Associates Available Days:</h4>
			  <form class="form form-horizontal" action="" method="POST">
			  <input hidden name="id" type="text" value="<?php echo $zid; ?>">
			  - - - - - - <font color="yellow"><b>OFFICE</b></font> - - - - - - <br><br>
			  <div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="yellow">Office</font> Vacation Days:</label>
                    <div class="col-sm-8">
                      <input id="form-control-1" class="form-control" name="vdays" type="number" value="<?php echo $vdays; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="yellow">Office</font> Personal Days:</label>
                    <div class="col-sm-8">
                      <input id="form-control-1" class="form-control" name="pdays" type="number" value="<?php echo $pdays; ?>">
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="yellow">Office</font> Sick Days:</label>
                    <div class="col-sm-8">
                      <input id="form-control-1" class="form-control" name="sdays" type="number" value="<?php echo $sdays; ?>">
                    </div>
                  </div>
				  - - - - - - <font color="cyan"><b>DOCK</b></font> - - - - - - <br><br>
				  <div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="cyan">Dock</font> Vacation Days:</label>
                    <div class="col-sm-8">
                      <input id="form-control-1" class="form-control" name="vdaysd" type="number" value="<?php echo $vdaysd; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="cyan">Dock</font> Personal Days:</label>
                    <div class="col-sm-8">
                      <input id="form-control-1" class="form-control" name="pdaysd" type="number" value="<?php echo $pdaysd; ?>">
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="cyan">Dock</font> Holiday Days:</label>
                    <div class="col-sm-8">
                      <input id="form-control-1" class="form-control" name="sdaysd" type="number" value="<?php echo $sdaysd; ?>">
                    </div>
                  </div>
				  <button class="btn btn-info" name="daysedit" type="submit">Save Available Days</button>
                </form>
				<br><br>
				<h4 align="center"><font color="cyan">Available Days Balance:</font></h4>
				<div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="cyan">OFFICE</font> Vacation Days:</label>
                    <div class="col-sm-2">
                      <input readonly id="form-control-1" class="form-control" type="text" value="<?php echo $avdays; ?>">
                    </div>
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="yellow">DOCK</font> Vacation Days:</label>
                    <div class="col-sm-2">
                      <input readonly id="form-control-1" class="form-control" type="text" value="<?php echo $avdaysd; ?>">
                    </div>
                </div><br>
				<div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="cyan">OFFICE</font> Personal Days:</label>
                    <div class="col-sm-2">
                      <input readonly id="form-control-1" class="form-control" type="text" value="<?php echo $apdays; ?>">
                    </div>
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="yellow">DOCK</font> Personal Days:</label>
                    <div class="col-sm-2">
                      <input readonly id="form-control-1" class="form-control" type="text" value="<?php echo $apdaysd; ?>">
                    </div>
                </div><br>
				<div class="form-group">
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="cyan">OFFICE</font> Sick Days:</label>
                    <div class="col-sm-2">
                      <input readonly id="form-control-1" class="form-control" type="text" value="<?php echo $asdays; ?>">
                    </div>
                    <label class="col-sm-4 control-label" for="form-control-1"><font color="yellow">DOCK</font> Holiday Days:</label>
                    <div class="col-sm-2">
                      <input readonly id="form-control-1" class="form-control" type="text" value="<?php echo $asdaysd; ?>">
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