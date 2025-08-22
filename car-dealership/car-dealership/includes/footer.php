<footer class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <!-- Company Info -->
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="mb-4"><i class="fas fa-car me-2"></i>Car Dealership</h5>
                <p>Providing quality second-hand cars at competitive prices. Our commitment is to offer reliable vehicles and exceptional customer service.</p>
                <div class="social-icons mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Home</a></li>
                    <li class="mb-2"><a href="index.php#cars" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Cars</a></li>
                    <li class="mb-2"><a href="index.php#about" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>About Us</a></li>
                    <li class="mb-2"><a href="index.php#contact" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Contact</a></li>
                    <li><a href="login.php" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Login/Register</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-md-4">
                <h5 class="mb-4">Contact Us</h5>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2"></i>123 Dealership Street, City, Country</li>
                    <li class="mb-3"><i class="fas fa-phone me-2"></i>+1 234 567 8900</li>
                    <li class="mb-3"><i class="fas fa-envelope me-2"></i>info@cardealership.com</li>
                    <li><i class="fas fa-clock me-2"></i>Mon-Sat: 9:00 AM - 6:00 PM</li>
                </ul>
            </div>
        </div>
        
        <hr class="my-4 bg-light">
        
        <!-- Copyright -->
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Car Dealership. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
                <a href="#" class="text-white text-decoration-none">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- AOS Animation Library -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
<?php if (isset($include_validation_js) && $include_validation_js): ?>
<script src="assets/js/validation.js"></script>
<?php endif; ?>
</body>
</html>
