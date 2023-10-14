<?php 
session_start();
$_SESSION['locator'] = 'tr';
$_SESSION['members'] = 'true';
if (isset($_COOKIE["loggedin"])) {
    
} else {
    header('Location: /signin.php');
    exit;
}
include "modules/inc/connection.php";

if (isset($_GET['id'])) {
  $id = $_GET['id'];
  if (is_numeric($id)) {
    $stmt = $conn->prepare('SELECT * FROM members WHERE id = ?');
$stmt->bind_param('i', $id);
$id = filter_var($_GET['id'], FILTER_SANITIZE_STRING);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if ($user) {


  $memberid = filter_var($user['MemberID'], FILTER_SANITIZE_STRING);
  $firstname = filter_var($user['FirstName'], FILTER_SANITIZE_STRING);
  $lastname = filter_var($user['LastName'], FILTER_SANITIZE_STRING);
  $middlename = filter_var($user['MiddleName'], FILTER_SANITIZE_STRING);
  $address = filter_var($user['Address'], FILTER_SANITIZE_STRING);
  $booksborrowed = filter_var($user['BooksBorrowed'], FILTER_SANITIZE_STRING);
  $phoneno = filter_var($user['PhoneNo'], FILTER_SANITIZE_STRING);
  $courseid = filter_var($user['CourseID'], FILTER_SANITIZE_STRING);
  $yearsectionid = filter_var($user['YearSectionID'], FILTER_SANITIZE_STRING);
  $yearid = filter_var($user['YearID'], FILTER_SANITIZE_STRING);
  $sectionid = filter_var($user['SectionID'], FILTER_SANITIZE_STRING);
  $typeid = filter_var($user['TypeId'], FILTER_SANITIZE_STRING);
  $schoolyearfrom = filter_var($user['SchoolYearFrom'], FILTER_SANITIZE_STRING);
  $schoolyearto = filter_var($user['SchoolYearTo'], FILTER_SANITIZE_STRING);
  $birthdate = filter_var($user['BirthDate'], FILTER_SANITIZE_STRING);
  $dateenlist = filter_var($user['DateEnlist'], FILTER_SANITIZE_STRING);
  $datetograd = filter_var($user['DatetoGrad'], FILTER_SANITIZE_STRING);
  $curbooksborrowed = filter_var($user['CurBooksBorrowed'], FILTER_SANITIZE_STRING);
  $employment = filter_var($user['Employment'], FILTER_SANITIZE_STRING);
  $officeaddress = filter_var($user['OfficeAddress'], FILTER_SANITIZE_STRING);
  $headofschool = filter_var($user['HeadOfSchool'], FILTER_SANITIZE_STRING);
  $parentguardian = filter_var($user['ParentGuardian'], FILTER_SANITIZE_STRING);
  $remarks = filter_var($user['Remarks'], FILTER_SANITIZE_STRING);
  $borrowed = filter_var($user['Borrowed'], FILTER_SANITIZE_STRING);
  $banned = filter_var($user['Banned'], FILTER_SANITIZE_STRING);
  $transtoalumni = filter_var($user['TranstoAlumni'], FILTER_SANITIZE_STRING);
  $deleted = filter_var($user['Deleted'], FILTER_SANITIZE_STRING);
  $encoder = filter_var($user['Encoder'], FILTER_SANITIZE_STRING);
  $dateencoded = filter_var($user['DateEncoded'], FILTER_SANITIZE_STRING);



  
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- End Required meta tags -->
    <!-- Begin SEO tag -->
    <title>Editing <?php echo $firstname." ".$lastname." ".$middlename; ?></title>
    <meta property="og:title" content="Sign In">
    <meta name="author" content="CodecMaker">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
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
    <link rel="stylesheet" href="assets/vendor/pace/pace.min.css">
    <link rel="stylesheet" href="assets/vendor/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/open-iconic/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/font-awesome/css/fontawesome-all.min.css">
    <!-- END BASE STYLES -->
    <!-- BEGIN THEME STYLES -->
    <link rel="stylesheet" href="assets/stylesheets/main.min.css">
    <link rel="stylesheet" href="assets/stylesheets/custom.css">
    
    <!-- END THEME STYLES -->
  </head>
  <style>
    #head:hover {
  cursor: move;
 
}
.modal-content{
  height:390px;
}
  .modal.fade .modal-dialog {
    transform: translateY(-100px);
    transition: transform 0.3s ease-out;
  }
  .modal.fade.show .modal-dialog {
    transform: translateY(0);
  }
</style>
  <body data-spy="scroll" data-target="#nav-content" data-offset="76">
    <!-- .app -->
    <style>
tr:not(thead tr):hover {
  background-color: #1877F2;
  color:white;
}
    </style>
    <div class="app">
      <!-- .app-header -->
      <?php include "assets/header_nav1.php" ?>

        <!-- .wrapper -->
        <div class="wrapper">
        <div class="page has-sidebar">
            <!-- .page-inner -->
            <div class="page-inner">
              <!-- .page-title-bar -->
              <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item active">
                      <a id="gback" href="">
                        <i class="breadcrumb-icon fa fa-angle-left mr-2"></i>Edit</a>
                    </li>
                  </ol>
                </nav>

              </header>
              <!-- .card -->
             
              <section id="base-style" class="card">
                  <!-- .card-body -->

                  <div class="card-body">
                    <!-- .form -->
                    <div class="loader loader-lg" style="display:none;"></div>
                      <!-- .fieldset -->
                      <fieldset>
 
                        <legend id="<?php echo filter_var($_GET['id'], FILTER_SANITIZE_STRING); ?>">You are now Editing the information of <?php echo $firstname." ".$lastname." ".$middlename; ?>  <a href="" class="button float-right" data-toggle="modal" data-target="#history" style="text-decoration:none;">History &rarr;</a></legend>
                         <!-- .form-row -->
                      <div class="form-row">
                        <!-- grid column -->
                        <div class="col-md-6 mb-3">
                          <label for="memberid" id="memberidl">Member_ID <span class="badge badge-danger">Required</span></label>
                          <input type="text" value="<?php echo $memberid ?>" class="form-control" placeholder="Enter Member ID" maxlength="9"  id="memberid" required="">
                          <div class="invalid-feedback"></div>
                        </div>
                        <!-- /grid column -->
                       
                      </div>
                      <!-- /.form-row -->
                        <!-- .form-group -->
                         <!-- .form-row -->
                         <strong id="namel" >Name <span class="badge badge-danger">Required</span></strong>
                      <div class="form-row">
                        <!-- grid column -->
                        <div class="col-md-4 mb-3">
                          <label for="firstName ">First name</label>
                          <input type="text" value="<?php echo $firstname ?>" maxlength="30" placeholder="Enter First Name" class="form-control" id="firstName" required="">
                          <div class="invalid-feedback"> Valid first name is required.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                          <label for="firstName">Last name</label>
                          <input type="text" value="<?php echo $lastname ?>" maxlength="30" placeholder="Enter Last Name" class="form-control" id="lastName" required="">
                          <div class="invalid-feedback"> Valid first name is required.</div>
                        </div>
                        <!-- /grid column -->
                        <!-- grid column -->
                        <div class="col-md-4 mb-3">
                          <label for="lastName">Middle Name</label>
                          <input type="text" maxlength="1" value="<?php echo $middlename ?>" placeholder="Enter Middle Initial" class="form-control" id="middleName" required="">
                          <div class="invalid-feedback"> Valid last name is required. </div>
                        </div>
                        <!-- /grid column -->
                      </div>
                      <!-- /.form-row -->
                      <!-- .form-group -->
<div class="form-group">
  <label for="adress" id="adressl" >Address <span class="badge badge-danger">Required</span></label>
  <input type="text" class="form-control" value="<?php echo $address ?>"  id="adress" placeholder="Enter the Address">
</div>
<!-- /.form-group -->
                        <!-- .form-group -->
                       
                        <!-- /.form-group -->
                          <!-- .form-group -->
                          <div class="form-group">
                          <label id="phonenuml" for="phonenum">Phone No. <span class="badge badge-danger">Required</span></label>
                          <input type="number" value="<?php echo $phoneno ?>"  class="form-control" id="phonenum" placeholder="Enter the Phone No."> </div>
                       <!-- /.form-group -->
<div class="form-row">
  <!-- grid column -->
  <div class="col-md-5 mb-3">
    <label for="type" id="typel">Type <span class="badge badge-danger">Required</span></label>
    <select class="custom-select d-block w-100" id="type" required="">
      <option value=""> Choose... </option>
      <?php
      $sql = "SELECT * FROM type WHERE Deleted = 0";
      $result = mysqli_query($conn, $sql);

      // Output the results
      if (mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
         
              if($row['TypeId'] == $typeid) {
                  echo ' <option value="' . $row['TypeId'] . '" selected>' . $row['Type'] . '</option>';
              }else{
                echo '<option value="' . $row['TypeId'] . '">' . $row['Type'] . '</option>';
              }
          }
      } else {

      }
      ?>                   
    </select>

  </div>
  <!-- /grid column -->
</div>
<!-- /.form-row -->

<!-- /.form-group -->
<div class="form-row" id="coursef" style="display:none;">
  <!-- grid column -->
  <div class="col-md-5 mb-3">
    <label for="course" id="coursel">Course </label>
    <select class="custom-select d-block w-100" id="course" required="">
      <option value="NULL"> Choose... </option>
      <option value="N/A">Not Applicable</option>
      <?php
      $sql = "SELECT * FROM course WHERE Deleted = 0";
      $result = mysqli_query($conn, $sql);

      // Output the results
      if (mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
              if($row['CourseID'] == $courseid) {
                  echo ' <option value="' . $row['CourseID'] . '" selected>' . $row['Course'] . '</option>';
              }else{
                echo '<option value="' . $row['CourseID'] . '">' . $row['Course'] . '</option>';
              }

          }
      } else {

      }
      ?>                   
    </select>

  </div>
  <!-- /grid column -->
</div>
<!-- /.form-row -->

<!-- /.form-group -->
<div class="form-row" id="yearf" style="display:none;">
  <!-- grid column -->
  <div class="col-md-5 mb-3">
    <label for="syear" id="syearl">Year </label>
    <select class="custom-select d-block w-100" id="syear" required="">
      <option value="NULL"> Choose... </option>
      <option value="N/A">Not Applicable</option>
      <?php
      $sql = "SELECT * FROM year WHERE Deleted = 0";
      $result = mysqli_query($conn, $sql);

      // Output the results
      if (mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {

              if($row['YearID'] == $yearid) {
                  echo ' <option value="' . $row['YearID'] . '" selected>' . $row['Year'] . '</option>';
              }else{
                echo '<option value="' . $row['YearID'] . '">' . $row['Year'] . '</option>';
              }

          }
      } else {

      }
      ?>                   
    </select>

  </div>
  <!-- /grid column -->
</div>
<!-- /.form-row -->
<!-- /.form-group -->
<div class="form-row" id="sectionf" style="display:none;">
  <!-- grid column -->
  <div class="col-md-5 mb-3">
    <label for="section" id="sectionl">Section </label>
    <select class="custom-select d-block w-100" id="section" required="">
      <option value="NULL"> Choose... </option>
      <option value="N/A">Not Applicable</option>
      <?php
      $sql = "SELECT * FROM section2 WHERE Deleted = 0";
      $result = mysqli_query($conn, $sql);

      // Output the results
      if (mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
             if($row['SectionID'] == $sectionid) {
                  echo ' <option value="' . $row['SectionID'] . '" selected>' . $row['Section'] . '</option>';
              }else{
                echo '<option value="' . $row['SectionID'] . '">' . $row['Section'] . '</option>';
              }

          }
      } else {

      }
      ?>                   
    </select>

  </div>
  <!-- /grid column -->
</div>
<!-- /.form-row -->


<div class="form-group">
                         
                         <div class="custom-control custom-checkbox">
                           <input type="checkbox" class="banned custom-control-input is-valid" id="ckb11" <?php if($banned =="0"){echo ""; }else{ echo "checked";} ?>>
                           <label class="custom-control-label" for="ckb11">Banned?</label>
                         </div>
                        
                       </div>

                        <!-- /.form-group -->
                        <div class="form-group">
                          <label for="remarks">Remarks</label>
                          <textarea value="<?php echo $remarks ?> "class="form-control" id="remarks" rows="3"><?php echo $remarks ?></textarea>
                        </div>
                        <strong>School Year</strong>
                        <div class="form-row">
                          <div class="col-md-4 mb-3">
                          <label for="schoolyearfrom" id="schoolyearfroml">From</label>
                          
                          <select class="custom-select d-block w-100" id="schoolyearfrom" required="">
  <option value="">Choose...</option>
  <option value="N/A">Not Applicable</option>
  <?php
  $startYear = 1800;
  $endYear = date('Y');
  for ($i = $startYear; $i <= $endYear; $i++) {

    if($i == $schoolyearfrom){
      echo '<option value="' . $i . '" selected>' . $i . '</option>';
    }else{
      echo '<option value="' . $i . '">' . $i . '</option>';
    }
  }
  ?>
</select>
</div>
<div class="col-md-4 mb-3">
                          <label for="schoolyearto" id="schoolyeartol">To</label>
                          
                          <select class="custom-select d-block w-100" id="schoolyearto" required="">
  <option value="">Choose...</option>
  <option value="N/A">Not Applicable</option>
  <?php
  $startYear = 1800;
  $endYear = date('Y');
  for ($i = $startYear; $i <= $endYear; $i++) {

    if($i == $schoolyearto){
      echo '<option value="' . $i . '" selected>' . $i . '</option>';
    }else{
      echo '<option value="' . $i . '">' . $i . '</option>';
    }
  }
  ?>
</select>
</div>
</div>
<!-- .form-group -->
<div class="form-group">
                          <label for="books_borrowed">Books Borrowed</label>
                          <input type="number" value="<?php echo $booksborrowed; ?>" class="form-control" id="books_borrowed" placeholder="Books Borrowed">
                         </div>
                       <!-- /.form-group -->
     <!-- .form-group -->
     <div class="form-group">
                          <label class="control-label" for="birthdate" id="birthdatel">BirthDate <span class="badge badge-danger">Required</span></label>
                          <input id="birthdate" value="<?php echo $birthdate; ?>" type="text" placeholder="Click to Select" class="form-control"> </div>
                        <!-- /.form-group -->
                          <!-- .form-group -->
     <div class="form-group">
                          <label class="control-label" for="dateenlist" id="dateenlistl">Date Enlist <span class="badge badge-danger">Required</span></label>
                          <input id="dateenlist" value="<?php echo $dateenlist; ?>" type="text" placeholder="Click to Select" class="form-control"> </div>
                        <!-- /.form-group -->
                          <!-- .form-group -->
     <div class="form-group">
                          <label class="control-label" for="dategraduate">Date to Graduate </label>
                          <input id="dategraduate" value="<?php echo $datetograd; ?>" type="text" placeholder="Click to Select" class="form-control"> </div>
                        <!-- /.form-group -->

                        <div class="form-group">
                          <label class="control-label" for="parent_guardian">ParentGuardian</label>
                          <input id="parent_guardian" value="<?php echo $parentguardian; ?>" type="text" placeholder="ParentGuardian" class="form-control"> </div>
                        <!-- /.form-group -->

                        <div class="form-group">
                          <label class="control-label" for="school_officeswe">School/Offices Where employed</label>
                          <input id="school_officeswe" value="<?php echo $employment; ?>" type="text" placeholder="School/Offices Where employed" class="form-control"> </div>
                        <!-- /.form-group -->
                        <div class="form-group">
                          <label class="control-label" for="office_address">Office Address</label>
                          <input id="office_address" value="<?php echo $officeaddress; ?>" type="text" placeholder="Office Address" class="form-control"> </div>
                        <!-- /.form-group -->
                        <div class="form-group">
                          <label class="control-label" for="head_school">Head of School</label>
                          <input id="head_school" value="<?php echo $headofschool; ?>" type="text" placeholder="Head of School" class="form-control"> </div>
                        <!-- /.form-group -->
                        <div class="actions text-right">
  <button id="save" class="btn btn-primary">Submit</button>
</div>
                      </fieldset>
                      <!-- /.fieldset -->
            
                    <!-- /.form -->
                  </div>
                  <!-- /.card-body -->
                  
                  <!-- /.card-body -->
                </section>
                <!-- /.card -->
    </div>
    </div>
                
                
              </div>

              
              <!-- /.page-section -->
            </div>
            <!-- /.page-inner -->
            <!-- .page-sidebar -->
            <div class="page-sidebar page-sidebar-fixed">
              <!-- .sidebar-header -->
              <header class="sidebar-header d-xl-none">
                <ol class="breadcrumb mb-0">
                  <li class="breadcrumb-item">
                    <a class="prevent-default" href="#" onclick="Looper.toggleSidebar()">
                      <i class="breadcrumb-icon fa fa-angle-left mr-2"></i>Back</a>
                  </li>
                </ol>
              </header>
              <!-- /.sidebar-header -->
             
              <!-- /.nav -->
            </div>
            <!-- /.page-sidebar -->
          </div>
          <!-- /.page -->
        </div>
        <!-- /.wrapper -->
      </main>
      <!-- /.app-main -->
    </div>
    <!-- /.app -->
    <!-- BEGIN BASE JS -->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <!-- END BASE JS -->
    <!-- BEGIN PLUGINS JS -->
    <script src="assets/vendor/stacked-menu/stacked-menu.min.js"></script>
    <script src="assets/vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <!-- END PLUGINS JS -->
    <!-- BEGIN THEME JS -->
    <script src="assets/vendor/flatpickr/flatpickr.min.js"></script>
   <script>
    'use strict';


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
      altFormat: 'F j, Y',
      dateFormat: 'Y-m-d'
    });
  },
  _fp2: function _fp2() {
    // Human-friendly Dates
    return flatpickr('#dateenlist', {
      disableMobile: true,
      altInput: true,
      altFormat: 'F j, Y',
      dateFormat: 'Y-m-d'
    });
  },
  _fp3: function _fp3() {
    // Human-friendly Dates
    return flatpickr('#dategraduate', {
      disableMobile: true,
      altInput: true,
      altFormat: 'F j, Y',
      dateFormat: 'Y-m-d'
    });
  },
  handleFlatpickr: function handleFlatpickr() {
    this._fp1();
    this._fp2();
    this._fp3();
  }
};

pickers.init();



    </script>
    <script src="assets/javascript/main.min.js"></script>
    
    <script>
        let currpage = localStorage.getItem('curpage');
  $('#gback').attr('href', currpage);
let tr = false;
if($('#type').val() == 1){
    $('#coursef').show();
    $('#sectionf').show();
    $('#yearf').show();
    tr=true;
  }else{
    $('#coursef').hide();
    $('#sectionf').hide();
    $('#yearf').hide();
    tr=false;
  }

  

let memberidmissing;
let firstnamemissing ;
let middlenamemissing ;
let lastnamemissing ;
let addressmissing;
let phonenummissing ;
let birthdatemissing ;
let dateenlistmissing ;
let typemissing ;

  let memberid = $('#memberid').val();
let firstName = $('#firstName').val();
let lastName = $('#lastName').val();
let middleName = $('#middleName').val();
let address = $('#adress').val();
let phonenum = $('#phonenum').val();
let type = $('#type').val();
let course = $('#course').val();

let remarks = $('#remarks').val();
let schoolyearfrom = $('#schoolyearfrom').val();
let schoolyearto = $('#schoolyearto').val();
let books_borrowed = $('#books_borrowed').val();
let birthdate = $('#birthdate').val();
let dateenlist = $('#dateenlist').val();
let dategraduate = $('#dategraduate').val();
let parent_guardian = $('#parent_guardian').val();
let school_officeswe = $('#school_officeswe').val();
let office_address = $('#office_address').val();
let head_school = $('#head_school').val();

  if(memberid == '') {
    $("#memberidl").html('Member_ID <span class="badge badge-danger">Missing</span>');
     memberidmissing = true;
  }else{
    $("#memberidl").html('Member_ID <span class="badge badge-danger"></span>');
     memberidmissing = false;
  }
  if(firstName == '') {
    $('#namel').html('Name <span class="badge badge-danger">Missing</span>');
     firstnamemissing = true;
  }else{
    $('#namel').html('Name <span class="badge badge-danger"></span>');
     firstnamemissing = false;
  }
  if(lastName == '') {
    $('#namel').html('Name <span class="badge badge-danger">Missing</span>');
     lastnamemissing = true;
  }else{
    $('#namel').html('Name <span class="badge badge-danger"></span>');
     lastnamemissing = false;
  }
  if(middleName == '') {
    $('#namel').html('Name <span class="badge badge-danger">Missing</span>');
     middlenamemissing = true;
  }else{
    $('#namel').html('Name <span class="badge badge-danger"></span>');
     middlenamemissing = false;

  
  }
  if(address == '') {
    $('#adressl').html('Address <span class="badge badge-danger">Missing</span>');
     addressmissing = true;

  
  }else{
    $('#adressl').html('Address <span class="badge badge-danger"></span>');
     addressmissing = false;
  
  }
  if(phonenum == '') {
    $('#phonenuml').html('Phone Number <span class="badge badge-danger">Missing</span>');
     phonenummissing = true;


  }else{
    $('#phonenuml').html('Phone Number <span class="badge badge-danger"></span>');
     phonenummissing = false;

  }
  if(type == '') {
    $('#typel').html('Type <span class="badge badge-danger">Missing</span>');
     typemissing = true;
 
  }else{
    $('#typel').html('Type <span class="badge badge-danger"></span>');
     typemissing = false;
   
  }
  if(birthdate == '') {
    $('#birthdatel').html('Birthdate <span class="badge badge-danger">Missing</span>');
     birthdatemissing = true;
  
  }else{
    $('#birthdatel').html('Birthdate <span class="badge badge-danger"></span>');
     birthdatemissing = false;
   
  }
  if(dateenlist == '') {
    $('#dateenlistl').html('Date Enlist<span class="badge badge-danger">Missing</span>');
     dateenlistmissing = true;
    
  }else{
    $('#dateenlistl').html('Date Enlist<span class="badge badge-danger"></span>');
     dateenlistmissing = false;
   
  }




$("#memberid").on('input', function() {
  
 
  if($(this).val() == '') {
    $("#memberidl").html('Member_ID <span class="badge badge-danger">Missing</span>');
    memberidmissing = true;
  }else{
    if(memberidmissing == true) {
      $("#memberidl").html('Member_ID');
      memberidmissing = false;
    }else{
      $("#memberidl").html('Member_ID');
      memberidmissing = false;
    }
  }
});



$("#firstName").on('input', function() {
  if($(this).val() == '') {
    $('#namel').html('Name <span class="badge badge-danger">Incomplete</span>');
    firstnamemissing = true;
  }else{

    firstnamemissing = false;
    if(firstnamemissing == false && lastnamemissing == false && middlenamemissing == false) {

      $('#namel').html('Name');
    }
  }

});

$("#middleName").on('input', function() {
  if($(this).val() == '') {
    $('#namel').html('Name <span class="badge badge-danger">Incomplete</span>');
    middlenamemissing = true;
  }else{


    middlenamemissing = false;
    if(firstnamemissing == false && lastnamemissing == false && middlenamemissing == false) {
      $('#namel').html('Name');

    }
  }
});

$("#lastName").on('input', function() {
  if($(this).val() == '') {
    $('#namel').html('Name <span class="badge badge-danger">Incomplete</span>');
    lastnamemissing = true;
  }else{

    lastnamemissing = false;
    if(firstnamemissing == false && lastnamemissing == false && middlenamemissing == false) {
      $('#namel').html('Name');
    }
  }
});


$("#adress").on('input', function() {
  if($(this).val() == '') {
    $('#adressl').html('Address <span class="badge badge-danger">Missing</span>');
    addressmissing == true
  }else{
    if(addressmissing == true) {
      $('#adressl').html('Address');
      addressmissing = false;
    }else{
      $('#adressl').html('Address');
      addressmissing = false;
    }
  }
});

$("#phonenum").on('input', function() {
  if($(this).val() == '') {
    $('#phonenuml').html('Phone Number <span class="badge badge-danger">Missing</span>');
    phonenummissing == true
  }else{
    if(phonenummissing == true) {
      $('#phonenuml').html('Phone Number');
      phonenummissing = false;
    }else{
      $('#phonenuml').html('Phone Number');

      phonenummissing = false;
    }
  }
});

$("#birthdate").on('input', function() {
  if($(this).val() == '') {
    $('#birthdatel').html('Birthdate <span class="badge badge-danger">Missing</span>');
    birthdatemissing == true
  }else{
    if(birthdatemissing == true) {
      $('#birthdatel').html('Birthdate');
      birthdatemissing = false;
    }else{
      $('#birthdatel').html('Birthdate');
      birthdatemissing = false;
    }
  }
});

$("#dateenlist").on('input', function() {
  if($(this).val() == '') {
    $('#dateenlistl').html('Date Enlist <span class="badge badge-danger">Missing</span>');
    dateenlistmissing == true
  }else{
    if(dateenlistmissing == true) {
      $('#dateenlistl').html('Date Enlist');
      dateenlistmissing = false;
    }else{
      $('#dateenlistl').html('Date Enlist');
      dateenlistmissing = false;
    }
  }
});

$("#type").on('change', function() {
  if($(this).val() == '') {
    $('#typel').html('Type <span class="badge badge-danger">Missing</span>');
    typemissing = true;
  } else {
    if(typemissing == true) {
      $('#typel').html('Type');
      typemissing = false;
    } else {
      $('#typel').html('Type');
      typemissing = false;
    }
  }

  

});
$('#type').change(function() {

  if($(this).val() == 1){
    $('#coursef').show();
    $('#sectionf').show();
    $('#yearf').show();
  }else{
    $('#coursef').hide();
    $('#sectionf').hide();
    $('#yearf').hide();
  }
});$("#save").click(function() {
  // Get the values of the form elements
let memberid = $('#memberid').val();
let firstName = $('#firstName').val();
let lastName = $('#lastName').val();
let middleName = $('#middleName').val();
let address = $('#adress').val();
let phonenum = $('#phonenum').val();
let type = $('#type').val();
let course = $('#course').val();
let banned = 0;
if ($('.banned').is(':checked')) {
  banned = 1;
} else {
  banned = 0;
}
let remarks = $('#remarks').val();
let schoolyearfrom = $('#schoolyearfrom').val();
let schoolyearto = $('#schoolyearto').val();
let books_borrowed = $('#books_borrowed').val();
let birthdate = $('#birthdate').val();
let dateenlist = $('#dateenlist').val();
let dategraduate = $('#dategraduate').val();
let parent_guardian = $('#parent_guardian').val();
let school_officeswe = $('#school_officeswe').val();
let office_address = $('#office_address').val();
let head_school = $('#head_school').val();
 
if(memberid == '' || firstName == '' || lastName == '' || middleName == '' || address == '' || phonenum == '' || type == ''   || birthdate == '' || dateenlist == '' ) {
  alert('Please correct the errors in the form!');
  if(memberid == '') {
    $("#memberidl").html('Member_ID <span class="badge badge-danger">Missing</span>');
    memberidmissing = true;
  }
  if(firstName == '') {
    $('#namel').html('Name <span class="badge badge-danger">Missing</span>');
    namemissing = true;
  }
  if(lastName == '') {
    $('#namel').html('Name <span class="badge badge-danger">Missing</span>');
    namemissing = true;
  }
  if(middleName == '') {
    $('#namel').html('Name <span class="badge badge-danger">Missing</span>');
    namemissing = true;
  }
  if(address == '') {
    $('#adressl').html('Address <span class="badge badge-danger">Missing</span>');
    addressmissing = true;
  }
  if(phonenum == '') {
    $('#phonenuml').html('Phone Number <span class="badge badge-danger">Missing</span>');
    phonenummissing = true;
  }
  if(type == '') {
    $('#typel').html('Type <span class="badge badge-danger">Missing</span>');
    typemissing = true;
  }
  if(birthdate == '') {
    $('#birthdatel').html('Birthdate <span class="badge badge-danger">Missing</span>');
    birthdatemissing = true;
  }
  if(dateenlist == '') {
    $('#dateenlistl').html('Date Enlist<span class="badge badge-danger">Missing</span>');
    dateenlistmissing = true;
  }
}else if(schoolyearfrom > schoolyearto){
  alert('School Year From cannot be greater than School Year To');
  
  
}else{
  var id = $('legend').attr('id');

  $('html, body').animate({scrollTop: 0}, 'slow');
  $('.loader').show();
let crs ="";
let sec ="";
let yr ="";

if($('#type').val() == 1){
  crs = $('#course').val();
  sec = $('#section').val();
  yr = $('#syear').val();
  }else{
  crs = "0";
  sec = "0";
  yr = "0";
  }
    $.ajax({
  url: 'savestudent',
  type: 'POST',
  data: {
    id: id,
    memberid: $('#memberid').val(),
    firstName: $('#firstName').val(),
    lastName: $('#lastName').val(),
    middleName: $('#middleName').val(),
    address: $('#adress').val(),
    phonenum: $('#phonenum').val(),
    type: $('#type').val(),
    course: crs,
    section: sec,
    year: yr,
    banned: banned,
    remarks: $('#remarks').val(),
    schoolyearfrom: $('#schoolyearfrom').val(),
    schoolyearto: $('#schoolyearto').val(),
    books_borrowed: $('#books_borrowed').val(),
    birthdate: $('#birthdate').val(),
    dateenlist: $('#dateenlist').val(),
    dategraduate: $('#dategraduate').val(),
    parent_guardian: $('#parent_guardian').val(),
    school_officeswe: $('#school_officeswe').val(),
    office_address: $('#office_address').val(),
    head_school: $('#head_school').val()
  },
  success: function(response) {
    //remove spaces
    let resp = response.replace(/\s/g, '');


    if(resp == 'ok') {
      alert('Successfully saved!');
      location.reload();
    } else {
      alert(response);
    }

  },
  error: function(xhr, status, error) {
    // Handle the error here
    console.log(error);
  }
});


  }



});


</script>
<?php
$mc = filter_var($_GET['id'], FILTER_SANITIZE_STRING);
$sql = "SELECT * FROM member_history WHERE id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
  // Step 2: Bind the parameter to the placeholder
  $stmt->bind_param("s", $mc); // Assuming memberid is of type string (s).

  // Step 3: Execute the query
  $stmt->execute();

  // Step 4: Get the result
  $result = $stmt->get_result();

  // Step 5: Fetch data into an array
  if ($result->num_rows > 0) {
    $items = array();
    while ($row = $result->fetch_assoc()) {
      $items[] = $row;
    }

  ?>
<div class="modal fade" id="history" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content rounded-0">
      <div class="modal-header rounded-0" id="head" style="background-color:#4267B2;color:white;">
        <h5 class="modal-title" id="myModalLabel">History</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" style="color:white;">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <div class="form-group">

   <div class="container mt-3" style="color:black;">
   <a class=""  style="text-decoration:none;"><span class="mdd badge badge-success" >Modified Date: <?php echo $items[0]['DateEncoded']; ?></span></a><br>
   <a class="" style="text-decoration:none;"><span class="mbb badge badge-success" >Modified By:  <?php echo $items[0]['Encoder']; ?></span></a><br>
    <label class="badge badge-primary" for="cmx">Comments</label>
    <textarea class="form-control" id="cmx" rows="5" style="overflow: auto;" placeholder=""><?php echo $items[0]['changes']; ?></textarea>
    <!--- next and prev button -->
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
  </div>
</div>
<script>
      var items = <?php echo json_encode($items); ?>;
      var currentIndex = 0;

      function showItem(index) {
        var item = items[index];
        $('#showing').text("Showing Records "+(index+1)+" of "+items.length);
        $('#cmx').val(item.changes);
        $('.mdd').text("Date Modified:"+item.DateEncoded);
        $('.mbb').text("Encode By:"+item.Encoder);

      }

      $('#prevBtn').on('click', function() {
        if (currentIndex > 0) {
          currentIndex--;
          showItem(currentIndex);
        }
      });

      $('#nextBtn').on('click', function() {
        if (currentIndex < items.length - 1) {
          currentIndex++;
          showItem(currentIndex);
        }
      });

      // Show the first item on page load
      showItem(currentIndex);
    </script>
  <?php
  } else {
    echo "
";
  }
}

  // Close the database connection
  $conn->close();
  ?>
<script>
dragElement(document.getElementById("history"));

function dragElement(elmnt) {
  var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
  if (document.getElementById(elmnt.id + "header")) {
    // if present, the header is where you move the DIV from:
    document.getElementById(elmnt.id + "header").onmousedown = dragMouseDown;
  } else {
    // otherwise, move the DIV from anywhere inside the DIV:
    elmnt.onmousedown = dragMouseDown;
  }

  function dragMouseDown(e) {
    e = e || window.event;
    e.preventDefault();
    // get the mouse cursor position at startup:
    pos3 = e.clientX;
    pos4 = e.clientY;
    document.onmouseup = closeDragElement;
    // call a function whenever the cursor moves:
    document.onmousemove = elementDrag;
  }

  function elementDrag(e) {
    e = e || window.event;
    e.preventDefault();
    // calculate the new cursor position:
    pos1 = pos3 - e.clientX;
    pos2 = pos4 - e.clientY;
    pos3 = e.clientX;
    pos4 = e.clientY;
    // set the element's new position:
    elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
    elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
  }

  function closeDragElement() {
    // stop moving when mouse button is released:
    document.onmouseup = null;
    document.onmousemove = null;
  }
}

</script>
    <!-- END THEME JS -->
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

<?php

} else {
  echo "User not found.";
}
  } else {
    echo "Invalid ID.";
  }
}



?>