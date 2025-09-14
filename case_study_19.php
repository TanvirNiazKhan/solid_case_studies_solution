<!-- Background: A warehouse needs an automated inventory system to manage items stored across various locations. The system must track item quantities, update stock levels when items are added or removed, and notify warehouse staff when inventory is low or restocked. The system will also generate reports on stock movements and item status. 

Question: What are the classes you might need in this software solution? -->


class InventoryService{
    constructor(private items: Item[], private notificationService: NotificationService) {}

    checkInventory(threshold: number) {
        this.items.forEach(item => {
            if(item.checkQuantity() < threshold){
                this.notificationService.notify();
            }
        });
    }

}


class Item{
    updateQuantity();
    checkQuantity();

}


class NotificationService{
    notify();
}

class Staff{

}

class ReportService{
    generateReport();
}
