<div class="page-inner">
  <div class="page-title">
    <h3>Add Bulk Reciveing Embroidery Slips</h3>
    <div class="page-breadcrumb">

    </div>
  </div>
  <div id="main-wrapper">
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-white">
          <div class="panel-heading clearfix">
            <h4 class="panel-title">Add Bulk Reciveing Embroidery Slips </h4>
          </div>
 
       <div id="form1" class="panel-body visible ">
        <form  id="formPost" onSubmit="return btnsubmt();" name="entry1_form" action="app/addBulkSlipsController.php" method="post" enctype="multipart/form-data">
         <!-- this is from where all fields come from JS -->


         
        <div class="form-group col-md-3">
          <label for="exampleInputEmail1" class="control-label"><strong>Nag<span class="text-danger">*</span></strong></label>
          <select class="js-states form-control reqInput"  tabindex="1" style=" width: 100%" id="inputNag"   data-name="Nag" onchange="setUpNag();" >
            <optgroup label="All Companies">
              <?php echo $nag_list; ?>
            </optgroup>
          </select>
          <span class="hide" id="nagCurrentId">0</span>
          <span class="hide" id="nagTotalQty">0</span>
          <span class="hide" id="nagCurrentQty">0</span>
          <span class="hide" id="nagCompanyId">0</span>
          <span class="hide" id="nagCompanyName">0</span>
        </div>
        <div class="form-group col-md-2">
          <label for="exampleInputEmail1" class="control-label"><strong>Slip Code<span class="text-danger">*</span></strong></label>
          <input type="text" id="inputSlipCode" tabindex="2"  data-name="code"  class="form-control  reqInput" onchange="getSlipCodeData();">
        </div>
        <div class="form-group col-md-2">
          <label for="exampleInputEmail1" class="control-label"><strong>Reciever<span class="text-danger">*</span></strong></label>
          <input type="text" id="inputReciever"  tabindex="3" data-name="reciever_name"  class="form-control reqInput" >
        </div>
        
        <div class="form-group col-md-2">
          <label for="exampleInputEmail1" class="control-label"><strong>Qty<span class="text-danger">*</span></strong></label>
          <input type="number" id="inputQty" tabindex="4" data-name="piece_qty"   class="form-control reqInput">
        </div>
        <div class="form-group col-md-3">
          <label for="exampleInputEmail1" class="control-label"><strong>Company<span class="text-danger">*</span></strong></label>
          <select class="js-states form-control reqInput" tabindex="5" style=" width: 100%" id="inputCompany" data-name="send_to"  >
            <optgroup label="All Companies">
              <?php echo $comp_list; ?>
            </optgroup>
          </select>
        </div>


      <div class="  form-group col-md-4">
        <label for="slipPhoto" class="control-label"><strong>Slip Photo</strong></label>
        <a href="#" target="_blank" id="showImgLink" > <img src="" width="100px" id="showImg" /></a>
        <div style="position:relative;">
          <a class='btn btn-primary' href='javascript:;'>
            Choose File...
            <input type="file"   class="fileUpload" name="fileToUploadSlip" id="fileToUploadSlip" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info-slip").html($(this).val());'>
          </a>
          &nbsp;
          <span class='label label-info' id="upload-file-info-slip"></span>
        </div>
      </div>
      <div class="  form-group col-md-4">
        <label for="userPhoto" class="control-label"><strong>User Photo</strong></label>
        <div style="position:relative;">
          <a class='btn btn-primary' href='javascript:;'>
            Choose File...
            <input type="file"  class="fileUpload" name="fileToUploadUser" id="fileToUploadUser" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' name="file_source" size="40"  onchange='$("#upload-file-info-user").html($(this).val());'>
          </a>
          &nbsp;
          <span class='label label-info' id="upload-file-info-user"></span>
        </div>
      </div>

      <div class="form-group col-md-4">
        <br/> 
        <button type="button" class="col-md-12 btn btn-lg btn-success" onclick="addThis();" tabindex="6">ADD THIS +</button>
      </div>
       <div id="containerFrame" class="col-md-12"></div>

       <div id="container" class="col-md-12 well well-sm">
         <div class="col-md-1"><strong>Sr</strong></div>
         <div class="col-md-2"><strong>Nag</strong></div>
         <div class="col-md-2"><strong>Code</strong></div>
         <div class="col-md-2"><strong>Reciever Name</strong></div>
         <div class="col-md-2"><strong>Qty</strong></div>
         <div class="col-md-1"><strong>Company</strong></div>
         <div class="col-md-1"><strong>Slip Photo</strong></div>
         <div class="col-md-1"><strong>User Photo</strong></div>
       </div>
       <div class="row"></div>

      <div class="form-group">
        <input type="submit" value="Add This +" name="submit"  class="btn btn-success btn-addon m-b-sm " id="btnsbm" >
        <script type="text/javascript">
          function btnsubmt()
          {
            isOk = true;
            $('.req').each(function(){
              if($(this).val() == "" || $(this).val() == undefined)
              {
                isOk = false;
                $(this).focus();
              }
            });
            if(!isOk)
            {
              alert("Please Fill All Required Fields");return(false);
            }
             var btnsbm = document.getElementById("btnsbm");
             btnsbm.className = "btn btn-success btn-addon m-b-sm disabled";
              return(true);
           }
       </script>
     </div>
   </form>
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
<script type="text/javascript">
  var row = 1;
  var globalOk = true;
  function getSlipCodeData()
  {
    code = $("#inputSlipCode").val();
     $.post('app/utils.php?type=getSlipCode&slip_type=recieve&slip_for=embroidery',{code:code})
          .done(function(e){ 
            data = JSON.parse(e);
            data = data.data;
            console.log(data);
            if(data.success == "1")
            {
              if(parseInt($("#nagCurrentId").html()) != parseInt(data.nag_id))
              {
                globalOk = false;
                alert("Invalid Nag Please Check Code ");return(false);
              }
                globalOk = true;
              // $("#inputNag").val(data.nag_id+"@"+data.quantity+"@"+data.total_qty).change();
              $("#inputQty").val(data.qty_left);
              $("#nagCurrentId").html(data.nag_id);

              $("#nagCompanyId").html(data.company_id);
              $("#nagCompanyName").html(data.company_name);

              $("#nagCurrentQty").html(data.qty_left);
              $("#nagTotalQty").html(data.qty_left);
              $("#inputCompany").val(data.company_id+"@"+data.company_name).change();
            }else
            {
              alert("No Data Found ");
            }
          })
          .fail(function(xhr, status, error) {
              // error handling
              alert("Slip Code Data not Found Please Check again "); 
              console.log(xhr);
              console.log(status);
              console.log(error);
              $("#btnArea").html(tempButton);
        });
  }
  function setUpNag()
  {
    var arr = $("#inputNag option:selected").val().split("@");
    resetFields();
    var type = "was_package";
    $.post('app/utils.php?type=getNagPhoto',{nagid:arr[0],type:type})
          .done(function(e){ 
            picURL = "uploads/nags/"+e;
             $("#showImg").attr("src",picURL);
             $("#showImgLink").attr("href",picURL);
          })
          .fail(function(xhr, status, error) {
              // error handling
              alert("Image Data not Found Please Check again "); 
              console.log(xhr);
              console.log(status);
              console.log(error); 
        });
    $("#nagCurrentId").html(arr[0]);
    $("#nagCurrentQty").html(arr[1]);
    $("#nagTotalQty").html(arr[2]);
    $("#nagCompanyId").html(0);
    $("#nagCompanyName").html(0);
    var item_id = arr[0];
    var container = document.getElementById("containerFrame");
    while (container.hasChildNodes()) {
              container.removeChild(container.lastChild);
          }
    var iframe = document.createElement('iframe');
    iframe.setAttribute('width', '100%'); 
    iframe.setAttribute('height', '250'); 
    iframe.src = 'quick_details.php?id='+item_id;
    container.appendChild(iframe);
  }
  function RemoveThis(rowNo)
  {
    $("#divHolders").each(function(){
      if($(this).attr("data-row") == rowNo)
      {
        $(this).remove();
      }
    });
  }
  function addThis()
  {
    if(!globalOk)
    {
      alert("Please select Nag or Code again its something wrong with the code data");return(false);
    }
      html = '';
      html += '<div class="col-md-12" id="divHolders" data-row="'+row+'">';
       html += '<select class="form-control req m-b-sm hide" id="slip" name="slip" > <option value="recieve"> Recieving Slip </option> </select>';
      html += '<select class="form-control req m-b-sm hide" id="slip_type" name="slip_type" > <option value="embroidery"> Embroidery </option> </select>';
       html += '<select class="form-control req m-b-sm hide" id="slip" name="slip" > <option value="recieve"> Recieving Slip </option> </select>';
      html += '<div class="col-md-1"><button class="btn btn-danger" onclick="RemoveThis('+row+')">'+row+'X</button></div>';
        isOk = true;
    $(".reqInput").each(function(){
      if(($(this).val() == undefined || $(this).val() == "") && $(this).attr('data-name') != "code")
      {
        alert("You have to fill all fields ");
        $(this).focus();
        isOk = false;
        return(false);
      }
      if(parseInt($("#nagCurrentQty").html()) < parseInt($("#inputQty").val()))
      {
        alert("Sorry Current Qty of this Nag is "+$("#nagCurrentQty").html()+" And you are trying to add"+$("#inputQty").val()+" Qty Please Check");
        isOk = false;
        return(false);
      }
      var arr = $("#inputNag option:selected").val().split("@");
      var comparr = $("#inputCompany option:selected").val().split("@");
      var currentNagId = arr[0];
      var currentCompany = comparr[0];
      if(parseInt($("#nagCurrentId").html()) != currentNagId)
      {
        alert("Nag not match with Slip Code Please Re Check Nag Code and Nag");
        isOk = false;
        return(false);
      }else if(parseInt($("#nagCompanyId").html()) == 0 || parseInt($("#nagCompanyId").html()) != currentCompany)
      {
         alert("Comapny Not Match with Slip Code Please Check Code Company is "+$("#nagCompanyName").html());
        isOk = false;
        return(false);
      }
      if($(this).is("select"))
      {
         html += '<div class="form-group col-md-2" id="block_'+$(this).attr("data-name")+'"><select class="form-control1 req" title="'+$(this).attr("data-name")+'" name="'+$(this).attr("data-name")+'[]" readonly><option value="'+$(this).val()+'">'+$("option:selected",$(this)).text()+'</option> </select></div>';
      }else if($(this).is("input"))
      {
        if($(this).attr("data-name") == "piece_qty")
        {
          html += '<div class="form-group col-md-1" id="block_'+$(this).attr("data-name")+'"><input class="form-control1 req" title="'+$(this).attr("data-name")+'" type="text" name="'+$(this).attr("data-name")+'[]" placeholder="'+$(this).attr("data-name")+'" max="'+$(this).val()+'" value="'+$(this).val()+'" readonly /></div>';
        }else
        {
          html += '<div class="form-group col-md-2" id="block_'+$(this).attr("data-name")+'"><input class="form-control1 req" title="'+$(this).attr("data-name")+'" type="text" name="'+$(this).attr("data-name")+'[]" placeholder="'+$(this).attr("data-name")+'" readonly value="'+$(this).val()+'" /></div>';
        }
      }
    });
    if(isOk)
    {
      var file = $("#fileToUploadSlip").clone();
      file.attr("name","fileToUploadSlip[]");
      file.attr("style","width: 100%;");
      html += ' <div class="col-md-1"> <span class="" id="file_'+row+'"></span></div>';

       var fileUser = $("#fileToUploadUser").clone();
      fileUser.attr("name","fileToUploadUser[]");
      fileUser.attr("style","width: 100%;");
      html += ' <div class="col-md-1"> <span class="" id="fileUser_'+row+'"></span></div>';

      html += '</div>';
      $("#container").append(html);
      $("#file_"+row).append(file);
      $("#fileUser_"+row).append(fileUser);
      row++;
      resetFields();
    }
  }
  function resetFields(){
    $(".reqInput").each(function(){
      if($(this).is("select"))
      {
          
      }else
      {
        $(this).val(null);
      }
    });

    $("#nagCurrentId").html('0');
    $("#nagCurrentQty").html('0');
    $("#nagTotalQty").html('0');
    $("#nagCompanyId").html('0');
    $("#nagCompanyName").html('0');
  }
</script>

<script type="text/javascript">
 function removeFields()
 {
  var container = document.getElementById("container");
            // Clear previous contents of the container

            container.removeChild(container.lastChild);

          }
          var count=0;

          function addFields(){
            // Number of inputs to create well well-sm
            var number = document.getElementById("member").value;
            // Container <div> where dynamic content will be placed
            var container = document.getElementById("container");
            // Clear previous contents of the container
            // while (container.hasChildNodes()) {
            //     container.removeChild(container.lastChild);
            // }
            for (i=0;i<number;i++){
              // create a div for Design No
              var divHolders = document.createElement("div");
              divHolders.setAttribute('class', '  col-md-12'); 
              divHolders.setAttribute('id', 'divHolders'); 

              // create a div for Company
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-2'); 
              divDesignNo.setAttribute('id', 'divCompany'); 

              // Append a node with a random text
               
                var input = document.createElement("select");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Company'); 
               
                input.name = "title[]"; 
                input.innerHTML = $("#title").html();

                divDesignNo.appendChild(input);

                divHolders.appendChild(divDesignNo);

              // create a div for Design No
              var divDesignNo = document.createElement("div");
              divDesignNo.setAttribute('class', 'form-group col-md-2'); 
              divDesignNo.setAttribute('id', 'divDesignNo'); 

        
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Design No'); 
                input.type = "text";
                input.name = "design_no[]";
                input.placeholder = "Ex : D-232";
                divDesignNo.appendChild(input);

                divHolders.appendChild(divDesignNo);



              // create div for Quanitity 
              var divQty = document.createElement("div");
              divQty.setAttribute('class', 'form-group col-md-2'); 
              divQty.setAttribute('id', 'divQty'); 

              // Append a node with a random text 
        
                // Create an <input> element, set its type and name attributes
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Quanitity'); 
                input.type = "number";
                input.name = "Quantity[]";
                input.placeholder = "Quantity";
                divQty.appendChild(input);
                
                divHolders.appendChild(divQty);
                

              // create div for Meter 
              var divMeter = document.createElement("div");
              divMeter.setAttribute('class', 'form-group col-md-2'); 
              divMeter.setAttribute('id', 'divMeter'); 
              // Append a node with a random text
              
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Meter'); 
                input.setAttribute('step', 'any'); 
                input.type = "number";
                input.name = "meter[]";
                input.placeholder = "meter";
                divMeter.appendChild(input);
                
                divHolders.appendChild(divMeter);
                

              // create div for Type 
              var divType = document.createElement("div");
              divType.setAttribute('class', 'form-group col-md-2'); 
              divType.setAttribute('id', 'divType'); 
              // Append a node with a random text
            
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("select");
                input.setAttribute('class', 'form-control1 req'); 
                input.setAttribute('title', 'Type'); 
                input.type = "text";
                input.name = "nag_type[]";
                var opt = document.createElement('option');
                opt.value = "Kurta";
                opt.innerHTML = "Kurta";
                input.appendChild(opt);
                divType.appendChild(input);

                var opt = document.createElement('option');
                opt.value = "Three-Peiece";
                opt.innerHTML = "3 Piece";
                input.appendChild(opt);
                divType.appendChild(input);
                
                divHolders.appendChild(divType);

                // create div for Meter 
                var divMeter = document.createElement("div");
                divMeter.setAttribute('class', 'form-group col-md-2'); 
                divMeter.setAttribute('id', 'divPhoto'); 
              // Append a node with a random text
              
                // Create an <input> element, set its type and name attributes 
                var input = document.createElement("input");
                input.setAttribute('class', 'form-control1'); 
                input.type = "file";
                input.name = "fileToUpload"+count;
                input.id = "fileToUpload"+count;
                divMeter.appendChild(input);
                
                divHolders.appendChild(divMeter);
                


                container.appendChild(divHolders);
                count++;
                

                //////////////


                //adding all div 
                // Append a line break 
                container.appendChild(document.createElement("hr"));
              }
            }

          </script>