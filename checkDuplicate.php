<?php
// connect to the database
include('connect_to_mysql.php');
 // error_reporting(0);
 //ini_set('max_execution_time', 0); //0=NOLIMIT
set_time_limit(0);

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "abisha_designers";
//ENTER THE RELEVANT INFO BELOW ".$DB_HOST."
// backup_tables('localhost',$DB_USER,$DB_PASS,$DB_NAME,'was_account_details');
// $cars = array
//   (
//   array('id' => "12", 'name' => "Talha" ),
//   array('id' => "13", 'name' => "Usama" ),
//   array('id' => "13", 'name' => "Usama" ),
//   array('id' => "13", 'name' => "Usama" ), 
//   );
//     foreach ($cars as $key => $value) {
//     	foreach ($value as $key1 => $value1) {
//     	// if(array_key_exists('id', $value))
//     	// {
//     	// 	if(in_array("13", $value))
//     	// 	{
//     	// 		echo $key1;
//     	// 	} 

//     	// }
//     		if($key1=="id")
//     		{
//     			if($value1=="13")
//     			{
//     				echo $value1."<br/>";
//     			}
//     		}
//     	# code...
//         } 
//     	# code...
//     }


// // print_r($cars[0]);
// exit();
checkBackup('was_account_details');
// $command = "$ mysqldump -u [".$DB_USER."] -p[".$DB_PASS."] ".$DB_NAME." was_account_details > table_backup.sql";
// exec($command);
// file_put_contents("test.txt","Hello World. Testing! \r\n TC");
// echo "<br />".$command;
/* backup the db OR just a table */

function checkBackup($table)
{
	global $con;
	$checkAccountid = $checkName = $checkDetails = $checkPageno = $checkAmount = $checkType = $checkBalance = $checkUserid = $checkShopId = $checkDataType = $checkSdateTime = $checkDateTime = $checkInvoiceId = "";
	$AccArray = array();
	$count = 0;
	$sqlFetch = mysqli_query($con,"SELECT * FROM ".$table." ");
    $productCount = mysqli_num_rows($sqlFetch); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sqlFetch)){ 
        $id = $row['id'];
        $Account_id = $row['account_id'];
        $name = $row['name'];
        $details = $row['details'];
        $pageno = $row['pageno'];
        $amount = $row['amount'];
        $type = $row['type'];
        $balance = $row['balance'];
        $user_id = $row['user_id'];
        $shop_id = $row['shop_id'];
        $data_type = $row['data_type'];
        $s_date_time = $row['s_date_time'];
        $date_time = $row['date_time'];
        $invoice_id= $row['invoice_id'];
// if(($checkAccountid == "342") &&   ($details==$checkDetails)&& ($pageno==$checkPageno)&& ($amount==$checkAmount)&& ($type==$checkType)&& ($balance==$checkBalance)&& ($user_id==$checkUserid)&& ($shop_id==$checkShopId)&& ($data_type==$checkDataType)&& ($s_date_time==$checkSdateTime)&& ($date_time==$checkDateTime)&& ($invoice_id==$checkInvoiceId))
            if((($checkAccountid == "342")  || ($details==$checkDetails))   && ($pageno==$checkPageno)&& ($amount==$checkAmount)&& ($type==$checkType)&& ($balance==$checkBalance)&& ($user_id==$checkUserid)&& ($shop_id==$checkShopId)&& ($checkDataType=="qty")&& ($s_date_time==$checkSdateTime)&& ($date_time==$checkDateTime)&& ($invoice_id==$checkInvoiceId))
            {
            	echo "$id-------------------------------------$checkAccountid - $checkName $checkDetails <br/> - $checkDataType -  $checkBalance ( $checkType ) <hr/>";
            	// $sqlDelete = mysqli_query($con,"DELETE FROM ".$table." Where id = ".$id);
            	$count++;

            } else
            {
	            $AccArray = array('$Account_id' => "$id - $name - $checkType" );

            	$check ="<p id='shortage' class='text-danger'>1 (3Piece) Damage Piece From Design # :<a href='show.php?id=161&showt=nags' target='_blank'> KM-T-161 </a>  <b> Packing </b> Company   (<b> Packing </b> Company  Ky Naam ) - <a href='show.php?id=207&showt=packing_slips' target='_blank'>Packing Slip # : 207 </a> <br/> From Packing</p>";
            	if($details==$check)
            	{
            	echo "$id-- $Account_id - $name - $data_type -$checkDetails <br/>  $balance ( $checkType )  <hr/>";
            		$checkAccountid = $Account_id ;
            	$checkName = $name ;
            	$checkDetails = $details ;
            	$checkPageno = $pageno;
            	$checkAmount = $amount ;
            	$checkType = $type;
            	$checkBalance = $balance ;
            	$checkUserid = $user_id ;
            	$checkShopId = $shop_id;
            	$checkDataType = $data_type ;
            	$checkSdateTime = $s_date_time;
            	$checkDateTime = $date_time ;
            	$checkInvoiceId = $invoice_id; 
            	}
            }

         }
     }else{
     	echo "SELECT * FROM ".$table."Where id between 1 and 40000";
     	echo $sqlFetch . $con->error;
     }
     echo $count;exit();

}
function backup_tables($host,$user,$pass,$name,$tables = '*')
{
// set_time_limit(0);
	global $con;
	$link = mysql_connect($host,$user,$pass);
	mysql_select_db($name,$link);
	
	//get all of the tables
	if($tables == '*')
	{
		$tables = array();
		$result = mysql_query('SHOW TABLES');
		while($row = mysql_fetch_row($result))
		{
			$tables[] = $row[0];
		}
	}
	else
	{
		$tables = is_array($tables) ? $tables : explode(',',$tables);
	}
	$count = 0;
 
	//cycle through
	foreach($tables as $table)
	{
	$sqlFetch = mysqli_query($con,"SELECT count(id) as cc FROM ".$table);
    $productCount = mysqli_num_rows($sqlFetch); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sqlFetch)){ 
             
             $Count = $row["cc"];
             if($Count>50000)
             {
             	$countStart = ($Count - 50000);
             	$countEnds = $Count ;
             }else
             {
             	$countStart = 1;
             	$countEnds = $Count;
             }
         }
     }else{
     	$countStart = $countEnds = 1;
     }
		$result = mysql_query('SELECT * FROM '.$table.' WHERE id between '.$countStart.' AND '.$countEnds.'');
		$num_fields = mysql_num_fields($result);
		
		$return.= 'DROP TABLE '.$table.';';
		$row2 = mysql_fetch_row(mysql_query('SHOW CREATE TABLE '.$table));
		$row3 = mysql_fetch_row($table);
		$return.= "\n\n".$row2[1].";\n\n";
echo $countStart."-".$countEnds;
echo "<br/>";
		
		for ($i = 0; $i < $num_fields; $i++) 
		{
			while($row = mysql_fetch_row($result))
			{
				$return.= 'INSERT INTO '.$table.' VALUES(';
				for($j=0; $j < $num_fields; $j++) 
				{
					$row[$j] = addslashes($row[$j]);
					$row[$j] = ereg_replace("\n","\\n",$row[$j]);
					if (isset($row[$j])) 
						{ 
							if($row[$j]=="")
							{
							 
								$return.= 'DEFAULT'; 

							}else
							{
								$return.= '"'.$row[$j].'"' ; 
							}
							
						} else {
						 $return.= '""'; 
						}

					if ($j < ($num_fields-1)) 
						{ 
							$return.= ','; 
						}
				}
				$return.= ");\n";
			}
		}
		$return.="\n\n\n";
	}
	
	//save file
	$name = 'backup/db-backup-'.(md5(implode(',',$tables))).'.sql';
	;  
	if ($handle = fopen($name,'w+')) { 
     if (fwrite($handle,$return)) {
        $date = date('Y-m-d H:i:s');
		$sql = "INSERT INTO was_backup (name,date_time,status) VALUES('$name','$date','process')";
         if ($con->query($sql) === TRUE)
          { 
          	echo "Backup Succesfully 3";
           }else
           {
           	echo "error agya bai ";exit();
           }
     }
     fclose($Handle);
    }
	
	fclose($handle);
}
 
//Uncomment this below line for larger database to allow script to execute long time
// database file path

?>  