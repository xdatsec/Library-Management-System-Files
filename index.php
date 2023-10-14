
<?php 
session_start();
$_SESSION['locator'] = 'index';
$_SESSION['members'] = 'false';
if (isset($_SESSION["loggedin"])) {
    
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
       <title> DashBoard| CHMSU LMS  </title>
       <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta property="og:title" content="Dashboard">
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
    <link rel="stylesheet" href="assets/vendor/pace/pace.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/open-iconic/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/font-awesome/css/fontawesome-all.min.css">
    <!-- END BASE STYLES -->
    <!-- BEGIN PLUGINS STYLES -->
    <link rel="stylesheet" href="assets/vendor/flatpickr/flatpickr.min.css">
    <!-- END PLUGINS STYLES -->
    <!-- BEGIN THEME STYLES -->
    <link rel="stylesheet" href="assets/stylesheets/main.min.css">
    <link rel="stylesheet" href="assets/stylesheets/custom.css">
    <!-- END THEME STYLES -->
  </head>
  <body>

    <div class="app">
   
    <?php include "assets/header_nav1.php" ?>

      <script>
    var logoutBtn = document.getElementById('logout');

    logoutBtn.addEventListener('click', function() {
      // Show a confirmation dialog box
      var confirmed = confirm('Are you sure you want to logout?');

      // If the user clicked "Yes", redirect to the logout page
      if (confirmed) {
        location.href = 'logout';
      }
    });


    var logoutBtn2 = document.getElementById('logout2');

    logoutBtn2.addEventListener('click', function() {

        location.href = 'logout';
      
    });
  </script>

    
              <!-- /.nav -->
              <!-- .btn-account -->
            
            
      <!-- /.app-aside -->
 

      <?php
// Define the $texts array
$texts = [
  "Here’s what’s happening with our Library today.",
  "Discover the latest updates from our Library.",
  "Stay informed about the current Library events.",
  "Get the scoop on what's going on in our Library now.",
  "Find out what's new in our Library.",
  "Learn about the latest news from our Library.",
  "Get the latest news from our Library.",
  "Find out what's happening in our Library.",
  "Discover the latest updates from our Library.",
  "Stay informed about the current Library events.",
  "Get the scoop on what's going on in our Library now.",
];


// Get a random index for the $texts array
$index = array_rand($texts);

// Retrieve the random text from the $texts array
$text = $texts[$index];
?>


        <!-- .wrapper -->
        <div class="wrapper">
          <!-- .page -->
          <div class="page" style=" overflow-y: scroll;
  overflow-x: hidden;">
            <!-- .page-inner -->
            <div class="page-inner">
              <!-- .page-title-bar -->
              <header class="page-title-bar">
                <p class="lead">
                  <span class="font-weight-bold">Hi, <?php echo $_SESSION['username']; ?>.</span>

        <span class="d-block text-muted"><span class="d-block text-muted"><?php echo $text; ?></span></span>

        
                </p>
              </header>
              <!-- /.page-title-bar -->
              <!-- .page-section -->
              <div class="page-section">
                <!-- .section-block -->
                <div class="section-block">
                  <!-- metric row -->
                  <div class="metric-row">
                    <div class="col-lg-9">
                      <div class="metric-row metric-flush">
                        <!-- metric column -->
                        <div class="col">
                          <!-- .metric -->
                          <a href="user-teams.html" class="metric metric-bordered align-items-center">
                            <h2 class="metric-label"> Teams </h2>
                            <p class="metric-value h3">
                              <sub>
                                <i class="oi oi-people"></i>
                              </sub>
                              <span class="value">8</span>
                            </p>
                          </a>
                          <!-- /.metric -->
                        </div>
                        <!-- /metric column -->
                        <!-- metric column -->
                        <div class="col">
                          <!-- .metric -->
                          <a href="user-projects.html" class="metric metric-bordered align-items-center">
                            <h2 class="metric-label"> Projects </h2>
                            <p class="metric-value h3">
                              <sub>
                                <i class="oi oi-fork"></i>
                              </sub>
                              <span class="value">12</span>
                            </p>
                          </a>
                          <!-- /.metric -->
                        </div>
                        <!-- /metric column -->
                        <!-- metric column -->
                        <div class="col">
                          <!-- .metric -->
                          <a href="user-tasks.html" class="metric metric-bordered align-items-center">
                            <h2 class="metric-label"> Active Tasks </h2>
                            <p class="metric-value h3">
                              <sub>
                                <i class="fa fa-tasks"></i>
                              </sub>
                              <span class="value">64</span>
                            </p>
                          </a>
                          <!-- /.metric -->
                        </div>
                        <!-- /metric column -->
                      </div>
                    </div>
                    <!-- metric column -->
                    <div class="col-lg-3">
                      <!-- .metric -->
                      <a href="user-tasks.html" class="metric metric-bordered">
                        <div class="metric-badge">
                          <span class="badge badge-lg badge-success">
                            <span class="oi oi-media-record pulse mr-1"></span> ONGOING TASKS</span>
                        </div>
                        <p class="metric-value h3">
                          <sub>
                            <i class="oi oi-timer"></i>
                          </sub>
                          <span class="value">8</span>
                        </p>
                      </a>
                      <!-- /.metric -->
                    </div>
                    <!-- /metric column -->
                  </div>
                  <!-- /metric row -->
                </div>
                <!-- /.section-block -->
                <!-- grid row -->
                <!-- grid column -->
                <div class="col-lg-12">
                
                    <!-- .card -->
                    <section class="card card-fluid">
                    <div class="card-header"> Logins 
 
            
                      <a href="#" class="float-right" style="text-decoration:none;">View full report &rarr;</a>
                    </div>
                      <!-- .card-body -->
                      <div class="card-body">
                      <a href="#" class="float-right" style="text-decoration:none;">View in Predictive way</a>
                        <h3 class="card-title text-left">!This Are the data of logins for this year <?php echo date('Y'); ?></h3>
                        <div id="flot-bar" class="flot"></div>
                      </div>
                      <!-- /.card-body -->
                      
                    </section>
                    <!-- /.card -->
                  </div>
                  <hr>
                  <!-- /grid column -->
                  <!-- grid column -->
                <!-- /grid row -->
                <!-- section-deck -->
                
                <!-- /section-deck -->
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
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/popper.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
    <!-- END BASE JS -->
    <!-- BEGIN PLUGINS JS -->
    <script src="assets/vendor/stacked-menu/stacked-menu.min.js"></script>
    <script src="assets/vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="assets/vendor/flatpickr/flatpickr.min.js"></script>
    <script src="assets/vendor/jquery.easy-pie-chart/jquery.easypiechart.min.js"></script>
    <script src="assets/vendor/chart.js/Chart.min.js"></script>
    <!-- END PLUGINS JS -->
    <!-- BEGIN THEME JS -->
<script src="assets/javascript/main.min.js"></script>
  
    <!-- END THEME JS -->
    <!-- BEGIN PAGE LEVEL JS -->
    <script src="assets/javascript/pages/easypiechart-demo.js"></script>
    <script src="assets/javascript/pages/dashboard-demo.js"></script>
    <!-- END PAGE LEVEL JS -->
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script src="assets/vendor/flot/jquery.flot.min.js"></script>
    <script src="assets/vendor/flot/jquery.flot.resize.min.js"></script>
    <script src="assets/vendor/flot/jquery.flot.categories.min.js"></script>
    <script src="assets/javascript/pages/jquery.flot.axislabels.min.js"></script>
    <script src="assets/javascript/pages/flot-demo.js"></script>
    <script src="assets/vendor/flot/jquery.flot.time.min.js"></script>
    <?php echo "<script type='text/javascript'>function barChart() {
  var self = this;
  var data = [['January', 1], ['February', 0], ['March', 0], ['April', 0], ['May', 0], ['June', 0],, ['July', 0], ['August', 0], ['September', 0], ['October', 0], ['November', 0], ['Dec', 0]];
  
  $('#flot-bar').plot([data], {
    series: {
      bars: {
        show: true,
        barWidth: 0.5,
        align: 'center',
        fillColor: {
          colors: [{ opacity: 0.9 }, { opacity: 0.1 }]
        }
      }
    },
    colors: [self.getColor('teal')],
    grid: {
      hoverable: true,
      borderWidth: 0,
      color: self.getColor('gray')
    },
    xaxis: {
      mode: 'categories',
      tickLength: 0
    },
    yaxis: {
      tickColor: {
        color: self.getColor('grayLighter')
      }
    }
  });
}
barChart();</script>";

?>
    <script src="assets/javascript/main.js"></script>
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