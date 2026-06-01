<?php $__env->startSection('title', 'About Us'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">About <span class="text-gradient">Us</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Learn more about our company and mission</p>
    </div>
</section>

<!-- About Content Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Company History -->
            <div class="mb-16">
                <h2 class="text-3xl font-bold mb-6">Our <span class="text-gradient">Story</span></h2>
                <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                    <p class="text-gray-300 leading-relaxed mb-4">
                        JE CEBU TOUR was founded with a simple mission: to provide safe, reliable, and affordable car rental services to both locals and tourists visiting Cebu. What started as a small fleet of vehicles has grown into one of the most trusted car rental companies in the region.
                    </p>
                    <p class="text-gray-300 leading-relaxed mb-4">
                        Over the years, we have served thousands of customers, from families on vacation to business travelers and adventure seekers. Our commitment to excellence and customer satisfaction has made us the go-to choice for car rentals in Cebu.
                    </p>
                    <p class="text-gray-300 leading-relaxed">
                        Today, we continue to expand our fleet and improve our services, ensuring that every customer enjoys a seamless and memorable experience with us.
                    </p>
                </div>
            </div>
            
            <!-- Mission & Vision -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                    <div class="w-16 h-16 gradient-orange rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-bullseye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Our Mission</h3>
                    <p class="text-gray-300 leading-relaxed">
                        To provide exceptional car rental services that exceed customer expectations through well-maintained vehicles, professional drivers, and outstanding customer support.
                    </p>
                </div>
                
                <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                    <div class="w-16 h-16 gradient-orange rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-eye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Our Vision</h3>
                    <p class="text-gray-300 leading-relaxed">
                        To be the leading car rental service provider in Cebu and the Philippines, known for reliability, safety, and customer satisfaction.
                    </p>
                </div>
            </div>
            
            <!-- Services -->
            <div>
                <h2 class="text-3xl font-bold mb-6">Our <span class="text-gradient">Services</span></h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 card-hover transition-all duration-300">
                        <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-car text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Self-Drive Rentals</h3>
                        <p class="text-gray-400">Rent a car and drive at your own pace. Perfect for those who prefer independence and flexibility.</p>
                    </div>
                    
                    <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 card-hover transition-all duration-300">
                        <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-user-tie text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Chauffeur Services</h3>
                        <p class="text-gray-400">Let our professional drivers take you around. Sit back, relax, and enjoy the journey.</p>
                    </div>
                    
                    <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 card-hover transition-all duration-300">
                        <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-plane text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Airport Transfers</h3>
                        <p class="text-gray-400">Hassle-free airport pickups and drop-offs. Start or end your trip smoothly.</p>
                    </div>
                    
                    <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 card-hover transition-all duration-300">
                        <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-map-marked-alt text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">City Tours</h3>
                        <p class="text-gray-400">Explore Cebu's best attractions with our guided city tour packages.</p>
                    </div>
                    
                    <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 card-hover transition-all duration-300">
                        <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-calendar-alt text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Long-term Rentals</h3>
                        <p class="text-gray-400">Extended rental options for business trips, projects, or extended stays.</p>
                    </div>
                    
                    <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 card-hover transition-all duration-300">
                        <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Group Tours</h3>
                        <p class="text-gray-400">Spacious vans and vehicles for group outings and family trips.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer Aspire\car-rental\frontend\resources\views/about/index.blade.php ENDPATH**/ ?>