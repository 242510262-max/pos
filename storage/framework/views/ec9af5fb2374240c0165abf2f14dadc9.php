 
<?php $__env->startSection('title', 'Dashboard'); ?> 
<?php $__env->startSection('content'); ?> 
<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> 

<div class="container mt-4"> 
     
    <div class="text-center mb-4"> 
        <h2>Ringkasan Hari Ini</h2> 
        <small class="text-muted"> (<?php echo e($TanggalHariIni->translatedFormat('l, d F Y')); ?>) </small> 
    </div> 

     
    <div class="text-center mb-2"> 
        <h3>Today's Sales</h3> 
    </div> 
    <div class="row mb-4"> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Total Nilai Penjualan Hari ini</small></div> 
                <div class="card-body"> <h5>Rp <?php echo e(number_format($ringkasan['total_penjualan'])); ?></h5> </div> 
            </div> 
        </div> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Jumlah Transaksi Hari ini</small></div> 
                <div class="card-body"> <h5><?php echo e($ringkasan['total_transaksi']); ?></h5> </div> 
            </div> 
        </div> 
    </div> 

     
    <div class="text-center mb-2"> 
        <h3>Cash & Payment Status</h3> 
    </div> 
    <div class="row mb-4"> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Total Pembayaran tunai</small></div> 
                <div class="card-body"> <h5>Rp <?php echo e(number_format($ringkasan['total_cash'])); ?></h5> </div> 
            </div> 
        </div> 
        <div class="col-md-6 mb-3"> 
            <div class="card text-center"> 
                <div class="card-header bg-light py-2 text-muted"><small>Total Pembayaran non tunai</small></div> 
                <div class="card-body"> <h5>Rp <?php echo e(number_format($ringkasan['total_non_tunai'])); ?></h5> </div> 
            </div> 
        </div> 
    </div> 

     
    <div class="text-center mb-3"> 
        <h3>Critical Inventory Status</h3> 
    </div> 
    <div class="row mb-5"> 
         
        <div class="col-md-6 mb-4"> 
            <h5 class="text-center mb-3">Daftar produk stok rendah</h5> 
            <table class="table table-sm table-hover text-center align-middle"> 
                <thead> 
                    <tr> 
                        <th>#</th> 
                        <th>Nama</th> 
                        <th>Stok</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    <?php $__empty_1 = true; $__currentLoopData = $produkStokRendah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> 
                    <tr> 
                        <td><?php echo e($produkStokRendah->firstItem() + $index); ?></td> 
                        <td><?php echo e($produk->nama); ?></td> 
                        <td><?php echo e($produk->stok); ?></td> 
                    </tr> 
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> 
                    <tr> <td colspan="3" class="text-center text-muted"> Semua stok aman </td> </tr> 
                    <?php endif; ?> 
                </tbody> 
            </table> 
            <div class="d-flex justify-content-between align-items-center small text-muted mt-2"> 
                <div>Showing <?php echo e($produkStokRendah->firstItem()); ?> to <?php echo e($produkStokRendah->lastItem()); ?> of <?php echo e($produkStokRendah->total()); ?> results</div> 
                <div><?php echo e($produkStokRendah->links('pagination::bootstrap-4')); ?></div> 
            </div> 
        </div> 

         
        <div class="col-md-6 mb-4"> 
            <h5 class="text-center mb-3">Produk habis stok</h5> 
            <table class="table table-sm table-hover text-center align-middle"> 
                <thead> 
                    <tr> 
                        <th>#</th> 
                        <th>Nama</th> 
                        <th>Stok</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    <?php $__empty_1 = true; $__currentLoopData = $produkTerlaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> 
                    <tr> 
                        <td><?php echo e($produkTerlaris->firstItem() + $index); ?></td> 
                        <td><?php echo e($produk->nama); ?></td> 
                        <td><?php echo e($produk->stok); ?></td> 
                    </tr> 
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> 
                    <tr> <td colspan="3" class="text-center text-muted"> Tidak ada produk habis stok </td> </tr> 
                    <?php endif; ?> 
                </tbody> 
            </table> 
            <div class="d-flex justify-content-between align-items-center small text-muted mt-2"> 
                <div>Showing <?php echo e($produkTerlaris->firstItem()); ?> to <?php echo e($produkTerlaris->lastItem()); ?> of <?php echo e($produkTerlaris->total()); ?> results</div> 
                <div><?php echo e($produkTerlaris->links('pagination::bootstrap-4')); ?></div> 
            </div> 
        </div> 
    </div> 

    
    <div class="text-center mb-3 mt-5"> 
        <h3>Best Seller Products</h3> 
    </div> 
    <div class="row mb-5">
        <div class="col-md-12">
            <table class="table table-hover text-center align-middle"> 
                <thead> 
                    <tr> 
                        <th>Nama</th> 
                        <th>Stok</th> 
                        <th>Unit Terjual</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    <?php $__empty_1 = true; $__currentLoopData = $produkTerlarisAsli; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> 
                    <tr> 
                        <td><?php echo e($produk->nama); ?></td> 
                        <td><?php echo e($produk->stok); ?></td> 
                        <td><?php echo e($produk->total_terjual); ?></td> 
                    </tr> 
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> 
                    <tr> <td colspan="3" class="text-center text-muted"> Belum ada data penjualan </td> </tr> 
                    <?php endif; ?> 
                </tbody> 
            </table> 
        </div>
    </div>

     
    <form action="<?php echo e(route('logout')); ?>" method="POST" id="logout-form" class="d-none"> <?php echo csrf_field(); ?> </form> 
</div> 
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-1\resources\views/dashboard.blade.php ENDPATH**/ ?>