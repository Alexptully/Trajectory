/*
	Trajectory · SAT Simulator
	Runs after simulator.php has written two lists into the page:
		schools       one object per CT high school, straight from the database
		testertotals  totals from people who already took the simulator
*/

$(document).ready(function(){

	/* =========================================================
		1. THE 10 QUESTIONS
		difficulty: 1 easy, 2 medium, 3 hard (harder questions count for more)
	   ========================================================= */
	var questions = [
		{
			section: "erw", skill: "Words in context", difficulty: 1,
			passage: "Ms. Ortiz wanted her budget report to be completely ______: every number was listed next to its source, so anyone on the school board could check her math.",
			prompt: "Which choice completes the text with the most logical and precise word?",
			choices: ["opaque", "transparent", "brief", "hostile"],
			answer: 1,
			explain: "The colon sets up the evidence: every number has a source and anyone can check it. That describes something open and easy to see through, which is \"transparent.\" \"Opaque\" means the opposite."
		},
		{
			section: "erw", skill: "Boundaries (punctuation)", difficulty: 2,
			passage: "The robotics team built three prototypes over the ______ only the lightest one survived the drop test.",
			prompt: "Which choice completes the text so that it conforms to the conventions of Standard English?",
			choices: ["winter, only", "winter; only", "winter only", "winter, and, only"],
			answer: 1,
			explain: "Both halves are complete sentences. Two complete sentences can be joined with a semicolon, but not with only a comma (that's a comma splice) or with nothing at all."
		},
		{
			section: "erw", skill: "Transitions", difficulty: 2,
			passage: "Schools that built SAT practice into the regular school day saw scores rise sharply between the PSAT and the SAT. ______ schools that offered practice only as an optional after-school club saw little change.",
			prompt: "Which choice completes the text with the most logical transition?",
			choices: ["Similarly,", "For example,", "In contrast,", "As a result,"],
			answer: 2,
			explain: "The second sentence describes the opposite outcome (little change vs. a sharp rise), so the transition has to signal a contrast."
		},
		{
			section: "erw", skill: "Command of evidence", difficulty: 3,
			passage: "A student claims that how much a school's scores grow from the PSAT to the SAT depends mostly on how wealthy its families are.",
			prompt: "Which finding, if true, would most directly weaken the student's claim?",
			choices: [
				"Schools with wealthier families tend to have higher average SAT scores.",
				"Two schools with nearly the same share of low-income students grew by +20 and +120 points.",
				"Most schools' SAT averages are higher than their PSAT averages.",
				"Schools where more students take the SAT tend to be larger schools."
			],
			answer: 1,
			explain: "The claim is about growth, not scores. If two schools with the same family income had very different growth, something other than wealth must be driving it. Choice A is about score levels, so it doesn't touch growth."
		},
		{
			section: "erw", skill: "Form, structure, and sense", difficulty: 3,
			passage: "The collection of letters, along with two diaries written by the town's first teacher, ______ now on display at the public library.",
			prompt: "Which choice completes the text so that it conforms to the conventions of Standard English?",
			choices: ["are", "is", "were", "have been"],
			answer: 1,
			explain: "The subject is \"collection\" (singular). A phrase like \"along with two diaries\" sits between commas and doesn't make the subject plural, so the verb is \"is.\""
		},
		{
			section: "math", skill: "Linear equations", difficulty: 1,
			passage: "",
			prompt: "If 3x + 7 = 25, what is the value of x?",
			choices: ["4", "6", "8", "18"],
			answer: 1,
			explain: "Subtract 7 from both sides: 3x = 18. Divide by 3: x = 6."
		},
		{
			section: "math", skill: "Percentages", difficulty: 2,
			passage: "A school's average PSAT score was 900. The same students' average SAT score was 1,035.",
			prompt: "By what percent did the average score increase?",
			choices: ["13%", "15%", "135%", "1.5%"],
			answer: 1,
			explain: "Percent increase = change ÷ starting value = (1,035 − 900) ÷ 900 = 135 ÷ 900 = 0.15, or 15%. This is exactly how Trajectory measures PSAT → SAT growth. Dividing by 1,035 instead of 900 gives the 13% trap."
		},
		{
			section: "math", skill: "Slope", difficulty: 2,
			passage: "",
			prompt: "A line in the xy-plane passes through the points (2, 5) and (6, 13). What is the slope of the line?",
			choices: ["1/2", "2", "4", "8"],
			answer: 1,
			explain: "Slope = change in y ÷ change in x = (13 − 5) ÷ (6 − 2) = 8 ÷ 4 = 2."
		},
		{
			section: "math", skill: "Quadratics", difficulty: 3,
			passage: "The function f is defined by f(x) = x² − 6x + k, where k is a constant. The graph of f touches the x-axis at exactly one point.",
			prompt: "What is the value of k?",
			choices: ["−9", "0", "6", "9"],
			answer: 3,
			explain: "One real zero means the discriminant b² − 4ac is 0: 36 − 4k = 0, so k = 9. Check: x² − 6x + 9 = (x − 3)², which only touches zero at x = 3."
		},
		{
			section: "math", skill: "Statistics (mean)", difficulty: 3,
			passage: "The mean SAT score of five students is 1,100. When one student's score is removed, the mean of the remaining four scores is 1,080.",
			prompt: "What was the score that was removed?",
			choices: ["1,090", "1,120", "1,180", "1,200"],
			answer: 2,
			explain: "Work with totals, not means. Five scores total 5 × 1,100 = 5,500. Four scores total 4 × 1,080 = 4,320. The removed score is 5,500 − 4,320 = 1,180."
		}
	];

	var letters = ["A", "B", "C", "D"];
	var picks = [];          // the answer index picked for each question
	var current = 0;         // which question is on screen
	var you = null;          // { erw, math, total } once the quiz is scored

	// what the charts are showing right now
	var metric = "total";
	var view = "rank";
	var typefilter = "All";
	var countyfilter = "All";
	var selectedid = null;
	var yourpsat = null;

	// readable names for each metric
	var metricnames = {
		total: "SAT total average",
		erw: "Reading & Writing average",
		math: "Math average",
		growth: "PSAT → SAT growth (points)"
	};


	/* =========================================================
		2. CLEAN UP THE DATABASE ROWS
		mysql sends every value back as text, so turn the numbers into numbers
	   ========================================================= */
	$.each(schools, function(i, s){
		s.total = toNumber(s.total);
		s.erw = toNumber(s.erw);
		s.math = toNumber(s.math);
		s.psat = toNumber(s.psat);
		s.growth = (s.psat == null || s.total == null) ? null : s.total - s.psat;
		s.lowincome = toNumber(s.lowincome);
		s.testers = toNumber(s.testers);
		// "Public – Traditional" becomes "Traditional"
		s.shorttype = (s.type || "").replace("Public – ", "").replace("Public - ", "");
	});

	function toNumber(value) {
		if (value === null || value === undefined || value === "") { return null; }
		var n = parseFloat(value);
		return isNaN(n) ? null : n;
	}

	$("#schoolcount").text(schools.length);

	// fill the type + county dropdowns from whatever is in the database
	var types = uniqueList("shorttype");
	var counties = uniqueList("county");
	$.each(types, function(i, t){ $("#typepick").append("<option>" + t + "</option>"); });
	$.each(counties, function(i, c){ $("#countypick").append('<option value="' + c + '">' + c + " County</option>"); });

	function uniqueList(field) {
		var list = [];
		$.each(schools, function(i, s){
			if (s[field] && list.indexOf(s[field]) == -1) { list.push(s[field]); }
		});
		return list.sort();
	}


	/* =========================================================
		3. QUIZ
	   ========================================================= */
	$("#startbutton").on("click", function(){
		picks = [];
		current = 0;
		$("#intro").hide();
		$("#results").hide();
		$("#quiz").fadeIn();
		showQuestion();
	});

	$("#retakebutton").on("click", function(){
		$("#startbutton").click();
		$("html, body").scrollTop(0);
	});

	function showQuestion() {
		var q = questions[current];
		var sectionname = (q.section == "erw") ? "Reading and Writing" : "Math";
		var level = ["", "Easier", "Medium", "Harder"][q.difficulty];

		$("#qmeta").text("Question " + (current + 1) + " of " + questions.length + " · " + sectionname + " · " + level);
		$("#progressfill").css("width", (current / questions.length * 100) + "%");

		if (q.passage) {
			$("#passage").html(q.passage).show();
		} else {
			$("#passage").hide();
		}
		$("#prompt").html(q.prompt);

		// build the four answer buttons
		var html = "";
		$.each(q.choices, function(i, choice){
			var picked = (picks[current] === i) ? " picked" : "";
			html += '<button class="choice' + picked + '" data-index="' + i + '">' +
					'<span class="letter">' + letters[i] + "</span><span>" + choice + "</span></button>";
		});
		$("#choices").html(html);

		$("#backbutton").css("visibility", current == 0 ? "hidden" : "visible");
		$("#nextbutton").prop("disabled", picks[current] === undefined);
		$("#nextbutton").text(current == questions.length - 1 ? "See my score" : "Next");
	}

	// pick an answer
	$("#choices").on("click", ".choice", function(){
		picks[current] = parseInt($(this).attr("data-index"));
		$(".choice").removeClass("picked");
		$(this).addClass("picked");
		$("#nextbutton").prop("disabled", false);
	});

	// keyboard: A-D or 1-4 to pick, Enter for next
	$(document).on("keydown", function(e){
		if (!$("#quiz").is(":visible")) { return; }
		var key = e.key.toUpperCase();
		var index = letters.indexOf(key);
		if (index == -1 && key >= "1" && key <= "4") { index = parseInt(key) - 1; }
		if (index > -1) { $(".choice").eq(index).click(); }
		if (key == "ENTER" && !$("#nextbutton").prop("disabled")) { $("#nextbutton").click(); }
	});

	$("#nextbutton").on("click", function(){
		if (current < questions.length - 1) {
			current++;
			showQuestion();
		} else {
			$("#progressfill").css("width", "100%");
			finishQuiz();
		}
	});

	$("#backbutton").on("click", function(){
		if (current > 0) {
			current--;
			showQuestion();
		}
	});


	/* =========================================================
		4. SCORING
		Each section runs 200 to 800. Harder questions are worth more
		(easy 1, medium 2, hard 3), like the real SAT's adaptive scoring
		rewards harder questions. Score = 200 + 600 × (points earned ÷ points possible).
	   ========================================================= */
	function scoreSection(section) {
		var earned = 0;
		var possible = 0;
		var right = 0;
		var count = 0;
		$.each(questions, function(i, q){
			if (q.section != section) { return; }
			count++;
			possible += q.difficulty;
			if (picks[i] === q.answer) {
				earned += q.difficulty;
				right++;
			}
		});
		var score = 200 + 600 * (earned / possible);
		return {
			score: Math.round(score / 10) * 10,   // SAT scores come in steps of 10
			right: right,
			count: count
		};
	}

	function finishQuiz() {
		var erw = scoreSection("erw");
		var math = scoreSection("math");
		you = { erw: erw.score, math: math.score, total: erw.score + math.score };

		$("#quiz").hide();
		$("#results").fadeIn();
		$("html, body").scrollTop(0);

		$("#youtotal").text(you.total);
		$("#youerw").text(you.erw);
		$("#youmath").text(you.math);
		$("#youerwright").text(erw.right + " of " + erw.count + " right");
		$("#youmathright").text(math.right + " of " + math.count + " right");

		// 10 questions is a small sample, so give an honest range
		var low = Math.max(400, you.total - 80);
		var high = Math.min(1600, you.total + 80);
		$("#yourange").text("Likely range " + low + "–" + high);

		// share of school averages you beat
		var beat = 0;
		$.each(schools, function(i, s){ if (s.total < you.total) { beat++; } });
		var pct = Math.round(beat / schools.length * 100);
		$("#youbeat").text(pct + "%");

		var stateavg = average(schools, "total");
		var diff = Math.round(you.total - stateavg);
		var compare = diff >= 0 ? (diff + " points above") : (Math.abs(diff) + " points below");
		$("#resultlede").html(
			"Your answers point to about <strong>" + you.total + "</strong>, which is " + compare +
			" the average Connecticut high school (" + Math.round(stateavg) + "). " +
			"Ten questions can only give a rough read, so treat this as a starting line, not a final score."
		);

		drawTrack(stateavg);
		saveAttempt();
		drawExplore();
		drawLessons(erw, math);
		drawReview();
	}

	function average(list, field) {
		var sum = 0;
		var n = 0;
		$.each(list, function(i, s){
			if (s[field] != null) { sum += s[field]; n++; }
		});
		return n ? sum / n : 0;
	}


	/* =========================================================
		5. 400–1600 TRACK (you vs. state average vs. top school)
	   ========================================================= */
	function drawTrack(stateavg) {
		var top = schools[0];
		$.each(schools, function(i, s){ if (s.total > top.total) { top = s; } });

		var marks = [
			{ value: stateavg, label: "CT average " + Math.round(stateavg), cls: "" },
			{ value: top.total, label: "Top school " + top.total, cls: "" },
			{ value: you.total, label: "You " + you.total, cls: "you" }
		];

		var html = '<div class="line"></div>';
		// blue fill from 400 up to your score
		html += '<div class="fill" style="left:0; width:' + trackPct(you.total) + '%"></div>';
		$.each(marks, function(i, m){
			html += '<div class="mark ' + m.cls + '" style="left:' + trackPct(m.value) + '%"></div>';
		});
		// stagger labels that would sit on top of each other
		marks.sort(function(a, b){ return a.value - b.value; });
		var lastpct = -100;
		var row = 0;
		$.each(marks, function(i, m){
			var p = trackPct(m.value);
			row = (p - lastpct < 14) ? row + 1 : 0;
			lastpct = p;
			html += '<div class="marklabel ' + m.cls + '" style="left:' + p + '%; top:' + (38 + row * 16) + 'px">' + m.label + "</div>";
		});
		$("#track").html(html).css("height", 72);
	}

	function trackPct(value) {
		return Math.max(0, Math.min(100, (value - 400) / 1200 * 100));
	}


	/* =========================================================
		6. SAVE THIS ATTEMPT + COMPARE TO OTHER TESTERS
		On the live site this posts to simulator.php, which INSERTs into simulator_scores.
		Without that table, attempts are kept in this browser only.
	   ========================================================= */
	function saveAttempt() {
		if (cansave) {
			$.post("simulator.php", { save: 1, erw: you.erw, math: you.math }, function(data){
				try {
					testertotals = JSON.parse(data);
				} catch (err) {
					testertotals.push(you.total);
				}
				drawTesters(true);
			});
		} else {
			// fallback: remember attempts in this browser
			var saved = [];
			try { saved = JSON.parse(localStorage.getItem("trajectoryAttempts") || "[]"); } catch (err) { saved = []; }
			saved.push(you.total);
			try { localStorage.setItem("trajectoryAttempts", JSON.stringify(saved)); } catch (err) {}
			testertotals = testertotals.concat(saved);
			drawTesters(false);
		}
	}

	function drawTesters(shared) {
		var n = testertotals.length;
		var below = 0;
		$.each(testertotals, function(i, t){ if (t < you.total) { below++; } });

		var text;
		if (n <= 1) {
			text = "You're the first person on the board. Your score is saved, so the next tester will be compared to you.";
		} else {
			text = "You scored higher than <strong>" + Math.round(below / n * 100) + "%</strong> of " + n +
				(shared ? " Trajectory testers." : " attempts saved in this browser.");
		}
		if (!shared) {
			text += ' <span class="subtext">(Shared results turn on once the simulator_scores table is added to the Trajectory database.)</span>';
		}
		$("#testertext").html(text);

		// histogram: 100-point bins from 400 to 1600
		var bins = [];
		for (var b = 400; b < 1600; b += 100) { bins.push(0); }
		$.each(testertotals, function(i, t){
			var index = Math.min(bins.length - 1, Math.floor((t - 400) / 100));
			if (index >= 0) { bins[index]++; }
		});
		var most = Math.max.apply(null, bins) || 1;
		var yourbin = Math.min(bins.length - 1, Math.floor((you.total - 400) / 100));

		var bars = "";
		var labels = "";
		$.each(bins, function(i, count){
			var cls = (i == yourbin) ? "you" : "";
			bars += '<div class="' + cls + '" style="height:' + (count / most * 100) + '%" title="' + count + ' testers"></div>';
			labels += "<span>" + (400 + i * 100) + "</span>";
		});
		$("#histo").html(bars);
		$("#histolabels").html(labels);
	}


	/* =========================================================
		7. EXPLORE: filters, chart, closest list, school detail
	   ========================================================= */
	$("#metricpick button").on("click", function(){
		$("#metricpick button").removeClass("on");
		$(this).addClass("on");
		metric = $(this).attr("data-metric");
		drawExplore();
	});

	$("#viewpick button").on("click", function(){
		$("#viewpick button").removeClass("on");
		$(this).addClass("on");
		view = $(this).attr("data-view");
		drawExplore();
	});

	$("#typepick").on("change", function(){
		typefilter = $(this).val();
		drawExplore();
	});

	$("#countypick").on("change", function(){
		countyfilter = $(this).val();
		drawExplore();
	});

	$("#psatinput").on("input", function(){
		var v = parseInt($(this).val());
		yourpsat = (v >= 320 && v <= 1520) ? v : null;
		drawExplore();
	});

	// your value for the metric being compared
	function yourValue() {
		if (metric == "growth") {
			return yourpsat ? you.total - yourpsat : null;
		}
		return you[metric];
	}

	function filteredSchools() {
		return $.grep(schools, function(s){
			if (s[metric] == null) { return false; }
			if (typefilter != "All" && s.shorttype != typefilter) { return false; }
			if (countyfilter != "All" && s.county != countyfilter) { return false; }
			return true;
		});
	}

	function drawExplore() {
		if (!you) { return; }
		var list = filteredSchools();

		// growth needs a PSAT to compare against
		$("#psatbox").css("opacity", metric == "growth" ? 1 : 0.55);

		if (list.length == 0) {
			$("#chart").html('<p class="subtext" style="padding:40px 0">No schools match these filters.</p>');
			$("#chartlegend, #chartinsight").empty();
			$("#closestlist").empty();
			return;
		}

		if (view == "rank") {
			drawRanking(list);
		} else {
			drawScatter(list);
		}
		drawClosest(list);

		// keep a school selected (the closest one, if nothing was clicked yet)
		var stillthere = $.grep(list, function(s){ return s.id == selectedid; }).length > 0;
		if (!stillthere) {
			selectedid = closestTo(list)[0].id;
		}
		highlightSelected();
		drawDetail();
	}

	/* ---- ranking: one bar per school, lowest to highest, with your line ---- */
	function drawRanking(list) {
		var sorted = list.slice().sort(function(a, b){ return a[metric] - b[metric]; });
		var mine = yourValue();

		var w = 720, h = 300;
		var left = 44, right = 12, top = 16, bottom = 28;
		var values = $.map(sorted, function(s){ return s[metric]; });
		if (mine != null) { values.push(mine); }
		var range = niceRange(Math.min.apply(null, values), Math.max.apply(null, values), metric == "growth");
		var ymin = range[0], ymax = range[1];

		function y(v) { return top + (h - top - bottom) * (1 - (v - ymin) / (ymax - ymin)); }

		var slot = (w - left - right) / sorted.length;
		var barw = Math.max(1, slot * 0.72);

		var svg = '<svg viewBox="0 0 ' + w + " " + h + '" role="img" aria-label="Ranking chart">';
		svg += axisLines(range, y, left, w - right);

		$.each(sorted, function(i, s){
			var x = left + i * slot + (slot - barw) / 2;
			var base = (ymin < 0 && ymax > 0) ? y(0) : y(ymin);
			var yy = y(s[metric]);
			var barTop = Math.min(base, yy);
			var barH = Math.max(1, Math.abs(base - yy));
			svg += '<rect class="bar" data-id="' + s.id + '" x="' + x.toFixed(1) + '" y="' + barTop.toFixed(1) +
				'" width="' + barw.toFixed(1) + '" height="' + barH.toFixed(1) + '" rx="1" fill="#CBD2DE"></rect>';
		});

		if (mine != null) {
			var yy = y(mine);
			svg += '<line x1="' + left + '" x2="' + (w - right) + '" y1="' + yy + '" y2="' + yy + '" stroke="#0047AB" stroke-width="2" stroke-dasharray="6 4"></line>';
			var labely = (yy - 22 < 2) ? yy + 4 : yy - 22;   // flip under the line if it would fall off the top
			svg += '<rect x="' + (left + 4) + '" y="' + labely + '" width="74" height="18" rx="4" fill="#0047AB"></rect>';
			svg += '<text x="' + (left + 41) + '" y="' + (labely + 13) + '" fill="white" font-size="11" font-weight="600" text-anchor="middle">You ' + formatValue(mine) + "</text>";
		}
		svg += "</svg>";
		$("#chart").html(svg);

		$("#charttitle").text(metricnames[metric] + " · " + sorted.length + " schools, lowest to highest");
		$("#chartlegend").html(
			'<span><svg width="10" height="10"><rect width="10" height="10" fill="#CBD2DE"/></svg> One school</span>' +
			'<span><svg width="10" height="10"><rect width="10" height="10" fill="#0047AB"/></svg> Selected school</span>' +
			'<span><svg width="18" height="10"><line x1="0" x2="18" y1="5" y2="5" stroke="#0047AB" stroke-width="2" stroke-dasharray="4 3"/></svg> You</span>'
		);

		// insight under the chart
		if (mine == null) {
			$("#chartinsight").html("Enter your PSAT score above to see your own PSAT → SAT growth on this chart. " +
				"Growth is the number Trajectory cares about most: it shows how much a school (or a student) moved, not just where they started.");
		} else {
			var below = $.grep(sorted, function(s){ return s[metric] < mine; }).length;
			var place = sorted.length - below + 1;
			$("#chartinsight").html("You'd sit at <strong>#" + place + " of " + (sorted.length + 1) + "</strong> on this list, counting you. " +
				(metric == "growth" ? "Average school growth here is " + formatGrowth(average(sorted, "growth")) + " points." :
				" The middle school on this list averages " + Math.round(median(values.slice(0, sorted.length))) + "."));
		}
	}

	/* ---- score vs. need: x = % low-income students, y = metric ---- */
	function drawScatter(list) {
		var points = $.grep(list, function(s){ return s.lowincome != null; });
		var mine = yourValue();

		var w = 720, h = 320;
		var left = 44, right = 12, top = 16, bottom = 36;
		var values = $.map(points, function(s){ return s[metric]; });
		if (mine != null) { values.push(mine); }
		var range = niceRange(Math.min.apply(null, values), Math.max.apply(null, values), metric == "growth");
		var ymin = range[0], ymax = range[1];

		function x(v) { return left + (w - left - right) * v; }   // v is 0 to 1
		function y(v) { return top + (h - top - bottom) * (1 - (v - ymin) / (ymax - ymin)); }

		var svg = '<svg viewBox="0 0 ' + w + " " + h + '" role="img" aria-label="Score versus need chart">';
		svg += axisLines(range, y, left, w - right);

		// x axis labels
		for (var p = 0; p <= 1.0001; p += 0.25) {
			svg += '<text x="' + x(p) + '" y="' + (h - 14) + '" font-size="11" fill="#5F6368" text-anchor="middle">' + Math.round(p * 100) + "%</text>";
		}
		svg += '<text x="' + (w - right) + '" y="' + (h - 2) + '" font-size="11" fill="#5F6368" text-anchor="end">% of students from low-income families →</text>';

		// trend line (least squares) to show the pattern
		var fit = regression(points, "lowincome", metric);
		if (fit) {
			svg += '<line x1="' + x(0) + '" y1="' + y(fit.b) + '" x2="' + x(1) + '" y2="' + y(fit.b + fit.m) +
				'" stroke="#5F6368" stroke-width="1.5" stroke-dasharray="2 4"></line>';
		}

		if (mine != null) {
			var yy = y(mine);
			svg += '<line x1="' + left + '" x2="' + (w - right) + '" y1="' + yy + '" y2="' + yy + '" stroke="#0047AB" stroke-width="2" stroke-dasharray="6 4"></line>';
			var labely = (yy - 22 < 2) ? yy + 4 : yy - 22;
			svg += '<rect x="' + (w - right - 78) + '" y="' + labely + '" width="74" height="18" rx="4" fill="#0047AB"></rect>';
			svg += '<text x="' + (w - right - 41) + '" y="' + (labely + 13) + '" fill="white" font-size="11" font-weight="600" text-anchor="middle">You ' + formatValue(mine) + "</text>";
		}

		$.each(points, function(i, s){
			var filled = (s.shorttype == "Traditional");
			svg += '<circle class="dot" data-id="' + s.id + '" cx="' + x(s.lowincome).toFixed(1) + '" cy="' + y(s[metric]).toFixed(1) +
				'" r="5" fill="' + (filled ? "#0047AB" : "#FFFFFF") + '" fill-opacity="' + (filled ? 0.55 : 1) + '" stroke="#0047AB" stroke-width="1.5"></circle>';
		});
		svg += "</svg>";
		$("#chart").html(svg);

		$("#charttitle").text(metricnames[metric] + " vs. share of low-income students · " + points.length + " schools");
		$("#chartlegend").html(
			'<span><svg width="10" height="10"><circle cx="5" cy="5" r="4" fill="#0047AB" fill-opacity="0.55" stroke="#0047AB"/></svg> Traditional public</span>' +
			'<span><svg width="10" height="10"><circle cx="5" cy="5" r="4" fill="white" stroke="#0047AB" stroke-width="1.5"/></svg> Magnet, technical, charter and other</span>' +
			'<span><svg width="18" height="10"><line x1="0" x2="18" y1="5" y2="5" stroke="#5F6368" stroke-dasharray="2 3"/></svg> Trend</span>' +
			'<span><svg width="18" height="10"><line x1="0" x2="18" y1="5" y2="5" stroke="#0047AB" stroke-width="2" stroke-dasharray="4 3"/></svg> You</span>'
		);

		// teach what the trend line means
		if (fit) {
			var per10 = Math.round(Math.abs(fit.m) * 0.1);
			var direction = fit.m < 0 ? "lower" : "higher";
			var lesson = "Each extra 10% of low-income students goes with about <strong>" + per10 + " points " + direction +
				"</strong> on this measure (r = " + formatR(fit.r) + "). ";
			if (metric == "growth") {
				lesson += "Growth is much less tied to family income than raw scores are, which is why Trajectory tracks it: " +
					"schools at every income level manage big jumps.";
			} else {
				lesson += "Schools far above the line are beating the odds for their community. Click one to see what they offer.";
			}
			$("#chartinsight").html(lesson);
		}
	}

	/* ---- side list: the schools closest to your value, with you slotted in ---- */
	function closestTo(list) {
		var mine = yourValue();
		var target = (mine == null) ? median($.map(list, function(s){ return s[metric]; })) : mine;
		return list.slice().sort(function(a, b){
			return Math.abs(a[metric] - target) - Math.abs(b[metric] - target);
		});
	}

	function drawClosest(list) {
		var mine = yourValue();
		var near = closestTo(list).slice(0, 8);
		near.sort(function(a, b){ return b[metric] - a[metric]; });

		$("#closesthead").text(mine == null ? "Schools near the middle · " + metricnames[metric] : "Schools closest to you · " + metricnames[metric]);

		var html = "";
		var placed = (mine == null);
		$.each(near, function(i, s){
			if (!placed && mine >= s[metric]) {
				html += youRow(mine);
				placed = true;
			}
			html += '<div class="schoolrow" data-id="' + s.id + '">' +
				'<div><div class="name">' + s.name + '</div><div class="where">' + s.county + " · " + s.shorttype + "</div></div>" +
				'<div class="value">' + formatValue(s[metric]) + "</div></div>";
		});
		if (!placed) { html += youRow(mine); }
		$("#closestlist").html(html);
	}

	function youRow(value) {
		return '<div class="schoolrow you"><div><div class="name">You</div><div class="where">Simulator estimate</div></div>' +
			'<div class="value">' + formatValue(value) + "</div></div>";
	}

	/* ---- clicking + hovering schools ---- */
	$(document).on("click", ".schoolrow[data-id], #chart .bar, #chart .dot", function(){
		selectedid = $(this).attr("data-id");
		highlightSelected();
		drawDetail();
	});

	$(document).on("mousemove", "#chart .bar, #chart .dot", function(e){
		var s = findSchool($(this).attr("data-id"));
		$("#tooltip").html("<strong>" + s.name + "</strong><br>" + s.town + ", " + s.county + " County<br>" +
			metricnames[metric] + ": " + formatValue(s[metric]))
			.css({ left: e.pageX + 14, top: e.pageY + 14 }).show();
	});
	$(document).on("mouseleave", "#chart .bar, #chart .dot", function(){
		$("#tooltip").hide();
	});

	function highlightSelected() {
		$("#chart .bar").attr("fill", "#CBD2DE");
		$('#chart .bar[data-id="' + selectedid + '"]').attr("fill", "#0047AB");
		$("#chart .dot").attr("r", 5).attr("stroke-width", 1.5);
		$('#chart .dot[data-id="' + selectedid + '"]').attr("r", 8).attr("stroke-width", 3);
		$(".schoolrow").removeClass("selected");
		$('.schoolrow[data-id="' + selectedid + '"]').addClass("selected");
	}

	function findSchool(id) {
		return $.grep(schools, function(s){ return s.id == id; })[0];
	}

	/* ---- the selected school's card ---- */
	function drawDetail() {
		var s = findSchool(selectedid);
		if (!s) { $("#schooldetail").hide(); return; }
		$("#schooldetail").show();

		var gap = you.total - s.total;
		var gaptext = gap == 0 ? "the same as" : (Math.abs(gap) + " points " + (gap > 0 ? "above" : "below"));

		var html = '<div class="top"><div>' +
			'<div class="subtext">' + s.town + " · " + s.county + " County · " + s.shorttype + "</div>" +
			'<div class="schoolname">' + s.name + "</div>" +
			'<div style="margin-top:8px">' +
			(s.growth != null ? '<span class="tag blue">' + formatGrowth(s.growth) + " PSAT → SAT</span>" : "") +
			'<span class="tag">' + (s.need || "Need: no data") + "</span>" +
			(s.testers ? '<span class="tag">' + s.testers + " SAT takers</span>" : "") +
			"</div></div>" +
			'<button class="textlink" id="seetrends">See what high-growth schools do →</button></div>';

		html += '<div class="stats">' +
			statBox("SAT average", s.total, "") +
			statBox("PSAT 11 average", s.psat == null ? "–" : s.psat, "") +
			statBox("Growth", formatGrowth(s.growth), "blue") +
			statBox("Low-income students", s.lowincome == null ? "–" : Math.round(s.lowincome * 100) + "%", "") +
			"</div>";

		html += '<p style="margin:16px 0 0 0">Your estimate is <strong>' + gaptext + "</strong> this school's SAT average.</p>";

		// section by section: you vs. them
		html += '<div class="versus">' +
			versusRow("You · R&W", you.erw, true) +
			versusRow("School · R&W", s.erw, false) +
			versusRow("You · Math", you.math, true) +
			versusRow("School · Math", s.math, false) +
			"</div>";

		// what the school offers (from the services columns)
		html += '<div class="supports">' +
			supportBox("SAT / PSAT prep", s.satprep) +
			supportBox("AP courses", s.ap) +
			supportBox("Tutoring & academic support", s.tutoring) +
			"</div>";

		if (s.notes) {
			html += '<p class="subtext" style="margin-top:16px">Note: ' + s.notes + "</p>";
		}
		$("#schooldetail").html(html);
	}

	function statBox(label, value, cls) {
		return '<div class="stat"><div class="label">' + label + '</div><div class="number ' + cls + '">' + value + "</div></div>";
	}

	function versusRow(label, value, isyou) {
		var pct = (value - 200) / 600 * 100;
		return "<div>" + label + '</div><div class="track"><div class="fillbar ' + (isyou ? "you" : "") +
			'" style="width:' + pct + '%"></div></div><div><strong>' + Math.round(value) + "</strong></div>";
	}

	function supportBox(label, text) {
		return '<div><div class="label">' + label + "</div>" + (text ? text : '<span class="subtext">Not listed</span>') + "</div>";
	}

	$(document).on("click", "#seetrends", function(){
		$("html, body").animate({ scrollTop: $("#lessons").offset().top - 80 }, 400);
	});


	/* =========================================================
		8. WHAT THE DATA TEACHES (worked out live from the schools list)
	   ========================================================= */
	function drawLessons(erw, math) {
		var cards = [];

		// a) does family income predict scores? and growth?
		var fitScore = regression($.grep(schools, function(s){ return s.lowincome != null; }), "lowincome", "total");
		var fitGrowth = regression($.grep(schools, function(s){ return s.lowincome != null && s.growth != null; }), "lowincome", "growth");
		if (fitScore) {
			cards.push({
				big: "−" + Math.round(Math.abs(fitScore.m) * 0.1),
				title: "Points per +10% low-income",
				text: "Starting points aren't equal: SAT averages drop about " + Math.round(Math.abs(fitScore.m) * 0.1) +
					" points for every extra 10% of low-income students."
			});
		}
		if (fitGrowth && fitScore) {
			cards.push({
				big: "r = " + formatR(fitGrowth.r),
				title: "Income vs. growth",
				text: "Growth from PSAT to SAT is far less tied to income (r = " + formatR(fitGrowth.r) + " vs. " +
					formatR(fitScore.r) + " for scores). Where you start doesn't decide how far you move."
			});
		}

		// b) growth by need band
		var bands = ["Lower need", "Moderate need", "High need"];
		var bandtext = [];
		$.each(bands, function(i, band){
			var group = $.grep(schools, function(s){ return s.need == band && s.growth != null; });
			if (group.length) { bandtext.push(band.replace(" need", "") + " " + formatGrowth(average(group, "growth"))); }
		});
		var allgrowth = $.grep(schools, function(s){ return s.growth != null; });
		cards.push({
			big: formatGrowth(average(allgrowth, "growth")),
			title: "Average PSAT → SAT growth",
			text: "The same students gain about this much between junior-year PSAT and SAT. By need level: " + bandtext.join(" · ") + "."
		});

		// c) does just listing SAT prep help?
		var prep = $.grep(allgrowth, function(s){ return s.satprep; });
		var noprep = $.grep(allgrowth, function(s){ return !s.satprep; });
		if (prep.length && noprep.length) {
			var diff = Math.round(average(prep, "growth") - average(noprep, "growth"));
			cards.push({
				big: (diff >= 0 ? "+" : "−") + Math.abs(diff),
				title: "SAT prep listed vs. not",
				text: prep.length + " schools list SAT prep; their growth differs by only " + Math.abs(diff) +
					(Math.abs(diff) == 1 ? " point" : " points") + " from the rest. How prep is delivered matters more than whether it exists: the fastest growers build it into the school day."
			});
		}

		// d) the ERW vs math gap statewide
		var gap = Math.round(average(schools, "erw") - average(schools, "math"));
		cards.push({
			big: Math.abs(gap) + " pts",
			title: (gap >= 0 ? "Reading & Writing leads Math" : "Math leads Reading & Writing"),
			text: "Across Connecticut schools, the average Reading & Writing score is " + Math.round(average(schools, "erw")) +
				" and Math is " + Math.round(average(schools, "math")) + ". Your gap: " + Math.abs(you.erw - you.math) + " points."
		});

		var html = "";
		$.each(cards, function(i, c){
			html += '<div class="card trend"><div class="big">' + c.big + "</div><h3>" + c.title + "</h3><p>" + c.text + "</p></div>";
		});
		$("#lessons").html(html);

		drawNextStep(erw, math);
	}

	function drawNextStep(erw, math) {
		var weaker = (you.erw == you.math) ? null : (you.erw < you.math ? "erw" : "math");
		var missed = [];
		$.each(questions, function(i, q){ if (picks[i] !== q.answer) { missed.push(q.skill); } });

		var html = "";
		if (missed.length == 0) {
			html += "<h3>Perfect run.</h3><p>You got all 10. A full-length official practice test is the next real check, since 10 questions can't find small gaps.</p>";
		} else {
			var focus = weaker == "erw" ? "Reading and Writing" : (weaker == "math" ? "Math" : "both sections evenly");
			html += "<h3>Focus on " + focus + "</h3>";
			html += "<p>Skills to review: " + missed.join(", ") + ".</p>";
		}

		html += '<div class="supports">' +
			"<div><div class=\"label\">Do what the top-growth schools do</div>Practice a little inside your normal week, not in one cram session. Schools that embedded SAT prep into the school day grew the most.</div>" +
			"<div><div class=\"label\">Use your PSAT as a map</div>Your PSAT score report breaks down skills. Start with the ones you missed, like the high-growth schools that used PSAT reports to place students.</div>" +
			"<div><div class=\"label\">Use free official practice</div>The College Board's practice tests and Khan Academy's Official SAT Practice are free. The schools that grew fastest steered students to them and tracked progress.</div>" +
			"</div>";
		$("#nextstep").html(html);
	}


	/* =========================================================
		9. ANSWER REVIEW (click a row to open the explanation)
	   ========================================================= */
	function drawReview() {
		var html = "";
		$.each(questions, function(i, q){
			var right = (picks[i] === q.answer);
			html += '<div class="review"><div class="head">' +
				'<div class="mark ' + (right ? "right" : "wrong") + '">' + (right ? "✓" : "✕") + "</div>" +
				"<div><strong>" + (i + 1) + ". " + q.skill + "</strong> " +
				'<span class="subtext">' + (q.section == "erw" ? "Reading & Writing" : "Math") + " · " + ["", "Easier", "Medium", "Harder"][q.difficulty] + "</span></div>" +
				"</div>" +
				'<div class="body">' +
				(q.passage ? "<p>" + q.passage + "</p>" : "") +
				"<p><strong>" + q.prompt + "</strong></p>" +
				"<p>Your answer: " + letters[picks[i]] + ") " + q.choices[picks[i]] +
				(right ? "" : " · Correct: " + letters[q.answer] + ") " + q.choices[q.answer]) + "</p>" +
				'<p class="subtext">' + q.explain + "</p>" +
				"</div></div>";
		});
		$("#reviewlist").html(html);

		// open the ones you missed
		$("#reviewlist .review").each(function(i){
			if (picks[i] !== questions[i].answer) { $(this).find(".body").show(); }
		});
	}

	$(document).on("click", ".review .head", function(){
		$(this).next().slideToggle(200);
	});


	/* =========================================================
		10. SMALL HELPERS
	   ========================================================= */
	// values for the metric on screen (growth gets a + or − sign)
	function formatValue(v) {
		if (v == null) { return "–"; }
		if (metric == "growth") { return formatGrowth(v); }
		return Math.round(v);
	}

	// correlation with a real minus sign, e.g. r = −0.25
	function formatR(r) {
		return (r < 0 ? "−" : "") + Math.abs(r).toFixed(2);
	}

	function formatGrowth(v) {
		if (v == null) { return "–"; }
		return (v >= 0 ? "+" : "−") + Math.abs(Math.round(v));
	}

	function median(values) {
		var sorted = values.slice().sort(function(a, b){ return a - b; });
		var mid = Math.floor(sorted.length / 2);
		return sorted.length % 2 ? sorted[mid] : (sorted[mid - 1] + sorted[mid]) / 2;
	}

	// round the y axis out to tidy numbers
	function niceRange(lo, hi, includeZero) {
		if (includeZero) { lo = Math.min(lo, 0); hi = Math.max(hi, 0); }
		var step = (hi - lo) > 400 ? 200 : ((hi - lo) > 150 ? 50 : 25);
		return [Math.floor(lo / step) * step, Math.ceil(hi / step) * step, step];
	}

	function axisLines(range, y, x1, x2) {
		var out = "";
		for (var v = range[0]; v <= range[1]; v += range[2]) {
			out += '<line x1="' + x1 + '" x2="' + x2 + '" y1="' + y(v) + '" y2="' + y(v) + '" stroke="#E5E7EB"></line>';
			out += '<text x="' + (x1 - 6) + '" y="' + (y(v) + 4) + '" font-size="11" fill="#5F6368" text-anchor="end">' + v + "</text>";
		}
		return out;
	}

	// least-squares line through (s[xf], s[yf]) plus the correlation r
	function regression(list, xf, yf) {
		var pts = $.grep(list, function(s){ return s[xf] != null && s[yf] != null; });
		var n = pts.length;
		if (n < 3) { return null; }
		var sx = 0, sy = 0, sxx = 0, syy = 0, sxy = 0;
		$.each(pts, function(i, s){
			sx += s[xf]; sy += s[yf];
			sxx += s[xf] * s[xf]; syy += s[yf] * s[yf];
			sxy += s[xf] * s[yf];
		});
		var m = (n * sxy - sx * sy) / (n * sxx - sx * sx);
		var b = (sy - m * sx) / n;
		var r = (n * sxy - sx * sy) / Math.sqrt((n * sxx - sx * sx) * (n * syy - sy * sy));
		return { m: m, b: b, r: r };
	}

});
