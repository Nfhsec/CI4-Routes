<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row">
	<div class="col-lg-6">
		<?= form_open('buy', 'class="row g-3"') ?>

		<?= form_hidden('username', session()->get('username')) ?>
		<?= form_hidden('total_harga', ['id' => 'total_harga']) ?>

		<div class="col-12">
			<?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
			<?= form_input([
				'name' => 'nama',
				'id' => 'nama',
				'class' => 'form-control',
				'value' => session()->get('username'),
				'readonly' => true
			]) ?>
		</div>
		<div class="col-12">
			<?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
			<?= form_input([
				'name' => 'alamat',
				'id' => 'alamat',
				'class' => 'form-control'
			]) ?>
		</div>
		<div class="col-12">
			<?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
			<?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
		</div>
		<div class="col-12">
			<?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?>
			<?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
		</div>
		<div class="col-12">
			<?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
			<?= form_input([
				'name' => 'ongkir',
				'id' => 'ongkir',
				'class' => 'form-control',
				'readonly' => true
			]) ?>
		</div>
		<div class="col-12">
			<label for="kupon_code" class="form-label">Kode Kupon (opsional)</label>
			<input type="text" name="kupon_code" id="kupon_code" class="form-control" placeholder="Masukkan kode kupon, contoh: HEMAT atau SUPER">
			<small class="text-muted">Kupon tersedia: HEMAT (15%), SUPER (20%)</small>
		</div>
		<div class="col-12">
			<?= form_submit(
				'submit',
				'Buat Pesanan',
				['class' => 'btn btn-primary']
			) ?>
		</div>

		<?= form_close() ?>
	</div>
	<div class="col-lg-6">
		<table class="table">
			<thead>
				<tr>
					<th scope="col">Nama</th>
					<th scope="col">Harga</th>
					<th scope="col">Jumlah</th>
					<th scope="col">Sub Total</th>
				</tr>
			</thead>
			<tbody>
				<?php
				if (!empty($items)):
					foreach ($items as $index => $item):
						?>
						<tr>
							<td><?= $item['name'] ?></td>
							<td><?= number_to_currency($item['price'], 'IDR') ?></td>
							<td><?= $item['qty'] ?></td>
							<td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
						</tr>
						<?php
					endforeach;
				endif;
				?>
				<tr>
					<td colspan="2"></td>
					<td>Subtotal</td>
					<td><?= number_to_currency($total, 'IDR') ?></td>
				</tr>
				<tr id="row_diskon" style="display: none;">
					<td colspan="2"></td>
					<td class="text-danger">Diskon Kupon</td>
					<td class="text-danger">-IDR <span id="val_diskon"></span> <span id="label_kupon"></span></td>
				</tr>
				<tr>
					<td colspan="2"></td>
					<td>Biaya Admin</td>
					<td>IDR <span id="val_admin"></span></td>
				</tr>
				<tr id="row_cashback" style="display: none;">
					<td colspan="2"></td>
					<td class="text-success">Cashback</td>
					<td class="text-success">IDR <span id="val_cashback"></span></td>
				</tr>
				<tr>
					<td colspan="2"></td>
					<td class="text-info">Subtotal<br>(+Admin-Kupon)</td>
					<td><strong>IDR <span id="val_subtotal_admin"></span></strong></td>
				</tr>
				<tr>
					<td colspan="2"></td>
					<td><strong>Grand Total<br>(incl. Ongkir)</strong></td>
					<td><strong>IDR <span id="val_grand_total"></span></strong></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
	$(document).ready(function () {
		let ongkir = 0;
		let subtotal = <?= $total ?>;
		let kuponCode = '';

		hitungTotal();

		function hitungTotal() {
			let adminFee = 0;
			if (subtotal <= 20000000) {
				adminFee = subtotal * 0.005;
			} else {
				adminFee = subtotal * 0.0075;
			}

			let diskon = 0;
			let kuponLabel = '';
			let kuponUpper = kuponCode.toUpperCase().trim();
			if (kuponUpper === 'HEMAT') {
				diskon = subtotal * 0.15;
				kuponLabel = '15%';
			} else if (kuponUpper === 'SUPER') {
				diskon = subtotal * 0.20;
				kuponLabel = '20%';
			}

			let cashback = 0;
			if (subtotal > 10000000) {
				cashback = subtotal * 0.02;
			}

			let subtotalAdmin = subtotal - diskon + adminFee;
			let grandTotal = subtotalAdmin + ongkir;

			$("#ongkir").val(ongkir);
			$("#val_admin").text(Math.round(adminFee).toLocaleString('en-US'));
			
			if (diskon > 0) {
				$("#row_diskon").show();
				$("#label_kupon").text(`(${kuponLabel})`);
				$("#val_diskon").text(Math.round(diskon).toLocaleString('en-US'));
			} else {
				$("#row_diskon").hide();
			}

			if (cashback > 0) {
				$("#row_cashback").show();
				$("#val_cashback").text(Math.round(cashback).toLocaleString('en-US'));
			} else {
				$("#row_cashback").hide();
			}

			$("#val_subtotal_admin").text(Math.round(subtotalAdmin).toLocaleString('en-US'));
			$("#val_grand_total").text(Math.round(grandTotal).toLocaleString('en-US'));
			$("#total_harga").val(grandTotal);
		}

		$("#kupon_code").on('input', function() {
			kuponCode = $(this).val();
			hitungTotal();
		});

		$('#kelurahan').select2({
			placeholder: 'Cari daerah tujuan',
			minimumInputLength: 3,
			ajax: {
				url: '<?= site_url('ajax/destinations') ?>',
				dataType: 'json',
				delay: 300,
				data: function (params) {
					return {
						q: params.term
					};
				},
				processResults: function (data) {
					return data;
				},
				cache: true
			}
		});

		$("#kelurahan").on('change', function () {
			let id_kelurahan = $(this).val();

			$("#layanan").empty();
			ongkir = 0;
			hitungTotal();

			$.ajax({
				url: "<?= site_url('ajax/costs') ?>",
				dataType: "json",
				data: {
					destination: id_kelurahan
				},
				success: function (data) {
					data.forEach(function (item) {
						$("#layanan").append(
							$('<option>', {
								value: item.cost,
								text: `${item.description} (${item.service}) : estimasi ${item.etd}`
							})
						);
					});
					if (data.length > 0) {
						$("#layanan").trigger('change');
					}
				}
			});
		});

		$("#layanan").on('change', function () {
			ongkir = parseInt($(this).val());
			hitungTotal();
		});
	});
</script>
<?= $this->endSection() ?>
