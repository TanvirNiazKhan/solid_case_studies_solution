<!-- Background: An online store processes payments using a specific payment gateway (e.g., PayPal). The store might later integrate additional payment providers or switch to another gateway entirely. The payment processing logic should not rely directly on any specific payment provider.
Question: How would you design the payment processing module so that it can handle different payment gateways without altering the main payment logic? -->

interface PaymentGateway {
    processPayment(amount: number): boolean;
}

class PayPalGateway implements PaymentGateway {
    processPayment(amount: number): boolean {
       
        echo(`Processing payment of $${amount} through PayPal.`);
        return true;
    }
}
class StripeGateway implements PaymentGateway {
    processPayment(amount: number): boolean {
        echo(`Processing payment of $${amount} through Stripe.`);
        return true;
    }
}

class PaymentService{
    private gateway: PaymentGateway;

    constructor(gateway: PaymentGateway) {
        this.gateway = gateway;
    }

    makePayment(amount: number): boolean {
        return this.gateway.processPayment(amount);
    }
}


class Main {
    run() {
        // Using PayPal gateway
        const paypalGateway = new PayPalGateway();
        const paymentService = new PaymentService(paypalGateway);
        paymentService.makePayment(100);

        // Switching to Stripe gateway without changing PaymentService
        const stripeGateway = new StripeGateway();
        const stripePaymentService = new PaymentService(stripeGateway);
        stripePaymentService.makePayment(200);
    }
}
