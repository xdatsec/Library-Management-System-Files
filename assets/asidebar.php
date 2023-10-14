
<section class="aside-menu has-scrollable">
            <!-- .stacked-menu -->
            <nav id="stacked-menu" class="stacked-menu">
              <!-- .menu -->
              <ul class="menu">
                <!-- .menu-item -->
                <li class='<?php
if (strpos($_SERVER['REQUEST_URI'], "index.php") !== false || $_SESSION['locator'] =='index') {
    echo "menu-item has-active";
  }else{
echo "menu-item";
}
?>'>
                  <a href="index.php" class="menu-link">
                    <span class="menu-icon oi oi-dashboard"></span>
                    <span class="menu-text">Dashboard</span>
                  </a>
                </li>
                <!-- /.menu-item -->
               
                <!-- .menu-header -->
           <!--     <li class="menu-header">Transactions </li>

                <!-- .menu-item -->
                <li class="menu-item has-child <?php if($_SESSION['locator'] =='tr'){
echo "has-active";
                }else{

                } ?>">
                  <a href="#" class="menu-link">
                    <span class="menu-icon oi oi-list-rich"></span>
                    <span class="menu-text">Transactions</span>
                  </a>
                  <!-- child menu -->
                  <ul class="menu">
                    <li class='<?php
if (strpos($_SERVER['REQUEST_URI'], "borrow.php") !== false) {
    echo "menu-item has-active";
  }else{
echo "menu-item";
}
?>'>
                      <a href="borrow.php" class="menu-link">Borrow</a>
                    </li>
                    <li class='<?php
if (strpos($_SERVER['REQUEST_URI'], "return.php") !== false) {
    echo "menu-item has-active";
  }else{
echo "menu-item";
}
?>'>
                      <a href="return.php" class="menu-link">Return</a>
                    </li>
                    <li  class='<?php
if ($_SESSION['members'] =='true') {
    echo "menu-item has-active";
  }else{
echo 'menu-item';
}
?>'>
                      <a href="members.php" class="menu-link">Library Members</a>
                    </li>
                    <li  class='<?php
if (strpos($_SERVER['REQUEST_URI'], "book_acquisition.php") !== false) {
    echo "menu-item has-active";
  }else{
echo "menu-item";
}
?>'>
                      <a href="book_acquisition.php" class="menu-link">Books Acquisition</a>
                    </li>

                    <li  class='<?php
if (strpos($_SERVER['REQUEST_URI'], "borrowed.php") !== false || strpos($_SERVER['REQUEST_URI'], "returned.php") !== false) {
    echo "menu-item has-active";
  }else{
echo "menu-item";
}
?>'>
                      <a href="borrowed_returned.php" class="menu-link">Books Borrowed and Returned</a>
                    </li>
                    <li  class='<?php
if (strpos($_SERVER['REQUEST_URI'], "alumni2.php") !== false) {
    echo "menu-item has-active";
  }else{
echo "menu-item";
}
?>'>
                      <a href="alumni2.php" class="menu-link">Alumni</a>
                    </li>
                    <li  class='<?php
if (strpos($_SERVER['REQUEST_URI'], "inventory.php") !== false) {
    echo "menu-item has-active";
  }else{
echo "menu-item";
}
?>'>
                      <a href="inventory.php" class="menu-link">Inventory</a>
                    </li>
                  
                  </ul>
                  <!-- /child menu -->
                </li>


                <!-- /.menu-item -->
                <li class="menu-item has-child">
                  <a href="#" class="menu-link">
                    <span class="menu-icon oi oi-justify-right"></span>
                    <span class="menu-text">Masterfiles</span>
                  </a>
                  <!-- child menu -->
                  <ul class="menu">
                    <li class="menu-item">
                      <a href="component-general.html" class="menu-link">Modules</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-icons.html" class="menu-link">Dissertation</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-rich-media.html" class="menu-link">Feasibility/Project/Research Study</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-list-views.html" class="menu-link">Kit</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-sortable-nestable.html" class="menu-link">Cassete Tape</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-activity.html" class="menu-link">CD Rooms</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-steps.html" class="menu-link">More</a>
                    </li>
                    
                  </ul>
                  <!-- /child menu -->
                </li>
               
                <!-- /.menu-item -->

                <!-- /.menu-item -->
                <li class="menu-item has-child">
                  <a href="#" class="menu-link">
                    <span class="menu-icon oi oi-infinity"></span>
                    <span class="menu-text">Miscellaneous</span>
                  </a>
                  <!-- child menu -->
                  <ul class="menu">
                    <li class="menu-item">
                      <a href="component-general.html" class="menu-link">Write Memo</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-icons.html" class="menu-link">Read Memo</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-rich-media.html" class="menu-link">Flash A Message</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-list-views.html" class="menu-link">School History</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-sortable-nestable.html" class="menu-link">Bulletin Board </a>
                    </li>
                    <li class="menu-item">
                      <a href="component-activity.html" class="menu-link">Organizational Chart</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-steps.html" class="menu-link">Library Policies</a>
                    </li>
                    
                  </ul>
                  <!-- /child menu -->
                </li>

                <!-- /.menu-item -->


                 <!-- /.menu-item -->
                 <li class="menu-item has-child">
                  <a href="#" class="menu-link">
                    <span class="menu-icon oi oi-check"></span>
                    <span class="menu-text">Reports</span>
                  </a>
                  <!-- child menu -->
                  <ul class="menu">
                    <li class="menu-item">
                      <a href="component-general.html" class="menu-link">Accession Book Report</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-icons.html" class="menu-link">Call Number Report</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-rich-media.html" class="menu-link">Subject Report</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-list-views.html" class="menu-link">Collection Status</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-sortable-nestable.html" class="menu-link">Collection Statistical Report</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-activity.html" class="menu-link">Card Catalog - Books</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-steps.html" class="menu-link">Index Card Printing</a>
                    </li>
                    
                  </ul>
                  <!-- /child menu -->
                </li>

                <!-- /.menu-item -->

                <!-- /.menu-item -->
                <li class="menu-item has-child">
                  <a href="#" class="menu-link">
                    <span class="menu-icon oi oi-cog"></span>
                    <span class="menu-text">Utilities</span>
                  </a>
                  <!-- child menu -->
                  <ul class="menu">
                    <li class="menu-item">
                      <a href="component-general.html" class="menu-link">View Menu</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-icons.html" class="menu-link">Database Window</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-rich-media.html" class="menu-link">User Manager</a>
                    </li>
                    <li class="menu-item">
                      <a href="component-list-views.html" class="menu-link">About LMS</a>
                    </li>
                   
                
                    
                  </ul>
                  <!-- /child menu -->
                </li>

                <!-- /.menu-item -->
              </ul>
              <!-- /.menu -->
            </nav>
            <!-- /.stacked-menu -->
          </section>