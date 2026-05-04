<!DOCTYPE html>
<html>
<head>
  <title>My Agency</title>

  <link rel="stylesheet" href="style.css">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <!-- Animation -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav>
  <h2>MyAgency</h2>
  <ul>
    <li><a href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#services">Services</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<!-- Hero -->
<section class="hero" id="home" data-aos="fade-up">
  <div class="hero-content">

    <div class="text">
      <h1>We Build High Converting Websites</h1>
      <p>Grow your business with modern design & development</p>
      <button onclick="scrollToContact()">Get Started</button>
    </div>

    <div class="image">
      <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="hero">
    </div>

  </div>
</section>

<!-- About -->
<section class="about" id="about" data-aos="fade-right">
  <h2>About Us</h2>
  <p>We create beautiful, fast and user-friendly websites that help your business grow online.</p>
</section>

<!-- Services -->
<section class="services" id="services" data-aos="fade-up">
  <h2>Our Services</h2>

  <div class="service-box" data-aos="zoom-in">
    <i class="fas fa-laptop-code"></i>
    <h3>Web Design</h3>
    <p>Modern and responsive UI design</p>
  </div>

  <div class="service-box" data-aos="zoom-in">
    <i class="fas fa-code"></i>
    <h3>Development</h3>
    <p>Clean and scalable code solutions</p>
  </div>

  <div class="service-box" data-aos="zoom-in">
    <i class="fas fa-chart-line"></i>
    <h3>SEO</h3>
    <p>Improve your Google ranking</p>
  </div>
</section>

<!-- Contact -->
<section class="contact" id="contact">
  <h2>Contact Us</h2>

  <form id="contactForm">
    <input type="text" id="name" placeholder="Your Name" required><br><br>
    <input type="email" id="email" placeholder="Email" required><br><br>
    <button type="submit">Submit</button>
  </form>

</section>

<!-- Footer -->
<footer>
  <p>© 2026 MyAgency. All rights reserved.</p>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>

  document.getElementById("contactForm").addEventListener("submit", function(e){
  e.preventDefault(); // page reload stop karega

  let name = document.getElementById("name").value;
  let email = document.getElementById("email").value;

  if(name === "" || email === ""){
    alert("Please fill all fields");
  } else {
    alert("Thank you " + name + "! We will contact you soon.");
  }
});

  AOS.init({
    duration: 1000,
    once: true
  });
  function scrollToContact() {
  document.getElementById("contact").scrollIntoView({
    behavior: "smooth"
  });
}
</script>

</body>
</html>