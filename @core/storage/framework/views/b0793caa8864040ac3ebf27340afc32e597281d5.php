

<?php $__env->startSection('site-title'); ?>
    <?php echo e(__('Affiliate Partners')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-12 mt-5">
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.msg.success','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('msg.success'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.msg.error','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('msg.error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title"><?php echo e(__('Affiliate Partners')); ?></h4>
                        <p class="text-muted"><?php echo e(__('Earnings, balance, withdrawal requests and history.')); ?></p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped">
                                <thead class="text-capitalize">
                                    <tr>
                                        <th><?php echo e(__('ID')); ?></th>
                                        <th><?php echo e(__('Name')); ?></th>
                                        <th><?php echo e(__('Username')); ?></th>
                                        <th><?php echo e(__('Email')); ?></th>
                                        <th><?php echo e(__('Referral Code')); ?></th>
                                        <th><?php echo e(__('Total Earnings')); ?></th>
                                        <th><?php echo e(__('Withdrawn')); ?></th>
                                        <th><?php echo e(__('Available')); ?></th>
                                        <th><?php echo e(__('Pending Payouts')); ?></th>
                                        <th><?php echo e(__('Registered')); ?></th>
                                        <th><?php echo e(__('Action')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <?php
                                            $totalEarned = (float) ($earningsByUser[$partner->id] ?? 0);
                                            $totalWithdrawn = (float) ($withdrawnByUser[$partner->id] ?? 0);
                                            $available = $totalEarned - $totalWithdrawn;
                                            $pendingCount = $partner->partner_payout_requests_count ?? 0;
                                        ?>
                                        <tr>
                                            <td><?php echo e($partner->id); ?></td>
                                            <td><?php echo e($partner->name); ?></td>
                                            <td><?php echo e($partner->username); ?></td>
                                            <td><?php echo e($partner->email); ?></td>
                                            <td><code><?php echo e($partner->referral_code); ?></code></td>
                                            <td><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalEarned) : number_format($totalEarned, 2) . ' ฿'); ?></td>
                                            <td><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalWithdrawn) : number_format($totalWithdrawn, 2) . ' ฿'); ?></td>
                                            <td><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($available) : number_format($available, 2) . ' ฿'); ?></td>
                                            <td>
                                                <?php if($pendingCount > 0): ?>
                                                    <span class="badge badge-warning"><?php echo e($pendingCount); ?></span>
                                                <?php else: ?>
                                                    —
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo e($partner->created_at?->format('Y-m-d')); ?></td>
                                            <td>
                                                <a href="<?php echo e(route('admin.partners.show', $partner->id)); ?>" class="btn btn-sm btn-info">
                                                    <i class="ti-eye"></i> <?php echo e(__('View')); ?>

                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="11" class="text-center text-muted"><?php echo e(__('No partners yet. Referral codes are generated when users open the affiliate dashboard.')); ?></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <?php echo e($partners->links()); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin-master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\services\@core\resources\views/backend/partners/index.blade.php ENDPATH**/ ?>