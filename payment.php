<?php 
namespace PBO\marketplace;

interface Paymentinterface {
    public function pay();
}
class Payment implements Paymentinterface {
    public function pay() {
        return "Kode pembayaran";
    }
}