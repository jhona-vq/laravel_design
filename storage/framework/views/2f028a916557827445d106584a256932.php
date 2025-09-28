
 

<?php $__env->startSection('content'); ?>
  <section class="container py-5">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h1 class="fw-bold">
  Great software is built with <span style="color: #FF00A1;">amazing developers</span>
</h1>

        <p class="mt-3 text-muted">
          We help build and manage a team of world-class developers to bring your vision to life.
        </p>
        <a href="#" class="btn btn-primary mt-3">Get Started</a>
      </div>
      
      <div class="col-md-6 text-center">
        <img src="<?php echo e(asset('image.png')); ?>" alt="Developer Illustration" class="img-fluid rounded">
      </div> 
      
    </div>
  </section> 
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.apps', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\BOY\Pictures\FirstActivity\resources\views/home.blade.php ENDPATH**/ ?>