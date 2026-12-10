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
    'county' => ['county'],
    'setting' => ['setting_general', 'setting'],
    'type' => ['school_type_group', 'school_type', 'type', 'school_type_detail'],
    'need' => ['need_level_band', 'need_level', 'need_band', 'need'],
    'lowinc' => ['low_income_pct', 'pct_low_income', 'percent_low_income', 'low_income_percent', 'low_income', 'lowinc', 'low_income_free_reduced_meals'],
    'testers' => ['sat_testers', 'sat_testers_n', 'sat_n', 'testers'],
    'p10' => ['psat10_total_mean', 'psat_10_total_mean', 'psat10_total', 'psat_10_total', 'psat10', 'p10'],
    'p11' => ['psat11_total_mean', 'psat_11_total_mean', 'psat11_total', 'psat_11_total', 'psat11', 'p11'],
    'sat' => ['sat_total_mean', 'sat_total', 'sat_mean', 'sat']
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
    foreach (['school', 'town', 'lowinc', 'testers', 'p10', 'sat'] as $required) {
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
            $item[$name] = in_array($name, ['lowinc','testers','p10','p11','sat'], true) ? numeric_value($value) : ($value === null ? '' : trim((string)$value));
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
  <title>Trajectory | Connecticut Growth Map</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=8">
  <style>
    /* Map page: colors and fonts follow style.css (Inter, blue #0b48b8, gray lines #e3e3e3). */
    :root { --navy:#111111; --blue:#0b48b8; --line:#e3e3e3; --muted:#555555; }
    * { box-sizing:border-box; }
    h3 { font-size:16px; margin:0 0 6px; }
    p { margin:0 0 12px; }
    .small { color:var(--muted); font-size:13px; }
    button,input,select { font:inherit; color:var(--navy); padding:9px 12px; border:1px solid #e3e3e3; border-radius:4px; background:white; }
    button { cursor:pointer; background:#f2f6fd; color:var(--blue); }
    button:hover { background:#e8eefb; }
    button:focus-visible,input:focus-visible,select:focus-visible { outline:3px solid #9db5ea; outline-offset:3px; }
    .controls { display:flex; flex-wrap:wrap; align-items:center; gap:12px; margin:18px 0; font-size:14px; }
    .controls input { width:240px; max-width:100%; }
    .controls select { max-width:100%; flex:1; min-width:200px; }
    .layout { display:grid; grid-template-columns:minmax(0,1.65fr) minmax(280px,1fr); gap:20px; align-items:start; }
    .map-box { background:#f2f6fd; border:1px solid var(--line); border-radius:8px; overflow:hidden; }
    #townMap { display:block; width:100%; height:auto; min-height:260px; }
    .town { stroke:white; stroke-width:1; vector-effect:non-scaling-stroke; cursor:pointer; transition:stroke .12s; }
    .town:hover,.town:focus { stroke:#111111; stroke-width:2; outline:none; }
    .town.selected { stroke:#111111; stroke-width:3; }
    .town:focus-visible { stroke:#111111; stroke-width:4; }
    #hoverNote { margin:0; min-height:54px; padding:12px 14px; background:white; border-top:1px solid var(--line); font-size:13px; }
    .legend { display:flex; flex-wrap:wrap; gap:8px 16px; margin:16px 0; font-size:12px; }
    .legend span { display:inline-flex; align-items:center; gap:5px; }
    .swatch { width:20px; height:14px; display:inline-block; border:1px solid #d5d5d5; }
    .hatch { background:repeating-linear-gradient(45deg,#c4ccd6 0,#c4ccd6 2px,#f2f4f7 2px,#f2f4f7 6px); }
    .selection { background:white; border:1px solid var(--line); padding:18px; border-radius:8px; max-height:620px; overflow:auto; }
    .selection h2 { font-size:20px; }
    .school-card { padding:16px 0; border-top:1px solid var(--line); }
    .badge { font-size:16px; font-weight:600; margin-bottom:6px; }
    #dataStatus { background:#f2f6fd; border-radius:4px; padding:12px 14px; font-size:14px; }
    #mapIntro { font-size:14px; line-height:1.6; color:#999999; }
    #mapStatus { font-size:13px; color:var(--muted); }
    #mapStatus:empty { display:none; }
    .trend { min-height:0; height:175px; }
    .about.wide { margin-top:24px; }
    .need-table { width:100%; border-collapse:collapse; text-align:left; margin-top:12px; }
    .need-table th,.need-table td { padding:10px; border-bottom:1px solid var(--line); vertical-align:top; }
    .panel a, .about a { color:var(--blue); }
    [hidden] { display:none!important; }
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
      <a href="data.php" class="back-link">&larr; Back to Data</a>
      <h1>Connecticut Growth Map</h1>
      <p>Explore Connecticut towns by school growth beyond an income-based prediction.</p>
    </div>
  </div>

  <div class="container data-main">

    <!-- WHAT THIS MEANS -->
      <details class="meaning">
        <summary><h2>What this means</h2></summary>
        <p>The map highlights where schools’ average score gains fall above or below the income-based prediction. Use it to find possible collaborators, then click a town to inspect its schools: one town color can hide very different school results, and some colors may reflect only one eligible school.</p>
        <p>For administrators, the useful question is which schools offer a fair comparison with your own. Geography alone cannot explain a result. Schools are placed at their addresses, and regional or magnet schools may serve students from other towns. For students, a town’s color does not predict their individual progress or access to support.</p>
      </details>

    <!-- THE MAP -->
    <section class="panel">
      <p id="mapIntro">Blue towns show higher score growth than predicted, red towns show lower growth, and beige towns are close to the prediction. Predictions use the percentage of low-income students. Click a town to see its schools. Town colors average the eligible schools’ results, giving each school equal weight.</p>
      <p id="dataStatus" role="status" aria-live="polite">Loading school data…</p>
      <div class="controls">
        <label for="search">Find a town or school</label>
        <input id="search" type="search" placeholder="Town or school name">
        <select id="townSelect" aria-label="Choose a Connecticut town"><option value="">Choose a town…</option></select>
        <button id="reload" type="button">Reload live scores</button>
      </div>
      <p id="mapStatus" role="status"></p>
      <div class="layout">
        <div>
          <div class="map-box">
            <svg id="townMap" viewBox="0 0 860 550" role="group" aria-labelledby="mapTitle mapDescription">
              <title id="mapTitle">Connecticut towns by school growth beyond prediction</title>
              <desc id="mapDescription">Select a town with the mouse or keyboard. The town selector provides the same information without using the map.</desc>
              <defs><pattern id="insufficientPattern" width="6" height="6" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><rect width="6" height="6" fill="#f2f4f7"/><rect width="2" height="6" fill="#bdc7d1"/></pattern></defs>
              <g id="townShapes"></g>
              <text x="820" y="40" text-anchor="middle" fill="#555555" font-size="14">N</text>
              <path d="M820 70V48M815 54L820 48L825 54" fill="none" stroke="#555555" stroke-width="2"/>
            </svg>
            <p id="hoverNote">Hover or focus on a town to see its result. Select it to open its school list.</p>
          </div>
          <div class="legend" aria-label="Town average difference in points">
            <span><i class="swatch" style="background:#bc5147"></i>Below −40</span>
            <span><i class="swatch" style="background:#e8a79f"></i>−40 to below −10</span>
            <span><i class="swatch" style="background:#f1e9d9"></i>−10 to +10</span>
            <span><i class="swatch" style="background:#9db5ea"></i>Above +10 to +40</span>
            <span><i class="swatch" style="background:#0b48b8"></i>Above +40</span>
            <span><i class="swatch" style="background:#e5e7eb"></i>No listed schools</span>
            <span><i class="swatch hatch"></i>No eligible comparison</span>
          </div>
          <p id="coverage" class="small"></p>
        </div>
        <aside class="selection" aria-labelledby="townTitle">
          <h2 id="townTitle">Choose a town</h2>
          <p id="selectedSummary" class="small" role="status" aria-live="polite">Click a town on the map or use the selector to see its schools.</p>
          <div id="schoolList"></div>
        </aside>
      </div>
      <!-- CHART FACTS: source, years, sample size and method, right under the chart -->
      <div class="chart-facts">
        <div class="fact"><p class="fact-label">Sources</p><p><a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202018.pdf" target="_blank">2018</a>, <a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202019.pdf" target="_blank">2019</a> and <a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202020.pdf" target="_blank">2020</a> SAT/PSAT school reports<br><a href="https://public-edsight.ct.gov/overview/profile-and-performance-reports" target="_blank">EdSight school reports</a> (low-income %)</p></div>
        <div class="fact"><p class="fact-label">Sample size</p><p><span id="factCount">&ndash;</span> schools with PSAT 10, SAT and low-income data, placed in their towns.</p></div>
        <div class="fact fact-last"><p class="fact-label">How it&rsquo;s calculated</p><p>Same prediction as Who Grew More. A town&rsquo;s color is the average difference (actual &minus; predicted gain) of its schools.</p></div>
        <div class="clear"></div>
      </div>
    </section>

    <!-- KEY TRENDS (filled in from the live data by the script below) -->
    <div class="trend"><p class="trend-number" id="trend1Number">&ndash;</p><p class="trend-text" id="trend1Text">Loading&hellip;</p></div>
    <div class="trend"><p class="trend-number" id="trend2Number">&ndash;</p><p class="trend-text" id="trend2Text"></p></div>
    <div class="trend last"><p class="trend-number" id="trend3Number">&ndash;</p><p class="trend-text" id="trend3Text"></p></div>
    <div class="clear"></div>

    <!-- NEXT STEPS -->
    <div>
      <h2>What school administrators can do next</h2>
      <ol class="steps">
        <li><span class="step-number">1</span><b>Investigate the school-level difference.</b> Where schools in the same town differ, ask about course placement, Algebra II access, scheduled academic help and who actually participates. Confirm cohort years and participation rates before interpreting the gap.</li>
        <li><span class="step-number">2</span><b>Arrange a focused peer conversation.</b> Ask a higher-growth school for its course sequence, support timetable, staffing, attendance records, costs and implementation dates. Check whether its practices existed before the tested cohort’s results.</li>
        <li><span class="step-number">3</span><b>Test one locally relevant change.</b> If your audit finds students cannot attend optional tutoring, pilot a scheduled support block for one term. Track participation, staff time, cost and common assessment results by student group; compare with a similar group before expanding.</li>
      </ol>
      <p class="fine-print">These are investigation and pilot steps, not interventions proven by the map. The goal for students is fairer access to useful instruction and support.</p>
    </div>

    <!-- SUMMARY TABLE: read from the growth_by_county view -->
<?php
	include("summary-view.php");
	$countyrows = getsummary("growth_by_county");
?>
    <details class="about wide" id="summary" open>
      <summary>By the numbers: growth by county</summary>
      <p class="summary-view">Every school counted once &middot; View: growth_by_county</p>
<?php
	if(count($countyrows) == 0) {
?>
      <p class="summary-takeaway">This summary table will appear here once <b>trajectory_views.sql</b> has been run in phpMyAdmin.</p>
<?php
	} else {
		$lastcounty = $countyrows[count($countyrows) - 1];
?>
      <p class="summary-takeaway"><b><?= $countyrows[0]["County"] ?></b> County is at the top (<b><?= withsign($countyrows[0]["AvgGrowth10"]) ?></b>) and <b><?= $lastcounty["County"] ?></b> County is at the bottom (<b><?= withsign($lastcounty["AvgGrowth10"]) ?></b>). Unlike the map, this table shows raw growth (SAT minus PSAT 10), not growth beyond prediction.</p>
      <table class="summary-grid">
        <tr>
          <th class="summary-left">County</th>
          <th>Schools</th>
          <th>SAT testers</th>
          <th>Avg SAT</th>
          <th class="summary-left">Avg growth PSAT 10 &rarr; SAT</th>
          <th>Avg growth PSAT 11 &rarr; SAT</th>
          <th class="summary-left">Top-growth school</th>
        </tr>
<?php
		$rownumber = 0;
		foreach($countyrows as $currentrow) { // OPEN/active php loop
?>
        <tr<?php if($rownumber == 0) { echo ' class="summary-top"'; } ?>>
          <td class="summary-left summary-group"><?= $currentrow["County"] ?></td>
          <td><?= $currentrow["Schools"] ?></td>
          <td><?= number_format($currentrow["SATTesters"]) ?></td>
          <td><?= intval($currentrow["AvgSAT"]) ?></td>
          <td class="summary-growth"><span class="summary-bar" style="width: <?= max(0, intval($currentrow["AvgGrowth10"])) ?>px"></span><?= withsign($currentrow["AvgGrowth10"]) ?></td>
          <td><?= withsign($currentrow["AvgGrowth11"]) ?></td>
          <td class="summary-left"><?= $currentrow["TopGrowthSchool"] ?></td>
        </tr>
<?php
			$rownumber++;
		} // end php loop
?>
      </table>
      <p class="summary-note">A high average SAT does not always mean high growth. Growth averages only use schools that have both scores.</p>
<?php
	} // end of rows check
?>
    </details>

      <details class="about wide">
        <summary>How we calculated this, step by step</summary>
        <ol class="method-steps">
          <li>For each school, gain = average SAT score &minus; average PSAT 10 score.</li>
          <li>Difference = actual gain &minus; predicted gain. Positive means the school grew more than predicted.</li>
          <li>A town&rsquo;s color averages its schools&rsquo; differences, counting each school once.</li>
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
        <p>These are changes in school averages, not individual students’ progress. Schools are mapped by their location. A town’s average can hide differences between its schools.</p>
      </details>
    <div class="clear"></div>

  </div>
  <script>
/* LIVE SCHOOL DATA is supplied by the PHP query above the HTML. */
const schools = <?php echo json_encode($schools, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
const dataError = <?php echo json_encode($dataError, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE); ?>;
let rankedSchools = [];
let townGroups = new Map();
let boundaries = [];
let selectedTown = '';
const statusText = document.getElementById('dataStatus');
const townSelect = document.getElementById('townSelect');
const mapSvg = document.getElementById('townMap');
const svgNS = 'http://www.w3.org/2000/svg';
const signed = value => value == null ? 'Unavailable' : (value > 0 ? '+' : '') + value.toFixed(1);

// Addresses sometimes use a village name instead of a municipality.
// Sources: CT DPH Principal Communities; CT Secretary of State Register Manual.
const villageToTown = {
  'central village':'Plainfield', 'danielson':'Killingly', 'dayville':'Killingly',
  'falls village':'Canaan', 'higganum':'Haddam', 'moodus':'East Haddam',
  'north grosvenordale':'Thompson', 'oakdale':'Montville', 'pawcatuck':'Stonington',
  'sandy hook':'Newtown', 'stafford springs':'Stafford', 'storrs':'Mansfield',
  'terryville':'Plymouth', 'west suffield':'Suffield', 'willimantic':'Windham', 'winsted':'Winchester'
};
function townKey(name) { return String(name || '').trim().toLowerCase().replace(/\s+/g, ' '); }
function municipality(name) { return villageToTown[townKey(name)] || String(name || '').trim() || 'Location missing'; }

/* 1. SAME MODEL as the "Which schools beat the odds?" chart. */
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

/* 2. GROUP THE LIVE SCHOOLS BY MUNICIPALITY. */
function buildTownGroups() {
  const included = new Set(rankedSchools);
  townGroups = new Map();
  for (let school of schools) {
    school.included = included.has(school);
    school.municipality = municipality(school.town);
    if (!school.school) school.reason = 'School name missing in the source';
    else if (school.p10 == null || school.sat == null) school.reason = 'PSAT 10 or SAT score missing';
    else if (school.lowinc == null || school.lowinc < 0 || school.lowinc > 100) school.reason = 'Income data missing or outside 0–100%';
    else if (school.testers == null || school.testers < 30) school.reason = 'Fewer than 30 SAT testers or count missing';
    else if (school.difference <= -150) school.reason = 'Difference is at or below the existing −150 display cutoff';
    else if (!school.included) school.reason = 'Prediction unavailable';
    const key = townKey(school.municipality);
    if (!townGroups.has(key)) townGroups.set(key, {name:school.municipality, schools:[], included:[], average:null});
    const town = townGroups.get(key);
    town.schools.push(school);
    if (school.included) town.included.push(school);
  }
  for (let town of townGroups.values()) {
    if (town.included.length) town.average = town.included.reduce((sum,s)=>sum+s.difference,0) / town.included.length;
  }
}

/* 3. COLOR: use the same fixed point intervals for every town. */
function townColor(town) {
  if (!town || town.schools.length === 0) return '#e5e7eb';
  if (town.average == null) return 'url(#insufficientPattern)';
  if (town.average < -40) return '#bc5147';
  if (town.average < -10) return '#e8a79f';
  if (town.average <= 10) return '#f1e9d9';
  if (town.average <= 40) return '#9db5ea';
  return '#0b48b8';
}

/* 4. LOAD REAL TOWN BOUNDARIES; these are geography, not score data. */
async function loadBoundaries() {
  const endpoints = [
    'https://services1.arcgis.com/FCaUeJ5SOVtImake/ArcGIS/rest/services/CTTowns/FeatureServer/0/query?where=1%3D1&outFields=Town&outSR=4326&geometryPrecision=4&maxAllowableOffset=0.0005&f=geojson',
    'https://cteco.uconn.edu/ctmaps/rest/services/Landcover/Towns_CT/MapServer/0/query?where=1%3D1&outFields=TOWN_NAME&outSR=4326&geometryPrecision=4&maxAllowableOffset=0.0005&f=geojson'
  ];
  for (let url of endpoints) {
    try {
      const response = await fetch(url, {signal:AbortSignal.timeout(12000)});
      if (!response.ok) throw new Error('Boundary request failed');
      const geojson = await response.json();
      if (!Array.isArray(geojson.features) || geojson.features.length !== 169) throw new Error('The complete 169-town boundary set was not returned');
      boundaries = geojson.features.map(feature => ({
        name: feature.properties.Town || feature.properties.TOWN_NAME,
        geometry: feature.geometry
      }));
      if (boundaries.some(b=>!b.name || !b.geometry || !['Polygon','MultiPolygon'].includes(b.geometry.type))) throw new Error('Unsupported town boundaries');
      drawMap();
      populateTownSelect();
      const mapped = new Set(boundaries.map(b=>townKey(b.name)));
      const unmatched = [...townGroups].filter(([key])=>!mapped.has(key));
      const missingRows = unmatched.reduce((sum,[,town])=>sum+town.schools.length,0);
      document.getElementById('coverage').textContent = missingRows ? missingRows + ' records have locations not matched to boundaries; they remain available in the town selector.' : 'All school locations in this dataset were matched to town boundaries.';
      if (selectedTown) selectTown(selectedTown);
      return;
    } catch (error) { console.warn('Boundary source unavailable:', error.message); }
  }
  document.getElementById('mapStatus').textContent = 'Town boundaries could not load. Check your connection and reload the page. You can still use the town selector to view school data.';
}

/* 5. DRAW THE MAP AS SVG. No map library or API key is required. */
function ringsOf(geometry) {
  return geometry.type === 'Polygon' ? geometry.coordinates : geometry.coordinates.flat();
}
function projectPoint(point) {
  const radians = Math.PI / 180;
  return [point[0]*radians, -Math.log(Math.tan(Math.PI/4 + point[1]*radians/2))];
}
function drawMap() {
  const shapeGroup = document.getElementById('townShapes');
  shapeGroup.replaceChildren();
  let minX=Infinity, maxX=-Infinity, minY=Infinity, maxY=-Infinity;
  for (let town of boundaries) for (let ring of ringsOf(town.geometry)) for (let point of ring) {
    const [x,y] = projectPoint(point);
    minX=Math.min(minX,x); maxX=Math.max(maxX,x); minY=Math.min(minY,y); maxY=Math.max(maxY,y);
  }
  const scale = Math.min(820/(maxX-minX), 510/(maxY-minY));
  const left = (860-(maxX-minX)*scale)/2;
  const top = (550-(maxY-minY)*scale)/2;
  for (let feature of boundaries) {
    const key = townKey(feature.name);
    const town = townGroups.get(key);
    const path = document.createElementNS(svgNS,'path');
    let shape = '';
    for (let ring of ringsOf(feature.geometry)) {
      shape += ring.map((point,i)=>{
        const [x,y]=projectPoint(point);
        return (i===0?'M':'L') + (left+(x-minX)*scale).toFixed(2)+','+(top+(y-minY)*scale).toFixed(2);
      }).join(' ')+' Z ';
    }
    path.setAttribute('d',shape);
    path.setAttribute('fill-rule','evenodd');
    path.setAttribute('fill',townColor(town));
    path.setAttribute('class','town');
    path.setAttribute('tabindex','0');
    path.setAttribute('role','button');
    path.setAttribute('aria-pressed','false');
    path.dataset.town=key;
    const description=feature.name+': '+(!town?'no schools listed':town.average==null?'no eligible comparison':signed(town.average)+' points beyond expected; '+town.included.length+' eligible schools');
    path.setAttribute('aria-label',description);
    const title=document.createElementNS(svgNS,'title'); title.textContent=description; path.append(title);
    path.addEventListener('click',()=>selectTown(key));
    path.addEventListener('keydown',event=>{if(event.key==='Enter'||event.key===' '){event.preventDefault();selectTown(key);}});
    path.addEventListener('pointerenter',()=>document.getElementById('hoverNote').textContent=description);
    path.addEventListener('focus',()=>document.getElementById('hoverNote').textContent=description);
    shapeGroup.append(path);
  }
}

/* 6. THE TOWN SELECTOR ALSO WORKS IF THE BOUNDARY SERVICE IS UNAVAILABLE. */
function populateTownSelect() {
  const all = new Map(boundaries.map(b=>[townKey(b.name),b.name]));
  for (let [key,town] of townGroups) if(!all.has(key)) all.set(key,town.name);
  const query = document.getElementById('search').value.trim().toLowerCase();
  townSelect.replaceChildren(new Option('Choose a town…',''));
  for (let [key,name] of [...all].sort((a,b)=>a[1].localeCompare(b[1]))) {
    const town=townGroups.get(key);
    const text=name+' '+(town?town.schools.map(s=>s.school+' '+s.town).join(' '):'');
    if(query&&!text.toLowerCase().includes(query))continue;
    townSelect.append(new Option(name+(town?' ('+town.schools.length+' schools)':' (no listed schools)'),key));
  }
  townSelect.value=selectedTown;
}

function selectTown(key) {
  selectedTown=key;
  const town=townGroups.get(key);
  const feature=boundaries.find(b=>townKey(b.name)===key);
  const name=town?town.name:feature?feature.name:'Choose a town';
  const title=document.getElementById('townTitle'); title.textContent=name;
  const summary=document.getElementById('selectedSummary');
  summary.textContent=!town?'No schools are listed for this town in the supplied dataset.':town.average==null?
    town.schools.length+' schools listed; none qualify for the mapped comparison.':
    signed(town.average)+' points beyond expected · '+town.included.length+' of '+town.schools.length+' listed schools included.';
  document.getElementById('schoolList').replaceChildren();
  if(town) {
    const sorted=[...town.schools].sort((a,b)=>(b.included-a.included)||((b.difference??-Infinity)-(a.difference??-Infinity))||a.school.localeCompare(b.school));
    for(let school of sorted)drawSchool(school);
  }
  document.querySelectorAll('.town').forEach(path=>{
    const selected=path.dataset.town===key;
    path.classList.toggle('selected',selected);path.setAttribute('aria-pressed',String(selected));
  });
  townSelect.value=key;
}

function drawSchool(school) {
  const card=document.createElement('article');card.className='school-card';
  const heading=document.createElement('h3');heading.textContent=school.school||'(School name missing)';card.append(heading);
  const badge=document.createElement('p');badge.className='badge';
  badge.textContent=school.included?signed(school.difference)+' points beyond expected':'Not included in town color';
  badge.style.color=school.included?(school.difference>=0?'#0b48b8':'#bc5147'):'#555555';card.append(badge);
  const scores=document.createElement('p');scores.className='small';
  scores.textContent='PSAT 10: '+(school.p10??'—')+' · SAT: '+(school.sat??'—')+' · Actual gain: '+(school.gain==null?'—':signed(school.gain))+' · Predicted gain: '+signed(school.expected);
  card.append(scores);
  const context=document.createElement('p');context.className='small';
  context.textContent=(school.type||'Type unavailable')+' · '+(school.lowinc==null?'—':Math.round(school.lowinc*10)/10)+'% low-income · '+(school.testers??'—')+' SAT testers'+(school.town!==school.municipality?' · Source location: '+school.town:'');card.append(context);
  if(!school.included){const reason=document.createElement('p');reason.className='small';reason.textContent=school.reason;card.append(reason);}
  document.getElementById('schoolList').append(card);
}

/* 7. KEY TRENDS: groups of schools (setting and need level), not single schools. */
function setTrend(n, number, text) {
  document.getElementById('trend'+n+'Number').textContent = number;
  document.getElementById('trend'+n+'Text').textContent = text;
}
// percent of a group of schools that grew more than predicted
function beatRate(group) {
  return group.length ? Math.round(100 * group.filter(s => s.difference > 0).length / group.length) : 0;
}
function showTrends() {
  const all = rankedSchools;
  const setting = s => String(s.setting || '').toLowerCase();
  const need = s => String(s.need || '').toLowerCase();
  const middle = all.filter(s => need(s).indexOf('moderate') > -1 && (setting(s).indexOf('small city') > -1 || setting(s).indexOf('rural') > -1));
  if (middle.length) setTrend(1, beatRate(middle) + '%',
    'of moderate-need schools in small cities and rural towns grew more than predicted, which is below the statewide rate of ' + beatRate(all) + '%.');
  // county with the lowest and highest share of schools that grew more than predicted (counties with 8+ schools)
  const counties = {};
  for (let s of all) { if (s.county) (counties[s.county] = counties[s.county] || []).push(s); }
  let low = null, high = null;
  for (let name in counties) {
    if (counties[name].length < 8) continue;
    const r = beatRate(counties[name]);
    if (low === null || r < low.rate) low = { name: name, rate: r, count: counties[name].length };
    if (high === null || r > high.rate) high = { name: name, rate: r, count: counties[name].length };
  }
  if (high) setTrend(2, high.rate + '%',
    'of ' + high.name + ' County’s ' + high.count + ' schools grew more than predicted, the highest of any county. ' + low.name + ' County was lowest at ' + low.rate + '%.');
  let towns = 0, mixed = 0;
  for (let town of townGroups.values()) {
    if (town.included.length < 2) continue;
    towns++;
    if (town.included.some(s => s.difference > 0) && town.included.some(s => s.difference < 0)) mixed++;
  }
  if (towns) setTrend(3, mixed + ' of ' + towns,
    'towns with more than one high school have one school above its prediction and another below. Compare schools, not towns.');
}

/* 8. START WITH LIVE DATABASE RECORDS; FETCH THE TOWN GEOMETRY SEPARATELY. */
function startMap() {
  try {
    if(dataError)throw new Error(dataError);
    calculatePredictions();
    statusText.textContent='Loaded '+schools.length+' database records.';
  }catch(error){statusText.textContent=error.message;console.error(error);}
  buildTownGroups();
  showTrends();
  populateTownSelect();
  loadBoundaries();
}
townSelect.addEventListener('change',()=>{if(townSelect.value)selectTown(townSelect.value);});
document.getElementById('search').addEventListener('input',populateTownSelect);
document.getElementById('reload').addEventListener('click',()=>window.location.reload());
startMap();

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
