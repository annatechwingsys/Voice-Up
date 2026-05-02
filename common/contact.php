<?php
include("top.php");
?>
<html>
<head>
    <style>
    #contact {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 80px 20px;
  background: url("images/formbg1.png") no-repeat center center/cover;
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
  border-bottom: 2px solid #262626;
  background: transparent;
  padding: 10px 5px;
  font-size: 16px;
  color: #262626;
  outline: none;
}

.contact-form input::placeholder,
.contact-form textarea::placeholder {
  color: #262626;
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

    
    </style>
    </head>
    <body>
    <section id="contact">
  <div class="contact-form-wrapper">
    <h2 class="form-heading">Say Hello</h2>
    <form class="contact-form" action="https://script.google.com/macros/s/AKfycbxi_hYx0fJsCSrOFwfodqTUFh_AgfBl_J1nSOWm4ju2zMns3ZEhUAHKOEecGDN1qSj0qw/exec" method="POST" id="contactForm">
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
</section>
    </body>
</html>