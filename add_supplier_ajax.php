<?
// connect and login to FTP server
 error_reporting(0); 
include('connect_to_mysql.php') ;
include('session.php');
 
 $name = $_GET['name'];
 $type = $_GET['type'];
 $date = date('Y-m-d H:i:s');

$sql = "INSERT INTO was_accounts (name,total,total_limit,user_id,shop_id,status,type,notes, date_time,mobile) VALUES('$name','0','0','$uid','$UShop','open','$type','User Account Created While Adding Slip Package','$date','0')";
if ($con->query($sql) === TRUE) {
    
    $submitId = mysqli_insert_id($con);
    echo $submitId;
}else
{
	$error = $sql."----".$con->error;
	echo "$error";
}
 
?>