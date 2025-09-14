<!-- Background: An e-commerce platform calculates taxes based on the customer’s location. Initially, it supports tax calculations for a few regions (e.g., state, federal, international) with specific rules. As the platform expands, it needs to add more location-specific tax rules without altering the existing logic for current locations.

Question: How would you implement the tax calculation system to allow new location-based tax rules to be added without modifying the original tax classes? -->


interface TaxStrategy {
    calculate(amount: number): number;
}

class StateTax implements TaxStrategy {
    calculate(amount: number): number {
        return amount * 0.05; // 5% state tax
    }
}

class FederalTax implements TaxStrategy {
    calculate(amount: number): number {
        return amount * 0.10; // 10% federal tax
    }
}

class InternationalTax implements TaxStrategy {
    calculate(amount: number): number {
        return amount * 0.15; // 15% international tax
    }
}

