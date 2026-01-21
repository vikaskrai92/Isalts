<div class="js-cookie-consent cookie-consent fixed shadow inset-x-0">
    <div class="container">
        <div class="p-3 rounded-lg bg-yellow-100">
            <div class="d-md-flex align-items-center justify-content-between">
                <div class="col-lg-7 col-xl-7">
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?php echo e(url(env('ASSETSPATHURL') . 'web-assets/images/cookies.png')); ?>" class="cookie-image"
                            alt="">
                        <p class="ml-3 text-white cookie-consent__message mb-0">
                            <?php echo trans('cookie-consent::texts.message'); ?>

                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-xl-3 mt-lg-0 mt-3">
                    <div class="row g-2 justify-content-end">
                        <div class="col-lg-5 col-6">
                            <button id="btndecline"
                                class="btn fw-500 btn-border-white text-white w-100 js-cookie-consent-agree cookie-consent__agree cursor-pointer">
                                <?php echo e(trans('labels.reject')); ?>

                            </button>

                        </div>
                        <div class="col-lg-5 col-6">
                            <button id="btnagree"
                                class="btn fw-500 btn-primary border-0 text-white w-100 js-cookie-consent-agree cookie-consent__agree cursor-pointer">
                                <?php echo e(trans('labels.accept')); ?>


                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH E:\xampp\htdocs\isalts\vendor\spatie\laravel-cookie-consent\src\/../resources/views/dialogContents.blade.php ENDPATH**/ ?>