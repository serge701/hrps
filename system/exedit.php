<?php 
include'head.php'; 
include '../conex.php';

//Submit Edit associate:
if(isset($_POST['empedit'])){
$id=$_POST['id'];		
$namez=$_POST['name'];
$numberz=$_POST['number'];
$statusz=$_POST['status'];
$datez=date('Y-m-d H:i:s');

$sql = "UPDATE associates SET a_name='".$namez."', a_number='".$numberz."', a_status='".$statusz."', last_edited_by='".$user."', last_edited_date='".$datez."' WHERE id='".$id."'";

	if (mysqli_query($conn, $sql)) {
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "External changes saved succesfully!.",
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
$number=$row['a_number'];
$status=$row['a_status'];
}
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
              <span class="d-ib">External Editing: <font color="yellow"><?php echo $name." / ".$number; ?></font></span>
            </h1><p class="title-bar-description"><small>You can edit any associate or employee information:</small></p>
          </div>
			<div class="row gutter-xs">
            <div class="col-xs-6 col-md-6">
              <div class="panel panel-body text-center" data-toggle="match-height">
			  <form class="form form-horizontal" action="" method="POST">
			  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">External ID (RO):</label>
                    <div class="col-sm-9">
                      <input readonly id="form-control-1" class="form-control" name="id" type="text" value="<?php echo $zid; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-1">External Name:</label>
                    <div class="col-sm-9">
                      <input id="form-control-1" class="form-control" name="name" type="text" value="<?php echo $name; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-2">External Number:</label>
                    <div class="col-sm-9">
                      <input id="form-control-2" class="form-control" name="number" type="text" value="<?php echo $number; ?>">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-sm-3 control-label" for="form-control-6">External Status:</label>
                    <div class="col-sm-9">
                      <select required name="status" id="form-control-6" class="form-control">
						<option value="<?php echo $status; ?>"><?php echo $stat; ?></option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                      </select>
                    </div>
                  </div>
				  <button class="btn btn-info" name="empedit" type="submit">Save Changes</button>
                </form>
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