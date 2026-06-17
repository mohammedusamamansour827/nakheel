<?php if($paginator->hasPages()): ?>
<nav class="nk-pagination mt-4">
    
    <?php if($paginator->onFirstPage()): ?>
        <span class="nk-page-btn disabled"><i class="bi bi-chevron-right"></i></span>
    <?php else: ?>
        <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="nk-page-btn"><i class="bi bi-chevron-right"></i></a>
    <?php endif; ?>

    
    <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_string($element)): ?>
            <span class="nk-page-btn disabled"><?php echo e($element); ?></span>
        <?php endif; ?>
        <?php if(is_array($element)): ?>
            <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $paginator->currentPage()): ?>
                    <span class="nk-page-btn active"><?php echo e($page); ?></span>
                <?php else: ?>
                    <a href="<?php echo e($url); ?>" class="nk-page-btn"><?php echo e($page); ?></a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <?php if($paginator->hasMorePages()): ?>
        <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="nk-page-btn"><i class="bi bi-chevron-left"></i></a>
    <?php else: ?>
        <span class="nk-page-btn disabled"><i class="bi bi-chevron-left"></i></span>
    <?php endif; ?>
</nav>
<?php endif; ?>
<?php /**PATH /home/mohammed/Desktop/nakheel1/resources/views/components/pagination.blade.php ENDPATH**/ ?>