
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/bootstrap/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/fontawesome/css/all.min.css')); ?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link rel="stylesheet" href="<?php echo e(asset('assets/style.css')); ?>">
</head>
<body>
    <nav class="navbar navbar-expand-sm navbar-dark bg-shop-main">
        <div class="container">
          <a class="navbar-brand" href="javascript:void(0)">Hikmat Thrift Shop</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">
              <li class="nav-item">
                <a class="nav-link" href="home">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/admin">Dashboard</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/admin/product">Product</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/admin/member">Member</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="/admin/category">Category</a>
              </li>
            </ul>
            
            <div class="dropdown">
                    <label for="" class="text-white">
                        <?php echo e(Auth::user()->name); ?>

                    </label>
                    <a href="#" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-circle-user text-white" style="font-size: 30px"></i>
                    </a>
                <div class="dropdown-menu">
                    <li><a href="#" class="dropdown-item">Profile</a></li>
                    <li><a href="#" class="dropdown-item">Settings</a></li>
                   <li class="d-flex align-items-center ps-2"><i class="fa-solid fa-file-invoice"></i>
                        <a href="admin/invoice" class="dropdown-item">Invoice</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <a href="/admin/logout" class="dropdown-item">Logout</a>
                    </li>

                </div>
              </div>
        </div>
      </nav>
        <?php echo $__env->yieldContent('content'); ?>
    </body>
    </html>
    <script src="<?php echo e(asset('assets/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/Admin/template.blade.php ENDPATH**/ ?>