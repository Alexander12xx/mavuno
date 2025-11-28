<?php

// Enable error reporting

error_reporting(E_ALL);

ini_set('display_errors', 1);

// Database configuration

$servername = "sql103.infinityfree.com";

$username = "if0_39957543";

$password = "K5J6omBgpx5wCQ9";

$dbname = "if0_39957543_mavuno_farm";

// Create connection

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection

if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}

echo "<h2>Database Structure Check</h2>";

// Check users table

echo "<h3>Users Table Structure:</h3>";

$result = $conn->query("DESCRIBE users");

if ($result) {

    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . $row['Field'] . "</td>";

        echo "<td>" . $row['Type'] . "</td>";

        echo "<td>" . $row['Null'] . "</td>";

        echo "<td>" . $row['Key'] . "</td>";

        echo "<td>" . $row['Default'] . "</td>";

        echo "<td>" . $row['Extra'] . "</td>";

        echo "</tr>";

    }

    echo "</table>";

} else {

    echo "Error describing users table: " . $conn->error;

}

// Check orders table

echo "<h3>Orders Table Structure:</h3>";

$result = $conn->query("DESCRIBE orders");

if ($result) {

    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        echo "<td>" . $row['Field'] . "</td>";

        echo "<td>" . $row['Type'] . "</td>";

        echo "<td>" . $row['Null'] . "</td>";

        echo "<td>" . $row['Key'] . "</td>";

        echo "<td>" . $row['Default'] . "</td>";

        echo "<td>" . $row['Extra'] . "</td>";

        echo "</tr>";

    }

    echo "</table>";

} else {

    echo "Error describing orders table: " . $conn->error;

}

// Check sample data

echo "<h3>Sample Users Data:</h3>";

$result = $conn->query("SELECT * FROM users LIMIT 5");

if ($result && $result->num_rows > 0) {

    echo "<table border='1'><tr>";

    while ($field = $result->fetch_field()) {

        echo "<th>" . $field->name . "</th>";

    }

    echo "</tr>";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>";

        foreach ($row as $value) {

            echo "<td>" . htmlspecialchars($value) . "</td>";

        }

        echo "</tr>";

    }

    echo "</table>";

} else {

    echo "No users found or error: " . $conn->error;

}

$conn->close();

?>