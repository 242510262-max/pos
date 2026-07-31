<?php $__env->startSection('title', 'Produk'); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<h1>Halaman Produk</h1>
<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Produk::class)): ?>
<a href="<?php echo e(route('produk.create')); ?>" method="GET" class="btn btn-primary mb-3">Create</a>
<?php endif; ?>

<form action="<?php echo e(route('produk.index')); ?>" method="get" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            value=""
            class="form-control"
            placeholder="Search nama produk"
        >
        <button class="btn btn-outline-secondary" type="submit">
            Search
        </button>
    </div>  
</form>

<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">User</th>
      <th scope="col">Foto</th>
      <th scope="col">Nama</th>
      <th scope="col">Harga_Beli</th>
      <th scope="col">Harga_Jual</th>
      <th scope="col">Stok</th>
      <th scope="col">Aksi</th>

    </tr>
  </thead>
  <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <th scope="row"><?php echo e($products->firstItem() + $loop->index); ?></th>
      <td><?php echo e($product->user->name); ?></td>
      <td>
        <img src="<?php echo e(asset('storage/' . $product->foto)); ?>"
        width="100"
        class="img-thumbnail">
      </td>
      <td><?php echo e($product->nama); ?></td>
      <td><?php echo e($product->harga_beli); ?></td>
      <td><?php echo e($product->harga_jual); ?></td>
      <td><?php echo e($product->stok); ?></td>
      <td class="d-flex gap-1">
<a href="<?php echo e(route('produk.edit', $product)); ?>" class="btn btn-warning">Edit</a>
||
<form action="<?php echo e(route('produk.destroy', $product)); ?>" method="POST" class="d-inline">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button class="btn btn-danger" onclick="return confirm('Apakah anda yakin akan menghapus user ini?')">
        Hapus
    </button>
</form>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr>
        <td colspan=8><h1>Data tidak tersedia</h1></td>
    </tr>
    <?php endif; ?>
  </tbody>
</table>
<?php echo e($products->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\APK_POS-1\resources\views/produk/index.blade.php ENDPATH**/ ?>