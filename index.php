<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="assets/img/logo.png" />
  <title>Agriculture Portal</title>

  <!-- Fonts and icons -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

  <!-- Nucleo Icons -->
  <link href="assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="assets/css/nucleo-svg.css" rel="stylesheet" />

  <!-- Main theme CSS -->
  <link rel="stylesheet" href="assets/css/creativetim.min.css" type="text/css">

  <style>
    /* ===== Global Neon Dark Background ===== */
    html, body {
      height: 100%;
      margin: 0;
      font-family: "Open Sans", sans-serif;
      background: radial-gradient(circle at top left, #3a00a0 0, #050013 40%, #000 100%);
      background-attachment: fixed;
      color: #f5f5f5;
    }

    body {
      position: relative;
      overflow-x: hidden;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background:
        radial-gradient(circle at 20% 20%, rgba(0, 255, 200, 0.08), transparent 60%),
        radial-gradient(circle at 80% 80%, rgba(255, 0, 150, 0.08), transparent 55%);
      pointer-events: none;
      z-index: -1;
    }

    /* ===== Glass Neon Navbar ===== */
    #navbar-main {
      background: rgba(0, 0, 0, 0.7) !important;
      backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(0, 255, 200, 0.3);
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.8);
    }

    .navbar-brand img {
      height: 50px;
    }

    .nav-link {
      color: #f5f5f5 !important;
      transition: 0.25s ease;
      position: relative;
      font-weight: 500;
    }

    .nav-link:hover {
      color: #00ffcc !important;
      text-shadow: 0 0 8px #00ffcc;
      transform: translateY(-1px);
    }

    .dropdown-menu {
      background: rgba(10, 10, 30, 0.95);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(0, 255, 180, 0.2);
    }

    .dropdown-item {
      color: #f5f5f5;
      transition: 0.2s;
    }

    .dropdown-item:hover {
      background: rgba(0, 255, 180, 0.2);
      color: #000;
    }

    /* ===== Hero Section (Top Banner) ===== */
    header.jumbotron {
      background: transparent !important;
      padding-top: 4rem;
      padding-bottom: 4rem;
    }

    header .container {
      background: rgba(10, 10, 30, 0.85);
      border-radius: 25px;
      padding: 2.5rem 2rem;
      box-shadow: 0 0 40px rgba(0, 0, 0, 0.9);
      border: 1px solid rgba(0, 255, 200, 0.25);
      backdrop-filter: blur(18px);
      position: relative;
      overflow: hidden;
    }

    header .container::before {
      content: "";
      position: absolute;
      inset: -40%;
      background: conic-gradient(from 120deg, rgba(0, 255, 200, 0.1), rgba(255, 0, 180, 0.15), transparent, rgba(0, 150, 255, 0.15));
      mix-blend-mode: screen;
      opacity: 0.7;
      pointer-events: none;
    }

    header h1 {
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 0 0 15px rgba(0, 255, 200, 0.6);
    }

    header p {
      font-size: 1rem;
      opacity: 0.9;
    }

    /* Quote card (glass) */
    .cg .card {
      background: rgba(255, 255, 255, 0.08) !important;
      border-radius: 18px;
      border: 1px solid rgba(255, 255, 255, 0.25);
      box-shadow: 0 0 22px rgba(0, 0, 0, 0.8);
    }

    .cg blockquote h6 {
      color: #f5f5f5;
    }

    .cg footer {
      font-size: 0.85rem;
    }

    #sendButton {
      border-radius: 999px;
      border: none;
      box-shadow: 0 0 15px rgba(255, 0, 120, 0.7);
      transition: 0.2s;
    }

    #sendButton:hover {
      transform: rotate(20deg) scale(1.1);
      box-shadow: 0 0 25px rgba(255, 0, 120, 1);
    }

    /* Hero side image */
    header img.img-fluid {
      border-radius: 30px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.9);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* ===== Big Image Strip Under Hero ===== */
    .nnn img {
      width: 100%;
      max-height: 380px;
      object-fit: cover;
      border-radius: 20px;
      margin: 0 auto;
      display: block;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.9);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .nnn {
      margin: 1.5rem auto 2.5rem;
      max-width: 1100px;
      padding-inline: 1rem;
    }

    /* ===== Video Section ===== */
    .video-wrapper {
      max-width: 1100px;
      margin: 0 auto 3rem;
      border-radius: 24px;
      overflow: hidden;
      position: relative;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.9);
      border: 1px solid rgba(0, 255, 200, 0.2);
    }

    .video-wrapper video {
      width: 100%;
      height: auto;
      display: block;
    }

    /* ===== Features Sections ===== */
    .section.features-6,
    .section.features-2 {
      background: rgba(4, 4, 20, 0.9) !important;
      color: #f5f5f5 !important;
      padding-top: 3.5rem;
      padding-bottom: 3.5rem;
    }

    .badge-primary,
    .badge-info {
      box-shadow: 0 0 12px rgba(0, 255, 200, 0.8);
    }

    .display-3 {
      color: #ffffff;
      text-shadow: 0 0 12px rgba(0, 0, 0, 0.9);
    }

    .info-hover-success .description,
    .info-hover-warning .description {
      background: rgba(255, 255, 255, 0.03);
      border-radius: 14px;
      padding: 1rem 1.25rem;
      border: 1px solid rgba(255, 255, 255, 0.12);
      transition: 0.25s;
    }

    .info-hover-success .description:hover,
    .info-hover-warning .description:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 18px rgba(0, 255, 200, 0.2);
      border-color: rgba(0, 255, 200, 0.55);
    }

    .section.features-2 .badge-circle {
      box-shadow: 0 0 10px rgba(0, 255, 200, 0.9);
    }

    /* ===== Override white backgrounds from theme ===== */
    .bg-white {
      background: transparent !important;
    }

    /* Small screen tweaks */
    @media (max-width: 767.98px) {
      header .container {
        padding: 1.75rem 1.25rem;
      }
      .nnn {
        margin-top: 1rem;
      }
    }
  </style>
</head>

<body id="top" onload="myFunction()">
  <!-- Navbar -->
  <nav
    id="navbar-main"
    class="navbar navbar-main navbar-expand-lg bg-default navbar-light position-sticky top-0 shadow py-0"
  >
    <div class="container">
      <ul class="navbar-nav navbar-nav-hover align-items-lg-center">
        <li class="nav-item dropdown">
          <a href="index.php" class="navbar-brand mr-lg-5 text-white">
            <img src="assets/img/nav.png" />
          </a>
        </li>
      </ul>

      <button
        class="navbar-toggler bg-white"
        type="button"
        data-toggle="collapse"
        data-target="#navbar_global"
        aria-controls="navbar_global"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon text-white"></span>
      </button>

      <div class="navbar-collapse collapse bg-default" id="navbar_global">
        <div class="navbar-collapse-header">
          <div class="row">
            <div class="col-10 collapse-brand">
              <a href="index.html">
                <img src="assets/img/nav.png" />
              </a>
            </div>
            <div class="col-2 collapse-close bg-danger">
              <button
                type="button"
                class="navbar-toggler"
                data-toggle="collapse"
                data-target="#navbar_global"
                aria-controls="navbar_global"
                aria-expanded="false"
                aria-label="Toggle navigation"
              >
                <span></span>
                <span></span>
              </button>
            </div>
          </div>
        </div>

        <ul class="navbar-nav align-items-lg-center ml-auto">
          <li class="nav-item">
            <a href="contact.php" class="nav-link">
              <span class="nav-link-inner--text">
                <i class="text-white fas fa-address-card"></i> Contact
              </span>
            </a>
          </li>

          <li class="nav-item">
            <div class="dropdown show">
              <a class="nav-link dropdown-toggle text-white" href="#" id="signupMenu" data-toggle="dropdown">
                <span class="nav-link-inner--text">
                  <i class="text-white fas fa-user-plus"></i> Sign Up
                </span>
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="farmer/fregister.php">Farmer</a>
                <a class="dropdown-item" href="customer/cregister.php">Customer</a>
              </div>
            </div>
          </li>

          <li class="nav-item">
            <div class="dropdown show">
              <a class="nav-link dropdown-toggle text-white" href="#" id="loginMenu" data-toggle="dropdown">
                <span class="nav-link-inner--text">
                  <i class="text-white fas fa-sign-in-alt"></i> Login
                </span>
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="farmer/flogin.php">Farmer</a>
                <a class="dropdown-item" href="customer/clogin.php">Customer</a>
                <a class="dropdown-item" href="admin/alogin.php">Admin</a>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- End Navbar -->

  <div class="wrapper">
    <!-- Hero Section -->
    <header class="jumbotron">
      <div class="container">
        <div class="row row-header align-items-center">
          <div class="col-12 col-sm-6">
            <h1 class="text-white">Agriculture Portal</h1>
            <p class="text-white mb-4">A True Farmer's Friend.</p>

            <div class="cg">
              <div class="card card-body">
                <blockquote>
                  <h6 class="mb-0">
                    <em><b id="quote">
                      “Farming looks mighty easy when your plow is a pencil, and you're a thousand miles from the corn field..”
                    </b></em>
                  </h6>
                  <br>
                  <footer class="blockquote-footer text-dark">
                    <span id="author">DWIGHT D. EISENHOWER</span>
                    <button id="sendButton" class="btn btn-sm btn-outline-secondary pull-right mx-auto mr-auto bg-gradient-danger" onclick="myFunction()">
                      <i class="fa fa-sync-alt text-white"></i>
                    </button>
                  </footer>
                </blockquote>
              </div>
            </div>
          </div>

          <div class="col-12 col-sm-3 offset-sm-2 align-self-center mt-4 mt-sm-0">
            <img src="assets/img/aaggrr.jpg" class="img-fluid" alt="Farmer" />
          </div>
        </div>
      </div>
    </header>

    <!-- Large image strip -->
    <div class="nnn">
      <img src="assets/img/rrr.jpg" alt="Agriculture">
    </div>

    <!-- Background video -->
    <div class="video-wrapper">
      <video autoplay loop muted playsinline>
        <source src="assets/img/farm.mp4" type="video/mp4">
      </video>
    </div>

    <!-- Features: Farmers & Customers -->
    <div class="section features-6 text-dark bg-white" id="services">
      <div class="container">
        <div class="row">
          <div class="col-md-8 mx-auto text-center">
            <span class="badge badge-primary badge-pill mb-3">Insight</span>
            <h3 class="display-3">Features</h3>
          </div>
        </div>

        <br>

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="info info-horizontal info-hover-success">
              <div class="description pl-4">
                <h3 class="title">Farmers</h3>
                <p>
                  Farmers can get intelligent predictions for crops and yield, view real-time weather,
                  get news related to agriculture, and directly sell crops to customers without middlemen.
                </p>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-10 mx-md-auto d-none d-md-block">
            <img class="ml-lg-5 pull-right" src="assets/img/agri.png" width="100%">
          </div>
        </div>

        <div class="row align-items-center mt-5">
          <div class="col-lg-6 col-10 mx-md-auto d-none d-md-block">
            <img class="ml-lg-5" src="assets/img/customers.png" width="80%">
          </div>
          <div class="col-lg-6">
            <div class="info info-horizontal info-hover-warning mt-3">
              <div class="description pl-4">
                <h3 class="title">Customers</h3>
                <p>
                  Customers can buy fresh produce directly from farmers at fair prices, ensuring transparency
                  and supporting the farming community with every purchase.
                </p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- Features: Tech Stack & Benefits -->
    <div class="section features-2 text-dark bg-white" id="features">
      <div class="container">
        <div class="row align-items-center">

          <div class="col-lg-5 col-md-8 mr-auto text-left">
            <div class="pr-md-5">
              <div class="icon icon-lg icon-shape icon-shape-primary shadow rounded-circle mb-5">
                <i class="ni ni-favourite-28"></i>
              </div>
              <h3 class="display-3 text-justify">Features</h3>
              <p>
                The time is now for the next step in farming.
                We bring you the future of agriculture with smart tools, real-time insights, and a powerful digital marketplace.
              </p>
              <ul class="list-unstyled mt-5">
                <li class="py-2">
                  <div class="d-flex align-items-center">
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-settings-gear-65"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Highly reliable and accurate predictions.</h6>
                    </div>
                  </div>
                </li>
                <li class="py-2">
                  <div class="d-flex align-items-center">
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-html5"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Fast & responsive web experience.</h6>
                    </div>
                  </div>
                </li>
                <li class="py-2">
                  <div class="d-flex align-items-center">
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-settings-gear-65"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Real-time weather forecasting.</h6>
                    </div>
                  </div>
                </li>
                <li class="py-2">
                  <div class="d-flex align-items-center">
                    <div>
                      <div class="badge badge-circle badge-primary mr-3">
                        <i class="ni ni-satisfied"></i>
                      </div>
                    </div>
                    <div>
                      <h6 class="mb-0">Integrated agriculture news feed.</h6>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col-lg-7 col-md-12 pl-md-0">
            <img class="img-fluid ml-lg-5" src="assets/img/features.png" width="100%">
          </div>

        </div>
      </div>
      <span></span>
    </div>

    <?php require("footer.php");?>
  </div>

  <script>
    const apiKey = "YOUR_OPENAI_API_KEY_HERE";   // ⚠️ Put your API key here (keep it secret server-side in production)
    const chatbox = document.getElementById("quote");
    const authorN = document.getElementById("author");

    let messages = [];

    function myFunction(){
      const msg = "give me a short quote related to agriculture and farming in format: quote - author";
      if (msg) {
        messages.push({
          "role": "user",
          "content": msg
        });
        fetchMessages();
      }
    }

    function fetchMessages() {
      try {
        const settings = {
          url: "https://api.openai.com/v1/chat/completions",
          method: "POST",
          timeout: 0,
          headers: {
            Authorization: "Bearer " + apiKey,
            "Content-Type": "application/json"
          },
          data: JSON.stringify({
            model: "gpt-3.5-turbo",
            messages: messages
          })
        };
        $.ajax(settings).done(function(response) {
          chatbox.innerHTML = '';
          authorN.innerHTML = '';

          const message = response.choices[0].message;
          messages.push({
            "role": message.role,
            "content": message.content
          });

          const Rquote = message.content;
          const parts = Rquote.split(" - ");
          const QuoteR = parts[0] || Rquote;
          const authorName = parts[1] || "";

          chatbox.append(QuoteR);
          authorN.append(authorName);

        }).fail(function() {
          chatbox.innerHTML = '';
          const errorMessage = "Farming looks mighty easy when your plow is a pencil, and you're a thousand miles from the corn field.";
          chatbox.append(errorMessage);
        });
      } catch (error) {
        chatbox.innerHTML = '';
        const errorMessage2 = "Farming looks mighty easy when your plow is a pencil, and you're a thousand miles from the corn field.";
        chatbox.append(errorMessage2);
      }
    }
  </script>

  <!-- Make sure jQuery & Bootstrap JS are loaded somewhere (likely in footer.php) -->
</body>
</html>
