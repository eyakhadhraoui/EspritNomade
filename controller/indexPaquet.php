<!DOCTYPE html>
<html lang="en">
<head>
<style>
.details .edit-icon {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        .highlight {
            background-color: #AFD198;
            font-weight: bold;
        }
        .button {
  position: relative;
  padding: 5px 10px;
  background: var(--blue);
  text-decoration: none;
  color: var(--white);
  border-radius: 6px;

}


/* CSS pour le formulaire */
.form-container {
    float: left;
    width: 30%; /* Largeur du conteneur du formulaire */
    margin-right: 20px; /* Espacement entre le formulaire et d'autres éléments */
}

.form {
    background-color: transparent; /* Fond transparent */
    padding: 15px; /* Espacement intérieur du formulaire */
}

/* Style des étiquettes */
label {
    font-weight: bolder;
    display: block; /* Les étiquettes seront affichées comme des blocs, les unes sous les autres */
    margin-bottom: 5px; /* Espacement entre les étiquettes */
}

/* Définir le style pour les labels Destination_Name à Image */
label[for="Destination_Name"],
label[for="Start_date"],
label[for="End_date"],
label[for="Details"],
label[for="Price"],
label[for="Image"] {
    float: left; /* Ajout de la propriété float */
    clear: both; /* Forcez les labels à revenir à la ligne en dessous des éléments précédents */
    width: 100%; /* Assurez-vous que chaque label occupe toute la largeur disponible */
}



/* Style des champs de saisie */
input[type="text"],
input[type="file"] {
    width: calc(40% - 200px); /* Largeur du champ de saisie */
    padding: 3px;
    margin-bottom: 10px;
    box-sizing: border-box; /* S'assure que la largeur inclut le padding et la bordure */
    border: 1px solid #ccc; /* Bordure des champs */
    border-radius: 5px; /* Bord arrondi des champs */
}


/* Style du bouton */
.button {
    background-color: #4CAF50; /* Couleur de fond du bouton */
    color: white; /* Couleur du texte du bouton */
    padding: 5px 20px; /* Espacement intérieur du bouton */
    border: none; /* Suppression de la bordure du bouton */
    border-radius: 5px; /* Bord arrondi du bouton */
    cursor: pointer; /* Curseur de la souris au survol */
}

.button:hover {
    background-color: #4CAF50; /* Couleur de fond du bouton au survol */
}

</style>


  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <title> Black Dashboard by Creative Tim </title>
 

    <!-- ======= Styles ====== -->
 <!--     Fonts and icons     -->
 <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <!-- Nucleo Icons -->
  <link href="assets/css/nucleo-icons.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link href="assets/css/black-dashboard.css?v=1.0.0" rel="stylesheet" />
  <!-- CSS Just for demo purpose, don't include it in your project -->
  <link href="assets/demo/demo.css" rel="stylesheet" />
    
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        .form{
            align-items: center;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="sidebar">
      <!--
        Tip 1: You can change the color of the sidebar using: data-color="blue | green | orange | red"
    -->
      <div class="sidebar-wrapper">
        <div class="logo">
          <a href="javascript:void(0)" class="simple-text logo-mini">
            EN
          </a>
          <a href="javascript:void(0)" class="simple-text logo-normal">
            Esprit Nomade
          </a>
        </div>
        <ul class="nav">
          <li class="active ">
            <a href="">
              <i class="tim-icons icon-chart-pie-36"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li>
          <ul class="main">
          <li class="active ">
            <a href="./indexPaquet.php">
              <i class="tim-icons icon-atom"></i>
              <p>Paquets</p>
            </a>
          </li>
          <li>
            <a href="./map.html">
              <i class="tim-icons icon-pin"></i>
              <p>Réclamations</p>
            </a>
          </li>
          <li>
            <a href="./showReservation.php">
              <i class="tim-icons icon-bell-55"></i>
              <p>Réservations</p>
            </a>
          </li>
          <li>
          
            <a href="./tables.html">
              <i class="tim-icons icon-puzzle-10"></i>
              <p>User</p>
            </a>
          </li>
        
          </li>
          <li>
            <a href="./user.html">
              <i class="tim-icons icon-single-02"></i>
              <p>User Profile</p>
            </a>
          </li>
       
          <li class="active-pro">
            <a href="./upgrade.html">
              <i class="tim-icons icon-spaceship"></i>
              <p>Upgrade to PRO</p>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="main-panel">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg navbar-absolute navbar-transparent">
        <div class="container-fluid">
          <div class="navbar-wrapper">
            <div class="navbar-toggle d-inline">
              <button type="button" class="navbar-toggler">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </button>
            </div>
            <a class="navbar-brand" href="javascript:void(0)">Dashbord</a>
          </div>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
            <span class="navbar-toggler-bar navbar-kebab"></span>
          </button>
          <div class="collapse navbar-collapse" id="navigation">
            <ul class="navbar-nav ml-auto">
              <li class="search-bar input-group">
                <button class="btn btn-link" id="search-button" data-toggle="modal" data-target="#searchModal"><i class="tim-icons icon-zoom-split" ></i>
                  <span class="d-lg-none d-md-block">Search</span>
                </button>
              </li>
              <li class="dropdown nav-item">
                <a href="javascript:void(0)" class="dropdown-toggle nav-link" data-toggle="dropdown">
                  <div class="notification d-none d-lg-block d-xl-block"></div>
                  <i class="tim-icons icon-sound-wave"></i>
                  <p class="d-lg-none">
                    Notifications
                  </p>
                </a>
                <ul class="dropdown-menu dropdown-menu-right dropdown-navbar">
                  <li class="nav-link"><a href="#" class="nav-item dropdown-item">Mike John responded to your email</a></li>
                  <li class="nav-link"><a href="javascript:void(0)" class="nav-item dropdown-item">You have 5 more tasks</a></li>
                  <li class="nav-link"><a href="javascript:void(0)" class="nav-item dropdown-item">Your friend Michael is in town</a></li>
                  <li class="nav-link"><a href="javascript:void(0)" class="nav-item dropdown-item">Another notification</a></li>
                  <li class="nav-link"><a href="javascript:void(0)" class="nav-item dropdown-item">Another one</a></li>
                </ul>
              </li>
              <li class="dropdown nav-item">
                <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                  <div class="photo">
                    <img src="assets/img/anime3.png" alt="Profile Photo">
                  </div>
                  <b class="caret d-none d-lg-block d-xl-block"></b>
                  <p class="d-lg-none">
                    Log out
                  </p>
                </a>
                <ul class="dropdown-menu dropdown-navbar">
                  <li class="nav-link"><a href="javascript:void(0)" class="nav-item dropdown-item">Profile</a></li>
                  <li class="nav-link"><a href="javascript:void(0)" class="nav-item dropdown-item">Settings</a></li>
                  <li class="dropdown-divider"></li>
                  <li class="nav-link"><a href="javascript:void(0)" class="nav-item dropdown-item">Log out</a></li>
                </ul>
              </li>
              <li class="separator d-lg-none"></li>
            </ul>
          </div>
        </div>
      </nav>
      <div class="modal modal-search fade" id="searchModal" tabindex="-1" role="dialog" aria-labelledby="searchModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <input type="text" class="form-control" id="inlineFormInputGroup" placeholder="SEARCH">
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <i class="tim-icons icon-simple-remove"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
          <div class="col-12">
            <div class="card card-chart">
              <div class="card-header ">
                <div class="row">
                  <div class="col-sm-6 text-left">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
                  <div class="details">

<div class="recentOrders">
    <div class="cardHeader">
    <h2> PAQUETS</h2>
   
    
    </div>


<div class="form">
<form action="insert.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
<label for="Destination_Name">Destination_Name:</label>
<input type="text" name="Destination_Name" id="Destination_Name" required><br>
<label for="Start_date">Start_date:</label>
<input type="text" name="Start_date" id="Start_date" required><br>
<label for="End_date">End_date:</label>
<input type="text" name="End_date" id="End_date" required><br>
<label for="Details">Details: </label>
<input type="text" name="Details" id="Details" required><br>
<label for="Price">Price: </label>
<input type="text" name="Price" id="Price" required><br>
<label for="Image">Image:</label>
<input type="file" name="Image" id="Image" required><br>
<button type="submit" class="button" name="Upload">Upload</button>
</form>
</div>

<script>
function validateForm() {
var destinationName = document.getElementById("Destination_Name").value;
var startDate = document.getElementById("Start_date").value;
var endDate = document.getElementById("End_date").value;
var details = document.getElementById("Details").value;
var price = document.getElementById("Price").value;

var errors = [];

// Validation logic
if (!/^[a-zA-Z]+$/.test(destinationName)) {
errors.push("Le nom de destination ne doit contenir que des lettres.");
}

if (startDate <= getCurrentDate()) {
errors.push("La date de début doit être supérieure à la date d'aujourd'hui.");
}

if (endDate <= getCurrentDate()) {
errors.push("La date de fin doit être supérieure à la date d'aujourd'hui.");
}

if (isNaN(price) || price === "") {
errors.push("Le prix doit être un nombre valide.");
}

// Display errors or submit the form
if (errors.length > 0) {
alert(errors.join("\n"));
return false; // Prevent form submission
} else {
return true; // Proceed with form submission
}
}

function getCurrentDate() {
var today = new Date();
var day = String(today.getDate()).padStart(2, '0');
var month = String(today.getMonth() + 1).padStart(2, '0');
var year = today.getFullYear();
var currentDate = year + '-' + month + '-' + day;
return currentDate;
}
</script>


<!-- fetch data -->

<div class="container">

<table class="table">

<tr>
<th scope="col">id_paquet</th>
<th scope="col">Destination_Name</th>
<th scope="col">Start_date</th>
<th scope="col">End_date</th>

<th scope="col">Price</th>
<th scope="col">Image</th>
<th scope="col">Delete</th>
<th scope="col">Update</th>

</tr>

<tbody>

<?php
include 'C:\wamp64\www\paquet (3)\config.php' ;
$pic = mysqli_query($con,"SELECT * FROM `paquet` ORDER BY id_paquet ASC ");
while($row = mysqli_fetch_array($pic)){
echo "
<tr>
 <td>$row[id_paquet]</td>
 <td>$row[Destination_Name]</td>
 <td>$row[Start_date]</td>
 <td>$row[End_date]</td>

 <td>$row[Price]</td>
 <td><img src='$row[Image]' width = '200px'  height = '70px'></td>
<td><a href='delete.php? id_paquet= $row[id_paquet]' class = 'btn btn-danger'>Delete</a></td> 
 <td><a href='update.php? id_paquet= $row[id_paquet]' class = 'btn btn-danger'>Update</a></td>

 <td></td>

</tr>
";
}

?>

</tbody>
</table>
</div>


      <footer class="footer">
        <div class="container-fluid">
          <ul class="nav">
            <li class="nav-item">
              <a href="javascript:void(0)" class="nav-link">
                Creative Tim
              </a>
            </li>
            <li class="nav-item">
              <a href="javascript:void(0)" class="nav-link">
                About Us
              </a>
            </li>
            <li class="nav-item">
              <a href="javascript:void(0)" class="nav-link">
                Blog
              </a>
            </li>
          </ul>
          <div class="copyright">
            ©
            <script>
              document.write(new Date().getFullYear())
            </script>2018 made with <i class="tim-icons icon-heart-2"></i> by
            <a href="javascript:void(0)" target="_blank">Creative Tim</a> for a better web.
          </div>
        </div>
      </footer>
    </div>
  </div>
  <div class="fixed-plugin">
    <div class="dropdown show-dropdown">
      <a href="#" data-toggle="dropdown">
        <i class="fa fa-cog fa-2x"> </i>
      </a>
      <ul class="dropdown-menu">
        <li class="header-title"> Sidebar Background</li>
        <li class="adjustments-line">
          <a href="javascript:void(0)" class="switch-trigger background-color">
            <div class="badge-colors text-center">
              <span class="badge filter badge-primary active" data-color="primary"></span>
              <span class="badge filter badge-info" data-color="blue"></span>
              <span class="badge filter badge-success" data-color="green"></span>
            </div>
            <div class="clearfix"></div>
          </a>
        </li>
        <li class="adjustments-line text-center color-change">
          <span class="color-label">LIGHT MODE</span>
          <span class="badge light-badge mr-2"></span>
          <span class="badge dark-badge ml-2"></span>
          <span class="color-label">DARK MODE</span>
        </li>
        <li class="button-container">
          <a href="https://www.creative-tim.com/product/black-dashboard" target="_blank" class="btn btn-primary btn-block btn-round">Download Now</a>
          <a href="https://demos.creative-tim.com/black-dashboard/docs/1.0/getting-started/introduction.html" target="_blank" class="btn btn-default btn-block btn-round">
            Documentation
          </a>
        </li>
        <li class="header-title">Thank you for 95 shares!</li>
        <li class="button-container text-center">
          <button id="twitter" class="btn btn-round btn-info"><i class="fab fa-twitter"></i> &middot; 45</button>
          <button id="facebook" class="btn btn-round btn-info"><i class="fab fa-facebook-f"></i> &middot; 50</button>
          <br>
          <br>
          <a class="github-button" href="https://github.com/creativetimofficial/black-dashboard" data-icon="octicon-star" data-size="large" data-show-count="true" aria-label="Star ntkme/github-buttons on GitHub">Star</a>
        </li>
      </ul>
    </div>
  </div>
  <!--   Core JS Files   -->
  <script src="assets/js/core/jquery.min.js"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugins/perfect-scrollbar.jquery.min.js"></script>
  <!--  Google Maps Plugin    -->
  <!-- Place this tag in your head or just before your close body tag. -->
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>
  <!-- Chart JS -->
  <script src="assets/js/plugins/chartjs.min.js"></script>
  <!--  Notifications Plugin    -->
  <script src="assets/js/plugins/bootstrap-notify.js"></script>
  <!-- Control Center for Black Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="assets/js/black-dashboard.min.js?v=1.0.0"></script><!-- Black Dashboard DEMO methods, don't include it in your project! -->
  <script src="assets/demo/demo.js"></script>
  <script>
    $(document).ready(function() {
      $().ready(function() {
        $sidebar = $('.sidebar');
        $navbar = $('.navbar');
        $main_panel = $('.main-panel');

        $full_page = $('.full-page');

        $sidebar_responsive = $('body > .navbar-collapse');
        sidebar_mini_active = true;
        white_color = false;

        window_width = $(window).width();

        fixed_plugin_open = $('.sidebar .sidebar-wrapper .nav li.active a p').html();



        $('.fixed-plugin a').click(function(event) {
          if ($(this).hasClass('switch-trigger')) {
            if (event.stopPropagation) {
              event.stopPropagation();
            } else if (window.event) {
              window.event.cancelBubble = true;
            }
          }
        });

        $('.fixed-plugin .background-color span').click(function() {
          $(this).siblings().removeClass('active');
          $(this).addClass('active');

          var new_color = $(this).data('color');

          if ($sidebar.length != 0) {
            $sidebar.attr('data', new_color);
          }

          if ($main_panel.length != 0) {
            $main_panel.attr('data', new_color);
          }

          if ($full_page.length != 0) {
            $full_page.attr('filter-color', new_color);
          }

          if ($sidebar_responsive.length != 0) {
            $sidebar_responsive.attr('data', new_color);
          }
        });

        $('.switch-sidebar-mini input').on("switchChange.bootstrapSwitch", function() {
          var $btn = $(this);

          if (sidebar_mini_active == true) {
            $('body').removeClass('sidebar-mini');
            sidebar_mini_active = false;
            blackDashboard.showSidebarMessage('Sidebar mini deactivated...');
          } else {
            $('body').addClass('sidebar-mini');
            sidebar_mini_active = true;
            blackDashboard.showSidebarMessage('Sidebar mini activated...');
          }

          // we simulate the window Resize so the charts will get updated in realtime.
          var simulateWindowResize = setInterval(function() {
            window.dispatchEvent(new Event('resize'));
          }, 180);

          // we stop the simulation of Window Resize after the animations are completed
          setTimeout(function() {
            clearInterval(simulateWindowResize);
          }, 1000);
        });

        $('.switch-change-color input').on("switchChange.bootstrapSwitch", function() {
          var $btn = $(this);

          if (white_color == true) {

            $('body').addClass('change-background');
            setTimeout(function() {
              $('body').removeClass('change-background');
              $('body').removeClass('white-content');
            }, 900);
            white_color = false;
          } else {

            $('body').addClass('change-background');
            setTimeout(function() {
              $('body').removeClass('change-background');
              $('body').addClass('white-content');
            }, 900);

            white_color = true;
          }


        });

        $('.light-badge').click(function() {
          $('body').addClass('white-content');
        });

        $('.dark-badge').click(function() {
          $('body').removeClass('white-content');
        });
      });
    });
  </script>
  <script>
    $(document).ready(function() {
      // Javascript method's body can be found in assets/js/demos.js
      demo.initDashboardPageCharts();

    });
  </script>
  <script src="https://cdn.trackjs.com/agent/v3/latest/t.js"></script>
  <script>
    window.TrackJS &&
      TrackJS.install({
        token: "ee6fab19c5a04ac1a32a645abde4613a",
        application: "black-dashboard-free"
      });
  </script>

    <!-- ========================= Main ==================== -->
    <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
               


                <div class="user">
                    <img src="assets/imgs/logo.png" alt="">
                </div>
            </div>
            
     <!-- =============== Main end ================ -->    
</body>
</html>


   <!-- ====== ionicons ======= -->
   <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>


