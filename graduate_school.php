
<?php 
session_start();
$_SESSION['locator'] = 'tr';
$_SESSION['members'] = 'true';
if (isset($_SESSION["loggedin"])) {
  include "modules/inc/connection.php";
} else {
    header('Location: /signin.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- End Required meta tags -->
    <!-- Begin SEO tag -->
    <title> All Graduate's | CHMSU LMS </title>
    <meta property="og:title" content="Graduate School">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="author" content="CodecMaker">
    
    <meta property="og:locale" content="en_US">
    <meta name="description" content="A Library Management System">
    <meta property="og:description" content="A Library Management System">
    <link rel="canonical" href="//chmsulms.com">
    <meta property="og:url" content="//chmsulms.com">
    <meta property="og:site_name" content="CHMSU LMS ">
    <script type="application/ld+json">
      {
        "name": "CHMSU LMS ",
        "description": "A Library Management System",
        "author":
        {
          "@type": "Company",
          "name": "CodecMaker"
        },
        "@type": "WebSite",
        "url": "",
        "headline": "DashBoard",
        "@context": "http://schema.org"
      }
    </script>
    <!-- End SEO tag -->
    <!-- FAVICONS -->
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="assets/apple-touch-icon.png">
    <link rel="shortcut icon" href="assets/favicon.ico">
    <meta name="theme-color" content="#3063A0">
    <!-- End FAVICONS -->
    <script src="assets/vendor/pace/pace.min.js"></script>
    <!-- BEGIN BASE STYLES -->
    <link rel="stylesheet" href="assets/vendor/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="assets/vendor/pace/pace.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/open-iconic/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/font-awesome/css/fontawesome-all.min.css">
    <!-- END BASE STYLES -->
    <!-- BEGIN PLUGINS STYLES -->
    <link rel="stylesheet" href="assets/vendor/datatables/extensions/buttons/buttons.bootstrap4.min.css">
    <!-- END PLUGINS STYLES -->
    <!-- BEGIN THEME STYLES -->
    <link rel="stylesheet" href="assets/stylesheets/main.min.css">
      <link rel="stylesheet" href="assets/stylesheets/custom.css">
    <!-- .app -->
    <style>
tr:not(thead tr):hover {
  background-color: #1877F2;
  color:white;
}
    </style>
    <div class="app">

              <!-- .nav -->
             <?php include "assets/header_nav1.php" ?>

        <!-- .wrapper -->
        <div class="wrapper">
          <!-- .page -->
          <div class="page">
            <!-- .page-inner -->
            <div class="page-inner">
              <!-- .page-title-bar -->
              <header class="page-title-bar">
                <!-- .breadcrumb -->
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item active">
                      <a href="#">
                        <i class="breadcrumb-icon fa fa-angle-left mr-2"></i>Library Members</a>
                    </li>
                  </ol>
                  
                </nav>
           
                <!-- title and toolbar -->
                <div class="d-md-flex align-items-md-start">
                  <h1 class="page-title mr-sm-auto"> Library Members </h1>
                  <!-- .btn-toolbar -->
                  
                  <div id="dt-buttons" class="btn-toolbar"><a class="reload btn btn-primary mr-2"><span style="color:white;">Refresh</span></a><a class="btn btn-primary mr-2" href="exportsheet.php?type=2"><span>Export to Excel</span></a><a class="btn btn-primary" href="add_members.php"><span>Add Members</span></a></div>
                  <!-- /.btn-toolbar -->
                  
                </div>

      

                <div class="modal fade" id="history" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-0">
      <div class="modal-header rounded-0" id="head" style="background-color:#4267B2;color:white;">
        <h5 class="modal-title" id="myModalLabel">View Mode</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="color:white;">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="
    height: 335px;
">
      <div class="container">
      <ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item">
    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Library Member</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="proAlle-tab" data-toggle="tab" href="#proAlle" role="tab" aria-controls="proAlle" aria-selected="false">Information</a>
  </li>
  <li class="nav-item ml-auto">
    <div class="input-group" style="margin-top:10px;">
      <input type="text" class="form-control" id="searchInput" placeholder="Enter Member ID">
      <div class="input-group-append">
        <button class="btn btn-primary" id="searchBtn">Search</button>
      </div>
    </div>
  </li>
</ul>

  <div class="tab-content mt-4" id="myTabContent" style="overflow-y:scroll;z-index:0;height: 245px;">
    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
    <p id="memberid" class="mdd badge badge-primary" style="font-size:15px;">MemberID: 1</p><br>
    <p id="name"  class="mdd badge badge-primary" style="font-size:15px;">Name: <span id="fname">John </span><span id="lastname"> Doe </span><span id="fname">M</span></p><br>
    <p id="address"  class="mdd badge badge-primary" style="font-size:15px;">Address: </p><br>
    <p id="ph"  class="mdd badge badge-primary" style="font-size:15px;">Phone Number: </p><br>
    <p id="type"  class="mdd badge badge-primary" style="font-size:15px;">Type: </p><br>
    <p id="course"  class="mdd badge badge-primary" style="font-size:15px;">Course: </p><br>
    <p id="banned"  class="mdd badge badge-primary" style="font-size:15px;">Banned: </p><br>
    <p id="remarks"  class="mdd badge badge-primary" style="font-size:15px;">Remarks: </p><br>
    <p id="encoder"  class="mdd badge badge-primary" style="font-size:15px;">Encoder: </p><br>
    </div>
    <div class="tab-pane fade" id="proAlle" role="tabpanel" aria-labelledby="proAlle-tab">
    <p id="namei"  class="mdd badge badge-primary" style="font-size:15px;">Name: </p><br>
    <p id="scfti"  class="mdd badge badge-primary" style="font-size:15px;">School Year From:<span id="from"></span>To:</span id="to"></span> </p><br>
    <p id="booksborrowedi"  class="mdd badge badge-primary" style="font-size:15px;">Books Borrowed: </p><br>
    <p id="bdayi"  class="mdd badge badge-primary" style="font-size:15px;">Books Borrowed: </p><br>
    <p id="dateni"  class="mdd badge badge-primary" style="font-size:15px;">Date Enlist: </p><br>
    <p id="dategtadi"  class="mdd badge badge-primary" style="font-size:15px;">Date to Graduate: </p><br>
    <p id="parentguardian"  class="mdd badge badge-primary" style="font-size:15px;">Parent / Guardian: </p><br>
    <p id="scofwempi" class="mdd badge badge-primary" style="font-size:15px;">School/Office Where Employed: </p><br>
    <p id="officeaddi"  class="mdd badge badge-primary" style="font-size:15px;">Office Adress </p><br>
    <p id="hdschooli"  class="mdd badge badge-primary" style="font-size:15px;">Head of School: </p><br>
  
  </div>
    
  </div>
</div>

      </div>
      <div class="modal-footer" style="z-index:1;">
      <div class="container">
  <div class="row">
    <div class="col-sm">
      <!--- showing 1-10 of 100 -->
      <a class="" id="showing" style="text-decoration:none;"></a>
    </div>
</div>
      <!--- showing 1-10 of 100 -->

    <button id="prevBtn" class="btn btn-primary mt-4" style="float:left;">Previous</button>
 
    <button id="nextBtn" class="btn btn-primary mt-4 ml-2" style="float:left;">Next</button>
    
   
  </div>
</div>
    </div>
  </div>





                <!-- /title and toolbar -->
              </header>
              <!-- /.page-title-bar -->
              <!-- .page-section -->
              
              <div class="page-section">
                
                <!-- .card -->
                <section class="card card-fluid">
                  <!-- .card-header -->
                  <header class="card-header">
                    <!-- .nav-tabs -->
                    <ul class="nav nav-tabs card-header-tabs">
                      <li class="nav-item">
                        <a class="nav-link"  href="all_members.php">All</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link"  href="student.php">Student</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link active show"  href="graduate_school.php">Graduate School</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link"  href="faculty.php">Faculty</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link"  href="staff.php">Staff</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="alumni.php">Alumni</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link"  href="transfered.php">Transfered</a>
                      </li>
                      
                    </ul>
                      <!-- /.nav-tabs -->
                  </header>
                  <!-- /.card-header -->
                  <!-- .card-body -->
                  <div class="card-body">
                    
                    <!-- .form-group -->
                    <div class="form-group">
                      <!-- .input-group -->
                      <div class="input-group input-group-alt">
                        <!-- .input-group-prepend -->
                        <div class="input-group-prepend">
                          <select id="filterBy" class="custom-select">
                            <option value='' selected>All </option>
                            <option value="1">MemberID</option>
                            <option value="2">LastName</option>
                            <option value="3">FirstName</option>
                            <option value="4">MiddleName</option>
                            <option value="5">Adress</option>
                            <option value="6">BooksBorrowed</option>
                            <option value="7"> Phone No</option>
                            <option value="8">Course</option>
                            <option value="9">Year</option>
                            <option value="10">Type</option>
                            <option value="11">SchoolYearFrom</option>
                            <option value="12">SchoolYearTo</option>
                            <option value="13">BirthDate</option>
                            <option value="14">DateEnlist</option>
                            <option value="15">Graduation Date </option>
                            <option value="16">C_Books Borrowed</option>
                            <option value="17">Employed School</option>
                            <option value="18">OfficeAddress</option>
                            <option value="19">HeadOfSchool</option>
                            <option value="20">ParentGuardian </option>
                            <option value="21">Remarks</option>
                            <option value="22">Borrowed</option>
                            <option value="23">Banned</option>
                            <option value="24">TranstoAlumni</option>
                            <option value="25">Encoder</option>
                            <option value="26">DateEncoded</option>
                          </select>
                        </div>
                        <!-- /.input-group-prepend -->
                        <!-- .input-group -->
                        <div class="input-group has-clearable">
                          <button id="clear-search" type="button" class="close" aria-label="Close">
                            <span aria-hidden="true">
                              <i class="fa fa-times-circle"></i>
                            </span>
                          </button>
                          <div class="input-group-prepend">
                            <span class="input-group-text">
                              <span class="oi oi-magnifying-glass"></span>
                            </span>
                          </div>
                          <input id="table-search" type="text" class="form-control" placeholder="Search Members"> </div>
                        <!-- /.input-group -->
                      </div>
                      <!-- /.input-group -->
                    </div>

                   <!--delete modal-->
     <?php
     include 'modules/inc/bulk_modal.php';
      ?>
    <!--end delete modal-->
                     
                    <!-- /.form-group -->
                    <!-- .table -->
                    <table id="myTable" class="table">
                      <!-- thead -->
                      <thead>
                        <tr>
                        <th>
                            <div class="thead-dd dropdown">
                              <span class="custom-control custom-control-nolabel custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="check-handle">
                                <label class="custom-control-label" for="check-handle"></label>
                              </span>
                              <div  style="height:25px;" class="thead-btn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="caret"></span>
                              </div>
                              <div class="dropdown-arrow"></div>
                              <div class="dropdown-menu">
                                <a class="dropdown-item" " data-toggle="modal" data-target="#bulkdrop" href="#">Bulk drop</a>
                              </div>
                            </div>
                          </th>
                          <th> MemberID </th>
                          <th> LastName </th>
                          <th> FirstName </th>
                          <th> MiddleName </th>
                          <th> Address </th>
                          <th> BooksBorrowed </th>
                          <th> Phone No </th>
                          <th> Course </th>
                          <th> Year </th>
                          <th> Type </th>
                          <th> SchoolYearFrom </th>
                          <th> SchoolYearTo </th>
                          <th> BirthDate </th>
                          <th> DateEnlist </th>
                          <th> Graduation Date </th>
                          <th> Current Books Borrowed </th>
                          <th> Employment </th>
                          <th> OfficeAddress </th>
                          <th> HeadOfSchool </th>
                          <th> ParentGuardian </th>
                          <th> Remarks </th>
                          <th> Borrowed </th>
                          <th> Banned </th>
                          <th> TranstoAlumni </th>
                          <th> Encoder </th>
                          <th> DateEncoded </th>
                          <th style="width:100px; min-width:100px;"> &nbsp; </th>
                        </tr>
                      </thead>
                      <!-- /thead -->
                    </table>
                    <!-- /.table -->
                  </div>
                  <!-- /.card-body -->
                </section>
                <!-- /.card -->
              </div>
              <!-- /.page-section -->
            </div>
            <!-- /.page-inner -->
          </div>
          <!-- /.page -->
        </div>
        <!-- /.wrapper -->
      </main>
      <!-- /.app-main -->
    </div>
    <!-- /.app -->
    <!-- BEGIN BASE JS -->

    <script src="assets/vendor/bootstrap/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <!-- END BASE JS -->
    <script>
$(document).ready(function(){
  localStorage.setItem('curpage', 'graduate_school.php');

});
      </script>
    <!-- BEGIN PLUGINS JS -->
    <script src="assets/vendor/stacked-menu/stacked-menu.min.js"></script>
    <script src="assets/vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="assets/vendor/datatables/extensions/buttons/dataTables.buttons.min.js"></script>
    <script src="assets/vendor/datatables/extensions/buttons/buttons.bootstrap4.min.js"></script>
    <script src="assets/vendor/datatables/extensions/buttons/buttons.html5.min.js"></script>
    <script src="assets/vendor/datatables/extensions/buttons/buttons.print.min.js"></script>
    <!-- END PLUGINS JS -->
    <!-- BEGIN THEME JS -->
<script src="assets/javascript/main.min.js"></script>
    <script src="assets/javascript/main2.js"></script>
    <!-- END THEME JS -->
    <!-- BEGIN PAGE LEVEL JS -->
    <script src="assets/javascript/pages/dataTables.bootstrap.js"></script>
    <script src="assets/javascript/pages/all_graduate.js"></script>

    <script src="assets/vendor/sweetalert2.all.min.js
"></script>
<link href="assets/vendor/sweetalert2.min.css
" rel="stylesheet">
<script src="assets/vendor/flatpickr/flatpickr.min.js"></script>
 
<script type="text/javascript" language="javascript" class="init">
		var pickers = {
  init: function init() {

    this.bindUIActions();
  },
  bindUIActions: function bindUIActions() {

    // event handlers
    this.handleFlatpickr();
  },
  _fp1: function _fp1() {
    // Human-friendly Dates
    return flatpickr('#birthdate', {
      disableMobile: true,
      altInput: true,
      altFormat: "Y-m-d",
      dateFormat: 'Y-m-d'
    });
  },
  handleFlatpickr: function handleFlatpickr() {
    this._fp1();
  }
};


		
    $(document).ready(function() {
    // Find all span elements with class .editable
    var editableSpans = $(".editable");
    var editableSpans2 = $(".editable_num");
    var editableSpans5 = $(".editable_num2");
    var editableSpans3 = $(".editable_date");
    // Iterate over each element
    editableSpans.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("Not Set"); // Set the content of the span to "Not Set"
            value = "Not Set"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });
    editableSpans3.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("0000-00-00"); // Set the content of the span to "Not Set"
            value = "0000-00-00"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });
    editableSpans5.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("Not Set"); // Set the content of the span to "Not Set"
            value = "Not Set"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });
    editableSpans2.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("Not Set"); // Set the content of the span to "Not Set"
            value = "Not Set"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });
});


			
function removeCharacter(inputString, characterToRemove) {
  var splitArray = inputString.split(characterToRemove);
  return splitArray.join('');
}

			var oldValue = null;
			$(document).on('dblclick', '.editable', function(){
        if($(this).attr('name') =='MiddleName'){
          var originalString = $(this).html();
          oldValue = removeCharacter(originalString, ".");
          

$(this).removeClass('editable');	// to stop from making repeated request

$(this).html('<input type="text" style="width:150px;" class="update" value="'+ oldValue +'"  maxlength="1"/>');
$(this).find('.update').focus();
        }else if($(this).attr('name') =='Remarks'){
          let id = $(this).attr('id');
          $.ajax({
						url : 'CHECKREM',
						method : 'post',
						data : 
						{
							memid: $(this).attr('id'),
						},
						success : function(respone)
						{
              $('span[data-id="rm'+id+'"]').html('<textarea class="form-control update" style="width:170px;">'+respone+'</textarea>');
     
              $('span[data-id="rm'+id+'"]').find('.update').focus();
						}
					});
        }else{
				oldValue = $(this).html();

				$(this).removeClass('editable');	// to stop from making repeated request
				
				$(this).html('<input type="text" style="width:150px;" class="update" value="'+ oldValue +'" />');
				$(this).find('.update').focus();
      }
			});

			var newValue = null;
			$(document).on('blur', '.update', function(){
				var elem    = $(this);
				newValue 	= $(this).val();
				var empId	= $(this).parent().attr('id');
				var colName	= $(this).parent().attr('name');

				if(newValue != oldValue)
				{
          if(newValue == ''){
            newValue =oldValue;
        }
        if(colName == 'MemberID'){
        	$.ajax({
						url : 'CHECKID',
						method : 'post',
						data : 
						{
              memberid    : newValue,
							memid    : empId,
						},
						success : function(respone)
						{
							if(respone == ''){
                $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable');
							$(elem).parent().html(newValue);
						}
					});
              }else{
                alert(respone);
                $(elem).parent().addClass('editable');
							$(elem).parent().html(oldValue);
              }
						}
					});
        }else if(colName == 'Remarks'){
          let set = newValue.replace(/\s+/g, '');
          $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
              let maxLength = 10;

              if (set.length > maxLength) {
                 set = set.substring(0, maxLength) + '...';

							$(elem).parent().addClass('editable');
							$(elem).parent().html(set);
            }else{
              $(elem).parent().addClass('editable');
							$(elem).parent().html(set);
            }
						}
					});
        }else if(colName == 'MiddleName'){
          $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable');
							$(elem).parent().html(newValue+'.');
						}
					});

        }else{
          $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable');
							$(elem).parent().html(newValue);
						}
					});
        }

				
				}
				else
				{
          if(colName == 'MiddleName'){
            $(elem).parent().addClass('editable');
					$(this).parent().html(newValue+'.');
          }else{
            $(elem).parent().addClass('editable');
					$(this).parent().html(newValue);
          }
			
				}
			});
      // Inline editing
			var oldValue = null;
			$(document).on('dblclick', '.editable_c', function(){
				oldValue = $(this).html();
				$(this).removeClass('editable_c');	// to stop from making repeated request
				
				$(this).html(`<select  class="update1 custom-select d-block" id="course" required="" style="width:150px;">
        <option value="0">Cancel</option>
        <option value="1">BSE</option>
         <option value="2">BSOA</option>
        
        <option value="3">AIT</option>
  <option value="4">BSA</option>
  <option value="5">BSBA-FMA</option>
  <option value="6">ma</option>
  <option value="7">M.A.</option>
  <option value="8">M.E.M.</option>
  <option value="9">MPA</option>
  <option value="10">SECONDARY</option>
  <option value="11">BSED</option>
  <option value="12">BSCE</option>
  <option value="13">MAT - MATH</option>
  <option value="14">BSIM/BSIS</option>
  <option value="15">AIM/AIS</option>
  <option value="16">AOA</option>
  <option value="17">BSBA-MIS</option>
  <option value="18">BSIS</option>
  <option value="20">AIS</option>
  <option value="21">BSIS</option>
  <option value="22">MBA</option></select>`);
  $(this).find('.update1').focus();
			});
   

			var newValue = null;
			$(document).on('blur', '.update1', function(){
        
				var elem    = $(this);
        newValues 	= $(this).val();
				newValue 	= $(this).val();
        if(newValue == 1){
          newValue = 'BSE';
        }else if(newValue == 2){
          newValue = 'BSOA';
        }else if(newValue == 3){
          newValue = 'AIT';
        }else if(newValue == 4){
          newValue = 'BSA';
        }else if(newValue == 5){
          newValue = 'BSBA-FMA';
        }else if(newValue == 6){
          newValue = 'ma';
        }else if(newValue == 7){
          newValue = 'M.A.';
        }else if(newValue == 8){
          newValue = 'M.E.M.';
        }else if(newValue == 9){
          newValue = 'MPA';
        }else if(newValue == 10){
          newValue = 'SECONDARY';
        }else if(newValue == 11){
          newValue = 'BSED';
        }else if(newValue == 12){
          newValue = 'BSCE';
        }else if(newValue == 13){
          newValue = 'MAT - MATH';
        }else if(newValue == 14){
          newValue = 'BSIM/BSIS';
        }else if(newValue == 15){
          newValue = 'AIM/AIS';
        }else if(newValue == 16){
          newValue = 'AOA';
        }else if(newValue == 17){
          newValue = 'BSBA-MIS';
        }else if(newValue == 18){
          newValue = 'BSIS';
        }else if(newValue == 19){
          newValue = 'BSIS';
        }else if(newValue == 20){
          newValue = 'AIS';
        }else if(newValue == 21){
          newValue = 'BSIS';
        }else if(newValue == 22){
          newValue = 'MBA';
        }

				var empId	= $(this).parent().attr('id');
				var colName	= $(this).parent().attr('name');

				if(newValues != 0)
				{
					$.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValues,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_c');
							$(elem).parent().html(newValue);
              $('#myTable').DataTable().ajax.reload();
    
						}
					});
				}
				else
				{
					$(elem).parent().addClass('editable_c');
					$(this).parent().html(oldValue);
				}
			});
	
  var oldValue = null;
			$(document).on('dblclick', '.editable_y', function(){
				oldValue = $(this).html();
				$(this).removeClass('editable_y');	// to stop from making repeated request
				
				$(this).html(`<select  class="update2 custom-select d-block" id="year" required="" style="width:150px;">
        <option value="0">Cancel</option>
        <option value="1">I</option>
         <option value="2">II</option>
        
        <option value="3">III</option>
  <option value="4">IV</option></select>`);
  $(this).find('.update2').focus();
			});
   

			var newValue = null;
			$(document).on('blur', '.update2', function(){
				var elem    = $(this);
        newValues 	= $(this).val();
				newValue 	= $(this).val();
        if(newValue == 1){
          newValue = 'I';
        }else if(newValue == 2){
          newValue = 'II';
        }else if(newValue == 3){
          newValue = 'III';
        }else if(newValue == 4){
          newValue = 'IV';
        }

				var empId	= $(this).parent().attr('id');
				var colName	= $(this).parent().attr('name');

				if(newValues != 0)
				{
					$.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValues,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_y');
							$(elem).parent().html(newValue);
         
    
						}
					});
				}
				else
				{
					$(elem).parent().addClass('editable_y');
					$(this).parent().html(oldValue);
				}
			});

      var oldValue = null;
			$(document).on('dblclick', '.editable_t', function(){
				oldValue = $(this).html();
				$(this).removeClass('editable_t');	// to stop from making repeated request
				
				$(this).html(`<select  class="update3 custom-select d-block" id="type" required="" style="width:150px;">
        <option value="0">Cancel</option>
        <option value="1">Student</option>
  <option value="2">Graduate School</option>
  <option value="3">Faculty</option>
  <option value="4">Staff</option>
  <option value="5">Alumni</option>
  <option value="6">Transferred</option>
  <option value="7">Surrendered</option>
  <option value="8">Vacant</option>
  <option value="9">Faculty-Retired</option>
  <option value="10">Resigned</option>
  <option value="11">Part-Time faculty</option>`);
  $(this).find('.update3').focus();
			});
      
   

			var newValue = null;
			$(document).on('blur', '.update3', function(){
				var elem    = $(this);
        newValues 	= $(this).val();
				newValue 	= $(this).val();
        if(newValue == 1){
          newValue = 'Student';
        }else if(newValue == 2){
          newValue = 'Graduate School';
        }else if(newValue == 3){
          newValue = 'Faculty';
        }else if(newValue == 4){
          newValue = 'Staff';
        }else if(newValue == 5){
          newValue = 'Alumni';
        }else if(newValue == 6){
          newValue = 'Transferred';
        }else if(newValue == 7){
          newValue = 'Surrendered';
        }else if(newValue == 8){
          newValue = 'Vacant';
        }else if(newValue == 9){
          newValue = 'Faculty-Retired';
        }else if(newValue == 10){
          newValue = 'Resigned';
        }else if(newValue == 11){
          newValue = 'Part-Time faculty';
        }



				var empId	= $(this).parent().attr('id');
				var colName	= $(this).parent().attr('name');

				if(newValues != 0)
				{
					$.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValues,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_t');
							$(elem).parent().html(newValue);
              $('#myTable').DataTable().ajax.reload();
    
						}
					});
				}
				else
				{
					$(elem).parent().addClass('editable_t');
					$(this).parent().html(oldValue);
				}
			});




      var oldValue = null;
			$(document).on('dblclick', '.editable_num', function(){
				oldValue = $(this).html();

				$(this).removeClass('editable_num');	// to stop from making repeated request
				
				$(this).html('<input type="number" style="width:150px;" class="update6" value="'+ oldValue +'" />');
				$(this).find('.update6').focus();
			});

			var newValue = null;
			$(document).on('blur', '.update6', function(){
        if(newValue == ''){
            newValue =oldValue;
        }

				var elem    = $(this);
				newValue 	= $(this).val();
				var empId	= $(this).parent().attr('id');
				var colName	= $(this).parent().attr('name');

				if(newValue != oldValue)
				{
          var year = parseInt(newValue);
  var currentYear = new Date().getFullYear();
  var minYear = 1900;
  var maxYear = currentYear;

  if (isNaN(year) || year < minYear) {
    $(elem).parent().addClass('editable_num');
							$(elem).parent().html(oldValue);
  }else{
    let st = $('span[data-id="st'+empId+'"]').text();
    let sf = $('span[data-id="sf'+empId+'"]').text();
    if(colName == "SchoolYearFrom"){
      if(newValue > parseInt(st)){
        alert("Invalid School Year From");
        $(elem).parent().addClass('editable_num');
              $(elem).parent().html(oldValue);
      }else{
        $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_num');
							$(elem).parent().html(newValue);
						}
					});
      }
    }else if(colName == "SchoolYearTo"){
      if(newValue < parseInt(sf)){
        alert("Invalid School Year To");
        $(elem).parent().addClass('editable_num');
              $(elem).parent().html(oldValue);
      }else{
        $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_num');
							$(elem).parent().html(newValue);
						}
					});
      }
    }else{
      $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_num');
							$(elem).parent().html(newValue);
						}
					});
    }

  
  }






				
				}
				else
				{
					$(elem).parent().addClass('editable_num');
					$(this).parent().html(oldValue);
				}
			});




      var oldValue = null;
			$(document).on('dblclick', '.editable_num2', function(){
				oldValue = $(this).html();

				$(this).removeClass('editable_num2');	// to stop from making repeated request
				
				$(this).html('<input type="number" style="width:150px;" class="update8" value="'+ oldValue +'" />');
				$(this).find('.update8').focus();
			});

			var newValue = null;
			$(document).on('blur', '.update8', function(){
        
				var elem    = $(this);
				newValue 	= $(this).val();
				var empId	= $(this).parent().attr('id');
				var colName	= $(this).parent().attr('name');

				if(newValue != oldValue)
				{
          if(newValue == ''){
            newValue =oldValue;
        }
    $.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_num2');
							$(elem).parent().html(newValue);
						}
					});
  






				
				}
				else
				{
					$(elem).parent().addClass('editable_num2');
					$(this).parent().html(oldValue);
				}
			});


      let topen = false;
      var oldValue = null;
			$(document).on('dblclick', '.editable_date', function(){
        if(topen == false){
				oldValue = $(this).html();

				$(this).removeClass('editable_date');	// to stop from making repeated request
				
				$(this).html('<input id="birthdate" value="'+ oldValue +'" class="update_date" type="text" placeholder="Click to Select" class="form-control"> </div>');
        pickers.init();
        $(this).find('.update_date').focus();
        topen = true;
        }else{
          alert("Please save the changes on open input first");
        }
			});

			var newValue = null;
			$(document).on('change', '.update_date', function(){
        $(this).find('.update_date').focus();
				var elem    = $(this);
				newValue 	= $(this).val();
				var empId	= $(this).parent().attr('id');
				var colName	= $(this).parent().attr('name');

				if(newValue != "")
				{
					$.ajax({
						url : 'updateuser',
						method : 'post',
						data : 
						{
							empId    : empId,
							colName  : colName,
							newValue : newValue,
						},
						success : function(respone)
						{
							$(elem).parent().addClass('editable_date');
							$(elem).parent().html(newValue);
              topen = false;
						}
					});
				}
				else
				{
					$(elem).parent().addClass('editable_date');
					$(this).parent().html(oldValue);
          topen = false;
				}
			});
		</script>




<script>

function executeForThreeSeconds() {
  alert("Done");
  var editableSpans = $(".editable");
    var editableSpans2 = $(".editable_num");
    var editableSpans5 = $(".editable_num2");
    var editableSpans3 = $(".editable_date");
    // Iterate over each element
    editableSpans.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("Not Set"); // Set the content of the span to "Not Set"
            value = "Not Set"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });
    editableSpans3.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("Not Set"); // Set the content of the span to "Not Set"
            value = "Not Set"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });
    editableSpans5.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("Not Set"); // Set the content of the span to "Not Set"
            value = "Not Set"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });
    editableSpans2.each(function() {
        // Get the text content of each span element
        var value = $(this).text().trim();
        if (value === "") {
            $(this).text("Not Set"); // Set the content of the span to "Not Set"
            value = "Not Set"; // Update the variable value
        }
      // This will show the updated value after setting to "Not Set"
        // Perform any actions with the value here
    });

   
}
$(".reload").click(function(){
  $('#myTable').DataTable().ajax.reload();
 // Find all span elements with class .editable

 setTimeout(executeForThreeSeconds, 3000);
;
 
});
jQuery(window).on("load", function () {
    localStorage.setItem("topen", false);

  });
</script>
    <!-- END PAGE LEVEL JS -->
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-116692175-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];

      function gtag()
      {
        dataLayer.push(arguments);
      }
      gtag('js', new Date());
      gtag('config', 'UA-116692175-1');
    </script>
  </body>
</html>