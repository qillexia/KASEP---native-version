<?php
require 'config/database.php';

echo "Updating database...\n";

// Update Status Gizi
$q1 = "UPDATE pemeriksaan SET status_gizi = 'Normal' WHERE status_gizi = '0' OR status_gizi = ''";
$conn->query($q1);
echo "Set all empty to Normal\n";

// Give some variety
$q2 = "UPDATE pemeriksaan SET status_gizi = 'Gizi Kurang' WHERE status_gizi = 'Normal' LIMIT 4";
$conn->query($q2);
echo "Set some to Gizi Kurang\n";

$q3 = "UPDATE pemeriksaan SET status_gizi = 'Gizi Buruk' WHERE status_gizi = 'Normal' LIMIT 1";
$conn->query($q3);
echo "Set some to Gizi Buruk\n";

echo "Done!";
?>
