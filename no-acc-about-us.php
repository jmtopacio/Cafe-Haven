<?php

include('no-acc-header.php');

$conn = mysqli_connect("localhost", "root", "", "finalproject");
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="coffee.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />


</head>

<style> 

  body {
    margin: 0;
    font-family: Arial, sans-serif;
    height: 1500px;

  }

  .contact-container {
    width: 1200px;
    margin: 50px auto;
    gap: 50;
    padding: 20px;
    text-align: center;
    font-family: Arial, sans-serif;

}

.color_div{
  background-color:rgb(227, 221, 192);
  width: 100%;
  margin-top: -100px;
  padding-top: 60px;
}

.contact-container h2 {
    color: #6f4e37;
    margin-bottom: 10px;
    font-size: 40px;
}

.contact-container p {
    color: #6f4e37;
    margin-bottom: 20px;
}

.contact-content {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}

.contact-form {
    flex: 1;
    max-width: 48%;
}

.contact-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #6f4e37;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

.contact-form .submit-btn {
    background-color: #6f4e37;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.contact-form .submit-btn:hover {
    background-color: #5c3c2c;
}

.map-container {
    flex: 1;
    max-width: 48%;
    border-radius: 10px;
    overflow: hidden;
}
    #contact-info {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        justify-content: center;
        margin: 50px auto;
        width: 1200px;
    }

    .contact-card {
        border-radius: 10px;
        padding: 20px;

        text-align: center;
        flex: 1 1 250px;
        max-width: 300px;
    }

    .contact-card i {
        font-size:34px;
        color: #6f4e37;
    }

    .contact-card h3 {
        color: #6f4e37;
        font-size: 20pt;
        margin-bottom: 10px;
    }

    .contact-card p {
        color: #5c3c2c;
        margin-bottom: 10px;
    }

    .contact-card a {
        color: #6f4e37;
        text-decoration: none;
    }

    .social-icons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 10px;
    }

    .social-icons a {
        transition: transform 0.3s ease;
    }

    .social-icons img {
        width: 30px;
        height: 30px;
    }

    .social-icons a:hover img {
        transform: scale(1.1);
    }
    .about_us {
        padding: 50px 20px;
        text-align: center;
        font-family: Arial, sans-serif;
        
    }

    .about_us h2 {
        margin-top:60px;
        font-size: 56px;
        color: black;
        margin-bottom: 20px;
        text-transform:uppercase;
        font-family:impact;
        letter-spacing:5px;
        font-weight:300;
    }

    .about_us p {
        font-size: 18px;
        color: black;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .about_us img {
      width: 1000px;
        border-radius: 10px;
        margin-top: 20px;
    }

    .about_us .mission {
        font-style: italic;
        color: #6f4e37;
        margin-top: 20px;
    }

    .about_us .values {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 40px;
    }

    .about_us .value-card {
        background-color:orange;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        max-width: 300px;
        text-align: center;
    }

    .about_us .value-card h3 {
        color: black;
        text-transform:uppercase;
        font-family:impact;
        font-weight:300;
        font-size:40px;
        margin-bottom: 10px;
        margin-top:5px;
    }

    .about_us .value-card p {
        color: black;
        
    }

    .footer {
            background-color: black;
            color: white;
            padding: 20px 20px 10px 20px;

        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section {
            width: 22%;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-size: 28px;
            font-family:verdana;
            text-transform:uppercase;
            letter-spacing:2px;
            margin-bottom: 25px;
            color: white;

        }

        .footer-section p {
          color:white;
            font-size: 19px;
            line-height: 1;
        }

        .footer-section .follow-quote {
            font-style: normal;
            color: white;
        }

        .social-icons {
          position:relative;
          left:-10px;
            display: flex;
            gap: 20px;
        }

        .social-icon {
            font-size: 32px;
            color: white;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .social-icon:hover {
            transform: scale(1.1);
            opacity: 0.8;
            color: orange;
        }

        .follow-us{
          position:relative;
          left:20px;
        }
        .palowus {
          position:relative;
          left:30px;
        }
        .opening{
          width: 400px;
        }

        .newsletter input {
            padding: 12px;
            width: 90%;
            margin-bottom: 15px;
            font-size: 14pt;
            border: none;
            border-radius: 30px;
            background-color: #f4e8c1;
            color: #6f4e37;
        }

        .newsletter button {
            padding: 10px 25px;
            background-color: #fab175;
            border: none;
            font-size: 15pt;
            border-radius: 30px;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .newsletter button:hover {
            background-color: #e76f51;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #ffffff50;
            font-size: 14px;
            color: #f4e8c1;
        }
</style>


<body>
  <div class="container">
 
<div class="about_us">
    <h2>About Cafe Haven</h2>
    <p>Welcome to Cafe Haven, where every dish and drink is crafted with passion, care, and love. As a local cafe, we are dedicated to delivering the ultimate dining and coffee experience in town. Whether you're craving a warm cup of freshly brewed coffee, a refreshing iced beverage, or a delightful pastry to pair with your order, we've got it all for you.</p>
    <img src="Images/a.png" alt="Coffee Project interior" width="700px" height="500px">


    <div class="values">
        <div class="value-card">
        <h3>Excellence</h3>
        <p>At Cafe Haven, we focus on excellence, ensuring every cup is crafted with the finest ingredients and utmost care.</p>

        </div>
        <div class="value-card">
        <h3>Connection</h3>
<p>At Cafe Haven, we foster meaningful connections by bringing people together over their shared love for coffee.</p>

        </div>
        <div class="value-card">
        <h3>Dedication</h3>
<p>Our team is dedicated to crafting exceptional coffee and sharing that dedication with every guest who visits Cafe Haven.</p>

        </div>
    </div>
</div>

<style>
    .gallery {
        padding: 50px 20px;
        background-color: #f4f4f9;
        text-align: center;
    }

    .gallery h2 {
        font-size: 40px;
        color: #6f4e37;
        margin-bottom: 40px;
        font-family: 'Arial', sans-serif;
        font-weight: bold;
    }

    .gallery .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        justify-items: center;
        align-items: center;
        margin-top: 20px;
    }

    .gallery .gallery-item {
        position: relative;
        width: 100%;
        max-width: 350px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .gallery .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery .gallery-item:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .gallery .gallery-item:hover img {
        transform: scale(1.1);
    }

    .gallery .gallery-item .item-description {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.6);
        color: white;
        padding: 15px;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gallery .gallery-item:hover .item-description {
        opacity: 1;
    }
</style>

<div class="gallery" style="display: none;">
    <h2>Our Gallery</h2>
    <div class="gallery-grid">
        <div class="gallery-item">
            <img src="cafe/kopi1.jpg" alt="Coffee Image 1">
            <div class="item-description">Freshly Brewed Coffee</div>
        </div>
        <div class="gallery-item">
            <img src="coffee2.jpg" alt="Coffee Image 2">
            <div class="item-description">Signature Latte</div>
        </div>
        <div class="gallery-item">
            <img src="coffee3.jpg" alt="Coffee Image 3">
            <div class="item-description">Delicious Pastries</div>
        </div>
        <div class="gallery-item">
            <img src="coffee4.jpg" alt="Coffee Image 4">
            <div class="item-description">Cozy Ambience</div>
        </div>
    </div>
</div>

  



      
     





    </div>

</body>
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section opening-hours">
      <h3 class = 'opening'>Opening Hours</h3>
      <p class="follow-quote">
      "Savor every moment at Cafe Haven, where our doors are always open to welcome pasta and coffee lovers!"
      </p>
      <p><br />Mon - Fri: 8 AM - 11 PM<br />Sat - Sun: 12 PM - 10 PM</p>
    </div>
    <div class="footer-section follow-us">
      <h3 class = 'palowus'>Follow Us</h3>
      <p class="follow-quote">
      "Stay connected and keep the Cafe Haven passion alive!"
      </p>
      <div class="social-icons">
        <a href="#" aria-label="Facebook" class="social-icon fb">
          <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" aria-label="Instagram" class="social-icon ig">
          <i class="fab fa-instagram"></i>
        </a>
        <a href="#" aria-label="Twitter" class="social-icon tw">
          <i class="fab fa-twitter"></i>
        </a>
      </div>

    </div>
    <div class="footer-section contact-us">
      <h3>Contact Us</h3>
      <p>Cafehaven@email.com</p>
      <p>Phone: +63 9505825256</p>
      <p>Address: 0952 Banga 2nd Plaridel Bulacan</p>
    </div>
   
  </div>
  <div class="footer-bottom">
    <p>&copy; 2024Cafe Haven | All rights reserved</p>
  </div>
</footer>


</html>