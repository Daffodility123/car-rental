<?php $__env->startSection('title', 'Our Team'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="text-gradient">Team</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Meet the dedicated professionals behind JE CEBU TOUR</p>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php $__currentLoopData = $teamMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-gray-800 rounded-2xl overflow-hidden border border-gray-700 card-hover transition-all duration-300">
                    <div class="relative">
                        <div class="w-full h-64 bg-gradient-to-br from-orange-500 to-yellow-500 flex items-center justify-center">
                            <i class="fas fa-user text-white text-6xl opacity-50"></i>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold mb-2"><?php echo e($member['name']); ?></h3>
                        <p class="text-orange-400 mb-4"><?php echo e($member['position']); ?></p>
                        <div class="flex items-center justify-center text-gray-400 text-sm">
                            <i class="fas fa-envelope mr-2"></i>
                            <span><?php echo e($member['contact']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Acer Aspire\car-rental\frontend\resources\views/team/index.blade.php ENDPATH**/ ?>