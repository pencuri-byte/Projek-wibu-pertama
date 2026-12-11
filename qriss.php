<?php
namespace PBO\marketplace;
require_once('./payment.php');
use PBO\marketplace\Payment;
class qriss extends Payment {
    public function pay() {
        return "Bayar via QRIS";
    }
}