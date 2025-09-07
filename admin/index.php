<?php
session_start();
if(!(isset($_SESSION['id']))){
    header("Location: ../index.php");
}
?>
<!DOCTYPE html>
<html>

<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>ADMIN</title>
	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
		name='viewport' />
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet"
		href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="assets/css/ready.css">
	<link rel="stylesheet" href="assets/css/demo.css">
</head>

<body>
	<div class="wrapper">
		<div class="main-header">
			<div class="logo-header">
				<a href="index.php" class="logo">
					Admin
				</a>
				<button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse"
					data-target="collapse" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<button class="topbar-toggler more"><i class="la la-ellipsis-v"></i></button>
			</div>
			<nav class="navbar navbar-header navbar-expand-lg">
				<div class="container-fluid">

					<form class="navbar-left navbar-form nav-search mr-md-3" action="">
						<div class="input-group">
							<input type="text" placeholder="Search ..." class="form-control">
							<div class="input-group-append">
								<span class="input-group-text">
									<i class="la la-search search-icon"></i>
								</span>
							</div>
						</div>
					</form>
					<ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
						<li class="nav-item dropdown hidden-caret">
							<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
								data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="la la-envelope"></i>
							</a>
							<div class="dropdown-menu" aria-labelledby="navbarDropdown">
								<a class="dropdown-item" href="#">Action</a>
								<a class="dropdown-item" href="#">Another action</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="#">Something else here</a>
							</div>
						</li>
						<li class="nav-item dropdown hidden-caret">
							<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
								data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
								<i class="la la-bell"></i>
								<span class="notification">3</span>
							</a>
							<ul class="dropdown-menu notif-box" aria-labelledby="navbarDropdown">
								<li>
									<div class="dropdown-title">You have 4 new notification</div>
								</li>
								<li>
									<div class="notif-center">
										<a href="#">
											<div class="notif-icon notif-primary"> <i class="la la-user-plus"></i>
											</div>
											<div class="notif-content">
												<span class="block">
													New user registered
												</span>
												<span class="time">5 minutes ago</span>
											</div>
										</a>
										<a href="#">
											<div class="notif-icon notif-success"> <i class="la la-comment"></i> </div>
											<div class="notif-content">
												<span class="block">
													Rahmad commented on Admin
												</span>
												<span class="time">12 minutes ago</span>
											</div>
										</a>
										<a href="#">
											<div class="notif-img">
												<img src="assets/img/profile2.jpg" alt="Img Profile">
											</div>
											<div class="notif-content">
												<span class="block">
													Reza send messages to you
												</span>
												<span class="time">12 minutes ago</span>
											</div>
										</a>
										<a href="#">
											<div class="notif-icon notif-danger"> <i class="la la-heart"></i> </div>
											<div class="notif-content">
												<span class="block">
													Farrah liked Admin
												</span>
												<span class="time">17 minutes ago</span>
											</div>
										</a>
									</div>
								</li>
								<li>
									<a class="see-all" href="javascript:void(0);"> <strong>See all
											notifications</strong> <i class="la la-angle-right"></i> </a>
								</li>
							</ul>
						</li>
						<li class="nav-item dropdown">
							<a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#"
								aria-expanded="false"> <img src="assets/img/profile.jpg" alt="user-img" width="36"
									class="img-circle"><span>ADMIN</span></span> </a>
							<ul class="dropdown-menu dropdown-user">
								<li>
									<div class="user-box">
										<div class="u-img"><img src="assets/img/profile.jpg" alt="user"></div>
										<div class="u-text">
											<h4>Hizrian</h4>
											<p class="text-muted">admin@gmail.com</p><a href="profile.html"
												class="btn btn-rounded btn-danger btn-sm">View Profile</a>
										</div>
									</div>
								</li>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="#"><i class="ti-user"></i> My Profile</a>
								<a class="dropdown-item" href="#"></i> My Balance</a>
								<a class="dropdown-item" href="#"><i class="ti-email"></i> Inbox</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="#"><i class="ti-settings"></i> Account Setting</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item" href="../backend/logout.php"><i class="fa fa-power-off"></i> Logout</a>
							</ul>
							<!-- /.dropdown-user -->
						</li>
					</ul>
				</div>
			</nav>
		</div>
		<div class="sidebar">
			<div class="scrollbar-inner sidebar-wrapper">
				<div class="user">
					<div class="photo">
						<img src="assets/img/profile.jpg">
					</div>
					<div class="info">
						<a class="" data-toggle="collapse" href="#collapseExample" aria-expanded="true">
							<span>
								Name
								<span class="user-level">Administrator</span>
								<span class="caret"></span>
							</span>
						</a>
						<div class="clearfix"></div>

						<div class="collapse in" id="collapseExample" aria-expanded="true">
							<ul class="nav">
								<li>
									<a href="#profile">
										<span class="link-collapse">My Profile</span>
									</a>
								</li>
								<li>
									<a href="#edit">
										<span class="link-collapse">Edit Profile</span>
									</a>
								</li>
								<li>
									<a href="#settings">
										<span class="link-collapse">Settings</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<ul class="nav">
					<li class="nav-item active">
						<a href="index.php">
							<i class="la la-dashboard"></i>
							<p>Dashboard</p>
						</a>
					</li>
					<li class="nav-item dropdown">
						<a href="book.html" class="dropdown-toggle" data-toggle="dropdown">
							<i class="fa fa-bed" aria-hidden="true"></i>
							<p>OPD Booking</p>
						</a>
						<div class="dropdown-menu">
							<div class="dropdown-header">Manage Bookings</div>
							<a class="dropdown-item" href="booking-details.html">
								<i class="la la-info-circle"></i>Book OPD
							</a>
							<a class="dropdown-item" href="doctor.html">
								<i class="fa fa-user-md" aria-hidden="true"></i> Available Doctors
							</a>
							<a class="dropdown-item" href="patientdata.html">
								<i class="fa fa-wheelchair" aria-hidden="true"></i> Available Patients Data
							</a>
						</div>
					</li>

					<li class="nav-item">
						<a href="Bed.html">
							<i class="fa fa-bed" aria-hidden="true"></i>
							<p>Beds Availability</p>
						</a>
					</li>
					<li class="nav-item dropdown">
						<a href="inventory.html" class="dropdown-toggle" data-toggle="dropdown">
							<i class="fa fa-medkit" aria-hidden="true"></i>
							<p>Inventory Management
							</p>
						</a>
						<div class="dropdown-menu">
							<div class="dropdown-header">Manage Medicines</div>
							<a class="dropdown-item" href="common.html">
								<i class="la la-info-circle"></i>Common
							</a>
							<a class="dropdown-item" href="rare.html">
								<i class="la la-cogs"></i>Rare
							</a>

						</div>
					</li>
					<li class="nav-item">
						<a href="Blood.html">
							<i class="fa fa-tint" aria-hidden="true"></i>
							<p>Blood Bank</p>
						</a>
					</li>
					<li class="nav-item">
						<a href="ventilator.html">
							<i class="la la-font"></i>
							<p>Ventilators</p>
						</a>
					</li>
				</ul>
			</div>
		</div>
		<div class="main-panel">
			<div class="content">
				<div class="container-fluid">
					<h4 class="page-title">Dashboard</h4>
					<div class="row">
						<div class="col-md-3">
							<div class="card card-stats card-warning">
								<div class="card-body ">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="la la-users"></i>
											</div>
										</div>
										<div class="col-7 d-flex align-items-center">
											<div class="numbers">
												<p class="card-category">Visitors</p>
												<h4 class="card-title">1,294</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card card-stats card-success">
								<div class="card-body ">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="la la-bar-chart"></i>
											</div>
										</div>
										<div class="col-7 d-flex align-items-center">
											<div class="numbers">
												<p class="card-category">Total Appointment</p>
												<h4 class="card-title">655</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card card-stats card-danger">
								<div class="card-body">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="la la-newspaper-o"></i>
											</div>
										</div>
										<div class="col-7 d-flex align-items-center">
											<div class="numbers">
												<p class="card-category">Review</p>
												<h4 class="card-title">500</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3">
							<div class="card card-stats card-primary">
								<div class="card-body ">
									<div class="row">
										<div class="col-5">
											<div class="icon-big text-center">
												<i class="la la-check-circle"></i>
											</div>
										</div>
										<div class="col-7 d-flex align-items-center">
											<div class="numbers">
												<p class="card-category">Appointment taken today</p>
												<h4 class="card-title">476</h4>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="container">

						<div class="row my-2">

							<div class="col-md-8 py-1">
								<div class="card">
									<div class="card-body">
										<canvas id="chBar"></canvas>
									</div>
								</div>
							</div>
						</div>

					</div>

				</div>
			</div>
		</div>
	</div>

</body>
<script src="assets/js/core/jquery.3.2.1.min.js"></script>
<script src="assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
<script src="assets/js/core/popper.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/plugin/chartist/chartist.min.js"></script>
<script src="assets/js/plugin/chartist/plugin/chartist-plugin-tooltip.min.js"></script>
<script src="assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>
<script src="assets/js/plugin/jquery-mapael/jquery.mapael.min.js"></script>
<script src="assets/js/plugin/jquery-mapael/maps/world_countries.min.js"></script>
<script src="assets/js/plugin/chart-circle/circles.min.js"></script>
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="assets/js/ready.min.js"></script>
<script src="assets/js/demo.js"></script>





<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js"></script>


<script>
	/* chart.js chart examples */

	// chart colors
	var colors = ['#007bff', '#28a745', '#333333', '#c3e6cb', '#dc3545', '#6c757d'];

	/* large line chart */
	var chLine = document.getElementById("chLine");
	var chartData = {
		labels: ["S", "M", "T", "W", "T", "F", "S"],
		datasets: [{
			data: [589, 445, 483, 503, 689, 692, 634],
			backgroundColor: 'transparent',
			borderColor: colors[0],
			borderWidth: 4,
			pointBackgroundColor: colors[0]
		}
			//   {
			//     data: [639, 465, 493, 478, 589, 632, 674],
			//     backgroundColor: colors[3],
			//     borderColor: colors[1],
			//     borderWidth: 4,
			//     pointBackgroundColor: colors[1]
			//   }
		]
	};
	if (chLine) {
		new Chart(chLine, {
			type: 'line',
			data: chartData,
			options: {
				scales: {
					xAxes: [{
						ticks: {
							beginAtZero: false
						}
					}]
				},
				legend: {
					display: false
				},
				responsive: true
			}
		});
	}

	/* large pie/donut chart */
	var chPie = document.getElementById("chPie");
	if (chPie) {
		new Chart(chPie, {
			type: 'pie',
			data: {
				labels: ['Desktop', 'Phone', 'Tablet', 'Unknown'],
				datasets: [
					{
						backgroundColor: [colors[1], colors[0], colors[2], colors[5]],
						borderWidth: 0,
						data: [50, 40, 15, 5]
					}
				]
			},
			plugins: [{
				beforeDraw: function (chart) {
					var width = chart.chart.width,
						height = chart.chart.height,
						ctx = chart.chart.ctx;
					ctx.restore();
					var fontSize = (height / 70).toFixed(2);
					ctx.font = fontSize + "em sans-serif";
					ctx.textBaseline = "middle";
					var text = chart.config.data.datasets[0].data[0] + "%",
						textX = Math.round((width - ctx.measureText(text).width) / 2),
						textY = height / 2;
					ctx.fillText(text, textX, textY);
					ctx.save();
				}
			}],
			options: { layout: { padding: 0 }, legend: { display: false }, cutoutPercentage: 80 }
		});
	}

	/* bar chart */
	var chBar = document.getElementById("chBar");
	if (chBar) {
		new Chart(chBar, {
			type: 'bar',
			data: {
				labels: ["S", "M", "T", "W", "T", "F", "S"],
				datasets: [{
					data: [589, 445, 483, 503, 689, 692, 634],
					backgroundColor: colors[0]
				},
				{
					data: [639, 465, 493, 478, 589, 632, 674],
					backgroundColor: colors[1]
				}]
			},
			options: {
				legend: {
					display: false
				},
				scales: {
					xAxes: [{
						barPercentage: 0.4,
						categoryPercentage: 0.5
					}]
				}
			}
		});
	}

	/* 3 donut charts */
	var donutOptions = {
		cutoutPercentage: 85,
		legend: { position: 'bottom', padding: 5, labels: { pointStyle: 'circle', usePointStyle: true } }
	};

	// donut 1
	var chDonutData1 = {
		labels: ['Bootstrap', 'Popper', 'Other'],
		datasets: [
			{
				backgroundColor: colors.slice(0, 3),
				borderWidth: 0,
				data: [74, 11, 40]
			}
		]
	};

	var chDonut1 = document.getElementById("chDonut1");
	if (chDonut1) {
		new Chart(chDonut1, {
			type: 'pie',
			data: chDonutData1,
			options: donutOptions
		});
	}

	// donut 2
	var chDonutData2 = {
		labels: ['Wips', 'Pops', 'Dags'],
		datasets: [
			{
				backgroundColor: colors.slice(0, 3),
				borderWidth: 0,
				data: [40, 45, 30]
			}
		]
	};
	var chDonut2 = document.getElementById("chDonut2");
	if (chDonut2) {
		new Chart(chDonut2, {
			type: 'pie',
			data: chDonutData2,
			options: donutOptions
		});
	}

	// donut 3
	var chDonutData3 = {
		labels: ['Angular', 'React', 'Other'],
		datasets: [
			{
				backgroundColor: colors.slice(0, 3),
				borderWidth: 0,
				data: [21, 45, 55, 33]
			}
		]
	};
	var chDonut3 = document.getElementById("chDonut3");
	if (chDonut3) {
		new Chart(chDonut3, {
			type: 'pie',
			data: chDonutData3,
			options: donutOptions
		});
	}

	/* 3 line charts */
	var lineOptions = {
		legend: { display: false },
		tooltips: { interest: false, bodyFontSize: 11, titleFontSize: 11 },
		scales: {
			xAxes: [
				{
					ticks: {
						display: false
					},
					gridLines: {
						display: false,
						drawBorder: false
					}
				}
			],
			yAxes: [{ display: false }]
		},
		layout: {
			padding: {
				left: 6,
				right: 6,
				top: 4,
				bottom: 6
			}
		}
	};

	var chLine1 = document.getElementById("chLine1");
	if (chLine1) {
		new Chart(chLine1, {
			type: 'line',
			data: {
				labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
				datasets: [
					{
						backgroundColor: '#ffffff',
						borderColor: '#ffffff',
						data: [10, 11, 4, 11, 4],
						fill: false
					}
				]
			},
			options: lineOptions
		});
	}
	var chLine2 = document.getElementById("chLine2");
	if (chLine2) {
		new Chart(chLine2, {
			type: 'line',
			data: {
				labels: ['A', 'B', 'C', 'D', 'E'],
				datasets: [
					{
						backgroundColor: '#ffffff',
						borderColor: '#ffffff',
						data: [4, 5, 7, 13, 12],
						fill: false
					}
				]
			},
			options: lineOptions
		});
	}

	var chLine3 = document.getElementById("chLine3");
	if (chLine3) {
		new Chart(chLine3, {
			type: 'line',
			data: {
				labels: ['Pos', 'Neg', 'Nue', 'Other', 'Unknown'],
				datasets: [
					{
						backgroundColor: '#ffffff',
						borderColor: '#ffffff',
						data: [13, 15, 10, 9, 14],
						fill: false
					}
				]
			},
			options: lineOptions
		});
	}
</script>

</html>