<html>
<body>
<h2>Shopping Discount Calculator</h2>
<form method="post" action="">
product Name:<input name="name"><br><br>
Amount:<input type="number" name="amount"><br><br>
<button type="submit"name="submit">Calculate</button>
</form>
<?php
if(isset($_POST['submit']))
{
$name=$_POST['name'];
$amount=(float)$_POST['amount'];
if($amount >=5000)
{
$discount=$amount*20/100;
}
elseif($amount >=3000)
{
$discount=$amount*15/100;
}
elseif($amount >=1000)
{
$discount=$amount*10/100;
}
else
{
$discount=0;
}
$final=$amount-$discount;
echo "Product Name:",$name;
echo "<br>Orginal Amount:Rs.".$amount;
echo "<br>Discount:Rs.".$discount;
echo "<br>Final Amount:Rs.".$final;
}
?>
</body>
</html>

