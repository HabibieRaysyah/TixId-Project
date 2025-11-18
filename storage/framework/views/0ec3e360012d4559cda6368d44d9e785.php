<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tix ID</title>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    
    <link rel="shortcut icon" href="https://down-id.img.susercontent.com/file/48f38b9ea0e658d9cfc1741a7a043d2a_tn.webp">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- Container wrapper -->
        <div class="container">
            <!-- Navbar brand -->
            <a class="navbar-brand me-2" href="https://mdbgo.com/">
                <img src="https://asset.tix.id/wp-content/uploads/2021/10/TIXID_logo_blue.png" alt=""
                    class="ml-5" width="200px">
            </a>

            <!-- Toggle button -->
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarButtonsExample"
                aria-controls="navbarButtonsExample" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Collapsible wrapper -->
            <div class="collapse navbar-collapse" id="navbarButtonsExample">
                <!-- Left links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php if(Auth::check() && Auth::user()->role == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(Route('admin.dashboard')); ?>">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a data-mdb-dropdown-init class="nav-link dropdown-toggle" href="#"
                                id="navbarDropdownMenuLink" role="button" aria-expanded="false">
                                Data Master
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(Route('admin.cinemas.index')); ?>">Bioskop</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(Route('admin.movies.index')); ?>">Film</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo e(Route('admin.staff.index')); ?>">Petugas </a>
                                </li>
                            </ul>

                        </li>
                    <?php elseif(Auth::check() && Auth::user()->role == 'staff'): ?>
                        <li>
                            <a class="nav-link" href="<?php echo e(Route('staff.promos.index')); ?>">Promo</a>
                        </li>
                        <li>
                            <a class="nav-link" href="<?php echo e(Route('staff.schedules.index')); ?>" class = "ms">Jadwal
                                Tayang</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('home')); ?>">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('cinemas.list')); ?>">Bioskop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('tickets.index')); ?>">Tiket</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <!-- Left links -->

                
                <div class="d-flex align-items-center">
                    <?php if(Auth::check()): ?>
                        <a href="<?php echo e(route('logout')); ?>" class="btn btn-danger">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" data-mdb-ripple-init type="button"
                            class="btn btn-link px-3 me-2">
                            Login
                        </a>
                        <a href="<?php echo e(route('signup')); ?>" data-mdb-ripple-init type="button"
                            class="btn btn-primary me-3">
                            Sign up
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Collapsible wrapper -->
        </div>
        <!-- Container wrapper -->

    </nav>

    <?php echo $__env->yieldContent('content'); ?>

    

    <footer class="bg-bodytertiary text-center text-lg-start mt-5">
        <div class="text-center p-3">
            © 2025 Copyright:
            <a href="" class="text-body">TixID</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>

    
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
    <?php echo $__env->yieldPushContent('script'); ?>
</body>

</html>
<?php /**PATH C:\laragon\www\tixid\resources\views/templates/app.blade.php ENDPATH**/ ?>