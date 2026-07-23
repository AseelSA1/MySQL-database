<?php
$servername = "";
$username = "";
$password = "";
$dbname = "";
$name = $_GET['Name']; 
$age  = $_GET['Age'];  

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!empty($name) && !empty($age)) {
    $sql_insert = "INSERT INTO user (name, age) VALUES ('$name', '$age')";
    $conn->query($sql_insert);
}

$sql = "SELECT id, name, age FROM user";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    
    // 2. بداية رسم الجدول
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
            </tr>";

    // 3. طباعة كل سجل داخل صف في الجدول
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["age"] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>