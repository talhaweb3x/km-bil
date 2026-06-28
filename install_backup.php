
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

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "abisha_designers";
// //ENTER THE RELEVANT INFO BELOW ".$DB_HOST."
$filename = 'backup/info.txt';
$filenameMedia = 'backup/media.txt';
    

if (file_exists($filename)) {
	$myfile = fopen($filename, "r") or die("Unable to open file!");
    $fileToInstall = fread($myfile,filesize($filename));
    $withmedia = false;
    if(file_exists($filenameMedia))
    {
    	$mediafile = fopen($filenameMedia, "r") or die("Unable to open file!");
        $fileToInstallMedia = fread($mediafile,filesize($filenameMedia));
        $withmedia = true; 
    }
     
} else {
    echo "Sorry We can't find Backup File  Please Run Backup Porcess First on Your Laptop ";
    exit();
}
if(isset($_GET['del']))
{
	unlink($filename);
	unlink("backup/".$fileToInstall);
	unlink($filenameMedia);
	if(isset($fileToInstallMedia))
	{
	unlink("backup/".$fileToInstallMedia);
	}
	header("location: index.php");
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
                    <h3>Install Offline Backup to Online  </h3>
                    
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
                                         <h4 id="statusText" class="text-primary text-center"> Accessing Backup of Database </h4>
                                         <a href="install_backup.php?del=true" class="btn btn-warning hidden text-center" id="btndelete"> Click and Finish Installing </a>

                                        </div>

	                                   <div class="progress col-md-12">
	                                        <div class="progress-bar progress-bar-striped active" id="statusBar" role="progressbar"  aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width: 50%">
	                                            50%
	                                        </div>
	                                    </div>
                                    </div>
                                   <? }else{?>
                                   <div class="col-md-12 text-center">
                                    <a href="install_backup.php?backup=<? if($withmedia){ echo "withmedia";}else{echo "nomedia";} ?>" title="Backup Simple <? if($withmedia){ echo "With Media";} ?>" class="btn btn-success"> Simple Backup <? if($withmedia){ echo "With Media";} ?></a>
                                   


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
		var btndelete = document.getElementById("btndelete");
		statusText.innerHTML = Text;
		statusNumber.innerHTML = number;
		statusNumber.setAttribute("style", "width: "+number+"%;");
		if(number == 100)
		{
		btndelete.className = "btn btn-success visible";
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
		   $zipFileName = $fileToInstallMedia;
		    $zip_file = 'backup/'.$zipFileName;

		    $file = $zip_file;
		    $filforPath = "index.php";
		     
		    $path = pathinfo( realpath( $filforPath ), PATHINFO_DIRNAME );
		    $zip = new ZipArchive;
		    $res = $zip->open($file);
		    if ($res === TRUE) {
		        $zip->extractTo( $path."/uploads");
		        $zip->close();
		        $ok = true;
				echo "<script>tc('70','Media Extracted Successfully Now installing Database '); </script>";
		    }
		    else { 	
		     $ok = false;		
		    	echo "<script>tc('0','Doh! I couldn't open $file for media contact developer '); </script>";
		    }
		}
	/////////////////////////////////////
	if($ok)
	{
		 ///// for installing .sql file 
	 
				$filename = 'backup/'.$fileToInstall; 
				 
				// Temporary variable, used to store current query
				$templine = '';
				// Read in entire file
				$fp = fopen($filename, 'r');
				// Loop through each line
				while (($line = fgets($fp)) !== false) {
				    // Skip it if it's a comment
				    if (substr($line, 0, 2) == '--' || $line == '')
				        continue;
				    // Add this line to the current segment
				    $templine .= $line;
				    // If it has a semicolon at the end, it's the end of the query
				    if (substr(trim($line), -1, 1) == ';') {
				        // Perform the query
				        if(!mysqli_query($con, $templine)){
				            print('Error performing query \'<strong>' . $templine . '\': ' . mysql_error() . '<br /><br />');
				        }
				        // Reset temp variable to empty
				        $templine = '';
				    }
				}
				mysqli_close($con);
				fclose($fp);
				echo "<script>tc('100','Database Imported Successfully <br/> Enjoy Your Site '); </script>";

		 // end for installing 
	 
       	}// ok true wala 
	////////////////////////////////////
}
?>
    </body>
</html>