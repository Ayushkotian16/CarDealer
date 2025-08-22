<?php
session_start();
// Include database connection
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
// Set page title and current page for header
$page_title = "Welcome to Car Dealership";
$current_page = "home";

// Get featured and all cars
$featured_cars = get_all_cars(mysqli: $mysqli, limit: 3, offset: 0);
$all_cars = get_all_cars(mysqli: $mysqli, limit: 6, offset: 0);

// Get car makes for filter
$car_makes = get_car_makes(mysqli: $mysqli);

// Include header
include 'includes/header.php';
?>
<!-- Hero Section -->
 <!DOCTYPE html>
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
/* Combined CSS from styles.css, login_register.css, and page_styles.css */

/* Flipkart Inspired Global Stylesheet for Car Dealership Website */
/* Combined CSS from styles.css, login_register.css, and page_styles.css */

/* Flipkart Inspired Global Stylesheet for Car Dealership Website */
:root {
    --primary-color: #2874f0;
    --secondary-color: #fbbc04;
    --accent-color: #fb641b;
    --background-color: #f1f3f6;
    --text-color: #212121;
    --light-text-color: #878787;
    --border-radius: 4px;
    --box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

/* Base Styles */
body {
    font-family: 'Roboto', Arial, sans-serif;
    line-height: 1.6;
    color: var(--text-color);
    background-color: var(--background-color);
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    overflow-x: hidden;
}

/* Typography */
h1,
h2,
h3,
h4,
h5,
h6 {
    color: var(--text-color);
    font-weight: 500;
    margin-bottom: 1rem;
}

p {
    color: var(--light-text-color);
    margin-bottom: 1.2rem;
}

a {
    color: var(--primary-color);
    text-decoration: none;
    transition: color 0.3s ease-in-out;
}

a:hover {
    color: #00498e;
    text-decoration: underline;
}

/* Buttons */
.btn {
    display: inline-block;
    padding: 0.8rem 1.5rem;
    font-size: 1rem;
    font-weight: 500;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    cursor: pointer;
    border: 1px solid transparent;
    border-radius: var(--border-radius);
    transition: all 0.3s ease-in-out;
    box-shadow: var(--box-shadow);
}

.btn-primary {
    background-color: var(--primary-color);
    color: #fff;
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: #00498e;
    border-color: #00498e;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transform: translateY(-2px);
}

.btn-outline-primary {
    color: var(--primary-color);
    border-color: var(--primary-color);
    background-color: transparent;
}

.btn-outline-primary:hover {
    background-color: #eaf3ff;
    color: #00498e;
    border-color: #00498e;
}

.btn-lg {
    padding: 1rem 2rem;
    font-size: 1.2rem;
}

/* Sections and Containers */
section {
    padding: 4rem 0;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

.row {
    display: flex;
    flex-wrap: wrap;
    margin-left: -1rem;
    margin-right: -1rem;
}

.col-md-4 {
    width: calc(33.333333% - 2rem);
    margin-left: 1rem;
    margin-right: 1rem;
    margin-bottom: 2rem;
}

.col-lg-6 {
    width: calc(50% - 2rem);
    margin-left: 1rem;
    margin-right: 1rem;
    margin-bottom: 2rem;
}

.col-lg-10 {
    width: calc(83.333333% - 2rem);
    margin-left: 1rem;
    margin-right: 1rem;
}

.col-12 {
    width: calc(100% - 2rem);
    margin-left: 1rem;
    margin-right: 1rem;
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .col-md-4,
    .col-lg-6,
    .col-lg-10 {
        width: calc(100% - 2rem);
    }
}

/* Hero Section */
.hero-section {
    position: relative;
    height: 70vh;
    background-color: #343a40;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.7;
    animation: zoomIn 1s ease-out forwards;
}

@keyframes zoomIn {
    from {
        transform: scale(1.1);
    }

    to {
        transform: scale(1);
    }
}

.hero-content {
    position: relative;
    text-align: center;
    animation: fadeInDown 1s ease-out forwards;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-content h1 {
    font-size: 3rem;
    margin-bottom: 1.5rem;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.hero-content .lead {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}

/* Filter Section */
.filter-section {
    background-color: #fff;
    padding: 2rem;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    margin-bottom: 2rem;
    animation: slideInUp 0.5s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.filter-section h3 {
    text-align: center;
    margin-bottom: 1.5rem;
    color: var(--text-color);
}

.filter-section .row.g-3 > div {
    margin-bottom: 1rem;
}

@media (min-width: 768px) {
    .filter-section .row.g-3 {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .filter-section .row.g-3 > div {
        flex: 1;
        margin-right: 1rem;
        margin-bottom: 0;
    }

    .filter-section .row.g-3 > div:last-child {
        margin-right: 0;
    }
}

.filter-section .form-label {
    font-weight: bold;
    color: var(--light-text-color);
    margin-bottom: 0.5rem;
}

.filter-section .form-select {
    display: block;
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    line-height: 1.5;
    color: var(--text-color);
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: var(--border-radius);
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.filter-section .form-select:focus {
    border-color: var(--primary-color);
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(40, 116, 240, 0.25);
}

/* Car Cards */
.car-card {
    background-color: #fff;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    overflow: hidden;
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    display: flex;
    flex-direction: column;
    margin-bottom: 2rem; /* Added margin for spacing */
}

.car-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
}

.car-image {
    height: 220px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    border-top-left-radius: var(--border-radius);
    border-top-right-radius: var(--border-radius);
    transition: transform 0.4s ease;
}

.car-card:hover .car-image {
    transform: scale(1.05);
}

.card-body {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.card-title {
    font-size: 1.5rem;
    font-weight: 500;
    margin-bottom: 0.75rem;
    color: var(--text-color);
}

.car-price {
    font-size: 1.2rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
    font-weight: bold;
}

.car-features {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-bottom: 1rem;
    color: var(--light-text-color);
    font-size: 0.9rem;
}

.car-feature {
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.car-feature i {
    color: var(--primary-color);
}

/* Why Choose Us Section */
.why-choose-us .card {
    border: none;
    box-shadow: var(--box-shadow);
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    height: 100%;
    border-radius: var(--border-radius);
}

.why-choose-us .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
}

.why-choose-us .card-body {
    text-align: center;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    height: 100%;
}

.why-choose-us .fs-1 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
}

.why-choose-us .card-title {
    font-size: 1.3rem;
    margin-bottom: 0.75rem;
    color: var(--text-color);
    font-weight: 500;
}

/* Testimonials Section */
.testimonial {
    background-color: #fff;
    padding: 1.5rem;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    margin-bottom: 1.5rem;
    animation: fadeIn 0.8s ease-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

.testimonial-content {
    font-style: italic;
    color: var(--light-text-color);
    margin-bottom: 1rem;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.testimonial-author-info h5 {
    font-size: 1.1rem;
    font-weight: 500;
    color: var(--text-color);
    margin-bottom: 0.2rem;
}

.testimonial-author-info p {
    font-size: 0.9rem;
    color: var(--light-text-color);
    margin-bottom: 0;
}

/* About Section */
.about-section {
    background-color: var(--background-color);
}

.about-section .about-image {
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    margin-bottom: 1.5rem;
    animation: slideInLeft 0.8s ease-out;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.about-section h2 {
    margin-bottom: 1.5rem;
}

.about-section .lead {
    font-size: 1.1rem;
    color: var(--light-text-color);
    margin-bottom: 1rem;
}

/* Contact Section */
.contact-section {
    background-color: #fff;
}

.contact-form .form-label {
    font-weight: bold;
    color: var(--light-text-color);
    margin-bottom: 0.5rem;
}

.contact-form .form-control {
    display: block;
    width: 100%;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    line-height: 1.5;
    color: var(--text-color);
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: var(--border-radius);
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.contact-form .form-control:focus {
    border-color: var(--primary-color);
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(40, 116, 240, 0.25);
}

.contact-form button {
    margin-top: 1.5rem;
    animation: pulse 1.5s infinite alternate;
}

@keyframes pulse {
    0% {
        transform: scale(1);
    }

    100% {
        transform: scale(1.05);
    }
}

.contact-info .card {
    border: none;
    box-shadow: var(--box-shadow);
    border-radius: var(--border-radius);
    animation: slideInRight 0.8s ease-out;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}
</style>
 </head>
 <body>
<section class="hero-section">
    <div class="hero-background" style="background-image: url('https://images.unsplash.com/photo-1683728960304-4e0c299359bf');"></div>
    <div class="container hero-content">
        <div data-aos="fade-up" data-aos-delay="100">
            <h1>Find Your Perfect Car</h1>
            <p class="lead">Browse our collection of quality second-hand cars. We offer competitive prices, financing options, and guaranteed satisfaction.</p>
            <a href="#cars" class="btn btn-primary btn-lg">View Our Collection</a>
        </div>
    </div>
</section>

<!-- Quick Search -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="filter-section" data-aos="fade-up">
                    <h3 class="text-center mb-4">Find Your Ideal Car</h3>
                    <form action="index.php#cars" method="GET">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="filterMake" class="form-label">Make</label>
                                <select class="form-select" id="filterMake" name="make">
                                    <option value="">All Makes</option>
                                    <?php foreach ($car_makes as $make): ?>
                                        <option value="<?php echo htmlspecialchars(string: $make); ?>"><?php echo htmlspecialchars($make); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filterModel" class="form-label">Model</label>
                                <select class="form-select" id="filterModel" name="model">
                                    <option value="">All Models</option>
                                    <!-- Models will be populated via JavaScript -->
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filterPrice" class="form-label">Max Price</label>
                                <select class="form-select" id="filterPrice" name="price_max">
                                    <option value="">No Limit</option>
                                    <option value="10000">Up to $10,000</option>
                                    <option value="20000">Up to $20,000</option>
                                    <option value="30000">Up to $30,000</option>
                                    <option value="40000">Up to $40,000</option>
                                    <option value="50000">Up to $50,000</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filterYear" class="form-label">Min Year</label>
                                <select class="form-select" id="filterYear" name="year_min">
                                    <option value="">Any Year</option>
                                    <?php for ($i = date(format: "Y"); $i >= 2000; $i--): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn btn-primary px-4 py-2">Search Cars</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Cars -->


<!-- Why Choose Us -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Why Choose Us</h2>
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="fs-1 text-primary mb-3">
                            <i class="fas fa-car"></i>
                        </div>
                        <h5 class="card-title">Quality Vehicles</h5>
                        <p class="card-text">All our vehicles undergo a comprehensive inspection to ensure they meet our high standards.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="fs-1 text-primary mb-3">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h5 class="card-title">Competitive Pricing</h5>
                        <p class="card-text">We offer some of the most competitive prices in the market, providing value for your money.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="fs-1 text-primary mb-3">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5 class="card-title">Excellent Service</h5>
                        <p class="card-text">Our dedicated team is committed to providing exceptional customer service before and after your purchase.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- All Cars Section -->
<section id="cars" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Our Collection</h2>
        
        <?php
// Process any filter parameters
$filters = [];
if (!empty($_GET['make'])) $filters['make'] = $_GET['make'];
if (!empty($_GET['model'])) $filters['model'] = $_GET['model'];
if (!empty($_GET['price_max'])) $filters['price_max'] = $_GET['price_max'];
if (!empty($_GET['price_min'])) $filters['price_min'] = $_GET['price_min'];
if (!empty($_GET['year_max'])) $filters['year_max'] = $_GET['year_max'];
if (!empty($_GET['year_min'])) $filters['year_min'] = $_GET['year_min'];

// Get filtered cars
$all_cars = get_all_cars(mysqli: $mysqli, limit: 6, offset: 0, filters: $filters);
$total_cars = count_total_cars(mysqli: $mysqli, filters: $filters);
        ?>
        
        <?php if (!empty($filters)): ?>
            <div class="alert alert-info" data-aos="fade-up">
                Showing filtered results. <a href="index.php#cars">Clear filters</a>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <?php if (empty($all_cars)): ?>
                <div class="col-12 text-center">
                    <p>No cars match your search criteria. <a href="index.php#cars">Clear filters</a> to see all available cars.</p>
                </div>
            <?php else: ?>
                <?php foreach ($all_cars as $car): ?>
                    <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $delay = 100 * array_search($car, $all_cars); ?>">
                        <div class="car-card">
                            <div class="car-image" style="background-image: url('<?php echo !empty($car['image']) ? htmlspecialchars($car['image']) : 'https://images.unsplash.com/photo-1465805139202-a644e217f00e'; ?>');"></div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']); ?></h5>
                                <div class="car-price"><?php echo format_price($car['price']); ?></div>
                                <div class="car-features">
                                    <div class="car-feature">
                                        <i class="fas fa-road"></i> <?php echo number_format($car['mileage']); ?> mi
                                    </div>
                                    <div class="car-feature">
                                        <i class="fas fa-gas-pump"></i> <?php echo htmlspecialchars($car['fuel_type']); ?>
                                    </div>
                                    <div class="car-feature">
                                        <i class="fas fa-cog"></i> <?php echo htmlspecialchars($car['transmission']); ?>
                                    </div>
                                </div>
                                <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-primary w-100 mt-3">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if ($total_cars > 6): ?>
            <div class="text-center mt-4" data-aos="fade-up">
                <a href="all_cars.php" class="btn btn-outline-primary">Load More Cars</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">What Our Customers Say</h2>
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial">
                    <div class="testimonial-content">
                        <p>"I purchased a car from this dealership last month and I'm extremely satisfied with both the vehicle and the service I received. The staff was knowledgeable and helped me find exactly what I was looking for."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="testimonial-author-info">
                            <h5>John D.</h5>
                            <p>Purchased a Toyota Camry</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial">
                    <div class="testimonial-content">
                        <p>"The rental process was smooth and hassle-free. The car was in excellent condition and exactly as described. I will definitely be using their services again in the future."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="testimonial-author-info">
                            <h5>Sarah M.</h5>
                            <p>Rented a Honda Civic</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="testimonial">
                    <div class="testimonial-content">
                        <p>"I've bought several cars over the years, but this was by far the best experience I've had. The pricing was transparent and fair, and the after-sale service has been exceptional."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="testimonial-author-info">
                            <h5>Michael R.</h5>
                            <p>Purchased a BMW 3 Series</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="about-image" style="background-image: url('https://images.unsplash.com/photo-1471977360223-d8cc63cec57c');"></div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="mb-4">About Our Dealership</h2>
                <p class="lead">We're dedicated to providing quality second-hand cars at competitive prices.</p>
                <p>With over 15 years of experience in the automotive industry, our dealership has built a reputation for honesty, quality, and customer satisfaction. We carefully select each vehicle in our inventory to ensure it meets our high standards.</p>
                <p>Our team of experienced professionals is committed to helping you find the perfect car for your needs and budget. We offer comprehensive services including financing options, extended warranties, and after-sale support.</p>
                <div class="mt-4">
                    <a href="#contact" class="btn btn-primary me-2">Contact Us</a>
                    <a href="#cars" class="btn btn-outline-primary">View Our Cars</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Contact Us</h2>
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="contact-form">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="mb-4">Get In Touch</h4>
                        <div class="d-flex mb-3">
                            <div class="me-3 text-primary">
                                <i class="fas fa-map-marker-alt fa-2x"></i>
                            </div>
                            <div>
                                <h5>Visit Us</h5>
                                <p class="mb-0">123 Dealership Street, City, Country</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="me-3 text-primary">
                                <i class="fas fa-phone fa-2x"></i>
                            </div>
                            <div>
                                <h5>Call Us</h5>
                                <p class="mb-0">+1 234 567 8900</p>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="me-3 text-primary">
                                <i class="fas fa-envelope fa-2x"></i>
                            </div>
                            <div>
                                <h5>Email Us</h5>
                                <p class="mb-0">info@cardealership.com</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="me-3 text-primary">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div>
                                <h5>Our Hours</h5>
                                <p class="mb-0">Mon-Sat: 9:00 AM - 6:00 PM</p>
                                <p class="mb-0">Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
        </body>
        </html>