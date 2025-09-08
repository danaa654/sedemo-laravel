<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>VibeStay Hotel</title>
  <meta name="description" content="VibeStay Hotel in Cebu – Where Comfort Meets Energy. Book your stay in our modern rooms and suites.">
  <meta name="keywords" content="hotel, Cebu, rooms, suites, hospitality, booking, VibeStay">

  <!-- Favicons -->
  <link href="../../../landing-page/assets/img/favicon.png" rel="icon">
  <link href="../../../landing-page/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../../landing-page/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../../landing-page/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../../landing-page/assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header fixed-top">
    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center" style ="margin-top:30px">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:VibeStay@gmail.com">VibeStay@gmail.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+63 906 0603 025</span></i>
        </div>
        
      </div>
    </div>
    <div class="branding d-flex align-items-center">
      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
          <h1 class="sitename">VibeStay</h1>
        </a>
        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#amenities">Amenities</a></li>
            <li><a href="#rooms">Rooms</a></li>
            <li><a href="#events">Events</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#team">Team</a></li>
            <li><a href="#contact">Contact</a></li>
            <li>
              <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit()">
                Logout
              </a>
              <form id="logout-form" method="POST" action="{{  route('logout') }}">
                  @csrf
              </form>
            </li>

          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
        <a class="btn-book-a-room d-none d-xl-block" href="#book-a-room">Book a Room</a>
      </div>
    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <img src="../../../landing-page/assets/img/hero-bg.jpg" alt="" data-aos="fade-in">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 d-flex flex-column align-items-center align-items-lg-start">
            <h2 data-aos="fade-up" data-aos-delay="100">Welcome to <span>VibeStay Hotel</span></h2>
            <h4 data-aos="fade-up" data-aos-delay="200">Where Comfort Meets Energy</h4>
            <h6 data-aos="fade-up" data-aos-delay="200">At VibeStay, we redefine what it means to relax, recharge, and connect. Whether you're a traveler on-the-go, a digital nomad, or a weekend explorer, VibeStay is your stylish home base in the heart of Cebu.</h6>
            <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
              <a href="#rooms" class="cta-btn">Our Rooms</a>
              <a href="#book-a-room" class="cta-btn">Book a Room</a>
            </div>
          </div>
          <div class="col-lg-4 d-flex align-items-center justify-content-center mt-5 mt-lg-0">
            <a href="https://youtu.be/H1CIBqDeWQ0?si=Ja291cTNZu3ho-eF" class="glightbox pulsating-play-btn"></a>
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-6 order-1 order-lg-2">
            <!-- Clean Slideshow: Only 3-4 clean images, no clutter -->
            <div id="aboutCarousel" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner rounded-4 shadow">
                <div class="carousel-item active">
                  <img src="../../../landing-page/assets/img/about1.jpg" class="d-block w-100 about-img" alt="Lobby">
                </div>
                <div class="carousel-item">
                  <img src="../../../landing-page/assets/img/about2.jpg" class="d-block w-100 about-img" alt="Modern Room">
                </div>
                <div class="carousel-item">
                  <img src="../../../landing-page/assets/img/about3.jpg" class="d-block w-100 about-img" alt="Cafe Lounge">
                </div>
                <div class="carousel-item">
                  <img src="../../../landing-page/assets/img/about4.jpg" class="d-block w-100 about-img" alt="City View">
                </div>
                <div class="carousel-item">
                  <img src="../../../landing-page/assets/img/about5.jpg" class="d-block w-100 about-img" alt="Rooftop Pool">
                </div>
                <div class="carousel-item">
                  <img src="../../../landing-page/assets/img/about6.jpg" class="d-block w-100 about-img" alt="Fine Dining Experience">
                </div>
                <div class="carousel-item">
                  <img src="../../../landing-page/assets/img/about7.jpg" class="d-block w-100 about-img" alt="Spa & Wellness Area">
                </div>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#aboutCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#aboutCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>
          <div class="col-lg-6 order-2 order-lg-1 content">
  <h3 class="mb-3" style="font-weight:bold; color:#e0d424;">Discover Effortless Elegance in Every Stay</h3>
  <h5 class="mb-4" style="color:#eff3f7;">About VibeStay Hotel</h5>
  <h6 class="fst-italic" style="font-size:1.1rem;">
    Experience a seamless blend of luxury and comfort at VibeStay Hotel, nestled in the vibrant heart of Cebu City. From the moment you enter our elegant lobby, you’ll sense an atmosphere designed for relaxation and sophistication.
  </h6>
  <ul class="mb-4" style="list-style:none; padding-left:0;">
    <li class="mb-2"><i class="bi bi-check2-all me-2" style="color:#0e5a2b;"></i><strong>Modern, Thoughtful Design</strong></li>
    <li class="mb-2"><i class="bi bi-check2-all me-2" style="color:#0e5a2b;"></i><strong>Tech-Friendly Spaces</strong></li>
    <li class="mb-2"><i class="bi bi-check2-all me-2" style="color:#0e5a2b;"></i><strong>Vibrant Community Atmosphere</strong></li>
  </ul>
  <h6 class="fst-italic" style="font-size:1.1rem;">
    Unwind in our contemporary rooms, sip your favorite coffee in our cozy café lounge, or take in panoramic city views from our rooftop pool. Treat yourself to exquisite dining, rejuvenate with a tranquil spa session, and discover moments crafted for your delight at every turn.
  </h6>
  <blockquote class="blockquote mt-4" style="border-left:4px solid #0d6efd; padding-left:1rem; color:#555;">
    <h6>VibeStay is more than a hotel — it’s your peaceful escape, your inspiring retreat, and your home away from home.</h6>
  </blockquote>
</div>
      </div>
    </section><!-- /About Section -->

    <!-- Amenities Section (Why Us) -->
    <section id="amenities" class="why-us section">
  <div class="container section-title" data-aos="fade-up">
    <h2>AMENITIES</h2>
    <p>Why Choose VibeStay?</p>
  </div>
  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card-item">
          <div class="card-content">
            <span>01</span>
            <h4><a href="#" class="stretched-link">Tech-Enabled Convenience</a></h4>
            <p>Enjoy smart check-in, lightning-fast Wi-Fi, and work-friendly spaces that make it easy to blend work and leisure.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card-item">
          <div class="card-content">
            <span>02</span>
            <h4><a href="#" class="stretched-link">Relaxed Social Spaces</a></h4>
            <p>Kick back in our stylish lounge or grab a coffee at the Vibe Café — the perfect spots to recharge or connect with fellow travelers.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card-item">
          <div class="card-content">
            <span>03</span>
            <h4><a href="#" class="stretched-link">Clean, Safe, & Sustainable</a></h4>
            <p>We care about your well-being and the planet, with eco-friendly practices and the highest standards of cleanliness and safety.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section><!-- /Amenities Section -->

    <!-- Rooms Section with Filter Tabs and Two-Column Responsive Layout -->
<section id="rooms" class="section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Rooms & Suites</h2>
    <p>Explore Our Comfortable Stays</p>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <!-- Room Filters -->
    <ul class="room-filters" id="roomFilters">
      <li class="active" data-filter="all">All</li>
      <li data-filter="standard">Standard Room</li>
      <li data-filter="deluxe">Deluxe Room</li>
      <li data-filter="suite">Suite</li>
    </ul>
    <!-- 2-Column Room Cards Grid -->
    <div class="rooms-grid" id="roomsGrid">
      <!-- Standard Rooms -->
      <div class="rooms-col room-card" data-type="standard">
        <div class="room-item" data-room="Standard Room A">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/standard-room1.jpg" class="room-img clickable-img" alt="Standard Room A" data-room="Standard Room A">
            <span class="room-status-badge" id="status-Standard Room A"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Standard Room A">Standard Room A</span>
              <span class="room-price">₱2,500 / night</span>
            </div>
            <p class="room-description">
              A cozy retreat with modern essentials, perfect for solo or business travelers.
            </p>
            <div class="room-features">
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Air conditioning"><i class="bi bi-snow"></i></span>
              <span title="Flat TV"><i class="bi bi-tv"></i></span>
              <span title="Private Bath"><i class="bi bi-droplet"></i></span>
            </div>
          </div>
        </div>
      </div>
      <div class="rooms-col room-card" data-type="standard">
        <div class="room-item" data-room="Standard Room B">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/standard-room2.jpg" class="room-img clickable-img" alt="Standard Room B" data-room="Standard Room B">
            <span class="room-status-badge" id="status-Standard Room B"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Standard Room B">Standard Room B</span>
              <span class="room-price">₱2,800 / night</span>
            </div>
            <p class="room-description">
              Bright and relaxing space with contemporary interiors and all essential amenities.
            </p>
            <div class="room-features">
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Air conditioning"><i class="bi bi-snow"></i></span>
              <span title="Mini Fridge"><i class="bi bi-cup-straw"></i></span>
              <span title="Private Bath"><i class="bi bi-droplet"></i></span>
            </div>
          </div>
        </div>
      </div>
      <div class="rooms-col room-card" data-type="standard">
        <div class="room-item" data-room="Standard Room C">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/standard-room3.jpg" class="room-img clickable-img" alt="Standard Room C" data-room="Standard Room C">
            <span class="room-status-badge" id="status-Standard Room C"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Standard Room C">Standard Room C</span>
              <span class="room-price">₱3,200 / night</span>
            </div>
            <p class="room-description">
              Clean and modern, ideal for those who want comfort at a great price.
            </p>
            <div class="room-features">
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Air conditioning"><i class="bi bi-snow"></i></span>
              <span title="Work Desk"><i class="bi bi-laptop"></i></span>
              <span title="Private Bath"><i class="bi bi-droplet"></i></span>
            </div>
          </div>
        </div>
      </div>
      <!-- Deluxe Rooms -->
      <div class="rooms-col room-card" data-type="deluxe">
        <div class="room-item" data-room="Deluxe Room A">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/deluxe-room1.jpg" class="room-img clickable-img" alt="Deluxe Room A" data-room="Deluxe Room A">
            <span class="room-status-badge" id="status-Deluxe Room A"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Deluxe Room A">Deluxe Room A</span>
              <span class="room-price">₱4,500 / night</span>
            </div>
            <p class="room-description">
              Elegant design with a queen bed, relaxing ambiance, and beautiful views.
            </p>
            <div class="room-features">
              <span title="Queen Bed"><i class="bi bi-moon"></i></span>
              <span title="View"><i class="bi bi-eye"></i></span>
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Bath Tub"><i class="bi bi-droplet"></i></span>
            </div>
          </div>
        </div>
      </div>
      <div class="rooms-col room-card" data-type="deluxe">
        <div class="room-item" data-room="Deluxe Room B">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/deluxe-room2.jpg" class="room-img clickable-img" alt="Deluxe Room B" data-room="Deluxe Room B">
            <span class="room-status-badge" id="status-Deluxe Room B"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Deluxe Room B">Deluxe Room B</span>
              <span class="room-price">₱5,200 / night</span>
            </div>
            <p class="room-description">
              A spacious deluxe room with upgraded bath essentials and an inviting atmosphere.
            </p>
            <div class="room-features">
              <span title="Spacious"><i class="bi bi-arrows-fullscreen"></i></span>
              <span title="Free Breakfast"><i class="bi bi-egg-fried"></i></span>
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Bath Tub"><i class="bi bi-droplet"></i></span>
            </div>
          </div>
        </div>
      </div>
      <div class="rooms-col room-card" data-type="deluxe">
        <div class="room-item" data-room="Deluxe Room C">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/deluxe-room3.jpg" class="room-img clickable-img" alt="Deluxe Room C" data-room="Deluxe Room C">
            <span class="room-status-badge" id="status-Deluxe Room C"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Deluxe Room C">Deluxe Room C</span>
              <span class="room-price">₱5,800 / night</span>
            </div>
            <p class="room-description">
              Modern comforts with large windows offering serene city or garden views.
            </p>
            <div class="room-features">
              <span title="Large Windows"><i class="bi bi-windows"></i></span>
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Air conditioning"><i class="bi bi-snow"></i></span>
              <span title="Bath Tub"><i class="bi bi-droplet"></i></span>
            </div>
          </div>
        </div>
      </div>
      <!-- Suite Rooms -->
      <div class="rooms-col room-card" data-type="suite">
        <div class="room-item" data-room="Classic Suite">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/suite-01.jpg" class="room-img clickable-img" alt="Classic Suite" data-room="Classic Suite">
            <span class="room-status-badge" id="status-Classic Suite"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Classic Suite">Classic Suite</span>
              <span class="room-price">₱7,000 / night</span>
            </div>
            <p class="room-description">
              A spacious suite with a separate living area and elegant furnishings for a luxurious stay.
            </p>
            <div class="room-features">
              <span title="Living Area"><i class="bi bi-door-open"></i></span>
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="King Bed"><i class="bi bi-moon"></i></span>
              <span title="Bath Tub"><i class="bi bi-droplet"></i></span>
            </div>
          </div>
        </div>
      </div>
      <div class="rooms-col room-card" data-type="suite">
        <div class="room-item" data-room="Executive Suite">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/suite-02.jpg" class="room-img clickable-img" alt="Executive Suite" data-room="Executive Suite">
            <span class="room-status-badge" id="status-Executive Suite"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Executive Suite">Executive Suite</span>
              <span class="room-price">₱8,500 / night</span>
            </div>
            <p class="room-description">
              Spacious and stylish with premium amenities and a private lounge space.
            </p>
            <div class="room-features">
              <span title="Private Lounge"><i class="bi bi-cup-straw"></i></span>
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Premium Amenities"><i class="bi bi-gem"></i></span>
              <span title="King Bed"><i class="bi bi-moon"></i></span>
            </div>
          </div>
        </div>
      </div>
      <div class="rooms-col room-card" data-type="suite">
        <div class="room-item" data-room="Presidential Suite">
          <div class="room-img-wrap" style="position:relative;">
            <img src="../../../landing-page/assets/img/room/suite-03.jpg" class="room-img clickable-img" alt="Presidential Suite" data-room="Presidential Suite">
            <span class="room-status-badge" id="status-Presidential Suite"></span>
          </div>
          <div class="room-desc-block">
            <div class="room-title-price">
              <span class="room-title clickable-title" data-room="Presidential Suite">Presidential Suite</span>
              <span class="room-price">₱12,000 / night</span>
            </div>
            <p class="room-description">
              The pinnacle of luxury with a grand bedroom, spacious lounge, and exquisite finishes.
            </p>
            <div class="room-features">
              <span title="Grand Lounge"><i class="bi bi-house"></i></span>
              <span title="WiFi"><i class="bi bi-wifi"></i></span>
              <span title="Private Balcony"><i class="bi bi-tree"></i></span>
              <span title="King Bed"><i class="bi bi-moon"></i></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .room-status-badge {
    display: inline-block;
    margin-left: 10px;
    font-size: 0.95rem;
    font-weight: 500;
    border-radius: 12px;
    padding: 3px 12px 3px 9px;
    vertical-align: middle;
    transition: background 0.2s, color 0.2s;
    margin-top: 5px;
    margin-bottom: 5px;
  }
  .room-status-badge.vacant {
    background: #e6f7ed;
    color: #1fa657;
    border: 1px solid #b7e7cc;
  }
  .room-status-badge.occupied {
    background: #ffe5e7;
    color: #d61e1e;
    border: 1px solid #ffc7c7;
  }
  .room-features {
    margin-top: 6px;
    font-size: 1.10rem;
    color: #a67e11;
    display: flex;
    gap: 13px;
    align-items: center;
  }
  .room-features span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #f9f7f1;
    border-radius: 8px;
    padding: 3px 7px;
    border: 1px solid #ffe082;
  }
  .clickable-img, .clickable-title {
    cursor: pointer;
    transition: transform 0.22s, box-shadow 0.22s;
  }
  .clickable-img:hover, .clickable-title:hover {
    transform: scale(1.07);
    color: #e9b10a;
    box-shadow: 0 0 11px rgba(255, 212, 90, 0.22);
  }
  .room-img-wrap {
    position: relative;
  }
  .verified-overlay {
    position: absolute;
    left: 0; top: 0; right: 0; bottom: 0;
    background: rgba(34, 209, 98, 0.20);
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
    z-index: 11;
    border-radius: 16px;
  }
  .verified-icon {
    font-size: 3rem;
    color: #1fa657;
    background: #fff;
    border-radius: 50%;
    padding: 8px 12px;
    box-shadow: 0 2px 8px #1fa65733;
  }
</style>
<style>
  .room-filters {
    list-style: none;
    display: flex;
    justify-content: center;
    gap: 24px;
    margin-bottom: 32px;
    margin-top: 8px;
    padding-left: 0;
  }
  .room-filters li {
    cursor: pointer;
    padding: 6px 18px;
    border-radius: 20px;
    font-weight: 500;
    color: #666;
    transition: background 0.18s, color 0.18s;
    user-select: none;
    border: 1px solid #eee;
  }
  .room-filters li.active, .room-filters li:hover {
    background: #ffe082;
    color: #a67e11;
    border-color: #e9b10a;
  }

  /* 2-column grid for rooms */
  .rooms-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
    justify-content: flex-start;
  }
  .rooms-col {
    width: 100%;
    min-width: 0;
  }
  @media (max-width: 800px) {
    .rooms-grid {
      grid-template-columns: 1fr;
      gap: 18px 0;
    }
  }

  /* Room Card */
  .room-item {
    background: #242424;
    border-radius: 14px;
    box-shadow: 0 2px 14px rgba(0,0,0,0.06);
    padding: 16px 12px;
    display: flex;
    align-items: flex-start;
    transition: box-shadow 0.3s;
    gap: 18px;
  }
  .room-img-wrap {
    position: relative;
    min-width: 120px;
    max-width: 120px;
    width: 120px;
    aspect-ratio: 1/1;
    margin-right: 0;
  }
  .room-img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: 16px;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
  }
  .room-item:hover .room-img {
    transform: scale(1.06);
    box-shadow: 0 0 14px rgba(255, 212, 90, 0.30);
  }
  .room-status-badge {
    position: absolute;
    bottom: 9px;
    left: 11px;
    z-index: 2;
    font-size: 0.97rem;
    font-weight: 600;
    border-radius: 10px;
    padding: 2px 12px 2px 9px;
    transition: background 0.2s, color 0.2s;
    box-shadow: 0 2px 8px #eee;
    background: #e6f7ed;
    color: #1fa657;
    border: 1px solid #b7e7cc;
    display: inline-block;
  }
  .room-status-badge.occupied {
    background: #ffe5e7;
    color: #d61e1e;
    border: 1px solid #ffc7c7;
  }
  .room-status-badge.vacant {
    background: #e6f7ed;
    color: #1fa657;
    border: 1px solid #b7e7cc;
  }
  .room-desc-block {
    flex: 1;
    min-width: 0;
  }
</style>

<script>
  // Room Filters Functionality
  document.addEventListener('DOMContentLoaded', function () {
    const filters = document.querySelectorAll('#roomFilters li');
    const cards = document.querySelectorAll('.rooms-col.room-card');
    filters.forEach(f => {
      f.addEventListener('click', function () {
        filters.forEach(x => x.classList.remove('active'));
        this.classList.add('active');
        const filter = this.getAttribute('data-filter');
        cards.forEach(card => {
          if (filter === 'all' || card.getAttribute('data-type') === filter) {
            card.style.display = '';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  });
</script>

<script>
  // Room status per date logic
  const initialRoomStatusDates = {};
  [
    "Standard Room A", "Standard Room B", "Standard Room C",
    "Deluxe Room A", "Deluxe Room B", "Deluxe Room C",
    "Classic Suite", "Executive Suite", "Presidential Suite"
  ].forEach(room => { initialRoomStatusDates[room] = []; });

  function getRoomStatusDates() {
    let data = localStorage.getItem('vibestayStatusDates');
    if (!data) {
      localStorage.setItem('vibestayStatusDates', JSON.stringify(initialRoomStatusDates));
      data = JSON.stringify(initialRoomStatusDates);
    }
    return JSON.parse(data);
  }
  function setRoomStatusDates(status) {
    localStorage.setItem('vibestayStatusDates', JSON.stringify(status));
  }
  // Utility to check if a room is occupied for a date range
  function isRoomOccupied(room, checkin, checkout) {
    const status = getRoomStatusDates();
    if (!status[room]) return false;
    const start = new Date(checkin), end = new Date(checkout);
    // Check if any interval overlaps
    return status[room].some(r => {
      const s = new Date(r.checkin), e = new Date(r.checkout);
      return (start < e && end > s);
    });
  }
  // Update all badges based on selected dates
  function updateRoomStatusBadgesLive(checkin, checkout) {
    document.querySelectorAll('.room-item').forEach(item => {
      const room = item.getAttribute('data-room');
      const badge = document.getElementById('status-' + room);
      if (!badge) return;
      if (checkin && checkout && isRoomOccupied(room, checkin, checkout)) {
        badge.textContent = "Occupied";
        badge.className = "room-status-badge occupied";
      } else {
        badge.textContent = "Vacant";
        badge.className = "room-status-badge vacant";
      }
    });
  }
  // On page load - show all as vacant
  document.addEventListener('DOMContentLoaded', function () {
    updateRoomStatusBadgesLive();
    // Listen to booking form date fields for live badge update if section visible
    let checkin = "", checkout = "";
    document.body.addEventListener('input', function (e) {
      if (e.target.id === "date" || e.target.id === "checkout") {
        checkin = document.getElementById('date')?.value;
        checkout = document.getElementById('checkout')?.value;
        if (checkin && checkout) updateRoomStatusBadgesLive(checkin, checkout);
        else updateRoomStatusBadgesLive();
      }
    });
  });

  // Clickable image/title to scroll and select room type in booking section
  function scrollToBooking(roomName) {
    // Map room name to value
    let type = "standard";
    if (roomName.includes("Deluxe")) type = "deluxe";
    else if (roomName.includes("Suite")) type = "suite";
    document.getElementById('roomtype').value = type;
    // Scroll to booking section
    document.getElementById('book-a-room').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.clickable-img, .clickable-title').forEach(el => {
      el.addEventListener('click', function (e) {
        const room = this.getAttribute('data-room');
        scrollToBooking(room);
      });
    });
  });
</script>

  <section id="specials" class="specials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Specials</h2>
        <p>Check Our Specials</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-3">
            <ul class="nav nav-tabs flex-column">
              <li class="nav-item">
                <a class="nav-link active show" data-bs-toggle="tab" href="#specials-tab-1">Signature Filipino Comforts</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-2">Global Comfort Bites</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-3">Healthy & Fresh Options</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-4">Craft Beverages & Cocktails</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specials-tab-5">All-Day Breakfast Favorites</a>
              </li>
            </ul>
          </div>
          <div class="col-lg-9 mt-4 mt-lg-0">
            <div class="tab-content">
              <div class="tab-pane active show" id="specials-tab-1">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Signature Filipino Comforts</h3>
                    <p class="fst-italic">Enjoy timeless local favorites that celebrate the rich culinary heritage of the Philippines. Dishes like Chicken Adobo, Sinigang, Lechon Belly, and Pancit Canton are prepared with fresh, local ingredients and a contemporary VibeStay twist.</p>
                    <p>Each plate brings the comforting flavors of home while adding a creative touch perfect for both locals and travelers craving authentic Filipino cuisine.
</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/specials-1.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-2">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Global Comfort Bites</h3>
                    <p class="fst-italic">Savor a variety of internationally inspired comfort foods, crafted to satisfy your cravings any time of day. Our gourmet burgers, artisanal pizzas, creamy pastas, and fresh garden salads are made with premium ingredients and bold flavors.</p>
                    <p>Whether you're dining solo or sharing plates with friends, our menu offers something comforting and familiar, yet refreshingly unique.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/specials-2.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-3">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Healthy & Fresh Options</h3>
                    <p class="fst-italic">Fuel your body and mind with our thoughtfully prepared healthy selections designed for modern lifestyles. Choose from vibrant nourish bowls, refreshing smoothie blends, and delicious plant-based dishes made from the freshest produce. </p>
                    <p>Perfect for guests looking to recharge with meals that are as satisfying as they are wholesome.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/specials-3.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-4">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Craft Beverages & Cocktails</h3>
                    <p class="fst-italic">Sip and savor from our wide range of hand-crafted beverages, perfect for any time of day. Start with our locally sourced specialty coffee and refreshing fresh fruit smoothies, or wind down in the evening with one of our signature cocktails mixed to perfection.</p>
                    <p>Whether it’s an energizing drink or a relaxing nightcap, we have the perfect sip to match your vibe.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/specials-4.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="specials-tab-5">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>All-Day Breakfast Favorites</h3>
                    <p class="fst-italic">Enjoy breakfast your way, anytime you like, with our satisfying all-day breakfast menu. Indulge in favorites like creamy eggs benedict, fluffy pancakes, and vibrant avocado toast, each prepared fresh to give your morning (or afternoon) a delicious start.</p>
                    <p>Whether you're an early riser or a brunch enthusiast, there’s always something comforting waiting for you at VibeStay.</p>
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="../../../landing-page/assets/img/specials-5.png" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section>

    <!-- Events Section (unchanged) -->
    <section id="events" class="events section">
      <img class="slider-bg" src="../../../landing-page/assets/img/events-bg.jpg" alt="" data-aos="fade-in">
      <div class="container">
        <div class="swiper init-swiper" data-aos="fade-up" data-aos-delay="100">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">
            <!-- ... Events content unchanged ... -->
            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/events-slider-1.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Sunset Rooftop Social</h3>
                  <p class="fst-italic">
                    Invite guests and locals to unwind with live acoustic music, signature cocktails, and stunning sunset views from the rooftop. This weekly event creates a relaxing vibe where people can mingle, network, and enjoy the city skyline.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span>Live music / DJ</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Happy hour drink specials</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Small plates & snacks</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Cozy lounge seating</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Free entry for hotel guests</span></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/events-slider-2.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Work & Vibe: Co-Work Meetup</h3>
                  <p class="fst-italic">
                    Turn your lounge or café into a casual coworking space during the day and host a networking mixer in the evening. 
                    Perfect for digital nomads, freelancers, and remote workers staying at the hotel or in the area.</p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span>Complimentary coffee in the morning session</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Fast Wi-Fi & charging stations</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Evening networking hour with refreshments</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Guest speakers or mini workshops on select days</span></li>
                    
                  </ul>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="row gy-4 event-item">
                <div class="col-lg-6">
                  <img src="../../../landing-page/assets/img/events-slider/events-slider-3.jpg" class="img-fluid" alt="">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 content">
                  <h3>Food & Drink Experiences</h3>
                  <p class="fst-italic">
                    Taste, Sip, and Savor the Vibe At VibeStay, we believe food and drinks are part of the experience. 
                    Join us for curated culinary and mixology events that bring people together, ignite your taste buds, and leave you craving more.
                  </p>
                  <ul>
                    <li><i class="bi bi-check2-circle"></i> <span>Weekend Brunch Social</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Cocktail-Making Class</span></li>
                    <li><i class="bi bi-check2-circle"></i> <span>Chef's Table Dinner Series</span></li>
                   
                  </ul>
                </div>
              </div>
            </div>

            <!-- More events... -->
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section><!-- /Events Section -->

    

    <!-- Gallery Section (unchanged) -->
<section id="gallery" class="gallery section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Gallery</h2>
    <p>Some photos from Our Hotel</p>
  </div>
  <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-0">
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-1.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-1.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-2.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-2.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-3.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-3.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-4.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-4.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-5.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-5.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-6.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-6.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-7.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-7.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-4 col-6">
        <div class="gallery-item">
          <a href="../../../landing-page/assets/img/gallery/gallery-8.jpg" class="glightbox" data-gallery="images-gallery">
            <img src="../../../landing-page/assets/img/gallery/gallery-8.jpg" alt="" class="img-fluid">
          </a>
        </div>
      </div>
      <!-- If you have 16 images, continue numbering up to gallery-16.jpg -->
      <!-- Otherwise, this will show 8 images in a 4x2 grid on large screens -->
    </div>
  </div>
</section><!-- /Gallery Section -->

    <!-- Team Section (formerly Chefs) -->
    <section id="team" class="chefs section">
  <div class="container section-title" data-aos="fade-up">
    <h2>The People Behind VibeStay</h2>
    <p>Behind every detail at VibeStay is a team passionate about making your stay exceptional.</p>
  </div>
  <div class="container">
    <div class="row gy-4">
      <!-- Diodana Jane Sedemo -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="member">
          <img src="../../../landing-page/assets/img/role-team/chefs-1.jpg" class="img-fluid" alt="">
          <div class="member-info">
            <div class="member-info-content">
              <h4>Diodana Jane Sedemo</h4>
              <span>Owner & Founder</span>
            </div>
            <div class="social">
              <a href="https://twitter.com/diodanajane" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
              <a href="https://facebook.com/diodanajane" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
              <a href="https://instagram.com/diodanajane" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
              
            </div>
          </div>
        </div>
      </div>
      <!-- Junjie Adlawan -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="member">
          <img src="../../../landing-page/assets/img/role-team/chefs-2.jpg" class="img-fluid" alt="">
          <div class="member-info">
            <div class="member-info-content">
              <h4>Junjie Adlawan</h4>
              <span>Front Office Manager</span>
            </div>
            <div class="social">
              <a href="https://twitter.com/junjieadlawan" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
              <a href="https://facebook.com/junjieadlawan" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
              <a href="https://instagram.com/junjieadlawan" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
              
            </div>
          </div>
        </div>
      </div>
      <!-- Jessiere Bajas -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="member">
          <img src="../../../landing-page/assets/img/role-team/chefs-3.jpg" class="img-fluid" alt="">
          <div class="member-info">
            <div class="member-info-content">
              <h4>Jessiere Bajas</h4>
              <span>Head Chef / Executive Chef</span>
            </div>
            <div class="social">
              <a href="https://twitter.com/jessierebajas" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
              <a href="https://facebook.com/jessierebajas" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
              <a href="https://instagram.com/jessierebajas" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
              
            </div>
          </div>
        </div>
      </div>
      <!-- Mary Jane Alfeche -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="member">
          <img src="../../../landing-page/assets/img/role-team/chefs-4.jpg" class="img-fluid" alt="">
          <div class="member-info">
            <div class="member-info-content">
              <h4>Mary Jane Alfeche</h4>
              <span>Sales and Marketing Director</span>
            </div>
            <div class="social">
              <a href="https://twitter.com/maryjanealfeche" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
              <a href="https://facebook.com/maryjanealfeche" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
              <a href="https://instagram.com/maryjanealfeche" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
              
            </div>
          </div>
        </div>
      </div>
      <!-- Mitch Lombreno -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="member">
          <img src="../../../landing-page/assets/img/role-team/chefs-5.jpg" class="img-fluid" alt="">
          <div class="member-info">
            <div class="member-info-content">
              <h4>Mitch Lombreno</h4>
              <span>Financial Controller</span>
            </div>
            <div class="social">
              <a href="https://twitter.com/mitchlombreno" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
              <a href="https://facebook.com/mitchlombreno" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
              <a href="https://instagram.com/mitchlombreno" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
              
            </div>
          </div>
        </div>
      </div>
      <!-- Karol Macenas -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="member">
          <img src="../../../landing-page/assets/img/role-team/chefs-6.jpg" class="img-fluid" alt="">
          <div class="member-info">
            <div class="member-info-content">
              <h4>Karol Macenas</h4>
              <span>Training and Development Officer</span>
            </div>
            <div class="social">
              <a href="https://twitter.com/karolmacenas" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
              <a href="https://facebook.com/karolmacenas" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
              <a href="https://instagram.com/karolmacenas" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section><!-- /Team Section -->

    <!-- Contact Section (unchanged) -->
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Contact Us</p>
      </div>
      <div class="mb-5" data-aos="fade-up" data-aos-delay="200">
  <iframe
    style="border:0; width: 100%; height: 400px;"
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3936.387232503021!2d123.88543771533012!3d10.31569949263609!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a99956dcf34c71%3A0x1c0c832c8f5b77a2!2sMain%20Street%2C%20Cebu%20City%2C%206000%20Cebu%2C%20Philippines!5e0!3m2!1sen!2sph!4v1622356789012!5m2!1sen!2sph"
    frameborder="0"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          
          <section id="book-a-room" class="book-a-table section">
  <div class="container section-title" data-aos="fade-up">
    <h2>RESERVATION</h2>
    <p>Book a Room</p>
    <div class="promo-notice" style="color:#a67e11;font-size:1.04rem;margin-top:8px;">
      Book direct for the best rates & exclusive perks!
    </div>
  </div>
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <form action="forms/book-a-room.php" method="post" role="form" class="php-email-form" id="mainBookingForm">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6">
          <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
        </div>
        <div class="col-lg-4 col-md-6">
          <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
        </div>
        <div class="col-lg-4 col-md-6">
          <input type="text" class="form-control" name="phone" id="phone" placeholder="Your Phone" required>
        </div>
        <div class="col-lg-4 col-md-6">
          <input type="date" name="date" class="form-control" id="date" placeholder="Check-in Date" required>
        </div>
        <div class="col-lg-4 col-md-6">
          <input type="date" name="checkout" class="form-control" id="checkout" placeholder="Check-out Date" required>
        </div>
        <div class="col-lg-4 col-md-6">
          <select class="form-control" name="roomtype" id="roomtype" required>
            <option value="">Select Room Type</option>
            <option value="standard">Standard Room</option>
            <option value="deluxe">Deluxe Room</option>
            <option value="suite">Suite</option>
          </select>
        </div>
        <div class="col-lg-4 col-md-6">
          <input type="number" class="form-control" name="people" id="people" placeholder="# of Guests" required>
        </div>
      </div>
      <div class="form-group mt-3">
        <textarea class="form-control" name="message" rows="5" placeholder="Special Requests"></textarea>
      </div>
      <div class="text-center mt-3">
        <div class="loading">Loading</div>
        <div class="error-message" style="display:none;color:#d61e1e;margin-bottom:7px;"></div>
        <div class="sent-message" style="display:none;">Your booking request was sent. We will call back or send an Email to confirm your reservation. Thank you!</div>
        <button type="submit" id="mainBookingBtn">Book a Room</button>
      </div>
    </form>
  </div>
</section>

<!-- Success Green Check Overlay -->
<div id="bookingVerifiedOverlay" style="display:none;position:fixed;left:0;top:0;right:0;bottom:0;z-index:20000;background:rgba(34,209,98,0.19);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;box-shadow:0 6px 24px #1fa65722;padding:38px 30px;display:flex;flex-direction:column;align-items:center;min-width:290px;">
    <div class="verified-icon" style="font-size:3.5rem;color:#1fa657;padding:10px 12px;background:#fff;border-radius:50%;box-shadow:0 2px 8px #1fa65733;">
      <i class="bi bi-patch-check-fill"></i>
    </div>
    <div style="margin-top:13px;font-weight:600;font-size:1.13rem;text-align:center;">Booking Confirmed!</div>
  </div>
</div>

<script>
  // Check for overlap
  function checkRoomAvailability(roomType, checkin, checkout) {
    // Map to all room names of this type
    const roomMap = {
      "standard": ["Standard Room A", "Standard Room B", "Standard Room C"],
      "deluxe": ["Deluxe Room A", "Deluxe Room B", "Deluxe Room C"],
      "suite": ["Classic Suite", "Executive Suite", "Presidential Suite"]
    };
    const allRooms = roomMap[roomType] || [];
    let availableRoom = null;
    for (const room of allRooms) {
      if (!isRoomOccupied(room, checkin, checkout)) {
        availableRoom = room;
        break;
      }
    }
    return availableRoom;
  }
  // Booking form handler
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('mainBookingForm');
    const errorMsg = form.querySelector('.error-message');
    const sentMsg = form.querySelector('.sent-message');
    const loading = form.querySelector('.loading');
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      loading.style.display = 'inline-block';
      errorMsg.style.display = 'none';
      sentMsg.style.display = 'none';
      // Gather form data
      const name = form.name.value.trim();
      const email = form.email.value.trim();
      const phone = form.phone.value.trim();
      const checkin = form.date.value;
      const checkout = form.checkout.value;
      const guests = form.people.value;
      const roomType = form.roomtype.value;
      if (!name || !email || !phone || !checkin || !checkout || !guests || !roomType) {
        loading.style.display = 'none';
        errorMsg.textContent = "Please fill in all required fields.";
        errorMsg.style.display = 'block';
        return;
      }
      if (new Date(checkin) >= new Date(checkout)) {
        loading.style.display = 'none';
        errorMsg.textContent = "Check-out date must be after check-in date.";
        errorMsg.style.display = 'block';
        return;
      }
      // Find an available room for the date range
      let availableRoom = checkRoomAvailability(roomType, checkin, checkout);
      if (!availableRoom) {
        loading.style.display = 'none';
        errorMsg.textContent = "Sorry, no " + roomType.charAt(0).toUpperCase()+roomType.slice(1) + " Room is available for these dates.";
        errorMsg.style.display = 'block';
        return;
      }
      // Book: Mark as occupied for this date interval
      let status = getRoomStatusDates();
      status[availableRoom].push({ checkin, checkout });
      setRoomStatusDates(status);
      updateRoomStatusBadgesLive(checkin, checkout);
      // Show success overlay
      const overlay = document.getElementById('bookingVerifiedOverlay');
      overlay.style.display = 'flex';
      setTimeout(() => { overlay.style.display = 'none'; }, 3000);
      // Reset form, show sent
      loading.style.display = 'none';
      sentMsg.style.display = 'block';
      setTimeout(()=>{ sentMsg.style.display = 'none'; }, 2200);
      form.reset();
    });
    // Live badge update
    form.date.addEventListener('change', function() {
      const checkin = form.date.value, checkout = form.checkout.value;
      if (checkin && checkout) updateRoomStatusBadgesLive(checkin, checkout);
    });
    form.checkout.addEventListener('change', function() {
      const checkin = form.date.value, checkout = form.checkout.value;
      if (checkin && checkout) updateRoomStatusBadgesLive(checkin, checkout);
    });
    form.roomtype.addEventListener('change', function() {
      const checkin = form.date.value, checkout = form.checkout.value;
      if (checkin && checkout) updateRoomStatusBadgesLive(checkin, checkout);
    });
  });
</script><!-- /Book A Room Section -->
<!-- End Contact Form -->
        </div>
      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer">
    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">VibeStay</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Main Road</p>
            <p>Cebu City 6000</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+63 906 0603 025</span></p>
            <p><strong>Email:</strong> <span>VibeStay@example.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
          </div>
        </div>
        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">About us</a></li>
            <li><a href="#">Rooms</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div>
        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#">Room Service</a></li>
            <li><a href="#">Concierge</a></li>
            <li><a href="#">Event Hosting</a></li>
            <li><a href="#">Airport Shuttle</a></li>
            <li><a href="#">Laundry</a></li>
          </ul>
        </div>
        
      </div>
    </div>
    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">VibeStay</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="../../../landing-page/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../../../landing-page/assets/vendor/php-email-form/validate.js"></script>
  <script src="../../../landing-page/assets/vendor/aos/aos.js"></script>
  <script src="../../../landing-page/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="../../../landing-page/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="../../../landing-page/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="../../../landing-page/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="../../../landing-page/assets/js/main.js"></script>

</body>
</html>