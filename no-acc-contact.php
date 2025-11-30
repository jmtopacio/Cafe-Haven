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
    height: 1250px;

  }

  .contact-container {
    width: 1200px;
    margin: 50px auto;
    text-align: center;
    font-family: Arial, sans-serif;
}

.color_div{
  background-color:#f5f5f5;
  width: 100%;
  padding-top: 60px;
}

.contact-container h2 {
    color: black;
    font-family:impact;
    font-weight:300;
    font-size: 50px;
    letter-spacing:5px;
    text-transform:uppercase;
    margin-bottom: 10px;
}

.contact-container p {
    color: black;
    margin-bottom: 40px;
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
    color: black;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    border:1.5px solid black;
}

.contact-form .submit-btn {
    background-color: orange;
    color: black;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.contact-form .submit-btn:hover {
  background-color: #ffca00;
}

.map-container {
    flex: 1;
    max-width: 48%;
    border-radius: 10px;
    overflow: hidden;
}
iframe{
  border-radius:10px;
}

    #contact-info {
      background-color:orange;
        display: flex;
        flex-wrap: wrap;
        gap: 45px;
        justify-content: center;
        margin: 50px auto;
        width: 1300px;
    }

    .contact-card {
      margin-top:-20px;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        flex: 1 1 250px;
        max-width: 300px;
        margin-bottom:30px;
    }

    .contact-card i {
        font-size:34px;
        color: black;
    }

    .contact-card h3 {
        color: black;
        font-size: 20pt;
        margin-bottom: 10px;
        font-family:impact;
        font-weight:300;
        font-size:35px;
        text-transform:uppercase;
        letter-spacing:2px;
    }

    .contact-card p {
        color: black;
        margin-bottom: 10px;
    }

    .contact-card a {
        color: black;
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

    .footer {
            background-color: black;
            color: white;
            padding: 20px 20px 10px 20px;
            margin-top:-50px;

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
            background-color: white;
            color: #6f4e37;
        }

        .footer-bottom {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #ffffff50;
            font-size: 14px;
            color: white;
        }
        #cuntact {
          position:relative;
          left:-35px;
        }
        #adres {
          position:relative;
          left:-60px;
        }
        #upening {
          position:relative;
          left:-80px;
        }
</style>


<body>
  <div class="container">
  <div class="color_div">
  <div class="contact-container">
    <h2>Get in Touch</h2>
    <p>We'd love to hear from you! Send us a message and we'll get back to you as soon as possible.</p>
    
    <div class="contact-content">
        <form action="contact_handler.php" method="POST" class="contact-form">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" placeholder="Your Name" required />

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Your Email" required />

            <label for="message">Message:</label>
            <textarea id="message" name="message" placeholder="Your Message" rows="5" required></textarea>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>

        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26711.264374126185!2d120.85337731484657!3d14.87779855834738!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x339654a0349af541%3A0xdf4573c7816b95ba!2sBanga%20II%2C%20Plaridel%2C%20Bulacan!5e1!3m2!1sen!2sph!4v1736141520354!5m2!1sen!2sph" width="550" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>
</div>

<div id="contact-info">
    

    <div class="contact-card">
        <i data-lucide="users"></i>
        <h3>Follow Us</h3>
        <p>Stay connected and keep the coffee passion alive!</p>
        <div class="social-icons" id = 'sosyals'>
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

    <div class="contact-card" id = 'cuntact'>
        <i data-lucide="mail"></i>
        <h3>Contact Us</h3>
        <p>Email: Cafehaven@email.com</p>
        <p>Phone: +63 9505825256</p>
    </div>

    <div class="contact-card" id = 'adres'>
        <i data-lucide="map-pin"></i>
        <h3>Address</h3>
        <p>0952 Banga 2nd Plaridel Bulacan</p>
    </div>

    <div class="contact-card" id = 'upening'>
        <i data-lucide="clock"></i>
        <h3 id = 'openars'>Opening Hours</h3>
        <p>Mon - Fri: 8 AM - 11 PM<br>Sat - Sun: 12 AM - 10 PM</p>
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