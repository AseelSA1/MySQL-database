<?php
$servername = "sql301.infinityfree.com";
$username = "if0_42442754";
$password = "awRjfWfNFz";
$dbname = "if0_42442754_big";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, id, name FROM user";
// Execute the SQL query
$result = $conn->query($sql);

// Process the result set
if ($result->num_rows > 0) {
  // Output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id"]. " - Name: " . $row["id"]. " " . $row["name"]. "<br>";
  }
} else {
  echo "0 results";
}

$conn->close();
?>