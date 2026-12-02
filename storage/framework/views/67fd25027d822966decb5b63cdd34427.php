﻿<?php
    $steps = [
        ['number' => 1, 'label' => __('Flowers')],
        ['number' => 2, 'label' => __('Greenery')],
        ['number' => 3, 'label' => __('Card')],
        ['number' => 4, 'label' => __('Message')],
        ['number' => 5, 'label' => __('Theme')],
    ];
    $currentStep = $current ?? 1;
    $totalSteps = count($steps);
    $progressWidth = $totalSteps > 1 ? (($currentStep - 1) / ($totalSteps - 1)) * 100 : 0;
?>

<section class="w-full overflow-hidden bg-white py-2 sm:py-3">
    <div class="w-full max-w-7xl mx-auto px-5 sm:px-10 lg:px-16">
        <div class="relative">
            <div class="absolute left-[10%] right-[10%] top-[58px] sm:top-[63px] h-px bg-[#e7dca8]" aria-hidden="true"></div>
            <div class="absolute left-[10%] top-[58px] sm:top-[63px] h-px bg-[#8b5cf6]"
                 style="width: calc(80% * <?php echo e($progressWidth / 100); ?>);" aria-hidden="true"></div>

            <ol class="relative z-10 grid grid-cols-5" aria-label="<?php echo e(__('Bouquet creation progress')); ?>">
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isComplete = $step['number'] < $currentStep;
                    $isCurrent = $step['number'] === $currentStep;
                    $isReached = $isComplete || $isCurrent;
                    $circleClass = $isCurrent
                        ? 'bg-[#8b5cf6] text-white shadow-[0_3px_8px_rgba(139,92,246,0.2)]'
                        : ($isComplete ? 'bg-[#b76f93] text-white' : 'bg-[#f5efad] text-[#a02c68]');
                ?>

                <li class="relative z-10 flex flex-col items-center min-w-0">
                    <span class="flex h-6 w-6 sm:h-7 sm:w-7 items-center justify-center rounded-full text-[11px] sm:text-xs font-bold <?php echo e($circleClass); ?>">
                        <?php echo e($step['number']); ?>

                    </span>
                    <span class="mt-1 text-center text-[8px] sm:text-[9px] font-medium leading-tight text-[#8b5cf6]">
                        <?php echo e($step['label']); ?>

                    </span>
                    <span class="mt-1 h-5 sm:h-6 w-px <?php echo e($isReached ? 'bg-[#8b5cf6]' : 'bg-[#e7dca8]'); ?>" aria-hidden="true"></span>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </div>
    </div>
</section>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views/components/step-indicator.blade.php ENDPATH**/ ?>