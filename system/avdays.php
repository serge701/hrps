<?php 
include 'head.php'; 
?>	
<div class="layout-content">
	<div class="layout-content-body">
        <div class="title-bar">
            <h1 class="title-bar-title">
              <span class="d-ib"><font color="yellow">Available Days Report</font>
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
					</div>
					<div class="card-body">
					<table id="demo-datatables-buttons-1" class="table table-striped table-nowrap dataTable" cellspacing="0" width="100%">
						<thead>
						  <tr>
						  <th>Associate # / Name</th>
						  <th>Status</th>
						  <th><font color="cyan">Off.Vac.</font></th>
						  <th><font color="cyan">Off.Sick.</font></th>
						  <th><font color="cyan">Off.Per.</font></th>
						  <th><font color="cyan">Off.Hol.</font></th>
						  <th><font color="yellow">Dock Vac.</font></th>
						  <th><font color="yellow">Dock Sick</font></th>
						  <th><font color="yellow">Dock Per.</font></th>
						  </tr>
						</thead>
						<tbody>
						<?php
						
						$result = mysqli_query($conn,"SELECT * FROM associates WHERE shift <> 'External' ORDER BY a_name DESC");
						while($row = mysqli_fetch_array($result)) {
						$associatez=$row['a_number'];
						$nombrez=$row['a_name'];
						if($row['a_status']==1){
						$status="Active";	
						$badge="success";
						}else{
						$status="Inactive";
						$badge="warning";
						}
						//Approved vacations OFFICE
						$result7 = mysqli_query($conn,"SELECT sum(total) AS x FROM vacations WHERE associate = '$associatez' and type = 'Vacation' and status='Approved' ");
						while($row = mysqli_fetch_array($result7)) {
							$av=$row['x'];
							}

						$result9 = mysqli_query($conn,"SELECT sum(total) AS y FROM vacations WHERE associate = '$associatez' and type = 'Sick' and status='Approved' ");
						while($row = mysqli_fetch_array($result9)) {
							$as=$row['y'];
							}

						$result10 = mysqli_query($conn,"SELECT sum(total) AS z FROM vacations WHERE associate = '$associatez' and type in ('Personal', 'Half Office Personal Day') and status='Approved' ");
						while($row = mysqli_fetch_array($result10)) {
							$ap=$row['z'];
							}
							
						//ohdays
						$result1oh = mysqli_query($conn,"SELECT sum(total) AS zoh FROM vacations WHERE associate = '$associatez' and type = 'Office Holiday' and status='Approved' ");
						while($row = mysqli_fetch_array($result1oh)) {
							$oh=$row['zoh'];
							}
						//	ohdays	
							
						//Approved vacations DOCK
						$result777 = mysqli_query($conn,"SELECT sum(total) AS xx FROM vacations WHERE associate = '$associatez' and type in ('Half Dock Vacation Day','Dock Vacation') and status='Approved' ");
						while($row = mysqli_fetch_array($result777)) {
							$avd=$row['xx'];
							}

						$result888 = mysqli_query($conn,"SELECT sum(total) AS yy FROM vacations WHERE associate = '$associatez' and type = 'Dock Holiday' and status='Approved' ");
						while($row = mysqli_fetch_array($result888)) {
							$asd=$row['yy'];
							}

						$result999 = mysqli_query($conn,"SELECT sum(total) AS zz FROM vacations WHERE associate = '$associatez' and type in ('Half Dock Personal Day','Dock Personal') and status='Approved' ");
						while($row = mysqli_fetch_array($result999)) {
							$apd=$row['zz'];
							}
						$result1f = mysqli_query($conn,"SELECT * FROM associates WHERE a_number = '$associatez' ");
						while($row = mysqli_fetch_array($result1f)) {
						$user_name=$row['a_name'];
						$user_img=$row['avatar'];
						$user_type=$row['a_role'];
						$approver=$row['reports'];
						$approver2=$row['reports2'];
						$email=$row['a_email'];
						//office
						$vdays=$row['v_days'];
						$pdays=$row['p_days'];
						$sdays=$row['s_days'];
						$ohdays=$row['h_days'];
						//dock
						$vdaysd=$row['v_daysd'];
						$pdaysd=$row['p_daysd'];
						$sdaysd=$row['s_daysd'];
						}	
							
						//office	
						$avdays=$vdays-$av;
						$asdays=$sdays-$as;
						$apdays=$pdays-$ap;
						$ohdayz=$ohdays-$oh;
						//dock	
						$avdaysd=$vdaysd-$avd;
						$asdaysd=$sdaysd-$asd;
						$apdaysd=$pdaysd-$apd;
						?>
						<tr>
						<td><?php echo $nombrez." / ".$associatez; ?></td>
						<td><span class="badge badge-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
						<td><?php echo $avdays; ?></td>
						<td><?php echo $asdays; ?></td>
						<td><?php echo $apdays; ?></td>
						<td><?php echo $ohdayz; ?></td>
						<td><?php echo $avdaysd; ?></td>
						<td><?php echo $asdaysd; ?></td>
						<td><?php echo $apdaysd; ?></td>
						</tr>
						<?php
						}
						mysqli_close($conn);
						?>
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