<footer class="nk-footer">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-gold-subtle">

            <!-- Brand -->
            <div class="col-lg-4">
                <div class="nk-brand mb-3">
                    <div class="nk-emblem" style="width:48px;height:48px;font-size:1.5rem">🌴</div>
                    <div>
                        <div class="nk-brand-name" style="font-size:1.2rem">عقارات النخيل</div>
                        <div class="nk-brand-tag">Nakheel Compound</div>
                    </div>
                </div>
                <p class="text-muted small lh-lg">
                    بوابتك الوحيدة لعقارات كمبوند النخيل، التجمع الأول، القاهرة الجديدة.
                    عقارات موثّقة، أسعار حقيقية، وبحث فوري بدلاً من فوضى الواتساب والفيسبوك.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="nk-social-btn"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="nk-social-btn"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="nk-social-btn"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-6 col-lg-2">
                <h6 class="nk-footer-heading">تصفح</h6>
                <ul class="nk-footer-links">
                    <li><a href="<?php echo e(route('properties.index', ['purpose' => 'sale'])); ?>">وحدات للبيع</a></li>
                    <li><a href="<?php echo e(route('properties.index', ['purpose' => 'rent'])); ?>">وحدات للإيجار</a></li>
                    <li><a href="<?php echo e(route('properties.index', ['type' => 'villa'])); ?>">فيلل</a></li>
                    <li><a href="<?php echo e(route('properties.index', ['type' => 'penthouse'])); ?>">بنت هاوس</a></li>
                    <li><a href="<?php echo e(route('compare.index')); ?>">مقارنة الوحدات</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-6 col-lg-2">
                <h6 class="nk-footer-heading">الخدمات</h6>
                <ul class="nk-footer-links">
                    <li><a href="<?php echo e(route('price.intelligence')); ?>">تحليل الأسعار</a></li>
                    <li><a href="<?php echo e(route('alerts.index')); ?>">تنبيهات العقارات</a></li>
                    <li><a href="<?php echo e(route('favorites.index')); ?>">المفضلة</a></li>
                    <?php if(auth()->check() && auth()->user()->is_admin): ?>
                        <li><a href="<?php echo e(route('admin.dashboard')); ?>">لوحة الإدارة</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-4">
                <h6 class="nk-footer-heading">تواصل معنا</h6>
                <ul class="nk-footer-links">
                    <li><i class="bi bi-geo-alt text-gold me-2"></i>كمبوند النخيل، التجمع الأول، القاهرة الجديدة</li>
                    <li><i class="bi bi-whatsapp text-gold me-2"></i>+20 100 000 0000</li>
                    <li><i class="bi bi-envelope text-gold me-2"></i>info@nakheel.com</li>
                </ul>
                <!-- Newsletter -->
                <div class="mt-3">
                    <div class="input-group nk-input-group">
                        <input type="email" class="form-control" placeholder="بريدك الإلكتروني">
                        <button class="btn nk-btn-gold-sm">اشترك</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center pt-4 gap-2">
            <p class="text-muted small mb-0">© <?php echo e(date('Y')); ?> عقارات النخيل · جميع الحقوق محفوظة</p>
            <div class="d-flex gap-3">
                <a href="#" class="text-muted small text-decoration-none">سياسة الخصوصية</a>
                <a href="#" class="text-muted small text-decoration-none">الشروط والأحكام</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/layouts/footer.blade.php ENDPATH**/ ?>