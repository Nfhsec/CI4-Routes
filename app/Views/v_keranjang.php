<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
if (session()->getFlashData('success')) {
	?>
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<?= session()->getFlashData('success') ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
	<?php
}
?>
<?= form_open('keranjang/edit') ?>
<!-- Table with stripped rows -->
<table class="table datatable">
	<thead>
		<tr>
			<th scope="col">Nama</th>
			<th scope="col">Foto</th>
			<th scope="col">Harga</th>
			<th scope="col">Jumlah</th>
			<th scope="col">Subtotal</th>
			<th scope="col">Aksi</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$i = 1;
		if (!empty($items)):
			foreach ($items as $index => $item):
				?>
				<tr>
					<td><?= $item['name'] ?></td>
					<td><img src="<?= base_url() . "img/" . $item['options']['foto'] ?>" width="100px"></td>
					<td class="item-price"><?= number_to_currency($item['price'], 'IDR') ?></td>
					<td><input type="number" min="1" name="qty[<?= $item['rowid'] ?>]" data-rowid="<?= $item['rowid'] ?>" data-price="<?= $item['price'] ?>" class="form-control item-qty" value="<?= $item['qty'] ?>">
					</td>
					<td class="item-subtotal" id="subtotal-<?= $item['rowid'] ?>"><?= number_to_currency($item['subtotal'], 'IDR') ?></td>
					<td>
						<a href="<?= base_url('keranjang/delete/' . $item['rowid'] . '') ?>" class="btn btn-danger"><i
								class="bi bi-trash"></i></a>
					</td>
				</tr>
				<?php
			endforeach;
		endif;
		?>
	</tbody>
</table>

<div class="alert alert-info cart-total">
    <?= "Total = " . number_to_currency($total, 'IDR') ?>
</div>

<!-- Tombol Perbarui disembunyikan karena sudah dinamis -->
<!-- <button type="submit" class="btn btn-primary">Perbarui Keranjang</button> -->
<a class="btn btn-warning" href="<?= base_url() ?>keranjang/clear">Kosongkan Keranjang</a>
<?php if (!empty($items)) : ?>
    <a class="btn btn-success" href="<?php echo base_url() ?>checkout">Selesai Belanja</a>
<?php endif; ?>
<?= form_close() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    $(document).on('input change', '.item-qty', function() {
        let price = parseFloat($(this).attr('data-price'));
        let qty = parseInt($(this).val());
        let rowid = $(this).data('rowid');

        if (isNaN(qty) || qty < 1) return;

        // Hitung ulang subtotal baris
        let subtotal = price * qty;
        $('#subtotal-' + rowid).text('IDR ' + subtotal.toLocaleString('en-US'));

        // Hitung ulang Grand Total
        let grandTotal = 0;
        $('.item-qty').each(function() {
            let p = parseFloat($(this).attr('data-price'));
            let q = parseInt($(this).val()) || 1;
            if (!isNaN(p)) {
                grandTotal += (p * q);
            }
        });
        $('.cart-total').text('Total = IDR ' + grandTotal.toLocaleString('en-US'));

        // Simpan otomatis ke session server via AJAX dengan mengirim seluruh form (termasuk CSRF token)
        let formPayload = $(this).closest('form').serialize();
        
        $.ajax({
            url: '<?= base_url("keranjang/edit") ?>',
            type: 'POST',
            data: formPayload
        });
    });
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>
