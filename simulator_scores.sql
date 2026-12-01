-- Trajectory · SAT Simulator
-- Run once in phpMyAdmin (Trajectory database) to turn on "You vs. other Trajectory testers".
-- simulator.php works without it; attempts are then kept in each visitor's browser only.

CREATE TABLE IF NOT EXISTS simulator_scores (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    ERW INT NOT NULL,
    Math INT NOT NULL,
    Total INT NOT NULL,
    TakenAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
