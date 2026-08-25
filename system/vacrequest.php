<?php 
include'head.php'; 
include '../conex.php';

//VACATION DAY REQUEST
if(isset($_POST['vacation'])){
$from=$_POST['from'];
$to=$_POST['to'];
$comments=$_POST['comments'];
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO vacations (type, associate, fromz, toz, creation_date, comments) VALUES ('Vacation', '$user', '$from', '$to', '$date', '$comments')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Vacation period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}

}
//PERSONAL DAY REQUEST
if(isset($_POST['personal'])){
$from=$_POST['from'];
$to=$_POST['to'];
$comments=$_POST['comments'];
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO vacations (type, associate, fromz, toz, creation_date, comments) VALUES ('Personal', '$user', '$from', '$to', '$date', '$comments')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Personal vacation period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}

}

//SICK DAY REQUEST
if(isset($_POST['sick'])){
$from=$_POST['from'];
$to=$_POST['to'];
$comments=$_POST['comments'];
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO vacations (type, associate, fromz, toz, creation_date, comments) VALUES ('Sick', '$user', '$from', '$to', '$date', '$comments')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Sick vacation period request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}

}

if(isset($_POST['half'])){
$halfdate=$_POST['halfdate'];
$comments=$_POST['comments'];
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO vacations (type, associate, fromz, creation_date, comments) VALUES ('Half Day', '$user', '$halfdate', '$date', '$comments')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "Half day request sent to approval process!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}

}
?>
    <div class="layout-content">
        <div class="layout-content-body">
          <div class="title-bar">
		  <h1 class="title-bar-title">
              <span class="d-ib">Request Vacation Period or Half a Day</span>
            </h1>
            <p class="title-bar-description">
              <small>You can request Vacation Period or Half a Day here, your supervisor may need to approve:</small>
            </p>
          </div>
		  <div class="row gutter-xs">
            <div class="col-xs-12 col-md-6">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="yellow">Request Vacation Period</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date range for your vacation period (For single day select same day twice):</p>
                <div class="input-group input-daterange" data-provide="datepicker" data-date-autoclose="true" data-date-format="dd-M-yyyy">
                  <input required class="form-control" type="text" value="01-Jan-2020" name="from">
                  <span class="input-group-addon">to</span>
                  <input class="form-control" type="text" value="01-Jan-2020" name="to">
                </div>
				<div class="form-group">
                    <br><label for="email-1">Comments (optional):</label>
                    <textarea id="form-control-8" name="comments" class="form-control" rows="3"></textarea>
                </div>
				<button class="btn btn-warning" name="vacation" type="submit">Send Vacation Period Request</button>
				</form>
              </div>
            </div>
            <div class="col-xs-12 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5><font color="cyan">Request Half a Day Off</font></h5>
				<form action="" method="POST">
                <p class="small text-muted">Select the date of your Half Day Off <font color="red">*</font>:</p>
                <div class="input-with-icon">
                  <input required class="form-control" name="halfdate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="dd-M-yyyy" data-date-autoclose="true" >
                  <span class="icon icon-calendar input-icon"></span>
                </div>
				<div class="form-group">
                    <br><label for="email-1">Comments (optional):</label>
                    <textarea id="form-control-8" name="comments" class="form-control" rows="3"></textarea>
                </div>
				<button class="btn btn-info" name="half" type="submit">Send Half Day Request</button>
				</form>
              </div>
            </div>
			<div class="col-xs-12 col-md-3">
              <div class="panel panel-body text-center" data-toggle="match-height">
                <h5>Information:</h5>
				<?php 
				$result8 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number = '$user' ");
					while($row = mysqli_fetch_array($result8)) {
					$reports=$row['reports'];
					}
				if($reports==''){
					$approver="<font color='yellow'>Not Assigned,<br>(Please ask your HR coordinator to register your supervisor in the system).</font>";
					}else{
					$result9 = mysqli_query($conn,"SELECT * FROM associates WHERE a_number = '$reports' ");
						while($rowz = mysqli_fetch_array($result9)) {
						$approver="<font color='#00ff00'>".$rowz['a_name']."</font>";	
						}
					}	
				?>
                <p class="small text-muted">Today Date & Time: <br><font color="Yellow"><?php echo date('d-M-Y H:i:s'); ?></font></p>
                <p class="small text-muted">Supervisor/Approver: <br><?php echo $approver; ?></p>
				
              </div>
            </div>
          </div>
        </div>
	</div>
<?php 
include 'foot.php'; ?>