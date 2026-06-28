<?php  
 
  
// Place db host name. Sometimes "localhost" but  
// sometimes looks like this: >>      ???mysql??.someserver.net 
$db_host = "localhost"; 
// Place the username for the MySQL database here 
$db_username = "betttqqh_talha";  
// Place the password for the MySQL database here 
$db_pass = "Looklikelance4";  
// Place the name for the MySQL database here 
$db_name = "betttqqh_bill_auto"; 

// Run the actual connection here  
$con = mysqli_connect("$db_host","$db_username","$db_pass");
mysqli_select_db($con, "$db_name") or die ("nos database");              
?>