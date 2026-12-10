-- Trajectory · Summary views
-- Run once in phpMyAdmin (aptully_Trajectory database, SQL tab). The data pages read these three views (through summary-view.php):
-- school-type-growth.php, beat-the-odds.php (need level) and connecticutgrowthmap.php (county).
-- They are built on ct_sat_psat_high_schools, the same table the other Trajectory pages use.
-- Each view turns the one-row-per-school table into a conclusion: which groups of schools grew the most
-- from PSAT to SAT. Growth = a school's SAT total mean minus the same school's PSAT total mean.
-- Averages are per school (every school counts once, no matter how many students tested).
-- AVG skips NULLs, so schools with a missing PSAT score are left out of the growth averages automatically.
-- The score columns are UNSIGNED, so both sides of each subtraction use CAST(... AS SIGNED);
-- without it, a school whose score went down would cause an "out of range" error.


-- VIEW 1: growth by school type (traditional, magnet, technical, charter...)
DROP VIEW IF EXISTS growth_by_school_type;
CREATE VIEW growth_by_school_type AS
SELECT
    REPLACE(school_type_group, 'Public – ', '') AS SchoolType,
    COUNT(*) AS Schools,
    SUM(sat_testers) AS SATTesters,
    ROUND(AVG(psat10_total_mean)) AS AvgPSAT10,
    ROUND(AVG(sat_total_mean)) AS AvgSAT,
    ROUND(AVG(CAST(sat_total_mean AS SIGNED) - CAST(psat10_total_mean AS SIGNED))) AS AvgGrowth10,
    ROUND(AVG(CAST(sat_total_mean AS SIGNED) - CAST(psat11_total_mean AS SIGNED))) AS AvgGrowth11,
    MAX(CAST(sat_total_mean AS SIGNED) - CAST(psat10_total_mean AS SIGNED)) AS BestGrowth10
FROM ct_sat_psat_high_schools
GROUP BY school_type_group
ORDER BY AVG(CAST(sat_total_mean AS SIGNED) - CAST(psat10_total_mean AS SIGNED)) DESC;


-- VIEW 2: growth by need level (based on the share of low-income students: under 30%, 30% to under 60%, 60% or more)
DROP VIEW IF EXISTS growth_by_need_level;
CREATE VIEW growth_by_need_level AS
SELECT
    need_level_band AS NeedLevel,
    COUNT(*) AS Schools,
    ROUND(AVG(pct_low_income) * 100) AS AvgLowIncomePct,
    ROUND(AVG(psat10_total_mean)) AS AvgPSAT10,
    ROUND(AVG(sat_total_mean)) AS AvgSAT,
    ROUND(AVG(CAST(sat_total_mean AS SIGNED) - CAST(psat10_total_mean AS SIGNED))) AS AvgGrowth10,
    ROUND(100 * SUM(sat_total_mean > psat10_total_mean) / COUNT(psat10_total_mean)) AS PctSchoolsGrew
FROM ct_sat_psat_high_schools
GROUP BY need_level_band
ORDER BY CASE need_level_band
    WHEN 'Lower need' THEN 1
    WHEN 'Moderate need' THEN 2
    WHEN 'High need' THEN 3
    ELSE 4 END;


-- VIEW 3: growth by county, with the county's top-growth school
DROP VIEW IF EXISTS growth_by_county;
CREATE VIEW growth_by_county AS
SELECT
    c.county AS County,
    COUNT(*) AS Schools,
    SUM(c.sat_testers) AS SATTesters,
    ROUND(AVG(c.sat_total_mean)) AS AvgSAT,
    ROUND(AVG(CAST(c.sat_total_mean AS SIGNED) - CAST(c.psat10_total_mean AS SIGNED))) AS AvgGrowth10,
    ROUND(AVG(CAST(c.sat_total_mean AS SIGNED) - CAST(c.psat11_total_mean AS SIGNED))) AS AvgGrowth11,
    (SELECT s.school FROM ct_sat_psat_high_schools s
        WHERE s.county = c.county AND s.psat10_total_mean IS NOT NULL
        ORDER BY CAST(s.sat_total_mean AS SIGNED) - CAST(s.psat10_total_mean AS SIGNED) DESC LIMIT 1) AS TopGrowthSchool
FROM ct_sat_psat_high_schools c
GROUP BY c.county
ORDER BY AVG(CAST(c.sat_total_mean AS SIGNED) - CAST(c.psat10_total_mean AS SIGNED)) DESC;
