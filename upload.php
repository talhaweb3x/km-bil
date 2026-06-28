
<?php
// connect to the database
include('connect_to_mysql.php') ;
include('session.php');

$locate = "sales_show.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);
 error_reporting(0);
 //ini_set('max_execution_time', 0); //0=NOLIMIT
set_time_limit(0);
$DB_HOST = $db_host;
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "abislzoz_software"; 
// //ENTER THE RELEVANT INFO BELOW ".$DB_HOST."
 
if($db_username!="root")
{
	header("location: install_backup.php");
	exit();
} 

// $command = "$ mysqldump -u [".$DB_USER."] -p[".$DB_PASS."] ".$DB_NAME." was_account_details > table_backup.sql";
// exec($command);
// file_put_contents("test.txt","Hello World. Testing! \r\n TC");
// echo "<br />".$command;
/* backup the db OR just a table */

 
//Uncomment this below line for larger database to allow script to execute long time
// database file path
// exit();
include('header.php');

?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Backup Offline to Online  </h3>
                    
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                     
                                    
                                </div>
                                <div class="panel-body"> 
                               <!--     <button type="button" class="btn btn-success m-b-sm" data-toggle="modal" data-target="#myModal">Add New Nag</button> -->
                                    <!-- Modal -->
                                    <? if(isset($_GET['backup'])){?>
                                    <div class="row">
                                        <div class="col-md-12">
                                         <h4 id="statusText" class="text-primary text-center"> Creating Backup of Database </h4>

                                        </div>

	                                   <div class="progress col-md-12">
	                                        <div class="progress-bar progress-bar-striped active" id="statusBar" role="progressbar"  aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" style="width: 10%">
	                                            1%
	                                        </div>
	                                    </div>
                                    </div>
                                   <? }else{?>
                                   <div class="col-md-12 text-center">
                                    <a href="upload.php?backup=nomedia" title="Backup Simple" class="btn btn-success"> Simple Backup </a>
                                    <br/>
                                    <br/>
                                    <a href="upload.php?backup=withmedia" title="Backup With Media" class="btn btn-primary"> Backup With Media </a>


                                   </div>
                                   <?}?>
                                      
                                   
                                </div>
                            </div>

                            </div>

                            </div>
                       
                        
                    </div><!-- Row -->
                </div><!-- Main Wrapper -->
                <div class="page-footer">
                    <p class="no-s">2017 &copy; Developed by WeareSpecialists.</p>
                </div>
            </div><!-- Page Inner -->
        </main><!-- Page Content -->
        <nav class="cd-nav-container" id="cd-nav">
            <header>
                <h3>Navigation</h3>
                <a href="#0" class="cd-close-nav">Close</a>
            </header>
            <? include("footer_nav.php"); ?>
           
        </nav>
        <div class="cd-overlay"></div>


         <script type="text/javascript">
                                                function delete_nag(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This !");
                                                     if (r == true) {
                                                     window.location.href = "accounts.php?yesdelete="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "acc_data.php?id="+show+"&showt=shop";
                                                }
                                                function edit_shop(show)
                                                {
                                                    
                                                     window.location.href = "add_account.php?updateid="+show;
                                                }
                                                  function add_note(show)
                                                {
                                                    
                                                     window.location.href = "notes.php?id="+show+"&showt=accounts";
                                                }
                                                 function add_data(show)
                                                {
                                                    
                                                     window.location.href = "add_acc_data.php?id="+show+"&showt=accounts";
                                                }
         </script>

<!-- <script type="text/javascript">
  jQuery(function(){
   jQuery('#filldetails').click();
});

  function chng()
  {
elms=document.getElementById("mm");
at =elms.getAttribute("aria-sort");

if(at="ascending"){
      elms.setAttribute("aria-sort")="descending"; alert(at); 
}

             if ( document.getElementById("mm").classList.contains('sorting_asc') )
             {
                document.getElementById("mm").classList.remove('sorting_asc');
                document.getElementById("mm").classList.add('sorting_desc');

             }


  }
</script> -->
        <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
        

        <!-- Javascripts -->
        <script src="assets/plugins/jquery/jquery-2.1.3.min.js"></script>
        <script src="assets/plugins/jquery-ui/jquery-ui.min.js"></script>
        <script src="assets/plugins/pace-master/pace.min.js"></script>
        <script src="assets/plugins/jquery-blockui/jquery.blockui.js"></script>
        <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
        <script src="assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js"></script>
        <script src="assets/plugins/switchery/switchery.min.js"></script>
        <script src="assets/plugins/uniform/jquery.uniform.min.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/classie.js"></script>
        <script src="assets/plugins/offcanvasmenueffects/js/main.js"></script>

        <script src="assets/plugins/waves/waves.min.js"></script>

        <script src="assets/plugins/3d-bold-navigation/js/main.js"></script>
        <script src="assets/plugins/jquery-mockjax-master/jquery.mockjax.js"></script>
        <script src="assets/plugins/moment/moment.js"></script>
        <script src="assets/plugins/datatables/js/jquery.datatables.min.js"></script>
        <script src="assets/plugins/x-editable/bootstrap3-editable/js/bootstrap-editable.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/js/modern.min.js"></script>

        <script src="assets/js/pages/table-data.js"></script>
                <script type="text/javascript">
	function tc(number,Text)
	{
		var statusNumber = document.getElementById("statusBar");
		var statusText = document.getElementById("statusText");
		statusText.innerHTML = Text;
		statusNumber.innerHTML = number;
		statusNumber.setAttribute("style", "width: "+number+"%;");
		if(number == 50)
		{
		statusNumber.className = "progress-bar progress-bar-striped progress-bar-success";

		}else if(number==0)
		{

		statusNumber.className = "progress-bar progress-bar-striped progress-bar-danger";
		} 
	
		// alert(Text);
	}

</script>
<?  
if(isset($_GET['backup']))
{
	if($_GET['backup']=="nomedia")
	{
	  $ok = true;  $media = "none";

	}else if($_GET['backup']=='withmedia')
	{
		$media = "yes";
		$zipFileName = "media.zip";
		// file exist and delte

		// end file exist 
		$zip_file = 'backup/'.$zipFileName;
 
		/* Exclude Files */
		$exclude_files = array();
		$exclude_files[] = realpath( $zip_file );
		$exclude_files[] = realpath( 'zip.php' );
		 
		/* Path of current folder, need empty or null param for current folder */
		$root_path = realpath( 'uploads' );
		 
		/* Initialize archive object */
		$zip = new ZipArchive;
		$zip_open = $zip->open( $zip_file, ZipArchive::CREATE );
		 
		/* Create recursive files list */
		$files = new RecursiveIteratorIterator(
		    new RecursiveDirectoryIterator( $root_path ),
		    RecursiveIteratorIterator::LEAVES_ONLY
		);
		 $zipDone = false;
		 //For each files, get each path and add it in zip 
		if( !empty( $files ) ){
		 
		    foreach( $files as $name => $file ) {
		 
		        /* get path of the file */
		        $file_path = $file->getRealPath();
		 
		        /* only if it's a file and not directory, and not excluded. */
		        if( !is_dir( $file_path ) && !in_array( $file_path, $exclude_files ) ){
		 
		            /* get relative path */
		            $file_relative_path = str_replace( $root_path, '', $file_path );
		 
		            /* Add file to zip archive */
		           if($zip->addFile( $file_path, $file_relative_path ))
		            {
		              $zipDone = true;
		            }else
		            { 
		              $zipDone = false;
		            } 
		        }
		    }
		}
	
		 if($zipDone)
		 {
		 	   $handle1 = fopen("backup/media.txt",'w+');
	          	fwrite($handle1, $zipFileName);
		          	echo "<script>$.ajax({
						    data: 'backup=yes&filename=media.txt',
						    url: 'backupfiles.php',
						    method: 'GET', // or 
						    success: function(msg) {
						        if(msg!='error')
						        {
						        	tc('22','Now Uploading To the Server Media '); 
						        }else
						        {
						        	tc('10','Error uploading File media.txt '+msg);
						        }
						    }
						});</script>";

					echo "<script> tc('2','Create Backup of All Media Starting Uploading Online'); </script>"; 
					echo "<script>$.ajax({
				    data: 'files=yes&filename=".$zipFileName."',
				    url: 'backupfiles.php',
				    method: 'GET', // or 
				    success: function(msg) {
				        if(msg!='error')
				        {
				        	tc('50','Successfully uploaded Media  <br/> Now Go to Online Website and Complete the Process'); 
				        }else
				        {
				        	tc('1','Media Backup Error uploading File '+msg);
				        }
				    }
				});</script>";
					$ok = true;

		 }else
		 {
					echo "<script> tc('0','Sorry Backup is not created Successfully Please Try again or contact developer '); </script>"; 
					$ok = false;

		 }
		/* Create ZIP after closing the object. */
		$zip_close = $zip->close();

	}
	/////////////////////////////////////
	if($ok)
	{
		 function backup_tables($host,$user,$pass,$name,$tables = '*')
			{
					// echo "<script> tc('5','Accessing Database and Create Backup File'); </script>";
			// set_time_limit(0);
				global $con,$zipFileName,$uid,$UShop;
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
					echo "<script> tc('5','Accessing Database and Create Backup File'); </script>"; 
			   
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
				$filename = 'db-backup-'.(md5(implode(',',$tables))).'-'.$countBackup.'.sql';
				$name = 'backup/'.$filename;
				;  
				if ($handle = fopen($name,'w+')) { 
			     if (fwrite($handle,$return)) {


			        $date = date('Y-m-d H:i:s');

					if($media=="none")
       	        	{
       	        		$sql = "INSERT INTO was_backup (name,date_time,status,user_id,shop_id) VALUES('$name','$date','process','$uid','$UShop')";
       	        	}else
       	        	{
       	        		$sql = "INSERT INTO was_backup (name,date_time,media,status,user_id,shop_id) VALUES('$name','$date','$zipFileName','process','$uid','$UShop')";

       	        	}

			         if ($con->query($sql) === TRUE)
			          { 
			          	$handle1 = fopen("backup/info.txt",'w+');
			          	fwrite($handle1, $filename);
				          	echo "<script>$.ajax({
								    data: 'backup=yes&filename=info.txt',
								    url: 'backupfiles.php',
								    method: 'GET', // or 
								    success: function(msg) {
								        if(msg!='error')
								        {
								        	tc('23','Now Uploading To the Server BackupFile'); 
								        }else
								        {
								        	tc('10','Error uploading File info.txt '+msg);
								        }
								    }
								});</script>";
			          	 fclose($handle1);
					echo "<script> tc('20','Backup Successfully $name'); </script>";
						return $filename;
			          	// echo "Backup Succesfully 3";
			           }else
			           {
			           	return "1";
			           }
			     }
			     fclose($handle);
			    }else
			    {
			    	$filename = "0";
			    }
				
				fclose($handle);
			    return $filename;
			}
			//-------------------- ftp function 
			 
		// end function
			$fileBackup = backup_tables('localhost',$DB_USER,$DB_PASS,$DB_NAME);
       	    if($fileBackup=="1")
       	   {
					echo "<script>tc('15','Backup File is Created but Cannot Record in Database  ".$zipFileName." <br/> Contact Developer Please '); </script>";

       	   }else if($fileBackup!="0")
       	   {
       	   	if($media=="none")
       	   	{
				echo "<script>$.ajax({
				    data: 'backup=yes&filename=".$fileBackup."',
				    url: 'backupfiles.php',
				    method: 'GET', // or 
				    success: function(msg) {
				        if(msg!='error')
				        {
				        	tc('50','Successfully uploaded <br/>'+msg+' <br/> Now Go to Online Website and Complete the Process  '); 
				        }else
				        {
				        	tc('10','Error uploading File '+msg);
				        }
				    }
				});</script>";
       	   	}else
       	   	{
       	   		echo "<script>$.ajax({
				    data: 'backup=yes&filename=".$fileBackup."',
				    url: 'backupfiles.php',
				    method: 'GET', // or 
				    success: function(msg) {
				        if(msg!='error')
				        {
				        	tc('40','Successfully uploaded <br/>'+msg+' <br/> Now Uploading Media to SErver  '); 
				        }else
				        {
				        	tc('10','Error uploading File '+msg);
				        }
				    }
				});</script>";
       	   		
       	   	}
       	   	
       	   	  

       	   }else
       	   {
					echo "<script>tc('10','Cannot Create Backup Please Contact DEveloper '); </script>";
       	   exit();
       	   }
       	}// ok true wala 
	////////////////////////////////////
}
?>
    </body>
</html>