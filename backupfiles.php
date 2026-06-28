<?
// connect and login to FTP server
 error_reporting(0);
 if(isset($_GET['backup']))
 {


				$ftp_server = "ftp.abishadesigners.com";
				$ftp_username = "php1@abishadesigners.com";
				$ftp_password = "Looklikelance4";
				$ftp_conn = ftp_connect($ftp_server) or die("Could not connect to $ftp_server");
				$login = ftp_login($ftp_conn, $ftp_username, $ftp_password);
				$file = $_GET['filename'];
				$LocalFile = "backup/".$file;
				$ServerFile = $file; 
				// upload file
				if (ftp_put($ftp_conn, $ServerFile, $LocalFile, FTP_ASCII))
				  {
					echo "$file";
				  }
				else
				  {
					echo "error";
				  }

				// close connection
				ftp_close($ftp_conn);
}else if(isset($_GET['files']))
{


				$ftp_server = "ftp.abishadesigners.com";
				$ftp_username = "php1@abishadesigners.com";
				$ftp_password = "Looklikelance4";
				$ftp_conn = ftp_connect($ftp_server) or die("Could not connect to $ftp_server");
				$login = ftp_login($ftp_conn, $ftp_username, $ftp_password);
				$file = $_GET['filename'];
				$LocalFile = "backup/".$file;
				$ServerFile = $file; 
				// upload file
				if (ftp_put($ftp_conn, $ServerFile, $LocalFile, FTP_BINARY))
				  {
					echo "$file";
				  }
				else
				  {
					echo "error";
				  }

				// close connection
				ftp_close($ftp_conn);
}
?>