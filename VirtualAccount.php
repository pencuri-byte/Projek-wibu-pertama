<?php
namespace PBO\marketplace;
require_once('./payment.php');
use PBO\marketplace\Payment;
class vitualAccount extends Payment {
    public function pay() {
        return "Bayar via VA";
    }
}