<?php
namespace PBO\marketplace;
require_once('./PropertyConstant.php');
use PBO\marketplace\Produk;
class jasa extends produk {

    

    public function payment($tipe) {
        
        return match($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "pembayaran hanya bisa va dan qris"
        };
    }

}