<?php
include('config.php');

// Create student info table
$tbl_stdinfo = "CREATE TABLE IF NOT EXISTS std_info (
    std_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
)";
$result = mysqli_query($myconnect, $tbl_stdinfo);
if ($result) {
    echo "Student table created successfully.<br>";
} else {
    echo "Error creating student table: " . mysqli_error($myconnect) . "<br>";
}

// Create subject info table
$tbl_subj = "CREATE TABLE IF NOT EXISTS subj (
    code VARCHAR(6) PRIMARY KEY,
    subjname VARCHAR(50) NOT NULL
)";
$subjresult = mysqli_query($myconnect, $tbl_subj);
if ($subjresult) {
    echo "Subject table created successfully.<br>";
} else {
    echo "Error creating subject table: " . mysqli_error($myconnect) . "<br>";
}

// Create result table
$tbl_result = "CREATE TABLE IF NOT EXISTS result (
    std_id INT NOT NULL,
    code VARCHAR(6) NOT NULL,
    marks INT NOT NULL,
    FOREIGN KEY (std_id) REFERENCES std_info(std_id) ON DELETE CASCADE,
    FOREIGN KEY (code) REFERENCES subj(code) ON DELETE CASCADE
)";
$resulttbl = mysqli_query($myconnect, $tbl_result);
if ($resulttbl) {
    echo "Result table created successfully.<br>";
} else {
    echo "Error creating result table: " . mysqli_error($myconnect) . "<br>";
}
?>
