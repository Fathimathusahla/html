<html>
<body>
<h2>Employee salary Calculator</h2>
<form method="post" action="">
Employee Name:<input name="name"><br><br>
Basic salary:<input type="number" name="basic"><br><br>
Allowance:<input type="number" name="allowance"><br><br>
Deduction:<input type="number" name="deduction"><br><br>
<button type="submit"name="submit">Calculate</button>
</form>

<?php
if(isset($_POST['submit']))
{
$name=$_POST['name'];
$basic=(float)$_POST['basic'];
$allowance=(float)$_POST['allowance'];
$deduction=(float)$_POST['deduction'];


$total=$basic+$allowance;

$salary=$total-$deduction;

echo "Employee Name:",$name;
echo "<br>Basic salary:Rs.".$basic;
echo "<br>Allowance:Rs.".$allowance;
echo "<br>Deduction:Rs.".$deduction;
echo "<br>Total salary:Rs.".$salary;
}
?>
</body>
</html>
