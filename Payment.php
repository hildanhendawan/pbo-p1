<?php

namespace Pbo\Marketplace;

interface PaymentInterface{
    public function pay();
}

class Payment implements PaymentInterface{
    public function pay() {
        return "Metode Pembayaran";
    }
}

?>