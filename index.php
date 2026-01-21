<!DOCTYPE html> 
<html> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <head> 
        <title></title> 
        <link rel="stylesheet" href="CSS/index.css"> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
    </head> 
    <body> 
        <nav> 
            <input type="checkbox" id="check" class="checkbtn">
             <label for="check" class="checkbtn"> <i class="fas fa-bars" id="btn"></i>
             </label> <label class="Company_name">NextB2B</label>
              <ul> 
                <li>
                    <a href="">Home</a>
                </li>
                     <li><a href="views/product.php">Products</a></li>
                      <li><a href="">Services</a></li> 
                      <li><a href="">Contact</a></li>
                       <li><a href="views/Register.php">Register</a></li>
                        <li><a href="views/login.php">Login</a></li> 
                    </ul>
                 </nav>
      <div>  
            <img class="home_cover" src="./Resources/home.png" alt="Home Image">
        </div>
<br>
           <h1>Suggested For You</h1>

<div class="home_products"  id="productContainer">
    <script>

        function loadProducts()
{
    let xhr = new XMLHttpRequest();
    let container = document.getElementById("productContainer");

    xhr.open("GET", "controllers/getProductAjax.php", true);
    xhr.onreadystatechange = function ()
    {
        if (xhr.readyState === 4 && xhr.status === 200)
        {
            container.innerHTML = xhr.responseText;
        }
    };

    xhr.send();
}


loadProducts();


setInterval(loadProducts, 3000);

    </script>
</div>
<div class="footer"> 
<div class="footer_title">
     <h3>NextB2B</h3> 
    </div> 
    <div class="footer_content"> 
        <div> <h4>Services</h4> 
        <p> <a href="">Sourcing</a></p> 
        <p> <a href="">Shipping</a></p> 
        <p> <a href="">Home Delivery</a></p> 
    </div> 
    <div> 
        <h4>Social Links</h4>
         <p> <a href="">Facebook</a></p> 
         <p> <a href="">Instagram</a></p>
          <p> <a href="">Twitter</a></p> 
        </div>
         <div> <h4>Services</h4> 
         <p><a href="">Quick Links </a></p>
          <p> <a href="">Home</a></p> 
          <p> <a href="">Products</a></p>
           <p> <a href="authentication/Register.php">Register</a></p> 
           <p> <a href="">Contact</a></p> 
        </div> 
        <div> 
            <h4>Location</h4>
             <p> C block , Bashundhara R/A , Dhaka, Bangladesh</p> 
             <p> Email:nextb2b@gmail.com</p> 
             <p> Phone: 01540079243</p>
             </div> 
    </div>
            <footer><hr> <h3>All copyright deserve @NextB2B 2026</h3> </footer>



</body>
</html>
