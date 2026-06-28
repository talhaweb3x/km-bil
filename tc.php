<?php
// connect to the database
include('connect_to_mysql.php');
include('session.php');
 
for($i=0;$i<10;$i++)
{
	echo $i.'<hr/>';
$a1 = mysqli_query($con,"INSERT INTO was_backup(name,date_time,media,status,user_id,shop_id) VALUES('sdsd".$i."','2018-02-25 15:52:11',null,'process','1','1')");
	    sleep(1); // this should halt for 3 seconds for every loop

}
die();
    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);
 
$a2 = mysqli_query($con,"INSERT INTO was_backup(name,date_time,media,status,user_id,shop_id) VALUES('2222222','2018-02-25 15:52:11',null,'process','1','1')");
print_r($a2);
if ($a1 && $a2) {
	echo "yaay";
    // mysql_query("COMMIT");

	mysqli_commit($con);

	// mysqli_rollback($con);
} else {       
echo "noo".$a2."   -- ".$con->error;die(); 
    mysqli_query($con,"ROLLBACK");
}
die();
 error_reporting(0);
 //ini_set('max_execution_time', 0); //0=NOLIMIT
set_time_limit(0);

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "abisha_designers";
//ENTER THE RELEVANT INFO BELOW ".$DB_HOST."
backup_tables('localhost',$DB_USER,$DB_PASS,$DB_NAME);
// $command = "$ mysqldump -u [".$DB_USER."] -p[".$DB_PASS."] ".$DB_NAME." was_account_details > table_backup.sql";
// exec($command);
// file_put_contents("test.txt","Hello World. Testing! \r\n TC");
// echo "<br />".$command;
/* backup the db OR just a table */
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
	// $sqlFetch = mysqli_query($con,"SELECT id as cc FROM ".$table." order by id ASC");
 //    $productCount = mysqli_num_rows($sqlFetch); // count the output amount
 //    if ($productCount > 0) {
 //        while($row = mysqli_fetch_array($sqlFetch)){ 
             
 //             $Count = $row["cc"];
 //             if($Count>50000)
 //             {
 //             	$countStart = ($Count - 50000);
 //             	$countEnds = $Count ;
 //             }else
 //             {
 //             	$countStart = 1;
 //             	$countEnds = $Count;
 //             }
 //         }
 //     }else{
 //     	$countStart = $countEnds = 1;
 //     }
		$result = mysql_query('SELECT * FROM '.$table);
		$num_fields = mysql_num_fields($result);
		
		$return.= 'DROP TABLE '.$table.';';
		$row2 = mysql_fetch_row(mysql_query('SHOW CREATE TABLE '.$table));
		$row3 = mysql_fetch_row($table);
		$return.= "\n\n".$row2[1].";\n\n";
// echo $countStart."-".$countEnds;
 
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
	$sqlFetchBakcup = mysqli_query($con,"SELECT count(id) as cc FROM was_backup");
    $productCount = mysqli_num_rows($sqlFetchBakcup); // count the output amount
    if ($productCount > 0) {
        while($row = mysqli_fetch_array($sqlFetchBakcup)){ 
        	$countBackup = $row['cc'];
        	$countBackup++;
        }
    }
	$name = 'backup/db-backup-'.(md5(implode(',',$tables))).'-'.$countBackup.'.sql';
	;  
	if ($handle = fopen($name,'w+')) { 
     if (fwrite($handle,$return)) {
        $date = date('Y-m-d H:i:s');
		$sql = "INSERT INTO was_backup (name,date_time,status) VALUES('$name','$date','process')";
         // if ($con->query($sql) === TRUE)
         //  { 
         //  	echo "Backup Succesfully 3";
         //   }else
         //   {
         //   	echo "error agya bai ";exit();
         //   }
     }
     fclose($Handle);
    }
	
	fclose($handle);
}
 
//Uncomment this below line for larger database to allow script to execute long time
// database file path

?>  