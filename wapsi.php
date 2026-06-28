<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "wapsi.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}

if (isset($_GET['appid'])) {
            $GetAppid = $_GET['appid'];
             $sql_nagDetails = mysqli_query($con, "SELECT u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.id='$GetAppid' and n.status='inactive' and  n.shop_id='$UShop'");
 
                    $productCount = mysqli_num_rows($sql_nagDetails); // count the output amount
                    if ($productCount > 0) {
                        while($row = mysqli_fetch_array($sql_nagDetails)){ 
                                  $Nid = $row["Nid"];
                                 $id = $Nid;
                                 $NDesignNo = $row["NDNo"];
                                 $NDesignId = $row["NDid"];
                                 $NDType = $row["NDType"];
                                 $NDetails = mysqli_real_escape_string($con,$row["Ndetails"]);
                                 $NQty = $row["NQty"];
                                 $NSlipId = $row["NSlipId"];
                                 $NType = $row["NType"];
                                 $NStatus = $row["NStatus"];
                                 $NWapsiType = $row["NWapsiType"]; 
                                 $NSendTo = $row["NSendTo"]; 
                                 $UFullName = $row["AccountName"];
                                 $Date = $row["Ntime"];

                               $sql_addAccountData = "INSERT INTO was_account_details (account_id,name,details,pageno,amount,type,balance, user_id, shop_id, date_time) VALUES('$NSendTo','$UFullName','$NDetails','0','$NQty','cr','0','$uid','$UShop','$Date')";
                               if($con->query($sql_addAccountData)===true)
                               { 
                                echo "$NDetails <br/> <strong>$UFullName Ky Naam Ho gyee </strong> <hr/>";
                               }else
                               {
                               echo "  Query mein error hey Cannot Approve please contact Developer ".$con->error; exit();
                              exit();
                               }
 
                               }

                               ///
                               $sqlUpdate = "UPDATE was_wapsi_nags set status='active' where id='$GetAppid';";
                               if($con->query($sqlUpdate)===true)
                               {
                                echo "<p style='color: #24c324;font-size: 22px;'><strong> Approved </strong> </p> ";
                               }else
                               {
                                                              echo "Query mein error hey Cannot Approve please contact Developer "; exit();
                               }

                               ///
                             }else
                             {
                              echo "This Wapsi Things are Already Approved please Check Again ";
                              exit();
                             } 
exit();

}

// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];
    $sql = mysqli_query($con,"DELETE FROM was_wapsi_nags WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
    // unlink the image from server
    // Remove The Pic -------------------------------------------\
    
    
    header("location: $locate"); 
    exit();
}
$createSlip = 0;
 if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and n.send_to=a.id and n.status = 'active' and n.user_id = u.id and n.shop_id='$UShop' ORDER BY n.date_time DESC");
}else if(isset($_GET['filterbyname'])) // wapsi  type mill hey ya company
{
    $custom = $_GET['filterbyname'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.status = 'active' and n.send_to = '$custom' ORDER BY n.date_time DESC");
}else if(isset($_GET['status'])) // wapsi  type mill hey ya company
{
    $custom = $_GET['status'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.shop_id='$UShop' and  n.status = '$custom' ORDER BY n.date_time DESC");
}else if(isset($_GET['type'])) // wapsi  type mill hey ya company
{
    $custom = $_GET['type'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.status = 'active' and n.d_type = '$custom' ORDER BY n.date_time DESC");
}else if(isset($_GET['typefrom'])) // wapsi  type mill hey ya company
{
    $custom = $_GET['typefrom'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.status = 'active' and n.type = '$custom' ORDER BY n.date_time DESC");
}else if(isset($_GET['nagtype'])) // wapsi nagtype type kurta hey ya 3 piece
{
    $custom = $_GET['nagtype'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.status = 'active' and n.wapsi_type = '$custom' ORDER BY n.date_time DESC");
}else if(isset($_GET['id'])) // wapsi nagtype type kurta hey ya 3 piece
{
    $custom = $_GET['id'];
    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.id = '$custom' ORDER BY n.date_time DESC");
}
else{

    $Nags_list = "";
    $sql = mysqli_query($con, "SELECT n.wapsi_from NwapsiFrom,u.full_name UName,n.date_time Ntime, a.name AccountName,n.design_no NDNo,n.qty NQty,n.slip_id NSlipId,n.type NType,n.status NStatus,n.wapsi_type NWapsiType,n.id Nid,n.send_to NSendTo,n.d_type NDType,n.details Ndetails,n.design_id NDid FROM was_wapsi_nags n, was_users u, was_accounts a where n.send_to=a.id and n.user_id = u.id and n.shop_id='$UShop' and n.status = 'active'  ORDER BY n.date_time DESC");
  
}

$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $Nid = $row["Nid"];
             $id = $Nid;
             $NDesignNo = $row["NDNo"];
             $NDesignId = $row["NDid"];
             $NDType = $row["NDType"];
             $NDetails = $row["Ndetails"];
             $NQty = $row["NQty"];
             $NSlipId = $row["NSlipId"];
             $NType = $row["NType"];
             $NStatus = $row["NStatus"];
             $NWapsiType = $row["NWapsiType"]; 
             $NSendTo = $row["NSendTo"]; 
             $UFullName = $row["AccountName"];
             $NwapsiFrom = $row["NwapsiFrom"];
             $Date = $row["Ntime"];
              
             $time = strtotime($Date);
             $Dt = date("d-m-y g:i A", $time);

             if($NDType=="Damage")
             {
                $for = "<span class='text-danger'>Damage Piece </span>";
             }else if($NDType=="direct")
             {
                $for = "<span class='text-success'>Direct Shortage </span>";
             }else
             {
                $for = "Shortage Piece";
             }

             if($NStatus == "inactive")
             {
                $Approve = "<a href='wapsi.php?appid=$Nid' class='btn btn-warning'><i class='fa fa-check-square'></i> Approve </a>";
             }else
             {
                $Approve = "<a href='add_wapsi_bill.php?cust_id=$NSendTo' class='btn btn-info'><i class='fa fa-thumbs-up'></i> Bill </a> |";
             }
             if($NwapsiFrom=='emb')
             {

              $NwapsiFrom = "<span class='text-primary'>Embroidery</span>";
             }else
             {
              $NwapsiFrom = "<span class='text-success'>Packing</span>";
             }

              ///////////////////////////////////////////// yaha par NType ko mill ki condition lagani in SQL and then agy code karna hey 
                     $Nags_list .= "<tr>
                                                <td><a href='quick_details.php?id=".$Nid."&showt=wapsi_bill' target='_blank'>$Nid</a></td> 
                                                <td>$Dt</td> 
                                                <td> <a href='show.php?id=$NDesignId&showt=nags#pic' target='_blank' class='btn btn-success'> $NDesignNo </a> </td>
                                                <td><a href='show.php?id=$NSlipId&showt=slips' class='btn btn-info'>S-$NSlipId</a></td>
                                                <td><div class='btn-group m-b-sm'>
                                            
                                          <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears'></i>  $UFullName <span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li><a href='comp_data.php?id=$NSendTo' ><i class='fa fa-search'></i>View Its Chart</a></li>
                                                <li><a href='$locate?filterbyname=$NSendTo' ><i class='fa fa-thumbs-down'></i> View All By This</button></a></li>
                                            </ul>
                                            </div></td>
                                                <td>$NWapsiType</td>
                                                <td>$NQty ($for) </td>
                                                <td>$NType - $NwapsiFrom </td>
                                                <td> $Approve | <a href='javascript:;' onclick='delete_nag($id);' class='btn btn-danger'><i class='fa fa-thumbs-down'></i> Delete</a>
                                           
                                            </tr>";
                
    }
} else {
                 echo "$sql".$con->error;exit();
    $Nags_list = "You have no Nags in Store Yet Please Add One";
}

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Wapsi Nag Kurta Details</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">All Wapsi Nag Krta Details </h4>
                                     <div class="text-right">
                                    <form action="wapsi.php?advancedFilter=1">
                                    <select  id="filterday" name="filterday">
                                        <option value="1">
                                            1
                                        </option> <option value="2">
                                            2
                                        </option> <option value="3">
                                            3
                                        </option> <option value="4">
                                            4
                                        </option> <option value="5">
                                            5
                                        </option> <option value="6">
                                            6
                                        </option>  <option value="7">
                                            7
                                        </option>  <option value="8">
                                            8
                                        </option> <option value="9">
                                            9
                                             </option>
                                    </select>
                                    -
                                    <select id="filteryear" name="filteryear">
                                        <option value="day">
                                            Day
                                        </option>
                                        <option value="week">
                                            Week
                                        </option>
                                        <option value="month">
                                            Month
                                        </option>
                                        <option value="year">
                                            Year
                                        </option>
                                    </select>
                                    <button class="btn btn-info" type="submit">Search</button>

                                    </form>
                                    </div>
                                
                                </div>
                                <div class="panel-body">
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="window.location.href = 'wapsi.php?type=Damage'">Damage Pieces</button>
                                    <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'wapsi.php?nagtype=kurta'">Wapsi Kurta</button>
                                    <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'wapsi.php?nagtype=3piece'">Wapsi 3 Piece</button>
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="window.location.href = 'wapsi.php?status=inactive'">Un-Approved Wapsi</button>
                                    <!-- Modal -->
                                               <form id="add-row-form" name="entry1_form" action="add_package.php" method="post" enctype="multipart/form-data">
                                    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                    <h4 class="modal-title" id="myModalLabel">Modal title</h4>
                                                </div>
                                                <div class="modal-body">
                                                       <div class="form-group">
                                            <label class="control-label">Design No</label>
                                           
                                            <input type="text" id="design_no" name="design_no" placeholder="Example:- D-22" class="form-control">
                                                
                                            
                                    </div>
                                    <div class="form-group">
                                            <label class="control-label">Mill Name</label>
                                            <input type="text" id="mill_name" name="mill_name" placeholder="Mill Name" class="form-control"> 
                                    </div>

                                        <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Quantity</label>
                                            <input type="number" name="Quantity" class="form-control" id="Quantity" placeholder="Enter Quantity "> 
                                        </div>

                                         <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Meter</label>
                                            <input type="number" name="meter" class="form-control" id="meter" placeholder="Enter Meter ">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="exampleInputEmail1" class="control-label">Type</label>
                                            <select class="form-control m-b-sm" id="nag_type" name="nag_type">
                                                <option value="Kurta">
                                                    Kurta
                                                </option>
                                                <option value="three_piece">
                                                    3 Piece
                                                </option>
                                            </select>
                                        </div>
                                       
    <div class="input-group form-group col-md-5">
    <input class="btn-file" type="file" name="fileToUpload" id="fileToUpload">
   

               
            </div>
          

                                             <div class="form-group">
                                  
                                            
                                             </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                      <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                                    </form>
                                    <div class="table-responsive">
                                        <table id="example" class="display table table-condensed" style="width: 100%; cellspacing: 0;">
                                        <thead>
                                            <tr>
                                                <th id="clickit">id</th>
                                                <th>Date</th>
                                                <th>Design#</th>
                                                <th>Slip #</th>
                                                <th>Mill Name</th>
                                                <th>Type</th>
                                                <th>Quantity</th>
                                                <th>To</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>id</th>
                                                <th>Date</th>
                                               <th>Design#</th>
                                                <th>Slip #</th>
                                                <th>Mill Name</th>
                                                <th>Type</th>
                                                <th>Quantity</th>
                                                <th>To</th>
                                                <th>Action</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php echo $Nags_list; ?>
                                           
                                        </tbody>
                                       </table>  
<script type="text/javascript">
 

  $(window).load(function(){
   function show_popup(){
      $("#clickit").click();
   };
   window.setTimeout( show_popup, 500 ); // 5 seconds
})
</script>
                                    </div>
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
                                                     window.location.href = "wapsi.php?yesdelete="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                
                                                 function add_note(show)
                                                {
                                                    
                                                     window.location.href = "notes.php?id="+show+"&showt=nags";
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

        <script src="assets/plugins/jquery-mockjax-master/jquery.mockjax.js"></script>
        <script src="assets/plugins/moment/moment.js"></script>
        <script src="assets/plugins/datatables/js/jquery.datatables.min.js"></script>
        <script src="assets/plugins/x-editable/bootstrap3-editable/js/bootstrap-editable.js"></script>
        <script src="assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="assets/js/modern.min.js"></script>

        <script src="assets/js/pages/table-data.js"></script>
        
    </body>
</html>