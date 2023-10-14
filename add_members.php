<?php 
session_start();
$_SESSION['locator'] = 'tr';
$_SESSION['members'] = 'true';
if (isset($_SESSION["loggedin"])) {
    
} else {
    header('Location: /signin.php');
    exit;
}
include "modules/inc/connection.php";


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- End Required meta tags -->
    <!-- Begin SEO tag -->
    <title> Add Members | CHMSU LMS </title>
    <meta property="og:title" content="Add Member">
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
    <link rel="stylesheet" href="assets/vendor/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="assets/vendor/pace/pace.min.css">
    <link rel="stylesheet" href="assets/vendor/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/open-iconic/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/font-awesome/css/fontawesome-all.min.css">
    <!-- END BASE STYLES -->
    <!-- BEGIN THEME STYLES -->
    <link rel="stylesheet" href="assets/stylesheets/main.min.css">
      <link rel="stylesheet" href="assets/stylesheets/custom.css">  <!-- END THEME STYLES -->
  </head>
  <body data-spy="scroll" data-target="#nav-content" data-offset="76">
    <!-- .app -->
    <div class="app">

              <!-- .nav -->
              <?php include 'assets/header_nav1.php'; ?>
   
        <div class="wrapper">
        <div class="page has-sidebar">
            <!-- .page-inner -->
            <div class="page-inner">
              <!-- .page-title-bar -->
              <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item active">
                      <a href="all_members.php">
                        <i class="breadcrumb-icon fa fa-angle-left mr-2"></i>Add</a>
                    </li>
                  </ol>
                </nav>

              </header>
              <!-- .card -->
              <section id="base-style" class="card">
                  <!-- .card-body -->
                  <div class="card-body">
                    <!-- .form -->
                 
                      <!-- .fieldset -->
                      <fieldset>
                        <legend>Add Members</legend>
                         <!-- .form-row -->
                      <div class="form-row">
                        <!-- grid column -->
                        <div class="col-md-6 mb-3">
                          <label for="memberid" id="memberidl">Member_ID <span class="badge badge-danger">Required</span></label>
                          <input type="text" class="form-control" placeholder="Enter Member ID" maxlength="9"  id="memberid" required="">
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
                          <input type="text" maxlength="30" placeholder="Enter First Name" class="form-control" id="firstName" required="">
                          <div class="invalid-feedback"> Valid first name is required.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                          <label for="firstName">Last name</label>
                          <input type="text" maxlength="30" placeholder="Enter Last Name" class="form-control" id="lastName" required="">
                          <div class="invalid-feedback"> Valid first name is required.</div>
                        </div>
                        <!-- /grid column -->
                        <!-- grid column -->
                        <div class="col-md-4 mb-3">
                          <label for="lastName">Middle Name</label>
                          <input type="text" maxlength="1"  placeholder="Enter Middle Initial" class="form-control" id="middleName" required="">
                          <div class="invalid-feedback"> Valid last name is required. </div>
                        </div>
                        <!-- /grid column -->
                      </div>
                      <!-- /.form-row -->
                      <!-- .form-group -->
<div class="form-group">
  <label for="adress" id="adressl" >Address <span class="badge badge-danger">Required</span></label>
  <input type="text" class="form-control" id="adress" placeholder="Enter the Address">
</div>
<!-- /.form-group -->
                        <!-- .form-group -->
                       
                        <!-- /.form-group -->
                          <!-- .form-group -->
                          <div class="form-group">
                          <label id="phonenuml" for="phonenum">Phone No. <span class="badge badge-danger">Required</span></label>
                          <input type="number" class="form-control" id="phonenum" placeholder="Enter the Phone No."> </div>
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
              echo '<option value="' . $row['TypeId'] . '">' . $row['Type'] . '</option>';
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
      <option value=""> Choose... </option>
      <option value="N/A">Not Applicable</option>
      <?php
      $sql = "SELECT * FROM course WHERE Deleted = 0";
      $result = mysqli_query($conn, $sql);

      // Output the results
      if (mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
              echo '<option value="' . $row['CourseID'] . '">' . $row['Course'] . '</option>';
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
      <option value=""> Choose... </option>
      <option value="N/A">Not Applicable</option>
      <?php
      $sql = "SELECT * FROM year WHERE Deleted = 0";
      $result = mysqli_query($conn, $sql);

      // Output the results
      if (mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
              echo '<option value="' . $row['YearID'] . '">' . $row['Year'] . '</option>';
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
      <option value=""> Choose... </option>
      <option value="N/A">Not Applicable</option>
      <?php
      $sql = "SELECT * FROM section2 WHERE Deleted = 0";
      $result = mysqli_query($conn, $sql);

      // Output the results
      if (mysqli_num_rows($result) > 0) {
          while($row = mysqli_fetch_assoc($result)) {
              echo '<option value="' . $row['SectionID'] . '">' . $row['Section'] . '</option>';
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
                           <input type="checkbox" class="banned custom-control-input is-valid" id="ckb11">
                           <label class="custom-control-label" for="ckb11">Banned?</label>
                         </div>
                        
                       </div>

                        <!-- /.form-group -->
                        <div class="form-group">
                          <label for="remarks">Remarks</label>
                          <textarea class="form-control" id="remarks" rows="3"></textarea>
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
    echo '<option value="' . $i . '">' . $i . '</option>';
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
    echo '<option value="' . $i . '">' . $i . '</option>';
  }
  ?>
</select>
</div>
</div>
<!-- .form-group -->
<div class="form-group">
                          <label for="books_borrowed">Books Borrowed</label>
                          <input type="number" value="0" class="form-control" id="books_borrowed" placeholder="Books Borrowed">
                         </div>
                       <!-- /.form-group -->
     <!-- .form-group -->
     <div class="form-group">
                          <label class="control-label" for="birthdate" id="birthdatel">BirthDate <span class="badge badge-danger">Required</span></label>
                          <input id="birthdate" type="text" placeholder="Click to Select" class="form-control"> </div>
                        <!-- /.form-group -->
                          <!-- .form-group -->
     <div class="form-group">
                          <label class="control-label" for="dateenlist" id="dateenlistl">Date Enlist <span class="badge badge-danger">Required</span></label>
                          <input id="dateenlist" type="text" placeholder="Click to Select" class="form-control"> </div>
                        <!-- /.form-group -->
                          <!-- .form-group -->
     <div class="form-group" style="display:none;" id="ddgf">
                          <label class="control-label" for="dategraduate" id="ddgl">Date to Graduate </label>
                          <input id="dategraduate" type="text" placeholder="Click to Select" class="form-control"> </div>
                        <!-- /.form-group -->

                        <div class="form-group" style="display:none;" id="parentf">
                          <label class="control-label" for="parent_guardian" id="parentl">ParentGuardian</label>
                          <input id="parent_guardian" type="text" placeholder="ParentGuardian" class="form-control"> </div>
                        <!-- /.form-group -->

                        <div class="form-group">
                          <label class="control-label" for="school_officeswe">School/Offices Where employed</label>
                          <input id="school_officeswe" type="text" placeholder="School/Offices Where employed" class="form-control"> </div>
                        <!-- /.form-group -->
                        <div class="form-group">
                          <label class="control-label" for="office_address">Office Address</label>
                          <input id="office_address" type="text" placeholder="Office Address" class="form-control"> </div>
                        <!-- /.form-group -->
                        <div class="form-group">
                          <label class="control-label" for="head_school">Head of School</label>
                          <input id="head_school" type="text" placeholder="Head of School" class="form-control"> </div>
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
  
    <script src="assets/javascript/main.js"></script>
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