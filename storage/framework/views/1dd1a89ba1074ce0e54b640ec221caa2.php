 <!-- Contact Us -->
 <section class="sec-padding extra-marging">
     <div class="container">
         <div class="row">
             <div class="col-12">
                 <div class="card bg-light border-0">
                     <div class="card-body p-3 p-md-5">
                         <div class="row g-3 g-xl-4 align-items-center">
                             <div class="col-xl-8">
                                 <div class="d-sm-flex align-items-center gap-3 mb-2">
                                     <h1 class="fw-800">Still Have a Question?</h1>
                                     <ul class="avatar-group md-mt-0 d-flex">
                                         <li class="avatar_xs">
                                             <img class="rounded-circle w-100 h-100"
                                                 src="<?php echo e(url(env('ASSETSPATHURL') . 'admin-assets/images/category/category-6891e733846b8.jpg')); ?>"
                                                 alt="avatar">
                                         </li>
                                         <li class="avatar_xs">
                                             <img class="rounded-circle w-100 h-100"
                                                 src="<?php echo e(url(env('ASSETSPATHURL') . 'admin-assets/images/category/category-6891e76c4b434.jpg')); ?>"
                                                 alt="avatar">
                                         </li>
                                         <li class="avatar_xs">
                                             <img class="rounded-circle w-100 h-100"
                                                 src="<?php echo e(url(env('ASSETSPATHURL') . 'admin-assets/images/category/category-6891e775c1f95.jpg')); ?>"
                                                 alt="avatar">
                                         </li>
                                       
                                     </ul>
                                 </div>
                                 <p class="text-muted pt-2 mb-0 truncate-3">
                                     We’ll guide you before, during & after your purchase.
                                 </p>

                             </div>
                             <div
                                 class="col-xl-4  <?php echo e(session()->get('direction') == '2' ? 'text-xl-start' : 'text-xl-end'); ?>">
                                 <a href="<?php echo e(URL::to('/contactus')); ?>" type="button"
                                     class="btn btn-secondary px-4"><?php echo e(trans('labels.contact_us')); ?></a>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>
<?php /**PATH E:\xampp\htdocs\isalts\resources\views/web/contactus/contact.blade.php ENDPATH**/ ?>