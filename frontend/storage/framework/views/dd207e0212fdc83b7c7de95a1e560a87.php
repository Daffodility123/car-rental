<?php $__env->startSection('title', 'Book a Car'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Book Your <span class="text-gradient">Ride</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Fill out the form below to reserve your vehicle</p>
    </div>
</section>

<!-- Booking Form Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <!-- Car Summary -->
            <div class="bg-gray-800 rounded-2xl p-6 mb-8 border border-gray-700">
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/3">
                        <img src="<?php echo e($car->image ? asset('storage/' . $car->image) : asset('images/car-placeholder.jpg')); ?>" 
                             alt="<?php echo e($car->car_name); ?>" 
                             class="w-full h-48 object-cover rounded-xl">
                    </div>
                    <div class="md:w-2/3">
                        <h2 class="text-2xl font-bold mb-2"><?php echo e($car->car_name); ?></h2>
                        <p class="text-gray-400 mb-4"><?php echo e($car->brand); ?></p>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="flex items-center text-gray-400">
                                <i class="fas fa-cog mr-2 text-orange-400"></i>
                                <span><?php echo e($car->transmission); ?></span>
                            </div>
                            <div class="flex items-center text-gray-400">
                                <i class="fas fa-user mr-2 text-orange-400"></i>
                                <span><?php echo e($car->seats); ?> Seats</span>
                            </div>
                            <div class="flex items-center text-gray-400">
                                <i class="fas fa-gas-pump mr-2 text-orange-400"></i>
                                <span><?php echo e($car->fuel_type); ?></span>
                            </div>
                            <div class="flex items-center">
                                <span class="text-2xl font-bold text-gradient">₱<?php echo e(number_format($car->price, 2)); ?></span>
                                <span class="text-gray-400 text-sm ml-2">/day</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Booking Form -->
            <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                <h3 class="text-2xl font-bold mb-6">Booking Details</h3>
                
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
                
                <form action="<?php echo e(route('booking.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    
                    <input type="hidden" name="car_id" value="<?php echo e($car->id); ?>">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-400 mb-2">Full Name *</label>
                            <input type="text" 
                                   name="full_name" 
                                   value="<?php echo e(old('full_name') ?? auth()->user()->name ?? ''); ?>"
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                   required>
                        </div>
                        <div>
                            <label class="block text-gray-400 mb-2">Contact Number *</label>
                            <input type="text" 
                                   name="contact_number" 
                                   value="<?php echo e(old('contact_number')); ?>"
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                   placeholder="+63 912 345 6789"
                                   required>
                        </div>
                        <div>
                            <label class="block text-gray-400 mb-2">Email *</label>
                            <input type="email" 
                                   name="email" 
                                   value="<?php echo e(old('email') ?? auth()->user()->email ?? ''); ?>"
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                   required>
                        </div>
                        <div>
                            <label class="block text-gray-400 mb-2">Payment Method *</label>
                            <select name="payment_method" 
                                    class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                    required>
                                <option value="cash">Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="credit_card">Credit Card</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-400 mb-2">Pickup Date *</label>
                            <input type="date" 
                                   name="pickup_date" 
                                   value="<?php echo e(old('pickup_date')); ?>"
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                   required>
                        </div>
                        <div>
                            <label class="block text-gray-400 mb-2">Return Date *</label>
                            <input type="date" 
                                   name="return_date" 
                                   value="<?php echo e(old('return_date')); ?>"
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                   required>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <label class="block text-gray-400 mb-2">Additional Notes</label>
                        <textarea name="notes" 
                                  rows="4" 
                                  class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                  placeholder="Any special requests or instructions..."><?php echo e(old('notes')); ?></textarea>
                    </div>
                    
                    <div class="mt-8">
                        <button type="submit" class="btn-primary w-full py-4 rounded-xl text-white font-semibold text-lg">
                            <i class="fas fa-check mr-2"></i>Submit Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer Aspire\car-rental\frontend\resources\views/booking/create.blade.php ENDPATH**/ ?>