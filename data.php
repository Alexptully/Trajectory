<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Trajectory | Data</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css?v=5">
</head>
<body>

	<!-- NAVIGATION BAR -->
	<div id="nav">
		<div class="container">
			<a href="index.php" id="logo"><img src="images/logo.png" alt="Trajectory logo">Trajectory</a>
			<div id="nav-links">
				<a href="data.php" class="active">Data</a>
				<a href="findings.php">Findings</a>
				<a href="simulator.php">Simulator</a>
				<a href="resources.php">Sources</a>
			</div>
			<div class="clear"></div>
		</div>
	</div>

	<!-- DATA PAGES -->
	<div id="data-hero">
		<div class="container">
			<h1>Explore the Data</h1>

			<a href="connecticutgrowthmap.php" class="data-card">
				<h2>Connecticut Growth Map</h2>
				<p>Explore the growth of Connecticut's different schools by town, with a county summary table.</p>
				<span class="view">View page &rarr;</span>
				<img src="images/preview-map.png" alt="Preview of the Connecticut Growth Map page">
				<div class="fade"></div>
			</a>

			<a href="beat-the-odds.php" class="data-card">
				<h2>Who Grew More Than Predicted?</h2>
				<p>Compare each school's actual score gain with its predicted gain, with a need-level summary table.</p>
				<span class="view">View page &rarr;</span>
				<img src="images/preview-beat.png" alt="Preview of the Who Grew More Than Predicted page">
				<div class="fade"></div>
			</a>

			<a href="school-type-growth.php" class="data-card last">
				<h2>PSAT and SAT Growth by School Type</h2>
				<p>See how score growth differs by school type and need level, with a school-type summary table.</p>
				<span class="view">View page &rarr;</span>
				<img src="images/preview-growth.png" alt="Preview of the PSAT and SAT Growth by School Type page">
				<div class="fade"></div>
			</a>

			<div class="clear"></div>
		</div>
	</div>

	<!-- BOTTOM BANNER -->
	<div id="banner" class="banner-joined">
		<div class="container">
			<h2>See how your school's classes have grown.</h2>
			<a href="data.php" class="button-white">Explore the Data</a>
			<div class="clear"></div>
		</div>
	</div>

</body>
</html>
