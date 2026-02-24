

<?php $__env->startSection('site-title'); ?>
    <?php echo e(__('Partner')); ?>: <?php echo e($partner->name); ?>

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
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.home')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.partners.index')); ?>"><?php echo e(__('Affiliate Partners')); ?></a></li>
                        <li class="breadcrumb-item active"><?php echo e($partner->name); ?></li>
                    </ol>
                </nav>

                
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase"><?php echo e(__('Total Earnings')); ?></h6>
                                <h4><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalEarnings) : number_format($totalEarnings, 2) . ' ฿'); ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-info">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase"><?php echo e(__('Total Withdrawn')); ?></h6>
                                <h4><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($totalWithdrawn) : number_format($totalWithdrawn, 2) . ' ฿'); ?></h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="text-muted text-uppercase"><?php echo e(__('Available Balance')); ?></h6>
                                <h4><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($availableBalance) : number_format($availableBalance, 2) . ' ฿'); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="header-title"><?php echo e(__('Partner details')); ?></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr><th width="200"><?php echo e(__('ID')); ?></th><td><?php echo e($partner->id); ?></td></tr>
                                    <tr><th><?php echo e(__('Name')); ?></th><td><?php echo e($partner->name); ?></td></tr>
                                    <tr><th><?php echo e(__('Username')); ?></th><td><?php echo e($partner->username); ?></td></tr>
                                    <tr><th><?php echo e(__('Email')); ?></th><td><?php echo e($partner->email); ?></td></tr>
                                    <tr><th><?php echo e(__('Phone')); ?></th><td><?php echo e($partner->phone ?? '—'); ?></td></tr>
                                    <tr><th><?php echo e(__('Referral Code')); ?></th><td><code><?php echo e($partner->referral_code); ?></code></td></tr>
                                    <tr><th><?php echo e(__('Referral link')); ?></th><td><small class="text-muted"><?php echo e(url('/')); ?>/?ref=<?php echo e($partner->referral_code); ?></small></td></tr>
                                    <tr><th><?php echo e(__('User type')); ?></th><td><?php echo e($partner->user_type == 0 ? __('Seller') : __('Buyer')); ?></td></tr>
                                    <tr><th><?php echo e(__('Status')); ?></th><td><?php echo e($partner->user_status == 1 ? __('Active') : __('Inactive')); ?></td></tr>
                                    <tr><th><?php echo e(__('Registered at')); ?></th><td><?php echo e($partner->created_at?->format('Y-m-d H:i')); ?></td></tr>
                                </tbody>
                            </table>
                        </div>
                        <a href="<?php echo e(route('admin.partners.index')); ?>" class="btn btn-secondary"><?php echo e(__('Back to list')); ?></a>
                        <?php if($partner->user_type == 0): ?>
                            <a href="<?php echo e(route('admin.frontend.seller.profile.view', $partner->id)); ?>" class="btn btn-info"><?php echo e(__('View seller profile')); ?></a>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="header-title"><?php echo e(__('Earnings history')); ?></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('Date')); ?></th>
                                        <th><?php echo e(__('Amount')); ?></th>
                                        <th><?php echo e(__('Source')); ?></th>
                                        <th><?php echo e(__('Status')); ?></th>
                                        <th><?php echo e(__('Note')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $earnings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td><?php echo e($e->created_at?->format('Y-m-d H:i')); ?></td>
                                            <td><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($e->amount) : number_format($e->amount, 2)); ?></td>
                                            <td><?php echo e($e->source_type ?: '—'); ?> <?php if($e->source_id): ?> #<?php echo e($e->source_id); ?> <?php endif; ?></td>
                                            <td><span class="badge badge-<?php echo e($e->status === 'completed' ? 'success' : ($e->status === 'reversed' ? 'danger' : 'warning')); ?>"><?php echo e($e->status); ?></span></td>
                                            <td><?php echo e(Str::limit($e->note, 40) ?: '—'); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="5" class="text-center text-muted"><?php echo e(__('No earnings yet.')); ?></td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php echo e($earnings->links()); ?>

                    </div>
                </div>

                
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="header-title"><?php echo e(__('Withdrawal history')); ?></h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th><?php echo e(__('ID')); ?></th>
                                        <th><?php echo e(__('Requested')); ?></th>
                                        <th><?php echo e(__('Amount')); ?></th>
                                        <th><?php echo e(__('Status')); ?></th>
                                        <th><?php echo e(__('Admin note')); ?></th>
                                        <th><?php echo e(__('Processed')); ?></th>
                                        <th><?php echo e(__('Action')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $payouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td>#<?php echo e($p->id); ?></td>
                                            <td><?php echo e($p->requested_at?->format('Y-m-d H:i') ?: $p->created_at?->format('Y-m-d H:i')); ?></td>
                                            <td><?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($p->amount) : number_format($p->amount, 2)); ?></td>
                                            <td>
                                                <?php if($p->status === 'pending'): ?>
                                                    <span class="badge badge-warning"><?php echo e(__('Pending')); ?></span>
                                                <?php elseif($p->status === 'approved'): ?>
                                                    <span class="badge badge-success"><?php echo e(__('Approved')); ?></span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger"><?php echo e(__('Rejected')); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo e(Str::limit($p->admin_note, 30) ?: '—'); ?></td>
                                            <td><?php echo e($p->processed_at?->format('Y-m-d H:i') ?: '—'); ?></td>
                                            <td>
                                                <?php if($p->status === 'pending'): ?>
                                                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#payoutModal<?php echo e($p->id); ?>"><?php echo e(__('Approve / Reject')); ?></button>
                                                <?php else: ?>
                                                    —
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="7" class="text-center text-muted"><?php echo e(__('No withdrawal requests yet.')); ?></td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php echo e($payouts->links()); ?>

                    </div>
                </div>

                <?php $__currentLoopData = $payouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($p->status === 'pending'): ?>
                        <div class="modal fade" id="payoutModal<?php echo e($p->id); ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="post" action="<?php echo e(route('admin.partners.payout.update')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="payout_id" value="<?php echo e($p->id); ?>">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?php echo e(__('Process withdrawal')); ?> #<?php echo e($p->id); ?></h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><?php echo e(__('Amount')); ?>: <?php echo e(function_exists('float_amount_with_currency_symbol') ? float_amount_with_currency_symbol($p->amount) : number_format($p->amount, 2)); ?></p>
                                            <div class="form-group">
                                                <label><?php echo e(__('Status')); ?></label>
                                                <select name="status" class="form-control" required>
                                                    <option value="approved"><?php echo e(__('Approved')); ?></option>
                                                    <option value="rejected"><?php echo e(__('Rejected')); ?></option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('Admin note')); ?></label>
                                                <textarea name="admin_note" class="form-control" rows="2" maxlength="1000"><?php echo e($p->admin_note); ?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label><?php echo e(__('Payment receipt / reference')); ?></label>
                                                <input type="text" name="payment_receipt" class="form-control" value="<?php echo e($p->payment_receipt); ?>" placeholder="<?php echo e(__('e.g. transfer reference')); ?>" maxlength="255">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo e(__('Cancel')); ?></button>
                                            <button type="submit" class="btn btn-primary"><?php echo e(__('Save')); ?></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin-master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\services\@core\resources\views/backend/partners/show.blade.php ENDPATH**/ ?>