<!-- Background: An online store supports various payment types through a PaymentMethod class. Some payment types, like BankTransfer or DigitalWallet, may need additional information to complete the payment. The store expects to handle any payment method uniformly without unexpected errors.

Question: How would you design the PaymentMethod and its subclasses so that the store can process any payment type seamlessly? -->

//Inteface Segregation Principle

interface Payment{
    processPayment(): boolean;
}

interface fingerprintValidation{
    validateFingerprint(): boolean;
}


interface otpValidation{
    validateOtp(): boolean;
}

class BankTransfer implements Payment, otpValidation{
    processPayment(): boolean {
        // Implementation for processing bank transfer payment
        return true;
    }

    validateOtp(): boolean {
        // Implementation for OTP validation
        return true;
    }
}

class DigitalWallet implements Payment, fingerprintValidation{
     processPayment(): boolean {
        // Implementation for processing bank transfer payment
        return true;
    }
    validateFingerprint(): boolean {
        // Implementation for fingerprint validation
        return true;
    }
}
