<?php
include('connect_to_mysql.php') ;
include('session.php');

$locate = "add_invoice.php";

// for checking the page if its authenticate for this page or not 
checkPage($locate);


if (isset($_GET['error'])) {
$error = $_GET['error'];
    echo "<script type='text/javascript'>alert(' $error !')</script>";

}

if (isset($_GET['ok'])) {

 if (isset($_POST['returnTo']))
 {
$ReturnTo = $_POST['returnTo'];
    if($ReturnTo=="products")
    {
      $Go = "return_inv.php";
      header("location: $Go");

    }else if($ReturnTo=="nags")
    {

      $Go = "return_inv_nag.php";
      header("location: $Go");

    }
 }
}else
{
 
 if (isset($_POST['returnTo']) && isset($_POST['returnId'])) {
$ReturnTo = $_POST['returnTo'];
$returnId = $_POST['returnId'];
    
    if($ReturnTo=="products")
    {
      $Go = "inv_return.php?id=$returnId";
      header("location: $Go");

    }else if($ReturnTo=="nags")
    {

      $Go = "inv_return_nag.php?id=$returnId";
      header("location: $Go");

    }
}
 }

include('header.php');
?>
            
            <div class="page-inner">
                <div class="page-title">
                    <h3>Enter Invoice Id </h3>
                    <div class="page-breadcrumb">
                       
                    </div>
                </div>
                <div id="main-wrapper">
                    <div class="row">
                    <div class="col-md-12">
                            <div class="panel panel-white">
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
                                
                                    <form name="entry1_form" action="return_page.php" method="post" enctype="multipart/form-data">
                                      <div class="row text-center well well-sm">
                                        <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Return Type <span class="text-danger">*</span></strong></label>
                                           <select name="returnTo" class="form-control" id="returnTo">
                                               <option value="products">For Products</option>
                                               <option value="nags">For Nags</option>
                                           </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label class="control-label"><strong>Return ID <span class="text-danger">*</span></strong></label>
                                            <input type="text" class="form-control" name="returnId" id="returnId" placeholder="INV-12412 (etc)">
                                        </div>

                                      </div>
                                       <div class="form-group text-center">
                                    <input type="submit" value="Return This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                      }
                                    </script>
                                             </div>
                                    </form>

                                    <div class="row">
                                    <form name="entry1_form" action="return_page.php?ok=ok" method="post" enctype="multipart/form-data">
                                      <div class="row text-center well well-sm">
                                        <div class="form-group col-md-12">
                                            <label class="control-label"><strong>Return Type <span class="text-danger">*</span></strong></label>
                                           <select name="returnTo" class="form-control" id="returnTo">
                                               <option value="products">For Products</option>
                                               <option value="nags">For Nags</option>
                                           </select>
                                        </div>
 

                                      </div>
                                       <div class="form-group text-center">
                                    <input type="submit" value="GO +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" onclick="btnsubmt()">
                                    <script type="text/javascript">
                                      function btnsubmt()
                                      {

                                         var btnsbm = document.getElementById("btnsbm");
                                         btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";

                                      }
                                    </script>
                                             </div>
                                    </form>
                                    </div>
                                    <br/>
                                    <br/>
                                    <br/>
                                    <br/>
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
        <script src="assets/js/pages/form-elements.js"></script>
        <script src="assets/plugins/select2/js/select2.min.js"></script>
        <script src="assets/js/pages/form-select2.js"></script>
        
    </body>
</html>