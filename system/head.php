<?php
session_start();
include '../conex.php';

// Auth guard: actually stop execution for unauthenticated requests.
// (Previously this only printed a client-side redirect and kept running,
// so every "protected" page still queried the DB and rendered full HTML
// for unauthenticated requests, e.g. via curl or with JS disabled.)
if (!isset($_SESSION["usernamezz"]) || $_SESSION["usernamezz"] == null) {
	header('Location: ../login.php');
	exit;
}
$user = $_SESSION["usernamezz"];

$approver2 = "";
$stmt = $conn->prepare("SELECT * FROM associates WHERE a_number = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$result1 = $stmt->get_result();
while ($row = $result1->fetch_array(MYSQLI_ASSOC)) {
	$user_name=$row['a_name'];
	$user_img=$row['avatar'];
	$user_type=$row['a_role'];
	$approver=$row['reports'];
	$approver2=$row['reports2'];
	$email=$row['a_email'];
	$position=$row['a_position'];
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
$stmt->close();

if (empty($user_img)) {
	$user_img = 'img/3002121059.jpg'; // site-wide default placeholder photo
}
// Shown small in the nav (36px) -- use the generated thumbnail if one
// exists so this isn't loading a multi-MB original for an icon.
if (strpos($user_img, 'images/associates/') === 0) {
	$thumbRel = 'images/associates/thumbs/' . pathinfo($user_img, PATHINFO_FILENAME) . '.jpg';
	if (is_file(__DIR__ . '/' . $thumbRel)) {
		$user_img = $thumbRel;
	}
}

if($approver==NULL){
	$app1_email="";
}else{
	$stmt = $conn->prepare("SELECT a_email FROM associates WHERE a_number = ?");
	$stmt->bind_param("s", $approver);
	$stmt->execute();
	$resulta_approver = $stmt->get_result();
	while($row = $resulta_approver->fetch_array(MYSQLI_ASSOC)) {
	$app1_email=$row['a_email'];
	}
	$stmt->close();
}
if($approver2==NULL){
	$app2_email="";
}else{
	$stmt = $conn->prepare("SELECT a_email FROM associates WHERE a_number = ?");
	$stmt->bind_param("s", $approver2);
	$stmt->execute();
	$resulta_approver2 = $stmt->get_result();
	while($row = $resulta_approver2->fetch_array(MYSQLI_ASSOC)) {
	$app2_email=$row['a_email'];
	}
	$stmt->close();
}

$pending_sql = "SELECT t1.id, t1.`type`, t1.associate, t1.fromz, t1.toz, t1.`status`, t1.creation_date, t1.approval_date, t1.approved_by, t2.a_number, t2.a_name FROM vacations t1 INNER JOIN associates t2 ON associate = t2.a_number WHERE t2.%s = ? AND t1.`status` = 'Pending Approval'";

$stmt = $conn->prepare(sprintf($pending_sql, 'reports'));
$stmt->bind_param("s", $user);
$stmt->execute();
$NUM1 = $stmt->get_result()->num_rows;
$stmt->close();

$stmt = $conn->prepare(sprintf($pending_sql, 'reports2'));
$stmt->bind_param("s", $user);
$stmt->execute();
$NUM2 = $stmt->get_result()->num_rows;
$stmt->close();

$stmt = $conn->prepare(sprintf($pending_sql, 'reports3'));
$stmt->bind_param("s", $user);
$stmt->execute();
$NUM3 = $stmt->get_result()->num_rows;
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $vdays; ?> Penske HR System - LIDC</title>
    <meta name="viewport" content="width=device-width,initial-scale=1,user-scalable=no">
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" href="favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="favicon-16x16.png" sizes="16x16">
    <link rel="manifest" href="manifest.json">
    <link rel="mask-icon" href="safari-pinned-tab.svg" color="#00aced">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,400italic,500,700">
	<link rel="stylesheet" href="sweetalerts2/sweetalert2.min.css">
	<link rel="stylesheet" href="css/demo.css">
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="css/elephant.css">
    <link rel="stylesheet" href="css/application.css">
	<script src="sweetalerts2/sweetalert2.js"></script>
  </head>
  <body class="layout layout-header-fixed">
    <div class="layout-header">
      <div class="navbar navbar-default">
        <div class="navbar-header">
          <a class="navbar-brand navbar-brand-center" href="index.html">
            <img class="navbar-brand-logo" src="images/Penske_Logo_3.png" alt="PenskeLIDC">
          </a>
          <button class="navbar-toggler visible-xs-block collapsed" type="button" data-toggle="collapse" data-target="#sidenav">
            <span class="sr-only">Toggle navigation</span>
            <span class="bars">
              <span class="bar-line bar-line-1 out"></span>
              <span class="bar-line bar-line-2 out"></span>
              <span class="bar-line bar-line-3 out"></span>
            </span>
            <span class="bars bars-x">
              <span class="bar-line bar-line-4"></span>
              <span class="bar-line bar-line-5"></span>
            </span>
          </button>
          <button class="navbar-toggler visible-xs-block collapsed" type="button" data-toggle="collapse" data-target="#navbar">
            <span class="sr-only">Toggle navigation</span>
            <span class="arrow-up"></span>
            <span class="ellipsis ellipsis-vertical">
              <img class="ellipsis-object" width="32" height="32" src="img/0180441436.jpg" alt="Teddy Wilson">
            </span>
          </button>
        </div>
        <div class="navbar-toggleable">
          <nav id="navbar" class="navbar-collapse collapse">
            <button class="sidenav-toggler hidden-xs" title="Collapse sidenav ( [ )" aria-expanded="true" type="button">
              <span class="sr-only">Toggle navigation</span>
              <span class="bars">
                <span class="bar-line bar-line-1 out"></span>
                <span class="bar-line bar-line-2 out"></span>
                <span class="bar-line bar-line-3 out"></span>
                <span class="bar-line bar-line-4 in"></span>
                <span class="bar-line bar-line-5 in"></span>
                <span class="bar-line bar-line-6 in"></span>
              </span>
            </button>
            <ul class="nav navbar-nav navbar-right">
              <li class="visible-xs-block">
                <h4 class="navbar-text text-center">Hi, Teddy Wilson</h4>
              </li>
              <li class="hidden-xs hidden-sm">
                <form class="navbar-search navbar-search-collapsed">
                  <div class="navbar-search-group">
                    <input class="navbar-search-input" type="text" placeholder="Search for people, companies, and more&hellip;">
                    <button class="navbar-search-toggler" title="Expand search form ( S )" aria-expanded="false" type="submit">
                      <span class="icon icon-search icon-lg"></span>
                    </button>
                    <button class="navbar-search-adv-btn" type="button">Advanced</button>
                  </div>
                </form>
              </li>
              <li class="dropdown">
                <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true">
                  <span class="icon-with-child hidden-xs">
                    <span class="icon icon-bell-o icon-lg"></span>
                    <span class="badge badge-danger badge-above right">7</span>
                  </span>
                  <span class="visible-xs-block">
                    <span class="icon icon-bell icon-lg icon-fw"></span>
                    <span class="badge badge-danger pull-right">7</span>
                    Notifications
                  </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg">
                  <div class="dropdown-header">
                    <a class="dropdown-link" href="#">Mark all as read</a>
                    <h5 class="dropdown-heading">Recent Notifications</h5>
                  </div>
                  <div class="dropdown-body">
                    <div class="list-group list-group-divided custom-scrollbar">
                      <a class="list-group-item" href="#">
                        <div class="notification">
                          <div class="notification-media">
                            <span class="icon icon-exclamation-triangle bg-warning rounded sq-40"></span>
                          </div>
                          <div class="notification-content">
                            <small class="notification-timestamp">35 min</small>
                            <h5 class="notification-heading">Update Status</h5>
                            <p class="notification-text">
                              <small class="truncate">Failed to get available update data. To ensure the proper functioning of your application, update now.</small>
                            </p>
                          </div>
                        </div>
                      </a>
                      <a class="list-group-item" href="#">
                        <div class="notification">
                          <div class="notification-media">
                            <span class="icon icon-flag bg-success rounded sq-40"></span>
                          </div>
                          <div class="notification-content">
                            <small class="notification-timestamp">43 min</small>
                            <h5 class="notification-heading">Account Contact Change</h5>
                            <p class="notification-text">
                              <small class="truncate">A contact detail associated with your account teddy.wilson, has recently changed.</small>
                            </p>
                          </div>
                        </div>
                      </a>
                      <a class="list-group-item" href="#">
                        <div class="notification">
                          <div class="notification-media">
                            <span class="icon icon-exclamation-triangle bg-warning rounded sq-40"></span>
                          </div>
                          <div class="notification-content">
                            <small class="notification-timestamp">1 hr</small>
                            <h5 class="notification-heading">Failed Login Warning</h5>
                            <p class="notification-text">
                              <small class="truncate">There was a failed login attempt from "192.98.19.164" into the account teddy.wilson.</small>
                            </p>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                  <div class="dropdown-footer">
                    <a class="dropdown-btn" href="#">See All</a>
                  </div>
                </div>
              </li>
              <li class="dropdown hidden-xs">
                <button class="navbar-account-btn" data-toggle="dropdown" aria-haspopup="true">
                  <img class="rounded" width="36" height="36" src="<?php echo htmlspecialchars($user_img, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($user_name, ENT_QUOTES, 'UTF-8'); ?>"> <?php echo htmlspecialchars($user_name, ENT_QUOTES, 'UTF-8'); ?>
                  <span class="caret"></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-right">
                  <li class="navbar-upgrade-version">Version: 0.23</li>
                  <li class="divider"></li>
                  <li><a href="#">Messages</a></li>
                  <li><a href="#">My Profile</a></li>
                  <li><a href="../logout.php">Sign out</a></li>
                </ul>
              </li>
              <li class="visible-xs-block">
                <a href="#">
                  <span class="icon icon-users icon-lg icon-fw"></span>
                  Contacts
                </a>
              </li>
              <li class="visible-xs-block">
                <a href="#">
                  <span class="icon icon-user icon-lg icon-fw"></span>
                  My Profile
                </a>
              </li>
              <li class="visible-xs-block">
                <a href="login-1.html">
                  <span class="icon icon-power-off icon-lg icon-fw"></span>
                  Sign out
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
	<?php
	$page=basename($_SERVER['PHP_SELF']);
	?>
    <div class="layout-main">
      <div class="layout-sidebar">
        <div class="layout-sidebar-backdrop"></div>
        <div class="layout-sidebar-body">
          <div class="custom-scrollbar">
			<nav id="sidenav" class="sidenav-collapse collapse">
              <ul class="sidenav">
                <li class="sidenav-search hidden-md hidden-lg">
                  <form class="sidenav-form" action="/">
                    <div class="form-group form-group-sm">
                      <div class="input-with-icon">
                        <input class="form-control" type="text" placeholder="Search…">
                        <span class="icon icon-search input-icon"></span>
                      </div>
                    </div>
                  </form>
                </li>
                <li class="sidenav-heading">Home</li>
                <li class="sidenav-item <?php if ($page=="index.php") {echo "active"; }?>">
                  <a href="index.php">
                    <span class="sidenav-icon icon icon-home"></span>
                    <span class="sidenav-label">Home - Dashboard</span>
                  </a>
                </li>
				<?php
				if($user_type=='Admin'){
				$menu1="";
				$menu2="";	
				}else{
				$menu1="<!--";
				$menu2="-->";
				}
				echo $menu1;
				?>
				<li class="sidenav-item has-subnav <?php if ($page=="employee_management.php" or $page=="external_management.php" or $page=="exedit.php" or $page=="empedit.php") {echo "active open"; }?>">
                  <a href="#" aria-haspopup="true">
                    <span class="sidenav-icon icon icon-group"></span>
                    <span class="sidenav-label">Employees</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li><a href="employee_management.php"><font color="<?php if ($page=="employee_management.php" or $page=="empedit.php") {echo "#ffff33"; }?>">Manage Employees</font></a></li>
					<li><a href="external_management.php"><font color="<?php if ($page=="external_management.php" or $page=="exedit.php") {echo "#ffff33"; }?>">Manage Externals</font></a></li>
                  </ul>
                </li>
				<li class="sidenav-item has-subnav <?php if ($page=="dep_management.php") {echo "active open"; }?>">
                  <a href="#" aria-haspopup="true">
                    <span class="sidenav-icon icon icon-cubes"></span>
                    <span class="sidenav-label">Departments</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li><a href="dep_management.php"><font color="<?php if ($page=="dep_management.php" or $page=="") {echo "#ffff33"; }?>">Manage Departments</font></a></li>
                  </ul>
                </li>
				<?php
				echo $menu2;
				?>
				<li class="sidenav-item has-subnav <?php if ($page=="vacrequestc.php" or $page=="apvac.php" or $page=="apvacrev.php" or $page=="apvac2.php" or $page=="vacrep.php" or $page=="avdays.php" or $page=="apvacrev2.php") {echo "active open"; }?>">
                  <a href="#" aria-haspopup="true">
                    <span class="sidenav-icon icon icon-hotel"></span>
                    <span class="sidenav-label"><span class="badge badge-warning"><?php echo $NUM1+$NUM2+$NUM3; ?></span>Vacations</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li><a href="vacrequestc.php"><font color="<?php if ($page=="vacrequestc.php" or $page=="") {echo "#ffff33"; }?>">Request Vacation/Half Day</font></a></li>
                    <li><a href="apvac.php"><span class="badge badge-warning"><?php echo $NUM1; ?></span><font color="<?php if ($page=="apvac.php" or $page=="apvacrev.php") {echo "#ffff33"; }?>">Approve Vacations/Half Day</font></a></li>
					<li><a href="apvac2.php"><span class="badge badge-warning"><?php echo $NUM2; ?></span><font color="<?php if ($page=="apvac2.php" or $page=="apvacrev2.php") {echo "#ffff33"; }?>">Second Approval Queue</font></a></li>
					<li><a href="apvac3.php"><span class="badge badge-warning"><?php echo $NUM3; ?></span><font color="<?php if ($page=="apvac3.php" or $page=="apvacrev3.php") {echo "#ffff33"; }?>">Third Approval Queue</font></a></li>
					<?php
					echo $menu1;
					?>
					<li><a href="vacrep.php"><font color="<?php if ($page=="vacrep.php" or $page=="") {echo "#ffff33"; }?>">Vacation Reports</font></a></li>
					<li><a href="avdays.php"><font color="<?php if ($page=="avdays.php" or $page=="") {echo "#ffff33"; }?>">Av. Days Report</font></a></li>
					<?php
					echo $menu2;
					?>
                  </ul>
                </li>
				
				<?php
				if($user_name=='Sergio Reyes' or $user_name=='Cynthia Salazar' or $user_name=='Jesse Zapata' or $user_name=='Leonso Garcia'){
				$menu1x="";
				$menu2x="";	
				}else{
				$menu1x="<!--";
				$menu2x="-->";
				}
				echo $menu1x;
				?>
                <li class="sidenav-item has-subnav <?php if ($page=="checkinout.php" or $page=="attendance_reports.php" or $page=="attendance_settings.php") {echo "active open"; }?>">
                  <a href="#" aria-haspopup="true">
                    <span class="sidenav-icon icon icon-hourglass"></span>
                    <span class="sidenav-label">Time & Attendance</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li><a href="checkinout.php"><font color="<?php if ($page=="checkinout.php" or $page=="") {echo "#ffff33"; }?>">Check in / Out Screen</font></a></li>
                    <li><a href="attendance_reports.php"><font color="<?php if ($page=="attendance_reports.php" or $page=="") {echo "#ffff33"; }?>">Check in / Out Reports</font></a></li>
					<li><a href="attendance_settings.php"><font color="<?php if ($page=="attendance_settings.php" or $page=="") {echo "#ffff33"; }?>">T&A Settings</font></a></li>
                  </ul>
                </li><?php echo $menu2x; ?>
				
				
				<?php
					echo $menu1;
				?>
				<li class="sidenav-item has-subnav <?php if ($page=="recordda.php" or $page=="reportda.php") {echo "active open"; }?>">
                  <a href="#" aria-haspopup="true">
                    <span class="sidenav-icon icon icon-edit"></span>
                    <span class="sidenav-label">Disciplinary Actions</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li><a href="recordda.php"><font color="<?php if ($page=="recordda.php" or $page=="") {echo "#ffff33"; }?>">Record Disciplinary Action</font></a></li>
                  </ul>
                </li>
				<?php
					echo $menu2;
				?>
				<!--<li class="sidenav-item has-subnav">
                  <a href="#" aria-haspopup="true">
                    <span class="sidenav-icon icon icon-clock-o"></span>
                    <span class="sidenav-label">Overtime</span>
                  </a>
                  <ul class="sidenav-subnav collapse">
                    <li><a href="orequest.php"><font color="<?php if ($page=="orequest.php" or $page=="") {echo "#ffff33"; }?>">Overtime Request</font></a></li>
					<li><a href="oaprove.php"><font color="<?php if ($page=="oaprove.php" or $page=="") {echo "#ffff33"; }?>">Approve Overtime</font></a></li>
                  </ul>
                </li>-->
                  </ul>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>