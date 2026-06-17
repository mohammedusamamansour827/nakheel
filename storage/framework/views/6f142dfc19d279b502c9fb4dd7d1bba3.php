<?php $__env->startSection('title', $property->title); ?>
<?php $__env->startSection('meta_description', $property->meta_description ?? Str::limit($property->description, 160)); ?>

<?php $__env->startSection('content'); ?>
<div style="padding-top: 80px;"></div>

<div class="container py-4">
    <div class="row g-4">

        
        <div class="col-lg-8">

            
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb nk-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">الرئيسية</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('properties.index')); ?>">العقارات</a></li>
                    <li class="breadcrumb-item active"><?php echo e($property->title); ?></li>
                </ol>
            </nav>

            
            <?php if($property->images->count()): ?>
            <div class="nk-gallery mb-4">
                <div id="mainGallery" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php $__currentLoopData = $property->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="carousel-item <?php echo e($i === 0 ? 'active' : ''); ?>">
                            <img src="<?php echo e($img->url); ?>" class="nk-gallery-img" alt="<?php echo e($img->alt ?? $property->title); ?>">
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if($property->images->count() > 1): ?>
                    <button class="carousel-control-prev" data-bs-target="#mainGallery" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" data-bs-target="#mainGallery" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    <div class="nk-gallery-thumbs mt-2">
                        <?php $__currentLoopData = $property->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <img src="<?php echo e($img->url); ?>"
                             class="nk-thumb <?php echo e($i === 0 ? 'active' : ''); ?>"
                             data-bs-target="#mainGallery"
                             data-bs-slide-to="<?php echo e($i); ?>"
                             alt="">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="nk-gallery-placeholder mb-4">🏠</div>
            <?php endif; ?>

            
            <div class="d-flex flex-wrap gap-2 align-items-start mb-2">
                <span class="nk-cbadge nk-cbadge-<?php echo e($property->purpose); ?>"><?php echo e($property->purpose_arabic); ?></span>
                <?php if($property->is_featured): ?><span class="nk-cbadge-featured">⭐ مميّزة</span><?php endif; ?>
                <?php if($property->is_verified): ?><span class="nk-badge-verified"><i class="bi bi-patch-check-fill me-1"></i>موثّق</span><?php endif; ?>
            </div>

            <h1 class="nk-detail-title"><?php echo e($property->title); ?></h1>
            <p class="text-muted mb-4"><i class="bi bi-geo-alt me-1"></i>كمبوند النخيل، التجمع الأول، القاهرة الجديدة</p>

            
            <div class="nk-spec-grid mb-4">
                <div class="nk-spec-item">
                    <i class="bi bi-cash-stack text-gold"></i>
                    <span class="nk-spec-val"><?php echo e($property->price_formatted); ?></span>
                    <span class="nk-spec-lbl">السعر</span>
                </div>
                <div class="nk-spec-item">
                    <i class="bi bi-bounding-box text-gold"></i>
                    <span class="nk-spec-val"><?php echo e(number_format($property->area)); ?> م²</span>
                    <span class="nk-spec-lbl">المساحة</span>
                </div>
                <div class="nk-spec-item">
                    <i class="bi bi-door-open text-gold"></i>
                    <span class="nk-spec-val"><?php echo e($property->bedrooms); ?></span>
                    <span class="nk-spec-lbl">غرف نوم</span>
                </div>
                <div class="nk-spec-item">
                    <i class="bi bi-droplet text-gold"></i>
                    <span class="nk-spec-val"><?php echo e($property->bathrooms); ?></span>
                    <span class="nk-spec-lbl">حمامات</span>
                </div>
                <div class="nk-spec-item">
                    <i class="bi bi-layers text-gold"></i>
                    <span class="nk-spec-val"><?php echo e($property->floor ?? '—'); ?></span>
                    <span class="nk-spec-lbl">الدور</span>
                </div>
                <div class="nk-spec-item">
                    <i class="bi bi-star text-gold"></i>
                    <span class="nk-spec-val"><?php echo e($property->finishing_arabic); ?></span>
                    <span class="nk-spec-lbl">التشطيب</span>
                </div>
                <div class="nk-spec-item">
                    <i class="bi bi-house text-gold"></i>
                    <span class="nk-spec-val"><?php echo e($property->furnished_arabic); ?></span>
                    <span class="nk-spec-lbl">الفرش</span>
                </div>
                <div class="nk-spec-item">
                    <i class="bi bi-calendar text-gold"></i>
                    <span class="nk-spec-val"><?php echo e($property->age_years > 0 ? $property->age_years . ' سنة' : 'جديد'); ?></span>
                    <span class="nk-spec-lbl">عمر العقار</span>
                </div>
            </div>

            
            <div class="nk-detail-section">
                <h4 class="nk-section-heading">وصف الوحدة</h4>
                <p style="color:#C8BFA8;line-height:1.85;font-size:0.95rem"><?php echo e($property->description); ?></p>
            </div>

            
            <div class="nk-detail-section">
                <h4 class="nk-section-heading">المميزات والخدمات</h4>
                <div class="row g-2">
                    <?php $__currentLoopData = [
                        ['key' => 'has_garden', 'label' => 'حديقة خاصة', 'icon' => 'tree'],
                        ['key' => 'has_roof', 'label' => 'سطح خاص', 'icon' => 'house-up'],
                        ['key' => 'has_elevator', 'label' => 'أسانسير', 'icon' => 'arrow-up-square'],
                        ['key' => 'has_parking', 'label' => 'موقف سيارة', 'icon' => 'p-square'],
                        ['key' => 'has_security', 'label' => 'أمن وحراسة', 'icon' => 'shield-check'],
                        ['key' => 'has_club_access', 'label' => 'كلوب هاوس', 'icon' => 'trophy'],
                        ['key' => 'has_pool', 'label' => 'حمام سباحة', 'icon' => 'water'],
                        ['key' => 'has_gym', 'label' => 'جيم', 'icon' => 'activity'],
                        ['key' => 'has_balcony', 'label' => 'بلكونة', 'icon' => 'columns'],
                        ['key' => 'has_storage', 'label' => 'مخزن', 'icon' => 'box'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-6 col-md-4">
                        <div class="nk-amenity <?php echo e($property->{$amenity['key']} ? 'available' : 'unavailable'); ?>">
                            <i class="bi bi-<?php echo e($property->{$amenity['key']} ? 'check-circle-fill' : 'x-circle'); ?>"></i>
                            <?php echo e($amenity['label']); ?>

                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div class="nk-detail-section">
                <h4 class="nk-section-heading">تحليل السعر</h4>
                <div class="nk-price-intel-row">
                    <div>
                        <div class="nk-intel-label">سعر المتر لهذه الوحدة</div>
                        <div class="nk-intel-val"><?php echo e(number_format($property->price_per_meter)); ?> ج.م/م²</div>
                    </div>
                    <div>
                        <div class="nk-intel-label">متوسط الكمبوند</div>
                        <div class="nk-intel-val">42,500 ج.م/م²</div>
                    </div>
                    <div>
                        <span class="<?php echo e($property->price_per_meter <= 42500 ? 'nk-badge-good' : 'nk-badge-high'); ?>">
                            <?php echo e($property->price_per_meter <= 42500 ? '✅ سعر جيد' : '⚠️ فوق المتوسط'); ?>

                        </span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="nk-contact-card sticky-top" style="top: 90px;">
                <div class="nk-contact-price"><?php echo e($property->price_formatted); ?></div>
                <?php if($property->purpose === 'rent'): ?>
                    <div class="text-muted small mb-3">/ <?php echo e($property->price_type === 'monthly' ? 'شهرياً' : 'سنوياً'); ?></div>
                <?php endif; ?>

                <div class="nk-view-count mb-3">
                    <i class="bi bi-eye me-1"></i>
                    <?php echo e(number_format($property->views_count)); ?> مشاهدة
                </div>

                
                <?php if($property->contact_whatsapp): ?>
                <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', $property->contact_whatsapp)); ?>"
                   target="_blank" class="nk-btn-whatsapp w-100 mb-2">
                    <i class="bi bi-whatsapp me-2"></i>واتساب مباشر
                </a>
                <?php endif; ?>

                <?php if($property->contact_phone): ?>
                <a href="tel:<?php echo e($property->contact_phone); ?>" class="nk-btn-call w-100 mb-2">
                    <i class="bi bi-telephone me-2"></i>اتصل الآن
                </a>
                <?php endif; ?>

                <button class="nk-btn-outline w-100 mb-2" data-bs-toggle="modal" data-bs-target="#contactModal">
                    <i class="bi bi-envelope me-2"></i>أرسل رسالة
                </button>

                
                <div class="d-flex gap-2">
                    <?php if(auth()->guard()->check()): ?>
                    <form action="<?php echo e(route('favorites.toggle', $property)); ?>" method="POST" class="flex-grow-1">
                        <?php echo csrf_field(); ?>
                        <button class="nk-btn-outline w-100 <?php echo e($isFavorited ? 'text-gold' : ''); ?>">
                            <i class="bi bi-heart<?php echo e($isFavorited ? '-fill' : ''); ?> me-1"></i>
                            <?php echo e($isFavorited ? 'محفوظة' : 'حفظ'); ?>

                        </button>
                    </form>
                    <?php endif; ?>
                    <form action="<?php echo e(route('compare.add', $property)); ?>" method="POST" class="flex-grow-1">
                        <?php echo csrf_field(); ?>
                        <button class="nk-btn-outline w-100">
                            <i class="bi bi-bar-chart me-1"></i>قارن
                        </button>
                    </form>
                </div>

                
                <button class="nk-btn-outline w-100 mt-2"
                        onclick="navigator.share ? navigator.share({title: '<?php echo e($property->title); ?>', url: window.location.href}) : navigator.clipboard.writeText(window.location.href)">
                    <i class="bi bi-share me-2"></i>مشاركة
                </button>

                
                <?php if($property->contact_name): ?>
                <div class="nk-owner-card mt-3">
                    <div class="nk-owner-avatar"><?php echo e(mb_substr($property->contact_name, 0, 1)); ?></div>
                    <div>
                        <div class="nk-owner-name"><?php echo e($property->contact_name); ?></div>
                        <div class="nk-owner-tag">المالك / الوسيط</div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <?php if($similar->count()): ?>
    <div class="mt-5">
        <h3 class="nk-sec-title mb-4">وحدات مشابهة</h3>
        <div class="row g-3">
            <?php $__currentLoopData = $similar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $property): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-12 col-md-4">
                <?php echo $__env->make('components.property-card', compact('property'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>


<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content nk-modal">
            <div class="modal-header">
                <h5 class="modal-title">إرسال رسالة للمالك</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">اسمك</label>
                    <input type="text" class="nk-input w-100" placeholder="الاسم الكامل">
                </div>
                <div class="mb-3">
                    <label class="form-label">رقم الهاتف</label>
                    <input type="tel" class="nk-input w-100" placeholder="+20 1XX XXX XXXX">
                </div>
                <div class="mb-3">
                    <label class="form-label">رسالتك</label>
                    <textarea class="nk-input w-100" rows="4" placeholder="أنا مهتم بهذه الوحدة، متى يمكنني المعاينة؟"></textarea>
                </div>
                <button class="nk-btn-gold w-100">إرسال الرسالة</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/properties/show.blade.php ENDPATH**/ ?>