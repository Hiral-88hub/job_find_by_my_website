<html>
<link rel="stylesheet" href="..\index\css\bootstrap.min.css">
<link rel="stylesheet" href="..\admin\ad_nav.css">
<link rel="stylesheet" href="..\admin\footer_ad.css">
<link rel="stylesheet" href="..\index\icon\css\all.min.css">
<script src="..\index\js\jquery-3.7.1.js"></script>
<script src="..\index\js\popper.min.js"></script>
<script src="..\index\js\bootstrap.min.js"></script>
<link rel="icon" type="image/png" href="..\index\img\title.png">

<body>
    <nav class="navbar navbar-expand-lg bgc">
        <a class="navbar-brand" href="#"><span>Ad</span>min</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- <html>
<link rel='stylesheet' href='..\index\css\bootstrap.min.css'>
<link rel='stylesheet' href='ad_nav.css'>
<link rel='stylesheet' href='footer_ad.css'>
<link rel='stylesheet' href='..\index\icon\css\all.min.css'>
<script src='..\index\js\jquery-3.7.1.js'></script>
<script src='..\index\js\popper.min.js'></script>
<script src='..\index\js\bootstrap.min.js'></script>

<body>
    <nav class='navbar navbar-expand-lg bgc'>
        <a class='navbar-brand' href='#'><span>Ad</span>min</a>
        <button class='navbar-toggler' type='button' data-toggle='collapse' data-target='#navbarNav'
        aria-controls='navbarNav' aria-expanded='false' aria-label='Toggle navigation'>
            <span class='navbar-toggler-icon'></span>
        </button>  -->
        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION["admin"])) {
            $role="admin";
            echo " 
            
            <div class='collapse navbar-collapse' id='navbarNav'>
            <ul class='navbar-nav mr-auto'>
                <li class='nav-item'>
                    <a class='nav-link' href='..\admin\dashboard.php'><i class='fa-solid fa-house mr-1'></i>Home</a>
                </li>
                 <li class='nav-item'>
                    <a class='nav-link' href='..\admin\ad_admin.php'><i class='fa-solid fa-user-plus mr-1'></i>Add admin</a>
                </li>
            </ul>
            <ul class='navbar-nav ml-auto'>
               <li class='nav-item'>
    <a class='nav-link-1' href='#'  role='button'><i class='fa-solid fa-list-check mr-1'></i> Manage Account
                    </a>
                    <ul class='submenu'>
                    <li>
                    <a class='nav-link' href='..\admin\Employee.php'><i class='fa-solid fa-pen-to-square mr-1'></i> Manage Employee</a>
                </li>
                <li>
                    <a class='nav-link' href='..\admin\Employers.php'><i class='fa-solid fa-pen-to-square mr-1'></i> Manage Employers</a>
                </li>
                <li>
                    <a class='nav-link' href='..\admin\update_contact.php'><i class='fa-solid fa-pen-to-square mr-1'></i> Edit Contact</a>
                </li>
               <li>
                    <a class='nav-link' href='..\index\signout.php?role=$role'><i class='fa-solid fa-right-from-bracket mr-1'></i> Sign Out</a>
                </li>
                </li> </ul>
            </ul>  </div>
            </nav>";
        }

        ?>
        <?php
        if (!isset($_SESSION["admin"])) {
            echo "
            
            <div class='collapse navbar-collapse' id='navbarNav'>
            <ul class='navbar-nav mr-auto'>
                <li class='nav-item'>
                    <a class='nav-link' href='dashboard.php'>Home</a>
                </li> </ul>  </div>
            </nav>";
        }
        ?>

        <!-- <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link " href="login_com.php" role="button">
                   Login
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="sign_up_com.php">Company Login</a></li>
                        <li><a class="dropdown-item" href="signup.php">User Login</a></li>
                    </ul> 
                </li>
            </ul>  -->
            <script>
    document.querySelectorAll('.nav-link-1').forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault(); // Stop the link from navigating

        const submenu = this.nextElementSibling; // Get the submenu
        if (submenu) {
          //Purpose: Checks if the submenu exists.
          //Why?: Not all menu-link elements might have a corresponding submenu, so this prevents errors in cases where submenu is null. 
          if (submenu.style.display === 'block') {
            submenu.style.display = 'none';
         } else {
           submenu.style.display = 'block';
       }

           //submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        }
      });
    });
  </script>    