<?php
/*
	PART 1: REQUIRED. Place ONCE at top of file (before html)
	Reuses the Trajectory project's shared database login + setup.
	trajectory.php creates the $mysql connection (same as every other Trajectory page).
*/
include("trajectory.php");

// table names inside the Trajectory database (change here if yours are named differently)
$schooltable = "CT_SAT_PSAT_High_Schools";  // one row per CT high school (imported from the csv)
$testertable = "simulator_scores";          // people who took this simulator (see simulator_scores.sql)

// does the simulator_scores table exist yet? (page still works without it)
$testerresults = $mysql->query("SHOW TABLES LIKE '$testertable'");
$hastestertable = ($testerresults && $testerresults->num_rows > 0);


/*
	PART 1b: SAVE A NEW ATTEMPT (only runs when the quiz posts a finished score)
	The page sends erw + math with jQuery $.post(), we INSERT it,
	then send back every tester's total so the chart can redraw.
*/
if(isset($_POST["save"])) {
    $totals = array();

    if($hastestertable) {
        // intval() keeps anything but whole numbers out of the query
        $erw = intval($_POST["erw"]);
        $math = intval($_POST["math"]);

        // only save scores inside the real SAT range
        if($erw >= 200 && $erw <= 800 && $math >= 200 && $math <= 800) {
            $total = $erw + $math;
            $sql = "INSERT INTO $testertable (ERW, Math, Total) VALUES ($erw, $math, $total)";
            $mysql->query($sql);
        }

        $results = $mysql->query("SELECT Total FROM $testertable");
        while( $currentrow = $results->fetch_assoc() ) {
            $totals[] = intval($currentrow["Total"]);
        }
    }

    echo json_encode($totals);
    exit();
}
?> <!-- end of php block -->


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Trajectory | Simulator</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>

    /* ---------- Trajectory design system (from the Figma "05 Design system" frame) ----------
       Libre Franklin · 6px radius · 8px spacing grid
       Title 40/600 · Body 18/400-600 · Subtext 14/400 · Button 15/600 */
    :root {
        --ink: #111111;
        --subtext: #5F6368;
        --border: #D1D5DB;
        --surface: #F6F7F9;
        --paper: #FFFFFF;
        --cobalt: #0047AB;
        --cobalt-tint: #E8EEF8;   /* selected list row */
        --bar: #CBD2DE;           /* unselected chart bars */
        --good: #1E7B4F;
        --miss: #B3261E;
        --radius: 6px;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        background-color: var(--paper);
        color: var(--ink);
        font-family: "Libre Franklin", Arial, Helvetica, sans-serif;
        font-size: 16px;
        line-height: 1.5;
    }

    .wrap {
        max-width: 1000px;   /* lines up with the site's .container */
        margin: auto;
    }

    /* ---------- type ---------- */
    h1 {
        font-size: 40px;
        font-weight: 600;
        line-height: 1.15;
        margin: 48px 0 8px 0;
    }
    h2 {
        font-size: 28px;
        font-weight: 600;
        margin: 56px 0 8px 0;
    }
    h3 {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 8px 0;
    }
    .subtext {
        color: var(--subtext);
        font-size: 14px;
    }
    .lede {
        color: var(--subtext);
        font-size: 18px;
        max-width: 640px;
        margin: 0 0 24px 0;
    }

    /* ---------- components ---------- */
    .card {
        background-color: var(--paper);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 24px;
    }
    .button {
        display: inline-block;
        font-family: inherit;
        font-size: 15px;
        font-weight: 600;
        border-radius: var(--radius);
        padding: 12px 20px;
        cursor: pointer;
        border: 1px solid var(--cobalt);
        background-color: var(--cobalt);
        color: white;
    }
    .button.secondary {
        background-color: var(--paper);
        color: var(--ink);
        border-color: var(--border);
    }
    .button:disabled {
        opacity: 0.4;
        cursor: default;
    }
    .textlink {
        color: var(--cobalt);
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        background: none;
        border: none;
        font-family: inherit;
        padding: 0;
    }
    .tag {
        display: inline-block;
        font-size: 12px;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 2px 10px;
        color: var(--subtext);
        margin-right: 6px;
    }
    .tag.blue {
        background-color: var(--cobalt-tint);
        border-color: var(--cobalt-tint);
        color: var(--cobalt);
        font-weight: 600;
    }

    /* segmented control (All / Public / Private in the Figma) */
    .segment {
        display: inline-flex;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        background-color: var(--paper);
    }
    .segment button {
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        border: none;
        background: none;
        padding: 8px 12px;
        cursor: pointer;
        color: var(--ink);
    }
    .segment button.on {
        background-color: var(--cobalt);
        color: white;
    }
    select, input[type=number] {
        font-family: inherit;
        font-size: 13px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 8px 10px;
        background-color: var(--paper);
    }

    /* the grey filter bar from "02 Explore Data" */
    .filterbar {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        background-color: var(--surface);
        border-radius: var(--radius);
        padding: 16px;
        margin-bottom: 16px;
    }
    .filterbar label {
        display: block;
        font-size: 12px;
        color: var(--subtext);
        margin-bottom: 4px;
    }

    /* stat boxes ("Growth, class of 2025 +209%") */
    .stats {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
    }
    .stat {
        flex: 1 1 160px;
        background-color: var(--surface);
        border-radius: var(--radius);
        padding: 16px;
    }
    .stat .label {
        font-size: 13px;
        color: var(--subtext);
    }
    .stat .number {
        font-size: 32px;
        font-weight: 600;
        line-height: 1.2;
    }
    .stat .number.blue {
        color: var(--cobalt);
    }

    /* ---------- intro ---------- */
    #intro .stats {
        max-width: 720px;
        margin-bottom: 32px;
    }

    /* ---------- quiz ---------- */
    #quiz {
        max-width: 760px;
        margin: 48px auto;
    }
    #progressbar {
        height: 6px;
        background-color: var(--surface);
        border-radius: 3px;
        margin: 12px 0 24px 0;
        overflow: hidden;
    }
    #progressfill {
        height: 100%;
        width: 0%;
        background-color: var(--cobalt);
        transition: width 0.3s;
    }
    #passage {
        background-color: var(--surface);
        border-radius: var(--radius);
        padding: 16px;
        margin-bottom: 16px;
        font-size: 17px;
    }
    #prompt {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 16px;
    }
    .choice {
        display: flex;
        width: 100%;
        gap: 12px;
        align-items: center;
        text-align: left;
        font-family: inherit;
        font-size: 16px;
        background-color: var(--paper);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 12px 16px;
        margin-bottom: 8px;
        cursor: pointer;
    }
    .choice:hover {
        border-color: var(--cobalt);
    }
    .choice .letter {
        flex: 0 0 28px;
        height: 28px;
        border-radius: 14px;
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 13px;
    }
    .choice.picked {
        border-color: var(--cobalt);
        background-color: var(--cobalt-tint);
    }
    .choice.picked .letter {
        background-color: var(--cobalt);
        border-color: var(--cobalt);
        color: white;
    }
    #quizbuttons {
        display: flex;
        justify-content: space-between;
        margin-top: 24px;
    }

    /* ---------- results ---------- */
    #scorecard {
        margin-top: 24px;
    }
    #scorecard .stat .number {
        font-size: 40px;
    }

    /* 400 to 1600 track ("PSAT → SAT, same students" in the Figma) */
    #track {
        position: relative;
        height: 64px;
        margin: 24px 8px 8px 8px;
    }
    #track .line {
        position: absolute;
        top: 22px;
        left: 0;
        right: 0;
        height: 3px;
        background-color: var(--border);
    }
    #track .fill {
        position: absolute;
        top: 22px;
        height: 3px;
        background-color: var(--cobalt);
    }
    #track .mark {
        position: absolute;
        top: 15px;
        width: 17px;
        height: 17px;
        margin-left: -8px;
        border-radius: 50%;
        border: 3px solid var(--cobalt);
        background-color: var(--paper);
    }
    #track .mark.you {
        background-color: var(--cobalt);
    }
    #track .marklabel {
        position: absolute;
        top: 38px;
        transform: translateX(-50%);
        font-size: 12px;
        color: var(--subtext);
        white-space: nowrap;
    }
    #track .marklabel.you {
        color: var(--ink);
        font-weight: 600;
    }
    #trackscale {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--subtext);
    }

    /* chart + side list layout */
    #explore {
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }
    #chartcard {
        flex: 1 1 auto;
        min-width: 0;
    }
    #closest {
        flex: 0 0 300px;
        padding: 0;
        overflow: hidden;
    }
    #closest .listhead {
        font-size: 12px;
        color: var(--subtext);
        padding: 12px 16px;
        border-bottom: 1px solid var(--border);
    }
    .schoolrow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 16px;
        border-bottom: 1px solid var(--border);
        border-left: 3px solid transparent;
        cursor: pointer;
    }
    .schoolrow:hover {
        background-color: var(--surface);
    }
    .schoolrow.selected {
        background-color: var(--cobalt-tint);
        border-left-color: var(--cobalt);
    }
    .schoolrow.you {
        background-color: var(--cobalt);
        color: white;
        cursor: default;
    }
    .schoolrow .name {
        font-size: 13px;
        font-weight: 600;
    }
    .schoolrow .where {
        font-size: 12px;
        color: var(--subtext);
    }
    .schoolrow.you .where {
        color: #DCE6F5;
    }
    .schoolrow .value {
        font-size: 13px;
        font-weight: 700;
        color: var(--cobalt);
    }
    .schoolrow.you .value {
        color: white;
    }

    #chart svg {
        display: block;
        width: 100%;
        height: auto;
    }
    #chart .bar, #chart .dot {
        cursor: pointer;
    }
    #chartlegend {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 12px;
        color: var(--subtext);
        margin-top: 8px;
    }
    #chartinsight {
        margin-top: 12px;
        padding: 12px 16px;
        background-color: var(--surface);
        border-radius: var(--radius);
        font-size: 14px;
    }
    #tooltip {
        position: absolute;
        display: none;
        pointer-events: none;
        background-color: var(--ink);
        color: white;
        font-size: 12px;
        padding: 8px 10px;
        border-radius: var(--radius);
        max-width: 240px;
        z-index: 10;
    }

    /* selected school detail ("Elm Street Magnet" card) */
    #schooldetail {
        margin-top: 16px;
    }
    #schooldetail .top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 16px;
    }
    #schooldetail .schoolname {
        font-size: 32px;
        font-weight: 600;
        line-height: 1.15;
    }
    .versus {
        display: grid;
        grid-template-columns: 90px 1fr 56px;
        gap: 6px 12px;
        align-items: center;
        font-size: 13px;
        margin-top: 16px;
    }
    .versus .track {
        height: 12px;
        background-color: var(--surface);
        border-radius: 6px;
        overflow: hidden;
    }
    .versus .fillbar {
        height: 100%;
        border-radius: 6px;
        background-color: var(--bar);
    }
    .versus .fillbar.you {
        background-color: var(--cobalt);
    }
    .supports {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-top: 24px;
        font-size: 14px;
    }
    .supports .label {
        font-size: 12px;
        color: var(--subtext);
    }

    /* "Consistent Trends" cards */
    .trends {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
    }
    .trend .big {
        font-size: 32px;
        font-weight: 600;
        color: var(--cobalt);
        line-height: 1.2;
    }
    .trend h3 {
        font-size: 15px;
        margin: 4px 0;
    }
    .trend p {
        font-size: 13px;
        color: var(--subtext);
        margin: 0;
    }

    /* question review */
    .review {
        border-bottom: 1px solid var(--border);
        padding: 16px 0;
    }
    .review .head {
        display: flex;
        gap: 12px;
        align-items: center;
        cursor: pointer;
    }
    .review .mark {
        flex: 0 0 28px;
        height: 28px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 14px;
    }
    .review .mark.right { background-color: var(--good); }
    .review .mark.wrong { background-color: var(--miss); }
    .review .body {
        display: none;
        padding: 12px 0 0 40px;
        font-size: 14px;
    }
    .review .body p { margin: 4px 0; }

    #testers .histo {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        height: 140px;
        margin-top: 16px;
    }
    #testers .histo div {
        flex: 1;
        background-color: var(--bar);
        border-radius: 3px 3px 0 0;
        min-height: 2px;
    }
    #testers .histo div.you {
        background-color: var(--cobalt);
    }
    #testers .histolabels {
        display: flex;
        gap: 4px;
        font-size: 11px;
        color: var(--subtext);
    }
    #testers .histolabels span {
        flex: 1;
        text-align: center;
    }

    /* space above the shared bottom banner */
    #banner {
        margin-top: 80px;
    }

    #results, #quiz {
        display: none;
    }

    @media (max-width: 820px) {
        #explore { flex-direction: column; }
        #closest { flex-basis: auto; width: 100%; }
        h1 { font-size: 32px; }
    }
</style>
</head>

<body>

<!-- NAVIGATION BAR (same as the rest of the Trajectory site) -->
<div id="nav">
    <div class="container">
        <a href="index.html" id="logo"><img src="images/logo.png" alt="Trajectory logo">Trajectory</a>
        <div id="nav-links">
            <a href="data.html">Data</a>
            <a href="findings.html">Findings</a>
            <a href="simulator.html" class="active">Simulator</a>
            <a href="resources.html">Sources</a>
        </div>
        <div class="clear"></div>
    </div>
</div>

<div class="wrap">

    <!-- ===================== INTRO ===================== -->
    <section id="intro">
        <h1>SAT Simulator</h1>
        <p class="lede">
            Answer 10 SAT-style questions, get a predicted score, then see where it lands
            against every Connecticut high school we track, from PSAT to SAT.
        </p>

        <div class="stats">
            <div class="stat">
                <div class="label">Questions</div>
                <div class="number">10</div>
                <div class="subtext">5 Reading &amp; Writing · 5 Math</div>
            </div>
            <div class="stat">
                <div class="label">Time</div>
                <div class="number">~10 min</div>
                <div class="subtext">No timer, no penalty for guessing</div>
            </div>
            <div class="stat">
                <div class="label">Compared against</div>
                <div class="number blue" id="schoolcount">0</div>
                <div class="subtext">CT high schools in the database</div>
            </div>
        </div>

        <button class="button" id="startbutton">Start the simulator</button>
    </section>


    <!-- ===================== QUIZ ===================== -->
    <section id="quiz">
        <div class="subtext" id="qmeta">Question 1 of 10</div>
        <div id="progressbar"><div id="progressfill"></div></div>

        <div class="card">
            <div id="passage"></div>
            <div id="prompt"></div>
            <div id="choices"></div>
        </div>

        <div id="quizbuttons">
            <button class="button secondary" id="backbutton">Back</button>
            <button class="button" id="nextbutton" disabled>Next</button>
        </div>
    </section>


    <!-- ===================== RESULTS ===================== -->
    <section id="results">
        <h1>Your predicted SAT</h1>
        <p class="lede" id="resultlede"></p>

        <div class="card" id="scorecard">
            <div class="stats">
                <div class="stat">
                    <div class="label">Predicted total</div>
                    <div class="number blue" id="youtotal">0</div>
                    <div class="subtext" id="yourange"></div>
                </div>
                <div class="stat">
                    <div class="label">Reading &amp; Writing</div>
                    <div class="number" id="youerw">0</div>
                    <div class="subtext" id="youerwright"></div>
                </div>
                <div class="stat">
                    <div class="label">Math</div>
                    <div class="number" id="youmath">0</div>
                    <div class="subtext" id="youmathright"></div>
                </div>
                <div class="stat">
                    <div class="label">Higher than</div>
                    <div class="number" id="youbeat">0</div>
                    <div class="subtext">of CT school SAT averages</div>
                </div>
            </div>

            <div id="track">
                <div class="line"></div>
            </div>
            <div id="trackscale"><span>400</span><span>1000</span><span>1600</span></div>
        </div>


        <!-- ---------- compare to schools ---------- -->
        <h2>You vs. Connecticut schools</h2>
        <p class="lede">
            Every bar or dot is one high school's average. Pick what to compare, narrow the field,
            and click any school to put it next to your score.
        </p>

        <div class="filterbar">
            <div>
                <label>Compare</label>
                <div class="segment" id="metricpick">
                    <button data-metric="total" class="on">SAT total</button>
                    <button data-metric="erw">Reading &amp; Writing</button>
                    <button data-metric="math">Math</button>
                    <button data-metric="growth">PSAT → SAT growth</button>
                </div>
            </div>
            <div>
                <label>View</label>
                <div class="segment" id="viewpick">
                    <button data-view="rank" class="on">Ranking</button>
                    <button data-view="need">Score vs. need</button>
                </div>
            </div>
            <div>
                <label>School type</label>
                <select id="typepick">
                    <option value="All">All types</option>
                </select>
            </div>
            <div>
                <label>County</label>
                <select id="countypick">
                    <option value="All">All of Connecticut</option>
                </select>
            </div>
            <div id="psatbox">
                <label>Your PSAT (optional)</label>
                <input type="number" id="psatinput" min="320" max="1520" step="10" placeholder="e.g. 950" style="width:110px">
            </div>
        </div>

        <div id="explore">
            <div class="card" id="chartcard">
                <div class="subtext" id="charttitle"></div>
                <div id="chart"></div>
                <div id="chartlegend"></div>
                <div id="chartinsight"></div>
            </div>

            <div class="card" id="closest">
                <div class="listhead" id="closesthead">Schools closest to you</div>
                <div id="closestlist"></div>
            </div>
        </div>

        <div class="card" id="schooldetail"></div>


        <!-- ---------- other people ---------- -->
        <h2>You vs. other Trajectory testers</h2>
        <div class="card" id="testers">
            <div id="testertext" class="subtext"></div>
            <div class="histo" id="histo"></div>
            <div class="histolabels" id="histolabels"></div>
        </div>


        <!-- ---------- teaching ---------- -->
        <h2>What the data teaches</h2>
        <p class="lede">
            We follow each class from its PSAT to its SAT. Here is what the numbers say about
            raising a score, worked out live from the schools in the database.
        </p>
        <div class="trends" id="lessons"></div>

        <h2>Your next step</h2>
        <div class="card" id="nextstep"></div>

        <h2>Review your answers</h2>
        <div id="reviewlist"></div>

        <p style="margin-top:32px">
            <button class="button" id="retakebutton">Take it again</button>
        </p>
    </section>

</div> <!-- end wrap -->

<!-- BOTTOM BANNER -->
<div id="banner">
    <div class="container">
        <h2>See how your school's classes have grown.</h2>
        <a href="data.html" class="button-white">Explore the Data</a>
        <div class="clear"></div>
    </div>
</div>

<div id="tooltip"></div>


<?php
/*
	PART 2: school query
	Pull the columns the simulator compares against. Growth is worked out in SQL
	(SAT average minus the same class's PSAT 11 average).
	Column names match the headers of CT_SAT_PSAT_High_Schools.csv
*/
$sql =      "SELECT
                `ID` AS id,
                `School` AS name,
                `School type (group)` AS type,
                `Town` AS town,
                `County` AS county,
                `SAT testers` AS testers,
                `SAT ERW mean` AS erw,
                `SAT Math mean` AS math,
                `SAT Total mean` AS total,
                `PSAT11 Total mean` AS psat,
                (`SAT Total mean` - `PSAT11 Total mean`) AS growth,
                `% low-income (free/reduced meals)` AS lowincome,
                `Need level (band)` AS need,
                `AP courses` AS ap,
                `SAT/PSAT test prep` AS satprep,
                `Tutoring & academic support` AS tutoring,
                `Status / notes` AS notes
                FROM $schooltable
                WHERE `SAT Total mean` > 0";

// sort order clause (highest SAT average first)
$sql .= " ORDER BY `SAT Total mean` DESC";

$results = $mysql->query($sql);

if(!$results) {
    echo "SQL error: ". $mysql->error . " running query <hr>" . $sql . "<hr>";
    exit();
} else {
    // put sql into comment block of webpage
    echo "<!-- SQL: $sql -->";
}
?>

<script>
    /* PART 4a: loop of database rows, written out as a javaScript list of schools */
    var schools = [
<?php
    while( $currentrow = $results->fetch_assoc() ) { // OPEN/active php loop
?>
        <?= json_encode($currentrow) ?>,
<?php
    } // end php loop
?>
    ];

    /* people who already took the simulator (empty if the simulator_scores table isn't set up) */
    var testertotals = [
<?php
    if($hastestertable) {
        $testerresults = $mysql->query("SELECT Total FROM $testertable");
        while( $currentrow = $testerresults->fetch_assoc() ) {
?>
        <?= intval($currentrow["Total"]) ?>,
<?php
        }
    }
?>
    ];
    var cansave = <?= $hastestertable ? "true" : "false" ?>;
</script>

<script src="https://code.jquery.com/jquery.js"></script>
<script src="simulator.js"></script>

</body>
</html>
