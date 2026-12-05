<?php
/*
	PART 1: REQUIRED. Place ONCE at top of file (before html)
	Same database login as the other Trajectory pages (simulator.php, beat-the-odds.php).
*/
$host = 'webdev.iyaserver.com';
$userid = 'aptully_guest';
$userpw = "ThisIsThePassword";
$db = 'aptully_Trajectory';

// newer PHP stops the whole page on any SQL error; this makes a failed query
// just return false instead, so the page can still load if the views are missing
mysqli_report(MYSQLI_REPORT_OFF);

$mysql = new mysqli($host, $userid, $userpw, $db);
$mysql->set_charset('utf8mb4');

/*
	PART 2: one query per summary VIEW (see trajectory_views.sql)
	The views already do the math (COUNT, SUM, AVG of SAT minus PSAT),
	so every grid on this page is an aggregate conclusion, not raw school rows.
*/
$typesql = "SELECT * FROM growth_by_school_type";
$needsql = "SELECT * FROM growth_by_need_level";
$countysql = "SELECT * FROM growth_by_county";

$typeresults = $mysql->query($typesql);
$needresults = $mysql->query($needsql);
$countyresults = $mysql->query($countysql);

// if the views haven't been created yet, the rest of the page still loads
$viewsready = ($typeresults && $needresults && $countyresults);

// put each view's rows in a list (the takeaway sentences use the first and last rows)
$typerows = array();
$needrows = array();
$countyrows = array();
if($viewsready) {
    while( $currentrow = $typeresults->fetch_assoc() ) { $typerows[] = $currentrow; }
    while( $currentrow = $needresults->fetch_assoc() ) { $needrows[] = $currentrow; }
    while( $currentrow = $countyresults->fetch_assoc() ) { $countyrows[] = $currentrow; }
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
	<link rel="stylesheet" href="style.css?v=4">
</head>
<body>

	<!-- NAVIGATION BAR -->
	<div id="nav">
		<div class="container">
			<a href="index.php" id="logo"><img src="images/logo.png" alt="Trajectory logo">Trajectory</a>
			<div id="nav-links">
				<a href="data.php">Data</a>
				<a href="findings.php" class="active">Findings</a>
				<a href="simulator.php">Simulator</a>
				<a href="resources.php">Sources</a>
			</div>
			<div class="clear"></div>
		</div>
	</div>

	<!-- PAGE TITLE -->
	<div id="page-hero">
		<div class="container">
			<h1>What did the fastest-growing schools do?</h1>
			<p>We found the ten Connecticut high schools whose average scores grew the most from the PSAT 10 to the SAT, then researched the classes and support each one offers.</p>
		</div>
	</div>

	<div class="container">

		<!-- GROWTH ACROSS ALL SCHOOLS: three data grids, one per summary view -->
		<h2 class="findings-title">Growth across all 197 schools</h2>
		<p class="findings-note">Before looking at the top ten, here is how every school we track grew, grouped three ways. Growth is how far a school's SAT average rose above its PSAT average.</p>
<?php
	if(!$viewsready) {
		// put the error into a comment block of the webpage, show a short note on screen
		echo "<!-- SQL error: " . $mysql->error . " -->";
?>
		<p class="takeaway">The summary tables will appear here once <b>trajectory_views.sql</b> has been run in phpMyAdmin.</p>
<?php
	} else {
		echo "<!-- SQL: $typesql | $needsql | $countysql -->";
		$lastcounty = $countyrows[count($countyrows) - 1];
?>

		<!-- GRID 1: SCHOOL TYPE -->
		<h3 class="grid-title">By school type</h3>
		<p class="grid-view">View: growth_by_school_type</p>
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
			<tr<?php if($rownumber == 0) { echo ' class="top"'; } ?>>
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

		<!-- GRID 2: NEED LEVEL -->
		<h3 class="grid-title">By need level</h3>
		<p class="grid-view">View: growth_by_need_level</p>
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

		<!-- GRID 3: COUNTY -->
		<h3 class="grid-title">By county</h3>
		<p class="grid-view">View: growth_by_county</p>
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
			<tr<?php if($rownumber == 0) { echo ' class="top"'; } ?>>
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
<?php
	} // end of views check
?>

		<!-- TOP 10 TABLE -->
		<h2 class="findings-title">The ten biggest gains</h2>
		<p class="findings-note">Ranked by the change in average total score from PSAT 10 to SAT. Click a school to see what they do to help students grow.</p>
		<table id="top-table">
			<tr>
				<th>#</th>
				<th>School</th>
				<th>Town</th>
				<th>Type</th>
				<th>Need level</th>
				<th class="number">PSAT 10</th>
				<th class="number">SAT</th>
				<th class="number">Change</th>
			</tr>
				<tr class="school-row">
					<td>1</td>
					<td class="school-name">Marine Science Magnet High School</td>
					<td>Groton</td>
					<td>Magnet</td>
					<td>Moderate</td>
					<td class="number">979</td>
					<td class="number">1138</td>
					<td class="number gain">+159</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Math courses:</b> Algebra I, Geometry, Algebra II and Honors Algebra II, Honors Precalculus, AP Calculus AB and BC, AP Statistics, and Real World Math and Statistics.</li>
							<li><b>English courses:</b> English I, English II/Honors, American Literature, AP English Language and Composition, AP English Literature and Composition, and ECE English Composition.</li>
							<li><b>Direct test preparation:</b> Current descriptions include SAT preparation in regular instruction, including English I, AP Calculus AB, and AP Statistics.</li>
							<li><b>Financial access:</b> The school describes AP/ECE fee assistance, including full program-fee waivers for eligible students.</li>
							<li><b>Targeted academic help:</b> Its 2023 Blue Ribbon application describes a Math Lounge staffed by math teachers during four schedule blocks and before school daily.</li>
							<li><b>Individual intervention:</b> A Student Support Team reviews needs and develops measurable intervention plans. A lead interventionist supports reading, writing, and learning skills.</li>
							<li><b>Individual planning:</b> Students work with a counselor and advisor on a Student Success Plan with academic and personal goals.</li>
							<li><b>Recommendation procedures:</b> Teacher recommendation forms should be completed at least two weeks before application deadlines, with a résumé or activities list.</li>
							<li><b>Planning tools:</b> SchooLinks, accessed through Clever, supports college searches, career assessments, scholarship matching, and community-service tracking in grades 9–12 advisory.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://www.msmhs.com/what-we-do/academics/courses-offered">Courses offered</a><a href="https://nationalblueribbonschools.ed.gov/assets/winning/asset/2023/school_application/23ct103pu_marine_science_magnet_high_school_finalapplication.pdf">2023 Blue Ribbon application</a><a href="https://www.msmhs.com/student-life/school-counseling">School counseling</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>2</td>
					<td class="school-name">Greenwich High School</td>
					<td>Greenwich</td>
					<td>Traditional</td>
					<td>Lower</td>
					<td class="number">1025</td>
					<td class="number">1174</td>
					<td class="number gain">+149</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Historical evidence:</b> The 2019 profile documents 29 AP courses, 70 honors courses, and seven UConn college-credit courses.</li>
							<li><b>Math courses:</b> Algebra I, Geometry, Algebra II, precalculus, statistics, AP Calculus AB and BC, and AP Statistics.</li>
							<li><b>English courses:</b> Essay Writing, American Literature, British Literature, Journalism, AP English Language and Composition, and AP English Literature and Composition.</li>
							<li><b>AVID:</b> The 2019 profile describes college preparation through writing, inquiry, collaboration, organization, and research.</li>
							<li><b>Innovation Lab:</b> An interdisciplinary, team-taught, project-based program offered college-preparatory and honors coursework.</li>
							<li><b>Additional pathways:</b> Independent study and Honors Science Research are documented in the profile.</li>
							<li><b>Participation evidence:</b> In May 2018, 841 students took 2,131 AP exams; 91% of exams earned a score of 3 or higher.</li>
							<li><b>Academic and emotional support:</b> The Education and Wellness Center opened in October 2019, combining study-skills support, academic services, and mental-health support.</li>
							<li><b>Counselor support:</b> Students and families work with a house-based school counselor on postsecondary planning.</li>
							<li><b>Essay preparation:</b> Current school information advertises annual essay workshops in May of junior year and links to free College Essay Guy resources.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://ghs.greenwichschools.org/uploaded/high_school/guidance/GHS_2019_Profile.pdf">2019 school profile</a><a href="https://greenwichfreepress.com/schools/opening-of-greenwich-high-schools-education-and-wellness-center-marked-with-ribbon-cutting-129638/">Education and Wellness Center opening</a><a href="https://ghs.greenwichschools.org/academics/guidance/post-high-school-planning">Post-high-school planning</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>3</td>
					<td class="school-name">Tolland High School</td>
					<td>Tolland</td>
					<td>Traditional</td>
					<td>Lower</td>
					<td class="number">989</td>
					<td class="number">1134</td>
					<td class="number gain">+145</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Historical tutoring evidence:</b> The 2018–2019 handbook documents teacher help after school from 1:55–2:15 p.m.</li>
							<li><b>Peer support:</b> National Honor Society students provided tutoring, arranged with help from counselors.</li>
							<li><b>Newer course evidence:</b> The 2026–2027 catalog lists college-preparatory and honors Algebra II, college-preparatory Precalculus, Honors Advanced Precalculus, Probability and Statistics, and UConn ECE opportunities.</li>
							<li><b>Different levels of instruction:</b> An algebra-reinforcement course prepares students who need extra support before college-preparatory Algebra II.</li>
							<li><b>Counseling curriculum:</b> The 2024 application workshop describes individual planning and Eagle Block workshops on essays, Common App questions, deadlines, and community-college applications.</li>
							<li><b>Advanced mathematics:</b> AP Calculus A and B together prepare students for the AP Calculus AB examination.</li>
							<li><b>Applied learning:</b> Probability and Statistics includes data analysis and probability; the college-preparatory version includes a survey project and presentation.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://cdnsm5-ss2.sharpschool.com/UserFiles/Servers/Server_891766/File/Bulletin/THS%20Student%20HB%202018-2019%20School%20Datebooks.pdf">2018–2019 handbook</a><a href="https://cdnsm5-ss2.sharpschool.com/UserFiles/Servers/Server_891766/Image/Counseling/Course%20Catalog%202026-2027.pdf">2026–2027 course catalog</a><a href="https://www.ths.tolland.k12.ct.us/UserFiles/Servers/Server_891766/File/Counseling/Seniors/2024%202025/College%20Application%20Workshop%20parents%202024.pdf">2024 application workshop</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>4</td>
					<td class="school-name">Fairfield Ludlowe High School</td>
					<td>Fairfield</td>
					<td>Traditional</td>
					<td>Lower</td>
					<td class="number">1038</td>
					<td class="number">1180</td>
					<td class="number gain">+142</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Historical evidence:</b> The 2019–2020 profile documents 23 AP courses.</li>
							<li><b>Math courses:</b> Honors Geometry, Honors Algebra II, Honors Precalculus, AP Statistics, AP Calculus AB and BC, and Multivariable Calculus.</li>
							<li><b>English courses:</b> Honors English in grades 9–12, AP Language and Composition, AP Literature and Composition, and an AP Language/American Studies option.</li>
							<li><b>Science courses:</b> AP Biology, AP Chemistry, AP Environmental Science, and AP Physics I and II.</li>
							<li><b>College-credit opportunities:</b> UConn ECE offerings included AP Literature and Composition and AP U.S. History.</li>
							<li><b>Participation evidence:</b> The profile reports 434 AP students and 807 AP exams, including 518 scores of 3 or higher.</li>
							<li><b>Curriculum planning:</b> The older planning guide instructs students to review PSAT results, check transcripts, and choose senior courses supporting their postsecondary plans.</li>
							<li><b>Newer tools:</b> The current senior resource page links to SchooLinks, formerly Naviance, and uses Google Classroom for updates.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://resources.finalsite.net/images/v1574688428/fairfieldschoolsorg/hulrzwwfovxzpeoc5dvq/19-20SchoolProfileupdated.pdf">2019–2020 school profile</a><a href="https://schcdn.fairfieldschools.org/flhs/content/uploads/2017/01/Post-High-School-Planning-Book.pdf">Older post-high-school planning guide</a><a href="https://sites.google.com/fairfieldschools.net/school-counseling-and-student-/grade-12">Senior planning resources</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>5</td>
					<td class="school-name">Farmington High School</td>
					<td>Farmington</td>
					<td>Traditional</td>
					<td>Lower</td>
					<td class="number">1034</td>
					<td class="number">1173</td>
					<td class="number gain">+139</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Newer course evidence:</b> The 2026–2027 program lists Algebra I, Geometry, Algebra II pathways, Advanced Topics in Algebra II, Honors Precalculus, AP Calculus AB and BC, and AP Statistics.</li>
							<li><b>College-credit statistics:</b> Descriptive Statistics and Probability, paired with Inferential Statistics, can provide UConn ECE credit.</li>
							<li><b>Applied learning:</b> The Sports Analytics Honors capstone uses data collection, analysis, visualization, and communication while working with a school sports team.</li>
							<li><b>Additional support:</b> The catalog describes a mathematics course required for seniors who have not met the school’s math graduation standard.</li>
							<li><b>Scheduled academic help:</b> The 2022–2023 plan calls for a WIN block during Hawk’s Nest for regular support.</li>
							<li><b>Instructional approach:</b> The plan emphasizes tiered interventions, timely feedback, student monitoring of learning, and UConn/Tunxis partnerships.</li>
							<li><b>College-planning curriculum:</b> Counselor-led classroom lessons begin in junior year and continue into senior year as needed.</li>
							<li><b>Individual counselor support:</b> Juniors have a scheduled appointment with their counselor to discuss postsecondary plans.</li>
							<li><b>Family support:</b> Juniors and parents are invited to winter Junior Planning Night, college fairs, and financial-aid programs.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://sites.google.com/fpsct.org/fhsprogramofstudies/course-descriptions/mathematics">Mathematics program</a><a href="https://fpsct.org/wp-content/uploads/2023/11/FHSSchoolDevelopmentPlan22-23.pdf">2022–2023 development plan</a><a href="https://sites.google.com/fpsct.org/fhs-counseling/post-secondary-planning">College planning</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>6</td>
					<td class="school-name">Joel Barlow High School</td>
					<td>Redding</td>
					<td>Traditional</td>
					<td>Lower</td>
					<td class="number">1055</td>
					<td class="number">1192</td>
					<td class="number gain">+137</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Math courses:</b> AP Calculus AB and BC, AP Statistics, College Math, Introduction to Data Science, Statistics and Probability, and Personal Finance.</li>
							<li><b>English courses:</b> English I–IV, Honors English II, AP English Language and Composition, AP English Literature and Composition, and writing/literature electives.</li>
							<li><b>Additional AP courses:</b> Biology, Chemistry, Physics I, Environmental Science, U.S. History, government, Psychology, French, Spanish, Computer Science, Art, and Music Theory.</li>
							<li><b>Special programs:</b> Science Research I/II, engineering/robotics, flight technology, CAD/manufacturing/3D printing, and Independent Study, Online Learning, and Dual Enrollment (ISOLDE).</li>
							<li><b>College counselor support:</b> The College &amp; Career Center supports student portfolios, personalized postsecondary plans, college research, representative visits, and scholarship searches.</li>
							<li><b>Test-preparation resources:</b> Khan Academy, ePrep, College Planning Partnerships, Kaplan, Princeton Review, Revolution Prep, Huntington, Sylvan, and College Board. These are resource referrals; the page does not establish that commercial courses are school-funded.</li>
							<li><b>Testing access:</b> Its October 2026 notice confirms free PSAT testing for grades 10–11. It states this was their only PSAT opportunity that year.</li>
							<li><b>Tools used:</b> Scoir, Common App, FAFSA, CSS Profile, BigFuture, and College Essay Guy.</li>
							<li><b>Rules and limitations:</b> No published college-application maximum was found. ISOLDE requires prior approval/contracts and generally cannot duplicate Barlow courses. Its CT State partnership lists eligibility conditions and up to two courses per semester.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://docs.google.com/presentation/d/1Jz5V3-noQDavJ6ndgUgP345KR7gCgczR45HixjjiLLU/htmlpresent">2026–2027 Course Presentation</a><a href="https://sites.google.com/er9.org/isolde">ISOLDE</a><a href="https://www.joelbarlowps.org/collegeandcareer">College &amp; Career Center</a><a href="https://jbhs.er9.org/index.php?articleID=91499486&amp;pageID=smartSiteFeed&amp;psqFeed=true">2026 PSAT Notice</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>7</td>
					<td class="school-name">Trumbull High School</td>
					<td>Trumbull</td>
					<td>Traditional</td>
					<td>Lower</td>
					<td class="number">1010</td>
					<td class="number">1145</td>
					<td class="number gain">+135</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Math courses:</b> Algebra I, Geometry, Algebra II, Precalculus, AP Calculus AB, AP/UConn Calculus BC, AP Statistics, and UConn Multivariable Calculus.</li>
							<li><b>English courses:</b> English 9–12 at different instructional levels, AP English Language and Composition, AP English Literature and Composition, and electives such as Shakespeare.</li>
							<li><b>College-credit opportunities:</b> UConn ECE and SCSU coursework across academic subjects, accounting, marketing, education, sociology, and agriscience.</li>
							<li><b>Special programs:</b> Agriscience, DECA/school-store experience, cybersecurity, video game design, web design, and arts programs.</li>
							<li><b>College counselor support:</b> Annual course planning, junior postsecondary planning, senior seminars, recommendation interviews, application/document help, parent programs, Financial Aid Night, and college visits.</li>
							<li><b>Free test preparation:</b> The counseling department explicitly links to free official PSAT/SAT practice through Khan Academy.</li>
							<li><b>Paid test preparation:</b> Fall 2026 Continuing Education offered separate SAT English and SAT Math courses, taught by THS staff. Each included five sessions and cost $180, or $360 for both. These particular sessions have ended.</li>
							<li><b>Tools used:</b> Naviance, Common App, counselor Google Classrooms, application checklists, and recorded planning presentations.</li>
							<li><b>Rules and limitations:</b> Students independently register for additional SAT tests. No published school-specific application maximum or numerical prep-course cap was found. AP/dual-enrollment courses have individual requirements and fees; students needing assistance are directed to their counselor.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://docs.google.com/document/d/e/2PACX-1vQPm0afoSVAfKl_LLjbAcFRrqRjNzLTU_pecxbBz_BIg-NauL9GB0swKDzuvHVs1DPbkPHcJJwB4IeK/pub">2026–2027 Program of Studies</a><a href="https://sites.google.com/a/trumbullps.net/ths-school-counseling/info-by-class-year/seniors">Senior Counseling Support</a><a href="https://sites.google.com/a/trumbullps.net/ths-school-counseling/college-preparation/satact">SAT/ACT Resources</a><a href="https://www.trumbullconted.org/CourseCatalog/classView.asp?id=3185">SAT English Course</a><a href="https://www.trumbullconted.org/CourseCatalog/classView.asp?id=3186">SAT Math Course</a><a href="https://sites.google.com/a/trumbullps.net/ths-school-counseling/college-preparation/college-application-materials-for-seniors">Application Materials</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>8</td>
					<td class="school-name">Capital Preparatory Harbor School</td>
					<td>Bridgeport</td>
					<td>Charter</td>
					<td>High</td>
					<td class="number">793</td>
					<td class="number">927</td>
					<td class="number gain">+134</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>College-level coursework:</b> The school documents dual enrollment, including the possibility of earning an associate degree alongside a high school diploma. A complete current AP/course list was not publicly verified.</li>
							<li><b>Curriculum and special programs:</b> College preparation, project-based learning, social justice education, advisory, an extended school day/year, and a required senior Social Justice Project.</li>
							<li><b>College counselor support:</b> Free individual help throughout applications, admission, and enrollment; college tours; representative visits; financial-aid/scholarship assistance; and family workshops.</li>
							<li><b>Test-preparation evidence:</b> A Harbor-specific SAT/PSAT course, prep provider, tutoring schedule, or fee policy was not publicly verified. Its annual report documents Reading Plus, IXL, and Khan Academy MAP Accelerator, but identifies them as instructional/intervention tools. Their use does not establish SAT-specific preparation.</li>
							<li><b>Tools used:</b> The handbook references an unnamed computerized college/career information system. Its annual report also describes transcript audits, individualized advising, and progress monitoring.</li>
							<li><b>Rules and limitations:</b> College-course placement is at administrative discretion; students may lose access for failing to meet academic or behavioral expectations. No published college-application maximum or test-preparation session limit was found.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://www.capitalprepharbor.org/our-approach/college-prep">College Preparation</a><a href="https://www.capitalprepharbor.org/">School Overview</a><a href="https://portal.ct.gov/-/media/sde/charter-schools/charter-annual-reports/capital_prep_ar.pdf?hash=432CA45EE9F193D1A2D6C84FB2A7DB3E&amp;rev=82e2d124b9d14ae9aadc4857f07916d2">2025–2026 Annual Report—academic performance and intervention sections</a><a href="https://www.capitalprepharbor.org/parental-portal/family-and-scholar-handbook">Family and Scholar Handbook</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>9</td>
					<td class="school-name">Granby Memorial High School</td>
					<td>Granby</td>
					<td>Traditional</td>
					<td>Lower</td>
					<td class="number">1001</td>
					<td class="number">1135</td>
					<td class="number gain">+134</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Advanced coursework:</b> Its 2026–2027 catalog reports 22 AP, nine UConn ECE, four CCSU, and two College Career Pathways offerings. Some designations overlap.</li>
							<li><b>Math courses:</b> Algebra I, Geometry, Algebra II, Precalculus with Trigonometry, honors options, AP Calculus AB and BC, AP Statistics, and AP Computer Science.</li>
							<li><b>English courses:</b> English 9, World Literature, American Literature, AP/ECE English Language and Composition, AP/ECE English Literature, and writing electives.</li>
							<li><b>Special programs:</b> AP Capstone Seminar/Research, internships, mentoring, job shadowing, Virtual High School, and advanced manufacturing through Goodwin University’s ECAMP program.</li>
							<li><b>College counselor support:</b> The College &amp; Career Center assists with applications, college essays, résumés, interviews, scholarships, workshops, and representative visits.</li>
							<li><b>Test-preparation resources:</b> The center explicitly lists free online SAT training through SchooLinks and identifies Khan Academy as a free standardized-test preparation resource.</li>
							<li><b>Testing guidance:</b> The catalog outlines PSAT testing and recommends the SAT in spring of junior year, followed by a fall senior-year retake.</li>
							<li><b>Tools used:</b> SchooLinks, Common App, College Board, Khan Academy, and scholarship databases. Older handbook text still references Naviance, while newer materials identify SchooLinks.</li>
							<li><b>Rules and limitations:</b> No published application maximum or numerical online-prep limit was found. AP availability depends on student interest, staffing, funding, and course prerequisites.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://files-backend.assets.thrillshare.com/documents/asset/uploaded_file/991/Gps/8bd1a7e6-3369-4971-9629-fd4678a2d76c/2026-2027-GMHS-Program-of-Studies-.pdf?disposition=inline">2026–2027 Program of Studies</a><a href="https://www.granby.k12.ct.us/o/gmhs/page/college-career-center">College &amp; Career Center</a></p>
					</td>
				</tr>
				<tr class="school-row">
					<td>10</td>
					<td class="school-name">The Academy of Information, Technology &amp; Engineering</td>
					<td>Stamford</td>
					<td>Magnet</td>
					<td>Moderate</td>
					<td class="number">940</td>
					<td class="number">1074</td>
					<td class="number gain">+134</td>
				</tr>
				<tr class="school-info">
					<td colspan="8">
						<ul>
							<li><b>Advanced coursework:</b> Its 2026–2027 profile reports 24 AP/dual-enrollment courses combined and 24 honors courses.</li>
							<li><b>Math courses:</b> Integrated Mathematics I–III, honors options, Honors Precalculus, AP Precalculus, AP Calculus AB and BC, AP Statistics, and AP Computer Science.</li>
							<li><b>English courses:</b> English 9–12 with honors options, AP English Language and Composition, and UConn ECE/AP English Literature and Composition.</li>
							<li><b>Special programs:</b> Project Lead the Way pathways in biomedical science, computer science, and engineering; digital media; senior internships; and limited Virtual High School participation.</li>
							<li><b>College counselor support:</b> Students develop a four-year academic plan and a Student Success Plan, updated annually with their counselor. The school describes two to three classroom/group counseling lessons annually.</li>
							<li><b>Test-preparation resources:</b> AITE’s Naviance page identifies the platform as a way to distribute information about SAT preparation, web resources, and counseling programs. This confirms access to preparation information, but does not establish a dedicated prep class or tutoring entitlement.</li>
							<li><b>Testing access and financial assistance:</b> Free school-day PSAT for sophomores/juniors and free spring SAT for juniors; additional testing fee waivers may be available to eligible students.</li>
							<li><b>Tools used:</b> Naviance for planning, college/career research, interest inventories, and application management.</li>
							<li><b>Rules and limitations:</b> No school-imposed application maximum or numerical test-prep limit was found. CT State Norwalk partnership courses generally require junior/senior standing, a B average, and counselor recommendation.</li>
						</ul>
						<p class="school-sources">Sources: <a href="https://resources.finalsite.net/images/v1790268367/stamfordpublicschoolsorg/lwrbcwyn0jc0iccnowdp/AITESchoolProfile2026-2027.pdf">School Profile</a><a href="https://www.stamfordpublicschools.org/departments/teaching-and-learning/high-school-program-of-studies-aite">Program of Studies</a><a href="https://www.stamfordpublicschools.org/departments/teaching-and-learning/high-school-program-of-studies-aite/post-secondary-planning">Postsecondary Planning</a><a href="https://www.aitestamford.org/school-counseling-services/naviance">AITE Naviance—see “About Naviance”</a><a href="https://www.stamfordpublicschools.org/departments/teaching-and-learning/high-school-program-of-studies-aite/course-levels">College Partnership Programs</a></p>
					</td>
				</tr>
		</table>

		<!-- PATTERNS -->
		<h2 class="findings-title">What they have in common</h2>
		<p class="findings-note">Most of our sources describe programs from 2019 to 2026, so they may not show exactly what students had in 2017 to 2020. These are patterns, not proof of what caused the gains.</p>

		<div class="pattern">
			<p class="count">10 of 10</p>
			<h3>College-level classes</h3>
			<p>Every school offers AP classes, UConn Early College Experience credit or dual enrollment with a college.</p>
		</div>

		<div class="pattern pattern-last">
			<p class="count">8 of 10</p>
			<h3>Personal plans with a counselor</h3>
			<p>Marine Science, Greenwich, Tolland, Farmington, Joel Barlow, Trumbull, Capital Prep Harbor and AITE all describe one-on-one college or career planning.</p>
		</div>

		<div class="pattern">
			<p class="count">5 of 10</p>
			<h3>Free SAT practice or free testing</h3>
			<p>Marine Science builds SAT prep into regular classes. Joel Barlow, Trumbull and Granby point students to free practice. AITE and Joel Barlow give the PSAT free at school.</p>
		</div>

		<div class="pattern pattern-last">
			<p class="count">4 of 10</p>
			<h3>Extra help built into the week</h3>
			<p>Marine Science has a teacher-run Math Lounge, Greenwich a study-skills center, Tolland after-school help and peer tutoring, and Farmington a WIN support block.</p>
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

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script>
		// Click a school row to show or hide the notes row right under it.
		$(".school-row").click(function() {
			$(this).next(".school-info").toggle();
		});
	</script>

</body>
</html>
