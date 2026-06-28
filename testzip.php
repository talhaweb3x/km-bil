 <?
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "abisha_designers";
// importing the table 
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "abisha_designers";

// tested with success
// tested with success
set_time_limit(10000);
 


// Name of the file
// $filename = 'churc.sql';
// // MySQL host
// $mysql_host = 'localhost';
// // MySQL username
// $mysql_username = 'root';
// // MySQL password
// $mysql_password = '';
// // Database name
// $mysql_database = 'dump';

// // Connect to MySQL server
// mysql_connect($mysql_host, $mysql_username, $mysql_password) or die('Error connecting to MySQL server: ' . mysql_error());
// // Select database
// mysql_select_db($mysql_database) or die('Error selecting MySQL database: ' . mysql_error());

// // Temporary variable, used to store current query
// $templine = '';
// // Read in entire file
// $lines = file($filename);
// // Loop through each line
// foreach ($lines as $line)
// {
// // Skip it if it's a comment
// if (substr($line, 0, 2) == '--' || $line == '')
//     continue;

// // Add this line to the current segment
// $templine .= $line;
// // If it has a semicolon at the end, it's the end of the query
// if (substr(trim($line), -1, 1) == ';')
// {
//     // Perform the query
//     mysql_query($templine) or print('Error performing query \'<strong>' . $templine . '\': ' . mysql_error() . '<br /><br />');
//     // Reset temp variable to empty
//     $templine = '';
// }
// }
//  echo "Tables imported successfully";

///--------------------------------------------
// $host = 'ftp.byethost7.com';
// $usr = 'b7_20585025';
// $pwd = 'looklikelance';

// // file to move:
// $local_file = 'files.zip';
// $ftp_path = 'htdocs/demo.zip';

// // connect to FTP server (port 21)
// $conn_id = ftp_connect($host, 21) or die ("Cannot connect to host");

// // send access parameters
//  ftp_login($conn_id, $usr, $pwd) or die("Cannot login");

// // turn on passive mode transfers (some servers need this)
// ftp_pasv ($conn_id, true);

// // perform file upload
// $upload = ftp_put($conn_id,$ftp_path,$local_file, FTP_ASCII);

//  // check upload status:
//  print (!$upload) ? 'Cannot upload' : 'Upload complete';
//  print "\n";

//  ftp_close($conn_id);


//------------------------------------------------------------------------------------
/**
 * Unzip File in the same directory.
 * @link http://stackoverflow.com/questions/8889025/unzip-a-file-with-php
 */

 $zipFileName = "media.zip";
    $zip_file = 'backup/'.$zipFileName;

    $file = $zip_file;
  //----------------
    //UNZIP a zip file
    //----------------
 

    //----------------

    function unzip($file){

        $zip=zip_open(realpath(".")."/".$file);
        if(!$zip) {return("Unable to proccess file '{$file}'");}

        $e='';

        while($zip_entry=zip_read($zip)) {
           $zdir=dirname(zip_entry_name($zip_entry));
           $zname=zip_entry_name($zip_entry);

           if(!zip_entry_open($zip,$zip_entry,"r")) {$e.="Unable to proccess file '{$zname}'";continue;}
           if(!is_dir($zdir)) mkdirr($zdir,0777);

           #print "{$zdir} | {$zname} \n";

           $zip_fs=zip_entry_filesize($zip_entry);
           if(empty($zip_fs)) continue;

           $zz=zip_entry_read($zip_entry,$zip_fs);

           $z=fopen($zname,"w");
           fwrite($z,$zz);
           fclose($z);
           zip_entry_close($zip_entry);

        }
        zip_close($zip);

        return($e);
    }

    function mkdirr($pn,$mode=null) {

      if(is_dir($pn)||empty($pn)) return true;
      $pn=str_replace(array('/', ''),DIRECTORY_SEPARATOR,$pn);

      if(is_file($pn)) {trigger_error('mkdirr() File exists', E_USER_WARNING);return false;}

      $next_pathname=substr($pn,0,strrpos($pn,DIRECTORY_SEPARATOR));
      if(mkdirr($next_pathname,$mode)) {if(!file_exists($pn)) {return mkdir($pn,$mode);} }
      return false;
    }

    unzip($file);
exit();
//-----------------
    $zipFileName = "media.zip";
    $zip_file = 'backup/'.$zipFileName;

    $file = $zip_file;
    $filforPath = "index.php";
     
    $path = pathinfo( realpath( $filforPath ), PATHINFO_DIRNAME );
    $zip = new ZipArchive;
    $res = $zip->open($file);
    if ($res === TRUE) {
        $zip->extractTo( $path."/uploads/");
        $zip->close();
        echo "WOOT! $file extracted to $path";
    }
    else {
        echo "Doh! I couldn't open $file";
    }
  

  exit();
//------------------------------------------------------------------------------------
/**
 * ZIP All content of current folder
 * @link https://shellcreeper.com/?p=1249
 */
 
/* ZIP File name and path */
$zip_file = 'backup/filestc.zip';
 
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


?>  