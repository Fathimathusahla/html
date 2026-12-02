<html>
<body>
ELECTRICITY BILL
<table border=1>
<tr>
<th> UNITS</th>
<th> Rate per Unit </th>
</tr>
<tr>
<td> upto 100</td>
<td> 1.50 </td>
</tr>
<tr>
<td> 101-200</td>
<td> 2.50 </td>
</tr>
 <tr>
<td> 201-300</td>
<td> 4.00 </td>
</tr>
<tr>
<td> above 300</td>
<td> 5.00 </td>
</tr>
</table>
<form method="post" action="">
    units: <input name="units">
    <button type="submit">Calculate</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$units=$_POST['units']??"";
$errors=[];
if($units==="")
{
$errors[]="Units are required";
}
elseif(!is_numeric($units)||$units<0)
{
$errors[]="invalid units";
}
else
{
$units=(int)$units;	
	
    if ($units <= 100) { 
        $bill=$units*1.50;
    }
    elseif ($units<=200) {
       $bill=$units*2.50;
    }
	elseif  ($units <= 300) {
       $bill=$units*4.00;
    }
    else {
        $bill=$units*5.00;
    }
echo "total units consumed:".$units;
echo "<br>Electricity Bill:Rs.".$bill;
}
foreach($errors as $error)
{
	echo "<br>".$error;
}
}
?>
</body>
</html>
