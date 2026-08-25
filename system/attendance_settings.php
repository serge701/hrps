<?php 
include'head.php'; 
include '../conex.php';

if(isset($_POST['submit'])){
$sdur=$_POST['sduration'];
$smes=$_POST['smes'];
$udur=$_POST['uduration'];
$umes=$_POST['umes'];
$span=$_POST['span'];
$datez=date('F j, Y h:i:s a');

$sql2 = "UPDATE attendance_settings SET sduration='".$sdur."', stext='".$smes."', uduration='".$udur."', utext='".$umes."', span='".$span."' ";

	if (mysqli_query($conn, $sql2)) {
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "Changes Saved!.",
	text: "Saved on '.$datez.'",
	showConfirmButton: false,
	timer: 2500
	})
	</script>';
	} else {
	$_SESSION['msg']='Error saving to DB.';
	echo "Error: " . $sql2 . "<br>" . mysqli_error($conn);
	}
}

$result = mysqli_query($conn,"SELECT * FROM attendance_settings");
while ($row = mysqli_fetch_assoc($result)) 
{
$sdur1=$row['sduration'];
$smes1=$row['stext'];
$udur1=$row['uduration'];
$umes1=$row['utext'];
$span1=$row['span'];
}
?>
      <div class="layout-content">
        <div class="layout-content-body">
          <div class="title-bar">
		  <h1 class="title-bar-title">
              <span class="d-ib">Time & Attendance General Settings</span>
            </h1>
            <p class="title-bar-description">
              <small>Set or update time & attendance settings for HRPS:</small>
            </p>
          </div>
        </div>
		<div class="row">
            <div class="col-md-8">
              <div class="demo-form-wrapper">
                <form class="form form-horizontal" method="POST" action="">
                  <div class="form-group">
                    <label class="col-sm-6 control-label" for="form-control-3"><font color="Lime">Successful</font> check notification duration (in Seconds):</label>
                    <div class="col-sm-6">
                      <input id="form-control-3" name="sduration" class="form-control" type="number" value="<?php echo $sdur1; ?>" placeholder="In seconds, ie: 1.5">
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-6 control-label" for="form-control-3"><font color="Lime">Successful</font> check notification text:</label>
                    <div class="col-sm-6">
                      <input id="form-control-3" name="smes" class="form-control" type="text" value="<?php echo $smes1; ?>" placeholder="ie: Check Success!.">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-6 control-label" for="form-control-3"><font color="red">Un-successful</font> check notification duration (in seconds):</label>
                    <div class="col-sm-6">
                      <input id="form-control-3" name="uduration" class="form-control" type="number" value="<?php echo $udur1; ?>"placeholder="In seconds, ie: 3">
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-6 control-label" for="form-control-3"><font color="red">Un-successful</font> check notification text:</label>
                    <div class="col-sm-6">
                      <input id="form-control-3" name="umes" class="form-control" type="text" value="<?php echo $umes1; ?>"placeholder="Associate not found or inactive!.">
                    </div>
                  </div>
				  <div class="form-group">
                    <label class="col-sm-6 control-label" for="form-control-3"><font color="yellow">Safe time</font> between checks (in seconds):</label>
                    <div class="col-sm-6">
                      <input id="form-control-3" name="span" class="form-control" type="text" value="<?php echo $span1; ?>"placeholder="In seconds, ie: 1800">
                    </div>
                  </div>
                  <!--<div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-6">Select</label>
                    <div class="col-sm-9">
                      <select id="form-control-6" class="form-control">
                        <option value="c-plus-plus">C++</option>
                        <option value="css">CSS</option>
                        <option value="java">Java</option>
                        <option value="javascript">JavaScript</option>
                        <option value="php">PHP</option>
                        <option value="python">Python</option>
                        <option value="ruby">Ruby</option>
                      </select>
                    </div>
                  </div>-->
                <!--<div class="form-group">
                    <label class="col-sm-3 control-label">Active or Inactive?</label>
                    <div class="col-sm-9">
                      <div class="checkbox">
                        <label>
                          <input type="checkbox" name="mode" checked="checked"> Time & Attendance Module ON?
                        </label>
                    </div>
                  </div>
				</div>-->
				<div class="col-sm-3">	
				<button class="btn btn-info" name="submit" type="submit">Save Changes</button>
				</div>
			</form>
          </div>
		</div>
      </div>
	</div>
<?php 
include 'foot.php'; ?>