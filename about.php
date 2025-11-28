<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Mavuno Farm</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    .hero {
      background: url('images/irrigation.webp') no-repeat center center/cover;
      height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
      z-index: 2;
      position: relative;
    }

    .section {
      padding: 60px 20px;
    }

    .about-text {
      font-size: 1.1rem;
      line-height: 1.8;
      color: #555;
    }

    .highlight {
      color: #28a745;
      font-weight: bold;
    }

    .team-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .team-card:hover {
      transform: translateY(-5px);
    }

    .team-card img {
      border-radius: 12px 12px 0 0;
    }

    footer {
      background: #2c3e50;
      color: #ddd;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }
    footer a {
      color: #28a745;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <!-- Hero Section -->
  <div class="hero">
    <h1>About Mavuno Farm</h1>
  </div>

  <!-- About Us Content -->
  <section class="section container">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="images/tomatoes.webp" alt="Mavuno Farm Produce" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <h2 class="mb-3">Who We Are</h2>
        <p class="about-text">
          At <span class="highlight">Mavuno Farm</span>, we are committed to delivering <strong>fresh, organic, and healthy produce</strong> straight from our farm to your table.  
          Our mission is to empower local farmers, promote sustainable farming practices, and ensure every household has access to quality food.  
        </p>
        <p class="about-text">
          From vibrant vegetables to organic fruits, Mavuno Farm connects communities with nutritious food while supporting eco-friendly agriculture.  
        </p>
      </div>
    </div>
  </section>

  <!-- Our Vision & Mission -->
  <section class="section bg-light text-center">
    <div class="container">
      <h2 class="mb-4">Our Vision & Mission</h2>
      <div class="row">
        <div class="col-md-6">
          <h4>Vision</h4>
          <p class="about-text">To become the leading provider of organic farm produce in Kenya, inspiring healthier lifestyles for all.</p>
        </div>
        <div class="col-md-6">
          <h4> Mission</h4>
          <p class="about-text">To bridge the gap between farmers and consumers by offering fresh, sustainable, and affordable farm products.</p>
        </div>
      </div>
    </div>
  </section>


  

  <!-- Footer -->
  <footer>
    <p>© <?= date("Y") ?> Mavuno Farm. All Rights Reserved. | <a href="index.php">Home</a></p>
  </footer>

</body>
</html>