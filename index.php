<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Trajectory | Home</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css?v=3">
</head>
<body>

	<!-- NAVIGATION BAR -->
	<div id="nav">
		<div class="container">
			<a href="index.php" id="logo"><img src="images/logo.png" alt="Trajectory logo">Trajectory</a>
			<div id="nav-links">
				<a href="data.php">Data</a>
				<a href="findings.php">Findings</a>
				<a href="simulator.php">Simulator</a>
				<a href="resources.php">Sources</a>
			</div>
			<div class="clear"></div>
		</div>
	</div>

	<!-- HERO SECTION -->
	<div id="hero">
		<div class="container">
			<div id="hero-text">
				<h1>Discovering the trends that accelerate growth in academia</h1>
				<p>We follow every graduating class from its PSAT to its SAT across Connecticut's high-schools, learning what actually helped students grow.</p>
				<a href="simulator.php" class="button-white">Try the Simulator</a>
				<a href="data.php" class="button-outline">Explore the data</a>
			</div>

			<div id="hero-card">
				<p class="card-label">Try these to grow your score</p>
				<div id="gauge">
					<p id="gauge-score">1340</p>
					<p id="gauge-note">possible, up from 1180</p>
				</div>
				<span class="chip">+ Khan Academy daily</span>
				<span class="chip">+ Review your PSAT report</span>
				<br>
				<span class="chip">+ Full practice tests</span>
				<span class="chip">+ Study group</span>
			</div>
			<div class="clear"></div>
		</div>
	</div>

	<!-- PURPOSE AND ASSUMPTIONS SECTION -->
	<div id="purpose" class="container section">
		<div id="purpose-text">
			<h2>We're not looking for the highest scores, but the highest changes in growth.</h2>
			<h2>We tracked the PSAT and SAT scores of graduating classes from 2016-2026 in Connecticut</h2>
			<h2>We then derived the top patterns that are helping students achieve the highest growth.</h2>
		</div>
		<div id="purpose-image">
			<img src="images/classroom.jpg" alt="Teacher in front of a classroom of students">
		</div>
		<div class="clear"></div>
	</div>

	<!-- EXPLORE THE DATA SECTION -->
	<div class="container section">
		<div id="map-box">
			<img src="images/ct-map.png" alt="Map of Connecticut high schools">
		</div>
		<div id="explore-box">
			<h2>Explore the Data and the Trends</h2>
			<p>See which schools grew the most and how growth differs by school type, from PSAT to SAT.</p>
			<a href="data.php" class="button-blue">Explore Data &rarr;</a>
		</div>
		<div class="clear"></div>
	</div>

	<!-- SIMULATOR PREVIEW SECTION -->
	<div class="container section">
		<h2 id="sim-title">Simulate your trajectory</h2>

		<!-- Step 1 -->
		<div class="step">
			<p class="step-label">1 &middot; Take the 10-question test</p>
			<div class="progress"><div class="progress-fill"></div></div>
			<p class="question-count">Question 6 of 10 &middot; Math</p>
			<p class="question">If 3x + 7 = 25, what is the value of x?</p>
			<p class="answer">A &nbsp;4</p>
			<p class="answer answer-picked">B &nbsp;6</p>
			<p class="answer">C &nbsp;8</p>
			<p class="answer">D &nbsp;18</p>
		</div>

		<!-- Step 2 -->
		<div class="step">
			<p class="step-label">2 &middot; Get your predicted SAT</p>
			<p id="big-score">1160</p>
			<p>Likely range 1080&ndash;1240</p>
			<p>Reading &amp; Writing 690 &middot; Math 470</p>
			<div id="slider">
				<div id="slider-start"></div>
				<div id="slider-end"></div>
			</div>
			<p id="slider-note">CT average 998 &nbsp;<b>You 1160</b></p>
			<p class="small-note">Higher than 92% of Connecticut high school SAT averages.</p>
		</div>

		<!-- Step 3 -->
		<div class="step step-last">
			<p class="step-label">3 &middot; Compare to Connecticut schools</p>
			<p class="question">Schools closest to you</p>
			<p class="habit"><span class="points">1167</span>Lyme-Old Lyme High School</p>
			<p class="habit"><span class="points">1164</span>Guilford High School</p>
			<p class="habit habit-on"><span class="points">1160</span>You</p>
			<p class="habit"><span class="points">1158</span>Newtown High School</p>
			<a href="simulator.php" class="button-blue button-full">Start the simulator</a>
		</div>
		<div class="clear"></div>
	</div>

	<!-- BOTTOM BANNER -->
	<div id="banner">
		<div class="container">
			<h2>See how your school's classes have grown.</h2>
			<a href="data.php" class="button-white">Explore the Data</a>
			<div class="clear"></div>
		</div>
	</div>

	<!-- TOUR VIDEO POPUP (shows the first time someone visits) -->
	<div id="tour">
		<div id="tour-box">
			<button id="tour-close" type="button" aria-label="Close the tour">&times;</button>
			<video id="tour-video" src="images/tour.mp4" muted autoplay playsinline></video>
			<div id="tour-progress"><div id="tour-fill"></div></div>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script>
		// sessionStorage is cleared when the tab closes, so the tour shows again on every new visit.
		if (sessionStorage.getItem("tourClosed") != "yes") {
			$("#tour").show();
			// If the browser blocks autoplay, show the normal video buttons so they can press Play.
			$("#tour-video")[0].play().catch(function() {
				$("#tour-video").attr("controls", true);
			});
		}

		// Fill the progress bar as the video plays.
		$("#tour-video").on("timeupdate", function() {
			$("#tour-fill").css("width", (this.currentTime / this.duration * 100) + "%");
		});

		// The X stops the video and hides the popup.
		$("#tour-close").click(function() {
			$("#tour-video")[0].pause();
			$("#tour").hide();
			sessionStorage.setItem("tourClosed", "yes");
		});
	</script>

</body>
</html>
