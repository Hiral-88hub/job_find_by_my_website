<html>
    <link rel="stylesheet" href="..\index\css\bootstrap.min.css">
    <link rel="stylesheet" href="..\index\navbar.css">
    <link rel="stylesheet" href="..\index\icon\css\all.min.css">
    <link rel="stylesheet" href="..\index\see_more.css">
    <script src="..\index\js\jquery-3.7.1.js"></script>
    <script src="..\index\js\popper.min.js"></script>
    <script src="..\index\js\bootstrap.min.js"></script>
    <link rel="stylesheet" href="..\index\footer1.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="..\index\img\title.png">

<body>
<nav class="navbar navbar-expand-lg navbar-light bgc">
    <a class="navbar-brand" href="#"><span>J</span>ob</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <?php
      include '..\index\connection.php';
     // if(!isset($_SESSION))
      if(session_status() === PHP_SESSION_NONE)
      {
     session_start();  
      }
      if(isset($_SESSION["company"])){
      echo '<ul class="navbar-nav mr-auto">
        <li class="nav-item ">
          <a class="nav-link" href="..\index\Employer_home.php"><i class="fas fa-home m-1"></i>Home</a>
        </li>';
      echo ' <li class="nav-item ">
          <a class="nav-link" href="..\Employers\job_list.php"><i class="fa fa-briefcase m-1"></i>View A Job</a>
        </li>';
        echo '<li class="nav-item">
        <a class="nav-link" href="..\index\Employer_home.php#ser"><i class="fas fa-headset m-1"></i>Services</a>
        
      </li>
      <li class="nav-item">
        <a class="nav-link" href="..\index\about_us.php"><i class="fas fa-building m-1"></i>About Us</a>
      </li>
    </ul>';
      }elseif(isset($_SESSION["user"]))
      {
        echo '<ul class="navbar-nav mr-auto">
        <li class="nav-item ">
          <a class="nav-link" href="..\index\home.php"><i class="fas fa-home m-1"></i>Home</a>
        </li>';
    
        echo '<li class="nav-item">
        <a class="nav-link" href="..\index\home.php#ser"><i class="fas fa-headset m-1"></i>Services</a>
        
      </li>
      <li class="nav-item">
        <a class="nav-link" href="..\index\about_us.php"><i class="fas fa-building m-1"></i>About Us</a>
      </li>
    </ul>';
      }
      else
      {
        echo '<ul class="navbar-nav mr-auto">
        <li class="nav-item ">
          <a class="nav-link" href="..\index\home.php"><i class="fas fa-home m-1"></i>Home</a>
        </li>';

        echo '<li class="nav-item">
        <a class="nav-link" href="..\index\home.php#ser"><i class="fas fa-headset m-1"></i>Services</a>
        
      </li>
      <li class="nav-item">
        <a class="nav-link" href="..\index\about_us.php"><i class="fas fa-building m-1"></i>About Us</a>
      </li>
    </ul>';
      }
        ?>
       
	  <?php
    //  if(session_status()===PHP_SESSION_NONE)
    //  {
         // session_start();  
    //  }
	 // echo $_SESSION["user"];
	  if(isset($_SESSION["company"]))
	  {   $role="company";
		  echo "<ul class='navbar-nav '>
   <li class='nav-item'>
    <a class='nav-link-1  ' href='#'  role='button'>
     <i class='fas fa-bars '></i>
    </a>
    <ul class='submenu bor1'>
            <li class='nav-item'>
    <a class='nav-link' href='..\Employers\login_com.php'  role='button'><i class='fa-solid fa-right-to-bracket m-1'></i>Organization Login</a>
   </li>
   <li class='nav-item'>
    <a class='nav-link' href='..\Employers\dashboard.php'  role='button'><i class='fa-solid fa-right-to-bracket m-1'></i>Dashboard</a>
   </li>
   <li class='nav-item'>
    <a class='nav-link' href='..\Employers\post_job.php'  role='button'><i class='fa-solid fa-briefcase m-1' ></i>Post A Job</a>
   </li>
    <li class='nav-item'>
       <a class='nav-link' href='..\Employers\contact_us_com.php'><i class='fas fa-map-marker-alt m-1'></i>Contact Us</a>
    </li>
    <li class='nav-item'>
       <a class='nav-link' href='..\index\signout.php?role=$role'><i class='fa-solid fa-right-from-bracket m-1'></i>signout</a>
     </li></ul>
         </li> </ul>";
	  }
	  elseif(isset($_SESSION["user"]))
	  {
      $role="user";
      $username=$_SESSION["user"];
      $query = "SELECT COUNT(*) AS count FROM user_apply WHERE UserName = ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("s", $username);
      $stmt->execute();
      $result = $stmt->get_result();
      $data = $result->fetch_assoc();
      $count = $data["count"];
      
      if ($count == 0) {
        $redirect="..\Employee\apply.php";
      }
      else{
        $redirect="..\Employee\Edit_profile.php";
      }
      echo " <div class='ml-auto d-flex align-items-center'><a href=$redirect><i class='fas fa-user-circle profile-icon'></i></a>"; 
		  echo " <ul class='navbar-nav ml-auto ' >
    <li class='nav-item '>
    <a class='nav-link-1' href='#'>
     <i class='fas fa-bars'></i>
    </a>
    <ul class='submenu'>
            <li class='nav-item'>
    <a class='nav-link' href='..\Employee\login.php'  role='button'><i class='fa-solid fa-right-to-bracket m-1'></i>Change Password</a>
   </li>
    <li class='nav-item'>
    <a class='nav-link' href='..\Employee\dashboard.php'  role='button'><i class='fa-solid fa-right-to-bracket m-1'></i>Dashboard</a>
   </li>
   <li class='nav-item'>
    <a class='nav-link' href='..\index\applied_job.php'  role='button'><i class='fa-solid fa-right-to-bracket m-1'></i>Applied Jobs</a>
   </li>
    <li class='nav-item'>
       <a class='nav-link' href='..\Employee\contact_us.php'><i class='fas fa-map-marker-alt m-1'></i>Contact Us</a>
    </li>
    <li class='nav-item'>
       <a class='nav-link' href='..\index\signout.php?role=$role'><i class='fa-solid fa-right-from-bracket m-1'></i>signout</a>
     </li></ul>
          </ul></li></div>";
  
       
  //    echo " <ul class='navbar-nav ml-auto'>

  // <li class='nav-item'>
  //   <a class='nav-link' href='..\Employee\login.php'  role='button'>User Login</a>
  //  </li>
  //  <li class='nav-item'>
  //   <a class='nav-link' href='..\Employee\apply.php'  role='button'> Apply</a>
  //  </li>
  //   <li class='nav-item'>
  //      <a class='nav-link' href='..\Employee\contact_us.php'>Contact Us</a>
  //   </li>
  //   <li class='nav-item'>
  //       <a class='nav-link' href='..\index\signout.php'>signout</a>
  //    </li></ul>";
	  }
	  else{
		  echo "<ul class='navbar-nav'>
  <li class='nav-item'>
    <a class='nav-link-1' href='#'  role='button'>
      <i class='fas fa-user-plus m-1'></i>Sign Up / <i class='fas fa-sign-in-alt m-1'></i>Sign In
    </a>
   <ul class='submenu1'>
            <li><a href='..\Employers\login_com.php' class='nav-link'><i class='fa-solid fa-right-to-bracket m-1'></i>Sigin As Employer</a></li>
            <li><a href='..\Employee\login.php' class='nav-link'><i class='fa-solid fa-right-to-bracket m-1'></i>Sigin As User</a></li>
          </ul></li>";
	  }
	  ?>
      
  
</ul>
    </div>
  </nav>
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

       
        

    
   

