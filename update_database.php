<?php
require_once 'config/database.php';

echo "<h2>Update Database - Menambahkan Kolom Rating dan Tahun</h2>";

try {
    // Menambahkan kolom rating
    $sql1 = "ALTER TABLE film ADD COLUMN rating VARCHAR(10) DEFAULT 'N/A' AFTER poster";
    if ($conn->query($sql1) === TRUE) {
        echo "<p style='color: green;'>✓ Kolom 'rating' berhasil ditambahkan</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Kolom 'rating' sudah ada atau error: " . $conn->error . "</p>";
    }
    
    // Menambahkan kolom tahun
    $sql2 = "ALTER TABLE film ADD COLUMN tahun INT DEFAULT 2024 AFTER rating";
    if ($conn->query($sql2) === TRUE) {
        echo "<p style='color: green;'>✓ Kolom 'tahun' berhasil ditambahkan</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Kolom 'tahun' sudah ada atau error: " . $conn->error . "</p>";
    }
    
    // Update data yang sudah ada dengan nilai default
    $sql3 = "UPDATE film SET rating = 'N/A' WHERE rating IS NULL";
    if ($conn->query($sql3) === TRUE) {
        echo "<p style='color: green;'>✓ Data rating berhasil diupdate dengan nilai default</p>";
    }
    
    $sql4 = "UPDATE film SET tahun = 2024 WHERE tahun IS NULL";
    if ($conn->query($sql4) === TRUE) {
        echo "<p style='color: green;'>✓ Data tahun berhasil diupdate dengan nilai default</p>";
    }
    
    echo "<br><p style='color: blue;'><strong>Update database selesai!</strong></p>";
    echo "<p>Silakan hapus file ini setelah selesai digunakan.</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

$conn->close();
?> 