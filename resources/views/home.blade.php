<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <title>My Agency</title>
     <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
@if(session('success'))
<div id="toast">
    {{ session('success') }}
</div>
@endif
<!-- Navbar -->
<nav class="navbar">
    <div class="logo">MyAgency</div>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-text">
        <h1>We Build Modern Websites</h1>
        <p>Grow your business with us</p>
        <a href="#contact" class="btn">Get Started</a>
    </div>

    <div class="hero-img">
        <img src="{{ asset('images/hero.png') }}" alt="image">
    </div>
</section>

<!-- About -->
<section id="about" class="section">
    <h2>About Us</h2>
    <p>We create fast and beautiful websites.</p>
</section>

<!-- Services -->
<section id="services" class="section">
    <h2>Our Services</h2>
    <div class="cards">
        <div class="card">Web Design</div>
        <div class="card">Development</div>
        <div class="card">SEO</div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="section">
    <h2>Contact Us</h2>
<form method="POST" action="/contact">
    @csrf
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" placeholder="Message"></textarea>
    <button type="submit">>Send</button>
</form>
</section>

</body>
</html>