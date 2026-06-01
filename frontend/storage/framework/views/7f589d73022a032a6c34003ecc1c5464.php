<?php $__env->startSection('title', 'Contact Us'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Contact <span class="text-gradient">Us</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Get in touch with us for inquiries, bookings, or support</p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div>
                    <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                        <h3 class="text-2xl font-bold mb-6">Send us a Message</h3>
                        
                        <?php if(session('success')): ?>
                            <div class="bg-green-500/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-6">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>
                        
                        <?php if($errors->any()): ?>
                            <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6">
                                <ul class="list-disc list-inside">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?php echo e(route('contact.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-gray-400 mb-2">Your Name *</label>
                                    <input type="text" 
                                           name="name" 
                                           value="<?php echo e(old('name')); ?>"
                                           class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-400 mb-2">Email Address *</label>
                                    <input type="email" 
                                           name="email" 
                                           value="<?php echo e(old('email')); ?>"
                                           class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-gray-400 mb-2">Message *</label>
                                    <textarea name="message" 
                                              rows="5" 
                                              class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none resize-none"
                                              required><?php echo e(old('message')); ?></textarea>
                                </div>
                                
                                <button type="submit" class="btn-primary w-full py-4 rounded-xl text-white font-semibold text-lg">
                                    <i class="fas fa-paper-plane mr-2"></i>Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div>
                    <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700 mb-8">
                        <h3 class="text-2xl font-bold mb-6">Contact Information</h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-phone text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Phone</h4>
                                    <p class="text-gray-400">+63 912 345 6789</p>
                                    <p class="text-gray-400">+63 923 456 7890</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-envelope text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Email</h4>
                                    <p class="text-gray-400">info@jecebutour.com</p>
                                    <p class="text-gray-400">booking@jecebutour.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Address</h4>
                                    <p class="text-gray-400">123 Main Street</p>
                                    <p class="text-gray-400">Cebu City, Philippines 6000</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold mb-1">Business Hours</h4>
                                    <p class="text-gray-400">Monday - Sunday: 24/7</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                        <h3 class="text-2xl font-bold mb-6">Follow Us</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-gray-900 rounded-full flex items-center justify-center text-gray-400 hover:text-orange-400 hover:bg-gray-700 transition">
                                <i class="fab fa-facebook text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-gray-900 rounded-full flex items-center justify-center text-gray-400 hover:text-orange-400 hover:bg-gray-700 transition">
                                <i class="fab fa-instagram text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-gray-900 rounded-full flex items-center justify-center text-gray-400 hover:text-orange-400 hover:bg-gray-700 transition">
                                <i class="fab fa-whatsapp text-xl"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-gray-900 rounded-full flex items-center justify-center text-gray-400 hover:text-orange-400 hover:bg-gray-700 transition">
                                <i class="fab fa-telegram text-xl"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer Aspire\car-rental\frontend\resources\views/contact/index.blade.php ENDPATH**/ ?>