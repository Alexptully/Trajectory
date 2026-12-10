<?php
// PART A: query the database each time this PHP page opens.
$schools = [];
$dataError = "";
// Requests ending in ?data=1 return JSON instead of the page below.
if (isset($_GET['data'])) header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
ini_set('display_errors', '0');


// Server-side database login from your supplied code. If it was an example password, replace it here.
$host = 'webdev.iyaserver.com';
$userid = 'aptully_guest';
$userpw = "ThisIsThePassword";
$db = 'aptully_Trajectory';

// The shared PHP output did not contain the database schema. These aliases cover
// its known fields. If a column is named differently, add its exact name here.
$columns = [
    'id' => ['id', 'school_id', 'college_board_ai_code', 'college_board_code'],
    'school' => ['school', 'school_name'],
    'town' => ['town', 'city'],
    'type' => ['school_type_group', 'school_type', 'type', 'school_type_detail'],
    'need' => ['need_level_band', 'need_level', 'need_band', 'need'],
    'lowinc' => ['low_income_pct', 'pct_low_income', 'percent_low_income', 'low_income_percent', 'low_income', 'lowinc', 'low_income_free_reduced_meals'],
    'testers' => ['sat_testers', 'sat_testers_n', 'sat_n', 'testers'],
    'p10' => ['psat10_total_mean', 'psat_10_total_mean', 'psat10_total', 'psat_10_total', 'psat10', 'p10'],
    'p11' => ['psat11_total_mean', 'psat_11_total_mean', 'psat11_total', 'psat_11_total', 'psat11', 'p11'],
    'sat' => ['sat_total_mean', 'sat_total', 'sat_mean', 'sat'],
    'swd' => ['students_with_disabilities', 'pct_students_with_disabilities']
];
function key_name($key) { return trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($key)), '_'); }
function numeric_value($value) {
    if ($value === null || trim((string)$value) === '') return null;
    $value = str_replace([',', '%'], '', trim((string)$value));
    return is_numeric($value) ? (float)$value : null;
}
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysql = new mysqli($host, $userid, $userpw, $db);
    $mysql->set_charset('utf8mb4');
    $result = $mysql->query('SELECT * FROM ct_sat_psat_high_schools');
    $keys = [];
    foreach ($result->fetch_fields() as $field) $keys[key_name($field->name)] = $field->name;
    $map = [];
    foreach ($columns as $name => $aliases) {
        $map[$name] = null;
        foreach ($aliases as $alias) if (isset($keys[$alias])) { $map[$name] = $keys[$alias]; break; }
    }
    foreach (['school', 'lowinc', 'testers', 'p10', 'sat'] as $required) {
        if ($map[$required] === null) {
            error_log('Trajectory column mapping: available fields: '.implode(', ', array_values($keys)));
            throw new RuntimeException('Column mapping missing for '.$required.'. Update $columns in this PHP file to match your database.');
        }
    }
    $schools = [];
    while ($row = $result->fetch_assoc()) {
        $item = [];
        foreach ($map as $name => $field) {
            $value = $field !== null ? $row[$field] : null;
            $item[$name] = in_array($name, ['lowinc','testers','p10','p11','sat','swd'], true) ? numeric_value($value) : ($value === null ? '' : trim((string)$value));
        }
        // Deterministic fallback for schools without a database ID.
        if ($item['id'] === '') $item['id'] = hash('sha256', $item['school'].'|'.$item['town']);
        $item['gain'] = ($item['sat'] !== null && $item['p10'] !== null) ? $item['sat'] - $item['p10'] : null;
        $schools[] = $item;
    }
    $mysql->close();
    // Set to 'fraction' ONLY if the stored values are 0–1 rather than 0–100.
    $lowIncomeUnit = 'fraction'; // the database stores the low-income share as 0–1 (for example 0.307)
    if ($lowIncomeUnit === 'fraction') foreach ($schools as &$item) {
        if ($item['lowinc'] !== null) $item['lowinc'] *= 100;
    }
    unset($item);
} catch (Throwable $error) {
    http_response_code(500);
    error_log('Trajectory JSON endpoint: '.$error->getMessage());
    $public = $error instanceof RuntimeException && !($error instanceof mysqli_sql_exception) ? $error->getMessage() : 'Database query failed. Check the server configuration and error log.';
    $schools = [];
    $dataError = $public;
}

// Optional: add ?data=1 to this page's URL to see the JSON by itself.
if (isset($_GET['data'])) {
    echo json_encode($dataError ? ['error' => $dataError] : ['schools' => $schools], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trajectory | Which schools beat the odds?</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=10">
  <style>
    /* 1. PAGE COLORS AND LAYOUT */
    :root { --navy:#111111; --blue:#0b48b8; --red:#bc5147; --line:#e3e3e3; }
    * { box-sizing:border-box; }
    p { margin:0 0 14px; }
    .muted { color:#62738a; font-size:14px; }
    button, select { font:inherit; border:1px solid var(--line); border-radius:4px; padding:8px 12px; background:#f2f6fd; color:var(--blue); }
    button { cursor:pointer; }
    button:disabled, select:disabled { opacity:.5; cursor:wait; }
    button:focus-visible, select:focus-visible, summary:focus-visible { outline:3px solid #87b9e8; outline-offset:3px; }
    .controls { display:flex; flex-wrap:wrap; gap:12px; align-items:center; margin:20px 0; }
    #chartIntro { font-size:14px; line-height:1.6; color:#999999; }
    .trend { min-height:0; height:175px; }
    .about.wide { margin-top:24px; }
    #status { padding:12px; border-radius:4px; background:#f2f6fd; font-size:14px; }
    /* 2. CHART: each school has a name and a track with a center line. */
    .chart-row { display:grid; grid-template-columns:45% 1fr; gap:20px; align-items:center; border-top:1px solid var(--line); padding:14px 0; }
    .school-name { display:block; border:0; padding:0; background:none; color:var(--blue); font-weight:bold; text-align:left; }
    .school-name:hover { text-decoration:underline; }
    .school-info { display:block; font-size:13px; color:#62738a; }
    .track { position:relative; height:32px; margin:0 12px; }
    .zero { position:absolute; left:50%; height:100%; border-left:1px solid #9db0c6; }
    .bar { position:absolute; top:12px; height:8px; border-radius:4px; }
    .value { position:absolute; top:-1px; font-size:13px; font-weight:bold; white-space:nowrap; }
    .scale { display:flex; justify-content:space-between; font-size:12px; color:#62738a; }
    #research { border-left:4px solid var(--blue); border-radius:0 8px 8px 0; }
    #research li { margin-bottom:10px; }
    a { color:var(--blue); }
    [hidden] { display:none!important; }
    @media(max-width:650px) { section { padding:16px; } .chart-row { grid-template-columns:1fr; gap:8px; } }

    .need-table { width:100%; border-collapse:collapse; text-align:left; margin-top:12px; }
    .need-table th,.need-table td { padding:10px; border-bottom:1px solid var(--line); vertical-align:top; }
  </style>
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
  <!-- PAGE TITLE -->
  <div id="page-hero">
    <div class="container">
      <a href="guide-me.php" class="button-white" id="guide-button">Guide Me</a>
      <a href="data.php" class="back-link">&larr; Back to Data</a>
      <h1>Who Grew More Than Predicted?</h1>
      <p>Compare PSAT-to-SAT growth with an income-based prediction.</p>
    </div>
  </div>

  <main class="container data-main">

    <!-- WHAT THIS MEANS -->
      <details class="meaning">
        <summary><h2 id="meaningTitle">What this means</h2></summary>
      <p>The bars distinguish schools whose average PSAT-to-SAT gains are higher or lower than the income-only model predicts. The largest positive bars identify schools worth investigating, not necessarily the schools with the highest SAT scores. The view shows up to ten schools at each end, rather than every school.</p>
      <p>Administrators can use these differences to identify peer schools and questions about curriculum access or academic support. The chart does not show that a program caused a gain: starting scores, attendance, admissions, student mobility and outside tutoring may also matter. For students, school averages do not predict individual outcomes.</p>
      </details>

    <!-- THE CHART -->
    <section class="panel">
      <p id="chartIntro">Each bar shows a school’s actual point gain minus its predicted gain. Right means above prediction. Left means below prediction. Click a school for research notes.</p>
      <p id="status" role="status" aria-live="polite">Loading school scores…</p>
      <div class="controls">
        <label for="view">Show:</label>
        <select id="view" disabled>
          <option value="both">Both groups</option>
          <option value="top">Highest differences</option>
          <option value="bottom">Lowest differences</option>
        </select>
        <button id="reload" type="button">Reload live data</button>
      </div>
      <div id="chart"></div>
      <!-- CHART FACTS: source, years, sample size and method, right under the chart -->
      <div class="chart-facts">
        <div class="fact"><p class="fact-label">Sources</p><p><a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202018.pdf" target="_blank">2018</a>, <a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202019.pdf" target="_blank">2019</a> and <a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202020.pdf" target="_blank">2020</a> SAT/PSAT school reports<br><a href="https://public-edsight.ct.gov/overview/profile-and-performance-reports" target="_blank">EdSight school reports</a> (low-income %)</p></div>
        <div class="fact"><p class="fact-label">Sample size</p><p><span id="factCount">&ndash;</span> schools with PSAT 10, SAT and low-income data. The chart shows the 10 highest and 10 lowest.</p></div>
        <div class="fact fact-last"><p class="fact-label">How it&rsquo;s calculated</p><p>Each bar is a school&rsquo;s actual gain (PSAT 10 to SAT) minus the gain predicted from its % of low-income students.</p></div>
        <div class="clear"></div>
      </div>
    </section>

    <section id="research" class="panel" hidden tabindex="-1" aria-labelledby="researchTitle">
      <button id="closeResearch" type="button">Close research</button>
      <h2 id="researchTitle" style="margin-top:16px"></h2>
      <div id="researchText"></div>
    </section>

    <!-- SUMMARY TABLE: read from the growth_by_need_level view -->
<?php
	include("summary-view.php");
	$needrows = getsummary("growth_by_need_level");
?>
    <div class="panel" id="summary">
      <h2>By the numbers: growth by need level</h2>
<?php
	if(count($needrows) == 0) {
?>
      <p class="summary-takeaway">This summary table will appear here once <b>trajectory_views.sql</b> has been run in phpMyAdmin.</p>
<?php
	} else {
?>
      <p class="summary-takeaway">Before any prediction, lower-need schools grew <b><?= withsign($needrows[0]["AvgGrowth10"]) ?></b> points on average and high-need schools grew <b><?= withsign($needrows[2]["AvgGrowth10"]) ?></b>. That gap is why the chart above predicts each school's gain from its share of low-income students.</p>
      <table class="summary-grid">
        <tr>
          <th class="summary-left">Need level</th>
          <th>Schools</th>
          <th>Avg % low-income</th>
          <th>Avg PSAT 10</th>
          <th>Avg SAT</th>
          <th class="summary-left">Avg growth PSAT 10 &rarr; SAT</th>
          <th>Schools that grew</th>
        </tr>
<?php
		foreach($needrows as $currentrow) { // OPEN/active php loop
?>
        <tr>
          <td class="summary-left summary-group"><?= $currentrow["NeedLevel"] ?></td>
          <td><?= $currentrow["Schools"] ?></td>
          <td><?= $currentrow["AvgLowIncomePct"] === null ? "&ndash;" : intval($currentrow["AvgLowIncomePct"]) . "%" ?></td>
          <td><?= intval($currentrow["AvgPSAT10"]) ?></td>
          <td><?= intval($currentrow["AvgSAT"]) ?></td>
          <td class="summary-growth"><span class="summary-bar" style="width: <?= max(0, intval($currentrow["AvgGrowth10"])) ?>px"></span><?= withsign($currentrow["AvgGrowth10"]) ?></td>
          <td><?= intval($currentrow["PctSchoolsGrew"]) ?>%</td>
        </tr>
<?php
		} // end php loop
?>
      </table>
      <p class="summary-note">Need level is based on a school's share of low-income students (see the cutoffs below). Almost every school at every need level still grew. Growth averages only use schools that have both scores.</p>
<?php
	} // end of rows check
?>
    </div>

    <!-- SUMMARY TABLE 2: read from the growth_by_class view (JOINs the schools table to the all-years scores table) -->
<?php
	$classrows = getsummary("growth_by_class");
	$classschools = 0;
	foreach($classrows as $currentrow) { $classschools += $currentrow["Schools"]; }
?>
    <div class="panel" id="summaryClasses">
      <h2>By the numbers: does the pattern hold for another class?</h2>
<?php
	if(count($classrows) == 0) {
?>
      <p class="summary-takeaway">This summary table will appear here once <b>ct_sat_psat_all_years.sql</b> and <b>trajectory_views.sql</b> have been run in phpMyAdmin.</p>
<?php
	} else {
?>
      <p class="summary-takeaway">Yes: high-need schools grew less in both classes. From PSAT 11 to SAT, lower-need schools grew <b><?= withsign($classrows[0]["Growth2019"]) ?></b> points and high-need schools <b><?= withsign($classrows[2]["Growth2019"]) ?></b> in the Class of 2019. In the Class of 2020 it was <b><?= withsign($classrows[0]["Growth2020"]) ?></b> and <b><?= withsign($classrows[2]["Growth2020"]) ?></b>.</p>
      <table class="summary-grid">
        <tr>
          <th class="summary-left">Need level</th>
          <th>Schools</th>
          <th>2019 avg PSAT&nbsp;11</th>
          <th>2019 avg SAT</th>
          <th class="summary-left">Class of 2019 growth</th>
          <th>2020 avg PSAT&nbsp;11</th>
          <th>2020 avg SAT</th>
          <th class="summary-left">Class of 2020 growth</th>
        </tr>
<?php
		foreach($classrows as $currentrow) { // OPEN/active php loop
?>
        <tr>
          <td class="summary-left summary-group"><?= $currentrow["NeedLevel"] ?></td>
          <td><?= $currentrow["Schools"] ?></td>
          <td><?= intval($currentrow["PSAT2019"]) ?></td>
          <td><?= intval($currentrow["SAT2019"]) ?></td>
          <td class="summary-growth"><span class="summary-bar" style="width: <?= max(0, intval($currentrow["Growth2019"])) ?>px"></span><?= withsign($currentrow["Growth2019"]) ?></td>
          <td><?= intval($currentrow["PSAT2020"]) ?></td>
          <td><?= intval($currentrow["SAT2020"]) ?></td>
          <td class="summary-growth"><span class="summary-bar" style="width: <?= max(0, intval($currentrow["Growth2020"])) ?>px"></span><?= withsign($currentrow["Growth2020"]) ?></td>
        </tr>
<?php
		} // end php loop
?>
      </table>
      <p class="summary-note">Uses the <?= $classschools ?> schools with a PSAT 11 and SAT average for both classes. This table starts at PSAT 11 because the reports have no PSAT 10 scores for the Class of 2019. "No data" is only a few schools, so it can swing a lot.</p>
<?php
	} // end of rows check
?>
    </div>

    <!-- KEY TRENDS (filled in from the live data by showTrends) -->
    <div class="trend"><p class="trend-number" id="trend1Number">&ndash;</p><p class="trend-text" id="trend1Text">Loading&hellip;</p></div>
    <div class="trend"><p class="trend-number" id="trend2Number">&ndash;</p><p class="trend-text" id="trend2Text"></p></div>
    <div class="trend last"><p class="trend-number" id="trend3Number">&ndash;</p><p class="trend-text" id="trend3Text"></p></div>
    <div class="clear"></div>

    <!-- NEXT STEPS -->
    <div>
      <h2 id="adminTitle">What school administrators can do next</h2>
      <ol class="steps">
        <li><span class="step-number">1</span><b>Choose a fair comparison.</b> Shortlist two or three higher-growth schools with similar low-income shares, school types and starting PSAT scores. Verify cohort years and test participation before contacting them.</li>
        <li><span class="step-number">2</span><b>Turn the research into specific questions.</b> Marine Science Magnet’s collected research describes a teacher-staffed Math Lounge in 2023: ask about its schedule, staffing and student participation. Greenwich’s 2019 AVID and advanced-course pathways suggest auditing course entry rules and access. Tolland’s 2018–2019 teacher-help and peer-tutoring descriptions suggest reviewing tutoring attendance and referral procedures.</li>
        <li><span class="step-number">3</span><b>Check timing and feasibility.</b> Ask when each practice started, who used it and what it cost. Some research postdates the tested cohort; it cannot explain earlier gains. The research shortlist uses raw gains, so it differs from this income-adjusted ranking.</li>
        <li><span class="step-number">4</span><b>Pilot one change and review the evidence.</b> If your audit finds a support-access gap, test a scheduled help block or targeted tutoring referral for one term. Track access, attendance, cost and common assessment results by student group; use a similar comparison group before deciding to expand.</li>
      </ol>
    </div>



      <details class="about wide">
        <summary>How we calculated this, step by step</summary>
        <ol class="method-steps">
          <li>For each school, gain = average SAT score &minus; average PSAT 10 score.</li>
          <li>Difference = actual gain &minus; predicted gain. Positive means the school grew more than predicted.</li>
          <li>Schools missing a PSAT 10 score, SAT score or low-income % are left out.</li>
        </ol>
      </details>

      <!-- Financial-need cutoffs confirmed by the project team. -->
      <details class="about wide">
        <summary>What financial need means here</summary>
        <p>These are <strong>school-level categories</strong> based on the percentage of students recorded as low-income in the dataset’s <em>% low-income (free/reduced meals)</em> field.</p>
        <table class="need-table">
          <tr><th>Financial-need category</th><th>Share of students classified as low-income</th></tr>
          <tr><td>Lower need</td><td>Under 30%</td></tr>
          <tr><td>Moderate need</td><td>30% to under 60%</td></tr>
          <tr><td>High need</td><td>60% or more</td></tr>
          <tr><td>No need data</td><td>Low-income information or a need classification is unavailable</td></tr>
        </table>
      </details>

      <details class="about wide">
        <summary>School averages, not individual results</summary>
        <p>All PSAT 10 and SAT scores shown are school means. Gains and “beyond predicted” points are calculated from those means; they do not track an individual student’s progress or classroom grades.</p>
      </details>
    <div class="clear"></div>

  </main>

  <!-- BOTTOM BANNER -->
  <div id="banner">
    <div class="container">
      <h2>Learn more about what the data actually means</h2>
      <a href="findings.php" class="button-white">Read the findings</a>
      <div class="clear"></div>
    </div>
  </div>
  <script>
    /* 3. THE DATA: filled after the PHP/JSON request finishes. */
    // PHP turns the current database results into a JavaScript array.
    const schools = <?php echo json_encode($schools, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
    const dataError = <?php echo json_encode($dataError, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
    let rankedSchools = [];
    let previousButton;
    const chart = document.getElementById('chart');
    const statusText = document.getElementById('status');
    const view = document.getElementById('view');
    const reload = document.getElementById('reload');

    function signed(number) {
      return (number > 0 ? '+' : '') + Math.round(number);
    }

    /* 4. PREDICTION: fit a line using income and actual gain. */
    function calculatePredictions() {
      let eligible = schools.filter(function(school) {
        return school.school && school.p10 !== null && school.sat !== null &&
          school.lowinc !== null && school.lowinc >= 0 && school.lowinc <= 100 && school.testers >= 30;
      });
      if (eligible.length < 3) throw new Error('Fewer than three usable schools. Check the database column names and missing scores.');

      let totalIncome = 0;
      let totalGain = 0;
      for (let school of eligible) {
        school.gain = school.sat - school.p10;
        totalIncome += school.lowinc;
        totalGain += school.gain;
      }
      const averageIncome = totalIncome / eligible.length;
      const averageGain = totalGain / eligible.length;
      let top = 0;
      let bottom = 0;
      for (let school of eligible) {
        top += (school.lowinc - averageIncome) * (school.gain - averageGain);
        bottom += (school.lowinc - averageIncome) ** 2;
      }
      if (bottom === 0) throw new Error('Income values are identical. A prediction line cannot be calculated.');
      const slope = top / bottom;
      const intercept = averageGain - slope * averageIncome;
      for (let school of eligible) {
        school.expected = intercept + slope * school.lowinc;
        school.difference = school.gain - school.expected;
      }
      // Preserve the earlier chart's display cutoff; those schools still affect the line.
      rankedSchools = eligible.filter(school => school.difference > -150);
      document.getElementById('factCount').textContent = eligible.length;
      rankedSchools.sort((a,b) => b.difference - a.difference || a.school.localeCompare(b.school));
    }

    /* 5. DRAW THE CHART using the live records. */
    function drawChart() {
      chart.replaceChildren();
      const highest = rankedSchools.slice(0, 10);
      const lowest = rankedSchools.slice(-10).reverse();
      let largest = 80;
      for (let school of highest.concat(lowest)) largest = Math.max(largest, Math.abs(school.difference) + 20);
      const limit = Math.ceil(largest / 20) * 20;
      if (view.value !== 'bottom') drawGroup('Highest differences', highest, limit);
      if (view.value !== 'top') drawGroup('Lowest differences', lowest, limit);
    }

    function drawGroup(title, group, limit) {
      const heading = document.createElement('h3');
      heading.textContent = title;
      chart.append(heading);
      const scale = document.createElement('div');
      scale.className = 'scale';
      scale.textContent = 'Scale: −' + limit + ' to +' + limit + ' points; center line = 0';
      chart.append(scale);
      for (let school of group) {
        const row = document.createElement('div');
        row.className = 'chart-row';
        // Only this fixed layout uses innerHTML. Database text is added with textContent.
        row.innerHTML = '<div><button type="button" class="school-name"></button><span class="school-info"></span></div>' +
          '<div class="track"><span class="zero"></span><span class="bar"></span><span class="value"></span></div>';
        const button = row.querySelector('button');
        button.textContent = school.school;
        button.onclick = function() { showResearch(school, button); };
        row.querySelector('.school-info').textContent = school.town + ' · ' + (Math.round(school.lowinc * 10) / 10) +
          '% low-income · Actual gain ' + signed(school.gain) + ' · Predicted ' + signed(school.expected);
        const width = Math.abs(school.difference) / limit * 50;
        const position = 50 + school.difference / limit * 50;
        const bar = row.querySelector('.bar');
        bar.style.left = Math.min(50, position) + '%';
        bar.style.width = width + '%';
        bar.style.background = school.difference >= 0 ? 'var(--blue)' : 'var(--red)';
        const label = row.querySelector('.value');
        label.textContent = signed(school.difference);
        label.style.left = position + '%';
        label.style.transform = school.difference >= 0 ? 'translateX(5px)' : 'translateX(calc(-100% - 5px))';
        chart.append(row);
      }
    }

    /* 6. RESEARCH NOTES: editorial notes, separate from the live numbers. */
    const researchNotes = {
  "Marine Science Magnet High School": {
    "bullets": [
      "Math courses: Algebra I, Geometry, Algebra II and Honors Algebra II, Honors Precalculus, AP Calculus AB and BC, AP Statistics, and Real World Math and Statistics.",
      "English courses: English I, English II/Honors, American Literature, AP English Language and Composition, AP English Literature and Composition, and ECE English Composition.",
      "Direct test preparation: Current descriptions include SAT preparation in regular instruction, including English I, AP Calculus AB, and AP Statistics.",
      "Financial access: The school describes AP/ECE fee assistance, including full program-fee waivers for eligible students.",
      "Targeted academic help: Its 2023 Blue Ribbon application describes a Math Lounge staffed by math teachers during four schedule blocks and before school daily.",
      "Individual intervention: A Student Support Team reviews needs and develops measurable intervention plans. A lead interventionist supports reading, writing, and learning skills.",
      "Individual planning: Students work with a counselor and advisor on a Student Success Plan with academic and personal goals.",
      "Recommendation procedures: Teacher recommendation forms should be completed at least two weeks before application deadlines, with a résumé or activities list.",
      "Planning tools: SchooLinks, accessed through Clever, supports college searches, career assessments, scholarship matching, and community-service tracking in grades 9–12 advisory."
    ],
    "timing": "The Blue Ribbon application dates to 2023; course and counseling descriptions are newer/current. Availability during 2017–2020 needs confirmation.",
    "sources": [
      [
        "Courses offered",
        "https://www.msmhs.com/what-we-do/academics/courses-offered"
      ],
      [
        "2023 Blue Ribbon application",
        "https://nationalblueribbonschools.ed.gov/assets/winning/asset/2023/school_application/23ct103pu_marine_science_magnet_high_school_finalapplication.pdf"
      ],
      [
        "School counseling",
        "https://www.msmhs.com/student-life/school-counseling"
      ]
    ]
  },
  "Greenwich High School": {
    "bullets": [
      "Historical evidence: The 2019 profile documents 29 AP courses, 70 honors courses, and seven UConn college-credit courses.",
      "Math courses: Algebra I, Geometry, Algebra II, precalculus, statistics, AP Calculus AB and BC, and AP Statistics.",
      "English courses: Essay Writing, American Literature, British Literature, Journalism, AP English Language and Composition, and AP English Literature and Composition.",
      "AVID: The 2019 profile describes college preparation through writing, inquiry, collaboration, organization, and research.",
      "Innovation Lab: An interdisciplinary, team-taught, project-based program offered college-preparatory and honors coursework.",
      "Additional pathways: Independent study and Honors Science Research are documented in the profile.",
      "Participation evidence: In May 2018, 841 students took 2,131 AP exams; 91% of exams earned a score of 3 or higher.",
      "Academic and emotional support: The Education and Wellness Center opened in October 2019, combining study-skills support, academic services, and mental-health support.",
      "Counselor support: Students and families work with a house-based school counselor on postsecondary planning.",
      "Essay preparation: Current school information advertises annual essay workshops in May of junior year and links to free College Essay Guy resources."
    ],
    "timing": "The 2019 profile covers the relevant period. Current counseling practices require historical confirmation. The October 2019 center opening cannot explain gains achieved earlier.",
    "sources": [
      [
        "2019 school profile",
        "https://ghs.greenwichschools.org/uploaded/high_school/guidance/GHS_2019_Profile.pdf"
      ],
      [
        "Education and Wellness Center opening",
        "https://greenwichfreepress.com/schools/opening-of-greenwich-high-schools-education-and-wellness-center-marked-with-ribbon-cutting-129638/"
      ],
      [
        "Post-high-school planning",
        "https://ghs.greenwichschools.org/academics/guidance/post-high-school-planning"
      ]
    ]
  },
  "Tolland High School": {
    "bullets": [
      "Historical tutoring evidence: The 2018–2019 handbook documents teacher help after school from 1:55–2:15 p.m.",
      "Peer support: National Honor Society students provided tutoring, arranged with help from counselors.",
      "Newer course evidence: The 2026–2027 catalog lists college-preparatory and honors Algebra II, college-preparatory Precalculus, Honors Advanced Precalculus, Probability and Statistics, and UConn ECE opportunities.",
      "Different levels of instruction: An algebra-reinforcement course prepares students who need extra support before college-preparatory Algebra II.",
      "Counseling curriculum: The 2024 application workshop describes individual planning and Eagle Block workshops on essays, Common App questions, deadlines, and community-college applications.",
      "Advanced mathematics: AP Calculus A and B together prepare students for the AP Calculus AB examination.",
      "Applied learning: Probability and Statistics includes data analysis and probability; the college-preparatory version includes a survey project and presentation."
    ],
    "timing": "Tutoring is documented in 2018–2019. The course catalog (2026–2027) and counseling workshop (2024) are later sources and do not establish what the Class of 2020 received.",
    "sources": [
      [
        "2018–2019 handbook",
        "https://cdnsm5-ss2.sharpschool.com/UserFiles/Servers/Server_891766/File/Bulletin/THS%20Student%20HB%202018-2019%20School%20Datebooks.pdf"
      ],
      [
        "2026–2027 course catalog",
        "https://cdnsm5-ss2.sharpschool.com/UserFiles/Servers/Server_891766/Image/Counseling/Course%20Catalog%202026-2027.pdf"
      ],
      [
        "2024 application workshop",
        "https://www.ths.tolland.k12.ct.us/UserFiles/Servers/Server_891766/File/Counseling/Seniors/2024%202025/College%20Application%20Workshop%20parents%202024.pdf"
      ]
    ]
  },
  "Fairfield Ludlowe High School": {
    "bullets": [
      "Historical evidence: The 2019–2020 profile documents 23 AP courses.",
      "Math courses: Honors Geometry, Honors Algebra II, Honors Precalculus, AP Statistics, AP Calculus AB and BC, and Multivariable Calculus.",
      "English courses: Honors English in grades 9–12, AP Language and Composition, AP Literature and Composition, and an AP Language/American Studies option.",
      "Science courses: AP Biology, AP Chemistry, AP Environmental Science, and AP Physics I and II.",
      "College-credit opportunities: UConn ECE offerings included AP Literature and Composition and AP U.S. History.",
      "Participation evidence: The profile reports 434 AP students and 807 AP exams, including 518 scores of 3 or higher.",
      "Curriculum planning: The older planning guide instructs students to review PSAT results, check transcripts, and choose senior courses supporting their postsecondary plans.",
      "Newer tools: The current senior resource page links to SchooLinks, formerly Naviance, and uses Google Classroom for updates."
    ],
    "timing": "The course profile dates to 2019–2020. Planning guidance includes an older guide; current digital tools need historical confirmation.",
    "sources": [
      [
        "2019–2020 school profile",
        "https://resources.finalsite.net/images/v1574688428/fairfieldschoolsorg/hulrzwwfovxzpeoc5dvq/19-20SchoolProfileupdated.pdf"
      ],
      [
        "Older post-high-school planning guide",
        "https://schcdn.fairfieldschools.org/flhs/content/uploads/2017/01/Post-High-School-Planning-Book.pdf"
      ],
      [
        "Senior planning resources",
        "https://sites.google.com/fairfieldschools.net/school-counseling-and-student-/grade-12"
      ]
    ]
  },
  "Farmington High School": {
    "bullets": [
      "Newer course evidence: The 2026–2027 program lists Algebra I, Geometry, Algebra II pathways, Advanced Topics in Algebra II, Honors Precalculus, AP Calculus AB and BC, and AP Statistics.",
      "College-credit statistics: Descriptive Statistics and Probability, paired with Inferential Statistics, can provide UConn ECE credit.",
      "Applied learning: The Sports Analytics Honors capstone uses data collection, analysis, visualization, and communication while working with a school sports team.",
      "Additional support: The catalog describes a mathematics course required for seniors who have not met the school’s math graduation standard.",
      "Scheduled academic help: The 2022–2023 plan calls for a WIN block during Hawk’s Nest for regular support.",
      "Instructional approach: The plan emphasizes tiered interventions, timely feedback, student monitoring of learning, and UConn/Tunxis partnerships.",
      "College-planning curriculum: Counselor-led classroom lessons begin in junior year and continue into senior year as needed.",
      "Individual counselor support: Juniors have a scheduled appointment with their counselor to discuss postsecondary plans.",
      "Family support: Juniors and parents are invited to winter Junior Planning Night, college fairs, and financial-aid programs."
    ],
    "timing": "The 2022–2023 plan, 2026–2027 curriculum, and current counseling descriptions postdate the tested class. Confirm earlier availability before interpreting the 2020 gains.",
    "sources": [
      [
        "Mathematics program",
        "https://sites.google.com/fpsct.org/fhsprogramofstudies/course-descriptions/mathematics"
      ],
      [
        "2022–2023 development plan",
        "https://fpsct.org/wp-content/uploads/2023/11/FHSSchoolDevelopmentPlan22-23.pdf"
      ],
      [
        "College planning",
        "https://sites.google.com/fpsct.org/fhs-counseling/post-secondary-planning"
      ]
    ]
  },
  "Joel Barlow High School": {
    "bullets": [
      "Math courses: AP Calculus AB and BC, AP Statistics, College Math, Introduction to Data Science, Statistics and Probability, and Personal Finance.",
      "English courses: English I–IV, Honors English II, AP English Language and Composition, AP English Literature and Composition, and writing/literature electives.",
      "Additional AP courses: Biology, Chemistry, Physics I, Environmental Science, U.S. History, government, Psychology, French, Spanish, Computer Science, Art, and Music Theory.",
      "Special programs: Science Research I/II, engineering/robotics, flight technology, CAD/manufacturing/3D printing, and Independent Study, Online Learning, and Dual Enrollment (ISOLDE).",
      "College counselor support: The College & Career Center supports student portfolios, personalized postsecondary plans, college research, representative visits, and scholarship searches.",
      "Test-preparation resources: Khan Academy, ePrep, College Planning Partnerships, Kaplan, Princeton Review, Revolution Prep, Huntington, Sylvan, and College Board. These are resource referrals; the page does not establish that commercial courses are school-funded.",
      "Testing access: Its October 2026 notice confirms free PSAT testing for grades 10–11. It states this was their only PSAT opportunity that year.",
      "Tools used: Scoir, Common App, FAFSA, CSS Profile, BigFuture, and College Essay Guy.",
      "Rules and limitations: No published college-application maximum was found. ISOLDE requires prior approval/contracts and generally cannot duplicate Barlow courses. Its CT State partnership lists eligibility conditions and up to two courses per semester."
    ],
    "timing": "User-supplied research describes 2025–2026, 2026–2027, or current practices. It does not confirm availability during 2017–2020 or establish what caused the Class of 2020’s gains.",
    "sources": [
      [
        "2026–2027 Course Presentation",
        "https://docs.google.com/presentation/d/1Jz5V3-noQDavJ6ndgUgP345KR7gCgczR45HixjjiLLU/htmlpresent"
      ],
      [
        "ISOLDE",
        "https://sites.google.com/er9.org/isolde"
      ],
      [
        "College & Career Center",
        "https://www.joelbarlowps.org/collegeandcareer"
      ],
      [
        "2026 PSAT Notice",
        "https://jbhs.er9.org/index.html?articleID=91499486&pageID=smartSiteFeed&psqFeed=true"
      ]
    ]
  },
  "Trumbull High School": {
    "bullets": [
      "Math courses: Algebra I, Geometry, Algebra II, Precalculus, AP Calculus AB, AP/UConn Calculus BC, AP Statistics, and UConn Multivariable Calculus.",
      "English courses: English 9–12 at different instructional levels, AP English Language and Composition, AP English Literature and Composition, and electives such as Shakespeare.",
      "College-credit opportunities: UConn ECE and SCSU coursework across academic subjects, accounting, marketing, education, sociology, and agriscience.",
      "Special programs: Agriscience, DECA/school-store experience, cybersecurity, video game design, web design, and arts programs.",
      "College counselor support: Annual course planning, junior postsecondary planning, senior seminars, recommendation interviews, application/document help, parent programs, Financial Aid Night, and college visits.",
      "Free test preparation: The counseling department explicitly links to free official PSAT/SAT practice through Khan Academy.",
      "Paid test preparation: Fall 2026 Continuing Education offered separate SAT English and SAT Math courses, taught by THS staff. Each included five sessions and cost $180, or $360 for both. These particular sessions have ended.",
      "Tools used: Naviance, Common App, counselor Google Classrooms, application checklists, and recorded planning presentations.",
      "Rules and limitations: Students independently register for additional SAT tests. No published school-specific application maximum or numerical prep-course cap was found. AP/dual-enrollment courses have individual requirements and fees; students needing assistance are directed to their counselor."
    ],
    "timing": "User-supplied research describes 2025–2026, 2026–2027, or current practices. It does not confirm availability during 2017–2020 or establish what caused the Class of 2020’s gains.",
    "sources": [
      [
        "2026–2027 Program of Studies",
        "https://docs.google.com/document/d/e/2PACX-1vQPm0afoSVAfKl_LLjbAcFRrqRjNzLTU_pecxbBz_BIg-NauL9GB0swKDzuvHVs1DPbkPHcJJwB4IeK/pub"
      ],
      [
        "Senior Counseling Support",
        "https://sites.google.com/a/trumbullps.net/ths-school-counseling/info-by-class-year/seniors"
      ],
      [
        "SAT/ACT Resources",
        "https://sites.google.com/a/trumbullps.net/ths-school-counseling/college-preparation/satact"
      ],
      [
        "SAT English Course",
        "https://www.trumbullconted.org/CourseCatalog/classView.asp?id=3185"
      ],
      [
        "SAT Math Course",
        "https://www.trumbullconted.org/CourseCatalog/classView.asp?id=3186"
      ],
      [
        "Application Materials",
        "https://sites.google.com/a/trumbullps.net/ths-school-counseling/college-preparation/college-application-materials-for-seniors"
      ]
    ]
  },
  "Capital Preparatory Harbor School": {
    "bullets": [
      "College-level coursework: The school documents dual enrollment, including the possibility of earning an associate degree alongside a high school diploma. A complete current AP/course list was not publicly verified.",
      "Curriculum and special programs: College preparation, project-based learning, social justice education, advisory, an extended school day/year, and a required senior Social Justice Project.",
      "College counselor support: Free individual help throughout applications, admission, and enrollment; college tours; representative visits; financial-aid/scholarship assistance; and family workshops.",
      "Test-preparation evidence: A Harbor-specific SAT/PSAT course, prep provider, tutoring schedule, or fee policy was not publicly verified. Its annual report documents Reading Plus, IXL, and Khan Academy MAP Accelerator, but identifies them as instructional/intervention tools. Their use does not establish SAT-specific preparation.",
      "Tools used: The handbook references an unnamed computerized college/career information system. Its annual report also describes transcript audits, individualized advising, and progress monitoring.",
      "Rules and limitations: College-course placement is at administrative discretion; students may lose access for failing to meet academic or behavioral expectations. No published college-application maximum or test-preparation session limit was found."
    ],
    "timing": "User-supplied research describes 2025–2026, 2026–2027, or current practices. It does not confirm availability during 2017–2020 or establish what caused the Class of 2020’s gains.",
    "sources": [
      [
        "College Preparation",
        "https://www.capitalprepharbor.org/our-approach/college-prep"
      ],
      [
        "School Overview",
        "https://www.capitalprepharbor.org/"
      ],
      [
        "2025–2026 Annual Report—academic performance and intervention sections",
        "https://portal.ct.gov/-/media/sde/charter-schools/charter-annual-reports/capital_prep_ar.pdf?hash=432CA45EE9F193D1A2D6C84FB2A7DB3E&rev=82e2d124b9d14ae9aadc4857f07916d2"
      ],
      [
        "portal.ct.gov",
        "https://portal.ct.gov/-/media/sde/charter-schools/charter-annual-reports/capital_prep_ar.pdf"
      ],
      [
        "www.capitalprepharbor.org",
        "https://www.capitalprepharbor.org/fs/resource-manager/view/136d1920-08b4-44e2-8728-c8aeb9f7cbf7"
      ],
      [
        "Family and Scholar Handbook",
        "https://www.capitalprepharbor.org/parental-portal/family-and-scholar-handbook"
      ]
    ]
  },
  "Granby Memorial High School": {
    "bullets": [
      "Advanced coursework: Its 2026–2027 catalog reports 22 AP, nine UConn ECE, four CCSU, and two College Career Pathways offerings. Some designations overlap.",
      "Math courses: Algebra I, Geometry, Algebra II, Precalculus with Trigonometry, honors options, AP Calculus AB and BC, AP Statistics, and AP Computer Science.",
      "English courses: English 9, World Literature, American Literature, AP/ECE English Language and Composition, AP/ECE English Literature, and writing electives.",
      "Special programs: AP Capstone Seminar/Research, internships, mentoring, job shadowing, Virtual High School, and advanced manufacturing through Goodwin University’s ECAMP program.",
      "College counselor support: The College & Career Center assists with applications, college essays, résumés, interviews, scholarships, workshops, and representative visits.",
      "Test-preparation resources: The center explicitly lists free online SAT training through SchooLinks and identifies Khan Academy as a free standardized-test preparation resource.",
      "Testing guidance: The catalog outlines PSAT testing and recommends the SAT in spring of junior year, followed by a fall senior-year retake.",
      "Tools used: SchooLinks, Common App, College Board, Khan Academy, and scholarship databases. Older handbook text still references Naviance, while newer materials identify SchooLinks.",
      "Rules and limitations: No published application maximum or numerical online-prep limit was found. AP availability depends on student interest, staffing, funding, and course prerequisites."
    ],
    "timing": "User-supplied research describes 2025–2026, 2026–2027, or current practices. It does not confirm availability during 2017–2020 or establish what caused the Class of 2020’s gains.",
    "sources": [
      [
        "2026–2027 Program of Studies",
        "https://files-backend.assets.thrillshare.com/documents/asset/uploaded_file/991/Gps/8bd1a7e6-3369-4971-9629-fd4678a2d76c/2026-2027-GMHS-Program-of-Studies-.pdf?disposition=inline"
      ],
      [
        "College & Career Center",
        "https://www.granby.k12.ct.us/o/gmhs/page/college-career-center"
      ]
    ]
  },
  "The Academy of Information, Technology & Engineering": {
    "bullets": [
      "Advanced coursework: Its 2026–2027 profile reports 24 AP/dual-enrollment courses combined and 24 honors courses.",
      "Math courses: Integrated Mathematics I–III, honors options, Honors Precalculus, AP Precalculus, AP Calculus AB and BC, AP Statistics, and AP Computer Science.",
      "English courses: English 9–12 with honors options, AP English Language and Composition, and UConn ECE/AP English Literature and Composition.",
      "Special programs: Project Lead the Way pathways in biomedical science, computer science, and engineering; digital media; senior internships; and limited Virtual High School participation.",
      "College counselor support: Students develop a four-year academic plan and a Student Success Plan, updated annually with their counselor. The school describes two to three classroom/group counseling lessons annually.",
      "Test-preparation resources: AITE’s Naviance page identifies the platform as a way to distribute information about SAT preparation, web resources, and counseling programs. This confirms access to preparation information, but does not establish a dedicated prep class or tutoring entitlement.",
      "Testing access and financial assistance: Free school-day PSAT for sophomores/juniors and free spring SAT for juniors; additional testing fee waivers may be available to eligible students.",
      "Tools used: Naviance for planning, college/career research, interest inventories, and application management.",
      "Rules and limitations: No school-imposed application maximum or numerical test-prep limit was found. CT State Norwalk partnership courses generally require junior/senior standing, a B average, and counselor recommendation."
    ],
    "timing": "User-supplied research describes 2025–2026, 2026–2027, or current practices. It does not confirm availability during 2017–2020 or establish what caused the Class of 2020’s gains.",
    "sources": [
      [
        "School Profile",
        "https://resources.finalsite.net/images/v1790268367/stamfordpublicschoolsorg/lwrbcwyn0jc0iccnowdp/AITESchoolProfile2026-2027.pdf"
      ],
      [
        "Program of Studies",
        "https://www.stamfordpublicschools.org/departments/teaching-and-learning/high-school-program-of-studies-aite"
      ],
      [
        "Postsecondary Planning",
        "https://www.stamfordpublicschools.org/departments/teaching-and-learning/high-school-program-of-studies-aite/post-secondary-planning"
      ],
      [
        "AITE Naviance—see “About Naviance”",
        "https://www.aitestamford.org/school-counseling-services/naviance"
      ],
      [
        "College Partnership Programs",
        "https://www.stamfordpublicschools.org/departments/teaching-and-learning/high-school-program-of-studies-aite/course-levels"
      ]
    ]
  }
};

    function findResearch(name) {
      function normalize(text) {
        return text.toLowerCase().replace(/&/g, 'and').replace(/[^a-z0-9]/g, '').replace(/^the/, '');
      }
      const match = Object.keys(researchNotes).find(key => normalize(key) === normalize(name));
      return match ? researchNotes[match] : null;
    }

    function showResearch(school, button) {
      previousButton = button;
      const panel = document.getElementById('research');
      document.getElementById('researchTitle').textContent = school.school;
      const notes = findResearch(school.school);
      const text = document.getElementById('researchText');
      text.replaceChildren();
      if (notes) {
        const list = document.createElement('ul');
        for (let bullet of notes.bullets) {
          const item = document.createElement('li');
          const colon = bullet.indexOf(':');
          const label = document.createElement('strong');
          label.textContent = colon < 0 ? '' : bullet.slice(0, colon + 1) + ' ';
          item.append(label, colon < 0 ? bullet : bullet.slice(colon + 1).trim());
          list.append(item);
        }
        text.append(list);
      } else {
        const paragraph = document.createElement('p');
        paragraph.textContent = 'Research pending for this school.';
        text.append(paragraph);
      }
      if (notes) {
        const timing = document.createElement('p');
        timing.textContent = notes.timing;
        text.append(timing);
        for (let source of notes.sources) {
          const link = document.createElement('a');
          link.href = source[1]; link.textContent = source[0];
          link.target = '_blank'; link.rel = 'noopener noreferrer';
          const line = document.createElement('p'); line.append(link); text.append(line);
        }
      }
      const caution = document.createElement('p');
      caution.className = 'muted';
      caution.textContent = 'No interview notes have been added. These practices are research leads, not proof of what caused the gains.';
      text.append(caution);
      panel.hidden = false; panel.scrollIntoView({behavior:'smooth'}); panel.focus();
    }


    /* 7. START: draw only after PHP has supplied the database results. */
    // KEY TRENDS: groups of schools (need level, students with disabilities, starting score), not single schools.
    function setTrend(n, number, text) {
      document.getElementById('trend' + n + 'Number').textContent = number;
      document.getElementById('trend' + n + 'Text').textContent = text;
    }
    // percent of a group that grew more than predicted
    function beatRate(group) {
      return group.length ? Math.round(100 * group.filter(s => s.difference > 0).length / group.length) : 0;
    }
    function showTrends() {
      const high = rankedSchools.filter(s => s.lowinc >= 60);
      setTrend(1, high.filter(s => s.difference > 0).length + ' of ' + high.length,
        'high-need schools (60%+ low-income) grew more than predicted.');
      // the database stores students with disabilities as 0–1 (for example 0.157)
      const swd = rankedSchools.filter(s => s.swd !== null && s.swd !== undefined);
      const manySwd = swd.filter(s => s.swd >= 0.18);
      if (manySwd.length) setTrend(2, beatRate(manySwd) + '%',
        'of schools with many students with disabilities (18% or more) grew more than predicted.');
      const byStart = [...rankedSchools].sort((a, b) => a.p10 - b.p10);
      const quarter = Math.floor(byStart.length / 4);
      const lowStart = byStart.slice(0, quarter);
      setTrend(3, beatRate(lowStart) + '%',
        'of the lowest-scoring schools (bottom 25% on PSAT 10) grew more than predicted.');
    }

    function startChart() {
      try {
        if (dataError) throw new Error(dataError);
        calculatePredictions();
        showTrends();
        drawChart();
        view.disabled = false;
        statusText.textContent = 'Loaded ' + schools.length + ' database records. Reload to check for updates.';
      } catch (error) {
        statusText.textContent = error.message;
        console.error(error);
      }
    }
    document.getElementById('closeResearch').onclick = function() {
      document.getElementById('research').hidden = true;
      if (previousButton && previousButton.isConnected) previousButton.focus();
    };
    view.onchange = drawChart;
    reload.onclick = function() { window.location.reload(); };
    startChart();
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
