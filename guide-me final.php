<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Trajectory | Guide Me</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css?v=7">
	<style>
		/* ===== GUIDE ME: narrated, animated walkthrough of beat-the-odds.php ===== */
		body { overflow: hidden; }

		/* blue bar: back arrow, progress dots, sound, next */
		#guide-bar { position: relative; z-index: 6; background-color: #0b48b8; color: white; font-family: "Inter", Arial, sans-serif; }
		#guide-bar .container { position: relative; min-height: 84px; }
		#back { position: absolute; left: 0; top: 24px; background: none; border: 0; color: white; font-size: 28px; line-height: 28px; cursor: pointer; padding: 6px 4px; }
		#dots { position: absolute; left: 50%; top: 38px; transform: translateX(-50%); display: flex; gap: 8px; }
		#dots i { display: block; width: 26px; height: 5px; border-radius: 3px; background: rgba(255,255,255,.3); transition: background .4s; }
		#dots i.done { background: rgba(255,255,255,.7); }
		#dots i.now { background: #f2b631; }
		#controls { position: absolute; right: 0; top: 22px; display: flex; gap: 14px; align-items: center; }
		#sound { display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; padding: 0; background: none; border: 1px solid rgba(255,255,255,.6); border-radius: 50%; color: white; cursor: pointer; }
		#sound svg { width: 20px; height: 20px; }
		#sound .icon-mute { display: none; }
		#sound.muted .icon-volume { display: none; }
		#sound.muted .icon-mute { display: block; }
		#next { background: white; color: #0b48b8; border: 0; border-radius: 4px; font: inherit; font-size: 15px; font-weight: 600; padding: 9px 16px; cursor: pointer; }
		#next.pulse { animation: pulse 1.4s ease-in-out infinite; }
		@keyframes pulse { 0%,100% { box-shadow: 0 0 0 0 rgba(242,182,49,.9); } 50% { box-shadow: 0 0 0 8px rgba(242,182,49,0); } }
		#back:hover, #sound:hover { opacity: .8; }
		#message { display: none; white-space: pre-line; padding: 80px 0 34px 0; font-size: 32px; font-weight: 500; line-height: 1.25; min-height: 1.25em; }
		#message .cursor { display: inline-block; width: 3px; height: 1em; margin-left: 3px; background: #f2b631; vertical-align: -3px; animation: blink 1s step-end infinite; }
		@keyframes blink { 50% { opacity: 0; } }

		/* the stage shows the live page inside an iframe; the "camera" pans and zooms over it */
		#stage { position: relative; overflow: hidden; background-color: #f5f7fb; }
		#guide-slider { position: absolute; left: 0; top: 0; width: 100%; height: 100%; }
		#camera { position: absolute; left: 0; top: 0; transform-origin: 0 0; }
		#camera.moving { transition: transform 1.2s cubic-bezier(.65,0,.35,1); }
		#page { display: block; width: 1200px; height: 2000px; border: 0; pointer-events: none; background: white; }

		/* spotlight: dims everything except the part being talked about */
		#spot { position: absolute; z-index: 3; display: none; border: 3px solid #f2b631; border-radius: 8px; pointer-events: none;
			box-shadow: 0 0 0 9999px rgba(10,25,60,.32); transition: left .7s ease, top .7s ease, width .7s ease, height .7s ease, opacity .4s; }
		/* highlighter marks that sweep across a sentence */
		.marker { position: absolute; z-index: 2; height: 0; background: rgba(242,182,49,.42); border-radius: 2px; pointer-events: none; }
		/* the equation bubble on the "reading a row" scene */
		#bubble { position: absolute; z-index: 4; display: none; background: #0b48b8; color: white; font-family: "Inter", Arial, sans-serif; font-size: 22px; font-weight: 700; padding: 10px 16px; border-radius: 8px; white-space: nowrap; }
		#pointer { position: absolute; z-index: 4; display: none; width: 30px; height: 30px; pointer-events: none; }

		/* captions: the narration as text, always on */
		#caption { position: absolute; z-index: 5; left: 50%; bottom: 26px; transform: translateX(-50%); max-width: 820px; width: calc(100% - 48px); text-align: center; pointer-events: none; }
		#caption span { display: inline-block; background: rgba(17,17,17,.88); color: white; font-family: "Inter", Arial, sans-serif; font-size: 19px; line-height: 1.4; padding: 10px 18px; border-radius: 8px; }
		#loading { position: absolute; left: 0; top: 0; width: 100%; padding-top: 120px; text-align: center; font-family: "Inter", Arial, sans-serif; font-size: 16px; color: #555555; }
		#loading a { color: #0b48b8; }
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

	<!-- GUIDE BAR -->
	<div id="guide-bar">
		<div class="container">
			<button id="back" type="button" aria-label="Back">&larr;</button>
			<div id="dots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
			<div id="controls">
				<button id="sound" type="button" aria-pressed="false" aria-label="Mute the narration" title="Mute">
					<svg class="icon-volume" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4V5z" fill="currentColor"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/></svg>
					<svg class="icon-mute" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4V5z" fill="currentColor"/><path d="M16 9l6 6M22 9l-6 6"/></svg>
				</button>
				<button id="next" type="button">Start the guide &#9654;</button>
			</div>
			<div id="message" aria-live="polite"></div>
		</div>
	</div>

	<!-- STAGE: the live "Who Grew More Than Predicted?" page -->
	<div id="stage">
		<div id="guide-slider">
			<div id="camera"><iframe id="page" scrolling="no" tabindex="-1" title="Who Grew More Than Predicted? page"></iframe></div>
		</div>
		<div id="spot"></div>
		<div id="bubble"></div>
		<svg id="pointer" viewBox="0 0 30 30" aria-hidden="true"><path d="M3 2 L3 25 L9 19 L13 28 L17 26 L13 17 L22 17 Z" fill="white" stroke="#111111" stroke-width="1.6" stroke-linejoin="round"/></svg>
		<div id="caption" aria-live="polite"></div>
		<div id="loading">Loading the live data&hellip;</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script>
	$(function () {

		/* =========================================================
		   SET UP
		   Each scene is a list of "cues". A cue runs an animation,
		   then speaks its line; when the line ends the next cue
		   starts. With sound off, a timer stands in for the voice.
		   ========================================================= */
		var scene = 0;           // 0 = not started; scenes 1 to 8
		var run = 0;             // goes up on every scene change, so old timers and voices stop
		var timers = [];
		var doc = null;          // the live page inside the iframe
		var view = { s: 1, tx: 0, ty: 0 };
		var soundOn = true;
		var voice = null;

		$("#spot, #bubble, #pointer").hide();

		function later(fn, ms) { var r = run; timers.push(setTimeout(function () { if (r === run) fn(); }, ms)); }
		function stopAll() {
			run++;
			$.each(timers, function (i, t) { clearTimeout(t); }); timers = [];
			if (window.speechSynthesis) speechSynthesis.cancel();
			$("#pointer, #bubble").stop(true).hide();
			$(".marker").remove();
			$("#caption").stop(true).html("");
			$("#next").removeClass("pulse");
		}

		/* ---------- narration ---------- */
		var speaking = [];        // keep each line referenced until it ends (Chrome can drop them otherwise)
		var unlocked = false;

		// browsers only allow speech that starts from a click: speak a silent line inside the click
		function unlockSpeech() {
			if (!window.speechSynthesis || !soundOn) return;
			speechSynthesis.resume();
			if (unlocked) return;
			var silent = new SpeechSynthesisUtterance(" ");
			silent.volume = 0;
			speechSynthesis.speak(silent);
			unlocked = true;
		}

		function pickVoice() {
			if (!window.speechSynthesis) return;
			voice = null;
			var all = speechSynthesis.getVoices().filter(function (v) { return /^en(-|_)US/i.test(v.lang); });
			var local = all.filter(function (v) { return v.localService; });
			if (local.length) all = local;    // on-device voices are steadier than online ones
			var liked = ["Samantha", "Google US English", "Microsoft Aria", "Microsoft Jenny", "Alex"];
			for (var i = 0; i < liked.length && !voice; i++) {
				voice = all.filter(function (v) { return v.name.indexOf(liked[i]) === 0; })[0] || null;
			}
			if (!voice) voice = all[0] || null;
		}
		if (window.speechSynthesis) { pickVoice(); speechSynthesis.onvoiceschanged = pickVoice; }

		// show the caption, speak it, then call done
		// text is the caption; spoken is what the voice reads, when it should differ
		function say(text, done, spoken) {
			var r = run, finished = false;
			function finish() { if (finished || r !== run) return; finished = true; done(); }
			$("#caption").html("").append($("<span>").text(text)).hide().fadeIn(250);
			var words = text.split(/\s+/).length;
			if (soundOn && window.speechSynthesis) {
				var line = new SpeechSynthesisUtterance(spoken || text);
				if (voice) line.voice = voice;
				line.lang = "en-US";
				line.rate = 1.02;
				line.onend = function () { speaking.splice(speaking.indexOf(line), 1); finish(); };
				line.onerror = function (e) {
					speaking.splice(speaking.indexOf(line), 1);
					if (window.console) console.warn("Guide narration:", e.error);
					finish();
				};
				speaking.push(line);
				speechSynthesis.resume();          // Chrome sometimes leaves speech paused
				speechSynthesis.speak(line);
				later(finish, words * 520 + 2500);      // in case the browser never reports the end
			} else {
				later(finish, Math.max(1800, words * 330));
			}
		}

		// play a scene's cues one after another
		function play(cues) {
			var r = run, i = 0;
			(function step() {
				if (r !== run) return;
				if (i >= cues.length) { $("#next").addClass("pulse"); return; }
				var cue = cues[i++];
				var wait = cue.act ? (cue.act() || 0) : 0;
				later(function () { say(cue.say, function () { later(step, 300); }, cue.speak); }, wait);
			})();
		}

		/* ---------- measuring the live page ---------- */
		function sizeStage() { $("#stage").height(Math.max(420, $(window).height() - $("#stage").offset().top)); }
		function sizeFrame() { if (doc) $("#page").height(doc.documentElement.scrollHeight); }
		function box(el) { var r = el.getBoundingClientRect(); return { x: r.left, y: r.top, w: r.width, h: r.height }; }
		function union(a, b) {
			var x = Math.min(a.x, b.x), y = Math.min(a.y, b.y);
			return { x: x, y: y, w: Math.max(a.x + a.w, b.x + b.w) - x, h: Math.max(a.y + a.h, b.y + b.h) - y };
		}
		function grow(r, n) { return { x: r.x - n, y: r.y - n, w: r.w + n * 2, h: r.h + n * 2 }; }
		function find(sel) { return $(doc).find(sel); }
		function rows() { return find("#chart .chart-row"); }
		function headings() { return find("#chart h3"); }
		function lowestStart() { return rows().index($(headings()[1]).nextAll(".chart-row").first()); }

		/* ---------- camera ---------- */
		// zoom so a box on the page fills the stage (leaving room for the caption)
		function aim(r, maxScale) {
			var W = $("#stage").width(), H = $("#stage").height() - 90, pad = 28;
			var s = Math.min((W - pad * 2) / r.w, (H - pad * 2) / r.h, maxScale);
			return { s: s, tx: (W - r.w * s) / 2 - r.x * s, ty: pad - r.y * s };
		}
		function camera(v, smooth) {
			view = v;
			$("#camera").toggleClass("moving", !!smooth)
				.css("transform", "translate(" + v.tx + "px," + v.ty + "px) scale(" + v.s + ")");
			return smooth ? 1200 : 0;
		}
		function onStage(r) { return { x: view.tx + r.x * view.s, y: view.ty + r.y * view.s, w: r.w * view.s, h: r.h * view.s }; }

		/* ---------- effects ---------- */
		function spot(r) {
			var p = onStage(grow(r, 6));
			$("#spot").css({ left: p.x, top: p.y, width: p.w, height: p.h }).show().css("opacity", 1);
		}
		function spotOff() { $("#spot").css("opacity", 0); later(function () { $("#spot").hide(); }, 400); }

		// sweep a highlighter across one phrase inside an element, line by line
		function highlight(el, phrase) {
			var node = el.firstChild, text = node ? node.textContent : "", at = text.indexOf(phrase);
			var range = doc.createRange();
			if (node && node.nodeType === 3 && at >= 0) { range.setStart(node, at); range.setEnd(node, at + phrase.length); }
			else range.selectNodeContents(el);
			var lines = Array.prototype.filter.call(range.getClientRects(), function (r) { return r.width > 2; });
			$.each(lines, function (i, r) {
				var p = onStage({ x: r.left, y: r.top, w: r.width, h: r.height });
				$("<div class='marker'>").css({ left: p.x, top: p.y, height: p.h, width: 0 }).appendTo("#stage")
					.delay(i * 450).animate({ width: p.w }, 450, "linear");
			});
			return lines.length * 450;
		}

		// replay the bars of one group growing from the center line
		function growBars(from, count) {
			rows().slice(from, from + count).each(function (i) {
				var bar = $(this).find(".bar"), value = $(this).find(".value");
				var left = parseFloat(bar[0].style.left), width = parseFloat(bar[0].style.width);
				var negative = left < 50;
				bar.stop(true).css({ width: "0%", left: negative ? (left + width) + "%" : left + "%" });
				value.css("opacity", 0);
				bar.delay(i * 110).animate({ width: width + "%", left: left + "%" }, 600, function () { value.animate({ opacity: 1 }, 200); });
			});
			return count * 110 + 600;
		}

		// the mouse pointer glides to a spot on the page
		function point(r) {
			var p = onStage(r), W = $("#stage").width(), H = $("#stage").height();
			$("#pointer").stop(true).css({ left: W - 50, top: H - 60 }).show().animate({ left: p.x, top: p.y }, 900);
		}

		// count a trend number up from zero ("22 of 41" counts the 22)
		function countUp(el) {
			var full = $(el).text(), m = full.match(/\d+/);
			if (!m) return;
			var target = parseInt(m[0], 10), r = run;
			$({ n: 0 }).animate({ n: target }, { duration: 1100, step: function (n) { if (r === run) $(el).text(full.replace(m[0], Math.round(n))); },
				complete: function () { $(el).text(full); } });
		}

		// the bar's big message types in letter by letter
		function typeMessage(text) {
			var r = run, i = 0;
			$("#message").html("").show();
			sizeStage();
			(function next() {
				if (r !== run) return;
				$("#message").text(text.slice(0, i)).append("<span class='cursor'></span>");
				if (i++ < text.length) later(next, 28);
			})();
			return text.length * 28;
		}
		function hideMessage() { $("#message").hide(); sizeStage(); }

		function setDots(n) { $("#dots i").each(function (i) { $(this).toggleClass("done", i < n - 1).toggleClass("now", i === n - 1); }); }
		function closeResearch() { find("#research").prop("hidden", true); sizeFrame(); }
		function words(el) { return $(el).text().replace(/\s+/g, " ").trim(); }


		/* =========================================================
		   THE SCENES (storyboard frames 2 to 7, plus the page's new
		   "What this means", key trends and next steps sections)
		   ========================================================= */

		// 1. Welcome + "What this means"
		function scene1() {
			closeResearch(); spotOff();
			var meaning = find(".meaning")[0], paras = find(".meaning p");
			camera(aim(grow(box(meaning), 10), 1.15), false);
			play([
				{ act: function () { return typeMessage("Let's explore the\nWho Grew More Than Predicted page!"); },
				  say: "Let's explore the Who Grew More Than Predicted page." },
				{ act: function () { return highlight(paras[0], paras[0].textContent.split(". ")[0]); },
				  say: "Each school's real growth from the PSAT 10 to the SAT is compared with the growth predicted from its share of low-income students." },
				{ act: function () { return highlight(paras[1], "school averages do not predict individual outcomes"); },
				  say: "These are school averages, so they don't predict any one student's score." }
			]);
		}

		// 2. Highest differences (storyboard frame 3)
		function scene2() {
			closeResearch(); hideMessage(); spotOff();
			var wait = camera(aim(grow(union(box(headings()[0]), box(rows()[6])), 12), 1.4), true);
			play([
				{ act: function () { later(function () { growBars(0, 10); }, wait); return wait + 400; },
				  say: "Highest differences: the schools that grew the most beyond their prediction." },
				{ act: function () {
					spot(box(rows()[0])); var b = box($(rows()[0]).find(".bar")[0]);
					point({ x: b.x + b.w * 0.6, y: b.y + b.h, w: 0, h: 0 }); return 900; },
				  say: words($(rows()[0]).find(".school-name")) + " gained " + words($(rows()[0]).find(".value")).replace("+", "") + " points more than predicted." }
			]);
		}

		// 3. Lowest differences (storyboard frame 4)
		function scene3() {
			closeResearch(); hideMessage(); spotOff();
			var first = lowestStart();
			var wait = camera(aim(grow(union(box(headings()[1]), box(rows()[first + 6])), 12), 1.4), true);
			play([
				{ act: function () { later(function () { growBars(first, 10); }, wait); return wait + 400; },
				  say: "Lowest differences: the schools that fell furthest short of their prediction." },
				{ act: function () {
					spot(box(rows()[first])); var b = box($(rows()[first]).find(".bar")[0]);
					point({ x: b.x + b.w * 0.4, y: b.y + b.h, w: 0, h: 0 }); return 900; },
				  say: words($(rows()[first]).find(".school-name")) + " gained " + words($(rows()[first]).find(".value")).replace(/[-−]/, "") + " points less than predicted." }
			]);
		}

		// 4. Reading a row (storyboard frame 5): the spotlight walks across the details
		function scene4() {
			closeResearch(); hideMessage(); spotOff();
			var row = rows()[0], info = $(row).find(".school-info")[0];
			var wait = camera(aim(grow(box(row), 16), 2.2), true);
			var node = info.firstChild, text = node.textContent, parts = text.split(" · ");
			function part(n) {   // box around one piece of "Groton · 30.7% low-income · Actual gain +159 · Predicted +94"
				var start = 0; for (var k = 0; k < n; k++) start += parts[k].length + 3;
				var range = doc.createRange(); range.setStart(node, start); range.setEnd(node, start + parts[n].length);
				var r = range.getBoundingClientRect(); return { x: r.left, y: r.top, w: r.width, h: r.height };
			}
			var actual = parseInt((parts[2] || "").replace(/[^\d-]/g, ""), 10), predicted = parseInt((parts[3] || "").replace(/[^\d-]/g, ""), 10);
			var labels = ["Where the school is,", "its share of low-income students,", "how many points it actually gained,", "and how many points it was predicted to gain."];
			var cues = [{ act: function () { return wait; }, say: "Here's how to read a row." }];
			$.each(labels, function (n, line) { cues.push({ act: function () { spot(part(n)); return 700; }, say: line }); });
			cues.push({ act: function () {
				var v = box($(row).find(".value")[0]); spot(v);
				var p = onStage(v);
				$("#bubble").text(actual + " − " + predicted + " = " + (actual - predicted > 0 ? "+" : "") + (actual - predicted))
					.css({ left: Math.max(16, p.x - 120), top: p.y + p.h + 22 }).fadeIn(400);
				return 700; },
				say: "The bar is the difference: " + actual + " minus " + predicted + " is " + Math.abs(actual - predicted) + " points " + (actual >= predicted ? "above" : "below") + " the prediction." });
			play(cues);
		}

		// 5. Research notes (storyboard frame 6)
		function scene5() {
			hideMessage(); spotOff();
			var button = find("#chart .school-name").filter(function () { return $(this).text() === "Marine Science Magnet High School"; }).first();
			if (!button.length) button = find("#chart .school-name").first();
			button.trigger("click");
			sizeFrame();
			var panel = box(find("#research")[0]); panel.h = Math.min(panel.h, 600);
			var wait = camera(aim(panel, 1.3), true);
			var items = find("#researchText li");
			items.css("opacity", 0);
			var lounge = items.filter(function () { return /Math Lounge/.test($(this).text()); }).first();
			play([
				{ act: function () { later(function () { items.each(function (i) { $(this).delay(i * 160).animate({ opacity: 1 }, 400); }); }, wait); return wait + 400; },
				  say: "For schools we researched, click the name to see what they offer students: courses, test prep, financial help and academic support." },
				{ act: function () { if (lounge.length) { spot(box(lounge[0])); return 700; } return 0; },
				  say: lounge.length ? "For example, " + words(find("#researchTitle")) + " describes a Math Lounge staffed by math teachers." : "Each note lists what the school offers, with its sources." }
			]);
		}

		// 6. Key trends: each number counts up as it's read
		function scene6() {
			closeResearch(); hideMessage(); spotOff();
			var trends = find(".trend");
			var wait = camera(aim(grow(union(box(trends[0]), box(trends[trends.length - 1])), 14), 1.3), true);
			var cues = [{ act: function () { return wait; }, say: "Three key trends come straight from the live data." }];
			trends.each(function (i, card) {
				var num = $(card).find(".trend-number")[0], txt = $(card).find(".trend-text")[0];
				var line = words(num) + " " + words(txt);
				cues.push({ act: function () { spot(box(card)); countUp(num); return 900; },
					say: line,
					speak: line.replace(/\s*\([^)]*\)/g, "").replace(/%/g, " percent") });
			});
			play(cues);
		}

		// 7. What administrators can do next
		function scene7() {
			closeResearch(); hideMessage(); spotOff();
			var steps = find("ol.steps li"), title = find("#adminTitle")[0];
			var wait = camera(aim(grow(union(box(title), box(steps[steps.length - 1])), 12), 1.2), true);
			var cues = [{ act: function () { return wait; }, say: "Last, the page suggests what school administrators can do next." }];
			steps.each(function (i, li) {
				cues.push({ act: function () { spot(box(li)); return 700; }, say: "Step " + (i + 1) + ": " + words($(li).find("b").first()) });
			});
			play(cues);
		}

		// 8. All done (storyboard frame 7)
		function scene8() {
			closeResearch(); spotOff();
			camera(aim(grow(box(find(".meaning")[0]), 10), 1.15), false);
			play([{ act: function () { return typeMessage("All done!\nHit the back button to start exploring"); },
				say: "All done! Hit the back button to start exploring, or play the guide again." }]);
		}

		var scenes = [null, scene1, scene2, scene3, scene4, scene5, scene6, scene7, scene8];


		/* =========================================================
		   MOVING BETWEEN SCENES
		   Most scenes glide the camera to the next section. The
		   finish slides up from the bottom, as in the storyboard.
		   ========================================================= */
		function show(n, slideUp) {
			stopAll();
			scene = n;
			setDots(n);
			$("#next").html(n === 8 ? "Guide Again &#8635;" : n === 7 ? "Finish" : "Next &#9654;");
			if (slideUp) {
				var H = $("#stage").height();
				$("#guide-slider").animate({ top: -H }, 350, function () {
					scenes[n]();
					$("#guide-slider").css("top", H).animate({ top: 0 }, 1000);
				});
			} else {
				scenes[n]();
			}
		}

		$("#next").on("click", function () {
			unlockSpeech();
			if (!doc) return;
			if (scene === 8) show(1);
			else show(scene + 1, scene === 7);
		});

		$("#back").on("click", function () {
			unlockSpeech();
			if (scene <= 1 || scene === 8) {
				stopAll();
				$("#guide-slider").animate({ left: $("#stage").width() }, 1000, function () { window.location = "beat-the-odds.php"; });
			} else {
				show(scene - 1);
			}
		});

		$("#sound").on("click", function () {
			soundOn = !soundOn;
			$(this).toggleClass("muted", !soundOn).attr("aria-pressed", !soundOn)
				.attr("aria-label", soundOn ? "Mute the narration" : "Turn the narration back on")
				.attr("title", soundOn ? "Mute" : "Unmute");
			if (!soundOn && window.speechSynthesis) speechSynthesis.cancel();
			else unlockSpeech();
		});

		$(document).on("keydown", function (e) {
			if (e.key === "ArrowRight") $("#next").trigger("click");
			if (e.key === "ArrowLeft") $("#back").trigger("click");
		});

		$(window).on("resize", function () { if (scene) { sizeStage(); show(scene); } });


		/* =========================================================
		   START: load the live page, then wait for "Start the guide"
		   (browsers only allow sound after a click)
		   ========================================================= */
		sizeStage();
		$("#page").one("load", function () {
			var win = this.contentWindow;
			doc = win.document;
			win.Element.prototype.scrollIntoView = function () {};
			var focus = win.HTMLElement.prototype.focus;
			win.HTMLElement.prototype.focus = function () { focus.call(this, { preventScroll: true }); };
			find("#nav, #page-hero, #banner, #status").hide();
			$(doc.documentElement).css("overflow", "hidden");

			var tries = 0;
			(function waitForChart() {
				if (rows().length >= 14 && headings().length >= 2 && find(".trend-number").first().text().match(/\d/)) {
					sizeFrame();
					$("#loading").fadeOut(300);
					camera(aim(grow(box(find(".meaning")[0]), 10), 1.15), false);
					$("#caption").html("").append($("<span>").text("A narrated, 2-minute tour of this page. Turn up your volume, then press Start."));
					$("#next").addClass("pulse");
				} else if (++tries > 60) {
					$("#loading").html('The live data didn’t load. <a href="beat-the-odds.php">Go back to the page</a>.');
				} else {
					setTimeout(waitForChart, 200);
				}
			})();
		});
		$("#page").attr("src", "beat-the-odds.php");
	});
	</script>
</body>
</html>
