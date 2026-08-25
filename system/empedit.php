<?php
include 'head.php';
// NOTE: head.php already opens the DB connection ($conn) and enforces login
// (it now exits for unauthenticated requests instead of just printing a
// client-side redirect). No need to include conex.php a second time here.

// ---------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------

// Escape everything we echo into HTML.
function h($value) {
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Wherever an avatar is shown small (nav, list tables, this page's own
// preview, the check-in popup), prefer the generated thumbnail over the
// full-size original -- falls back to the full path if no thumbnail
// exists yet (e.g. an avatar that hasn't been touched by the upload
// feature since thumbnails were added).
function avatar_thumb_url($avatarPath) {
	if (!$avatarPath || strpos($avatarPath, 'images/associates/') !== 0) {
		return $avatarPath; // default placeholder or anything unexpected
	}
	$thumbRel = 'images/associates/thumbs/' . pathinfo($avatarPath, PATHINFO_FILENAME) . '.jpg';
	return is_file(__DIR__ . '/' . $thumbRel) ? $thumbRel : $avatarPath;
}

// Sum approved vacation usage of the given types for one associate.
function sum_used($conn, $number, array $types) {
	$placeholders = implode(',', array_fill(0, count($types), '?'));
	$stmt = $conn->prepare("SELECT COALESCE(SUM(total), 0) AS used FROM vacations WHERE associate = ? AND status = 'Approved' AND type IN ($placeholders)");
	$paramTypes = 's' . str_repeat('s', count($types));
	$params = array_merge([$number], $types);
	$stmt->bind_param($paramTypes, ...$params);
	$stmt->execute();
	$row = $stmt->get_result()->fetch_assoc();
	$stmt->close();
	return (float) $row['used'];
}

// Build a "reports to" <select> from a preloaded associate list.
function reports_select($name, $selectedNumber, $allAssociates, $ownNumber) {
	$html = '<select required name="' . $name . '" class="form-control">';
	$html .= '<option value=""' . ($selectedNumber === '' || $selectedNumber === null ? ' selected' : '') . '>Not Assigned</option>';
	foreach ($allAssociates as $a) {
		if ($a['a_number'] == $ownNumber) {
			continue; // an associate can't report to themself
		}
		$sel = ((string) $a['a_number'] === (string) $selectedNumber) ? ' selected' : '';
		$html .= '<option value="' . h($a['a_number']) . '"' . $sel . '>' . h($a['a_name']) . '</option>';
	}
	$html .= '</select>';
	return $html;
}

// ---------------------------------------------------------------------
// Access control: this page edits ANY associate's record (including
// their password and reporting chain), so it must be restricted to
// Admin/HR. Previously the only "protection" was hiding the sidebar
// link for non-admins -- the page itself never checked the role.
// ---------------------------------------------------------------------
$isAdmin = isset($user_type) && $user_type === 'Admin';

// CSRF token for the forms on this page.
if (empty($_SESSION['empedit_csrf'])) {
	$_SESSION['empedit_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['empedit_csrf'];

function csrf_ok() {
	global $csrfToken;
	return isset($_POST['csrf_token']) && hash_equals($csrfToken, $_POST['csrf_token']);
}

// Which associate are we editing? The record id always comes from the
// URL (?id=), never from a posted form value -- that closes the old
// hole where the hidden "id" field in the form could be tampered with
// client-side to update a different record than the one on screen.
$zid = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$feedback = null;  // ['type' => 'success'|'error', 'text' => '...']
$dbError  = false;
$associate = null;

// Display variables filled in below when a record is loaded successfully.
$allAssociates = $departments = $positions = [];

// ---------------------------------------------------------------------
// All database work for this request happens inside this one try block.
// This server's PHP throws mysqli_sql_exception on DB errors (mysqli's
// default report mode since PHP 8.1), so without this, a genuine DB
// problem would otherwise surface as a raw fatal error / stack trace.
// ---------------------------------------------------------------------
try {
	if ($isAdmin && $zid > 0) {

		// -- Save profile fields ---------------------------------------
		if (isset($_POST['empedit'])) {
			if (!csrf_ok()) {
				$feedback = ['type' => 'error', 'text' => 'Your session expired, please reload the page and try again.'];
			} else {
				$namez     = trim($_POST['name'] ?? '');
				$numberz   = trim($_POST['number'] ?? '');
				$emailz    = trim($_POST['email'] ?? '');
				$reportz   = trim($_POST['reports'] ?? '');
				$reportz2  = trim($_POST['reports2'] ?? '');
				$reportz3  = trim($_POST['reports3'] ?? '');
				$statusz   = ($_POST['status'] ?? '') === '1' ? '1' : '0';
				$depz      = trim($_POST['dep'] ?? '');
				$posz      = trim($_POST['pos'] ?? '');
				$hiredatez = trim($_POST['hiredate'] ?? '');
				$commentsz = trim($_POST['comments'] ?? '');
				$newpass   = $_POST['newpassword'] ?? '';
				$datez     = date('Y-m-d H:i:s');

				if ($namez === '' || $numberz === '') {
					$feedback = ['type' => 'error', 'text' => 'Name and Associate Number are required.'];
				} elseif ($emailz !== '' && !filter_var($emailz, FILTER_VALIDATE_EMAIL)) {
					$feedback = ['type' => 'error', 'text' => 'Please enter a valid e-mail address.'];
				} else {
					if ($newpass !== '') {
						// A new password was provided -- update it too.
						// (Still stored/compared as plain text by checklogin.php;
						// see the note in the redesign summary about migrating
						// to password_hash()/password_verify() site-wide.)
						$stmt = $conn->prepare(
							"UPDATE associates SET reports2=?, reports3=?, a_password=?, a_name=?, a_number=?, a_email=?, reports=?, a_department=?, a_position=?, hire_date=?, a_status=?, comments=?, last_edited_by=?, last_edited_date=? WHERE id=?"
						);
						$stmt->bind_param(
							"ssssssssssssssi",
							$reportz2, $reportz3, $newpass, $namez, $numberz, $emailz,
							$reportz, $depz, $posz, $hiredatez, $statusz, $commentsz,
							$user, $datez, $zid
						);
					} else {
						// Leave the password untouched.
						$stmt = $conn->prepare(
							"UPDATE associates SET reports2=?, reports3=?, a_name=?, a_number=?, a_email=?, reports=?, a_department=?, a_position=?, hire_date=?, a_status=?, comments=?, last_edited_by=?, last_edited_date=? WHERE id=?"
						);
						$stmt->bind_param(
							"sssssssssssssi",
							$reportz2, $reportz3, $namez, $numberz, $emailz,
							$reportz, $depz, $posz, $hiredatez, $statusz, $commentsz,
							$user, $datez, $zid
						);
					}
					$stmt->execute();
					$stmt->close();
					$feedback = ['type' => 'success', 'text' => 'Associate changes saved successfully. Saved on ' . $datez];
				}
			}
		}

		// -- Save available days -----------------------------------------
		if (isset($_POST['daysedit'])) {
			if (!csrf_ok()) {
				$feedback = ['type' => 'error', 'text' => 'Your session expired, please reload the page and try again.'];
			} else {
				$dayFields = ['vdays', 'pdays', 'sdays', 'ohdays', 'vdaysd', 'pdaysd', 'sdaysd'];
				$dayValues = [];
				$allNumeric = true;
				foreach ($dayFields as $f) {
					$v = $_POST[$f] ?? '';
					if (!is_numeric($v)) {
						$allNumeric = false;
					}
					$dayValues[$f] = $allNumeric ? (float) $v : 0;
				}

				if (!$allNumeric) {
					$feedback = ['type' => 'error', 'text' => 'Available days must be numbers.'];
				} else {
					$datez = date('Y-m-d H:i:s');
					$stmt = $conn->prepare(
						"UPDATE associates SET h_days=?, v_days=?, p_days=?, s_days=?, v_daysd=?, p_daysd=?, s_daysd=? WHERE id=?"
					);
					$stmt->bind_param(
						"dddddddi",
						$dayValues['ohdays'], $dayValues['vdays'], $dayValues['pdays'], $dayValues['sdays'],
						$dayValues['vdaysd'], $dayValues['pdaysd'], $dayValues['sdaysd'], $zid
					);
					$stmt->execute();
					$stmt->close();
					$feedback = ['type' => 'success', 'text' => 'Associate vacation days saved successfully. Saved on ' . $datez];
				}
			}
		}

		// -- Upload / replace profile photo -------------------------------
		if (isset($_POST['avatarupload'])) {
			if (!csrf_ok()) {
				$feedback = ['type' => 'error', 'text' => 'Your session expired, please reload the page and try again.'];
			} elseif (empty($_FILES['avatar_file']) || $_FILES['avatar_file']['error'] === UPLOAD_ERR_NO_FILE) {
				$feedback = ['type' => 'error', 'text' => 'Please choose a photo to upload.'];
			} else {
				$file = $_FILES['avatar_file'];
				$maxBytes = 3 * 1024 * 1024; // 3MB

				if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
					$feedback = ['type' => 'error', 'text' => 'That image is too large (3MB max).'];
				} elseif ($file['error'] !== UPLOAD_ERR_OK) {
					$feedback = ['type' => 'error', 'text' => 'The upload failed, please try again.'];
				} elseif ($file['size'] > $maxBytes) {
					$feedback = ['type' => 'error', 'text' => 'That image is too large (3MB max).'];
				} else {
					// Never trust the client-provided filename/extension --
					// inspect the actual file content to decide type/extension.
					$imageInfo = @getimagesize($file['tmp_name']);
					$allowedTypes = [
						IMAGETYPE_JPEG => 'jpg',
						IMAGETYPE_PNG  => 'png',
						IMAGETYPE_GIF  => 'gif',
					];

					if ($imageInfo === false || !isset($allowedTypes[$imageInfo[2]])) {
						$feedback = ['type' => 'error', 'text' => 'Please upload a JPG, PNG or GIF image.'];
					} else {
						// Look up the associate's number first, so the stored
						// filename is fully server-controlled (no path traversal).
						$stmt = $conn->prepare("SELECT a_number, avatar FROM associates WHERE id = ?");
						$stmt->bind_param("i", $zid);
						$stmt->execute();
						$assocRow = $stmt->get_result()->fetch_assoc();
						$stmt->close();

						if (!$assocRow) {
							$feedback = ['type' => 'error', 'text' => 'Associate not found.'];
						} else {
							$safeNumber = preg_replace('/[^A-Za-z0-9_-]/', '', $assocRow['a_number']);
							$destDir = __DIR__ . '/images/associates/';
							$thumbDir = $destDir . 'thumbs/';
							$saved = false;
							$newAvatarPath = null;

							if (extension_loaded('gd')) {
								// Re-encode every upload as JPEG, capped at 1200px on
								// the long edge, plus a 200x200 cropped thumbnail for
								// anywhere the photo is shown small (nav, list
								// tables, the check-in popup) -- so those stop
								// downloading a multi-MB original for a 25px icon.
								$creators = [
									IMAGETYPE_JPEG => 'imagecreatefromjpeg',
									IMAGETYPE_PNG  => 'imagecreatefrompng',
									IMAGETYPE_GIF  => 'imagecreatefromgif',
								];
								$src = @($creators[$imageInfo[2]])($file['tmp_name']);

								if ($src) {
									$origW = imagesx($src);
									$origH = imagesy($src);

									$maxFull = 1200;
									$scale = min(1, $maxFull / max($origW, $origH));
									$fullW = max(1, (int) round($origW * $scale));
									$fullH = max(1, (int) round($origH * $scale));
									$fullImg = imagecreatetruecolor($fullW, $fullH);
									imagefill($fullImg, 0, 0, imagecolorallocate($fullImg, 255, 255, 255));
									imagecopyresampled($fullImg, $src, 0, 0, 0, 0, $fullW, $fullH, $origW, $origH);

									$newFilename = $safeNumber . '.jpg';
									$destPath = $destDir . $newFilename;
									$newAvatarPath = 'images/associates/' . $newFilename;
									$saved = imagejpeg($fullImg, $destPath, 85);
									imagedestroy($fullImg);

									if ($saved) {
										@mkdir($thumbDir, 0755, true);
										$side = min($origW, $origH);
										$cropX = (int) (($origW - $side) / 2);
										$cropY = (int) (($origH - $side) / 2);
										$thumbSize = 200;
										$thumbImg = imagecreatetruecolor($thumbSize, $thumbSize);
										imagefill($thumbImg, 0, 0, imagecolorallocate($thumbImg, 255, 255, 255));
										imagecopyresampled($thumbImg, $src, 0, 0, $cropX, $cropY, $thumbSize, $thumbSize, $side, $side);
										imagejpeg($thumbImg, $thumbDir . $newFilename, 80);
										imagedestroy($thumbImg);
									}
									imagedestroy($src);
								}
							}

							if (!$saved) {
								// GD unavailable, or decoding failed -- fall back to
								// storing the upload as-is (no resize/thumbnail),
								// same as before this optimization existed.
								if (!extension_loaded('gd')) {
									error_log('empedit.php avatar upload: GD extension not available, storing original file unresized.');
								}
								$ext = $allowedTypes[$imageInfo[2]];
								$newFilename = $safeNumber . '.' . $ext;
								$destPath = $destDir . $newFilename;
								$newAvatarPath = 'images/associates/' . $newFilename;
								$saved = move_uploaded_file($file['tmp_name'], $destPath);
							}

							if ($saved) {
								$stmt = $conn->prepare("UPDATE associates SET avatar = ?, last_edited_by = ?, last_edited_date = ? WHERE id = ?");
								$datez = date('Y-m-d H:i:s');
								$stmt->bind_param("sssi", $newAvatarPath, $user, $datez, $zid);
								$stmt->execute();
								$stmt->close();

								// Clean up a stale full-size file left over from a
								// previous upload that used a different extension
								// (the thumbnail's filename never changes, so it's
								// simply overwritten in place each time).
								$oldAvatar = $assocRow['avatar'];
								if ($oldAvatar && $oldAvatar !== $newAvatarPath && strpos($oldAvatar, 'images/associates/') === 0) {
									$oldFull = $destDir . basename($oldAvatar);
									if (is_file($oldFull)) {
										@unlink($oldFull);
									}
								}
								$feedback = ['type' => 'success', 'text' => 'Photo updated successfully.'];
							} else {
								$moveErr = error_get_last();
								error_log(
									'empedit.php avatar save failed: dest_dir=' . $destDir
									. ' reason=' . ($moveErr['message'] ?? 'unknown')
								);
								$feedback = ['type' => 'error', 'text' => 'Could not save the uploaded photo.'];
							}
						}
					}
				}
			}
		}
	}

	// -- Load the associate record (fresh, so any change above shows) ----
	if ($zid > 0) {
		$stmt = $conn->prepare("SELECT * FROM associates WHERE id = ?");
		$stmt->bind_param("i", $zid);
		$stmt->execute();
		$associate = $stmt->get_result()->fetch_assoc();
		$stmt->close();
	}

	// -- Everything needed to render the form, computed up front ----------
	if ($isAdmin && $associate) {
		$name      = $associate['a_name'];
		$number    = $associate['a_number'];
		$email     = $associate['a_email'];
		$status    = $associate['a_status'];
		$dep       = $associate['a_department'];
		$pos       = $associate['a_position'];
		$hiredate  = $associate['hire_date'];
		$reports   = $associate['reports'];
		$reports2  = $associate['reports2'];
		$reports3  = $associate['reports3'];
		$comments  = $associate['comments'];
		$vdays     = $associate['v_days'];
		$pdays     = $associate['p_days'];
		$sdays     = $associate['s_days'];
		$ohdays    = $associate['h_days'];
		$vdaysd    = $associate['v_daysd'];
		$pdaysd    = $associate['p_daysd'];
		$sdaysd    = $associate['s_daysd'];
		$avatarSrc = avatar_thumb_url($associate['avatar'] ?: 'img/3002121059.jpg'); // site-wide default placeholder photo

		// Leave balances (approved usage against the allotted days).
		$av  = sum_used($conn, $number, ['Vacation', 'Half Office Vacation Day']);
		$as_ = sum_used($conn, $number, ['Sick']);
		$ap  = sum_used($conn, $number, ['Personal', 'Half Office Personal Day']);
		$oh  = sum_used($conn, $number, ['Office Holiday']);
		$avd = sum_used($conn, $number, ['Half Dock Vacation Day', 'Dock Vacation']);
		$asd = sum_used($conn, $number, ['Dock Holiday']);
		$apd = sum_used($conn, $number, ['Half Dock Personal Day', 'Dock Personal']);

		$avdays  = $vdays  - $av;
		$asdays  = $sdays  - $as_;
		$apdays  = $pdays  - $ap;
		$ohdayz  = $ohdays - $oh;
		$avdaysd = $vdaysd - $avd;
		$asdaysd = $sdaysd - $asd;
		$apdaysd = $pdaysd - $apd;

		// Reference lists (one query each, reused for all three "reports
		// to" dropdowns instead of the original page's six separate
		// per-dropdown lookups).
		$res = $conn->query("SELECT a_number, a_name FROM associates ORDER BY a_name ASC");
		while ($row = $res->fetch_assoc()) {
			$allAssociates[] = $row;
		}
		$res = $conn->query("SELECT dep1 FROM departments ORDER BY dep1 ASC");
		while ($row = $res->fetch_assoc()) {
			$departments[] = $row['dep1'];
		}
		$res = $conn->query("SELECT pos1 FROM positions ORDER BY pos1 ASC");
		while ($row = $res->fetch_assoc()) {
			$positions[] = $row['pos1'];
		}
	}
} catch (\Throwable $e) {
	error_log('empedit.php error: ' . $e->getMessage());
	$dbError = true;
	$associate = null;
}
?>
<style>
.avatar-upload-wrap{position:relative;width:140px;height:140px;margin:0 auto 12px;border-radius:50%;transition:box-shadow .15s ease;}
.avatar-upload-wrap.drag-over{box-shadow:0 0 0 3px #2196f3;}
.avatar-upload-wrap img{width:140px;height:140px;object-fit:cover;border-radius:50%;border:3px solid rgba(255,255,255,.15);display:block;}
.avatar-upload-wrap .avatar-edit-btn{position:absolute;bottom:2px;right:2px;background:#2196f3;color:#fff;border:none;border-radius:50%;width:34px;height:34px;line-height:34px;text-align:center;cursor:pointer;font-size:14px;box-shadow:0 1px 4px rgba(0,0,0,.4);}
.avatar-hint{font-size:11px;opacity:.65;margin:0 0 10px;}
.avatar-filename{font-size:12px;margin:0 0 8px;word-break:break-all;}
.avatar-error{font-size:12px;color:#e03636;margin:0 0 8px;display:none;}
.access-denied{max-width:560px;margin:60px auto;text-align:center;}
</style>

<?php if ($dbError): ?>
<div class="layout-content">
	<div class="layout-content-body">
		<div class="access-denied panel panel-body text-center">
			<h3>Something Went Wrong</h3>
			<p>We couldn't load or save that associate record. Please try again, and let IT know if it keeps happening.</p>
			<a class="btn btn-info" href="employee_management.php">Back to Employee List</a>
		</div>
	</div>
</div>

<?php elseif (!$isAdmin): ?>
<div class="layout-content">
	<div class="layout-content-body">
		<div class="access-denied panel panel-body text-center">
			<h3>Access Denied</h3>
			<p>You need Administrator or HR access to edit associate records.</p>
			<a class="btn btn-info" href="index.php">Back to Dashboard</a>
		</div>
	</div>
</div>

<?php elseif (!$associate): ?>
<div class="layout-content">
	<div class="layout-content-body">
		<div class="access-denied panel panel-body text-center">
			<h3>Associate Not Found</h3>
			<p>No associate matches that ID.</p>
			<a class="btn btn-info" href="employee_management.php">Back to Employee List</a>
		</div>
	</div>
</div>

<?php else: ?>
<div class="layout-content">
	<div class="layout-content-body">
		<div class="title-bar">
			<h1 class="title-bar-title">
				<span class="d-ib">Associate / Employee Editing: <font color="yellow"><?php echo h($name . ' / ' . $number); ?></font></span>
			</h1>
			<p class="title-bar-description"><small>You can edit any associate or employee information:</small></p>
		</div>
		<div class="row gutter-xs">
			<div class="col-xs-12 col-md-3">
				<div class="panel panel-body text-center">
					<h4>Profile Photo</h4>
					<form class="form" action="?id=<?php echo (int) $zid; ?>" method="POST" enctype="multipart/form-data" id="avatarForm">
						<input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
						<div class="avatar-upload-wrap" id="avatarDropZone">
							<img id="avatarPreview" src="<?php echo h($avatarSrc); ?>" alt="<?php echo h($name); ?>">
							<button type="button" class="avatar-edit-btn" title="Change photo" onclick="document.getElementById('avatarFileInput').click();">&#9998;</button>
						</div>
						<p class="avatar-hint">JPG, PNG or GIF &middot; up to 3MB</p>
						<p class="avatar-error" id="avatarError"></p>
						<p class="avatar-filename" id="avatarFilename"></p>
						<input id="avatarFileInput" type="file" name="avatar_file" accept="image/png,image/jpeg,image/gif" style="display:none">
						<div id="avatarButtons" style="display:none">
							<button id="avatarSaveBtn" class="btn btn-info btn-sm" name="avatarupload" type="submit">Save Photo</button>
							<button id="avatarCancelBtn" class="btn btn-default btn-sm" type="button" onclick="cancelAvatarChange()">Cancel</button>
						</div>
					</form>
				</div>
			</div>
			<div class="col-xs-12 col-md-5">
				<div class="panel panel-body text-center" data-toggle="match-height">
					<form class="form form-horizontal" action="?id=<?php echo (int) $zid; ?>" method="POST">
						<input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
						<div class="form-group">
							<label class="col-sm-3 control-label">Associate ID (RO):</label>
							<div class="col-sm-9">
								<input readonly class="form-control" type="text" value="<?php echo (int) $zid; ?>">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Associate Name:</label>
							<div class="col-sm-9">
								<input required class="form-control" name="name" type="text" value="<?php echo h($name); ?>">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">New Password:</label>
							<div class="col-sm-9">
								<input class="form-control" name="newpassword" type="text" placeholder="Leave blank to keep current password" autocomplete="off">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Associate Number:</label>
							<div class="col-sm-9">
								<input required class="form-control" name="number" type="text" value="<?php echo h($number); ?>">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Associate E-mail:</label>
							<div class="col-sm-9">
								<input class="form-control" name="email" type="email" value="<?php echo h($email); ?>">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Reports To:</label>
							<div class="col-sm-9"><?php echo reports_select('reports', $reports, $allAssociates, $number); ?></div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Second Approver:</label>
							<div class="col-sm-9"><?php echo reports_select('reports2', $reports2, $allAssociates, $number); ?></div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Third Approver:</label>
							<div class="col-sm-9"><?php echo reports_select('reports3', $reports3, $allAssociates, $number); ?></div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Associate Status:</label>
							<div class="col-sm-9">
								<select required name="status" class="form-control">
									<option value="1"<?php echo $status == 1 ? ' selected' : ''; ?>>Active</option>
									<option value="0"<?php echo $status != 1 ? ' selected' : ''; ?>>Inactive</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Associate Dept:</label>
							<div class="col-sm-9">
								<select name="dep" class="form-control">
									<?php foreach ($departments as $d): ?>
									<option value="<?php echo h($d); ?>"<?php echo ($d === $dep) ? ' selected' : ''; ?>><?php echo h($d); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Associate Position:</label>
							<div class="col-sm-9">
								<select name="pos" class="form-control">
									<?php foreach ($positions as $p): ?>
									<option value="<?php echo h($p); ?>"<?php echo ($p === $pos) ? ' selected' : ''; ?>><?php echo h($p); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Hire Date:</label>
							<div class="col-sm-9">
								<input class="form-control" name="hiredate" type="text" data-provide="datepicker" data-date-today-highlight="true" data-date-format="yyyy-mm-dd" data-date-autoclose="true" value="<?php echo h($hiredate); ?>">
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">Comments:</label>
							<div class="col-sm-9">
								<textarea name="comments" class="form-control" rows="3"><?php echo h($comments); ?></textarea>
							</div>
						</div>
						<button class="btn btn-info" name="empedit" type="submit">Save Changes</button>
					</form>
				</div>
			</div>
			<div class="col-xs-12 col-md-4">
				<div class="panel panel-body text-center" data-toggle="match-height">
					<h4 align="center">Associates Available Days:</h4>
					<form class="form form-horizontal" action="?id=<?php echo (int) $zid; ?>" method="POST">
						<input type="hidden" name="csrf_token" value="<?php echo h($csrfToken); ?>">
						- - - - - - <font color="yellow"><b>OFFICE</b></font> - - - - - - <br><br>
						<div class="form-group">
							<label class="col-sm-4 control-label"><font color="yellow">Office</font> Vacation Days:</label>
							<div class="col-sm-8"><input class="form-control" name="vdays" type="number" min="0" max="40" step=".50" value="<?php echo h($vdays); ?>"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-4 control-label"><font color="yellow">Office</font> Personal Days:</label>
							<div class="col-sm-8"><input class="form-control" name="pdays" type="number" step=".50" value="<?php echo h($pdays); ?>"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-4 control-label"><font color="yellow">Office</font> Salary Holidays:</label>
							<div class="col-sm-8"><input class="form-control" name="ohdays" type="number" step=".50" value="<?php echo h($ohdays); ?>"></div>
						</div>
						- - - - - - <font color="cyan"><b>DOCK</b></font> - - - - - - <br><br>
						<!-- Dock day columns are whole-number (int) in the DB, unlike the
						     office columns above, so these use step="1" instead of ".50". -->
						<div class="form-group">
							<label class="col-sm-4 control-label"><font color="cyan">Dock</font> Vacation Days:</label>
							<div class="col-sm-8"><input class="form-control" name="vdaysd" type="number" step="1" value="<?php echo h($vdaysd); ?>"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-4 control-label"><font color="cyan">Dock</font> Personal Days:</label>
							<div class="col-sm-8"><input class="form-control" name="pdaysd" type="number" step="1" value="<?php echo h($pdaysd); ?>"></div>
						</div>
						<div class="form-group">
							<label class="col-sm-4 control-label"><font color="cyan">Dock</font> Holiday Days:</label>
							<div class="col-sm-8"><input class="form-control" name="sdaysd" type="number" step="1" value="<?php echo h($sdaysd); ?>"></div>
						</div>
						<!-- "Office Sick Days" stays off-form (disabled in the original UI too),
						     but we still need to round-trip its current value so Save doesn't
						     silently zero it out -- that was happening on the original page. -->
						<input type="hidden" name="sdays" value="<?php echo h($sdays); ?>">
						<button class="btn btn-info" name="daysedit" type="submit">Save Available Days</button>
					</form>
					<br>
					<h4 align="center"><font color="cyan">Available Days Balance:</font></h4>
					<div class="form-group">
						<label class="col-sm-4 control-label"><font color="cyan">OFFICE</font> Vacation:</label>
						<div class="col-sm-2"><input readonly class="form-control" type="text" value="<?php echo h($avdays); ?>"></div>
						<label class="col-sm-4 control-label"><font color="yellow">DOCK</font> Vacation:</label>
						<div class="col-sm-2"><input readonly class="form-control" type="text" value="<?php echo h($avdaysd); ?>"></div>
					</div><br>
					<div class="form-group">
						<label class="col-sm-4 control-label"><font color="cyan">OFFICE</font> Personal:</label>
						<div class="col-sm-2"><input readonly class="form-control" type="text" value="<?php echo h($apdays); ?>"></div>
						<label class="col-sm-4 control-label"><font color="yellow">DOCK</font> Personal:</label>
						<div class="col-sm-2"><input readonly class="form-control" type="text" value="<?php echo h($apdaysd); ?>"></div>
					</div><br>
					<div class="form-group">
						<label class="col-sm-4 control-label"><font color="cyan">OFFICE</font> Salary Holidays:</label>
						<div class="col-sm-2"><input readonly class="form-control" type="text" value="<?php echo h($ohdayz); ?>"></div>
						<label class="col-sm-4 control-label"><font color="yellow">DOCK</font> Holiday:</label>
						<div class="col-sm-2"><input readonly class="form-control" type="text" value="<?php echo h($asdaysd); ?>"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
(function() {
	var MAX_BYTES = 3 * 1024 * 1024; // 3MB, must match the server-side limit
	var ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif'];
	var originalSrc = document.getElementById('avatarPreview').src;

	var fileInput  = document.getElementById('avatarFileInput');
	var dropZone   = document.getElementById('avatarDropZone');
	var errorEl    = document.getElementById('avatarError');
	var filenameEl = document.getElementById('avatarFilename');
	var buttonsEl  = document.getElementById('avatarButtons');
	var saveBtn    = document.getElementById('avatarSaveBtn');

	function formatSize(bytes) {
		return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
	}

	function showError(msg) {
		errorEl.textContent = msg;
		errorEl.style.display = 'block';
		filenameEl.textContent = '';
		buttonsEl.style.display = 'none';
	}

	function handleFile(file) {
		if (!file) {
			return;
		}
		errorEl.style.display = 'none';

		if (ALLOWED_TYPES.indexOf(file.type) === -1) {
			showError('Please choose a JPG, PNG or GIF image.');
			fileInput.value = '';
			return;
		}
		if (file.size > MAX_BYTES) {
			showError('That image is too large (' + formatSize(file.size) + ') -- 3MB max.');
			fileInput.value = '';
			return;
		}

		var reader = new FileReader();
		reader.onload = function(e) {
			document.getElementById('avatarPreview').src = e.target.result;
		};
		reader.readAsDataURL(file);

		filenameEl.textContent = file.name + ' (' + formatSize(file.size) + ')';
		buttonsEl.style.display = 'block';
	}

	fileInput.addEventListener('change', function() {
		handleFile(fileInput.files && fileInput.files[0]);
	});

	dropZone.addEventListener('dragover', function(e) {
		e.preventDefault();
		dropZone.classList.add('drag-over');
	});
	dropZone.addEventListener('dragleave', function() {
		dropZone.classList.remove('drag-over');
	});
	dropZone.addEventListener('drop', function(e) {
		e.preventDefault();
		dropZone.classList.remove('drag-over');
		if (e.dataTransfer.files && e.dataTransfer.files[0]) {
			fileInput.files = e.dataTransfer.files;
			handleFile(fileInput.files[0]);
		}
	});

	window.cancelAvatarChange = function() {
		fileInput.value = '';
		document.getElementById('avatarPreview').src = originalSrc;
		filenameEl.textContent = '';
		errorEl.style.display = 'none';
		buttonsEl.style.display = 'none';
	};

	document.getElementById('avatarForm').addEventListener('submit', function() {
		// Deferred to the next tick: disabling the submit button
		// synchronously here would stop the browser from including its
		// name=value pair in the submitted form data at all, since a
		// disabled control isn't "successful" -- so $_POST['avatarupload']
		// would never arrive server-side and the upload would silently
		// no-op (form still submits and the page still reloads, but
		// nothing happens). Deferring lets the browser finish building
		// the request first.
		setTimeout(function() {
			saveBtn.disabled = true;
			saveBtn.textContent = 'Saving...';
		}, 0);
	});
})();
</script>
<?php endif; ?>

<?php if ($feedback): ?>
<script>
Swal.fire({
	position: 'center',
	type: '<?php echo $feedback['type'] === 'success' ? 'success' : 'error'; ?>',
	title: <?php echo json_encode($feedback['text']); ?>,
	showConfirmButton: false,
	timer: 3500
});
</script>
<?php endif; ?>

<?php include 'foot.php'; ?>
