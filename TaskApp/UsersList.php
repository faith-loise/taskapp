<?php
$servername = "localhost";
$username = "root";      
$password = "";          
$dbname = "task_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Select users, ordered alphabetically by firstname
$sql = "SELECT id, firstname, lastname, email FROM users ORDER BY firstname ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>Numbered List of Registered Users</h2>";
  echo "<ol>";
  while($row = $result->fetch_assoc()) {
    echo "<li>" . $row["firstname"]. " " . $row["lastname"]. " (" . $row["email"]. ")</li>";
  }
  echo "</ol>";
} else {
  echo "0 results";
}

$conn->close();
?>
