-- Trajectory · Summary views
-- Run once in phpMyAdmin (aptully_Trajectory database, SQL tab). The data pages read these four views (through summary-view.php):
-- school-type-growth.php, beat-the-odds.php (need level, and need level by class) and connecticutgrowthmap.php (county).
-- Views 1 to 3 are built on ct_sat_psat_high_schools, the same table the other Trajectory pages use.
-- View 4 JOINs that table to ct_sat_psat_all_years, so import ct_sat_psat_all_years.sql first.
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


-- VIEW 4: does the need-level pattern hold for another class? (JOIN of both tables)
-- ct_sat_psat_high_schools gives each school's need level; ct_sat_psat_all_years gives its scores for every class.
-- The scores table is joined four times: PSAT 11 and SAT for the Class of 2019, then for the Class of 2020.
-- An inner JOIN only keeps schools that have all four scores, so both classes compare the same schools.
DROP VIEW IF EXISTS growth_by_class;
CREATE VIEW growth_by_class AS
SELECT
    s.need_level_band AS NeedLevel,
    COUNT(*) AS Schools,
    ROUND(AVG(psat19.total_mean)) AS PSAT2019,
    ROUND(AVG(sat19.total_mean)) AS SAT2019,
    ROUND(AVG(sat19.total_mean - psat19.total_mean)) AS Growth2019,
    ROUND(AVG(psat20.total_mean)) AS PSAT2020,
    ROUND(AVG(sat20.total_mean)) AS SAT2020,
    ROUND(AVG(sat20.total_mean - psat20.total_mean)) AS Growth2020
FROM ct_sat_psat_high_schools s
JOIN ct_sat_psat_all_years psat19
    ON psat19.school = s.school AND psat19.graduating_class = 'Class of 2019' AND psat19.grade = '11'
JOIN ct_sat_psat_all_years sat19
    ON sat19.school = s.school AND sat19.graduating_class = 'Class of 2019' AND sat19.grade = '11-12'
JOIN ct_sat_psat_all_years psat20
    ON psat20.school = s.school AND psat20.graduating_class = 'Class of 2020' AND psat20.grade = '11'
JOIN ct_sat_psat_all_years sat20
    ON sat20.school = s.school AND sat20.graduating_class = 'Class of 2020' AND sat20.grade = '11-12'
GROUP BY s.need_level_band
ORDER BY CASE s.need_level_band
    WHEN 'Lower need' THEN 1
    WHEN 'Moderate need' THEN 2
    WHEN 'High need' THEN 3
    ELSE 4 END;
