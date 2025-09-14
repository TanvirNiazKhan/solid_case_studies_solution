<!-- Background: A multi-functional printer can print, scan, copy, and fax. However, some models are simpler and only support printing and scanning, while others support all four functions. The printer's interface should not force simpler models to implement unnecessary methods.

Question: How would you design interfaces for the printer functions? -->

// Interface Segregation Principle

interface CanPrint{
    print();
    
}

interface CanScan{
    scan();
}
interface CanCopy{
    copy();
}
interface CanFax{
    fax();
}

class SimplePrinter implements CanPrint, CanScan {
    print() {
        console.log("Printing document...");
    }

    scan() {
        console.log("Scanning document...");
    }
}

class MultiFunctionPrinter implements CanPrint, CanScan, CanCopy, CanFax {
    print() {
        console.log("Printing document...");
    }

    scan() {
        console.log("Scanning document...");
    }

    copy() {
        console.log("Copying document...");
    }

    fax() {
        console.log("Faxing document...");
    }
}
