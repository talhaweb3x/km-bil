<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "packages.php";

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
    $sql = mysqli_query($con,"DELETE FROM was_nags WHERE id='$id_to_delete' LIMIT 1") or die (mysqli_error($con));
    // unlink the image from server
    // Remove The Pic -------------------------------------------\
    if(isset($_GET['picid']))
    {
        $id_to_delete = $_GET['picid'];
    if($id_to_delete!="null.jpg")
    {
        $pictodelete = ("uploads/nags/$id_to_delete");
    if (file_exists($pictodelete)) {
                unlink($pictodelete);
    }
    }
    }
    
    header("location: $locate"); 
    exit();
}
$filterArr = array();


if(isset($_GET['id']))
{
    $id = $_GET['id'];
    $filterArr['id'] = $_GET['id'];
    $Nags_list = "";
}else if(isset($_GET['filterday']))
{
    $FilterDay = $_GET['filterday'];
    $FilterYear = $_GET['filteryear'];
    $filterArr['filterday'] = $_GET['filterday'];
    $filterArr['filteryear'] = $_GET['filteryear'];
    $Nags_list = "";
}else if(isset($_GET['filter']))
{
    $custom = $_GET['filter'];
    $filterArr['filter'] = $_GET['filter'];
    $Nags_list = "";
}else if(isset($_GET['start']))
{
     $Nags_list = "";
    $filterArr['start'] = $_GET['start'];
}
else{

    $Nags_list = "";
  
}
include('header.php');
?>

            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Nag/Package Details</h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                <div class="panel-heading">
                                    <h4 class="panel-title">View All Nags/Packages</h4>
                                     <div class="text-right">
                                    <form action="packages.php?advancedFilter=1">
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
                                    <button type="button" class="btn btn-primary m-b-sm" onclick="window.location.href = 'packages.php'">See All Nag</button>
                                    <button type="button" class="btn btn-warning m-b-sm" onclick="window.location.href = 'add_package.php'">Add New Nag</button>
                                    <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'packages.php?filter=notready'">Not In Godam</button>
                                    <button type="button" class="btn btn-success m-b-sm" onclick="window.location.href = 'packages.php?filter=ready'">In Godam </button>
                                    <button type="button" class="btn btn-danger m-b-sm" onclick="bulkApprove('send');" id="btnAreaSend">Bulk Approved  </button> 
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
                                                <th id="clickit">No</th>
                                                <th>Date</th>
                                                <th>Design#</th>
                                                <th>Added By</th>
                                                <th>Mill Name</th>
                                                <th>Type</th>
                                                <th>Quantity</th>
                                                <th>Recipt</th>
                                            </tr>
                                        </thead>
                                        <tfoot>
                                            <tr>
                                                <th>No</th>
                                                <th>Date</th>
                                                <th>Design#</th>
                                                <th>Added By</th>
                                                <th>Mill Name</th>
                                                <th>Type</th>
                                                <th>Qty</th>
                                                <th>Recipt</th>
                                            </tr>
                                        </tfoot>
                                        <tbody>
                                           
                                        </tbody>
                                       </table>  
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
            "url": "app/packages_model.php",
            "type": "GET", 
            data: reqFilter,
        },
        "language": {
              "emptyTable": "Please Wait ... Data Load Ho Rha hey "
            },
        "columns": [
            { "title": "No",             "data": "1" },
           { "title": "Date",           "data": "2" },
           { "title": "Design#",        "data": "3" },
           { "title": "Added BY",       "data": "4" },
           { "title": "Mill Name",      "data": "5" },
           { "title": "Type",            "data": "6" },
           { "title": "Qty",             "data": "7" },    
           { "title": "Recipt",         "data": "8" }
        ]
       } );
  }
</script>
<script type="text/javascript">
  function bulkApprove(type)
  {
    var searchIDs = $('.ship:checked').map(function(){
          return $(this).val();
      });
 
    var ids = searchIDs.get();
    $("#btnArea").html("<button type='button' class='btn btn-md btn-danger'>Loading......</button>");
      //------------ 
    var tempButton = $("#btnAreaSend").html();
      $("#btnAreaSend").html("<button type='button' class='btn btn-md btn-danger'>Loading......</button>");
      if(ids == ""){
        alert("Please Select   Slips to approve");
        $("#btnAreaSend").html(tempButton);
        return(false);
      }
      $.post('app/PackagesSlipController.php?task=AssignTaskAndBulkApprove',{slips:ids})
        .done(function(e){ 
          window.location.href = e;    
        })
        .fail(function(xhr, status, error) {
            // error handling
          $("#btnArea").html(tempButton);
            alert("Builty Failed ..Please Check Your Builty Qty or Maybe Its Internet Issue Please Try Again & REFRESH "); 
            console.log(xhr);
            console.log(status);
            console.log(error);
      });
  }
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
                                                     window.location.href = "packages.php?yesdelete="+del;
                                                    } else {
                                                         txt = "You pressed Cancel!";
                                                    }
                                                }
                                                function show_nag(show)
                                                {
                                                    
                                                     window.location.href = "show.php?id="+show+"&showt=oldNags";
                                                }
                                                function edit_nag(show)
                                                {
                                                    
                                                     window.location.href = "add_package.php?updateid="+show;
                                                }
                                                function show_nag_Title(show)
                                                {
                                                    
                                                     window.location.href = "show.php?id="+show+"&showt=oldnag_details";
                                                }
                                                function approve_nag(show)
                                                {
                                                    
                                                     window.location.href = "app_nag.php?id="+show+"&showt=nags";
                                                      var btnsbm = document.getElementById("appsubmit"); 
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";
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