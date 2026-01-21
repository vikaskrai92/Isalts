<header>
    <?php if(env('Environment') == 'sendbox'): ?>
        <div class="top-header">
            <div class="container">
                <div class="d-block d-md-flex justify-content-center align-items-center">
                    <!--<p class="text-center mb-0"> <a href="https://1.envato.market/AWQ5dN" target="_blank"-->
                    <!--        class="fs-7 text-white">This is a demo website - Buy genuine GroceryGo via using our official-->
                    <!--        link! Click Now >>> Buy Now</a></p>-->
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="header-bar" id="header1">
        <nav class="navbar navbar-expand-lg sticky-top p-0">
            <div class="container navbar-container">
                <div class="d-flex align-items-center gap-2">
                    <div class="d-lg-none">
                        <button class="btn bg-transparent border-0 p-0 text-dark m-0" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#footersiderbar" aria-controls="footersiderbar">
                            <i class="fa fa-bars fs-3"></i>
                        </button>
                    </div>
                    <a class="navbar-brand <?php echo e(session()->get('direction') == '2' ? 'ms-3 me-0' : 'me-3'); ?>"
                        href="<?php echo e(route('home')); ?>"> <img class="img-resposive img-fluid"
                            src="<?php echo e(helper::image_path(@helper::appdata()->logo)); ?>" alt="logo"> </a>
                </div>

               <div class="d-block d-lg-none d-flex align-items-center gap-2 mt-2">
    <!-- Facebook -->
    <a href="https://www.facebook.com/isaltsfood" target="_blank" class="d-flex align-items-center justify-content-center rounded-circle bg-white" style="width: 35px; height: 35px;">
        <i class="fab fa-facebook-f" style="color: #1877f2;"></i>
    </a>

  <!-- YouTube -->
<a href="https://www.youtube.com/@IsaltsFOODPRODUCTSPVTLTD" target="_blank" class="d-flex align-items-center justify-content-center rounded-circle bg-white" style="width: 35px; height: 35px;">
   <i class="fa-brands fa-youtube" style="color: #FF0000;"></i> 
</a>


    <!-- Instagram -->
    <!--<a href="https://instagram.com" target="_blank" class="d-flex align-items-center justify-content-center rounded-circle bg-white" style="width: 35px; height: 35px;">-->
    <!--    <i class="fab fa-instagram" style="color: #E1306C;"></i>-->
    <!--</a>-->

    <!-- Linkedin -->
    <!--<a href="https://linkedin.com" target="_blank" class="d-flex align-items-center justify-content-center rounded-circle bg-white" style="width: 35px; height: 35px;">-->
    <!--    <i class="fab fa-linkedin-in" style="color: #0a66c2;"></i>-->
    <!--</a>-->
</div>


<style>
    .social-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background:#ffffff; /* pink to white circle */
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .social-circle i {
        font-size: 18px;
        color: currentColor;
    }

    .social-circle:hover {
        box-shadow: 0 0 10px #ff4da6;
        transform: scale(1.1);
    }

    /* Optional: use official brand colors */
    .social-circle .fa-facebook-f { color: #1877F2; }
   .social-circle .fa-twitter { color: #1DA1F2; }
    .social-circle .fa-linkedin-in { color: #0A66C2; }
    .social-circle .fa-instagram { color: #E4405F; }
</style>

                
                <div class="navbar-collapse collapse">
                    <div class="navbar-nav mx-auto">
                        <a class="nav-link px-3 <?php echo e(request()->is('/') || request()->is('home') ? 'active' : ''); ?>"
                            aria-current="page" href="<?php echo e(route('home')); ?>"><?php echo e(trans('labels.home')); ?></a>
                        <!--<a class="nav-link px-3 <?php echo e(request()->is('categories') ? 'active' : ''); ?>"-->
                        <!--    href="<?php echo e(route('categories')); ?>"><?php echo e(trans('labels.categories')); ?></a>-->
                        <li class="nav-item dropdown">
    <a class="nav-link px-3 dropdown-toggle"
   href="javascript:void(0)"
   data-bs-toggle="dropdown"
   id="productsDropdown">

    <span class="products-text">
        Products
    </span>

</a>


    <div class="dropdown-menu products-dropdown shadow border-0 p-2"
         aria-labelledby="productsDropdown">

        <!-- Rock Salt -->
        <div class="dropdown-submenu">
            <a class="dropdown-item has-submenu" href="javascript:void(0)">
                Rock Salt <span class="arrow">›</span>
            </a>
            <div class="submenu">
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=chunks">Chunks</a>
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=granules">Granules</a>
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=crush-sooji">Crush</a>
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=powder">Powder</a>
            </div>
        </div>

        <!-- Black Salt -->
        <div class="dropdown-submenu">
            <a class="dropdown-item has-submenu" href="javascript:void(0)">
                Black Salt <span class="arrow">›</span>
            </a>
            <div class="submenu">
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=black-salt&subcategory=crystal">Crystal</a>
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=black-salt&subcategory=crush">Crush</a>
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=black-salt&subcategory=powder">Powder</a>
            </div>
        </div>

        <!-- Sea Salt -->
        <div class="dropdown-submenu">
            <a class="dropdown-item has-submenu" href="javascript:void(0)">
                Sea Salt <span class="arrow">›</span>
            </a>
            <div class="submenu">
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=sea-salt&subcategory=iodised-salt">Iodised</a>
                <a class="dropdown-item" href="<?php echo e(url('/menu')); ?>?category=sea-salt&subcategory=crystal">Crystal</a>
            </div>
        </div>

    </div>
</li>


                        <!--<a class="nav-link px-3 <?php echo e(request()->is('search') ? 'active' : ''); ?>"-->
                        <!--    href="<?php echo e(route('search')); ?> "><?php echo e(trans('labels.search')); ?></a>-->
                        <a class="nav-link px-3 <?php echo e(request()->is('gallery') ? 'active' : ''); ?>"
                            href="<?php echo e(route('gallery')); ?> "><?php echo e(trans('labels.gallery')); ?></a>
                        <?php if(@helper::checkaddons('blog')): ?>
                            <a class="nav-link px-3 <?php echo e(request()->is('blogs') ? 'active' : ''); ?>"
                                href="<?php echo e(route('blogs')); ?> "><?php echo e(trans('labels.blogs')); ?></a>
                        <?php endif; ?>

                        <a class="nav-link px-3 <?php echo e(request()->is('contactus') ? 'active' : ''); ?>"
                            href="<?php echo e(route('contact-us')); ?> "><?php echo e(trans('labels.contact_us')); ?></a>


                        <?php if(env('Environment') == 'sendbox'): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link px-3 dropdown-toggle" href="javascript:void(0)" id="menudropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">Theme</a>
                                <ul class="dropdown-menu theme-menu text-black " aria-labelledby="menudropdown"
                                    id="style-3">
                                    <li>
                                        <a class="nav-link" href="<?php echo e(URL::to('/?theme_id=1')); ?>">Theme-1</a>
                                    </li>
                                    <li>
                                        <a class="nav-link" href="<?php echo e(URL::to('/?theme_id=2')); ?>">Theme-2 (Addon)</a>
                                    </li>
                                    <li>
                                        <a class="nav-link" href="<?php echo e(URL::to('/?theme_id=3')); ?>">Theme-3 (Addon)</a>
                                    </li>
                                    <li>
                                        <a class="nav-link" href="<?php echo e(URL::to('/?theme_id=4')); ?>">Theme-4 (Addon)</a>
                                    </li>
                                    <li>
                                        <a class="nav-link" href="<?php echo e(URL::to('/?theme_id=5')); ?>">Theme-5 (Addon)</a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>
                    </div>
                    <div class="d-none d-xl-block mx-auto">
                        <a href="mailto:<?php echo e(helper::appdata()->email); ?>" class="text-dark">
                            <div class="d-flex align-items-center gap-3">
                                <div class="inner-icon">
                                    <i class="fas fa-envelope fs-4 text-primary"></i>
                                </div>
                                <div class="inner-text">
                                    <span class="m-0 fs-7"><?php echo e(trans('labels.email')); ?></span>
                                    <p class="fs-8 fw-bold mb-0"><?php echo e(helper::appdata()->email); ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <!-- language-btn -->
                        <?php if(@helper::checkaddons('language')): ?>
                            <?php if(helper::language()->count() > 1): ?>
                                <div class="dropdown lag-btn">
                                    <a class="btn-lang border-0" type="button" id="dropdownMenuButton1"
                                        data-bs-toggle="dropdown" aria-expanded="false"><img
                                            src="<?php echo e(helper::image_path(Session::get('flag'))); ?>"
                                            class="img-fluid lag-img rounded-5" alt=""></a>
                                    <ul class="dropdown-menu bg-body-secondary border-0 shadow p-0 <?php echo e(session()->get('direction') == '2' ? 'min-dropdown-rtl' : 'min-dropdown-ltr'); ?>" aria-labelledby="dropdownMenuButton1">
                                        <?php $__currentLoopData = helper::language(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li>
                                                <a class="dropdown-item text-dark align-items-center d-flex gap-2 p-2"
                                                    href="<?php echo e(URL::to('/language-' . $lang->code)); ?>">
                                                    <img src="<?php echo e(helper::image_path($lang->image)); ?>"
                                                        class="img-fluid lag-img rounded-5"
                                                        alt=""><?php echo e($lang->name); ?>

                                                </a>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <!-- cart-btn -->
                        <div class="cart-area d-block nav-sidebar-bg">
                            <a href="<?php echo e(route('cart')); ?>" class="text-primary">
                                <i class="fa-sharp fa-regular fa-basket-shopping"></i>
                                <span class="cart-badge"><?php echo e(helper::get_user_cart()); ?></span>
                            </a>
                        </div>
                        <!-- user-btn -->
                        <?php if(@helper::checkaddons('customer_login')): ?>
                            <?php if(@helper::appdata()->login_required == 1): ?>
                                <?php if(Auth::user() && Auth::user()->type == 2): ?>
                                    <div>
                                        <a class="nav-link px-3 nav-sidebar-bg" href="<?php echo e(route('user-profile')); ?>">
                                            <i class="fa-regular fa-user text-primary"></i>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div>
                                        <a class="nav-link px-3 nav-sidebar-bg" href="<?php echo e(route('login')); ?>">
                                            <i class="fa-regular fa-user text-primary"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <div class="mobile-menu-footer  d-lg-none">
        <ul class="d-flex align-items-center mobile-menu-active p-0 m-0">
            <li class="position-relative">
                <a class="<?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">
                    <i class="fa-light fa-house"></i>
                    <span class="tab-bar-text"><?php echo e(trans('labels.home')); ?></span>
                </a>
            </li>
            <li class="position-relative">
                <a class="<?php echo e(request()->is('categories') ? 'active' : ''); ?>" href="<?php echo e(route('categories')); ?>"
                    type="button">
                    <i class="fa-light fa-box-archive"></i>
                    <span class="tab-bar-text"><?php echo e(trans('labels.categories')); ?></span>
                </a>
            </li>
            <li class="position-relative">
                <a class="<?php echo e(request()->is('cart') ? 'active' : ''); ?>" href="<?php echo e(route('cart')); ?>">
                    <i class="fa-light fa-bag-shopping position-relative">
                        <span class="cart-count cart-mobile text-white p-0"><?php echo e(helper::get_user_cart()); ?></span>
                    </i>
                    <span class="tab-bar-text"><?php echo e(trans('labels.cart')); ?></span>
                </a>
            </li>

            <li class="position-relative">
                <a class="<?php echo e(request()->is('search') ? 'active' : ''); ?>" href="<?php echo e(route('search')); ?>">
                    <i class="fa-light fa-search"></i>
                    <span class="tab-bar-text"><?php echo e(trans('labels.search')); ?></span>
                </a>
            </li>
            <?php if(@helper::checkaddons('customer_login')): ?>
                <?php if(@helper::appdata()->login_required == 1): ?>
                    <li class="position-relative">
                        <?php if(Auth::user() && Auth::user()->type == 2): ?>
                            <a class="<?php echo e(request()->is('user-profile') ? 'active' : ''); ?>"
                                href="<?php echo e(route('user-profile')); ?>">
                                <i class="fa-light fa-user fs-6"></i>
                                <span class="tab-bar-text"><?php echo e(trans('labels.my_profile')); ?></span>
                            </a>
                        <?php else: ?>
                            <a class="" href="<?php echo e(route('login')); ?>">
                                <i class="fa-light fa-user fs-6"></i>
                                <span class="tab-bar-text"><?php echo e(trans('labels.account')); ?></span>
                            </a>
                        <?php endif; ?>
                    </li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>
    </div>
</header>

<div class="offcanvas <?php echo e(session()->get('direction') == 2 ? 'offcanvas-end' : 'offcanvas-start'); ?>" tabindex="-1"
    id="footersiderbar" aria-labelledby="footersiderbar">
    <div class="offcanvas-header justify-content-between border-bottom">
        <img src="<?php echo e(helper::image_path(@helper::appdata()->logo)); ?>" class="object-fit-contain offcanvas-logo"
            alt="footer_logo">
        <button type="button" class="btn-close shadow m-0" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <h5 class="text-dark text-capitalize border-bottom pb-3 m-0 fw-600">
            <?php echo e(trans('labels.other_pages')); ?>

        </h5>
        <ul class="list-group list-add list-group-flush border-bottom">
            <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
                <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="/">
                    <i class="fa-solid fa-circle-dot fs-7"></i>
                    Home
                </a>
            </li>
            <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
                <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('about-us')); ?>">
                    <i class="fa-solid fa-circle-dot fs-7"></i>
                    <?php echo e(trans('labels.about')); ?>

                </a>
            </li>
    
            <!-- ✅ PRODUCTS START -->
<li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
    <a class="fs-7 fw-500 d-flex gap-2 align-items-center" data-bs-toggle="collapse" href="#productsCollapse" role="button" aria-expanded="false" aria-controls="productsCollapse">
        <i class="fa-solid fa-box-open fs-6"></i>
        Products
        <i class="fa-solid fa-chevron-down ms-auto transition-icon" id="productsIcon"></i>
    </a>

    <div class="collapse" id="productsCollapse" data-bs-parent=".list-group">
        <!-- Rock Salt -->
        <div class="ps-4">
            <a class="fs-7 fw-bold d-flex justify-between align-items-center mt-2" data-bs-toggle="collapse" href="#rockSaltCollapse" role="button" aria-expanded="false" aria-controls="rockSaltCollapse">
                Rock Salt
                <i class="fa-solid fa-chevron-down transition-icon ms-auto" id="rockSaltIcon"></i>
            </a>
            <div class="collapse" id="rockSaltCollapse">
                <ul class="list-unstyled ps-3">
                    <li><a href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=chunks" class="fs-7 d-block py-1">Chunks</a></li>
                    <li><a href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=granules" class="fs-7 d-block py-1">Granules</a></li>
                    <li><a href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=crush-sooji" class="fs-7 d-block py-1">Crush (Sooji)</a></li>
                    <li><a href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=powder" class="fs-7 d-block py-1">Powder</a></li>
                    <li><a href="<?php echo e(url('/menu')); ?>?category=rock-salt&subcategory=lumps" class="fs-7 d-block py-1">Lumps</a></li>
                </ul>
            </div>
        </div>

        <!-- Black Salt -->
        <div class="ps-4">
            <a class="fs-7 fw-bold d-flex justify-between align-items-center mt-2" data-bs-toggle="collapse" href="#blackSaltCollapse" role="button" aria-expanded="false" aria-controls="blackSaltCollapse">
                Black Salt
                <i class="fa-solid fa-chevron-down transition-icon ms-auto" id="blackSaltIcon"></i>
            </a>
            <div class="collapse" id="blackSaltCollapse">
                <ul class="list-unstyled ps-3">
                    <li><a href="<?php echo e(url('/menu')); ?>?category=black-salt&subcategory=crystal" class="fs-7 d-block py-1">Crystal</a></li>
                    <li><a href="<?php echo e(url('/menu')); ?>?category=black-salt&subcategory=crush" class="fs-7 d-block py-1">Crush</a></li>
                    <li><a href="<?php echo e(url('/menu')); ?>?category=black-salt&subcategory=powder" class="fs-7 d-block py-1">Powder</a></li>
                </ul>
            </div>
        </div>

        <!-- Sea Salt -->
        <div class="ps-4">
            <a class="fs-7 fw-bold d-flex justify-between align-items-center mt-2" data-bs-toggle="collapse" href="#seaSaltCollapse" role="button" aria-expanded="false" aria-controls="seaSaltCollapse">
                Sea Salt
                <i class="fa-solid fa-chevron-down transition-icon ms-auto" id="seaSaltIcon"></i>
            </a>
            <div class="collapse" id="seaSaltCollapse">
                <ul class="list-unstyled ps-3">
                    <li><a href="<?php echo e(url('/menu')); ?>?category=sea-salt&subcategory=iodised-salt" class="fs-7 d-block py-1">Iodised Salt</a></li>
                    <li><a href="<?php echo e(url('/menu')); ?>?category=sea-salt&subcategory=crystal" class="fs-7 d-block py-1">Crystal</a></li>
                </ul>
            </div>
        </div>
    </div>
</li>
<!-- ✅ PRODUCTS END -->

<!-- Style (rotate icon on collapse show) -->
<style>
    .transition-icon {
        transition: transform 0.3s ease;
    }

    .collapse.show + .transition-icon,
    .collapse.show ~ .transition-icon {
        transform: rotate(180deg);
    }
     .fa-solid {
        color: black !important;
    }
    

/* Default */
.products-text {
    color: #ffffff;
    transition: color 0.2s ease;
}

/* Hover on Products OR dropdown open */
.nav-item.dropdown:hover .products-text,
.nav-item.dropdown.show .products-text {
    color: #ff4da6;
}

/* Ensure Bootstrap focus doesn't break */
.nav-item.dropdown .nav-link:focus .products-text,
.nav-item.dropdown .nav-link:active .products-text {
    color: #ff4da6;
}
.nav-item.dropdown.show .dropdown-toggle::after {
    border-top-color: #ff4da6;
}

    
    /* ===============================
   PRODUCTS MAIN DROPDOWN
   =============================== */
.products-dropdown {
    min-width: 240px;
    background-color: #000 !important;
    border-radius: 12px;
    padding: 6px 0;
}

/* Dropdown items */
.products-dropdown .dropdown-item {
    color: #fff;
    background-color: transparent;
}

/* Hover on main dropdown items */
.products-dropdown .dropdown-item:hover {
    background-color: #1c1c1c;
    color: #ff4da6;
}

/* ===============================
   SUBMENU PARENT
   =============================== */
.dropdown-submenu {
    position: relative;
}

/* Arrow */
.dropdown-submenu .arrow {
    float: right;
    opacity: 0.6;
    color: #ff4da6;
}

/* ===============================
   RIGHT SIDE SUBMENU
   =============================== */
.dropdown-submenu .submenu {
    position: absolute;
    top: 0;
    left: 100%;
    min-width: 220px;
    background: #000; /* dark grey */
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,.35);
    display: none;
    padding: 6px 0;
    z-index: 9999;
}

/* Show submenu on hover */
.dropdown-submenu:hover > .submenu {
    display: block;
}

/* ===============================
   🔥 IMPORTANT FIX
   Keep main dropdown dark when submenu hovered
   =============================== */

/* Parent item hover (NO white bg) */
.dropdown-submenu:hover > .has-submenu {
    background-color: #1c1c1c !important;
    color: #ff4da6;
}

/* Submenu items */
.dropdown-submenu .submenu .dropdown-item {
    color: #fff;
    background-color: transparent;
}

/* Submenu hover */
.dropdown-submenu .submenu .dropdown-item:hover {
    background-color: #000;
    color: #ff4da6;
}

</style>

<!-- Script to handle icon toggle -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const collapsibles = [
            { toggleId: 'productsCollapse', iconId: 'productsIcon' },
            { toggleId: 'rockSaltCollapse', iconId: 'rockSaltIcon' },
            { toggleId: 'blackSaltCollapse', iconId: 'blackSaltIcon' },
            { toggleId: 'seaSaltCollapse', iconId: 'seaSaltIcon' },
        ];

        collapsibles.forEach(item => {
            const collapseEl = document.getElementById(item.toggleId);
            const iconEl = document.getElementById(item.iconId);

            if (collapseEl && iconEl) {
                collapseEl.addEventListener('show.bs.collapse', () => {
                    iconEl.style.transform = 'rotate(180deg)';
                });
                collapseEl.addEventListener('hide.bs.collapse', () => {
                    iconEl.style.transform = 'rotate(0deg)';
                });
            }
        });
    });
</script>

        <!-- FAQ -->
       
        <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
            <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('gallery')); ?>">
                <i class="fa-solid fa-circle-dot fs-7"></i>
                <?php echo e(trans('labels.gallery')); ?>

            </a>
        </li>
        <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
            <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('industrialtour')); ?>">
                <i class="fa-solid fa-circle-dot fs-7"></i>Industrial tour
            </a>
        </li>
         <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
            <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('certificates')); ?>">
                <i class="fa-solid fa-circle-dot fs-7"></i>Certificates
            </a>
        </li>
        <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
            <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('contact-us')); ?>">
                <i class="fa-solid fa-circle-dot fs-7"></i>
                <?php echo e(trans('labels.help_contact_us')); ?>

            </a>
        </li>
         <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
            <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('faq')); ?>">
                <i class="fa-solid fa-circle-dot fs-7"></i>
                <?php echo e(trans('labels.faq')); ?>

            </a>
        </li>
        <?php if(@helper::checkaddons('blog')): ?>
            <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
                <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('blogs')); ?>">
                    <i class="fa-solid fa-circle-dot fs-7"></i>
                    <?php echo e(trans('labels.blogs')); ?>

                </a>
            </li>
        <?php endif; ?>
    </ul>

   
        <h5 class="text-dark text-capitalize border-bottom py-3 m-0 fw-600">
            <?php echo e(trans('labels.legal')); ?>

        </h5>
        <ul class="list-group list-add list-group-flush border-bottom">
            
            <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
                <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('privacy-policy')); ?>">
                    <i class="fa-solid fa-circle-dot fs-7"></i>
                    <?php echo e(trans('labels.privacy_policy')); ?>

                </a>
            </li>
            <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
                <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('refund-policy')); ?>">
                    <i class="fa-solid fa-circle-dot fs-7"></i>
                    <?php echo e(trans('labels.refund_policy')); ?>

                </a>
            </li>
            <li class="list-group-item px-0 py-3 <?php echo e(session()->get('direction') == 2 ? 'pe-3' : 'ps-3'); ?>">
                <a class="fs-7 fw-500 d-flex gap-2 align-items-center" href="<?php echo e(route('terms-conditions')); ?>">
                    <i class="fa-solid fa-circle-dot fs-7"></i>
                    <?php echo e(trans('labels.terms_condition')); ?>

                </a>
            </li>
        </ul>
        <?php if(helper::getsociallinks()->count() > 0): ?>
            <div class="social-media">
                <h5 class="text-dark text-capitalize pt-3 m-0 fw-600"><?php echo e(trans('labels.follow_us')); ?></h5>
                <div class="d-flex gap-2 flex-wrap mt-3">
                    <?php $__currentLoopData = @helper::getsociallinks(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $links): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a class="btn-social px-2 mb-0" href="<?php echo e($links->link); ?>" target="_blank">
                            <?php echo $links->icon; ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>
        <!-- Social media icon -->
        <div class="subscribe-box">
            <h5 class="text-dark text-capitalize pt-3 m-0 fw-600">
                <?php echo e(trans('labels.newslatter')); ?>

            </h5>
            <p class="text-dark fs-7 my-3"><?php echo e(trans('labels.newslatter_subtitle')); ?></p>
        </div>
        <form class="mt-4 footer-form" method="post" action="<?php echo e(URL::to('postsubscribe')); ?>">
            <?php echo csrf_field(); ?>
            <div class="input-group gap-2">
                <input type="text" class="form-control rounded" name="email"
                    placeholder="<?php echo e(trans('labels.email')); ?>" required>
                <button class="btn btn-secondary rounded px-4 py-2"
                    type="submit"><?php echo e(trans('labels.subscribe')); ?></button>

            </div>
        </form>
        <hr class="mt-4 text-white mb-0">
    </div>
    <div class="offcanvas-footer bg-dark border-top">
        <p class="m-0 fs-7 text-center text-light fw-500 px-2 py-2">
            <?php echo e(helper::appdata()->copyright); ?>

        </p>
    </div>
</div>

<?php /**PATH E:\xampp\htdocs\isalts\resources\views/web/layout/header.blade.php ENDPATH**/ ?>