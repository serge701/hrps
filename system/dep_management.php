<?php 
include 'head.php'; 
include '../conex.php';

if(isset($_POST['newa'])){
$dep=$_POST['dep'];
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO departments (dep1) VALUES ('$dep')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "New department added successfully!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
}else{
	echo "Error updating record: " . $conn->error;
}
}

if(isset($_POST['newa2'])){
$pos=$_POST['dep'];
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO positions (pos1) VALUES ('$pos')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "New position added successfully!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
}else{
	echo "Error updating record: " . $conn->error;
}

}

if(isset($_POST['delete'])){
$id=$_POST['id'];
$datez=date('F - d - D H:i:s');

$sql = "DELETE FROM departments WHERE id='".$id."'";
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

if(isset($_POST['delete2'])){
$id=$_POST['id'];
$datez=date('F - d - D H:i:s');

$sql = "DELETE FROM positions WHERE id='".$id."'";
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
<div id="AddNewEmployee" tabindex="-1" role="dialog" class="modal fade">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-info">
            <h4 class="modal-title">Add new department:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
              <div class="form-group">
                <label class="control-label">Department:</label>
                <input class="form-control" type="text" name="dep" required>
              </div>
              <button class="btn btn-info btn-block btn-next" name="newa" type="submit">Add Department</button>
            </form>
          </div>
        </div>
    </div>
</div>
<div id="AddNewEmployee2" tabindex="-1" role="dialog" class="modal fade">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header bg-info">
            <h4 class="modal-title">Add new position:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
              <div class="form-group">
                <label class="control-label">Position:</label>
                <input class="form-control" type="text" name="dep" required>
              </div>
              <button class="btn btn-info btn-block btn-next" name="newa2" type="submit">Add Position</button>
            </form>
          </div>
        </div>
    </div>
</div>			
<div class="layout-content">
	<div class="layout-content-body">
        <div class="title-bar">
            <h1 class="title-bar-title">
              <span class="d-ib">Departments & Position Management
                <small> Penske LIDC</small>
              </span>
            </h1>
            <p class="title-bar-description">
              
            </p>
        </div>
        <div class="row gutter-xs">
            <div class="col-xs-6">
				<div class="card">
					<div class="card-header">
						<div class="card-actions">
						<button type="button" class="card-action card-toggler" title="Collapse"></button>
						<button type="button" class="card-action card-reload" title="Reload"></button>
						<button type="button" class="card-action card-remove" title="Remove"></button>
						</div>
				  <button class="btn btn-success btn-sm btn-labeled" data-toggle="modal" data-target="#AddNewEmployee" type="button">
                  <span class="btn-label">
                  <span class="icon icon-user-plus icon-lg icon-fw"></span>
                  </span>Add New Department</button>
					</div>
					<div class="card-body">
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>ID</th>
						  <th>Department</th>
						  <th>Delete</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						$i=1;
						$result = mysqli_query($conn,"SELECT * FROM departments WHERE id ORDER BY id ASC");
						while($row = mysqli_fetch_array($result)) {
						?>
						<tr>
						<td><?php echo $i; ?></td>
						<td><?php echo $row['dep1']; ?></td>
						<td><form action="" method="POST"><input type="text" name="id" value="<?php echo $row['id']; ?>" hidden><button class="btn btn-danger btn-icon sq-24" name="delete" type="submit"><span class="icon icon-user-times"></span></button></form></td>
						</tr>
						<?php
						$i++;
						}
						mysqli_close($conn); ?>
						</tbody>
					</table>
					</div>
				</div>
            </div>
			<div class="col-xs-6">
				<div class="card">
					<div class="card-header">
						<div class="card-actions">
						<button type="button" class="card-action card-toggler" title="Collapse"></button>
						<button type="button" class="card-action card-reload" title="Reload"></button>
						<button type="button" class="card-action card-remove" title="Remove"></button>
						</div>
				  <button class="btn btn-primary btn-sm btn-labeled" data-toggle="modal" data-target="#AddNewEmployee2" type="button">
                  <span class="btn-label">
                  <span class="icon icon-user-plus icon-lg icon-fw"></span>
                  </span>Add New Position</button>
					</div>
					<div class="card-body">
					<table id="demo-datatables-buttons-3" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>ID</th>
						  <th>Position</th>
						  <th>Delete</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						include '../conex.php';
						$y=1;
						$result = mysqli_query($conn,"SELECT * FROM positions WHERE id ORDER BY id ASC");
						while($row = mysqli_fetch_array($result)) {
						?>
						<tr>
						<td><?php echo $y; ?></td>
						<td><?php echo $row['pos1']; ?></td>
						<td><form action="" method="POST"><input type="text" name="id" value="<?php echo $row['id']; ?>" hidden><button class="btn btn-danger btn-icon sq-24" name="delete2" type="submit"><span class="icon icon-user-times"></span></button></form></td>
						</tr>
						<?php
						$y++;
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
