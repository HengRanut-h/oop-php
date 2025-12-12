<?Php 
interface PaymentMethod {
    public function process($amount);
    public function refund($transactionId);
}

class CreditCardPayment implements PaymentMethod {
    public function process($amount) {
        return "Processing $$amount via Credit Card";
    }
    
    public function refund($transactionId) {
        return "Refunding transaction $transactionId via Credit Card";
    }
}

class PayPalPayment implements PaymentMethod {
    public function process($amount) {
        return "Processing $$amount via PayPal";
    }
    
    public function refund($transactionId) {
        return "Refunding transaction $transactionId via PayPal";
    }
}

class BitcoinPayment implements PaymentMethod {
    public function process($amount) {
        return "Processing $$amount via Bitcoin";
    }
    
    public function refund($transactionId) {
        return "Refunding transaction $transactionId via Bitcoin";
    }
}

// Using polymorphism
function checkout(PaymentMethod $payment, $amount) {
    echo $payment->process($amount) . "\n"."<br/>";
    // Can work with ANY PaymentMethod implementation
}

$payments = [
    new CreditCardPayment(),
    new PayPalPayment(),
    new BitcoinPayment()
];

foreach ($payments as $payment) {
    checkout($payment, 100);  // Same interface, different behavior
}


?>