

<?php $__env->startPush('styles'); ?>
<style>
    /* Dark mode styles */
    @media (prefers-color-scheme: dark) {
        .card {
            background-color: #2d3748 !important;
            border-color: #4a5568 !important;
        }
        .card-header {
            background-color: #2d3748 !important;
            border-bottom-color: #4a5568 !important;
        }
        .card-subtitle {
            color: #a0aec0 !important;
        }
        .card-title {
            color: #e2e8f0 !important;
        }
        .text-muted {
            color: #a0aec0 !important;
        }
        .table {
            color: #e2e8f0 !important;
        }
        .table th {
            color: #a0aec0 !important;
            border-bottom-color: #4a5568 !important;
        }
        .table td {
            border-color: #4a5568 !important;
        }
        .table-hover tbody tr:hover {
            background-color: #2d3748 !important;
            color: #fff !important;
        }
        .shadow-sm {
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.2) !important;
        }
    }

    /* Common styles for both light and dark modes */
    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .table th {
        font-weight: 500;
    }
    .card-subtitle {
        font-size: 0.875rem;
        font-weight: 500;
    }
    .shadow-sm {
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
    }
    .table-hover tbody tr {
        transition: all 0.2s ease-in-out;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0 text-muted">Dashboard Overview</h2>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger">
                    <?php echo e($error); ?>

                </div>
            <?php endif; ?>
            
            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Admin Users</h6>
                                <h3 class="card-title mb-0"><?php echo e($admins->count()); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Users</h6>
                                <h3 class="card-title mb-0"><?php echo e($stats['regular_users']); ?></h3>
                                <small class="text-muted"><?php echo e($stats['new_users_this_month']); ?> new this month</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Deleted Accounts</h6>
                                <h3 class="card-title mb-0"><?php echo e($deletedAccounts->count()); ?></h3>
                                <small class="text-muted"><?php echo e($stats['deleted_this_month']); ?> this month</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Total Users</h6>
                                <h3 class="card-title mb-0"><?php echo e($stats['total_users']); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Lists -->
            <div class="row g-4">
                <!-- Admin Users -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title m-0">Admin Users</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover m-0">
                                    <thead>
                                        <tr>
                                            <th class="px-4">Name</th>
                                            <th>Email</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="px-4"><?php echo e($admin->name); ?></td>
                                            <td><?php echo e($admin->email); ?></td>
                                            <td><?php echo e($admin->created_at->format('M d, Y')); ?></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Regular Users -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title m-0">Users</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover m-0">
                                    <thead>
                                        <tr>
                                            <th class="px-4">Name</th>
                                            <th>Email</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $regularUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="px-4"><?php echo e($user->name); ?></td>
                                            <td><?php echo e($user->email); ?></td>
                                            <td><?php echo e($user->created_at->format('M d, Y')); ?></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Deleted Accounts -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title m-0">Deleted Accounts</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover m-0">
                                    <thead>
                                        <tr>
                                            <th class="px-4">Name</th>
                                            <th>Email</th>
                                            <th>Created At</th>
                                            <th>Deleted At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $deletedAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $deleted): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="px-4"><?php echo e($deleted->name); ?></td>
                                            <td><?php echo e($deleted->email); ?></td>
                                            <td><?php echo e($deleted->created_at->format('M d, Y')); ?></td>
                                            <td><?php echo e($deleted->deleted_at->format('M d, Y')); ?></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\project\resources\views/admin/dashboard/overview.blade.php ENDPATH**/ ?>