<html>
<head>
    <title>Student Details</title>
</head>
<body>
<h2>LIST OF CRICKET PLAYERS</h2>
<?php
$students = array("KOHLI", "ROHITH", "SACHIN", "DHONI");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>PLAYERS NAME</th>";
echo "</tr>";
for ($i = 0; $i < count($students); $i++)
{
    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>" . $students[$i] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
</body> 
</html>
