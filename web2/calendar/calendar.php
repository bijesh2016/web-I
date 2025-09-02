<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<style type="text/css">
		table{
			border-collapse: collapse;
		}
	</style>
</head>
<body>
	<form action="calendar.php">
		<h3>Year&nbsp;&nbsp;&nbsp;&nbsp;</h3>
		<input type="number" name="year" required>
<br><br>
		<h3>Month</h3>
		<input type="number" name="month" required>
		<input type="submit" name="submit" value="Generate">
	</form>
<?php
if(!isset($_GET['submit'])){
	die();
}

$year=$_GET['year'];
$month=$_GET['month'];



$totalDaysInMonth=cal_days_in_month(CAL_GREGORIAN, $month, $year);
$obj=date_create($year."/".$month."/01");
$startday=date_format($obj,'w');
$_year=date_format($obj,"Y");
$_month=date_format($obj,"F");
?>
<div>
<div class='heading'>
	<h2><?php echo $_year." - ".$_month;   ?></h2>
</div>

<table>
	<TR>
		<th>SUN</th>
		<TH>MON</TH>
		<TH>TUE</TH>
		<TH>WED</TH>
		<TH>THU</TH>
		<TH>FRI</TH>
		<TH>SAT</TH>
	</TR>
	<?php
		$col=$startday;
		echo "<tr>";

		for($day=1;$day<=$totalDaysInMonth;$day++){
			$col++;			
			if($day==1 && $startday!=0){
				echo "<td colspan=$startday>&nbsp;</td>";
			}
			echo "<td>$day</td>";
			

		if($day==$totalDaysInMonth && $col%7!=0){
			$span=7-$col%7;
			echo "<td style='	background-color: #e5f0fb;color:black;' colspan=$span>&nbsp;";
		}
		if($col%7==0)
			echo "</tr><tr>";
		}
	?>

</table>
</div>
</body>
</html>