<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Trajectory | Guide Me</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css?v=7">
	<style>
		/* ===== GUIDE ME: interactive walkthrough of beat-the-odds.php ===== */
		body { overflow: hidden; }

		/* blue bar with the back arrow, the message and next / finish */
		#guide-bar { position: relative; z-index: 5; background-color: #0b48b8; color: white; font-family: "Inter", Arial, sans-serif; }
		#guide-bar .container { position: relative; min-height: 84px; }
		#back, #next { position: absolute; top: 24px; background: none; border: 0; color: white; font-family: inherit; cursor: pointer; padding: 6px 4px; }
		#back { left: 0; font-size: 28px; line-height: 28px; }
		#next { right: 0; font-size: 17px; font-weight: 500; }
		#back:hover, #next:hover { opacity: .75; }
		#again { position: absolute; right: 0; top: 76px; display: none; color: #0b48b8; cursor: pointer; }
		#message { display: none; white-space: pre-line; padding: 78px 0 36px 0; font-size: 32px; font-weight: 500; line-height: 1.25; }

		/* the stage shows the live page inside an iframe; the "camera" zooms into it */
		#stage { position: relative; overflow: hidden; background-color: #f5f7fb; }
		#slider { position: absolute; left: 0; top: 0; width: 100%; height: 100%; }
		#camera { position: absolute; left: 0; top: 0; transform-origin: 0 0; }
		#page { display: block; width: 1200px; height: 2000px; border: 0; pointer-events: none; background: white; }

		/* explanation box and mouse pointer from the storyboard */
		#callout { position: absolute; z-index: 4; display: none; width: 300px; background: white; border: 1.5px solid #0b48b8; border-radius: 4px;
			padding: 14px 16px; font-family: "Inter", Arial, sans-serif; font-size: 16px; line-height: 1.4; color: #111111; box-shadow: 0 8px 24px rgba(0,0,0,.12); }
		#pointer { position: absolute; z-index: 4; display: none; width: 30px; height: 30px; }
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
			<button id="next" type="button">next</button>
			<a id="again" class="button-white">Guide Again</a>
			<div id="message" aria-live="polite"></div>
		</div>
	</div>

	<!-- STAGE: the live "Who grew more than predicted?" page, zoomed in step by step -->
	<div id="stage">
		<div id="slider">
			<div id="camera"><iframe id="page" scrolling="no" tabindex="-1" title="Who grew more than predicted? page"></iframe></div>
		</div>
		<div id="callout" role="note"></div>
		<svg id="pointer" viewBox="0 0 30 30" aria-hidden="true"><path d="M3 2 L3 25 L9 19 L13 28 L17 26 L13 17 L22 17 Z" fill="white" stroke="#111111" stroke-width="1.6" stroke-linejoin="round"/></svg>
		<div id="loading">Loading the live data&hellip;</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script>
	$(function () {

		/* ---------- SET UP ---------- */
		var frame = 2;          // the storyboard starts here (frame 1 is the Guide Me button on beat-the-odds.php)
		var busy = false;       // true while a slide transition is running
		var timers = [];        // setTimeout ids for the current frame, cleared when the frame changes
		var doc = null;         // the live page's document inside the iframe
		var view = { s: 1, tx: 0, ty: 0 };   // current camera zoom and position

		$("#callout, #pointer").hide();

		function later(fn, ms) { timers.push(setTimeout(fn, ms)); }
		function clearTimers() { $.each(timers, function (i, t) { clearTimeout(t); }); timers = []; }

		// the stage fills the window below the blue bar
		function sizeStage() {
			var h = Math.max(420, $(window).height() - $("#stage").offset().top);
			$("#stage").height(h);
		}

		// keep the iframe as tall as the page inside it, so it never scrolls on its own
		function sizeFrame() {
			if (!doc) return;
			$("#page").height(doc.documentElement.scrollHeight);
		}

		// position of an element inside the live page
		function box(el) {
			var r = el.getBoundingClientRect();
			return { x: r.left, y: r.top, w: r.width, h: r.height };
		}
		function union(a, b) {
			var x = Math.min(a.x, b.x), y = Math.min(a.y, b.y);
			return { x: x, y: y, w: Math.max(a.x + a.w, b.x + b.w) - x, h: Math.max(a.y + a.h, b.y + b.h) - y };
		}

		// work out the zoom that fits a box into the stage
		function aim(r, maxScale) {
			var W = $("#stage").width(), H = $("#stage").height(), pad = 28;
			var s = Math.min((W - pad * 2) / r.w, (H - pad * 2) / r.h, maxScale);
			return { s: s, tx: (W - r.w * s) / 2 - r.x * s, ty: pad - r.y * s };
		}
		function setCamera(v) {
			view = v;
			$("#camera").css("transform", "translate(" + v.tx + "px," + v.ty + "px) scale(" + v.s + ")");
		}
		// a point on the live page, in stage coordinates
		function onStage(x, y) { return { x: view.tx + x * view.s, y: view.ty + y * view.s }; }

		// mouse pointer glides in, then the explanation box fades in next to it
		function showPointer(p, text) {
			var W = $("#stage").width(), H = $("#stage").height();
			$("#pointer").stop(true).css({ left: W - 40, top: H - 40 }).show()
				.animate({ left: p.x, top: p.y }, 800);
			later(function () {
				var cw = Math.min(300, W - 32);
				var left = p.x + 26, top = p.y + 30;
				if (left + cw > W - 16) left = Math.max(16, p.x - cw - 16);
				if (top + 140 > H) top = Math.max(16, p.y - 150);
				$("#callout").css({ left: left, top: top, width: cw }).text(text).fadeIn(400);
			}, 1000);
		}

		// the bar shows a big message on frames 2 and 7, and is slim on frames 3 to 6
		function barMessage(text) {
			if (text) { $("#message").text(text).slideDown(400, sizeStage); }
			else { $("#message").slideUp(400, sizeStage); }
		}

		// the page's elements we point at
		function rows() { return $(doc).find("#chart .chart-row"); }
		function headings() { return $(doc).find("#chart h3"); }
		// the top of the chart at normal size: the controls and the first few schools
		function overview() {
			var r = box($(doc).find("main section").first()[0]);
			r.h = Math.min(r.h, box(rows()[4]).y - r.y);
			return r;
		}
		function closeResearch() { $(doc).find("#research").prop("hidden", true); sizeFrame(); }


		/* ---------- THE FRAMES (one function each, as in the storyboard) ---------- */

		// Frame 2: "Let's explore the Who Grew More Than Predicted page!"
		function frame2() {
			closeResearch();
			barMessage("Let's explore the\nWho Grew More Than Predicted page!");
			$("#next").text("next").show(); $("#again").hide();
			setCamera(aim(overview(), 1));
		}

		// Frame 3: the Highest differences section
		function frame3() {
			closeResearch();
			barMessage(null);
			$("#next").text("next").show(); $("#again").hide();
			setCamera(aim(union(box(headings()[0]), box(rows()[6])), 1.5));
			later(function () {
				var bar = $(rows()[1]).find(".bar")[0], b = box(bar);
				showPointer(onStage(b.x + b.w * 0.5, b.y + b.h), "The Highest differences section shows the schools that grew the most beyond their predicted PSAT-to-SAT gain.");
			}, 200);
		}

		// Frame 4: the Lowest differences section
		function frame4() {
			closeResearch();
			barMessage(null);
			$("#next").text("next").show(); $("#again").hide();
			var h = headings()[1], first = rows().index($(h).nextAll(".chart-row").first());
			setCamera(aim(union(box(h), box(rows()[first + 6])), 1.5));
			later(function () {
				var bar = $(rows()[first + 1]).find(".bar")[0], b = box(bar);
				showPointer(onStage(b.x + b.w * 0.5, b.y + b.h), "The Lowest differences section shows the schools that fell furthest short of their predicted gain.");
			}, 200);
		}

		// Frame 5: what each row tells you
		function frame5() {
			closeResearch();
			barMessage(null);
			$("#next").text("next").show(); $("#again").hide();
			var names = union(box(headings()[0]), box($(rows()[3]).children().first()[0]));
			setCamera(aim(names, 2.2));
			later(function () {
				var info = box($(rows()[0]).find(".school-info")[0]);
				showPointer(onStage(info.x + info.w * 0.75, info.y + info.h), "Each row shows where the school is, its % of students from low-income backgrounds, its predicted PSAT-to-SAT gain and its actual gain.");
			}, 200);
		}

		// Frame 6: research notes for a school (opens Marine Science Magnet, the top school)
		function frame6() {
			barMessage(null);
			$("#next").text("finish").show(); $("#again").hide();
			var button = $(doc).find("#chart .school-name").filter(function () {
				return $(this).text() === "Marine Science Magnet High School";
			}).first();
			if (!button.length) button = $(doc).find("#chart .school-name").first();
			button.trigger("click");
			sizeFrame();
			var panel = box($(doc).find("#research")[0]);
			panel.h = Math.min(panel.h, 560);
			setCamera(aim(panel, 1.3));
			later(function () {
				var item = box($(doc).find("#researchText li")[1] || $(doc).find("#researchTitle")[0]);
				showPointer(onStage(item.x + Math.min(item.w * 0.45, 360), item.y + item.h * 0.5), "For schools we researched, click the name to see what they offer students: courses, test prep, financial help, academic support, learning tools, college counseling and more.");
			}, 200);
		}

		// Frame 7: "All done! Hit the back button to start exploring"
		function frame7() {
			closeResearch();
			barMessage("All done!\nHit the back button to start exploring");
			$("#next").hide(); $("#again").show();
			setCamera(aim(overview(), 1));
		}

		var frames = { 2: frame2, 3: frame3, 4: frame4, 5: frame5, 6: frame6, 7: frame7 };


		/* ---------- TRANSITIONS ---------- */

		// slide out, set up the next frame off-screen, then slide it in over 1 second
		// direction: "left" = new frame comes from the right, "right" = from the left, "up" = from the bottom
		function goTo(n, direction) {
			if (busy || !doc) return;
			busy = true;
			clearTimers();
			$("#callout").stop(true, true).fadeOut(150);
			$("#pointer").stop(true).hide();
			var W = $("#stage").width(), H = $("#stage").height();
			var out = { left: 0, top: 0 }, start = { left: 0, top: 0 };
			if (direction === "left") { out.left = -W; start.left = W; }
			if (direction === "right") { out.left = W; start.left = -W; }
			if (direction === "up") { out.top = -H; start.top = H; }
			$("#slider").animate(out, 350, function () {
				frame = n;
				frames[n]();
				$("#slider").css(start).animate({ left: 0, top: 0 }, 1000, function () { busy = false; });
			});
		}

		$("#next").on("click", function () {
			if (frame < 6) goTo(frame + 1, "left");
			else if (frame === 6) goTo(7, "up");          // "finish" slides in from the bottom
		});

		$("#back").on("click", function () {
			if (frame === 2 || frame === 7) {
				// leave the guide: slide left to right, then return to the live page
				clearTimers();
				$("#callout, #pointer").hide();
				$("#slider").animate({ left: $("#stage").width() }, 1000, function () { window.location = "beat-the-odds.php"; });
			} else {
				goTo(frame - 1, "right");
			}
		});

		$("#again").on("click", function () { goTo(2, "left"); });

		$(document).on("keydown", function (e) {
			if (e.key === "ArrowRight" && $("#next").is(":visible")) $("#next").trigger("click");
			if (e.key === "ArrowLeft") $("#back").trigger("click");
		});

		$(window).on("resize", function () { sizeStage(); if (doc && !busy) { clearTimers(); $("#callout, #pointer").hide(); frames[frame](); } });


		/* ---------- START: wait for the live page and its chart ---------- */
		sizeStage();
		$("#page").one("load", function () {
			var win = this.contentWindow;
			doc = win.document;
			// keep the live page from scrolling the guide when it opens research notes
			win.Element.prototype.scrollIntoView = function () {};
			var focus = win.HTMLElement.prototype.focus;
			win.HTMLElement.prototype.focus = function () { focus.call(this, { preventScroll: true }); };
			// show only the data part of the page
			$(doc).find("#nav, #page-hero, #banner").hide();
			$(doc.documentElement).css("overflow", "hidden");

			var tries = 0;
			(function waitForChart() {
				if (rows().length >= 14 && headings().length >= 2) {
					sizeFrame();
					$("#loading").fadeOut(300);
					frame2();
				} else if (++tries > 50 || $(doc).find("#status").is(":visible")) {
					$("#loading").html('The live data didn’t load. <a href="beat-the-odds.php">Go back to the page</a>.');
				} else {
					setTimeout(waitForChart, 200);
				}
			})();
		});
		$("#page").attr("src", "beat-the-odds.php");   // load the live page after the guide is listening for it
	});
	</script>
</body>
</html>
