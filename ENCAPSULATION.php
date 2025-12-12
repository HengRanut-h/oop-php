<?php 


class BankAccount {
    // Private properties - hidden from outside
    private $balance;
    private $accountNumber;
    
    // Public constructor - controlled initialization
    public function __construct($accountNumber, $initialBalance = 0) {
        $this->accountNumber = $accountNumber;
        $this->balance = max(0, $initialBalance); // Ensure non-negative
    }
    
    // Public methods - controlled access (GETTER)
    public function getBalance() {
        return $this->balance;
    }
    
    public function getAccountNumber() {
        return $this->accountNumber;
    }
    
    // Controlled modification (SETTER with validation)
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            return true;
        }
        return false;
    }
    
    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        }
        return false;
    }
    
    // Private helper method - internal use only
    private function logTransaction($type, $amount) {
        // Log to database/file
        echo "Logged: $type of $$amount\n";
    }
}

// Usage
$account = new BankAccount("ACC123", 1000);
echo $account->getBalance()." Old balance"; // 1000
echo'<br/>';
$account->deposit(500);      // ✅ Allowed
echo $account->getBalance()." New balance"; // 1500

// $account->balance = -1000; // ❌ ERROR: Cannot access private property
// $account->logTransaction(); // ❌ ERROR: Private method



?>