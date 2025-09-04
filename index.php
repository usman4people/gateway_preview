<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gateway Resource and Business School LTD | Finance & Management Consulting</title>
    <meta name="description" content="Premium finance and management consulting services for corporate, startup, and individual clients. Strategic planning, financial advice, and business transformation.">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Global Styles */
        :root {
            --navy: #0A1F3A;
            --light-navy: #1A3B5C;
            --gold: #D4AF37;
            --charcoal: #36454F;
            --light-gray: #F5F7FA;
            --white: #FFFFFF;
            --dark-gray: #333333;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Lato', sans-serif;
            color: var(--dark-gray);
            line-height: 1.6;
            background-color: var(--white);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 1rem;
        }
        
        h1 {
            font-size: 2.8rem;
            line-height: 1.2;
        }
        
        h2 {
            font-size: 2.2rem;
            position: relative;
            margin-bottom: 2rem;
        }
        
        h2:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--gold);
        }
        
        h3 {
            font-size: 1.8rem;
        }
        
        p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background-color: var(--gold);
            color: var(--navy);
            text-decoration: none;
            font-weight: 700;
            border-radius: 4px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn:hover {
            background-color: var(--navy);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--gold);
            color: var(--navy);
        }
        
        .btn-outline:hover {
            background-color: var(--gold);
            color: var(--navy);
        }
        
        section {
            padding: 80px 0;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-center h2:after {
            left: 50%;
            transform: translateX(-50%);
        }
        
        /* Header & Navigation */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            padding: 15px 0;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--navy);
        }
        
        .logo-text span {
            color: var(--gold);
        }
        
        nav ul {
            display: flex;
            list-style: none;
            position: relative;
        }
        
        nav ul li {
            margin-left: 30px;
            position: relative;
        }
        
        nav ul li a {
            text-decoration: none;
            color: var(--navy);
            font-weight: 700;
            font-size: 1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }
        
        nav ul li a:hover {
            color: var(--gold);
        }
        
        nav ul li a i {
            margin-left: 5px;
            font-size: 0.8rem;
        }
        
        /* Vertical Dropdown Menu Styles */
        .dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            background-color: var(--white);
            width: 200px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
            padding: 10px 0;
            z-index: 100;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: var(--transition);
            display: block;
        }
        
        nav ul li:hover .dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown li {
            margin: 0;
            width: 100%;
        }
        
        .dropdown li a {
            padding: 10px 20px;
            width: 100%;
            display: block;
            color: var(--navy);
            font-weight: 600;
        }
        
        .dropdown li a:hover {
            background-color: var(--light-gray);
            color: var(--gold);
        }
        
        .nav-cta {
            background-color: var(--gold);
            padding: 10px 20px;
            border-radius: 4px;
            color: var(--navy) !important;
        }
        
        .nav-cta:hover {
            background-color: var(--navy);
            color: var(--white) !important;
        }
        
        .hamburger {
            display: none;
            cursor: pointer;
        }
        
        /* Page Content */
        .page-content {
            display: none;
            padding-top: 100px;
        }
        
        .page-content.active {
            display: block;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(10, 31, 58, 0.8), rgba(10, 31, 58, 0.8)), url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80') no-repeat center center/cover;
            color: var(--white);
            padding: 160px 0 100px;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            color: var(--white);
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 40px;
            color: var(--light-gray);
        }
        
        /* Stats Section */
        .stats {
            background-color: var(--navy);
            color: var(--white);
            padding: 60px 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            text-align: center;
        }
        
        .stat-item {
            padding: 20px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 10px;
        }
        
        .stat-text {
            font-size: 1.1rem;
        }
        
        /* Features Section */
        .features {
            background-color: var(--white);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }
        
        .feature-card {
            background-color: var(--light-gray);
            padding: 40px 30px;
            border-radius: 8px;
            text-align: center;
            transition: var(--transition);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            margin-bottom: 15px;
        }
        
        /* Clients Section */
        .clients {
            background-color: var(--light-gray);
            padding: 60px 0;
        }
        
        .clients-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 30px;
            align-items: center;
        }
        
        .client-logo {
            filter: grayscale(100%);
            opacity: 0.7;
            transition: var(--transition);
            max-width: 100%;
            height: auto;
        }
        
        .client-logo:hover {
            filter: grayscale(0%);
            opacity: 1;
        }
        
        /* About Preview */
        .about-preview {
            background-color: var(--white);
        }
        
        .about-content {
            display: flex;
            align-items: center;
            gap: 50px;
            margin-bottom: 50px;
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-image {
            flex: 1;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }
        
        .team-member {
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .team-photo {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 3px solid var(--gold);
        }
        
        .awards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 50px;
        }
        
        .award-item {
            text-align: center;
            max-width: 150px;
        }
        
        .award-icon {
            font-size: 2.5rem;
            color: var(--gold);
            margin-bottom: 15px;
        }
        
        /* Services Preview */
        .services-preview {
            background-color: var(--light-gray);
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 50px;
        }
        
        .service-card {
            padding: 30px;
            background-color: var(--white);
            border-radius: 8px;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .service-icon {
            font-size: 2rem;
            color: var(--gold);
            margin-bottom: 20px;
        }
        
        /* Testimonials */
        .testimonials {
            background-color: var(--navy);
            color: var(--white);
        }
        
        .testimonials h2 {
            color: var(--white);
        }
        
        .testimonials h2:after {
            background-color: var(--gold);
        }
        
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }
        
        .testimonial-card {
            background-color: var(--light-navy);
            padding: 30px;
            border-radius: 8px;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
        }
        
        .testimonial-author {
            font-weight: 700;
            color: var(--gold);
        }
        
        .testimonial-role {
            font-size: 0.9rem;
            color: var(--light-gray);
        }
        
        /* CTA Section */
        .cta {
            background: linear-gradient(rgba(10, 31, 58, 0.9), rgba(10, 31, 58, 0.9)), url('https://images.unsplash.com/photo-1579532537598-459ecdaf39cc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80') no-repeat center center/cover;
            color: var(--white);
            text-align: center;
            padding: 100px 0;
        }
        
        .cta h2 {
            color: var(--white);
        }
        
        .cta h2:after {
            display: none;
        }
        
        .cta p {
            max-width: 700px;
            margin: 0 auto 40px;
            font-size: 1.2rem;
        }
        
        /* Team Member Detail Page */
        .team-detail {
            padding: 40px 0;
        }
        
        .team-detail-content {
            display: flex;
            gap: 50px;
        }
        
        .team-detail-image {
            flex: 1;
        }
        
        .team-detail-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .team-detail-info {
            flex: 2;
        }
        
        .team-detail-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .team-detail-contact {
            margin-top: 30px;
        }
        
        /* Services Page */
        .services-full {
            background-color: var(--white);
        }
        
        .service-category {
            margin-bottom: 60px;
        }
        
        .service-category h3 {
            margin-bottom: 30px;
            color: var(--navy);
            border-bottom: 2px solid var(--gold);
            padding-bottom: 10px;
        }
        
        /* Products Page */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-top: 50px;
        }
        
        .product-card {
            background-color: var(--light-gray);
            border-radius: 8px;
            overflow: hidden;
            transition: var(--transition);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .product-content {
            padding: 20px;
        }
        
        .product-price {
            color: var(--gold);
            font-weight: 700;
            font-size: 1.2rem;
            margin: 10px 0;
        }
        
        /* Insights Page */
        .insights-content {
            margin-bottom: 50px;
        }
        
        .insight-highlight {
            background-color: var(--light-gray);
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        /* Careers Page */
        .careers-intro {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 50px;
        }
        
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin: 50px 0;
        }
        
        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
        }
        
        .benefit-icon {
            font-size: 2rem;
            color: var(--gold);
        }
        
        .jobs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 50px;
        }
        
        .job-card {
            padding: 30px;
            background-color: var(--light-gray);
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .job-type {
            display: inline-block;
            padding: 5px 15px;
            background-color: var(--gold);
            color: var(--navy);
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        /* Contact Page */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 50px;
        }
        
        .contact-info {
            margin-bottom: 30px;
        }
        
        .contact-detail {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .contact-icon {
            font-size: 1.5rem;
            color: var(--gold);
            margin-right: 15px;
            width: 30px;
        }
        
        .contact-form {
            background-color: var(--light-gray);
            padding: 30px;
            border-radius: 8px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 700;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: 'Lato', sans-serif;
        }
        
        .form-group textarea {
            min-height: 150px;
        }
        
        .map {
            height: 300px;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 50px;
        }
        
        /* Footer */
        footer {
            background-color: var(--navy);
            color: var(--light-gray);
            padding: 80px 0 30px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-bottom: 50px;
        }
        
        .footer-column h3 {
            color: var(--white);
            margin-bottom: 20px;
            font-size: 1.5rem;
        }
        
        .footer-column h3:after {
            background-color: var(--gold);
            bottom: -10px;
            content: '';
            height: 2px;
            left: 0;
            position: absolute;
            width: 40px;
            display: block;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            color: var(--light-gray);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-column ul li a:hover {
            color: var(--gold);
            padding-left: 5px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: var(--light-navy);
            color: var(--white);
            border-radius: 50%;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .social-links a:hover {
            background-color: var(--gold);
            color: var(--navy);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid var(--light-navy);
            font-size: 0.9rem;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .features-grid, .testimonial-grid, .team-grid, .products-grid, .footer-grid, .stats-grid, .clients-grid, .benefits-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .contact-grid, .jobs-grid {
                grid-template-columns: 1fr;
            }
            
            .about-content, .team-detail-content {
                flex-direction: column;
            }
            
            .dropdown {
                width: 180px;
            }
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }
            
            h2 {
                font-size: 2rem;
            }
            
            nav ul {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: var(--white);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                padding: 20px;
            }
            
            nav ul.show {
                display: flex;
            }
            
            nav ul li {
                margin: 10px 0;
                width: 100%;
            }
            
            .dropdown {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                width: 100%;
                padding: 10px 0 10px 20px;
                display: none;
            }
            
            nav ul li:hover .dropdown {
                display: block;
            }
            
            .hamburger {
                display: block;
            }
            
            .features-grid, .services-grid, .testimonial-grid, .team-grid, .products-grid, .jobs-grid, .stats-grid, .clients-grid, .benefits-grid {
                grid-template-columns: 1fr;
            }
            
            .hero {
                padding: 140px 0 80px;
            }
            
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .team-detail-meta {
                flex-direction: column;
                gap: 10px;
            }
        }
        
        @media (max-width: 576px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
            
            section {
                padding: 60px 0;
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .stats-grid {
                gap: 15px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <div class="logo-text">Gateway  <span>Resources</span></div>
            </div>
            <nav>
                <ul>
                    <li><a href="#" class="nav-link" data-page="home">Home</a></li>
                    
                    <li>
                        <a href="#" class="nav-link">About Us <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown">
                            <li><a href="#" class="nav-link" data-page="company">The Company</a></li>
                            <li><a href="#" class="nav-link" data-page="management">Management Team</a></li>
                            <li><a href="#" class="nav-link" data-page="leadership">Leadership</a></li>
                        </ul>
                    </li>
                    
                    <li>
                        <a href="#" class="nav-link">Services <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown">
                            <li><a href="#" class="nav-link" data-page="services">Our Services</a></li>
                            <li><a href="#" class="nav-link" data-page="products">Products</a></li>
                        </ul>
                    </li>
                    
                    <li>
                        <a href="#" class="nav-link">Insights <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown">
                            <li><a href="#" class="nav-link" data-page="success">The Success</a></li>
                            <li><a href="#" class="nav-link" data-page="goal">Goal</a></li>
                        </ul>
                    </li>
                    
                    <li><a href="#" class="nav-link" data-page="careers">Careers</a></li>
                    <li><a href="#" class="nav-link nav-cta" data-page="contact">Contact Us</a></li>
                </ul>
                <div class="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Home Page -->
    <main id="home" class="page-content active">
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1>GATEWAY RESOURCE & BUSINESS SCHOOLS LTD</h1>
                <p>AI-Based Statewide Security System | Digital Economy Setup | Mainstream Economy | State Finances & Digital IGR Growth Plan</p>
                <a href="#" class="btn">Schedule Consultation</a>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number">15+</div>
                        <div class="stat-text">Years of Experience</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-text">Clients Served</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">95%</div>
                        <div class="stat-text">Client Retention</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-text">Consulting Experts</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="container">
                <div class="text-center">
                    <h2>Why Choose Our Expertise</h2>
                    <p>We deliver tailored solutions that address your unique challenges and opportunities</p>
                </div>
                <div class="features-grid">


                      
                     <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3>State Finances & Digital IGR Growth Plan</h3>
                        <p  style="text-align: justify;">The financial growth plan integrates digital tools to enhance internally generated revenue (IGR). By automating tax systems, improving financial transparency, and broadening the revenue base, the state can strengthen fiscal stability and fund development initiatives</p>
                    </div>

                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h3>Mainstream Economy & Real Sector Plan</h3>
                        <p  style="text-align: justify;">This plan emphasizes diversifying the state’s economy by strengthening agriculture, manufacturing, and services. By boosting productivity in the real sector, the state can create jobs, reduce dependence on imports, and ensure sustainable economic growth.</p>
                    </div>
                   
                
                   
                   
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3>AI-Based Statewide Security System</h3>
                        <p  style="text-align: justify;">An AI-driven statewide security system leverages advanced surveillance, predictive analytics, and real-time data monitoring to enhance safety across urban and rural areas. It ensures proactive crime prevention, rapid response coordination, and improved decision-making for law enforcement agencies</p>
                    </div>



                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Digital Economy Setup</h3>
                        <p style="text-align: justify;">The digital economy setup focuses on building a robust ecosystem powered by technology, e-commerce, digital payments, and innovation hubs. It aims to foster entrepreneurship, attract investment, and create opportunities for youth participation in the global digital marketplace.</p>
                    </div>
                     

                       <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3>PPP-Based Investment</h3>
                        <p  style="text-align: justify;">Public-Private Partnership (PPP) investment strategies provide sustainable avenues for financing major projects. By engaging private investors in key sectors, the state can drive infrastructure, industrial, and social development while reducing reliance on public funds</p>
                    </div>


                       <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h3>G2G/B2G Services</h3>
                        <p  style="text-align: justify;">Government-to-Government (G2G) and Business-to-Government (B2G) services enhance collaboration, efficiency, and transparency. Digitized platforms will enable seamless interactions, reduce bureaucratic delays, and foster stronger intergovernmental and business partnerships.</p>
                    </div>

                </div>
            </div>
        </section>
        

               

        <!-- Clients Section -->
        <section class="clients">
            <div class="container">
                <div class="text-center">
                    <h2>Our Valued Clients</h2>
                    <p>We've helped organizations across various industries achieve their goals</p>
                </div>
                <div class="clients-grid">
                    <img src="https://via.placeholder.com/150x80/0A1F3A/FFFFFF?text=Client+1" alt="Client 1" class="client-logo">
                    <img src="https://via.placeholder.com/150x80/0A1F3A/FFFFFF?text=Client+2" alt="Client 2" class="client-logo">
                    <img src="https://via.placeholder.com/150x80/0A1F3A/FFFFFF?text=Client+3" alt="Client 3" class="client-logo">
                    <img src="https://via.placeholder.com/150x80/0A1F3A/FFFFFF?text=Client+4" alt="Client 4" class="client-logo">
                    <img src="https://via.placeholder.com/150x80/0A1F3A/FFFFFF?text=Client+5" alt="Client 5" class="client-logo">
                </div>
            </div>
        </section>

        <!-- About Preview -->
        <section class="about-preview">
            <div class="container">
                <div class="about-content">
                    <div class="about-text">
                        <h2>About Gateway Resources</h2>
                        <p style="text-align: justify;">GATEWAY RESOURCES & BUSINESS SCHOOLS LTD, is an association of Chartered
                            Accountants & Information and Communication Analysts, Business Strategists, financial
                            analysts with years of experience in the field of entrepreneurial and business development
                            and most importantly, Accounting, Financial and Auditing System Development. We are
                            experts in Government to Government, Government to Business, Public Private
                            partnerships with specific reference to infrastructure development, economic blueprint
                            development and implementation frameworks</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="company">Learn More About Us</a>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Gateway Resources Team">
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Preview -->
        <section class="services-preview">
            <div class="container">
                <div class="text-center">
                    <h2>Our Consulting Services</h2>
                    <p>Comprehensive solutions tailored to your specific needs and objectives</p>
                </div>
                <div class="services-grid">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h3>Financial Consulting</h3>
                        <p>Financial analysis, planning, risk management, and optimization strategies to strengthen your financial position.</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="services">Learn More</a>
                    </div>

                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h3>Financial Consulting</h3>
                        <p>Financial analysis, planning, risk management, and optimization strategies to strengthen your financial position.</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="services">Learn More</a>
                    </div>


                <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h3>Financial Consulting</h3>
                        <p>Financial analysis, planning, risk management, and optimization strategies to strengthen your financial position.</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="services">Learn More</a>
                    </div>


                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <h3>Strategic Management</h3>
                        <p>Organizational restructuring, process optimization, and change management for improved performance.</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="services">Learn More</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="testimonials">
            <div class="container">
                <div class="text-center">
                    <h2>Client Success Stories</h2>
                    <p>Hear from organizations that have transformed their operations with our guidance</p>
                </div>
                <div class="testimonial-grid">
                    <div class="testimonial-card">
                        <p class="testimonial-text">"Gateway Resources transformed our financial strategy, resulting in a 30% cost reduction and improved operational efficiency. Their team's expertise was invaluable throughout the process."</p>
                        <p class="testimonial-author">Sarah Johnson</p>
                        <p class="testimonial-role">CFO, TechInnovate Inc.</p>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">"Their management consulting expertise helped us navigate a complex merger with minimal disruption to our operations. The strategic guidance we received was exceptional."</p>
                        <p class="testimonial-author">Michael Chen</p>
                        <p class="testimonial-role">CEO, Global Solutions Group</p>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-text">"The investment advisory services provided by Gateway Resources have significantly grown our portfolio while managing risk. Their insights have been crucial to our financial success."</p>
                        <p class="testimonial-author">Rachel Williams</p>
                        <p class="testimonial-role">Wealth Manager, Sterling Partners</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta">
            <div class="container">
                <h2>Ready to Transform Your Business?</h2>
                <p>Schedule a consultation with our experts to discover how our tailored solutions can drive your success.</p>
                <a href="#" class="btn nav-link" data-page="contact">Get Started Today</a>
            </div>
        </section>
    </main>

    <!-- About Us - The Company Page -->
    <div id="company" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>The Company</h1>
                <p>Learn about our history, mission, and values</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="about-content">
                    <div class="about-text">
                        <h2>Our Story</h2>
                        <p>Founded in 2008, Gateway Resource and Business School LTD has grown from a small consultancy to a recognized leader in finance and management consulting. Our journey began with a simple mission: to provide businesses with the strategic guidance they need to thrive in an increasingly complex economic landscape.</p>
                        <p>Today, we're proud to have helped over 500 clients across various industries achieve their financial and operational goals. Our team of experts brings decades of combined experience from top-tier firms and academic institutions.</p>
                        <p>We believe in building long-term relationships with our clients, focusing on sustainable growth rather than short-term gains. Our approach is always tailored to the unique needs and challenges of each organization we work with.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1568992687947-868a62a9f521?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Our Office">
                    </div>
                </div>

                <div class="about-content" style="flex-direction: row-reverse;">
                    <div class="about-text">
                        <h2>Our Mission & Values</h2>
                        <p>Our mission is to empower organizations with the strategic insights and financial expertise needed to navigate complex challenges and capitalize on opportunities for growth.</p>
                        <p>We are guided by core values of integrity, excellence, innovation, and collaboration. These principles inform every aspect of our work and our relationships with clients.</p>
                        <p>We are committed to delivering measurable results while maintaining the highest ethical standards. Our success is measured by the success of our clients.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Mission and Values">
                    </div>
                </div>

                <div class="about-content">
                    <div class="about-text">
                        <h2>Our Approach</h2>
                        <p>At Gateway Resources, we take a holistic approach to consulting. We begin by thoroughly understanding your business, industry, and challenges. Our process includes:</p>
                        <ul>
                            <li>Comprehensive analysis of your current situation</li>
                            <li>Identification of key opportunities and challenges</li>
                            <li>Development of tailored strategies and solutions</li>
                            <li>Implementation support and guidance</li>
                            <li>Ongoing evaluation and adjustment</li>
                        </ul>
                        <p>This approach ensures that our solutions are not only effective but also sustainable in the long term.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Our Approach">
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- About Us - Management Team Page -->
    <div id="management" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>Management Team</h1>
                <p>Meet the experienced professionals leading our company</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="text-center">
                    <h2>Our Leadership Team</h2>
                    <p>Experienced professionals dedicated to your success</p>
                </div>

                <div class="team-grid">
                    <div class="team-member" data-member="john-smith">
                        <img src="md1.png" alt="John Smith" class="team-photo">
                        <h3>MOHAMMED IBRAHIM JEGA</h3>
                        <p>Founder & CEO</p>
                        <p>20+ years in financial consulting</p>
                    </div>
                    <div class="team-member" data-member="emily-johnson">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Emily Johnson" class="team-photo">
                        <h3>Emily Johnson</h3>
                        <p>Managing Director</p>
                        <p>Former Fortune 500 strategist</p>
                    </div>
                    <div class="team-member" data-member="robert-chen">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Robert Chen" class="team-photo">
                        <h3>Robert Chen</h3>
                        <p>Senior Financial Advisor</p>
                        <p>Specialist in investment strategies</p>
                    </div>
                    <div class="team-member" data-member="sarah-williams">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Sarah Williams" class="team-photo">
                        <h3>Sarah Williams</h3>
                        <p>Operations Director</p>
                        <p>Process optimization expert</p>
                    </div>
                    <div class="team-member" data-member="michael-brown">
                        <img src="https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Michael Brown" class="team-photo">
                        <h3>Michael Brown</h3>
                        <p>Head of Risk Management</p>
                        <p>Former regulatory compliance officer</p>
                    </div>
                    <div class="team-member" data-member="lisa-garcia">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Lisa Garcia" class="team-photo">
                        <h3>Lisa Garcia</h3>
                        <p>Client Relations Director</p>
                        <p>15+ years in client management</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Team Member Detail Page -->
    <div id="team-member" class="page-content">
        <section class="hero">
            <div class="container">
                <h1 id="member-name">Team Member</h1>
                <p id="member-role">Professional Profile</p>
            </div>
        </section>

        <section class="team-detail">
            <div class="container">
                <a href="#" class="btn btn-outline nav-link" data-page="management" style="margin-bottom: 30px;">
                    <i class="fas fa-arrow-left"></i> Back to Team
                </a>
                
                <div class="team-detail-content">
                    <div class="team-detail-image">
                        <img id="member-photo" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Team Member">
                    </div>
                    
                    <div class="team-detail-info">
                        <h2 id="member-position">Position</h2>
                        
                        <div class="team-detail-meta">
                            <div>
                                <i class="fas fa-envelope contact-icon"></i>
                                <span id="member-email">email@example.com</span>
                            </div>
                            <div>
                                <i class="fas fa-phone contact-icon"></i>
                                <span id="member-phone">+1 (555) 123-4567</span>
                            </div>
                            <div>
                                <i class="fas fa-building contact-icon"></i>
                                <span id="member-department">Department</span>
                            </div>
                            <div>
                                <i class="fas fa-graduation-cap contact-icon"></i>
                                <span id="member-education">Education</span>
                            </div>
                        </div>
                        
                        <div id="member-bio">
                            <p>Bio information will be loaded here...</p>
                        </div>
                        
                        <div class="team-detail-contact">
                            <h3>Areas of Expertise</h3>
                            <ul id="member-expertise">
                                <li>Expertise area 1</li>
                                <li>Expertise area 2</li>
                                <li>Expertise area 3</li>
                            </ul>
                        </div>

                        <div class="team-detail-contact">
                            <h3>Professional Background</h3>
                            <div id="member-background">
                                <p>Professional background will be loaded here...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- About Us - Leadership Page -->
    <div id="leadership" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>Leadership Philosophy</h1>
                <p>Our approach to leadership and organizational development</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="about-content">
                    <div class="about-text">
                        <h2>Our Leadership Approach</h2>
                        <p>At Gateway Resources, we believe that effective leadership is the cornerstone of organizational success. Our leadership philosophy is built on the principles of vision, integrity, and empowerment.</p>
                        <p>We emphasize strategic thinking, emotional intelligence, and the ability to inspire and motivate teams. Our leaders are trained to create environments where innovation thrives and employees feel valued and engaged.</p>
                        <p>We practice what we preach - our internal leadership development programs are the same ones we recommend to our clients, ensuring we continually evolve and improve our approach.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1579389083078-4e7018379f7e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Leadership Approach">
                    </div>
                </div>

                <div class="about-content" style="flex-direction: row-reverse;">
                    <div class="about-text">
                        <h2>Developing Future Leaders</h2>
                        <p>We are committed to developing the next generation of leaders through our comprehensive leadership programs. These initiatives focus on both hard skills like strategic planning and financial analysis, and soft skills like communication and team building.</p>
                        <p>Our leadership development framework includes mentorship programs, executive coaching, and hands-on experience with real business challenges. We believe in learning by doing, supplemented with theoretical knowledge.</p>
                        <p>Many of our clients have seen significant improvements in organizational performance after implementing our leadership development strategies, with increased employee engagement and better decision-making at all levels.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Leadership Development">
                    </div>
                </div>

                <div class="about-content">
                    <div class="about-text">
                        <h2>Leadership in Practice</h2>
                        <p>Our leadership consulting services help organizations develop and implement effective leadership strategies at all levels. We work with clients to:</p>
                        <ul>
                            <li>Identify and develop high-potential employees</li>
                            <li>Create succession plans for key positions</li>
                            <li>Implement leadership development programs</li>
                            <li>Improve communication and collaboration</li>
                            <li>Foster a culture of innovation and accountability</li>
                        </ul>
                        <p>These initiatives help organizations build strong leadership pipelines and create sustainable competitive advantages.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Leadership in Practice">
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Services - Our Services Page -->
    <div id="services" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>Our Services</h1>
                <p>Comprehensive solutions designed to address your business challenges</p>
            </div>
        </section>

        <section class="services-full">
            <div class="container">
                <div class="text-center">
                    <h2>Professional Consulting Services</h2>
                    <p>Tailored solutions for businesses of all sizes</p>
                </div>

                <div class="service-category">
                    <h3>Financial Consulting</h3>
                    <div class="services-grid">
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4>Financial Analysis & Planning</h4>
                            <p>Comprehensive financial analysis to identify opportunities for improvement and growth. We develop detailed financial plans that align with your business objectives.</p>
                            <ul>
                                <li>Financial statement analysis</li>
                                <li>Cash flow management</li>
                                <li>Budgeting and forecasting</li>
                                <li>Financial modeling</li>
                            </ul>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <h4>Investment Advisory</h4>
                            <p>Expert guidance on investment strategies to maximize returns while managing risk. We help you build and manage diversified investment portfolios.</p>
                            <ul>
                                <li>Portfolio management</li>
                                <li>Risk assessment</li>
                                <li>Investment strategy development</li>
                                <li>Performance monitoring</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="service-category">
                    <h3>Management Consulting</h3>
                    <div class="services-grid">
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <h4>Strategic Planning</h4>
                            <p>Development of comprehensive strategic plans to guide your organization's growth and development. We help you define your vision, mission, and strategic objectives.</p>
                            <ul>
                                <li>SWOT analysis</li>
                                <li>Competitive positioning</li>
                                <li>Strategic initiative planning</li>
                                <li>Implementation roadmap</li>
                            </ul>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h4>Operations Optimization</h4>
                            <p>Improvement of operational efficiency through process analysis and redesign. We help you streamline operations to reduce costs and improve quality.</p>
                            <ul>
                                <li>Process mapping</li>
                                <li>Performance measurement</li>
                                <li>Workflow optimization</li>
                                <li>Quality management</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="service-category">
                    <h3>Risk Management</h3>
                    <div class="services-grid">
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4>Risk Assessment</h4>
                            <p>Comprehensive identification and evaluation of risks that could impact your organization. We help you develop strategies to mitigate these risks.</p>
                            <ul>
                                <li>Risk identification</li>
                                <li>Risk analysis</li>
                                <li>Risk evaluation</li>
                                <li>Risk treatment planning</li>
                            </ul>
                        </div>
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <h4>Compliance Management</h4>
                            <p>Ensuring your organization meets all regulatory requirements and industry standards. We help you develop and implement effective compliance programs.</p>
                            <ul>
                                <li>Regulatory compliance</li>
                                <li>Policy development</li>
                                <li>Compliance monitoring</li>
                                <li>Audit preparation</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <a href="#" class="btn nav-link" data-page="contact">Request a Consultation</a>
                </div>
            </div>
        </section>
    </div>

    <!-- Services - Products Page -->
    <div id="products" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>Our Products</h1>
                <p>Innovative solutions designed to support your business growth</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="text-center">
                    <h2>Premium Business Solutions</h2>
                    <p>Tools and frameworks developed from years of industry experience</p>
                </div>

                <div class="products-grid">
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Financial Analysis Suite" class="product-image">
                        <div class="product-content">
                            <h3>Financial Analysis Suite</h3>
                            <p>Comprehensive financial analysis toolkit with templates, models, and frameworks for various financial scenarios.</p>
                            <div class="product-price">$1,499</div>
                            <a href="#" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Strategic Planning Toolkit" class="product-image">
                        <div class="product-content">
                            <h3>Strategic Planning Toolkit</h3>
                            <p>Complete set of tools for developing and implementing effective business strategies.</p>
                            <div class="product-price">$1,299</div>
                            <a href="#" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Risk Management Platform" class="product-image">
                        <div class="product-content">
                            <h3>Risk Management Platform</h3>
                            <p>Comprehensive risk management solution with assessment tools, monitoring systems, and reporting frameworks.</p>
                            <div class="product-price">$1,799</div>
                            <a href="#" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Leadership Development Program" class="product-image">
                        <div class="product-content">
                            <h3>Leadership Development Program</h3>
                            <p>Comprehensive program designed to build the capabilities of current and future leaders.</p>
                            <div class="product-price">$2,499</div>
                            <a href="#" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Business Analytics Toolkit" class="product-image">
                        <div class="product-content">
                            <h3>Business Analytics Toolkit</h3>
                            <p>Set of tools and frameworks for turning data into actionable insights and informed decisions.</p>
                            <div class="product-price">$1,599</div>
                            <a href="#" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1568992687947-868a62a9f521?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Compliance Management System" class="product-image">
                        <div class="product-content">
                            <h3>Compliance Management System</h3>
                            <p>Comprehensive system for ensuring regulatory compliance and managing compliance activities.</p>
                            <div class="product-price">$1,899</div>
                            <a href="#" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Insights - The Success Page -->
    <div id="success" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>The Success</h1>
                <p>Celebrating our achievements and client success stories</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="text-center">
                    <h2>Our Success Stories</h2>
                    <p>Real results for our clients across various industries</p>
                </div>

                <div class="about-content">
                    <div class="about-text">
                        <h3>Tech Startup Growth Strategy</h3>
                        <p>We worked with a promising tech startup to develop and implement a growth strategy that resulted in a 300% increase in revenue over two years. Our team helped them refine their business model, optimize operations, and secure additional funding.</p>
                        <p>The client credited our strategic guidance with helping them navigate critical growth phases and avoid common pitfalls that derail many early-stage companies.</p>
                        <ul>
                            <li>300% revenue growth in 2 years</li>
                            <li>Successful $5M Series A funding round</li>
                            <li>Expansion into 3 new markets</li>
                            <li>25% reduction in operational costs</li>
                        </ul>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1550684848-fac1c5b4e853?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Tech Startup Success">
                    </div>
                </div>

                <div class="about-content" style="flex-direction: row-reverse;">
                    <div class="about-text">
                        <h3>Manufacturing Turnaround</h3>
                        <p>A traditional manufacturing company was facing declining sales and profitability. Our team conducted a comprehensive operational review and implemented efficiency improvements that reduced costs by 22% while maintaining quality standards.</p>
                        <p>We also helped them diversify their product line and enter new markets, resulting in a 15% increase in revenue within the first year of implementation.</p>
                        <ul>
                            <li>22% reduction in operational costs</li>
                            <li>15% revenue growth in first year</li>
                            <li>Expansion into 2 new product categories</li>
                            <li>Improved customer satisfaction scores</li>
                        </ul>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Manufacturing Success">
                    </div>
                </div>

                <div class="about-content">
                    <div class="about-text">
                        <h3>Financial Services Compliance</h3>
                        <p>A financial services firm was struggling with regulatory compliance issues. We developed and implemented a comprehensive compliance framework that addressed all regulatory requirements while streamlining processes.</p>
                        <p>The solution not only resolved their compliance issues but also improved operational efficiency, reducing the time spent on compliance activities by 35%.</p>
                        <ul>
                            <li>100% regulatory compliance</li>
                            <li>35% reduction in compliance process time</li>
                            <li>Improved audit results</li>
                            <li>Enhanced reputation with regulators</li>
                        </ul>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Financial Services Success">
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Insights - Goal Page -->
    <div id="goal" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>Our Goals</h1>
                <p>Our vision for the future and strategic objectives</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="about-content">
                    <div class="about-text">
                        <h2>Strategic Vision</h2>
                        <p>Our primary goal is to be the leading finance and management consulting firm known for delivering transformative solutions that create lasting value for our clients. We aim to achieve this through excellence in service, innovation in approach, and unwavering commitment to client success.</p>
                        <p>We are continuously expanding our expertise and developing new methodologies to address the evolving challenges faced by businesses in today's dynamic economic environment.</p>
                        <p>Our vision is to be the trusted partner that organizations turn to for guidance in navigating complex business challenges and achieving sustainable growth.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Strategic Vision">
                    </div>
                </div>

                <div class="about-content" style="flex-direction: row-reverse;">
                    <div class="about-text">
                        <h2>Growth Objectives</h2>
                        <p>We have set ambitious growth targets for the coming years, focusing on both geographic expansion and service diversification. Our goal is to establish regional offices in key financial centers while developing specialized practices in emerging areas such as digital transformation and sustainability consulting.</p>
                        <p>We are committed to investing in our people and technology to ensure we remain at the forefront of the consulting industry.</p>
                        <p>Our specific growth objectives include:</p>
                        <ul>
                            <li>Expanding to 3 new geographic markets within 5 years</li>
                            <li>Developing 2 new specialized practice areas</li>
                            <li>Increasing our consultant team by 40%</li>
                            <li>Growing client retention rate to 98%</li>
                        </ul>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Growth Objectives">
                    </div>
                </div>

                <div class="about-content">
                    <div class="about-text">
                        <h2>Impact Measurement</h2>
                        <p>We believe in measuring our success by the impact we create for our clients. We have developed a comprehensive framework to track and evaluate the results of our engagements, ensuring we continuously improve our services and deliver maximum value.</p>
                        <p>Our goal is to achieve a minimum 5:1 return on investment for our clients through our consulting engagements, as measured by improved profitability, increased efficiency, or enhanced strategic positioning.</p>
                        <p>We are committed to transparency in our impact measurement and regularly share results and insights with our clients to ensure alignment and continuous improvement.</p>
                    </div>
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&auto=format&fit=crop&w=1500&q=80" alt="Impact Measurement">
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Careers Page -->
    <div id="careers" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>Careers at Gateway</h1>
                <p>Join our team of experts and build a rewarding career in consulting</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="careers-intro">
                    <h2>Why Work With Us</h2>
                    <p>At Gateway Resources, we believe our people are our greatest asset. We're committed to creating an environment where talented professionals can grow, innovate, and make a meaningful impact on our clients' success.</p>
                </div>

                <div class="benefits-grid">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h3>Professional Development</h3>
                            <p>We invest in our employees' growth through continuous learning opportunities, training programs, and mentorship.</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <h3>Collaborative Culture</h3>
                            <p>Join a team that values collaboration, diversity, and inclusion. We believe the best solutions come from working together.</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div>
                            <h3>Impactful Work</h3>
                            <p>Work on challenging projects that make a real difference for clients across various industries and sectors.</p>
                        </div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <h3>Career Growth</h3>
                            <p>Clear career paths and advancement opportunities for high-performing consultants at all levels.</p>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <h2>Current Openings</h2>
                    <p>Explore opportunities to join our team</p>
                </div>

                <div class="jobs-grid">
                    <div class="job-card">
                        <span class="job-type">Full-time</span>
                        <h3>Senior Financial Consultant</h3>
                        <p>We're seeking an experienced financial consultant to lead client engagements and develop strategic financial solutions.</p>
                        <p><strong>Requirements:</strong> 5+ years experience, CFA/CPA preferred, strong analytical skills</p>
                        <p><strong>Location:</strong> New York, NY</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="contact">Apply Now</a>
                    </div>
                    <div class="job-card">
                        <span class="job-type">Full-time</span>
                        <h3>Management Strategist</h3>
                        <p>Join our management consulting team to help clients optimize operations and implement effective business strategies.</p>
                        <p><strong>Requirements:</strong> 3+ years experience, MBA preferred, excellent problem-solving skills</p>
                        <p><strong>Location:</strong> Chicago, IL</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="contact">Apply Now</a>
                    </div>
                    <div class="job-card">
                        <span class="job-type">Internship</span>
                        <h3>Finance Intern</h3>
                        <p>We offer internship opportunities for students interested in gaining hands-on experience in financial consulting.</p>
                        <p><strong>Requirements:</strong> Currently pursuing Finance/Business degree, strong academic record</p>
                        <p><strong>Location:</strong> Remote</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="contact">Apply Now</a>
                    </div>
                    <div class="job-card">
                        <span class="job-type">Full-time</span>
                        <h3>Business Analyst</h3>
                        <p>Help clients make data-driven decisions by analyzing business processes and developing performance metrics.</p>
                        <p><strong>Requirements:</strong> 2+ years experience, strong analytical skills, proficiency in data visualization tools</p>
                        <p><strong>Location:</strong> Boston, MA</p>
                        <a href="#" class="btn btn-outline nav-link" data-page="contact">Apply Now</a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Contact Page -->
    <div id="contact" class="page-content">
        <section class="hero">
            <div class="container">
                <h1>Contact Us</h1>
                <p>Get in touch with our team to discuss how we can help your business</p>
            </div>
        </section>

        <section>
            <div class="container">
                <div class="contact-grid">
                    <div>
                        <div class="contact-info">
                            <h2>Get In Touch</h2>
                            <p>Our team is ready to assist you with any questions about our services or how we can support your business goals.</p>
                            
                            <div class="contact-detail">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h3>Office Address</h3>
                                    <p>123 Business District, Prime Tower<br>City, State 10001</p>
                                </div>
                            </div>
                            
                            <div class="contact-detail">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h3>Phone Number</h3>
                                    <p>+1 (555) 123-4567</p>
                                </div>
                            </div>
                            
                            <div class="contact-detail">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h3>Email Address</h3>
                                    <p>info@gatewayresources.com</p>
                                </div>
                            </div>
                            
                            <div class="contact-detail">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h3>Business Hours</h3>
                                    <p>Monday-Friday: 9am - 5pm<br>Saturday: 10am - 2pm<br>Sunday: Closed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="contact-form">
                            <h2>Send Us a Message</h2>
                            <form>
                                <div class="form-group">
                                    <label for="name">Full Name</label>
                                    <input type="text" id="name" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" id="phone">
                                </div>
                                
                                <div class="form-group">
                                    <label for="service">Service of Interest</label>
                                    <select id="service">
                                        <option value="">Select a service</option>
                                        <option value="financial">Financial Consulting</option>
                                        <option value="management">Management Consulting</option>
                                        <option value="analytics">Business Analytics</option>
                                        <option value="risk">Risk Management</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="message">Message</label>
                                    <textarea id="message" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.9663095343008!2d-74.004258724266!3d40.74076987932881!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259bf5c8eef01%3A0x41c84c6d5df0b1e1!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1685480000000!5m2!1sen!2s" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h3>Gateway Resources</h3>
                    <p>Premium finance and management consulting firm dedicated to driving business transformation and growth.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#" class="nav-link" data-page="home">Home</a></li>
                        <li><a href="#" class="nav-link" data-page="company">About Us</a></li>
                        <li><a href="#" class="nav-link" data-page="services">Services</a></li>
                        <li><a href="#" class="nav-link" data-page="success">Insights</a></li>
                        <li><a href="#" class="nav-link" data-page="careers">Careers</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#" class="nav-link" data-page="services">Financial Consulting</a></li>
                        <li><a href="#" class="nav-link" data-page="services">Management Strategy</a></li>
                        <li><a href="#" class="nav-link" data-page="services">Business Analytics</a></li>
                        <li><a href="#" class="nav-link" data-page="services">Risk Management</a></li>
                        <li><a href="#" class="nav-link" data-page="services">Investment Advisory</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Business District, City</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@gatewayresources.com</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Gateway Resource and Business School LTD. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Team member data
        const teamMembers = {
            'john-smith': {
                name: 'MOHAMMED IBRAHIM JEGA ',
                role: 'Chairman',
                position: 'Chairman/Director',
                email: 'jega@gatewayresources.com',
                phone: '+1 (555) 123-4567',
                department: 'Executive Leadership',
                education: 'MBA, Harvard Business School',
                bio: 'John founded Gateway Resources in 2008 with a vision to provide strategic financial guidance to businesses of all sizes. With over 20 years of experience in financial consulting, John has helped numerous organizations navigate complex financial challenges and achieve sustainable growth. He is a certified financial analyst and regularly speaks at industry conferences.',
                background: 'Prior to founding Gateway Resources, John held senior positions at several Fortune 500 companies, where he led financial transformation initiatives and developed strategic financial plans. He has extensive experience in corporate finance, investment strategy, and business development.',
                expertise: ['Financial Strategy', 'Corporate Finance', 'Business Transformation', 'Leadership Development', 'Investment Planning']
            },
            'emily-johnson': {
                name: 'Emily Johnson',
                role: 'Managing Director',
                position: 'Managing Director - Operations',
                email: 'emily.johnson@gatewayresources.com',
                phone: '+1 (555) 123-4568',
                department: 'Operations',
                education: 'MBA, Stanford Graduate School of Business',
                bio: 'Emily brings 15 years of experience in strategic management and operations consulting to Gateway Resources. Prior to joining our team, she held senior positions at several Fortune 500 companies, where she led large-scale transformation initiatives. Emily specializes in operational efficiency, process optimization, and change management.',
                background: 'Emily has worked with organizations across various industries, including technology, healthcare, and manufacturing. She has a proven track record of helping companies improve operational performance and achieve sustainable growth.',
                expertise: ['Operations Management', 'Process Optimization', 'Change Management', 'Strategic Planning', 'Performance Improvement']
            },
            'robert-chen': {
                name: 'Robert Chen',
                role: 'Senior Financial Advisor',
                position: 'Senior Partner - Financial Services',
                email: 'robert.chen@gatewayresources.com',
                phone: '+1 (555) 123-4569',
                department: 'Financial Advisory',
                education: 'CFA, MBA Wharton School of Business',
                bio: 'Robert is a seasoned financial advisor with expertise in investment strategies, risk management, and wealth preservation. He has helped hundreds of clients navigate volatile markets and achieve their financial goals. Robert is a CFA charterholder and regularly contributes to financial publications and industry conferences.',
                background: 'With over 18 years of experience in financial services, Robert has worked with both individual investors and institutional clients. He has a deep understanding of market dynamics and investment strategies across various asset classes.',
                expertise: ['Investment Strategy', 'Risk Management', 'Wealth Preservation', 'Portfolio Optimization', 'Financial Planning']
            },
            'sarah-williams': {
                name: 'Sarah Williams',
                role: 'Operations Director',
                position: 'Director of Operations',
                email: 'sarah.williams@gatewayresources.com',
                phone: '+1 (555) 123-4570',
                department: 'Operations',
                education: 'MS in Industrial Engineering, MIT',
                bio: 'Sarah is an operations expert with over 12 years of experience in process optimization and efficiency improvement. She specializes in helping organizations streamline operations, reduce costs, and improve quality.',
                background: 'Prior to joining Gateway Resources, Sarah worked as a management consultant at a leading consulting firm, where she led operations improvement projects for clients across various industries.',
                expertise: ['Process Optimization', 'Supply Chain Management', 'Quality Control', 'Operational Efficiency', 'Performance Metrics']
            },
            'michael-brown': {
                name: 'Michael Brown',
                role: 'Head of Risk Management',
                position: 'Senior Risk Management Partner',
                email: 'michael.brown@gatewayresources.com',
                phone: '+1 (555) 123-4571',
                department: 'Risk Management',
                education: 'JD, Harvard Law School',
                bio: 'Michael is a risk management expert with extensive experience in regulatory compliance and risk mitigation. He helps organizations identify, assess, and manage risks across their operations.',
                background: 'Michael previously worked as a regulatory compliance officer at a major financial institution, where he developed and implemented compliance programs and risk management frameworks.',
                expertise: ['Risk Assessment', 'Regulatory Compliance', 'Internal Controls', 'Risk Mitigation', 'Audit Preparation']
            },
            'lisa-garcia': {
                name: 'Lisa Garcia',
                role: 'Client Relations Director',
                position: 'Director of Client Relations',
                email: 'lisa.garcia@gatewayresources.com',
                phone: '+1 (555) 123-4572',
                department: 'Client Services',
                education: 'MBA, Kellogg School of Management',
                bio: 'Lisa is a client relations expert with over 15 years of experience in building and maintaining client relationships. She specializes in understanding client needs and ensuring delivery of exceptional service.',
                background: 'Lisa has worked in client relations roles at several professional services firms, where she developed and implemented client engagement strategies and satisfaction measurement systems.',
                expertise: ['Client Relationship Management', 'Account Management', 'Customer Satisfaction', 'Service Delivery', 'Client Retention']
            }
        };

        // Simple JavaScript for page navigation
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const pageContents = document.querySelectorAll('.page-content');
            const hamburger = document.querySelector('.hamburger');
            const nav = document.querySelector('nav ul');
            
            // Function to show a specific page
            function showPage(pageId) {
                pageContents.forEach(page => {
                    page.classList.remove('active');
                });
                document.getElementById(pageId).classList.add('active');
                
                // Scroll to top
                window.scrollTo(0, 0);
                
                // Update URL hash
                window.location.hash = pageId;
                
                // Close mobile menu if open
                if (nav.classList.contains('show')) {
                    nav.classList.remove('show');
                }
            }
            
            // Add click event to all navigation links
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const pageId = this.getAttribute('data-page');
                    if (pageId) {
                        showPage(pageId);
                    }
                });
            });
            
            // Check URL hash on load
            if (window.location.hash) {
                const pageId = window.location.hash.substring(1);
                showPage(pageId);
            }
            
            // Hamburger menu functionality
            hamburger.addEventListener('click', function() {
                nav.classList.toggle('show');
            });
            
            // Sticky header
            window.addEventListener('scroll', function() {
                const header = document.querySelector('header');
                if (window.scrollY > 100) {
                    header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
                    header.style.padding = '10px 0';
                } else {
                    header.style.boxShadow = 'none';
                    header.style.padding = '15px 0';
                }
            });
            
            // Team member click handling
            document.querySelectorAll('.team-member').forEach(member => {
                member.addEventListener('click', function() {
                    const memberId = this.getAttribute('data-member');
                    const memberData = teamMembers[memberId];
                    
                    if (memberData) {
                        // Update team member page with data
                        document.getElementById('member-name').textContent = memberData.name;
                        document.getElementById('member-role').textContent = memberData.role;
                        document.getElementById('member-position').textContent = memberData.position;
                        document.getElementById('member-email').textContent = memberData.email;
                        document.getElementById('member-phone').textContent = memberData.phone;
                        document.getElementById('member-department').textContent = memberData.department;
                        document.getElementById('member-education').textContent = memberData.education;
                        document.getElementById('member-bio').innerHTML = `<p>${memberData.bio}</p>`;
                        document.getElementById('member-background').innerHTML = `<p>${memberData.background}</p>`;
                        
                        // Update expertise list
                        const expertiseList = document.getElementById('member-expertise');
                        expertiseList.innerHTML = '';
                        memberData.expertise.forEach(expertise => {
                            const li = document.createElement('li');
                            li.textContent = expertise;
                            expertiseList.appendChild(li);
                        });
                        
                        // Update photo
                        document.getElementById('member-photo').src = this.querySelector('img').src;
                        
                        // Show team member page
                        showPage('team-member');
                    }
                });
            });
        });
    </script>
</body>
</html>