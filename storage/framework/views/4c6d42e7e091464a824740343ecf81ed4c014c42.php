<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
                                       </ul>
                            </li>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/custom.css']); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap tooltips and popovers
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Initialize all dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });

            // Add click handler for logout
            document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(function(element) {
                element.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var dropdown = new bootstrap.Dropdown(element);
                    dropdown.toggle();
                });
            });
        });
    </script>
    <style>
        .btn-link.nav-link {
            color: inherit;
            text-decoration: none;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
        }
        .dropdown-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
        .nav-item.dropdown {
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
    <button id="darkModeToggle" class="btn btn-dark position-fixed shadow-lg" style="top: 60px; right: 20px; z-index: 9999; border-radius: 50%; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; transition: background 0.3s, color 0.3s;">
        <i class="fas fa-moon" id="darkModeIcon"></i>
    </button>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
                    <?php echo e(config('app.name', 'Laravel')); ?>

                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php echo e(__('Toggle navigation')); ?>">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        <?php if(auth()->guard()->guest()): ?>
                            <?php if(Route::has('login')): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('login')); ?>"><?php echo e(__('Login')); ?></a>
                                </li>
                            <?php endif; ?>

                            <?php if(Route::has('register')): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?php echo e(route('register')); ?>"><?php echo e(__('Register')); ?></a>
                                </li>
                            <?php endif; ?>
                        <?php else: ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="javascript:void(0);" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-2"></i>
                                    <span><?php echo e(Auth::user()->name); ?></span>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                                    <?php if(Auth::user()->is_admin): ?>
                                        <li>
                                            <a class="dropdown-item py-2 px-3" href="<?php echo e(route('admin.profile')); ?>">
                                                <i class="fas fa-user me-2 text-primary"></i>
                                                Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-2 px-3" href="<?php echo e(route('admin.dashboard.overview')); ?>">
                                                <i class="fas fa-chart-line me-2 text-primary"></i>
                                                Dashboard Overview
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-2 px-3" href="<?php echo e(route('admin.dashboard')); ?>">
                                                <i class="fas fa-tachometer-alt me-2 text-primary"></i>
                                                Dashboard
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider my-2"></li>
                                    <?php else: ?>
                                        <li>
                                            <a class="dropdown-item py-2 px-3" href="<?php echo e(route('profile')); ?>">
                                                <i class="fas fa-user me-2 text-primary"></i>
                                                Profile
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider my-2"></li>
                                    <?php endif; ?>
                                    <li>
                                        <a class="dropdown-item py-2 px-3 text-danger" href="<?php echo e(route('logout')); ?>"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fas fa-sign-out-alt me-2"></i>
                                            Logout
                                        </a>
                                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                            <?php echo csrf_field(); ?>
                                        </form>
                                    </li>


                                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                            <?php echo csrf_field(); ?>
                                        </form>
                                    </li>
                                </ul>
                            </li>

                            <style>
                                .nav-link.dropdown-toggle::after {
                                    margin-left: 0.5em;
                                }
                                .dropdown-menu {
                                    margin-top: 0.5rem;
                                    border-radius: 0.5rem;
                                }
                                .dropdown-item {
                                    transition: background-color 0.2s;
                                }
                                .dropdown-item:hover {
                                    background-color: #f8f9fa;
                                }
                                .dropdown-item i {
                                    width: 1.25rem;
                                }
                                .nav-link {
                                    color: #333;
                                    font-weight: 500;
                                }
                                .nav-link:hover {
                                    color: #0d6efd;
                                }
                            </style>
                                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
<script>
    // Dark mode toggle
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('darkModeToggle');
    const icon = document.getElementById('darkModeIcon');
        const html = document.documentElement;
        // Check localStorage
        if (localStorage.getItem('theme') === 'dark') {
            html.classList.add('dark');
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
            toggle.style.background = 'linear-gradient(135deg, #23272b 0%, #4e73df 100%)';
            toggle.style.color = '#fff';
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
            toggle.style.background = '#fff';
            toggle.style.color = '#4e73df';
        }
        toggle.addEventListener('click', function () {
            html.classList.toggle('dark');
            if (html.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
                toggle.style.background = 'linear-gradient(135deg, #23272b 0%, #4e73df 100%)';
                toggle.style.color = '#fff';
            } else {
                localStorage.setItem('theme', 'light');
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
                toggle.style.background = '#fff';
                toggle.style.color = '#4e73df';
            }
        });
    });
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\project\resources\views/layouts/app.blade.php ENDPATH**/ ?>