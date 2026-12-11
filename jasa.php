<?php
namespace PBO\marketplace;
require_once('./PropertyConstant.php');
require_once('./payment.php');
use PBO\marketplace\Produk;
use PBO\marketplace\Payment;
class jasa extends Produk {
        
        public function payment(payment $payment){
        return $payment->pay();
        }}
