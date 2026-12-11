<?php

require_once('./Jasa.php');
require_once('./VirtualAccount.php');
require_once('./Qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

$produk = new Jasa();

$produk->setKode("P0001");
$produk->setNama("Laptop");
$produk->setHarga(10000000);
$produk->setStok(5);



echo "Produk: ".$produk->getNama();
echo "<br/>";

echo "Harga: Rp.".$produk->getHarga();
echo "<br/>";

echo "Stok: ".$produk->getStok();
echo "<br/>";

echo "Pajak: ".$produk->pajak(). "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp.".$produk->total();

echo "<br/>";
echo "Metode pembayaran: ". $produk->payment(new VirtualAccount());
echo "<br/>";
echo "Metode pembayaran: ". $produk->payment(new Qris());
