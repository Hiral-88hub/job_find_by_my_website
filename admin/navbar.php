<!DOCTYPE html>
<html lang="en">
<head>

<link rel="stylesheet" href="..\index\css\bootstrap.min.css">
<script src="..\index\js\jquery-3.7.1.js"></script>
    <script src="..\index\js\popper.min.js"></script>
    <script src="..\index\js\bootstrap.min.js"></script>
    <link rel="stylesheet" href="..\index\icon\css\all.min.css">
    
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Panel</title>
  <!-- Bootstrap CSS -->
  <style>
   /* .body{
    height:120vh;
   }
   .container{
    height:100vh;
   }
   */
    /* Wrapper for full-height sidebar and content */
    .wrapper {
      display: flex;
    /* height:100vh; */
      width: 100%;
      /* height:120vh; */
    }
    /* Sidebar styles */
    #sidebar {
      min-width: 250px;
      max-width: 250px;
      background:rgb(0, 0, 0);
      color: #fff;
      transition: all 0.3s;
      display: flex;
      flex-direction: column;
    }
    #sidebar .sidebar-header {
      padding: 20px;
      background:rgb(13, 19, 50);
      text-align: center;
    }
    #sidebar ul.components {
      padding: 0;
      margin: 0;
      list-style: none;
      flex-grow: 1;
    }
    #sidebar ul li {
     /* Increased height */
     color: #fff;
    }
    #sidebar ul li a {
        color: #fff;
      display: block;
     padding: 25px 30px;
      text-decoration: none;
    }
    #sidebar ul li a:hover {
      background:rgb(2, 6, 38);
    }   
    #sidebar ul li.active > a, a[aria-expanded="true"] {
      background:rgb(1, 2, 30);
    }
    /* For sub-menu items */
    #sidebar ul li ul li {
      padding: 10px 20px;
    }
    /* Content area styles */
    #content {
      width: 100%;
      padding: 20px;
    }
    /* Toggle button styles */
    #sidebarCollapse {
      background: #343a40;
      border: none;
      color: #fff;
      padding: 10px;
    }
    @media (max-width: 768px) {
      #sidebar {
        margin-left: -250px;
      }
      #sidebar.active {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
      <div class="sidebar-header">
        <h3>Admin Panel</h3>
      </div>
      <ul class="components">
        <li class="active">
          <a href="../admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        <li>
          <a href="../admin/login_admin.php"><i class="fas fa-tachometer-alt"></i>Login</a>
        </li>
        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION["admin"])) {
            $role="admin";
            echo " 
            
        <li>
          <a href='#userSubmenu' data-toggle='collapse' aria-expanded='false'>
            <i class='fas fa-users'></i> Manage Users
          </a>
          <ul class='collapse list-unstyled' id='userSubmenu'>
           
              <a href='../admin/Employee.php'>View Users</a>
       
         
              <a href='../admin/employers.php'>view Employer</a>
         
          </ul>
          <li>
          <a href='#jobSubmenu' data-toggle='collapse' aria-expanded='false'>
            <i class='fas fa-users'></i> Manage Jobs
          </a>
           <ul class='collapse list-unstyled' id='jobSubmenu'>
           
              <a href='../admin/joblist.php'>Posted Jobs</a>
            
           
              <a href='../admin/dept_admin.php'>Department</a>
           
          </ul>
        
      
        <li>
          <a href='../admin/update_contact.php'><i class='fas fa-cogs'></i>Edit Contact Us</a>
        </li>
        <li>
          <a href='../index/signout.php?role=admin'><i class='fas fa-sign-out-alt'></i> Logout</a>
        </li>
        ";
        }?>
      </ul>
    </nav>

 
  <!-- jQuery and Bootstrap JS -->
  <script>
    $(document).ready(function () {
      $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
      });
    });
  </script>

