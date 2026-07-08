<?php


function hitung_biaya_admin($total_harga)
{
	if ($total_harga <= 20000000) {
		return $total_harga * 0.005;
	} else {
		return $total_harga * 0.0075;
	}
}


function hitung_diskon_kupon($total_harga, $kupon_code)
{
	$kupon_code = strtoupper(trim((string) $kupon_code));
	if ($kupon_code === 'HEMAT') {
		return $total_harga * 0.15;
	} elseif ($kupon_code === 'SUPER') {
		return $total_harga * 0.20;
	} else {
		return 0;
	}
}

function hitung_cashback($total_harga)
{
	if ($total_harga > 10000000) {
		return $total_harga * 0.02;
	} else {
		return 0;
	}
}
