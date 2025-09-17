<?php $__env->startSection('content'); ?>
<style>
    a{
        text-decoration: none;
        color: black;
    }
</style>
    <div class="container">
        <div class="mt-4 p-5 text-white rounded bg-shop-secondary">
            <h1 class="text-shop-main">Welcome Hikmat</h1>
            <p>Welcome to thrift shop hikmat!</p>
            <p>Thrift shop adalah toko yang menjual pakaian dan barang bekas, seringkali dengan harga terjangkau.
            Thrift shop menawarkan alternatif belanja yang ramah lingkungan dan ekonomis, serta memberikan kesempatan untuk menemukan barang unik dan bernilai. </p>
        </div>
        <div class="mt-4">
            <h3>Product</h3>
            <h3>______________________________________________________________________________________________________________</h3>
            <ul class="nav nav-pills d-flex justify-content-center pb-5">
                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key =>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo e($key==0?'active':''); ?>" data-bs-toggle="pill" href="#product<?php echo e($item->id); ?>" ><?php echo e($item->name); ?></a>
                </li>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
            <div class="tab-content">
                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item_category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="tab-pane container  <?php echo e($key==0?'active':''); ?>" id="product<?php echo e($item_category->id); ?>">
                    <div class="d-flex gap-2">
                        <?php $__currentLoopData = $item_category->product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('product.detail',Crypt::encrypt($item->id))); ?>">
                            
                            <div class="card" style="width:400px">
                                <img class="card-img-top" style="height: 300px" src="<?php echo e(asset('storage/image/'. $item->image)); ?>" alt="Card image">
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo e($item->name); ?></h4>
                                    <p class="card-text"><?php echo e($item->description); ?></p>
                                    <label for="" class="bg bg-success p-1 text-white rounded">Rp. <?php echo e(number_format($item->price,0,",",".")); ?></label>
                                    <a href="/cart/<?php echo e(Crypt::encrypt($item->id)); ?>" class="btn btn-primary">BUY</a>
                                </div>
                            </div>
                            
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
<footer class="bg-dark text-light pt-5 pb-3 mt-5">
  <div class="container-fluid px-5">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">H1KM4T 57UF, Inc.</h5>
        <p>Menyediakan barang unik, berkualitas, dan bernilai. Daur ulang dengan gaya!</p>
      </div>

      <div class="col-md-2 mb-4">
        <h6 class="fw-bold">Menu</h6>
        <ul class="list-unstyled">
          <li><a href="/home" class="text-light text-decoration-none">Home</a></li>
          <li><a href="/about" class="text-light text-decoration-none">About</a></li>
          <li><a href="/product" class="text-light text-decoration-none">Product</a></li>
        </ul>
      </div>

      <div class="col-md-3 mb-4">
        <h6 class="fw-bold">Support</h6>
        <ul class="list-unstyled">
          <li><a href="/faq" class="text-light text-decoration-none">FAQ</a></li>
          <li><a href="/contact" class="text-light text-decoration-none">Contact Us</a></li>
          <li><a href="/privacy" class="text-light text-decoration-none">Privacy Policy</a></li>
        </ul>
      </div>

      <div class="col-md-3 mb-4">
        <h6 class="fw-bold">Follow Us</h6>
        <a href="https://instagram.com/hikmatsecond" target="_blank" class="text-light me-3">
          <i class="bi bi-instagram fs-5"></i>
        </a>
        <a href="https://wa.me/6281213821301" target="_blank" class="text-light me-3">
          <i class="bi bi-whatsapp fs-5"></i>
        </a>
        <a href="https://facebook.com/Hikmatt" target="_blank" class="text-light">
          <i class="bi bi-facebook fs-5"></i>
        </a>
      </div>
    </div>

    <div class="text-center pt-3 border-top border-secondary mt-4">
      <small>&copy; 2025 H1KM4T 57UF, Inc. All rights reserved.</small>
    </div>
  </div>
</footer>
    <head><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/home.blade.php ENDPATH**/ ?>