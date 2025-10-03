<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Language Learning</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html {
      scroll-behavior: smooth;
      scroll-padding-top: 70px;
    }
    .hero {
      background-color: #3580CF;
      color: white;
      padding: 120px 20px;
      text-align: center;
      min-height: 70vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
    }
    .hero-content {
      position: relative;
      z-index: 2;
    }
    .hero h1 {
      font-weight: 700;
      font-size: 3rem;
    }
    .hero-hand {
      position: absolute;
      opacity: 0.4;
      z-index: 1;
    }
    .hero-hand-left {
      left: 5%;
      top: 50%;
      transform: translateY(-50%) rotate(-15deg);
    }
    .hero-hand-right {
      right: 5%;
      top: 50%;
      transform: translateY(-50%) rotate(15deg);
    }
    .hand-icons {
      font-size: 4rem;
      margin: 20px 10px 0;
      opacity: 0.9;
    }
    .nav-tabs .nav-link {
      border: none;
      font-weight: 600;
      color: #6b7280;
      padding: 10px 0;
      background: transparent;
      position: relative;
    }
    .nav-tabs .nav-link.active,
    .nav-tabs .nav-link.service-tab.active {
      border-bottom: 3px solid #6b7280;
      color: #1f2937;
      background: transparent;
    }
    .service-description {
      color: #6b7280;
      font-size: 1.05rem;
      line-height: 1.7;
      margin: 0;
    }
    .service-feature-card {
      border: 1.5px solid #d1d5db;
      border-radius: 12px;
      padding: 16px 18px;
      background: white;
      display: flex;
      align-items: center;
      gap: 12px;
      transition: all 0.3s ease;
      min-height: 65px;
    }
    .service-feature-card:hover {
      border-color: #9ca3af;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .service-feature-card i {
      font-size: 1.4rem;
      color: #6b7280;
      flex-shrink: 0;
    }
    .service-feature-card span {
      font-size: 0.95rem;
      color: #374151;
      font-weight: 500;
      line-height: 1.4;
    }
    .feature-box {
      display: flex;
      align-items: center;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #fff;
      font-size: 15px;
      font-weight: 500;
    }
    .feature-box i {
      margin-right: 8px;
      color: #3580CF;
    }
    
    @media (max-width: 768px) {
      .hero {
        padding: 80px 15px;
        min-height: 60vh;
      }
      .hero h1 {
        font-size: 1.75rem;
      }
      .hero-hand {
        display: none;
      }
      .hand-icons {
        font-size: 2.5rem;
        margin: 15px 5px 0;
      }
      .nav-tabs {
        flex-direction: column;
      }
      .nav-tabs .nav-link {
        text-align: center;
        padding: 10px;
      }
    }
    
    /* User Role Cards */
    .role-card {
      background: linear-gradient(135deg, #3580CF 0%, #5B9FE3 100%);
      border-radius: 20px;
      padding: 40px 30px;
      color: white;
      height: 100%;
      position: relative;
      overflow: hidden;
      transition: transform 0.3s ease;
    }
    .role-card:hover {
      transform: translateY(-5px);
    }
    .role-card::before {
      content: '';
      position: absolute;
      width: 200px;
      height: 200px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      top: -50px;
      right: -50px;
    }
    .role-card .icon-circle {
      width: 60px;
      height: 60px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      font-size: 1.5rem;
    }
    .role-card h3 {
      font-size: 1.75rem;
      font-weight: 700;
      margin-bottom: 15px;
    }
    .role-card p {
      margin-bottom: 25px;
      line-height: 1.6;
    }
    .role-card ul {
      list-style: none;
      padding: 0;
      margin-bottom: 30px;
    }
    .role-card ul li {
      padding: 8px 0;
      position: relative;
      padding-left: 25px;
    }
    .role-card ul li::before {
      content: '→';
      position: absolute;
      left: 0;
      font-weight: bold;
    }
    .role-card .btn-light {
      background: white;
      color: #3580CF;
      border: none;
      font-weight: 600;
      padding: 12px 25px;
      border-radius: 8px;
    }
    .role-card .btn-light:hover {
      background: #f8f9fa;
      transform: scale(1.05);
    }
    
    /* Testimonials Section */
    .testimonial-card {
      background: white;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 25px;
      height: 100%;
      transition: box-shadow 0.3s ease;
    }
    .testimonial-card:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .testimonial-text {
      font-style: italic;
      color: #6b7280;
      margin-bottom: 20px;
      line-height: 1.6;
    }
    .testimonial-author {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .author-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 1.2rem;
      flex-shrink: 0;
    }
    .author-info h6 {
      margin: 0;
      font-weight: 600;
      color: #1f2937;
    }
    .author-info p {
      margin: 0;
      font-size: 0.875rem;
      color: #6b7280;
    }
    .stars {
      color: #fbbf24;
      font-size: 0.875rem;
      margin-top: 3px;
    }
    
    /* Who We Are Section */
    .info-box {
      border-left: 3px solid #3580CF;
      padding: 20px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      height: 100%;
    }
    .info-box h5 {
      font-weight: 700;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .info-box p {
      color: #6b7280;
      margin: 0;
      line-height: 1.6;
      font-size: 0.95rem;
    }
    .info-box i {
      color: #3580CF;
      font-size: 1.5rem;
    }
    
    /* FAQ Section */
    .accordion-item {
      border: 1px solid #e5e7eb;
      border-radius: 8px !important;
      margin-bottom: 15px;
      overflow: hidden;
    }
    .accordion-button {
      background-color: white;
      color: #1f2937;
      font-weight: 500;
      padding: 20px 25px;
      font-size: 1rem;
      border: none;
    }
    .accordion-button:not(.collapsed) {
      background-color: #f9fafb;
      color: #3580CF;
      box-shadow: none;
    }
    .accordion-button:focus {
      border-color: #e5e7eb;
      box-shadow: none;
    }
    .accordion-button::after {
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3E%3Cpath d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
    }
    .accordion-body {
      padding: 20px 25px;
      color: #6b7280;
      line-height: 1.6;
    }
    
    /* CTA Section */
    .cta-section {
      background: linear-gradient(135deg, #3580CF 0%, #5B9FE3 100%);
      color: white;
      padding: 80px 20px;
      text-align: center;
    }
    .cta-section h2 {
      font-weight: 700;
      margin-bottom: 15px;
    }
    .cta-section p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      opacity: 0.95;
    }
    .cta-section .btn {
      margin: 0 10px;
      padding: 12px 30px;
      font-weight: 600;
      border-radius: 8px;
      transition: transform 0.3s ease;
    }
    .cta-section .btn:hover {
      transform: translateY(-2px);
    }
    .cta-section .btn-light {
      background: white;
      color: #3580CF;
      border: none;
    }
    .cta-section .btn-outline-light {
      border: 2px solid white;
      color: white;
    }
    .cta-section .btn-outline-light:hover {
      background: white;
      color: #3580CF;
    }
    .cta-section small {
      display: block;
      margin-top: 20px;
      opacity: 0.9;
    }
    
    /* Footer */
    footer {
      background: #1a1f2e;
      color: #9ca3af;
      padding: 60px 0 30px;
    }
    footer h5 {
      color: white;
      font-weight: 600;
      margin-bottom: 20px;
      font-size: 1rem;
    }
    footer ul {
      list-style: none;
      padding: 0;
    }
    footer ul li {
      margin-bottom: 12px;
    }
    footer ul li a {
      color: #9ca3af;
      text-decoration: none;
      transition: color 0.3s ease;
      font-size: 0.95rem;
    }
    footer ul li a:hover {
      color: #3580CF;
    }
    footer .brand-section p {
      line-height: 1.6;
      font-size: 0.95rem;
    }
    footer .footer-bottom {
      border-top: 1px solid #374151;
      margin-top: 40px;
      padding-top: 25px;
      text-align: center;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#" style="color: #3B82F6;">Icom</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav mb-2 mb-lg-0 gap-3">
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#service">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#userrole">User Role</a></li>
          <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
          <li class="nav-item"><a class="nav-link" href="#whoweare">Who We Are</a></li>
          <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="#cta">Get Started</a></li>
        </ul>
      </div>

      <div class="d-none d-lg-block">
        <a href="#" class="btn" style="background-color: #3580CF; color: white;">Get Started for Free</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container position-relative">
      <!-- Hand Illustrations -->
      <div class="hero-hand hero-hand-left">
        <svg width="120" height="200" viewBox="0 0 120 200" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M60 40 L60 10 M60 40 L40 20 M60 40 L80 20 M60 40 L55 80 M60 40 L65 80 M55 80 L50 140 M65 80 L70 140 M50 140 L45 180 M70 140 L75 180 M45 180 L75 180 M50 140 L70 140" stroke="rgba(255,255,255,0.3)" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div class="hero-hand hero-hand-right">
        <svg width="120" height="200" viewBox="0 0 120 200" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M60 40 L60 10 M60 40 L40 15 M60 40 L80 15 M60 40 L50 80 M60 40 L70 80 M50 80 L40 140 M70 80 L80 140 M40 140 L35 180 M80 140 L85 180 M35 180 L85 180 M40 140 L80 140" stroke="rgba(255,255,255,0.3)" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>

      <!-- Hero Content -->
      <div class="hero-content">
        <h1 class="display-4 fw-bold mb-4">Break Communication Barriers.<br>Learn Sign Language.</h1>
        <p class="lead mb-4" style="max-width: 700px; margin: 0 auto;">
          An innovative sign language platform connecting students with expert instructors. Practice with real-time gesture detection and access curated learning materials.
        </p>
        <a href="#" class="btn btn-light fw-semibold px-4 py-3">Start Learning for Free</a>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="py-5 bg-white min-vh-100 d-flex align-items-center" id="about">
    <div class="container">
      <div class="row align-items-center">
        
        <!-- Left: Illustration -->
        <div class="col-lg-6 mb-4 mb-lg-0 text-center">
          <img src="images/aboutus.png" 
               alt="Sign Language Illustration" class="img-fluid" style="max-width: 100%; width: 450px;">
        </div>
        
        <!-- Right: Text Content -->
        <div class="col-lg-6">
          <h3 class="fw-bold mb-3">Hearing impaired communities still face barriers to accessible communication.</h3>
          <p class="text-muted mb-4">
            Limited access to quality education, lack of real-time practice, and scattered resources make it difficult 
            for learners to progress in sign language.
          </p>

          <h3 class="fw-bold mb-3">That's why a modern Sign Language Learning System is needed</h3>
          <p class="text-muted">
            <span class="fw-bold fs-5" style="color: #3580CF;">Icom</span> combines accessible education, interactive practice, and 
            professional resources to break these barriers and build an inclusive learning environment.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="py-5 bg-white min-vh-100 d-flex align-items-center" id="service">
    <div class="container">

      <!-- Section Header -->
      <div class="text-center mb-5">
        <p class="text-muted fst-italic mb-2">You've heard it before: "Sign language made accessible."</p>
        <h3 class="fw-bold">Here's what Icom <span style="color: #3580CF;">actually do.</span></h3>
      </div>

      <!-- Tabs -->
      <ul class="nav nav-tabs justify-content-center mb-5 border-0 gap-3">
        <li class="nav-item">
          <button class="nav-link active service-tab" data-bs-toggle="tab" data-bs-target="#gesture">Gesture Detection</button>
        </li>
        <li class="nav-item">
          <button class="nav-link service-tab" data-bs-toggle="tab" data-bs-target="#learning">Curated Learning Hub</button>
        </li>
        <li class="nav-item">
          <button class="nav-link service-tab" data-bs-toggle="tab" data-bs-target="#publishing">Professional Publishing Tool</button>
        </li>
      </ul>

      <!-- Tab Contents -->
      <div class="tab-content">

        <!-- Gesture Detection -->
        <div class="tab-pane fade show active" id="gesture">
          <div class="row align-items-start">
            <div class="col-lg-4 mb-4 mb-lg-0">
              <p class="service-description">
                Practice sign language with our advanced AI that provides instant feedback on your hand movements and signing accuracy.
              </p>
            </div>
            <div class="col-lg-8">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-hand-index-thumb"></i>
                    <span>Real-time gesture recognition</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-chat-square-quote"></i>
                    <span>Instant feedback and corrections</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-clock-history"></i>
                    <span>Practice at your own pace</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Progress tracking and analytics</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Curated Learning Hub -->
        <div class="tab-pane fade" id="learning">
          <div class="row align-items-start">
            <div class="col-lg-4 mb-4 mb-lg-0">
              <p class="service-description">
                Explore a rich collection of sign language learning materials designed for structured and accessible practice. 
                All content is created and managed by professionals to ensure quality and reliability.
              </p>
            </div>
            <div class="col-lg-8">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-collection-play"></i>
                    <span>Videos with accurate subtitles</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-file-earmark-pdf"></i>
                    <span>PDF guides available to read</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-image"></i>
                    <span>Reference images to support visual learning</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-shield-lock"></i>
                    <span>Secure access with content stored safely</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Publishing Tool -->
        <div class="tab-pane fade" id="publishing">
          <div class="row align-items-start">
            <div class="col-lg-4 mb-4 mb-lg-0">
              <p class="service-description">
                A platform that enables and helps educators share expertise and manage sign language content for effective learning.
              </p>
            </div>
            <div class="col-lg-8">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-upload"></i>
                    <span>Upload and organize materials</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-chat-square-quote"></i>
                    <span>Instant feedback and corrections</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-people"></i>
                    <span>Track student engagement</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="service-feature-card">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Progress tracking and analytics</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- User Role Section -->
  <section class="py-5 bg-white min-vh-100 d-flex align-items-center" id="userrole">
    <div class="container">
      
      <!-- Section Header -->
      <div class="text-center mb-5">
        <h3 class="fw-bold mb-3">Choose Your Learning Path</h3>
        <p class="text-muted">Whether you're teaching or learning, we have the right tools for you</p>
      </div>

      <div class="row g-4">
        
        <!-- For Professionals Card -->
        <div class="col-lg-6">
          <div class="role-card">
            <div class="icon-circle">
              <i class="bi bi-easel"></i>
            </div>
            <h3>For Professionals</h3>
            <p>Share your expertise and build your teaching brand with our comprehensive content management platform.</p>
            
            <ul>
              <li>Upload videos, PDFs, and images</li>
              <li>Organize content by categories</li>
              <li>Edit or delete materials anytime</li>
              <li>Learn at your own pace, anytime</li>
              <li>Reach thousands of motivated students</li>
            </ul>
            
            <a href="#" class="btn btn-light">Become an Instructor</a>
          </div>
        </div>

        <!-- For Students Card -->
        <div class="col-lg-6">
          <div class="role-card">
            <div class="icon-circle">
              <i class="bi bi-mortarboard"></i>
            </div>
            <h3>For Students</h3>
            <p>Start your sign language journey with AI-powered practice and access to thousands of learning materials.</p>
            
            <ul>
              <li>Practice with camera-based gesture detection</li>
              <li>Access videos, PDFs, and image guides</li>
              <li>Track your learning progress</li>
              <li>Learn at your own pace, anytime</li>
              <li>Mobile-friendly practice sessions</li>
            </ul>
            
            <a href="#" class="btn btn-light">Start Learning for Free</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="py-5 bg-light min-vh-100 d-flex align-items-center" id="testimonials">
    <div class="container">
      
      <!-- Section Header -->
      <div class="text-center mb-5">
        <p class="text-muted fst-italic mb-2">What Our Client Say</p>
        <h3 class="fw-bold mb-2">Real stories from students and professionals</h3>
        <h3 class="fw-bold"><span style="color: #3580CF;">transforming</span> communication</h3>
      </div>

      <!-- Testimonials Grid -->
      <div class="row g-4">
        
        <!-- Testimonial 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-card">
            <p class="testimonial-text">
              "Icom changed my life. I can now communicate confidently with my deaf daughter. The platform is intuitive and the materials are top-quality."
            </p>
            <div class="testimonial-author">
              <div class="author-avatar" style="background-color: #3B82F6;">SM</div>
              <div class="author-info">
                <h6>Sarah Martinez</h6>
                <p>Parent & Student</p>
                <div class="stars">★★★★★</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-card">
            <p class="testimonial-text">
              "The gesture detection feature made practice feel natural and fun."
            </p>
            <div class="testimonial-author">
              <div class="author-avatar" style="background-color: #3B82F6;">EK</div>
              <div class="author-info">
                <h6>Emily Kim</h6>
                <p>Professional</p>
                <div class="stars">★★★★★</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-card">
            <p class="testimonial-text">
              "The content management tools are professional and easy to use."
            </p>
            <div class="testimonial-author">
              <div class="author-avatar" style="background-color: #3B82F6;">MA</div>
              <div class="author-info">
                <h6>Marcus Aguilar</h6>
                <p>Professional</p>
                <div class="stars">★★★★★</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 4 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-card">
            <p class="testimonial-text">
              "Icom changed my life. I can now communicate confidently with my deaf daughter. The platform is intuitive and the materials are top-quality."
            </p>
            <div class="testimonial-author">
              <div class="author-avatar" style="background-color: #3B82F6;">SM</div>
              <div class="author-info">
                <h6>Sarah Martinez</h6>
                <p>Parent & Student</p>
                <div class="stars">★★★★★</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 5 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-card">
            <p class="testimonial-text">
              "The gesture detection feature made practice feel natural and fun."
            </p>
            <div class="testimonial-author">
              <div class="author-avatar" style="background-color: #3B82F6;">EK</div>
              <div class="author-info">
                <h6>Emily Kim</h6>
                <p>Professional</p>
                <div class="stars">★★★★★</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 6 -->
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-card">
            <p class="testimonial-text">
              "The content management tools are professional and easy to use."
            </p>
            <div class="testimonial-author">
              <div class="author-avatar" style="background-color: #3B82F6;">MA</div>
              <div class="author-info">
                <h6>Marcus Aguilar</h6>
                <p>Professional</p>
                <div class="stars">★★★★★</div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Who We Are Section -->
  <section class="py-5 bg-white min-vh-100 d-flex align-items-center" id="whoweare">
    <div class="container">
      <div class="row align-items-start">
        
        <!-- Left: Text Content -->
        <div class="col-lg-6 mb-4 mb-lg-0">
          <p class="text-muted fst-italic mb-2">Who We Are</p>
          <h2 class="fw-bold mb-4">Building bridges through accessible sign language education</h2>
          
          <p class="text-muted mb-4">
            What started as a capstone project has grown into a platform that combines advanced AI gesture recognition technology with a community of expert instructors.
          </p>
          
          <p class="text-muted mb-4">
            Our goal is to make communication easier and more inclusive for everyone. We are not just building software; we are creating a movement that connects people from all over the world. With the help of technology and education, we are breaking down communication barriers and opening up new possibilities for learning and connection.
          </p>
        </div>

        <!-- Right: Image -->
        <div class="col-lg-6 mb-4">
          <img src="images/sign.png" 
               alt="Sign Language Education" 
               class="img-fluid rounded" 
               style="max-width: 100%; border-radius: 15px;">
        </div>

      </div>

      <!-- Vision and Mission Boxes - Below Content -->
      <div class="row g-4 mt-3">
        <div class="col-md-6">
          <div class="info-box">
            <h5><i class="bi bi-eye"></i> Our Vision</h5>
            <p>To create a world where communication is accessible to all, breaking down barriers through inclusive technology.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="info-box">
            <h5><i class="bi bi-bullseye"></i> Our Mission</h5>
            <p>To empower individuals by providing an innovative platform that bridges gaps, connects communities, and fosters meaningful communication for everyone, regardless of ability.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="py-5 bg-light min-vh-100 d-flex align-items-center" id="faq">
    <div class="container">
      
      <!-- Section Header -->
      <div class="text-center mb-5">
        <p class="text-muted fst-italic mb-2">Frequently Asked Questions</p>
        <h2 class="fw-bold">Everything you need to know about <span style="color: #3580CF;">icom</span></h2>
      </div>

      <!-- FAQ Accordion -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="accordion" id="faqAccordion">
            
            <!-- Question 1 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                  What is icom and how does it work?
                </button>
              </h2>
              <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Icom is a comprehensive sign language learning platform that combines AI-powered gesture detection with curated educational content. Students can practice signing with real-time feedback, while instructors can share their expertise through our content management system. The platform uses advanced machine learning to recognize hand movements and provide instant corrections.
                </div>
              </div>
            </div>

            <!-- Question 2 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                  How accurate is the AI gesture detection?
                </button>
              </h2>
              <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Our AI gesture detection system achieves high accuracy rates through continuous machine learning improvements. The system has been trained on thousands of sign language gestures and is regularly updated to improve recognition. While no system is 100% perfect, our technology provides reliable feedback that helps learners improve their signing skills effectively.
                </div>
              </div>
            </div>

            <!-- Question 3 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                  Is Icom suitable for complete beginners?
                </button>
              </h2>
              <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Absolutely! Icom is designed for learners at all levels, from complete beginners to advanced signers. We offer structured learning paths starting with basic alphabet and common phrases, progressing to more complex conversations. Our instructors create content specifically tailored for beginners, with clear explanations and step-by-step guidance.
                </div>
              </div>
            </div>

            <!-- Question 4 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                  What equipment do I need to get started?
                </button>
              </h2>
              <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  You only need a device with a camera and internet connection. This can be a laptop, desktop computer with webcam, tablet, or smartphone. For the best experience, we recommend good lighting and a stable internet connection. No special equipment or software installation is required.
                </div>
              </div>
            </div>

            <!-- Question 5 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                  How do I become a professional instructor on the platform?
                </button>
              </h2>
              <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  To become an instructor, click on "Become an Instructor" and complete the application process. We look for individuals with sign language expertise and teaching experience. Once approved, you'll gain access to our content management tools where you can upload videos, create lessons, and build your teaching portfolio. Our team provides support throughout the onboarding process.
                </div>
              </div>
            </div>

            <!-- Question 6 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                  Can I download materials for offline learning?
                </button>
              </h2>
              <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes! We offer downloadable PDF guides and reference materials that you can access offline. However, gesture detection features require an active internet connection and camera access. We recommend downloading materials when you have internet access so you can review them anytime, anywhere.
                </div>
              </div>
            </div>

            <!-- Question 7 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                  What sign languages are supported?
                </button>
              </h2>
              <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Currently, we support American Sign Language (ASL) with plans to expand to other sign languages including British Sign Language (BSL), International Sign, and regional variations. Our platform is designed to accommodate multiple sign language systems, and we're continuously working with expert instructors to add more languages.
                </div>
              </div>
            </div>

            <!-- Question 8 -->
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                  Is there a free trial available?
                </button>
              </h2>
              <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                  Yes! We offer a free trial that gives you access to basic learning materials and limited gesture detection practice. This allows you to explore the platform and see if it's right for you before committing to a subscription. Click "Start Learning for Free" to begin your trial today.
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section" id="cta">
    <div class="container">
      <h2 class="display-6">Ready to Start Your Journey?</h2>
      <p>Join 500+ students and 1,500+ professionals breaking communication barriers worldwide</p>
      
      <div class="d-flex flex-wrap justify-content-center gap-3 mb-3">
        <a href="#" class="btn btn-light">Start Learning for Free - 14 Days</a>
        <a href="#" class="btn btn-outline-light">Become an Instructor</a>
      </div>
      
      <small>No credit card required • Cancel anytime • 95% satisfaction rate</small>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row">
        
        <!-- Brand Section -->
        <div class="col-lg-3 col-md-6 mb-4">
          <h5 style="color: #3580CF;">SignLearn Pro</h5>
          <p>To create a world where communication is accessible to all, breaking down barriers through inclusive technology.</p>
        </div>

        <!-- Platform Links -->
        <div class="col-lg-2 col-md-6 mb-4">
          <h5>Platform</h5>
          <ul>
            <li><a href="#">Features</a></li>
            <li><a href="#">For Students</a></li>
            <li><a href="#">For Professionals</a></li>
            <li><a href="#">Pricing</a></li>
            <li><a href="#">Mobile App</a></li>
          </ul>
        </div>

        <!-- Resources Links -->
        <div class="col-lg-2 col-md-6 mb-4">
          <h5>Resources</h5>
          <ul>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Success Stories</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#">Help Center</a></li>
            <li><a href="#">Community</a></li>
          </ul>
        </div>

        <!-- Legal Links -->
        <div class="col-lg-2 col-md-6 mb-4">
          <h5>Legal</h5>
          <ul>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms of Service</a></li>
            <li><a href="#">Accessibility</a></li>
            <li><a href="#">Cookie Policy</a></li>
            <li><a href="#">Contact Us</a></li>
          </ul>
        </div>

        <!-- Social Media / Newsletter -->
        <div class="col-lg-3 col-md-6 mb-4">
          <h5>Stay Connected</h5>
          <p>Subscribe to our newsletter for updates and learning tips.</p>
          <div class="d-flex gap-2 mb-3">
            <a href="#" class="text-light"><i class="bi bi-facebook" style="font-size: 1.5rem;"></i></a>
            <a href="#" class="text-light"><i class="bi bi-twitter" style="font-size: 1.5rem;"></i></a>
            <a href="#" class="text-light"><i class="bi bi-instagram" style="font-size: 1.5rem;"></i></a>
            <a href="#" class="text-light"><i class="bi bi-linkedin" style="font-size: 1.5rem;"></i></a>
          </div>
        </div>

      </div>

      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <div class="row align-items-center">
          <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Icom. All rights reserved.</p>
          </div>
          <div class="col-md-6 text-center text-md-end">
            <p class="mb-0">Empowering communication for the deaf and hard-of-hearing community.</p>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>