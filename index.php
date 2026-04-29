<?php
 
session_start();
require 'db.php';

if(isset($_REQUEST['submit'])){
    
    if(($_REQUEST['full_name']== "") || ($_REQUEST['email'] == "" ) || ($_REQUEST['password'] == "")){
        echo "All fields are required.";
    } else {
        $fullname = $_REQUEST['full_name'];
        $email = $_REQUEST['email'];
        $password = $_REQUEST['password'];
        $sql = "INSERT INTO users (full_name,email,password) VALUES ('$fullname','$email','$password')";
        if($conn->query($sql) === TRUE){
            echo "Record added";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
if ($conn->connect_error) {
    die('connection failed');
}
echo "connected <hr> ";
?> 

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitPro | Online Fitness Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="project.js"></script>
    <link rel="stylesheet" href="Trainer-profile.html">
</head>

<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <h1>Fit<span>Pro</span></h1>
                </div>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#classes">Classes</a></li>
                    <li><a href="#trainers">Trainers</a></li>
                    <li><a href="#schedule">Schedule</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>  
                <ul class="nav-links">        
    <?php if (isset($_SESSION['user'])): ?>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
        <?php else: ?>
            <li><a href="user_dashboard.php">User Dashboard</a></li>
        <?php endif; ?>
    <?php endif; ?>
</ul>

                 
                <div class="auth-buttons">
                    <button id="login-btn" class="btn btn-outline"><a href="login.php">Login</a></button>
                    <button id="signup-btn" class="btn btn-primary"><a href="signup.php">Sign up</a></button>
                </div>
                <div class="hamburger">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Build Your <span>Dream Body</span></h2>
                <p>Book personal training sessions and fitness classes with top trainers.</p>
                <button id="book-now-btn" class="btn btn-primary btn-large">Book Now</button>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1534258936925-c58bed479fcb?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="Bodybuilder lifting weights">
            </div>
        </div>
    </section>

    <!-- Classes Section -->
    <section id="classes" class="classes-section">
        <div class="container">
            <h2 class="section-title">Our Classes</h2>
            <div class="classes-grid">
                <div class="class-card">
                    <img src="download (1).jpg" Weightlifting>
                    <h3>Weightlifting</h3>
                    <p>Build strength and muscle with expert coaching.</p>
                    <button class="btn btn-outline book-class-btn" data-class="weightlifting">Book Now</button>
                </div>
                <div class="class-card">
                    <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" alt="CrossFit">
                    <h3>CrossFit</h3>
                    <p>High-intensity functional training for all levels.</p>
                    <button class="btn btn-outline book-class-btn" data-class="crossfit">Book Now</button>
                </div>
                <div class="class-card">
                    <img src="https://images.unsplash.com/photo-1545205597-3d9d02c29597?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" alt="Yoga">
                    <h3>Yoga</h3>
                    <p>Improve flexibility and mental focus.</p>
                    <button class="btn btn-outline book-class-btn" data-class="yoga">Book Now</button>
                </div>
                <div class="class-card">
                    <img src="download.jpg" HIIT>
                    <h3>HIIT</h3>
                    <p>Burn fat fast with high-intensity interval training.</p>
                    <button class="btn btn-outline book-class-btn" data-class="hiit">Book Now</button>
                </div>
            </div>
        </div>
    </section>
    <section id="trainers" class="trainers-section">
        <div class="container">
            <h2 class="section-title">Meet Our Trainers</h2>
            <div class="trainers-grid">
                <div class="trainer-card">
                    <img src="https://images.unsplash.com/photo-1545167622-3a6ac756afa4?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Trainer John">
                    <h3>John Carter</h3>
                    <a href="John.php" class="btn btn-outline">View Profile</a>
                    <p class="specialty">Bodybuilding Coach</p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span>4.7</span>
                    </div>
                </div>
                <div class="trainer-card">
                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Trainer Sarah">
                    <h3>Sarah Miller</h3>
                    <a href="sarah.php" class="btn btn-outline">View Profile</a>

                    <p class="specialty">CrossFit Expert</p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span>5.0</span>
                    </div>

                </div>
                <div class="trainer-card">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Trainer Mike">
                    <h3>Mike Rodriguez</h3>
                    <a href="Mike.php" class="btn btn-outline">View Profile</a>

                    <p class="specialty">HIIT Specialist</p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                        <span>4.2</span>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section id="schedule" class="schedule-section">
        <div class="container">
            <h2 class="section-title">Class Schedule</h2>
            <div class="schedule-controls">
                <button id="prev-week" class="btn btn-outline"><i class="fas fa-chevron-left"></i></button>
                <h3 id="week-display">This Week</h3>
                <button id="next-week" class="btn btn-outline"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="schedule-table">
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Monday</th>
                            <th>Tuesday</th>
                            <th>Wednesday</th>
                            <th>Thursday</th>
                            <th>Friday</th>
                            <th>Saturday</th>
                            <th>Sunday</th>
                        </tr>
                    </thead>
                    <tbody id="schedule-body">
                        <!-- Filled by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Get in Touch</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Kaleem Gym Club,Main Road Jauhrabad</p>
                    <p><i class="fas fa-phone"></i> 0314-7887900</p>
                    <p><i class="fas fa-envelope"></i> info@fitpro.com</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="contact-form">
                    <form id="contact-form">
                        <div class="form-group">
                            <input type="text" id="name" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" id="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <textarea id="message" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <h3>About FitPro</h3>
                    <p>Book fitness classes and personal training sessions with the best trainers in the city.</p>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#classes">Classes</a></li>
                        <li><a href="#trainers">Trainers</a></li>
                        <li><a href="#schedule">Schedule</a></li>
                        <li><a href="#contact">Contact</a></li>
                        
                   
                    </ul>
                </div>
                <div class="footer-subscribe">
                    <h3>Subscribe</h3>
                    <p>Get the latest fitness tips and offers.</p>
                    <form id="subscribe-form">
                        <input type="email" placeholder="Your Email" required>
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 FitPro. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Modals -->
    <div id="login-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Login</h2>
            <form id="login-form">
                <div class="form-group">
                    <input type="email" id="login-email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" id="login-password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <p class="form-footer">Don't have an account? <a href="#" id="show-signup">Sign up</a></p>
            </form>
        </div>
    </div>

    <div id="signup-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Sign Up</h2>
            <form id="signup-form" method="POST" action="index.php">
                <div class="form-group">
                    <input type="text" id="signup-name" name="full_name" placeholder="Full Name" required>
                </div>
                <div class="form-group">
                    <input type="email" id="signup-email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" id="signup-password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <input type="password" id="signup-confirm" placeholder="Confirm Password" required>
                </div>
                <button type="submit" class="btn btn-primary" name="submit">Sign Up</button>
                <p class="form-footer">Already have an account? <a href="#" id="show-login">Login</a></p>
            </form>
        </div>
    </div>

    <div id="booking-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2 id="booking-title">Book a Class</h2>
            <form id="booking-form">
                <div class="form-group">
                    <label for="booking-class">Class</label>
                    <select id="booking-class" required>
                        <option value="">Select a class</option>
                        <option value="weightlifting">Weightlifting</option>
                        <option value="crossfit">CrossFit</option>
                        <option value="yoga">Yoga</option>
                        <option value="hiit">HIIT</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="booking-trainer">Trainer</label>
                    <select id="booking-trainer" required>
                        <option value="">Select a trainer</option>
                        <option value="john">John Carter</option>
                        <option value="sarah">Sarah Miller</option>
                        <option value="mike">Mike Rodriguez</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="booking-date">Date</label>
                    <input type="date" id="booking-date" required>
                </div>
                <div class="form-group">
                    <label for="booking-time">Time</label>
                    <select id="booking-time" required>
                        <option value="">Select a time</option>
                        <option value="morning">Morning (6-9 AM)</option>
                        <option value="late-morning">Late Morning (9-12 PM)</option>
                        <option value="afternoon">Afternoon (12-3 PM)</option>
                        <option value="evening">Evening (3-6 PM)</option>
                        <option value="night">Night (6-9 PM)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Confirm Booking</button>
            </form>
        </div>
    </div>

    <div id="success-modal" class="modal">
        <div class="modal-content success-content">
            <span class="close-modal">&times;</span>
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Booking Confirmed!</h2>
            <p id="success-message">Your class has been successfully booked.</p>
            <button class="btn btn-primary close-success">Done</button>
        </div>
    </div>
</body>

</html>