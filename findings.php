<?php
/*
	PART 1: REQUIRED. Place ONCE at top of file (before html)
	Reuses the Trajectory project's shared database login + setup.
	trajectory.php creates the $mysql connection (same as every other Trajectory page).

	This page only reads the three summary VIEWS (see trajectory_views.sql),
	so every table below is an aggregate conclusion, not raw school rows.
*/
include("trajectory.php");

/*
	PART 2: one query per view
	The views already do the math (COUNT, SUM, AVG of SAT minus PSAT), so these stay simple.
*/
$typesql = "SELECT * FROM growth_by_school_type";
$typeresults = $mysql->query($typesql);

$needsql = "SELECT * FROM growth_by_need_level";
$needresults = $mysql->query($needsql);

$countysql = "SELECT * FROM growth_by_county";
$countyresults = $mysql->query($countysql);

if(!$typeresults || !$needresults || !$countyresults) {
    echo "SQL error: ". $mysql->error . "<hr>Run trajectory_views.sql in phpMyAdmin to create the views.<hr>";
    exit();
} else {
    // put sql into comment block of webpage
    echo "<!-- SQL: $typesql | $needsql | $countysql -->";
}

// shows growth as +92 (or -12)
function signed($number) {
    $number = intval($number);
    return ($number > 0 ? "+" : "") . $number;
}
?> <!-- end of php block -->

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Trajectory | Findings</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css">
</head>
<body>

	<!-- NAVIGATION BAR -->
	<div id="nav">
		<div class="container">
			<a href="index.html" id="logo"><img src="images/logo.png" alt="Trajectory logo">Trajectory</a>
			<div id="nav-links">
				<a href="data.html">Data</a>
				<a href="findings.php" class="active">Findings</a>
				<a href="simulator.html">Simulator</a>
				<a href="resources.html">Sources</a>
			</div>
			<div class="clear"></div>
		</div>
	</div>

	<!-- FINDINGS HERO -->
	<div id="findings-hero">
		<div class="container">
			<h1>Which schools grew the most?</h1>
			<p>Three summaries of Connecticut's high schools, each grouped a different way. Growth is how far a school's SAT average rose above its PSAT average.</p>
		</div>
	</div>

	<div class="container">

		<!-- GRID 1: SCHOOL TYPE -->
		<div class="grid-section">
			<h2 class="grid-title">Growth by school type</h2>
			<p class="grid-view">View: growth_by_school_type</p>
<?php
	// rows come sorted by growth, so the first row is the type that grew the most
	$typerows = array();
	while( $currentrow = $typeresults->fetch_assoc() ) {
		$typerows[] = $currentrow;
	}
?>
			<p class="takeaway"><b><?= $typerows[0]["SchoolType"] ?></b> schools grew the most, an average of <b><?= signed($typerows[0]["AvgGrowth10"]) ?></b> points from PSAT 10 to SAT.</p>

			<table class="grid">
				<tr>
					<th class="left">School type</th>
					<th>Schools</th>
					<th>SAT testers</th>
					<th>Avg PSAT 10</th>
					<th>Avg SAT</th>
					<th class="left">Avg growth PSAT 10 &rarr; SAT</th>
					<th>Avg growth PSAT 11 &rarr; SAT</th>
					<th>Best school growth</th>
				</tr>
<?php
	$rownumber = 0;
	foreach($typerows as $currentrow) { // OPEN/active php loop
?>
				<tr <?php if($rownumber == 0) { echo 'class="top"'; } ?>>
					<td class="left group"><?= $currentrow["SchoolType"] ?></td>
					<td><?= $currentrow["Schools"] ?></td>
					<td><?= number_format($currentrow["SATTesters"]) ?></td>
					<td><?= intval($currentrow["AvgPSAT10"]) ?></td>
					<td><?= intval($currentrow["AvgSAT"]) ?></td>
					<td class="growth"><span class="bar" style="width: <?= max(0, intval($currentrow["AvgGrowth10"])) ?>px"></span><?= signed($currentrow["AvgGrowth10"]) ?></td>
					<td><?= signed($currentrow["AvgGrowth11"]) ?></td>
					<td><?= signed($currentrow["BestGrowth10"]) ?></td>
				</tr>
<?php
		$rownumber++;
	} // end php loop
?>
			</table>
			<p class="grid-note">Groups with only one to three schools (alternative, early/middle college, endowed academy) can swing a lot from a single school.</p>
		</div>

		<!-- GRID 2: NEED LEVEL -->
		<div class="grid-section">
			<h2 class="grid-title">Growth by need level</h2>
			<p class="grid-view">View: growth_by_need_level</p>
<?php
	$needrows = array();
	while( $currentrow = $needresults->fetch_assoc() ) {
		$needrows[] = $currentrow;
	}
?>
			<p class="takeaway">Lower-need schools grew <b><?= signed($needrows[0]["AvgGrowth10"]) ?></b> points on average and high-need schools grew <b><?= signed($needrows[2]["AvgGrowth10"]) ?></b>. The gap is real, but almost every school in every band still grew.</p>

			<table class="grid">
				<tr>
					<th class="left">Need level</th>
					<th>Schools</th>
					<th>Avg % low-income</th>
					<th>Avg PSAT 10</th>
					<th>Avg SAT</th>
					<th class="left">Avg growth PSAT 10 &rarr; SAT</th>
					<th>Schools that grew</th>
				</tr>
<?php
	foreach($needrows as $currentrow) { // OPEN/active php loop
?>
				<tr>
					<td class="left group"><?= $currentrow["NeedLevel"] ?></td>
					<td><?= $currentrow["Schools"] ?></td>
					<td><?= $currentrow["AvgLowIncomePct"] === null ? "&ndash;" : intval($currentrow["AvgLowIncomePct"]) . "%" ?></td>
					<td><?= intval($currentrow["AvgPSAT10"]) ?></td>
					<td><?= intval($currentrow["AvgSAT"]) ?></td>
					<td class="growth"><span class="bar" style="width: <?= max(0, intval($currentrow["AvgGrowth10"])) ?>px"></span><?= signed($currentrow["AvgGrowth10"]) ?></td>
					<td><?= intval($currentrow["PctSchoolsGrew"]) ?>%</td>
				</tr>
<?php
	} // end php loop
?>
			</table>
			<p class="grid-note">Need level is the state's band for a school's share of low-income students, English learners and students with disabilities.</p>
		</div>

		<!-- GRID 3: COUNTY -->
		<div class="grid-section">
			<h2 class="grid-title">Growth by county</h2>
			<p class="grid-view">View: growth_by_county</p>
<?php
	$countyrows = array();
	while( $currentrow = $countyresults->fetch_assoc() ) {
		$countyrows[] = $currentrow;
	}
	$lastcounty = $countyrows[count($countyrows) - 1];
?>
			<p class="takeaway"><b><?= $countyrows[0]["County"] ?></b> County is at the top (<b><?= signed($countyrows[0]["AvgGrowth10"]) ?></b>) and <b><?= $lastcounty["County"] ?></b> County is at the bottom (<b><?= signed($lastcounty["AvgGrowth10"]) ?></b>). A high average SAT does not always mean high growth.</p>

			<table class="grid">
				<tr>
					<th class="left">County</th>
					<th>Schools</th>
					<th>SAT testers</th>
					<th>Avg SAT</th>
					<th class="left">Avg growth PSAT 10 &rarr; SAT</th>
					<th>Avg growth PSAT 11 &rarr; SAT</th>
					<th class="left">Top-growth school</th>
				</tr>
<?php
	$rownumber = 0;
	foreach($countyrows as $currentrow) { // OPEN/active php loop
?>
				<tr <?php if($rownumber == 0) { echo 'class="top"'; } ?>>
					<td class="left group"><?= $currentrow["County"] ?></td>
					<td><?= $currentrow["Schools"] ?></td>
					<td><?= number_format($currentrow["SATTesters"]) ?></td>
					<td><?= intval($currentrow["AvgSAT"]) ?></td>
					<td class="growth"><span class="bar" style="width: <?= max(0, intval($currentrow["AvgGrowth10"])) ?>px"></span><?= signed($currentrow["AvgGrowth10"]) ?></td>
					<td><?= signed($currentrow["AvgGrowth11"]) ?></td>
					<td class="left"><?= $currentrow["TopGrowthSchool"] ?></td>
				</tr>
<?php
		$rownumber++;
	} // end php loop
?>
			</table>
			<p class="grid-note">Averages count every school once. Growth averages only use schools that have both a PSAT and an SAT score.</p>
		</div>

	</div>

	<!-- BOTTOM BANNER -->
	<div id="banner">
		<div class="container">
			<h2>See how your school's classes have grown.</h2>
			<a href="data.html" class="button-white">Explore the Data</a>
			<div class="clear"></div>
		</div>
	</div>

</body>
</html>
