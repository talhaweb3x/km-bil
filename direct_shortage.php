<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "notes.php";
$show_type = "";

if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}


if (isset($_GET['showt'])) {
$GetShowType = $_GET['showt'];

if($GetShowType=="nags")
{
$sql = mysqli_query($con, "SELECT * From was_package where shop_id='$UShop' ");
}else 
{
$sql = mysqli_query($con, "SELECT * From was_read_package where shop_id='$UShop' ");
} 
$NagsList = "<option value='0'> Select Nags </option>";
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["id"];
             $DesignNo = $row["design_no"];
             $qty = $row["quantity"];
             $sType = $row["type"];
             $DesignPic = $row["design_pic"];
             $SAccountId = $row["mill_name"];
            
             $OrignialQty = $row["total_qty"];

             if($sType=="Kurta")
             {
              $sType='kurta';
             }else
             {
              $sType='3piece';
             }
              $NagsList .= "<option value='$qty $id $sType $DesignNo'>$DesignNo ( $sType ) $qty piece </option>";

          }
         }else
         {
          echo "Sorry We Cannot Find Nag You want to update please Contact Developer ";exit();
         }
 
///////////////
if (isset($_POST['qty'])) {
    
$GetShowType = $_GET['showt'];
    if( $_POST['qty']=="" || $_POST['details']=="" || $_POST['accounts']=="0" || $_POST['nags']=="0" )
    {
    $locate = "direct_shortage.php?showt=".$GetShowType."&error=Please Fill All Required Fields";

    header("location: $locate"); 
    exit();
    }

//


    ///
    $ENags = mysqli_real_escape_string($con, $_POST['nags']);
    $EnagArray = explode(" ",$ENags);
    $ENagid = $EnagArray[1];
    $sDesignNo = $EnagArray[3];
    // $EtotalQty = $EnagArray[1];
    $Getid = $ENagid;

    $EAccounts = mysqli_real_escape_string($con, $_POST['accounts']);
    $EaccArray = explode(" ",$EAccounts);
    $SAccountId = $EaccArray[0];
    $SAccountName = $EaccArray[1];
    $Getid = $ENagid;
    $qty = mysqli_real_escape_string($con, $_POST['c_qty']);
    $EshortageQTY = mysqli_real_escape_string($con, $_POST['qty']);
    $ENagtype = mysqli_real_escape_string($con, $_POST['nag_type']);
    $EDetails = mysqli_real_escape_string($con, $_POST['details']);
    // $sDesignNo = $DesignNo;
    $date = date('Y-m-d H:i:s');

    if($qty<1)
    {
        $LeftQty = $qty ;
        $LeftOrignalQty = $qty;
    }else
    {
        $LeftQty = $qty - $EshortageQTY;
	    if($LeftQty<=$OrignialQty)
	    {
	        $LeftOrignalQty = $LeftQty;
	    }else
	    {
	        $LeftOrignalQty = $qty;

	    }

    }

    

if($GetShowType=="nags")
{
$sqlUpdateQty = "UPDATE was_package set quantity='$LeftQty' where id='$ENagid' and shop_id='$UShop'";
}else 
{
$sqlUpdateQty = "UPDATE was_read_package set quantity='$LeftQty' where id='$ENagid' and shop_id='$UShop'";
} 
if($con->query($sqlUpdateQty)===true){
  /////////////////////////////////////////////////////
    if($GetShowType=="nags")
{
  // for adding details of shortage in accounts 

                                $Adetails = "<p id='shortage' class='text-danger'>$EshortageQTY $ENagtype Pieces Shortage From Design # :<a href='show.php?id=$Getid&showt=nags' target='_blank'> $sDesignNo </a>  ($SAccountName Ky Naam) <br/> $EDetails - Direct Shortage Add  From Nags</p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$SAccountId','$SAccountName','$Adetails','0','$EshortageQTY','cr','0','$uid','$UShop','$date')";
                               // for adding in wapsi nag
                                if($con->query($sql_update)===true){
                                  
                                   $sql_wapsinag = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time) VALUES('$sDesignNo','$Adetails','direct','$Getid','$EshortageQTY','$SAccountId','0','$UShop','$uid','mill','active','$ENagtype','$date')";
                                }else{
                                  echo "Theres something error in Adding shortage please contact Developer";exit();

                                }
                               // for adding in wapsi nag


     $nameForNagSubject = $EshortageQTY." Pieces Direct Shortage Emb Nag";
}else 
{
    $Adetails = "<p id='shortage' class='text-danger'>$EshortageQTY $ENagtype Pieces Shortage From Design # :<a href='show.php?id=$Getid&showt=packnags' target='_blank'> $sDesignNo </a>  ($SAccountName Ky Naam)  <br/> $EDetails- Direct Shortage Add  From Packing Nag</p>";
                                $Adetails = mysqli_real_escape_string($con,$Adetails);
                                $sql_update = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$SAccountId','$SAccountName','$Adetails','0','$EshortageQTY','cr','0','$uid','$UShop','$date')";
                         

                               // for adding in wapsi nag
                                if($con->query($sql_update)===true){

                                   $sql_wapsinag = "INSERT INTO was_wapsi_nags (design_no,details,d_type,design_id,qty,send_to,slip_id,shop_id,user_id, type, status,wapsi_type, date_time) VALUES('$sDesignNo','$Adetails','direct','$Getid','$EshortageQTY','$SAccountId','0','$UShop','$uid','mill','active','$ENagtype','$date')";
                                }else{

                                  echo "Theres something error in Adding shortage please contact Developer";exit();
                                }

                               
                               // for adding in wapsi nag

     $nameForNagSubject = $EshortageQTY." Pieces Direct Shortage  Packing Nag"; 
}
}// qty update wala

 if($con->query($sql_wapsinag)===true){



    $nameForNagdetails = $EshortageQTY." Pieces Direct Shortage  Nag  <br/> $EDetails <br/> Added By : ".$uFullName."<br/>Date - ".$date;
    $sqlstory= "INSERT INTO nag_story (nag_id, subject, details, quantity, type, left_qty,shop_id,user_id,date_time) VALUES('$Getid','$nameForNagSubject','$nameForNagdetails','$EshortageQTY','Shortage','$LeftOrignalQty','$UShop','$uid','$date')";

                        if($con->query($sqlstory)===true){
                          //$GetSlipId
                           if($GetShowType=="nags")
                           {
                                header("location: nags.php?filter=notready&show=Shortage  Added Succesfully !"); 
                                             exit();
                           }else 
                           {
                             header("location: nags.php?filter=ready&show=Shortage Added Succesfully !"); 
                                             exit();
                           }
                                           
                         }else
                         {
                            echo "Error: " . $sqlstory . "<br>" . $con->error;
                          }
                
                  }


}//post wala if end
 
  
    
    //here second else


}// this is the first else ending
else {
    echo "What type of Nag You want  ?";
    exit();

}
$AccountsList = "<option value='0'> Select Account </option>";
$sql = mysqli_query($con, "SELECT * FROM was_accounts a where (a.type = 'Company-Emb' or a.type = 'Company-mill' or a.type = 'Company-Pack') and a.shop_id='$UShop'");
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $Aid = $row["id"];
             $Aname = $row["name"];
             $AType = $row["type"];

              $AccountsList .= "<option value='$Aid $Aname'>$Aname ( $AType ) </option>";
    }
  }else{
    echo "you have no account listed please add one and try again ";exit();
  }

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Direct Shortage</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">Direct Shortage of Nag </h4>
                                </div>
                                <div class="panel-body">
                                <!-- Show Code Start -->
<div class="col-md-12">
                                   </div>
                                   
                                  <form name="entry1_form" action="direct_shortage.php?showt=<? echo $GetShowType; ?>&update=yes" method="post" enctype="multipart/form-data">
                                   <!-- this is from where all fields come from JS -->
                                     <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Nag Design # <span class="text-danger">*</span></strong></label>
                                           
                                             <div class="input-group  col-md-12">
                                                  <select class="js-states form-control" tabindex="-1" style="display: none; width: 100%"  id="nags" name="nags" onchange="getComboA(this)">
                                                <? echo $NagsList; ?>
                                            </select>
                                                  
                                                </div>  

                                                
                                            
                                    </div>
                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Account # (shortage to )<span class="text-danger">*</span></strong></label>
                                           
                                             <div class="input-group  col-md-12">
                                                  <select class="js-states form-control" tabindex="-1" style="display: none; width: 100%" id="accounts" name="accounts" >
                                                <? echo $AccountsList; ?>
                                            </select>
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Current Quantity <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="number" class="form-control " id="c_qty" name="c_qty" min='0' value="0" readonly="">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Shotage Qty <span class="text-danger">Shortage will Goes To His Account*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="number" class="form-control " name="qty" id="qty" min='0' value="0">
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>
                                     <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Nag Type <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="text" class="form-control " name="nag_type" id="nag_type" value=" " readonly>
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6 hidden">
                                            <label class="control-label"><strong>Nag Type <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                    <input type="text" class="form-control " name="mill_id" id="mill_id" value="<? echo $SAccountId; ?>" readonly>
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>

                                    <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Details <span class="text-danger">*</span></strong></label>
                                           
                                            <div class="input-group col-md-12">
                                                  <textarea class="form-control" id="details" name="details">Direct Shortage </textarea>
                                                    
                                                  
                                                </div>  

                                                
                                            
                                    </div>


                                    
             
                                     
                                   
          

                                             <div class="form-group row col-md-12">
                                    <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                            
                                             </div>
                                             </form>
                                <!-- Show Code Ends -->

      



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
          function getComboA(selectObject) {
    var value = selectObject.value;  
   
     var itemArray = value.split(" ");
             var item_id = itemArray.slice(1,2);
             var item_qty = itemArray.slice(0,1);
             var item_type = itemArray.slice(2,3);
      var currentQty = document.getElementById("c_qty");
      var nagType = document.getElementById("nag_type");
      currentQty.value = item_qty;
      nagType.value = item_type;
  }
                                                function delete_access(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This user Access From This Shop !");
                                                     if (r == true) {
                                                     window.location.href = "user_add.php?updateid="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "view_nag.php?id="+show;
                                                }
         </script>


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
        <script src="assets/plugins/summernote-master/summernote.min.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>
        <script src="assets/js/modern.min.js"></script>
        <script src="assets/plugins/select2/js/select2.min.js"></script>
        <script src="assets/js/pages/form-elements.js"></script>
        <script src="assets/js/pages/form-select2.js"></script>
        
    </body>
</html>