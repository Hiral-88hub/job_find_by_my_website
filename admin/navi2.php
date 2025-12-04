<html>
<head>
<style>
      * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

a
{
    text-decoration: none;
}

li
{
    list-style: none;
}
h1{
    padding-left: 20px;
    color: white;
}
h3 {
    color:white;
}
body{
    font: bold;
    font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
	 background:white;
   
}
.btn {
    background: linear-gradient(to right, #EA8D8D,  #A890FE);
    color: white;
    margin-left: 85%;
    margin-top: 10px;
    padding: 5px 10px;
    border-radius: 10px;
    text-align: center;
}

.btn:hover {
    background:blue;
    box-shadow: 0 5px 5px 0 rgba(23, 11, 199, 0.884);
    transition: .5s linear;
}



    .side-menu {
    position:fixed;
    width:200px;
    min-height: 100%;
    display: flex;
    flex-direction: column;
	background: linear-gradient(to right,rgb(154,56,54),rgb(93,34,33));
		/* <!--background: linear-gradient(to right,rgb(217,149,148),rgb(217,149,148));--> */
    box-shadow: 0 5px 5px 0 rgba(49, 35, 35, 0.884);
    z-index: 1;
}
.side-menu ul {
    padding-top:30px;


}
.side-menu li {
    font-size: 20px;
    color: rgb(232,210,208);
    padding: 17px 17px;
    display: flex;
    align-items: center;
}

.side-menu li:hover {
	 background: linear-gradient(to right,rgb(189,78,75),rgb(189,78,75),rgb(93,34,33));
    color: white;
    transition: .3s;
}

.side-menu .brand img{
    padding-left: 40px;
    height: 100px;
	border-radius:50px;

}
 ion-icon {
    font-size: 64px;
    color: white;
  }
   
                 
</style>

       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
   
</head>
<body>
    <div class="side-menu">
        <div class="brand">
            <img src="img/icon3.jpg">
        </div>
        <ul>
           <a href="deshbord1.php"><li><i class="bi bi-grid"></i>&nbsp;&nbsp;Dashboard</li></a>

           <a href="product1.php"><li><i class="bi bi-dropbox"></i></i>&nbsp;&nbsp;Product Enter</li></a>

           <a href="p_detail1.php"><li><i class="bi bi-cart-dash"></i>&nbsp;&nbsp;Manage Product</li></a>

           <a href="contactus2.php"><li><i class="bi bi-people"></i>&nbsp;&nbsp;Manage contact</li></a>

            <a href="catagory1.php"><li><i class="bi bi-bag-plus"></i></i>&nbsp;&nbsp;Add Category</li></a>

           <a href="customer1.php"><li><i class="bi bi-person-gear"></i>&nbsp;&nbsp;Customer</li></a>

          <!-- <a href="aboutus1.php"><li><i class="bi bi-layers"></i>&nbsp;&nbsp;About Us</li></a>-->

           <a href="order1.php"><li><i class="bi bi-handbag-fill"></i>&nbsp;&nbsp;User_order</li></a>

           

        </ul>
    </div>
