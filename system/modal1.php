						<div id="modalSignUpSm<?php echo $row['id']; ?>" tabindex="-1" role="dialog" class="modal fade">
						  <div class="modal-dialog modal-sm">
							<div class="modal-content">
							  <div class="modal-header bg-success">
								<h4 class="modal-title">Record Check-Out Time Manually</h4>
							  </div>
							  <div class="modal-body">
								<form Method="POST">
								  <div class="form-group">
								  <label for="appt"><?php echo date('Y-m-d',strtotime($row['datetime'])); ?></label>
									<label for="appt">Choose a time to register check out:</label>
									<input type="time" id="appt" name="appt" min="06:00" max="11:59" required/><br>
									<small><b>NOTE:</b> This change will record as "Manually Edited".</small>
									</div>
								  <button class="btn btn-success btn-block btn-next" type="submit">Record Manually</button>
								</form>
							  </div>
							</div>
						  </div>
						</div>