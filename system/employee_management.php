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

if(isset($_POST['newa'])){
$name=$_POST['name'];
$number=$_POST['number'];
$pass=$_POST['pass'];
$email=$_POST['email'];
$type=$_POST['type'];
$hiredate=$_POST['hiredate'];
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO associates (a_number, a_password, a_status, a_name, a_email, a_role, hire_date) VALUES ('$number', '$pass', '1', '$name', '$email', '$type', '$hiredate')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "New associate added successfully!",
				showConfirmButton: false,
				timer: 4000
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
          <div class="modal-header bg-info">
            <h4 class="modal-title">Add new associate:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
              <div class="form-group">
                <label class="control-label">Associate SSO:</label>
                <input class="form-control" type="text" name="number" required>
              </div>
			  <div class="form-group">
                <label class="control-label">Associate Password:</label>
                <input class="form-control" type="text" name="pass" required>
              </div>
              <div class="form-group">
                <label class="control-label">Associate Name:</label>
                <input class="form-control" type="text" name="name" required>
              </div>
              <div class="form-group">
                <label class="control-label">Associate E-mail:</label>
                <input class="form-control" type="text" name="email" required>
              </div>
			  <div class="form-group">
                    <label class="control-label">User Type:</label>
                    
                      <select id="form-control-21" class="custom-select" name="type" required>
                        <option value="">Select User Type...</option>
                        <option value="User">General User</option>
						<option value="Admin">Administrator or HR</option>
                      </select>
               </div>
			   <div class="form-group">
                    <label class="control-label">Hire Date:</label>
                    <input required class="form-control" name="hiredate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="yyyy-mm-dd" data-date-autoclose="true" >
               </div>
              <button class="btn btn-info btn-block btn-next" name="newa" type="submit">Add Associate</button>
            </form>
          </div>
        </div>
    </div>
</div>			
<div class="layout-content">
	<div class="layout-content-body">
        <div class="title-bar">
            <h1 class="title-bar-title">
              <span class="d-ib">Associates Management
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
				  <button class="btn btn-info btn-sm btn-labeled" data-toggle="modal" data-target="#AddNewEmployee" type="button">
                  <span class="btn-label">
                  <span class="icon icon-user-plus icon-lg icon-fw"></span>
                  </span>Add New Associate</button>
					</div>
					<div class="card-body">
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>Pic / ID</th>
						  <th>Associate # / Name</th>
						  <th>Status</th>
						  <th>E-mail</th>
						  <th>Department</th>
						  <th>Role</th>
						  <th>Last Login</th>
						  <th>Hire Date</th>
						  <th>Actions</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						$result = mysqli_query($conn,"SELECT * FROM associates WHERE id and shift <> 'External' ORDER BY id DESC");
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
						<td><img src="<?php echo htmlspecialchars(avatar_thumb_url($row['avatar']), ENT_QUOTES, 'UTF-8'); ?>" width="25">  <?php echo $row['id']; ?></td>
						<td><?php echo $row['a_number']." / ".$row['a_name']; ?></td>
						<td><span class="badge badge-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
						<td><?php echo $row['a_email']; ?></td>
						<td><?php echo $row['a_department']; ?></td>
						<td><?php echo $row['a_role']; ?></td>
						<td><?php echo $row['a_lastlogin']; ?></td>
						<td><?php echo $row['hire_date']; ?></td>
						<td><a href="empedit.php?id=<?php echo $row['id']; ?>"><button class="btn btn-warning btn-icon sq-24" type="button"><span class="icon icon-pencil"></span></button></a></td>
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
