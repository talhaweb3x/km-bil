<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "products.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['show'])) {
$error = $_GET['show'];
    echo "<script type='text/javascript'>alert('$error!')</script>";

}

// Delete Item Question to Admin, and Delete Product if they choose
if (isset($_GET['yesdelete'])) {
    // remove item from system and delete its picture
    // delete from database
    $id_to_delete = $_GET['yesdelete'];
    $sql = mysqli_query($con,"DELETE FROM was_product WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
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
    
    header("location: $locate"); 
    exit();
}

if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $product_list = "";
    $sql = mysqli_query($con, "SELECT p.id Pid,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName, n.design_no NDno,p.orig_qty POrigQTY FROM was_product p, was_users u, was_package n where p.old_designid = n.id  and p.user_id=u.id  and p.id='$id' and p.shop_id='$UShop'");
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $product_list = "";
    $sql = mysqli_query($con, "SELECT p.id Pid,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName, n.design_no NDno,p.orig_qty POrigQTY FROM was_product p, was_users u, was_package n where p.old_designid = n.id  and p.user_id=u.id  and p.date_time > DATE_SUB(NOW(), INTERVAL $FilterDay $FilterYear) and p.user_id= u.id and p.shop_id='$UShop'");
}else if(isset($_GET['recievestatus']))
{
    $recievestatus = $_GET['recievestatus'];
    
    $product_list = "";
   if($recievestatus=="2")
   {
    $sql = mysqli_query($con, "SELECT p.id Pid,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName,p.design_no NDno,p.orig_qty POrigQTY FROM was_product p, was_users u where  p.user_id= u.id and p.shop_id='$UShop' and p.quantity>0");
   }else
   {
     $sql = mysqli_query($con, "SELECT p.id Pid,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName,p.design_no NDno,p.orig_qty POrigQTY FROM was_product p, was_users u where p.old_designid =0 and p.user_id= u.id and p.shop_id='$UShop'");
   }
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $product_list = "";
    $sql = mysqli_query($con, "SELECT p.id Pid,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName, n.design_no NDno,p.orig_qty POrigQTY FROM was_product p, was_users u, was_package n where p.old_designid = n.id  and p.user_id=u.id  and p.quantity < 1 and p.shop_id='$UShop'");
}else if(isset($_GET['start']))
{
     $product_list = "";
    $sql = mysqli_query($con, "SELECT p.id Pid,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName, n.design_no NDno,p.orig_qty POrigQTY FROM was_product p, was_users u, was_package n where p.old_designid = n.id  and p.user_id=u.id  and p.quantity >= 0 and p.shop_id='$UShop' ORDER BY p.id DESC LIMIT 200");
  
}
else{

    $product_list = "";
    $sql = mysqli_query($con, "SELECT p.id Pid,p.design_no PDno,p.old_designid PoldDid,p.price Pprice,p.meter Pmeter,p.quantity PQty,p.type Ptype, p.design_pic PDpic,p.notes Pnotes,p.date_time PDateTime, u.full_name UName, n.design_no NDno,p.orig_qty POrigQTY FROM was_product p, was_users u, was_package n where p.old_designid = n.id  and p.user_id=u.id  and p.quantity >= 0 and p.shop_id='$UShop'");
  
}

$productCount = mysqli_num_rows($sql); // count the output amount
if ($productCount > 0) {
    while($row = mysqli_fetch_array($sql)){ 
             $id = $row["Pid"];
             $UFullName = $row["UName"];
             $PDateTime = $row["PDateTime"];
             $PDesignNo = $row["PDno"];
             $PoldDesignNo = $row["NDno"];
             $PoldDesignid = $row["PoldDid"];
             $Pprice = $row["Pprice"];
             $Pmeter = $row["Pmeter"];
             $Pquantity = $row["PQty"];
             $PDesignPic = $row["PDpic"];
             $Pnotes = $row["Pnotes"];
             $PType = $row["Ptype"];
             $POrigQTY = $row["POrigQTY"];
             $time = strtotime($PDateTime);
             $Dt = date("d-m-y g:i A", $time);

             if($Pquantity<1)
             {
                $ButtonShow = "<button class='btn btn-success m-b-sm' onclick='alert('All Pieces Were Sold')'><i class='fa fa-bookmark'></i> SOLD</button> | <button class='btn btn-warning m-b-sm' onclick='show_qty($id);'><i class='fa fa-file-archive-o'></i> Qty</button> | <button class='btn btn-info m-b-sm' onclick='story_nag($id)'><i class='fa fa-area-chart'></i> Story</button> ";
             }else
             {
                $ButtonShow = "<div class='btn-group m-b-sm'>
                                            
                                          <button type='button' class='btn btn-primary dropdown-toggle' data-toggle='dropdown' aria-expanded='false'>
                                              <i class='fa fa-gears'></i>  Action <span class='caret'></span>
                                            </button>
                                            <ul class='dropdown-menu' role='menu'>
                                                <li><a href='javascript:;' onclick='show_nag($id);'><i class='fa fa-search'></i>View</a></li>
                                                <li><a href='javascript:;' onclick='show_qty($id);'><i class='fa fa-search'></i>QTY </a></li>
                                                <li><a href='javascript:;' onclick='delete_nag($id);'><i class='fa fa-thumbs-down'></i> Delete</button></a></li>
                                                <li><a href='javascript:;' onclick='add_note($id);'><i class='fa fa-file-archive-o'></i> Add Note</button></a></li>
                                                <li class='divider'></li>
                                            </ul>
                                            </div>| <button class='btn btn-info m-b-sm' onclick='story_nag($id)'><i class='fa fa-area-chart'></i> Story</button></td>";
             }


             $product_list .= "<tr>
                                                <td>$id</td>
                                                <td>$Dt</td>
                                                <td><a href='uploads/products/$PDesignPic' target='_blank' class='btn btn-info'><i class='fa fa-image'></i>$PDesignNo  </a></td>
                                                <td>$UFullName  </td>
                                                <td>$Pprice .00 Rs</td>
                                                <td>$Pquantity</td>
                                                <td>$POrigQTY</td>
                                                <td><a href='sales_show.php?id=0&type=products&typefrom=$PType&filterday=1&filteryear=year' target='_blank' class='btn btn-warning'>$PType</a></td>
                                                <td>$PoldDesignNo</td>
                                                <td> $ButtonShow
                                            </tr> ";
    }
} else {
    $product_list = "You have no Nags in Store Yet Please Add One";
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
                                <div class="panel-heading">
                                    <h4 class="panel-title">View All Nags/Products</h4>
                                     <div class="text-right">
                                    <form action="products.php?advancedFilter=1">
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
                                    <button type="button" class="btn btn-primary m-b-sm" onclick="window.location.href = 'products.php'">All Products</button>
                                    <button type="button" class="btn btn-info m-b-sm" onclick="window.location.href = 'products.php?recievestatus=2'">Available   Products</button>
                                    <button type="button" class="btn btn-info m-b-sm" onclick="window.location.href = 'products.php?recievestatus=1'">Ready Made Products</button>
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="window.location.href = 'products.php?filter=1'">Sold Products</button>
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
 

  $(window).load(function(){
   function show_popup(){
      $("#clickit").click();
   };
   window.setTimeout( show_popup, 500 ); // 5 seconds
})
</script>
                                      <table id="example" class="display table table-condensed" style="width: 100%; cellspacing: 0;">
                                        <thead>
                                            <tr>
                                                <th id="clickit">No</th>
                                                <th>Date</th>
                                                <th>Design#</th>
                                                <th>Added By</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Orig Qty</th>
                                                <th>Type</th>
                                                <th>Nag #</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Date</th>
                                                <th>Design#</th>
                                                <th>Added By</th>
                                                <th>Price</th>
                                                <th>Quantity</th>
                                                <th>Orig Qty</th>
                                                <th>Type</th>
                                                <th>Nag #</th>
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
                                                function delete_nag(del)
                                                {
                                                    var r = confirm("Are you Sure You want To Delete This !");
                                                     if (r == true) {
                                                     var link = "products.php?yesdelete="+del;
                                                     window.open(link);
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     var link = "show.php?id="+show+"&showt=product";
                                                     window.open(link);
                                                }
                                                 function show_qty(show)
                                                {
                                                    
                                                     var link = "prod_qty.php?id="+show;
                                                     window.open(link);
                                                }
                                                function story_nag(show)
                                                {
                                                    
                                                     var link = "nag_story.php?id="+show+"&showt=product";
                                                     window.open(link);
                                                }
                                                 function add_note(show)
                                                {
                                                    
                                                     var link = "notes.php?id="+show+"&showt=product";
                                                     window.open(link);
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