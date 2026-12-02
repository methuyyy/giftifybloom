<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['icon' => null, 'color' => '#8b5cf6', 'size' => '1.5rem']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['icon' => null, 'color' => '#8b5cf6', 'size' => '1.5rem']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $icon = trim((string) $icon);
    $flowerSvg = \App\Support\FlowerIconLibrary::resolve($icon);
    $isFa = $flowerSvg === null && $icon !== '' && preg_match('/^(?:fa[srlbd]?\s+)?fa-[a-z0-9-]+(?:\s+fa-[a-z0-9-]+)*$/i', $icon);
    $faClass = $isFa ? (str_starts_with($icon, 'fa-') ? 'fas ' . $icon : $icon) : '';
    $style = "color: {$color}; font-size: {$size}; line-height: 1;";
    $flowerStyle = $style . ' display: inline-flex; align-items: center; justify-content: center;';
?>

<?php if($flowerSvg !== null): ?>
    <span <?php echo e($attributes); ?> style="<?php echo e($flowerStyle); ?>" aria-hidden="true"><?php echo $flowerSvg; ?></span>
<?php elseif($isFa): ?>
    <i <?php echo e($attributes->merge(['class' => $faClass])); ?> style="<?php echo e($style); ?>"></i>
<?php elseif($icon !== ''): ?>
    <span <?php echo e($attributes); ?> style="<?php echo e($style); ?>"><?php echo e($icon); ?></span>
<?php else: ?>
    <span <?php echo e($attributes); ?> style="<?php echo e($flowerStyle); ?>" aria-hidden="true"><?php echo \App\Support\FlowerIconLibrary::resolve('flr:flower'); ?></span>
<?php endif; ?>
<?php /**PATH C:\laragon\www\giftifybloom\resources\views\components\category-icon.blade.php ENDPATH**/ ?>