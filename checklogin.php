<?php
session_start();
include 'conex.php';

// Response contract is unchanged on purpose -- comprobar.js only ever
// checks the raw body against 1 / 0 / -1, so login.php and comprobar.js
// don't need to change:
//   1  = success
//   0  = user found, wrong password
//   -1 = no matching active associate (or missing/empty input)

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? (string) $_POST['password'] : '';

if ($username === '' || $password === '') {
	echo -1;
	mysqli_close($conn);
	exit;
}

// Very basic, session-scoped throttling: slow down repeated failed
// attempts from the same browser session. This is a soft deterrent, not
// a real defense -- it resets if the attacker drops the session cookie,
// so it won't stop a distributed/scripted attack. A proper fix would
// track failures by IP in the database and lock accounts after N
// attempts; that's a bigger change than this file alone, flagged
// separately.
if (!isset($_SESSION['login_fail_count'])) {
	$_SESSION['login_fail_count'] = 0;
}
if ($_SESSION['login_fail_count'] > 0) {
	usleep(min($_SESSION['login_fail_count'], 5) * 500000); // up to 2.5s
}

$stmt = $conn->prepare("SELECT * FROM associates WHERE a_number = ? AND a_status = '1' AND shift <> 'External'");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
	$row = $result->fetch_array(MYSQLI_ASSOC);
	$stmt->close();

	// Still a plaintext comparison under the hood (unchanged on purpose,
	// scoped out of this pass) -- hash_equals() at least makes the check
	// itself constant-time and avoids PHP's loose (==) type juggling.
	if (hash_equals((string) $row['a_password'], $password)) {
		$_SESSION['login_fail_count'] = 0;

		// Regenerate the session id on privilege change to avoid session
		// fixation, before any session data is written.
		session_regenerate_id(true);

		$_SESSION['logged'] = true;
		$_SESSION['usernamezz'] = $username;
		$_SESSION['started'] = time();
		$_SESSION['expired'] = $_SESSION['started'] + (5 * 60);

		// Record last login time.
		$date = date('Y-m-d H:i:s');
		$stmt2 = $conn->prepare("UPDATE associates SET a_lastlogin = ? WHERE a_number = ? OR a_email = ?");
		$stmt2->bind_param("sss", $date, $username, $username);
		$stmt2->execute();
		$stmt2->close();

		echo 1;
	} else {
		$_SESSION['login_fail_count']++;
		echo 0;
	}
} else {
	$stmt->close();
	$_SESSION['login_fail_count']++;
	echo -1;
}

mysqli_close($conn);
?>
