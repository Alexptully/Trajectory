-- Trajectory · Summary views
-- Run once in phpMyAdmin (Trajectory database, SQL tab). The data pages read these three views (through summary-view.php):
-- school-type-growth.php, beat-the-odds.php (need level) and connecticutgrowthmap.php (county).
-- They are built on ct_sat_psat_high_schools, the same table the other Trajectory pages use.
-- Each view turns the one-row-per-school table into a conclusion: which groups of schools grew the most
-- from PSAT to SAT. Growth = a school's SAT Total mean minus the same school's PSAT Total mean.
-- Averages are per school (every school counts once, no matter how many students tested).
-- % low-income is turned into 0-100 whether it was stored as a fraction (0.59) or a percent (59).
-- Comparisons use subtraction ("SAT - PSAT > 0") so they still work if scores were imported as text.
-- "> 0" checks skip schools with a missing score, whether it was imported as blank, 0 or NULL.


-- VIEW 1: growth by school type (traditional, magnet, technical, charter...)
DROP VIEW IF EXISTS growth_by_school_type;
CREATE VIEW growth_by_school_type AS
SELECT
    REPLACE(`School type (group)`, 'Public – ', '') AS SchoolType,
    COUNT(*) AS Schools,
    SUM(`SAT testers`) AS SATTesters,
    ROUND(AVG(CASE WHEN `PSAT10 Total mean` > 0 THEN `PSAT10 Total mean` END)) AS AvgPSAT10,
    ROUND(AVG(CASE WHEN `SAT Total mean` > 0 THEN `SAT Total mean` END)) AS AvgSAT,
    ROUND(AVG(CASE WHEN `SAT Total mean` > 0 AND `PSAT10 Total mean` > 0
        THEN `SAT Total mean` - `PSAT10 Total mean` END)) AS AvgGrowth10,
    ROUND(AVG(CASE WHEN `SAT Total mean` > 0 AND `PSAT11 Total mean` > 0
        THEN `SAT Total mean` - `PSAT11 Total mean` END)) AS AvgGrowth11,
    MAX(CASE WHEN `SAT Total mean` > 0 AND `PSAT10 Total mean` > 0
        THEN `SAT Total mean` - `PSAT10 Total mean` END) AS BestGrowth10
FROM ct_sat_psat_high_schools
GROUP BY `School type (group)`
ORDER BY AVG(CASE WHEN `SAT Total mean` > 0 AND `PSAT10 Total mean` > 0
    THEN `SAT Total mean` - `PSAT10 Total mean` END) DESC;


-- VIEW 2: growth by need level (share of low-income students, English learners, students with disabilities)
DROP VIEW IF EXISTS growth_by_need_level;
CREATE VIEW growth_by_need_level AS
SELECT
    `Need level (band)` AS NeedLevel,
    COUNT(*) AS Schools,
    ROUND(AVG(CASE WHEN `% low-income (free/reduced meals)` > 1 THEN `% low-income (free/reduced meals)`
        WHEN `% low-income (free/reduced meals)` > 0 THEN `% low-income (free/reduced meals)` * 100 END)) AS AvgLowIncomePct,
    ROUND(AVG(CASE WHEN `PSAT10 Total mean` > 0 THEN `PSAT10 Total mean` END)) AS AvgPSAT10,
    ROUND(AVG(CASE WHEN `SAT Total mean` > 0 THEN `SAT Total mean` END)) AS AvgSAT,
    ROUND(AVG(CASE WHEN `SAT Total mean` > 0 AND `PSAT10 Total mean` > 0
        THEN `SAT Total mean` - `PSAT10 Total mean` END)) AS AvgGrowth10,
    ROUND(100.0 * SUM(CASE WHEN `SAT Total mean` > 0 AND `PSAT10 Total mean` > 0
        AND `SAT Total mean` - `PSAT10 Total mean` > 0 THEN 1 ELSE 0 END)
        / SUM(CASE WHEN `SAT Total mean` > 0 AND `PSAT10 Total mean` > 0 THEN 1 ELSE 0 END)) AS PctSchoolsGrew
FROM ct_sat_psat_high_schools
GROUP BY `Need level (band)`
ORDER BY CASE `Need level (band)`
    WHEN 'Lower need' THEN 1
    WHEN 'Moderate need' THEN 2
    WHEN 'High need' THEN 3
    ELSE 4 END;


-- VIEW 3: growth by county, with the county's top-growth school
DROP VIEW IF EXISTS growth_by_county;
CREATE VIEW growth_by_county AS
SELECT
    c.`County` AS County,
    COUNT(*) AS Schools,
    SUM(c.`SAT testers`) AS SATTesters,
    ROUND(AVG(CASE WHEN c.`SAT Total mean` > 0 THEN c.`SAT Total mean` END)) AS AvgSAT,
    ROUND(AVG(CASE WHEN c.`SAT Total mean` > 0 AND c.`PSAT10 Total mean` > 0
        THEN c.`SAT Total mean` - c.`PSAT10 Total mean` END)) AS AvgGrowth10,
    ROUND(AVG(CASE WHEN c.`SAT Total mean` > 0 AND c.`PSAT11 Total mean` > 0
        THEN c.`SAT Total mean` - c.`PSAT11 Total mean` END)) AS AvgGrowth11,
    (SELECT s.`School` FROM ct_sat_psat_high_schools s
        WHERE s.`County` = c.`County` AND s.`SAT Total mean` > 0 AND s.`PSAT10 Total mean` > 0
        ORDER BY s.`SAT Total mean` - s.`PSAT10 Total mean` DESC LIMIT 1) AS TopGrowthSchool
FROM ct_sat_psat_high_schools c
GROUP BY c.`County`
ORDER BY AVG(CASE WHEN c.`SAT Total mean` > 0 AND c.`PSAT10 Total mean` > 0
    THEN c.`SAT Total mean` - c.`PSAT10 Total mean` END) DESC;
