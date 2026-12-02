<html>
<body>
<h2>GST Calculator</h2>
<form method="post" action="">
product Name:<input name="name"><br><br>
Amount:<input type="number" name="amount"><br><br>
GST Percentage:<input type="number" name="gst"><br><br>
<button type="submit"name="submit">Calculate</button>
</form>
<?php
if(isset($_POST['submit']))
{
$name=$_POST['name'];
$amount=(float)$_POST['amount'];
$gst=(float)$_POST['gst'];
$gstamount=$amount*$gst/100;
$final=$amount+$gstamount;
echo "Product Name:",$name;
echo "<br>Orginal Amount:Rs.".$amount;
echo "<br>gst amount:Rs.".$gstamount;
echo "<br>Final Amount:Rs.".$final;
}
?>
</body>
</html>
