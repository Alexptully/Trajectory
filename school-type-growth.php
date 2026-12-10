<?php
// Live school rows for the Figure 1 growth-window extension. Schema inspection and SELECT only.
// Upload this single file to your PHP-enabled website; the same file serves the feed.
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');
if (isset($_GET['format']) && $_GET['format'] === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        echo json_encode(['error'=>'Use a GET request.']);
        exit;
    }
$rows = [];
$feedError = null;
$tableUsed = 'ct_sat_psat_high_schools';
$stage = 'connection';
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysql = mysqli_init();
    $mysql->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
    $mysql->real_connect('webdev.iyaserver.com', 'aptully_guest', getenv('TRAJECTORY_DB_PASSWORD') ?: 'ThisIsThePassword', 'aptully_Trajectory');
    $mysql->set_charset('utf8mb4');
    $quote = function($name) { return '`' . str_replace('`', '``', $name) . '`'; };
    $normalize = function($name) { return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $name)); };
    $stage = 'table';
    // The member's page uses lowercase; the repository simulator used uppercase.
    // Resolve the exact stored spelling because table names may be case-sensitive.
    $names = [];
    $tableResult = $mysql->query('SHOW TABLES');
    while ($tableRow = $tableResult->fetch_row()) $names[] = $tableRow[0];
    if (!in_array($tableUsed, $names, true)) {
        $matches = array_values(array_filter($names, function($name) use ($tableUsed) { return strcasecmp($name, $tableUsed) === 0; }));
        if (count($matches) !== 1) throw new RuntimeException('Main table could not be resolved.');
        $tableUsed = $matches[0];
    }
    $stage = 'columns';
    $available = [];
    $columnResult = $mysql->query('SHOW COLUMNS FROM ' . $quote($tableUsed));
    while ($column = $columnResult->fetch_assoc()) $available[$normalize($column['Field'])] = $column['Field'];
    // Accept the main CSV headers or the short names used in the member's DATA.
    $choices = [
        'school'=>['school','schoolname','name'],
        'sat'=>['sattotalmean','sattotal','sat'],
        'p10'=>['psat10totalmean','psat10total','p10'],
        'p11'=>['psat11totalmean','psat11total','p11'],
        'type'=>['schooltypegroup','schooltype','type'],
        'lowinc'=>['lowincomefreereducedmeals','percentlowincome','lowincome','lowinc'],
        'town'=>['town'],
        'testers'=>['sattesters','testers'],
        'need'=>['needlevelband','needlevel','need'],
        'p10erw'=>['psat10erwmean'],
        'p10math'=>['psat10mathmean'],
        'saterw'=>['saterwmean'],
        'satmath'=>['satmathmean']
    ];
    $selected = [];
    $resolved = [];
    foreach ($choices as $alias=>$keys) {
        $source = null;
        foreach ($keys as $key) if (isset($available[$key])) { $source = $available[$key]; break; }
        if ($source === null && in_array($alias, ['school','sat','p10','p11'], true)) throw new RuntimeException('Required school/SAT column not found.');
        $resolved[$alias] = $source;
        $selected[] = ($source === null ? 'NULL' : $quote($source)) . ' AS ' . $quote($alias);
    }
    $stage = 'query';
    $sql = 'SELECT ' . implode(', ', $selected) . ' FROM ' . $quote($tableUsed)
         . ' ORDER BY ' . $quote($resolved['school']) . ' ASC';
    $result = $mysql->query($sql);
    while ($row = $result->fetch_assoc()) {
        foreach (['school','town','need','type'] as $key) $row[$key] = trim((string)($row[$key] ?? ''));
        $incomeHadPercent = strpos((string)($row['lowinc'] ?? ''), '%') !== false;
        foreach (['sat','testers','p10','p11','lowinc','p10erw','p10math','saterw','satmath'] as $key) {
            $value = $row[$key] === null ? '' : str_replace([',','%'], '', trim((string)$row[$key]));
            $row[$key] = $value !== '' && is_numeric($value) ? (float)$value : null;
        }
        foreach (['sat','p10','p11'] as $scoreKey) if ($row[$scoreKey] !== null && $row[$scoreKey] <= 0) $row[$scoreKey] = null;
        if ($row['lowinc'] !== null && !$incomeHadPercent && $resolved['lowinc'] !== null && $normalize($resolved['lowinc']) !== 'lowinc' && $row['lowinc'] >= 0 && $row['lowinc'] <= 1) $row['lowinc'] *= 100;
        foreach (['Traditional','Magnet','Charter','Technical','Endowed'] as $type) {
            if (stripos($row['type'], $type) !== false) { $row['type'] = $type; break; }
        }
        if ($row['type'] === '') $row['type'] = 'Other';
        $needLabel = 'No data';
        foreach (['Lower','Moderate','High'] as $need) if (stripos($row['need'], $need) === 0) $needLabel = $need;
        $row['need'] = $needLabel;
        $row['gain'] = $row['sat'] !== null && $row['p10'] !== null ? $row['sat'] - $row['p10'] : null;
        $rows[] = $row;
    }
    $result->free();
    $mysql->close();
} catch (Throwable $error) {
    error_log('Trajectory bar graph [' . $stage . ']: ' . $error->getMessage());
    http_response_code(503);
    $messages = [
        'connection'=>'The database login failed. Check the database settings at the top of this PHP file.',
        'table'=>'The main school table was not found. Check its name in the database.',
        'columns'=>'A required school, SAT, PSAT 10, or PSAT 11 total column was not recognized in the main table.',
        'query'=>'The main-table SELECT query failed. Check the PHP server error log.'
    ];
    $feedError = $messages[$stage] ?? 'The database query failed.';
}

    $flags = JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE;
    echo json_encode($feedError === null ? $rows : ['error'=>$feedError], $flags);
    exit;
}
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Trajectory | Growth by School Type</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=10">
<style>
:root{--page:white;--surface:white;--ink:#0b0b0b;--ink-2:#52514e;--muted:#898781;--grid:#e1e0d9;--axis:#c3c2b7;--border:rgba(11,11,11,.1);--need-lower:#2a78d6;--need-moderate:#eb6834;--need-high:#1baf7a;--need-none:#b5b3ab;--pos:#0b48b8;--wash:#f0efec;--tip-bg:#0b0b0b;--tip-ink:#f0efec}*{box-sizing:border-box}body{margin:0;background:white;color:var(--ink);font:16px/1.55 "Inter",Arial,sans-serif}.window-label{font-size:15px;font-weight:600;margin:0 0 9px}h2{font-size:15px;margin:0 0 9px}.seg{display:inline-flex;border:1px solid var(--border);border-radius:4px;overflow:hidden}.seg button{font:inherit;font-size:14px;padding:10px 14px;border:0;background:transparent;color:var(--ink-2);cursor:pointer}.seg button+button{border-left:1px solid var(--border)}.seg button[aria-pressed="true"]{background:var(--pos);color:white;font-weight:600}button:disabled{opacity:.5;cursor:wait}.sub{font-size:14px;color:var(--ink-2);margin:20px 0 8px}.meta{font-size:13px;color:var(--muted);margin:8px 0 14px}.controls{display:flex;flex-wrap:wrap;gap:8px;margin:14px 0 18px}.chip{display:inline-flex;align-items:center;gap:7px;font:inherit;font-size:12px;border:1px solid var(--border);border-radius:20px;background:transparent;color:var(--ink);padding:5px 10px;cursor:pointer}.chip:hover{background:var(--wash)}.chip[aria-pressed="false"]{color:var(--muted)}.chip[aria-pressed="false"] .sw{opacity:.25}.count{color:var(--muted)}.sw{width:9px;height:9px;border-radius:50%;display:inline-block}#swarm{width:100%;position:relative}#swarm svg{display:block;width:100%;height:auto;overflow:visible}.axis-label{font-size:11px;fill:var(--muted);font-variant-numeric:tabular-nums}.band-title{font-size:14px;font-weight:650;fill:var(--ink)}.band-meta{font-size:12px;fill:var(--ink-2)}.halo{paint-order:stroke;stroke:var(--surface);stroke-width:5px;stroke-linejoin:round}.dot{stroke:var(--surface);stroke-width:1.5}.growth-dot{transform-box:view-box;transform-origin:0 0;transition:transform 650ms cubic-bezier(.22,.65,.3,1),opacity 300ms;cursor:help}.growth-dot:focus{stroke:var(--ink);stroke-width:2.5}.seg button:focus-visible,.chip:focus-visible,.growth-dot:focus-visible{outline:3px solid var(--pos);outline-offset:3px}.fig-note{font-size:12px;color:var(--muted);margin:13px 0 0}.takeaway{font-size:12px;color:var(--ink-2);border-top:1px solid var(--grid);padding-top:14px;margin-top:14px}.source{font-size:11px;color:var(--muted);margin:14px 0 0}#tip{position:fixed;z-index:10;pointer-events:none;opacity:0;max-width:285px;background:var(--tip-bg);color:var(--tip-ink);font-size:12px;line-height:1.6;padding:10px 13px;border-radius:8px}#growthError{background:#fff0f0;border:1px solid #e1aaaa;color:#8e2727;border-radius:8px;padding:12px}.preview-note{font-size:12px;color:var(--muted);margin:0 0 16px}@media(prefers-reduced-motion:reduce){.growth-dot{transition:none!important}}@media(max-width:600px){main{padding:25px 12px}.card{padding:16px}.seg{display:flex;flex-direction:column}.seg button+button{border-left:0;border-top:1px solid var(--border)}}
.growth-insights{margin-top:23px;padding:20px;border:1px solid var(--border);border-radius:10px;background:#f4f6f8}.growth-insights h2{font-size:18px;margin:0 0 8px}.insights-context,.insights-caution{font-size:12px;color:var(--ink-2);margin:0 0 12px}#growthTakeaways{margin:0;padding-left:19px;font-size:14px;color:var(--ink-2)}#growthTakeaways li{padding-left:3px;margin:0 0 13px}#growthTakeaways li:last-child{margin-bottom:0}#growthTakeaways strong{color:var(--ink);font-weight:650}.insights-caution{border-top:1px solid var(--grid);padding-top:12px;margin:15px 0 0}@media(max-width:600px){.growth-insights{padding:16px}#growthTakeaways{font-size:13px}}.data-unit{font-size:14px;color:var(--ink-2);padding:12px 14px;margin:0 0 20px;border-left:3px solid var(--pos);background:#edf3fb}.need-definitions{margin:12px 0 18px;font-size:12px;color:var(--ink-2);padding:12px 14px;background:#f4f5f5;border-radius:8px}.need-definitions summary{font-size:13px;font-weight:650;color:var(--ink);cursor:pointer}.need-definitions p{margin:10px 0}.need-table{width:100%;border-collapse:collapse;text-align:left;margin-top:10px;font-size:12px}.need-table caption{text-align:left;font-size:11px;color:var(--muted);margin-bottom:5px}.need-table th,.need-table td{padding:7px 9px;border-bottom:1px solid var(--grid);vertical-align:top}.need-table thead th{font-weight:650;color:var(--ink)}.need-table tbody th{font-weight:550}.definition-note{font-size:11px}.meaning-panel{margin-top:22px;padding:17px 18px;background:#edf3fb;border-left:3px solid var(--pos);border-radius:0 8px 8px 0}.meaning-panel h2,.student-panel h2{font-size:18px;margin:0 0 9px}.meaning-panel p{font-size:14px;line-height:1.7;margin:0}.student-panel{margin-top:22px;padding:20px;border:1px solid var(--border);border-radius:10px}.student-panel ol{padding-left:20px;margin:0;font-size:14px;line-height:1.7;color:var(--ink-2)}.student-panel ol li{margin-bottom:14px;padding-left:3px}.student-panel ol li:last-child{margin-bottom:0}.student-panel strong{color:var(--ink)}.student-panel h3{font-size:14px;margin:22px 0 6px}.examples-context,.fit-note{font-size:12px;line-height:1.65;color:var(--ink-2);margin:0 0 12px}.fit-note{margin:12px 0 0}.school-examples{list-style:none;margin:0;padding:0}.school-examples li{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-top:1px solid var(--grid)}.school-examples strong{display:block;font-size:13px}.school-examples span{display:block;font-size:12px;color:var(--ink-2);margin-top:3px}.locate-school{font:inherit;font-size:12px;white-space:nowrap;padding:7px 10px;border:1px solid var(--pos);color:var(--pos);background:white;border-radius:6px;cursor:pointer}.locate-school:hover{background:#edf3fb}.locate-school:focus-visible,.need-definitions summary:focus-visible{outline:3px solid var(--pos);outline-offset:3px}@media(max-width:600px){.student-panel{padding:16px}.student-panel ol,.meaning-panel p{font-size:13px}.school-examples li{align-items:flex-start;flex-direction:column}.data-unit{font-size:13px}}.growth-insights{margin:0 0 24px 0}.peer-title{font-size:16px;margin:8px 0 6px}.need-table{font-size:13px}#growthError{margin:12px 0}#growthDescription{font-size:14px;line-height:1.6;color:#999999}
.trend{min-height:0;height:190px}
.about.wide{margin-top:24px}
.growth-insights.wide{margin-top:0}
</style></head><body>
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
    <h1>PSAT and SAT Growth by School Type</h1>
    <p>Compare how much each type of Connecticut high school grew between tests.</p>
  </div>
</div>

<div class="container data-main">

  <!-- WHAT THIS MEANS -->
    <details class="meaning">
      <summary><h2 id="meaningHeading">What this means</h2></summary>
      <p id="whatThisMeans"></p>
    </details>

  <!-- THE CHART -->
  <section class="panel" aria-label="Growth by school type">
    <p class="window-label">Pick the growth window</p>
    <div id="growthWindows" class="seg" role="group" aria-label="Pick the growth window">
<button type="button" data-window="p10-p11" aria-pressed="false">PSAT 10 → PSAT 11</button>
<button type="button" data-window="p11-sat" aria-pressed="false">PSAT 11 → SAT</button>
<button type="button" data-window="p10-sat" aria-pressed="true">PSAT 10 → SAT</button>
</div>
    <p id="growthError" role="alert" hidden></p>
    <p id="growthDescription" class="sub"></p>
    <div id="needChips" class="controls" role="group" aria-label="Dim or emphasize school financial-need levels"></div>
    <div id="swarm"></div>
      <!-- CHART FACTS: source, years, sample size and method, right under the chart -->
      <div class="chart-facts">
        <div class="fact"><p class="fact-label">Sources</p><p><a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202018.pdf" target="_blank">2018</a>, <a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202019.pdf" target="_blank">2019</a> and <a href="https://edsight.ct.gov/relatedreports/ADA-Archive/SAT,%20AP,%20PSAT%20Score%20Summary%20by%20High%20School%20Class%20of%202020.pdf" target="_blank">2020</a> SAT/PSAT school reports<br><a href="https://public-edsight.ct.gov/overview/profile-and-performance-reports" target="_blank">EdSight school reports</a> (low-income %)</p></div>
        <div class="fact"><p class="fact-label">Sample size</p><p><span id="factCount">&ndash;</span> schools in the database. A school is left out of a window if one of its scores is missing.</p></div>
        <div class="fact fact-last"><p class="fact-label">How it&rsquo;s calculated</p><p>Each dot is one school: its later average score minus its earlier one, for the window you pick. Row markers are each type&rsquo;s median.</p></div>
        <div class="clear"></div>
      </div>
  </section>

    <!-- SUMMARY TABLE: read from the growth_by_school_type view -->
<?php
	include("summary-view.php");
	$typerows = getsummary("growth_by_school_type");
?>
    <div class="panel" id="summary">
    <h2>By the numbers: growth by school type</h2>
<?php
	if(count($typerows) == 0) {
?>
    <p class="summary-takeaway">This summary table will appear here once <b>trajectory_views.sql</b> has been run in phpMyAdmin.</p>
<?php
	} else {
?>
    <p class="summary-takeaway"><b><?= $typerows[0]["SchoolType"] ?></b> schools grew the most, an average of <b><?= withsign($typerows[0]["AvgGrowth10"]) ?></b> points from PSAT 10 to SAT. The chart above shows medians; this table shows averages and lists the smaller school types on their own.</p>
    <table class="summary-grid">
    	<tr>
    		<th class="summary-left">School type</th>
    		<th>Schools</th>
    		<th>SAT testers</th>
    		<th>Avg PSAT 10</th>
    		<th>Avg SAT</th>
    		<th class="summary-left">Avg growth PSAT 10 &rarr; SAT</th>
    		<th>Avg growth PSAT 11 &rarr; SAT</th>
    		<th>Best school growth</th>
    	</tr>
<?php
		$rownumber = 0;
		foreach($typerows as $currentrow) { // OPEN/active php loop
?>
    	<tr<?php if($rownumber == 0) { echo ' class="summary-top"'; } ?>>
    		<td class="summary-left summary-group"><?= $currentrow["SchoolType"] ?></td>
    		<td><?= $currentrow["Schools"] ?></td>
    		<td><?= number_format($currentrow["SATTesters"]) ?></td>
    		<td><?= intval($currentrow["AvgPSAT10"]) ?></td>
    		<td><?= intval($currentrow["AvgSAT"]) ?></td>
    		<td class="summary-growth"><span class="summary-bar" style="width: <?= max(0, intval($currentrow["AvgGrowth10"])) ?>px"></span><?= withsign($currentrow["AvgGrowth10"]) ?></td>
    		<td><?= withsign($currentrow["AvgGrowth11"]) ?></td>
    		<td><?= withsign($currentrow["BestGrowth10"]) ?></td>
    	</tr>
<?php
			$rownumber++;
		} // end php loop
?>
    </table>
    <p class="summary-note">Groups with only one to three schools (alternative, early/middle college, endowed academy) can swing a lot from a single school. Growth averages only use schools that have both scores.</p>
<?php
	} // end of rows check
?>
    </div>

  <!-- KEY TRENDS (filled in from the live data by showTrends) -->
  <div class="trend"><p class="trend-number" id="trend1Number">&ndash;</p><p class="trend-text" id="trend1Text">Loading&hellip;</p></div>
  <div class="trend"><p class="trend-number" id="trend2Number">&ndash;</p><p class="trend-text" id="trend2Text"></p></div>
  <div class="trend last"><p class="trend-number" id="trend3Number">&ndash;</p><p class="trend-text" id="trend3Text"></p></div>
  <div class="clear"></div>

    <aside class="growth-insights wide" aria-labelledby="insightsHeading">
      <h2 id="insightsHeading">Trends &amp; takeaways</h2>
      <ul id="growthTakeaways"></ul>
    </aside>

  <!-- NEXT STEPS -->
  <div>
    <h2 id="actionsHeading">What school administrators should do next</h2>
    <ol id="studentActions" class="steps"></ol>
    <h3 class="peer-title">High-growth peer schools to investigate</h3>
    <ul id="schoolExamples" class="school-examples"></ul>
  </div>


    <details class="about wide">
      <summary>How we calculated this, step by step</summary>
      <ol class="method-steps">
        <li>Pick a window: PSAT 10 to PSAT 11, PSAT 11 to SAT, or PSAT 10 to SAT.</li>
        <li>For each school, change = later average score &minus; earlier average score.</li>
        <li>Schools are grouped by type (traditional, magnet, technical, charter and so on). The row marker is the median change for that type.</li>
        <li>The dashed line is the median change of all schools.</li>
        <li>Dot colors show financial need, from each school&rsquo;s % of low-income students (see below).</li>
      </ol>
    </details>

    <details class="about wide">
      <summary>What financial need means</summary>
      <p>These are <strong>school-level categories</strong> based on the percentage of students recorded as low-income in the dataset’s <em>% low-income (free/reduced meals)</em> field.</p>
      <table class="need-table"><caption>Project-defined cutoffs confirmed by the group</caption><thead><tr><th scope="col">Financial-need category</th><th scope="col">Share of students classified as low-income</th></tr></thead><tbody>
<tr><th scope="row">Lower need</th><td>Under 30%</td></tr>
<tr><th scope="row">Moderate need</th><td>30% to under 60%</td></tr>
<tr><th scope="row">High need</th><td>60% or more</td></tr>
<tr><th scope="row">No need data</th><td>Low-income information or a need classification is unavailable</td></tr>
</tbody></table>
      <p>These school-population categories help administrators choose peer schools with a comparable financial-need context.</p>
    </details>

    <details class="about wide">
      <summary>School averages, not individual results</summary>
      <p>One dot is one school’s later average total score minus its earlier average total score. The row markers and dashed overall line are medians of those school-level changes, not individual student results.</p>
    </details>

  <p id="growthSource" class="source"></p>
</div>

  <!-- BOTTOM BANNER -->
  <div id="banner">
    <div class="container">
      <h2>Learn more about what the data actually means</h2>
      <a href="findings.php" class="button-white">Read the findings</a>
      <div class="clear"></div>
    </div>
  </div>
<div id="tip" role="tooltip"></div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>const GrowthWindows = (() => {
  const WINDOWS = [
    {key:'p10-p11', from:'p10', to:'p11', label:'PSAT 10 → PSAT 11', fromLabel:'PSAT 10', toLabel:'PSAT 11'},
    {key:'p11-sat', from:'p11', to:'sat', label:'PSAT 11 → SAT', fromLabel:'PSAT 11', toLabel:'SAT'},
    {key:'p10-sat', from:'p10', to:'sat', label:'PSAT 10 → SAT', fromLabel:'PSAT 10', toLabel:'SAT'}
  ];
  const TYPES = ['Traditional','Magnet','Charter','Technical','Other'];
  const group = row => TYPES.includes(row.type) ? row.type : 'Other';
  const validScore = value => typeof value === 'number' && Number.isFinite(value) && value > 0;
  const median = values => {
    if(!values.length)return null;
    const sorted=[...values].sort((a,b)=>a-b), middle=sorted.length>>1;
    return sorted.length%2?sorted[middle]:(sorted[middle-1]+sorted[middle])/2;
  };
  function rowsFor(data,key){
    const window=WINDOWS.find(w=>w.key===key);
    if(!window)throw new Error('Unknown growth window');
    return data.filter(row=>validScore(row[window.from])&&validScore(row[window.to]))
      .map(row=>({...row,windowGain:row[window.to]-row[window.from]}));
  }
  function domainFor(data){
    const gains=WINDOWS.flatMap(w=>rowsFor(data,w.key).map(row=>row.windowGain));
    return {min:Math.min(-50,Math.floor(Math.min(0,...gains)/50)*50),max:Math.max(50,Math.ceil(Math.max(0,...gains)/50)*50)};
  }
  function summary(rows){
    const overall=median(rows.map(row=>row.windowGain));
    const technical=rows.filter(row=>row.type==='Technical');
    const high=rows.filter(row=>row.need==='High');
    return {count:rows.length,median:overall,technicalMedian:median(technical.map(row=>row.windowGain)),highCount:high.length,highAbove:overall===null?0:high.filter(row=>row.windowGain>overall).length};
  }
  function insights(data,key){
    const window=WINDOWS.find(w=>w.key===key);
    const rows=rowsFor(data,key), stats=summary(rows);
    const types=TYPES.map(type=>{
      const members=rows.filter(row=>group(row)===type);
      return {type,count:members.length,median:median(members.map(row=>row.windowGain))};
    }).filter(type=>type.count>0);
    const highest=types.length?Math.max(...types.map(type=>type.median)):null;
    const lowest=types.length?Math.min(...types.map(type=>type.median)):null;
    // Compare timing on exactly the same schools in both shorter intervals.
    const matched=data.filter(row=>['p10','p11','sat'].every(field=>validScore(row[field])));
    const early=median(matched.map(row=>row.p11-row.p10));
    const late=median(matched.map(row=>row.sat-row.p11));
    return {window,...stats,types,
      highestTypes:types.filter(type=>type.median===highest),
      lowestTypes:types.filter(type=>type.median===lowest),
      typeGap:types.length?highest-lowest:null,
      positive:rows.filter(row=>row.windowGain>0).length,
      negative:rows.filter(row=>row.windowGain<0).length,
      unchanged:rows.filter(row=>row.windowGain===0).length,
      min:rows.length?Math.min(...rows.map(row=>row.windowGain)):null,
      max:rows.length?Math.max(...rows.map(row=>row.windowGain)):null,
      timing:{count:matched.length,early,late}
    };
  }
  function pack(rows,scale,radius){
    if(!rows.length)return {points:[],half:radius+3};
    const med=median(rows.map(row=>row.windowGain));
    const ordered=[...rows].sort((a,b)=>Math.abs(a.windowGain-med)-Math.abs(b.windowGain-med)||String(a.school).localeCompare(String(b.school))||a.id-b.id);
    const points=[],distance=2*radius+1.5;
    for(const row of ordered){
      const x=scale(row.windowGain),blocks=[];
      for(const p of points){
        const dx=Math.abs(p.x-x);
        if(dx<distance){const half=Math.sqrt(distance*distance-dx*dx);blocks.push([p.y-half,p.y+half]);}
      }
      const candidates=[0];blocks.forEach(([lo,hi])=>candidates.push(lo,hi));
      candidates.sort((a,b)=>Math.abs(a)-Math.abs(b));
      const y=candidates.find(candidate=>blocks.every(([lo,hi])=>candidate<=lo+1e-6||candidate>=hi-1e-6))??0;
      points.push({x,y,row});
    }
    return {points,half:Math.max(...points.map(point=>Math.abs(point.y)))+radius+3};
  }
  // Reserve the maximum band height across all three windows. Rows and the
  // common x-axis stay in place while each school's dot changes position.
  function layout(data,width){
    const W=Math.max(280,width),left=28,right=32,radius=W<520?3.5:4.5;
    const domain=domainFor(data),scale=value=>left+(value-domain.min)/(domain.max-domain.min)*(W-left-right);
    const windows=WINDOWS.map(w=>({window:w,rows:rowsFor(data,w.key),groups:{}}));
    let y=46;
    const bands=TYPES.map(type=>{
      let half=12;
      windows.forEach(w=>{const rows=w.rows.filter(row=>group(row)===type);w.groups[type]={...pack(rows,scale,radius),rows,median:median(rows.map(row=>row.windowGain))};half=Math.max(half,w.groups[type].half);});
      const band={type,titleY:y+14,center:y+30+half,half};
      y=band.center+half+24;
      return band;
    });
    return {width:W,height:y,domain,scale,radius,bands,windows};
  }
  return {WINDOWS,TYPES,group,validScore,median,rowsFor,domainFor,summary,insights,layout};
})();
if(typeof module!=='undefined'&&module.exports)module.exports=GrowthWindows;

// KEY TRENDS: math by school type, when growth happens, and the junior-year slowdown at magnet schools.
function setTrend(n,number,text){
  document.getElementById('trend'+n+'Number').textContent=number;
  document.getElementById('trend'+n+'Text').textContent=text;
}
function showTrends(DATA){
  if(!DATA.length)return;
  const med=GrowthWindows.median;
  const fmt=v=>v===null?'—':(v>0?'+':'')+Math.round(v*10)/10;
  // median gain from PSAT 10 to SAT for one section (math or reading) and one school type
  const section=(type,from,to)=>med(DATA.filter(r=>r.type===type&&r[from]>0&&r[to]>0).map(r=>r[to]-r[from]));
  setTrend(1,fmt(section('Traditional','p10math','satmath'))+' vs '+fmt(section('Technical','p10math','satmath')),
    'math points from PSAT 10 to SAT at a typical traditional school vs. a technical school (magnet: '+fmt(section('Magnet','p10math','satmath'))+'). Reading gains are closer together.');
  const three=type=>DATA.filter(r=>(!type||r.type===type)&&r.p10>0&&r.p11>0&&r.sat>0);
  const early=rows=>med(rows.map(r=>r.p11-r.p10)), late=rows=>med(rows.map(r=>r.sat-r.p11));
  const all=three(null), magnet=three('Magnet'), trad=three('Traditional');
  setTrend(2,fmt(early(all))+' then '+fmt(late(all)),
    'points a typical school gains in 10th grade (PSAT 10 to PSAT 11), then in 11th grade (to the SAT). 10th grade matters as much as 11th.');
  setTrend(3,fmt(early(magnet))+' then '+fmt(late(magnet)),
    'points a typical magnet school gains in 10th, then 11th grade. Magnet schools slow down in 11th grade; traditional schools keep pace ('+fmt(early(trad))+' then '+fmt(late(trad))+').');
}

function initialiseGrowthPage(DATA){

const NEEDS=[{key:'Lower',label:'Lower need',v:'--need-lower'},{key:'Moderate',label:'Moderate need',v:'--need-moderate'},{key:'High',label:'High need',v:'--need-high'},{key:'No data',label:'No need data',v:'--need-none'}];
const needVar=need=>(NEEDS.find(n=>n.key===need)||NEEDS[3]).v;
const esc=value=>String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const nameOf=row=>row.school||'School not specified';
const signed=value=>value===null?'—':(value>0?'+':value<0?'−':'')+Math.abs(value).toLocaleString('en-US',{maximumFractionDigits:1});
DATA.forEach((row,i)=>row.id=i+1);
const tip=document.getElementById('tip');
function hideTip(){tip.style.opacity=0;}
function showTip(html,x,y){
  tip.innerHTML=html;tip.style.opacity=1;
  const box=tip.getBoundingClientRect();
  tip.style.left=Math.max(10,Math.min(x+14,innerWidth-box.width-12))+'px';
  tip.style.top=Math.max(10,Math.min(y+14,innerHeight-box.height-12))+'px';
}
// Standalone growth-by-school-type chart with three selectable growth windows.
let activeGrowthWindow='p10-sat';
const activeNeeds=new Set(NEEDS.map(n=>n.key));
const swarmHost=document.getElementById('swarm');
const chips=document.getElementById('needChips');
const windowControls=document.getElementById('growthWindows');
const svgNS='http://www.w3.org/2000/svg';
let swarmSVG=null,gridLayer=null,medianLayer=null,labelLayer=null,dotLayer=null;
const dotNodes=new Map();
let currentGrowthRows=new Map();
const reduceMotion=()=>typeof matchMedia==='function'&&matchMedia('(prefers-reduced-motion: reduce)').matches;
function svgNode(tag,attributes,parent){
  const node=document.createElementNS(svgNS,tag);
  Object.entries(attributes||{}).forEach(([key,value])=>node.setAttribute(key,value));
  if(parent)parent.appendChild(node);
  return node;
}
function addText(parent,x,y,text,attributes={}){
  const node=svgNode('text',{x,y,...attributes},parent);node.textContent=text;return node;
}
function initSwarm(){
  swarmHost.replaceChildren();
  swarmSVG=svgNode('svg',{role:'group','aria-label':'Growth windows by school type'},swarmHost);
  gridLayer=svgNode('g',{},swarmSVG);
  medianLayer=svgNode('g',{},swarmSVG);
  labelLayer=svgNode('g',{},swarmSVG);
  dotLayer=svgNode('g',{},swarmSVG);
  DATA.forEach(row=>{
    const node=svgNode('circle',{cx:0,cy:0,r:4.5,class:'dot growth-dot','data-id':row.id,fill:`var(${needVar(row.need)})`,role:'img',tabindex:'-1'},dotLayer);
    node.style.opacity=0;node.style.pointerEvents='none';
    dotNodes.set(row.id,node);
  });
}
function updateNeedVisibility(){
  DATA.forEach(row=>{
    const node=dotNodes.get(row.id),valid=currentGrowthRows.has(row.id),visible=valid&&activeNeeds.has(row.need);
    node.style.opacity=valid?(visible?1:.12):0;
    node.style.pointerEvents=visible?'auto':'none';
    node.setAttribute('tabindex',visible?'0':'-1');
    node.setAttribute('aria-hidden',visible?'false':'true');
  });
}
function growthTip(row){
  const window=GrowthWindows.WINDOWS.find(w=>w.key===activeGrowthWindow);
  return `<b>${esc(nameOf(row))}</b><br><span class="t-muted">${esc(row.town||'')} · ${esc(row.type)} · ${esc(row.need)} need</span><br>${window.fromLabel} school mean ${row[window.from]} → ${window.toLabel} school mean ${row[window.to]}<br><b>Change in school average (${esc(window.label)}): ${signed(row.windowGain)} points</b>`;
}
function renderStudentGuidance(key){
  const info=GrowthWindows.insights(DATA,key);
  const window=info.window;
  const meaning=document.getElementById('whatThisMeans');
  const actions=document.getElementById('studentActions');
  const examples=document.getElementById('schoolExamples');
  const number=value=>value.toLocaleString('en-US',{maximumFractionDigits:1});
  if(!info.count){
    meaning.textContent='There are no schools with both school-average scores for this window. Choose another window to compare the available school summaries.';
    actions.replaceChildren();examples.replaceChildren();
    return;
  }
  let pattern;
  if(info.typeGap>0){
    pattern=`Across ${info.count} schools, the median change in school-average total score is ${signed(info.median)} points. School-type medians differ by ${number(info.typeGap)} points in this window.`;
  }else{
    pattern=`Across ${info.count} schools, the median change in school-average total score is ${signed(info.median)} points in this window.`;
  }
  meaning.textContent=pattern+' Administrators can use these patterns to identify peer schools and audit when support is provided. The chart alone does not establish which practices caused the differences.';
  const nextSteps={
    'p10-p11':'Use PSAT 10 results to pick one skill to focus on, and add support before PSAT 11.',
    'p11-sat':'Use PSAT 11 results to pick one skill gap, and add SAT prep or tutoring before the SAT.',
    'p10-sat':'Pick one gap between PSAT 10 and the SAT, and add one support to close it.'
  };
  const prompts=[
    ['Find schools like yours',`Use the need buttons and school-type rows to find schools similar to yours that grew more during ${window.label}.`],
    ['Ask what they do',`Contact two or three schools from the list below. Ask what tutoring, test prep or practice they offered during ${window.label}, and who took part.`],
    ['Try one change and track it',nextSteps[key]+' Set a review date and track who takes part before expanding.']
  ];
  actions.replaceChildren(...prompts.map(([title,text],i)=>{
    const li=document.createElement('li'),num=document.createElement('span'),strong=document.createElement('b');
    num.className='step-number';num.textContent=i+1;
    strong.textContent=title+'.';li.append(num,strong,document.createTextNode(text));return li;
  }));
  const candidates=GrowthWindows.rowsFor(DATA,key)
    .filter(row=>activeNeeds.has(row.need)&&row.windowGain>info.median)
    .sort((a,b)=>b.windowGain-a.windowGain||a.school.localeCompare(b.school)).slice(0,3);
  if(!candidates.length){
    const li=document.createElement('li');li.textContent='No schools above the overall median are currently undimmed. Turn on another need level or choose a different growth window to find examples.';
    examples.replaceChildren(li);return;
  }
  examples.replaceChildren(...candidates.map(row=>{
    const li=document.createElement('li'),name=document.createElement('strong'),description=document.createElement('span'),button=document.createElement('button');
    name.textContent=row.school;
    description.textContent=`${row.town?row.town+' · ':''}${row.type} · ${row.need} need · ${signed(row.windowGain)} points between school averages`;
    button.type='button';button.className='locate-school';button.textContent='Locate dot';
    button.setAttribute('aria-label','Locate '+row.school+' on the chart');
    button.addEventListener('click',()=>{
      const dot=dotNodes.get(row.id);if(!dot)return;
      dot.focus({preventScroll:true});
      dot.scrollIntoView({block:'center',behavior:reduceMotion()?'auto':'smooth'});
    });
    const words=document.createElement('div');words.append(name,description);li.append(words,button);return li;
  }));
}

function renderGrowthInsights(key){
  const info=GrowthWindows.insights(DATA,key);
  const host=document.getElementById('growthTakeaways');
  if(!info.count){
    host.innerHTML='<li>No schools have both scores for this window. Choose another window to see trends.</li>';
    return;
  }
  const number=value=>value.toLocaleString('en-US',{maximumFractionDigits:1});
  const typeNames=types=>types.map(type=>`${type.type} (${type.count} schools)`).join(', ');
  const items=[];
  const percent=number(info.positive/info.count*100);
  items.push(['Overall trend',`For ${info.window.label}, the median change is ${signed(info.median)} points across ${info.count} schools. ${info.positive} schools (${percent}%) show a positive change.`]);
  let typeText;
  if(info.types.length===1){
    const type=info.types[0];
    typeText=`Only ${type.type} schools have paired scores (${type.count} schools); their median change is ${signed(type.median)} points.`;
  }else if(info.typeGap===0){
    typeText=`All ${info.types.length} represented school types have the same median change: ${signed(info.types[0].median)} points. The number of schools differs by type.`;
  }else{
    typeText=`The highest school-type median is ${signed(info.highestTypes[0].median)} points for ${typeNames(info.highestTypes)}. The lowest is ${signed(info.lowestTypes[0].median)} for ${typeNames(info.lowestTypes)}, which is a ${number(info.typeGap)}-point gap between type medians.`;
  }
  items.push(['School-type differences',typeText]);
  const timing=info.timing;
  let timingText;
  if(!timing.count){
    timingText='No schools have all three scores, so the two shorter windows cannot be compared on a common set of schools.';
  }else if(key==='p10-p11'){
    timingText=`Among the same ${timing.count} schools with all three scores, the median change is ${signed(timing.early)} points in this window, compared with ${signed(timing.late)} from PSAT 11 to SAT.`;
  }else if(key==='p11-sat'){
    timingText=`Among the same ${timing.count} schools with all three scores, the median change is ${signed(timing.late)} points in this window, compared with ${signed(timing.early)} from PSAT 10 to PSAT 11.`;
  }else{
    timingText=`Among the same ${timing.count} schools with all three scores, median changes are ${signed(timing.early)} points from PSAT 10 to PSAT 11 and ${signed(timing.late)} from PSAT 11 to SAT.`;
  }
  items.push(['When changes occur',timingText]);
  items.push(['Variation within the pattern',`School changes range from ${signed(info.min)} to ${signed(info.max)} points. ${info.negative} schools show a negative change and ${info.unchanged} show no change, so the overall median does not describe every school.`]);
  host.replaceChildren(...items.map(([heading,text])=>{
    const li=document.createElement('li');
    const strong=document.createElement('strong');strong.textContent=heading+'. ';
    li.append(strong,document.createTextNode(text));return li;
  }));
}

function updateGrowthText(window,rows){
  const stats=GrowthWindows.summary(rows);
  document.getElementById('growthDescription').textContent=`${window.label} · Each dot shows the change between one school’s average total scores. Rows show school type; colors show school-level financial need.`;
  chips.innerHTML=NEEDS.map(n=>`<button type="button" class="chip" aria-pressed="${activeNeeds.has(n.key)}" data-need="${esc(n.key)}"><span class="sw" style="background:var(${n.v})"></span>${esc(n.label)} <span class="count">${rows.filter(row=>row.need===n.key).length}</span></button>`).join('');
  renderGrowthInsights(window.key);
  renderStudentGuidance(window.key);
}
function drawSwarm(animate=false){
  hideTip();
  if(!swarmSVG)initSwarm();
  const model=GrowthWindows.layout(DATA,swarmHost.clientWidth||900);
  const selected=model.windows.find(w=>w.window.key===activeGrowthWindow);
  currentGrowthRows=new Map(selected.rows.map(row=>[row.id,row]));
  swarmSVG.setAttribute('viewBox',`0 0 ${model.width} ${model.height}`);
  swarmSVG.setAttribute('height',model.height);
  swarmSVG.setAttribute('aria-label',`${selected.window.label}, ${selected.rows.length} schools, grouped by type`);
  gridLayer.replaceChildren();medianLayer.replaceChildren();labelLayer.replaceChildren();
  for(let value=model.domain.min;value<=model.domain.max;value+=50){
    svgNode('line',{x1:model.scale(value),x2:model.scale(value),y1:34,y2:model.height-12,stroke:value===0?'var(--axis)':'var(--grid)','stroke-width':value===0?1.5:1},gridLayer);
    addText(gridLayer,model.scale(value),27,value===0?'0':signed(value),{class:'axis-label','text-anchor':'middle'});
  }
  addText(gridLayer,28,11,model.width<520?'School-average change':'Change in school-average total score (points)',{class:'axis-label'});
  const overall=GrowthWindows.median(selected.rows.map(row=>row.windowGain));
  if(overall!==null){
    svgNode('line',{x1:model.scale(overall),x2:model.scale(overall),y1:35,y2:model.height-12,stroke:'var(--ink-2)','stroke-width':1.5,'stroke-dasharray':'4 4'},medianLayer);
    // Put the label below the ticks to avoid covering the shared axis title.
    addText(labelLayer,model.width-28,11,`${model.width<520?'Median':'Median school change'} ${signed(overall)}`,{class:'axis-label halo','text-anchor':'end'});
  }
  const animateDots=animate&&!reduceMotion();
  DATA.forEach(row=>{dotNodes.get(row.id).style.transition=animateDots?'':'none';});
  for(const band of model.bands){
    const group=selected.groups[band.type];
    addText(labelLayer,28,band.titleY,`${band.type} · ${group.rows.length} schools`,{class:'band-title halo',style:model.width<520?'font-size:11px':''});
    addText(labelLayer,model.width-28,band.titleY,group.median===null?'no paired scores':'median '+signed(group.median),{class:'band-meta halo','text-anchor':'end',style:model.width<520?'font-size:11px':''});
    if(group.median!==null)svgNode('line',{x1:model.scale(group.median),x2:model.scale(group.median),y1:band.center-band.half,y2:band.center+band.half,stroke:'var(--ink)','stroke-width':2},medianLayer);
    group.points.forEach(point=>{
      const node=dotNodes.get(point.row.id);
      node.setAttribute('r',model.radius);
      node.style.transform=`translate(${point.x}px, ${band.center+point.y}px)`;
      node.setAttribute('aria-label',`${point.row.school}: change in school-average scores, ${selected.window.label}, ${signed(point.row.windowGain)} points; ${selected.window.fromLabel} ${point.row[selected.window.from]}, ${selected.window.toLabel} ${point.row[selected.window.to]}`);
    });
  }
  updateNeedVisibility();
  updateGrowthText(selected.window,selected.rows);
  windowControls.querySelectorAll('button').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.window===activeGrowthWindow)));
  // Preserve circle nodes between updates, so their CSS transforms can animate.
  if(!animateDots)requestAnimationFrame(()=>dotNodes.forEach(node=>{node.style.transition='';}));
}
windowControls.addEventListener('click',event=>{
  const button=event.target.closest('button[data-window]');
  if(!button||button.dataset.window===activeGrowthWindow)return;
  activeGrowthWindow=button.dataset.window;
  drawSwarm(true);
});
chips.addEventListener('click',event=>{
  const button=event.target.closest('button[data-need]');if(!button)return;
  const need=button.dataset.need;
  activeNeeds.has(need)?activeNeeds.delete(need):activeNeeds.add(need);
  button.setAttribute('aria-pressed',String(activeNeeds.has(need)));
  updateNeedVisibility();hideTip();
  renderStudentGuidance(activeGrowthWindow);
});
swarmHost.addEventListener('pointermove',event=>{
  const dot=event.target.closest('circle[data-id]');
  if(!dot)return hideTip();
  const row=currentGrowthRows.get(Number(dot.dataset.id));
  if(row&&activeNeeds.has(row.need))showTip(growthTip(row),event.clientX,event.clientY);
});
swarmHost.addEventListener('pointerleave',hideTip);
swarmHost.addEventListener('pointerdown',event=>{
  const dot=event.target.closest('circle[data-id]');if(!dot)return;
  const row=currentGrowthRows.get(Number(dot.dataset.id));
  if(row&&activeNeeds.has(row.need))showTip(growthTip(row),event.clientX,event.clientY);
});
swarmHost.addEventListener('focusin',event=>{
  const dot=event.target.closest('circle[data-id]');if(!dot)return;
  const row=currentGrowthRows.get(Number(dot.dataset.id));
  if(row){const box=dot.getBoundingClientRect();showTip(growthTip(row),box.x+box.width/2,box.y);}
});
swarmHost.addEventListener('focusout',hideTip);
document.addEventListener('keydown',event=>{if(event.key==='Escape')hideTip();});

drawSwarm();
let resizeTimer;addEventListener('resize',()=>{clearTimeout(resizeTimer);resizeTimer=setTimeout(()=>drawSwarm(false),120);});
addEventListener('scroll',hideTip,{passive:true});
}


function growthLoadError(message){
  const error=document.getElementById('growthError');error.textContent=message;error.hidden=false;
  document.getElementById('growthSource').textContent='No database rows loaded.';
  document.querySelectorAll('#growthWindows button').forEach(button=>button.disabled=true);
}
function growthFeedLoaded(rows){
  if(!Array.isArray(rows)||!rows.length){growthLoadError(rows?.error||'The main table returned no school rows.');return;}
  initialiseGrowthPage(rows);
  showTrends(rows);
  document.getElementById('factCount').textContent=rows.length;
  document.getElementById('growthSource').textContent='Source: '+rows.length+' school records, loaded live from the Trajectory database.';
}
// Ask this same PHP file for the school rows as JSON (?format=json).
function loadGrowthFromDatabase(){
  $.ajax({url:'school-type-growth.php?format=json',type:'GET',dataType:'json',cache:false,timeout:20000})
    .done(growthFeedLoaded)
    .fail(xhr=>growthLoadError(xhr.responseJSON?.error||'Could not load the school data from the database.'));
}
loadGrowthFromDatabase();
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
</body></html>
