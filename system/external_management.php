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
$date=date('Y-m-d H:i:s');

$sql = "INSERT INTO associates (a_number, a_status, a_name, shift) VALUES ('$number', '1', '$name', 'External')";

if ($conn->query($sql) === TRUE) {
	echo '<script type="text/javascript">
			Swal.fire({
				position: "center",
				type: "success",
				title: "New external added successfully!",
				showConfirmButton: false,
				timer: 4000
				})
				</script>';
} else {
	echo "Error updating record: " . $conn->error;
}

}
if(isset($_POST['delete'])){
$id=$_POST['id'];
$datez=date('F - d - D H:i:s');

$sql = "DELETE FROM associates WHERE id='".$id."'";

if (mysqli_query($conn, $sql)) {
	echo '<script type="text/javascript">
	Swal.fire({
	position: "center",
	type: "success",
	title: "Deleted External succesfully!.",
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
            <h4 class="modal-title">Add new External:</h4>
          </div>
          <div class="modal-body">
            <form action="" method="POST">
              <div class="form-group">
                <label class="control-label">External SSO:</label>
                <input class="form-control" type="text" name="number" required>
              </div>
              <div class="form-group">
                <label class="control-label">External Name:</label>
                <input class="form-control" type="text" name="name" required>
              </div>
              <button class="btn btn-info btn-block btn-next" name="newa" type="submit">Add External</button>
            </form>
          </div>
        </div>
    </div>
</div>			
<div class="layout-content">
	<div class="layout-content-body">
        <div class="title-bar">
            <h1 class="title-bar-title">
              <span class="d-ib">Externals Management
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
                  </span>Add New External</button>
					</div>
					<div class="card-body">
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>Pic / ID</th>
						  <th>External SSO</th>
						  <th>Name / Description</th>
						  <th>Status</th>
						  <th>Edit</th>
						  <th>Delete</th>
						  </tr>
						</thead>
						<tbody>
						<?php
						$result = mysqli_query($conn,"SELECT * FROM associates WHERE shift = 'External' ORDER BY id DESC");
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
						<td><?php echo $row['a_number']; ?></td>
						<td><?php echo $row['a_name']; ?></td>
						<td><span class="badge badge-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
						<td><a href="exedit.php?id=<?php echo $row['id']; ?>"><button class="btn btn-warning btn-icon sq-24" type="button"><span class="icon icon-pencil"></span></button></a></td>
						<td><form action="" method="POST"><input type="text" name="id" value="<?php echo $row['id']; ?>" hidden><button class="btn btn-danger btn-icon sq-24" name="delete" type="submit"><span class="icon icon-times-circle"></span></button></form></td>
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
