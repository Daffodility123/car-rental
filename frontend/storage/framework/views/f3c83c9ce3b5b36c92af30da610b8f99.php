<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Car Rental'); ?> - JE CEBU TOUR</title>
    <link rel="icon" type="image/jpeg" href="<?php echo e(asset('images/car1.jpg')); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        .gradient-orange {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffcc00 100%);
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #ff6b35 0%, #ffcc00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 107, 53, 0.3);
        }
        
        .nav-link:hover {
            color: #ff6b35;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #f7931e 0%, #ffcc00 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 107, 53, 0.4);
        }
        
        .hero-bg {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        }
        
        .logo-circle {
            background: linear-gradient(135deg, #ff6b35 0%, #ffcc00 100%);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <!-- Header -->
    <header class="bg-gray-900/95 backdrop-blur-md fixed w-full z-50 border-b border-gray-800">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-3">
                    <img src="<?php echo e(asset('images/car1.jpg')); ?>" alt="JE CEBU TOUR Logo" class="logo-circle object-cover">
                    <div>
                        <h1 class="text-xl font-bold text-gradient">JE CEBU</h1>
                        <p class="text-xs text-orange-400 tracking-wider">TOUR</p>
                    </div>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo e(route('home')); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">Home</a>
                    <a href="<?php echo e(route('about')); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">About</a>
                    <a href="<?php echo e(route('cars.index')); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">Cars</a>
                    <a href="<?php echo e(route('booking.create', ['carId' => 1])); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">Book Now</a>
                    <a href="<?php echo e(route('team')); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">Team</a>
                    <a href="<?php echo e(route('contact.index')); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">Contact</a>
                    
                    <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn-primary px-6 py-2 rounded-full text-white font-semibold">Login</a>
                    <?php else: ?>
                        <div class="flex items-center space-x-4">
                            <a href="<?php echo e(route('booking.my')); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">My Bookings</a>
                            <?php if(auth()->user()->isAdmin()): ?>
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link text-gray-300 hover:text-orange-400 transition">Admin</a>
                            <?php endif; ?>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="text-gray-300 hover:text-orange-400 transition">Logout</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4 border-t border-gray-800 pt-4">
                <div class="flex flex-col space-y-4">
                    <a href="<?php echo e(route('home')); ?>" class="text-gray-300 hover:text-orange-400 transition">Home</a>
                    <a href="<?php echo e(route('about')); ?>" class="text-gray-300 hover:text-orange-400 transition">About</a>
                    <a href="<?php echo e(route('cars.index')); ?>" class="text-gray-300 hover:text-orange-400 transition">Cars</a>
                    <a href="<?php echo e(route('booking.create', ['carId' => 1])); ?>" class="text-gray-300 hover:text-orange-400 transition">Book Now</a>
                    <a href="<?php echo e(route('team')); ?>" class="text-gray-300 hover:text-orange-400 transition">Team</a>
                    <a href="<?php echo e(route('contact.index')); ?>" class="text-gray-300 hover:text-orange-400 transition">Contact</a>
                    <?php if(auth()->guard()->guest()): ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn-primary px-6 py-2 rounded-full text-white font-semibold text-center">Login</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('booking.my')); ?>" class="text-gray-300 hover:text-orange-400 transition">My Bookings</a>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-300 hover:text-orange-400 transition">Admin</a>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="text-gray-300 hover:text-orange-400 transition">Logout</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="pt-20">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 mt-16">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Logo & Description -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="logo-circle">
                            <i class="fas fa-car text-white text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gradient">JE CEBU</h3>
                            <p class="text-xs text-orange-400 tracking-wider">TOUR</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm">Your trusted travel partner in Cebu. Safe, reliable, and affordable car rentals for your adventures.</p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-orange-400">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="<?php echo e(route('home')); ?>" class="text-gray-400 hover:text-orange-400 transition">Home</a></li>
                        <li><a href="<?php echo e(route('about')); ?>" class="text-gray-400 hover:text-orange-400 transition">About Us</a></li>
                        <li><a href="<?php echo e(route('cars.index')); ?>" class="text-gray-400 hover:text-orange-400 transition">Our Cars</a></li>
                        <li><a href="<?php echo e(route('contact.index')); ?>" class="text-gray-400 hover:text-orange-400 transition">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-orange-400">Services</h4>
                    <ul class="space-y-2">
                        <li class="text-gray-400"><i class="fas fa-check text-orange-400 mr-2"></i>Safe & Reliable Vehicles</li>
                        <li class="text-gray-400"><i class="fas fa-check text-orange-400 mr-2"></i>Professional Drivers</li>
                        <li class="text-gray-400"><i class="fas fa-check text-orange-400 mr-2"></i>24/7 Customer Support</li>
                        <li class="text-gray-400"><i class="fas fa-check text-orange-400 mr-2"></i>Affordable Rates</li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-orange-400">Contact Us</h4>
                    <ul class="space-y-2">
                        <li class="text-gray-400"><i class="fas fa-phone text-orange-400 mr-2"></i>+63 912 345 6789</li>
                        <li class="text-gray-400"><i class="fas fa-envelope text-orange-400 mr-2"></i>info@jecebutour.com</li>
                        <li class="text-gray-400"><i class="fas fa-map-marker-alt text-orange-400 mr-2"></i>Cebu City, Philippines</li>
                    </ul>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-orange-400 transition"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-orange-400 transition"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-orange-400 transition"><i class="fab fa-whatsapp text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-orange-400 transition"><i class="fab fa-telegram text-xl"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400 text-sm">&copy; 2024 JE CEBU TOUR. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>
<?php /**PATH C:\Users\Acer Aspire\car-rental\frontend\resources\views/layouts/app.blade.php ENDPATH**/ ?>