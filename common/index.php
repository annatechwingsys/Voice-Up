<?php
include("top.php");
include("slider.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Homepage</title>
  <style>
    /* General Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Inter", sans-serif;
    }

    body {
      scroll-behavior: smooth;
      color: #fff;
    }

    /* Home Section */
    #home {
      height:100vh;
      background: url("../temp/img/voxwall3.jpeg") no-repeat center center/cover;
        background-position: center top;
      display: flex;
      align-items: center;
      padding-left: 8%;
    }

    .home-content {
      max-width: 500px;
    }

    .home-content h1 {
      font-size: 8rem;
      font-weight: 800;
      margin-bottom: 15px;
    }
          .home-content h2 {
      font-size: 1.5rem;
      font-weight: 400;
      opacity: 0.9;
              color: snow;
    }

    .home-content p {
      font-size: 1.25rem;
      font-weight: 400;
      opacity: 0.9;
    }

   /* ABOUT */
#about {
  min-height: 100vh;
  background: url("../temp/img/voxcon.png") no-repeat center center/cover;
  padding: 7rem 2rem 3rem;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

#about h2 {
  font-size: 2rem;
  margin-bottom: 1rem;
  color: #fff;
}

#about p {
  font-size: 1rem;
  color: #eee;
  max-width: 800px;
}

/* Feature Cards */
.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 2rem;
  margin-top: 2.5rem;
  width: 100%;
  max-width: 1000px;
}

.feature-card {
  backdrop-filter: blur(10px);
  background-color: rgba(255, 255, 255, 0.1);
  padding: 1.5rem;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.15);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
  transition: transform 0.3s ease, background-color 0.3s ease;
  color: #fff;
  text-align: center;
}

.feature-card:hover {
  transform: translateY(-6px);
  background-color: rgba(255, 255, 255, 0.2);
}

.feature-card img {
  height: 60px;
  margin-bottom: 1rem;
}

.feature-card h3 {
  font-size: 1rem;
  font-weight: 600;
  color: #f8fafc;
}

      /* CONTACT */
/* === Contact Section === */
#contact {
  display:flex;
  justify-content: center;
  align-items: center;
  padding: 80px 20px;
    
  background: url("../temp/img/bgvoxera1.jpg") no-repeat center center/cover;
  color: #262626;
}

/* Wrapper to center the form  */
.contact-form-wrapper {
  max-width: 600px;
  width: 100%;
}

/* Heading */
.form-heading {
  font-size: 32px;
  margin-bottom: 30px;
  font-weight: 600;
  text-align: left;
    color: white;
}

/* Form container */
.contact-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* Two inputs in a row */
.form-row {
  display: flex;
  gap: 20px;
}

.form-row input {
  flex: 1;
}

/* Inputs & textarea: clean underline style */
.contact-form input,
.contact-form textarea {
  border: none;
  border-bottom: 2px solid #fff;
  background: transparent;
  padding: 10px 5px;
  font-size: 16px;
  color: whitesmoke;
  outline: none;
}

.contact-form input::placeholder,
.contact-form textarea::placeholder {
  color: white;
  opacity: 0.7;
}

/* Button: rounded */
.contact-form button {
  align-self: flex-start;
  padding: 12px 30px;
  background-color: #3333;
  color: #fff;
  font-size: 16px;
  border: none;
  border-radius: 30px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.contact-form button:hover {
  background-color: #262626;
}

   

    /* Scroll Down Button */
    .scroll-down {
      position: absolute;
      bottom: 30px;
      left: 50px;
      font-size: 1rem;
      text-decoration: none;
      color: #fff;
      border: 2px solid #fff;
      padding: 10px 20px;
      border-radius: 30px;
      transition: 0.3s;
    }

    .scroll-down:hover {
      background: #fff;
      color: #000;
    }
      
      #home, #about, #contact {
  position: relative;
}
      footer {
  background-color: #1a1a1a; 
  padding: 20px;
  text-align: center;
}

  </style>
</head>
<body>

  <!-- Home Section -->
  <section id="home">
    <div class="home-content">
        <h2>Speak Up. Be Heard. Get Action, With</h2>
        <h1>VOXERA.</h1>
      <p>Connecting students and administration with trust</p>
    </div>
    <a href="#about" class="scroll-down">Scroll Down</a>
  </section>

  <!-- About Section -->
<section id="about">
    
  <h2>About Voxera</h2>
  <p>Voxera is a secure, student-centric complaint management platfrorm buit to empower voices, ensure accountability,and drive action. From anonymous reporting to private handling of sensitive issues, Voxera bridges the gap between studets and campus authorities with clarity, speed, and trust.</p>

  <div class="features-grid">
    <div class="feature-card">
      <img src="../temp/img/unknow.png" alt="Anonymous Icon">
      <h3>Submit Anonymous Complaints</h3>
    </div>
    <div class="feature-card">
      <img src="../temp/img/tracking.png" alt="Track Status Icon">
      <h3>Track Status of Complaints</h3>
    </div>
    <div class="feature-card">
      <img src="../temp/img/admin.png" alt="Panel Icon">
      <h3>Admin & Faculty Panels</h3>
    </div>
    <div class="feature-card">
      <img src="../temp/img/pin.png" alt="Attach Photo Icon">
      <h3>Attach Evidence Photos</h3>
    </div>
    <div class="feature-card">
      <img src="../temp/img/ui.png" alt="Responsive UI Icon">
      <h3>Simple, User-Friendly, Responsive UI</h3>
    </div>
      
    <div class="feature-card">
      <img src="../temp/img/impact1.png" alt="Responsive UI Icon">
      <h3>Faster Resolutions, Greater Impact</h3>
    </div>
    <div class="feature-card">
      <img src="../temp/img/privacy.png" alt="Responsive UI Icon">
      <h3>Private Handling of Sensitive Complaints</h3>
    </div>
    <div class="feature-card">
      <img src="../temp/img/fac.png" alt="Responsive UI Icon">
      <h3>Faculty Complaint Handling</h3>
    </div>
  </div>
    <a href="#contact" class="scroll-down">Scroll Down</a>
</section>
    <!-- Contact Section -->
<section id="contact">
  <div class="contact-form-wrapper">
    <h2 class="form-heading">Say Hello</h2>
    <form class="contact-form" action="https://script.google.com/macros/s/AKfycbzo_o60rANs9VItlKlRgW_kFH2AWX_3FnV1FJUlMV0RbB4L7A0cWcihMBfAuMdxNOaW/exec" method="POST" id="contactForm">
      <div class="form-row">
        <input type="text" name="first_name" placeholder="First name" required>
        <input type="text" name="full_name" placeholder="Full name" required>
      </div>
      <input type="email" name="email" placeholder="Email address" required>
      <input type="text" name="subject" placeholder="Subject of the message" required>
      <textarea name="message" rows="5" placeholder="Type your message here.." required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>
    <a href="#home" class="scroll-down">Scroll Up</a>
</section>

<!-- Footer -->
<footer>
  &copy; 2025 Voxera. All rights reserved.
</footer>
      

</body>
</html>
