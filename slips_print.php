<?php
include('connect_to_mysql.php') ;
include('session.php');
if(isset($_GET['id']))
{
	$getBulkCode = $_GET['id'];
}else
{
	echo "Please go and Select Slips to print";die();
}
$sql = mysqli_query($con, "SELECT * FROM was_slips_print WHERE bulk_code = '".$getBulkCode."'");
$objSql = mysqli_fetch_object($sql);
// echo "<pre>"; print_r($objSql);die()
echo '<a href="slips.php?start=true" class="btn btn-md btn-success hidden-print"   > Go Back </a>';
echo '<button class="btn btn-md btn-warning  hidden-print" type="button" onclick="window.print();return false;"> Print </button>';
echo " <h2 >Bulk Code : ".$objSql->bulk_code."</h2> <hr/>";
$getDetails = json_decode($objSql->details);

echo 'SLIPS Details - Total Slips : '.$objSql->total_slips.' - <b>'.$objSql->date_created.'</b><hr/>
<table class="col-md-12 content" style="    margin-left: 32px;">
			<thead>
				<tr> 
					<th>No</th>
					<th>Slip #</th>
					<th>Type</th>
					<th>For</th>
					<th>Nag #</th>
					<th>Reciever </th>
					<th>QTY</th>
					<th>Company</th>
				</tr></thead>
				<tbody>';
foreach ($getDetails as $key => $objVal) {
	# code...
	// echo "<pre>";print_r($objVal);die();
	echo ' 
			<tr>
				<td width="10%">'.($key+1).'</td>
				<td width="10%">S-'.$objVal->slip_no.' <br/>  <img width="200px" src="uploads/nags/'.$objVal->nag_photo.'" /></td>
				<td width="10%">'.$objVal->slip.'</td>
				<td width="20%">'.$objVal->slip_type.'<b></b></td>
				<td width="10%">'.$objVal->nag_name.'</td>
				<td width="10%">'.$objVal->rec_name.'</td>
				<td width="10%">'.$objVal->piece_qty.'</td>
				<td width="20%">'.$objVal->mill_name.'</td>
			</tr>';
				
}
			echo '</tbody>
				</table>';
echo "<p style='position: absolute;
    bottom: 0;margin-top:90%'>Software Developed by WeareSpecialists - 03077003620 / 03009690764</p>";
?>

<!DOCTYPE html>
<html>
<head>
	<title>PRINT SLIPS</title>
	<!-- Bootstrap 3.3.6 -->
<link rel="stylesheet" href="http://macaobe.com/bootstrap/css/bootstrap.min.css?v=36">
<style type="text/css">
	@media print {
    .hidden-print {
       display: none !important;
     }
</style>
</head>
<body>

</body>
</html>