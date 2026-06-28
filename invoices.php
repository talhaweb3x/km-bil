<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "invoices.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}
$showDate = "";
// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
     $id_to_delete = $_GET['yesdelete'];
       $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.id='$id_to_delete' ");
       $productCount = mysqli_num_rows($sql); // count the output amount
       if ($productCount > 0) {
           while($row = mysqli_fetch_array($sql)){ 
              $invoice_id = $row["invoice_id"];
          }
      }

   
    $sql = mysqli_query($con,"DELETE FROM was_invoice WHERE invoice_id='$invoice_id' ") or die (mysqli_error($con));
    // unlink the image from server
    // Remove The Pic -------------------------------------------\
    // chng in 11 november 2017
if (isset($_GET['picid'])) {
    $id_to_delete = $_GET['picid'];
    if($id_to_delete!="null.jpg")
    {
        $pictodelete = ("uploads/products/$id_to_delete");
        if (file_exists($pictodelete)) {
                unlink($pictodelete);
        }
    }
}  
    
    header("location: $locate?show=Delete Successfully"); 
    exit();
}
$look = "";
$filterArr = array();
if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $filterArr['id'] = $_GET['id'];
    $product_list = "";
    $sql = mysqli_query($con, "SELECT * FROM was_invoice p where  p.id='$id' and p.shop_id='$UShop' GROUP BY p.invoice_id");
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $filterArr['filterday'] = $_GET['filterday'];
    $filterArr['filteryear'] = $_GET['filteryear'];
    $product_list = "";
    $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and p.shop_id='$UShop' GROUP BY p.invoice_id");
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $filterArr['filter'] = $_GET['filter'];
    $product_list = "";
    $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.status = 'unpaid'  and p.shop_id='$UShop' GROUP BY p.invoice_id");
}else if(isset($_GET['type']))
{
    $look = 1;
    $custom = $_GET['type'];
    $filterArr['type'] = $_GET['type'];
    if($custom=="wapsi_bill")
    {
        $look = 2;
    }else if($custom=="Products")
    {

        $look = 0;
    }
    $product_list = "";
    $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.type='$custom'  and p.shop_id='$UShop' GROUP BY p.invoice_id");
}else if(isset($_GET['start']))
{
    $filterArr['start'] = $_GET['start'];
  $look = 0;

    $product_list = "";
    $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.shop_id='$UShop' GROUP BY p.invoice_id ORDER BY p.id DESC LIMIT 200");

}
else{
    $look = 0;

    $product_list = "";
    $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.shop_id='$UShop' GROUP BY p.invoice_id");

     if (isset($_GET['s_date']) && isset($_GET['e_date']))  
        {
            $targetStartDate = $_GET['s_date'];
            $filterArr['s_date'] = $_GET['s_date'];
             $timestamp = strtotime($targetStartDate);
            $targetStartDate = date('Y-m-d', $timestamp);

            $targetEndDate = $_GET['e_date']; 
            $filterArr['e_date'] = $_GET['e_date'];
            $timestamp = strtotime($targetEndDate);
            $targetEndDate = date('Y-m-d', $timestamp);
            $GoDate = true;

            $showDate = $targetStartDate ." To " . $targetEndDate;

            $sql = mysqli_query($con, "SELECT * FROM was_invoice p where p.shop_id='$UShop' and p.date_time BETWEEN '$targetStartDate' AND '$targetEndDate' GROUP BY p.invoice_id");
        } 
  
}
$TotalPayAmount = $TotalDueAmount = 0;
$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
              $id = $row["id"];
             $SInvoiceId = $row["invoice_id"];
             $SitemName = $row["item_name"];
             $StotalItems = $row["total_items"];
             $Sitemid = $row["item_id"];
             $Sitemrate = $row["item_rate"];
             $SitemQty = $row["item_quantity"];
             $SitemTotal = $row["item_total"];
             $SitemDiscount = $row["item_discount"];
             $SpayAmount = $row["pay_amount"];
             $SamountToPay = $row["amount_to_pay"];
             $ScustId = $row["cust_id"];
             $ScustName = $row["cust_name"];
             $SsubTotal = $row["sub_total"];
             $STotalPrice = $row["total_price"];
             $Sstatus = $row["status"];
             $SdateTime = $row["date_time"];
             $SdueDate = $row["due_date"];
             $Snotes = $row["notes"];
             $Suserid = $row["user_id"];
             $SshopId = $row["shop_id"];
             $SuserName = $row["cust_name"];
             $SshopName = $row["shop_name"];
             $Stype = $row["type"];
             $time = strtotime($SdateTime);
             $Dt = date("d-m-y g:i A", $time);

             $timedue = strtotime($SdueDate);
             $DtDue = date("d-m-y g:i A", $timedue);
 
             if($Sstatus!='cancell')
             {
             $TotalPayAmount += $SpayAmount;
             $TotalDueAmount += $SamountToPay;
             }
    }
}  

include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3> Details</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                               <form name="entry1_form" action="<? echo $locate;?>" method="get" enctype="multipart/form-data">
                                      <div class="row text-center well well-sm">
                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Start Date <span class="text-danger">*</span></strong></label>

                                            <input type="text" id="s_date" name="s_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                           
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label class="control-label"><strong>End Date <span class="text-danger">*</span></strong></label>
                                            <input type="text" id="e_date" name="e_date" placeholder="MM/DD/YY" class="form-control date-picker" >
                                        </div> 
                                       <div class="form-group col-md-4">
                                            <label class="control-label"><strong>Action <span class="text-danger">*</span></strong></label>

                                    <input type="submit" value="Show +" name="submit"  class="btn btn-success btn-addon m-b-sm col-md-12" id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                      }
                                    </script>
                                             </div>
                                      </div>
                                    </form>
                                <div class="panel-heading">
                                    <h4 class="panel-title">View All Invoices <? echo $showDate; ?></h4>

                                     <div class="text-right">
                                    <form action="invoices.php?advancedFilter=1">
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
                    <div class="col-md-12">
                                           <div class="col-md-6">
                                            <p style="font-size: 18px;" class="text-danger"> <b> Total Due Amount : </b> <u><? echo $TotalDueAmount; ?>.00 Rs</u> </p>

                                           </div>
                                           <div class="col-md-6">
                                            <p style="font-size: 18px;" class="text-success">  <b> Total Pay Amount : </b><u> <? echo $TotalPayAmount; ?> .00 Rs</u>  </p>

                                           </div>
                    </div>
                                <div class="panel-body">
                                    <button type="button" class="btn btn-primary m-b-sm" onclick="window.location.href = 'invoices.php'">All Invoices</button>
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="window.location.href = 'invoices.php?type=ProductBill'">All ProductBills</button>
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="window.location.href = 'invoices.php?type=Products'">Product Invoices</button>
                                    <button type="button" class="btn btn-info m-b-sm" onclick="window.location.href = 'invoices.php?type=Nags'">Nag Bills</button>
                                    <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'invoices.php?type=wapsi_bill'">Wapsi Bills</button>
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="window.location.href = 'invoices.php?type=return-product'">Product Return Bills</button>
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="window.location.href = 'invoices.php?type=return-nags'">Nag Return Bills</button>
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
<script type="text/javascript">
 $(document).ready( function () {
    loadData();
       } );

  $(window).load(function(){
   function show_popup(){
      $("#clickit").click();
   };
   window.setTimeout( show_popup, 100 ); // 5 seconds
});
  function loadData(req=0)
  {
    if(req==0)
    {
        var reqFilter = <?=json_encode($filterArr);?>;
    }else{
        var reqFilter = req;

    }
       $('#example').dataTable( {
         "processing": true,
         "retrieve": true,
        "ajax": {
            "url": "app/invoices_model.php",
            "type": "GET", 
            data: reqFilter,
        },
        "language": {
              "emptyTable": "Please Wait ... Data Load Ho Rha hey "
            },
        "columns": [
            { "title": "No",             "data": "1" },
           { "title": "Date",           "data": "2" },
           { "title": "Invoice#",        "data": "3" },
           { "title": "Due Date",       "data": "4" },
           { "title": "Total Items",      "data": "5" },
           { "title": "Pay Amount",            "data": "6" },
           { "title": "Customer",             "data": "7" },    
           { "title": "Total",             "data": "8" },    
           { "title": "Action",         "data": "9" }
        ]
       } );
  }
</script>                                        
                                    <table id="example" class="display table table-condensed" style="width: 100%; cellspacing: 0;">
                                        <thead>
                                            <tr>
                                                <th id="clickit">No</th>
                                                <th>Date</th>
                                                <th>Invoice #</th>
                                                <th>Due Date</th>
                                                <th>Total Items</th>
                                                <th>Pay Amount</th>
                                                <th>Customer</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                               <th>No</th>
                                               <th>Date</th>
                                                <th>Invoice #</th>
                                                <th>Due Date</th>
                                                <th>Total Items</th>
                                                <th>Pay Amount</th>
                                                <th>Customer</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                            <?php echo $product_list; ?>
                                           
                                        </tbody>
                                       </table>  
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
                                                function delete_nag(del,type)
                                                {
                                                    var r = confirm("Are you Sure You want To Cancell This !");
                                                     if (r == true) {
                                                     window.location.href = "delete.php?id="+del+"&type="+type;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function edit_nag(del,type)
                                                {
                                                    var r = confirm("Are you Sure You want To Edit This  and Make New Invoice !");
                                                     if (r == true) {
                                                     window.location.href = "inv_nag_edit.php?id="+del+"&type="+type;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function edit_product(del,type)
                                                {
                                                    var r = confirm("Are you Sure You want To Edit This  and Make New Invoice !");
                                                     if (r == true) {
                                                     window.location.href = "inv_edit.php?id="+del+"&type="+type;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show,look)
                                                {
                                                    if(look==0)
                                                    {
                                                       var go = "invoice_show.php?id="+show+"&type=wapsi_bill";
                                                     window.open(go,'_blank' );

                                                    }else if(look==1)
                                                    {
                                                     var go = "invoice_show.php?id="+show+"&type=producs";
                                                     window.open(go,'_blank' );

                                                    }else if(look==2)
                                                    {
                                                     var go = "invoice_show.php?id="+show+"&type=return-product";
                                                     window.open(go,'_blank' );

                                                    }else if(look==3)
                                                    {
                                                     var go = "invoice_show.php?id="+show+"&type=nags";
                                                     window.open(go,'_blank' );

                                                    }else if(look==4)
                                                    {
                                                     var go = "invoice_show.php?id="+show+"&type=return-nags";
                                                     window.open(go,'_blank' );

                                                    }else
                                                    {
                                                      var go = "invoice_show.php?id="+show+"&type=nags";
                                                     window.open(go,'_blank' );

                                                    }
                                                    
                                                }
                                                function story_nag(show)
                                                {
                                                    
                                                     window.location.href = "nag_story.php?id="+show+"&type=producs";
                                                }
                                                 function add_note(show)
                                                {
                                                    
                                                     window.location.href = "notes.php?id="+show+"&showt=invoice";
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