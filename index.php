<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Trajectory | Home</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css?v=8">
	<style>
		/* "What we found" heading matches the simulator heading. Move to style.css if we keep it. */
		#found-title { font-size: 40px; font-weight: 700; margin: 0 0 30px 0; }
		#found .trend { min-height: 0; height: 200px; }
		#found .trend-number { font-size: 24px; line-height: 1.25; }
		.card-label { text-align: center; }
		#hero-card { text-align: center; }
		.chip { margin: 0 2px 8px 2px; }
		#gauge-note { width: 130px; margin: 6px auto 0 auto; line-height: 1.4; }

		/* Hero (swapped): white, dark text, photo pinned to the right edge filling the section's height */
		#hero { position: relative; overflow: hidden; background-color: white; color: #111111; padding: 0; }
		#hero-text { padding: 70px 0 70px 0; }
		#hero-text .button-outline { color: #0b48b8; border-color: #0b48b8; }
		#hero-image { position: absolute; top: 0; right: 0; bottom: 0; width: calc(50% + 100px); }
		#hero-image img { width: 100%; height: 100%; object-fit: cover; }

		/* Purpose (swapped): blue band, white text, card sits on the bottom edge */
		#purpose { background-color: #0b48b8; color: white; padding-top: 55px; }
		#purpose-text { padding: 20px 0 30px 0; width: 400px; }

	</style>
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

	<!-- HERO SECTION: title on the left, teacher photo pinned to the right edge -->
	<div id="hero">
		<div class="container">
			<div id="hero-text">
				<h1>Uncovering the trends that accelerate SAT growth for high schools</h1>
				<p>We follow every graduating class from its PSAT to its SAT across Connecticut's high schools, so school administrators can see which schools grow students the most and what they do differently.</p>
				<a href="data.php" class="button-blue">Explore the data</a>
				<a href="findings.php" class="button-outline">Read the findings</a>
			</div>
			<div class="clear"></div>
		</div>
		<div id="hero-image">
			<img src="images/classroom.jpg" alt="Teacher in front of a classroom of students">
		</div>
	</div>

	<!-- PURPOSE SECTION: blue band with the SAT growth card -->
	<div id="purpose">
		<div class="container">
			<div id="purpose-text">
				<h2>We're not looking for the highest scores, but the highest changes in growth.</h2>
				<h2>We tracked the PSAT and SAT scores of Connecticut high schools, and derived the patterns helping students grow.</h2>
			</div>

			<div id="hero-card">
				<p class="card-label">SAT growth</p>
				<div id="gauge">
					<p id="gauge-score">+90</p>
					<p id="gauge-note">points, typical school gain from PSAT 10 to SAT</p>
				</div>
				<span class="chip">+ College-level classes</span>
				<span class="chip">+ Counselor plans</span>
				<br>
				<span class="chip">+ Free SAT practice</span>
				<span class="chip">+ Extra help in the week</span>
			</div>
			<div class="clear"></div>
		</div>
	</div>

	<!-- EXPLORE THE DATA SECTION -->
	<div class="container section">
		<div id="map-box">
			<img src="images/ct-map.png" alt="Map of Connecticut high schools">
		</div>
		<div id="explore-box">
			<h2>Explore the Data and the Trends</h2>
			<p>Find schools that grew more than predicted, compare growth by school type, and map growth by town.</p>
			<a href="data.php" class="button-blue">Explore Data &rarr;</a>
		</div>
		<div class="clear"></div>
	</div>

	<!-- KEY FINDINGS -->
	<div id="found" class="container section">
		<h2 id="found-title">What we found</h2>
		<div class="trend"><p class="trend-number">Math gains are the largest difference</p><p class="trend-text">Median math gains at high-need versus lower-need schools have the largest gap of +32 versus +58. Reading gains are much closer.</p></div>
		<div class="trend"><p class="trend-number">Half the growth happens in 10th grade</p><p class="trend-text">The largest gains are from PSAT 10 to PSAT 11.</p></div>
		<div class="trend last"><p class="trend-number">22 of 41</p><p class="trend-text">high-need schools grew more than their income-based prediction. Need shapes growth, but it does not decide it.</p></div>
		<div class="clear"></div>
		<a href="findings.php" class="button-blue">Read all findings &rarr;</a>
	</div>

	<!-- SIMULATOR PREVIEW SECTION -->
	<div class="container section">
		<h2 id="sim-title">Scrolled this far and you're actually a student?<br>Try our simulator</h2>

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
			<h2>See how your school compares</h2>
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

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script>
		// sessionStorage is cleared when the tab closes, so the tour shows again on every new visit.
		if (false) {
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


	<!-- BACK TO TOP: shows after scrolling down, scrolls smoothly to the top -->
	<a href="#" id="to-top" aria-label="Back to top">&uarr;</a>
	<script>
		window.addEventListener("scroll", function () {
			document.getElementById("to-top").style.display = window.scrollY > 600 ? "block" : "none";
		});
		document.getElementById("to-top").addEventListener("click", function (e) {
			e.preventDefault();
			window.scrollTo({ top: 0, behavior: "smooth" });
		});
	</script>
</body>
</html>
