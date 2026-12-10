<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Trajectory | Sources</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css?v=10">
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
				<a href="resources.php" class="active">Sources</a>
			</div>
			<div class="clear"></div>
		</div>
	</div>

	<!-- SOURCES HERO -->
	<div id="sources-hero">
		<div class="container">
			<h1>To trust our findings,<br>you must trust the data.</h1>
			<div id="hero-line"></div>
			<p><a href="#sources"><span class="num">01</span> Sources</a></p>
			<p><a href="#resources"><span class="num">02</span> Resources</a></p>
		</div>
	</div>

	<div class="container">

		<!-- 01 SOURCES: a dropdown that starts open ("open"); click the title to close it -->
		<details class="source-group" open>
			<summary><h2 class="source-title" id="sources">01 Sources</h2></summary>

		<a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202018.pdf" class="source-card" target="_blank">
			<h3>Class of 2018 Scores</h3>
			<p>EdSight and College Board PDF of average PSAT 10, PSAT 11 and SAT scores for every Connecticut high school.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202019.pdf" class="source-card" target="_blank">
			<h3>Class of 2019 Scores</h3>
			<p>The same report for the next class, so we can follow one class from PSAT to SAT.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202020.pdf" class="source-card source-card-last" target="_blank">
			<h3>Class of 2020 Scores</h3>
			<p>The same report for the Class of 2020, the main class we compare across the site.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://public-edsight.ct.gov/overview/profile-and-performance-reports" class="source-card" target="_blank">
			<h3>School Reports 2024–25</h3>
			<p>EdSight’s report for each school. We used its share of low-income students to set each school’s need level.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="school-websites.php" class="source-card">
			<h3>School Websites</h3>
			<p>Each school’s website, course catalog and profile, for the classes and support it offers. See all the links for the top ten schools.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://services1.arcgis.com/FCaUeJ5SOVtImake/ArcGIS/rest/services/CTTowns/FeatureServer/0" class="source-card source-card-last" target="_blank">
			<h3>Town Boundaries</h3>
			<p>The CTTowns map layer (ArcGIS Online) that draws the towns on the Connecticut Growth Map.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://portal.ct.gov/dph/-/media/dph/dph-2025/local-health-admin/principal-communities-2025.pdf" class="source-card" target="_blank">
			<h3>Town Listings</h3>
			<p>CT Department of Public Health’s Principal Communities list, used to match village addresses like Storrs to their town.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://portal.ct.gov/SOTS/Register-Manual/Section-VII/Towns-Villages-and-Districts-with-No-Post-Office-of-Same-Name" class="source-card" target="_blank">
			<h3>State Register and Manual</h3>
			<p>CT Secretary of the State’s yearly manual, a second check on which town each village belongs to.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://satsuite.collegeboard.org/practice/practice-tests/bluebook" class="source-card source-card-last" target="_blank">
			<h3>Digital SAT Practice</h3>
			<p>College Board question types and score scale our simulator imitates. Our team wrote the questions.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://www.cde.state.co.us/schoolview/explore/growth" class="source-card" target="_blank">
			<h3>Colorado Growth Reports</h3>
			<p>Colorado’s SchoolView tool shows how much students at each school and district grow on state tests from year to year.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://portal.ct.gov/sde/student-assessment/sat/connecticut-sat-school-day" class="source-card" target="_blank">
			<h3>CT SAT School Day</h3>
			<p>The state’s page on the SAT every Connecticut 11th grader takes in school, with FAQs for families.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://reports.collegeboard.org/sat-suite-program-results" class="source-card source-card-last" target="_blank">
			<h3>SAT Assessment Suite</h3>
			<p>The College Board’s yearly SAT, PSAT/NMSQT and PSAT 10 results, nationally and by state.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://satsuite.collegeboard.org/practice/practice-tests/bluebook" class="source-card" target="_blank">
			<h3>Bluebook Practice Tests</h3>
			<p>For students: free, full-length official digital SAT practice tests, scored like the real test.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://satsuite.collegeboard.org/practice/khan-academy" class="source-card" target="_blank">
			<h3>Khan Academy SAT Prep</h3>
			<p>For students: free official math and reading and writing lessons for the digital SAT.</p>
			<span class="arrow">&rarr;</span>
		</a>
			<div class="clear"></div>
		</details>

		<!-- 02 RESOURCES: two dropdowns, both start open -->
		<h2 class="source-title" id="resources">02 Resources</h2>

		<details class="source-group" open>
			<summary><h3 class="group-title">Supports our approach</h3></summary>

		<a href="https://newsroom.collegeboard.org/new-data-links-20-hours-personalized-official-sat-practice-khan-academy-115-point-average-score" class="source-card" target="_blank">
			<h3>Practice and Score Gains</h3>
			<p>College Board (2017): 20 hours of free practice is linked to 115-point gains from PSAT to SAT.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://www.brookings.edu/articles/act-sat-for-all-a-cheap-effective-way-to-narrow-income-gaps-in-college/" class="source-card" target="_blank">
			<h3>SAT for All</h3>
			<p>Testing every student in school, as Connecticut does, raises college enrollment for low-income students.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://opportunityinsights.org/paper/test-scores/" class="source-card source-card-last" target="_blank">
			<h3>Scores Predict College Trajectory</h3>
			<p>Friedman et al. (2024): SAT scores predict college grades better than high school GPA.</p>
			<span class="arrow">&rarr;</span>
		</a>
			<div class="clear"></div>
		</details>

		<details class="source-group" open>
			<summary><h3 class="group-title">Additional resources</h3></summary>

		<a href="https://www.edweek.org/teaching-learning/entrance-exam-coaching-how-much-payoff/2009/05" class="source-card" target="_blank">
			<h3>Coaching Adds Little</h3>
			<p>Briggs (2009) found paid SAT coaching adds only about 30 points on average.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://consortium.uchicago.edu/publications/high-school-GPAs-and-ACT-scores-as-predictors-of-college-completion" class="source-card" target="_blank">
			<h3>GPA Predicts Better</h3>
			<p>UChicago (2020): high school grades predict college graduation better than test scores.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://fairtest.org/test-optional-list/" class="source-card source-card-last" target="_blank">
			<h3>Test-Optional Colleges</h3>
			<p>FairTest’s list shows most four-year colleges no longer require SAT scores.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://www.brookings.edu/articles/sat-math-scores-mirror-and-maintain-racial-inequity/" class="source-card" target="_blank">
			<h3>Scores and Inequality</h3>
			<p>Brookings on how SAT scores track family income and race, which is why we compare growth.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://edopportunity.org/opportunity/" class="source-card" target="_blank">
			<h3>Educational Opportunity Project</h3>
			<p>Stanford’s maps of test scores and learning growth for schools and districts across the U.S.</p>
			<span class="arrow">&rarr;</span>
		</a>

		<a href="https://highschooltrends.org/compare" class="source-card source-card-last" target="_blank">
			<h3>High School Trends</h3>
			<p>An online tool that lets you compare high schools side by side on their academic results.</p>
			<span class="arrow">&rarr;</span>
		</a>
			<div class="clear"></div>
		</details>
	</div>

	<!-- BOTTOM BANNER -->
	<div id="banner">
		<div class="container">
			<h2>See how your school's classes have grown</h2>
			<a href="data.php" class="button-white">Explore the Data</a>
			<div class="clear"></div>
		</div>
	</div>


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
