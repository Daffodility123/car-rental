<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero-bg min-h-screen flex items-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-10 w-32 h-32 bg-orange-500 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-48 h-48 bg-yellow-500 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    Your Trusted <br>
                    <span class="text-gradient">Travel Partner</span><br>
                    in Cebu
                </h1>
                <p class="text-gray-300 text-lg mb-8">
                    Experience the beauty of Cebu with our safe, reliable, and affordable car rental services. 
                    From city tours to island adventures, we've got you covered.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="<?php echo e(route('cars.index')); ?>" class="btn-primary px-8 py-4 rounded-full text-white font-semibold text-center">
                        <i class="fas fa-car mr-2"></i>View Cars
                    </a>
                    <a href="<?php echo e(route('contact.index')); ?>" class="border-2 border-orange-400 text-orange-400 px-8 py-4 rounded-full font-semibold hover:bg-orange-400 hover:text-white transition text-center">
                        <i class="fas fa-phone mr-2"></i>Contact Us
                    </a>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-12">
                    <div>
                        <h3 class="text-3xl font-bold text-gradient">50+</h3>
                        <p class="text-gray-400">Vehicles</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-gradient">1000+</h3>
                        <p class="text-gray-400">Happy Customers</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-gradient">24/7</h3>
                        <p class="text-gray-400">Support</p>
                    </div>
                </div>
            </div>
            
            <div class="relative">
                <div class="relative z-10">
                    <img src="<?php echo e(asset('images/hero-car.jpg')); ?>" alt="Car Rental" class="rounded-2xl shadow-2xl w-full">
                </div>
                <div class="absolute -bottom-10 -left-10 w-full h-full bg-gradient-to-r from-orange-500 to-yellow-500 rounded-2xl blur-2xl opacity-30"></div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Cars Section -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4">Featured <span class="text-gradient">Cars</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Choose from our wide selection of well-maintained vehicles perfect for any occasion</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php $__empty_1 = true; $__currentLoopData = $featuredCars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $car): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-gray-800 rounded-2xl overflow-hidden card-hover transition-all duration-300 border border-gray-700">
                <div class="relative">
                    <img src="<?php echo e($car->image ? asset('storage/' . $car->image) : asset('images/car-placeholder.jpg')); ?>" 
                         alt="<?php echo e($car->car_name); ?>" 
                         class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <?php echo e($car->transmission); ?>

                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2"><?php echo e($car->car_name); ?></h3>
                    <p class="text-gray-400 mb-4"><?php echo e($car->brand); ?></p>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-2xl font-bold text-gradient">₱<?php echo e(number_format($car->price, 2)); ?></span>
                            <span class="text-gray-400 text-sm">/day</span>
                        </div>
                        <div class="flex items-center space-x-2 text-gray-400 text-sm">
                            <i class="fas fa-user"></i>
                            <span><?php echo e($car->seats); ?> Seats</span>
                        </div>
                    </div>
                    <a href="<?php echo e(route('booking.create', ['carId' => $car->id])); ?>" 
                       class="btn-primary block text-center py-3 rounded-xl text-white font-semibold">
                        Book Now
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-3 text-center text-gray-400 py-12">
                <i class="fas fa-car text-4xl mb-4"></i>
                <p>No cars available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="<?php echo e(route('cars.index')); ?>" class="btn-primary px-8 py-4 rounded-full text-white font-semibold inline-block">
                View All Cars <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 bg-gray-800">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4">Why Choose <span class="text-gradient">Us</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">We provide the best car rental experience in Cebu</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-8 bg-gray-900 rounded-2xl border border-gray-700 card-hover transition-all duration-300">
                <div class="w-16 h-16 mx-auto mb-6 gradient-orange rounded-full flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Safe & Reliable Vehicles</h3>
                <p class="text-gray-400">All our vehicles are regularly maintained and inspected to ensure your safety on the road.</p>
            </div>
            
            <div class="text-center p-8 bg-gray-900 rounded-2xl border border-gray-700 card-hover transition-all duration-300">
                <div class="w-16 h-16 mx-auto mb-6 gradient-orange rounded-full flex items-center justify-center">
                    <i class="fas fa-user-tie text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">Professional Drivers</h3>
                <p class="text-gray-400">Our experienced and licensed drivers are familiar with Cebu's roads and tourist destinations.</p>
            </div>
            
            <div class="text-center p-8 bg-gray-900 rounded-2xl border border-gray-700 card-hover transition-all duration-300">
                <div class="w-16 h-16 mx-auto mb-6 gradient-orange rounded-full flex items-center justify-center">
                    <i class="fas fa-headset text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4">24/7 Customer Support</h3>
                <p class="text-gray-400">Our customer support team is available round the clock to assist you with any concerns.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold mb-4">What Our <span class="text-gradient">Customers Say</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Real reviews from our satisfied customers</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700">
                <div class="flex items-center mb-4">
                    <div class="text-orange-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6">"Excellent service! The car was clean and well-maintained. The driver was very professional and knowledgeable about Cebu."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">JD</span>
                    </div>
                    <div>
                        <h4 class="font-semibold">John Doe</h4>
                        <p class="text-gray-400 text-sm">Tourist</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700">
                <div class="flex items-center mb-4">
                    <div class="text-orange-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6">"Best car rental service in Cebu! Affordable rates and great customer support. Will definitely use again."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">JS</span>
                    </div>
                    <div>
                        <h4 class="font-semibold">Jane Smith</h4>
                        <p class="text-gray-400 text-sm">Local</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800 p-8 rounded-2xl border border-gray-700">
                <div class="flex items-center mb-4">
                    <div class="text-orange-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
                <p class="text-gray-300 mb-6">"Very convenient booking process. The car was ready on time and in perfect condition. Highly recommended!"</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center mr-4">
                        <span class="text-white font-bold">MJ</span>
                    </div>
                    <div>
                        <h4 class="font-semibold">Mike Johnson</h4>
                        <p class="text-gray-400 text-sm">Business Traveler</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 gradient-orange">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-4 text-white">Ready to Start Your Cebu Adventure?</h2>
        <p class="text-white/80 mb-8 max-w-2xl mx-auto">Book your ride now and enjoy the best car rental experience in Cebu</p>
        <a href="<?php echo e(route('cars.index')); ?>" class="bg-white text-orange-500 px-8 py-4 rounded-full font-semibold hover:bg-gray-100 transition inline-block">
            Book Your Ride Now <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer Aspire\car-rental\frontend\resources\views/home.blade.php ENDPATH**/ ?>