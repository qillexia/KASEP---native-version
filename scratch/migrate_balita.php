<?php
require 'config/database.php';

echo "Adding 'lingkungan' column to 'balita' table...\n";

// Check if column exists
$check = $conn->query("SHOW COLUMNS FROM balita LIKE 'lingkungan'");
if ($check->num_rows == 0) {
    $conn->query("ALTER TABLE balita ADD COLUMN lingkungan VARCHAR(50) AFTER alamat");
    echo "Column 'lingkungan' added.\n";
} else {
    echo "Column 'lingkungan' already exists.\n";
}

// Populate data
echo "Populating data...\n";

// Set some to Lingkungan Subur and some to Lingkungan Mukti
$conn->query("UPDATE balita SET lingkungan = 'Lingkungan Subur' WHERE id_balita % 2 = 0");
$conn->query("UPDATE balita SET lingkungan = 'Lingkungan Mukti' WHERE id_balita % 2 != 0");

// Also update alamat to be more specific if it was just "Desa Windusengkahan"
$conn->query("UPDATE balita SET alamat = 'Kel. Windusengkahan' WHERE alamat = 'Desa Windusengkahan' OR alamat = ''");

echo "Done!";
?>
