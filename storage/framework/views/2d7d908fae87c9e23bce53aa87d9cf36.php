<div class="nk-prop-card <?php echo e($featured ?? false ? 'featured' : ''); ?>">
    
    <a href="<?php echo e(route('properties.show', $property->slug)); ?>" class="nk-card-img-wrap">
    <?php if($property->thumbnail): ?>
        <img src="<?php echo e($property->thumbnail); ?>"
             alt="<?php echo e($property->title); ?>"
             loading="lazy"
             style="width:100%;height:100%;object-fit:cover">
    <?php else: ?>
        <div class="nk-card-img-placeholder" style="
            height:100%;
            background:linear-gradient(135deg,#1A1510,#252015);
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:8px;
        ">
            <span style="font-size:2.5rem">
                <?php switch($property->type):
                    case ('villa'): ?> 🏡 <?php break; ?>
                    <?php case ('penthouse'): ?> 🏙 <?php break; ?>
                    <?php case ('duplex'): ?> 🏢 <?php break; ?>
                    <?php case ('studio'): ?> 🛋 <?php break; ?>
                    <?php case ('townhouse'): ?> 🏘 <?php break; ?>
                    <?php default: ?> 🏠
                <?php endswitch; ?>
            </span>
            <span style="font-size:0.72rem;color:#5A5040;font-weight:600">لا توجد صور</span>
        </div>
    <?php endif; ?>

    
    <span class="nk-cbadge nk-cbadge-<?php echo e($property->purpose); ?>">
        <?php echo e($property->purpose === 'sale' ? 'للبيع' : 'للإيجار'); ?>

    </span>
    <?php if(isset($featured) && $featured): ?>
        <span class="nk-cbadge-featured">⭐ مميّزة</span>
    <?php endif; ?>
    <?php if($property->is_verified): ?>
        <span class="nk-cbadge-verified">
            <i class="bi bi-patch-check-fill"></i> موثّق
        </span>
    <?php endif; ?>
</a>

    
    <div class="nk-card-body">
        <div class="nk-card-type"><?php echo e($property->type_arabic); ?> · الدور <?php echo e($property->floor ?? '—'); ?></div>
        <h3 class="nk-card-title">
            <a href="<?php echo e(route('properties.show', $property->slug)); ?>"><?php echo e($property->title); ?></a>
        </h3>
        <div class="nk-card-price">
            <?php echo e($property->price_formatted); ?>

            <?php if($property->purpose === 'rent'): ?>
                <span>/ <?php echo e($property->price_type === 'monthly' ? 'شهر' : 'سنة'); ?></span>
            <?php endif; ?>
        </div>

        <div class="nk-card-specs">
            <?php if($property->bedrooms): ?>
                <span class="nk-spec"><i class="bi bi-door-open"></i> <?php echo e($property->bedrooms); ?> غرف</span>
            <?php endif; ?>
            <?php if($property->bathrooms): ?>
                <span class="nk-spec"><i class="bi bi-droplet"></i> <?php echo e($property->bathrooms); ?> حمام</span>
            <?php endif; ?>
            <span class="nk-spec"><i class="bi bi-bounding-box"></i> <?php echo e(number_format($property->area)); ?> م²</span>
        </div>

        <div class="nk-card-footer">
            <div class="d-flex gap-1 flex-wrap">
                <span class="nk-tag"><?php echo e($property->finishing_arabic); ?></span>
                <span class="nk-tag"><?php echo e($property->furnished_arabic); ?></span>
            </div>
            <div class="d-flex gap-1">
                
                <?php if(auth()->guard()->check()): ?>
                    <form action="<?php echo e(route('favorites.toggle', $property)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="nk-icon-action" title="حفظ">
                            <i class="bi bi-heart<?php echo e($property->isFavoritedBy(auth()->user()) ? '-fill text-gold' : ''); ?>"></i>
                        </button>
                    </form>
                <?php endif; ?>
                
                <form action="<?php echo e(route('compare.add', $property)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="nk-icon-action" title="مقارنة">
                        <i class="bi bi-bar-chart"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/components/property-card.blade.php ENDPATH**/ ?>