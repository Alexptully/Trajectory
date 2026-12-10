<?php
/*
	Shared by the data pages (school-type-growth.php, beat-the-odds.php, connecticutgrowthmap.php).
	Each page ends with a summary table. This file reads one summary VIEW from the database
	(see trajectory_views.sql) and gives back its rows as a list.
	The views already do the math (COUNT, SUM, AVG of SAT minus PSAT), so the tables show conclusions, not raw rows.
*/

function getsummary($viewname) {
    // newer PHP stops the whole page on any SQL error; this makes a failed query
    // just return false instead, so the rest of the page still loads if the views are missing
    mysqli_report(MYSQLI_REPORT_OFF);

    // same database login as the other Trajectory pages
    $mysql = @new mysqli('webdev.iyaserver.com', 'aptully_guest', 'ThisIsThePassword', 'aptully_Trajectory');
    if($mysql->connect_errno) {
        return array();
    }
    $mysql->set_charset('utf8mb4');

    $rows = array();
    $sql = "SELECT * FROM $viewname";
    $results = $mysql->query($sql);

    if(!$results) {
        // put the error into a comment block of the webpage
        echo "<!-- SQL error: " . $mysql->error . " running query: $sql -->";
    } else {
        echo "<!-- SQL: $sql -->";
        while( $currentrow = $results->fetch_assoc() ) {
            $rows[] = $currentrow;
        }
    }

    $mysql->close();
    return $rows;
}

// shows growth as +92 (or -12)
function withsign($number) {
    $number = intval($number);
    return ($number > 0 ? "+" : "") . $number;
}
?>
