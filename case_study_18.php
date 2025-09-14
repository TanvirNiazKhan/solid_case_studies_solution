<!-- Background: A mobile application sends notifications to users through various channels, such as email and SMS. The platform wants to add additional channels (e.g., push notifications, in-app alerts) in the future. New notification types should be integrated without changing existing notification classes.

Question: How would you design a notification system that allows the addition of new notification channels without modifying existing code? -->


interface Notification {
    send(message: string): void;
}

classs EmailNotification implements Notification {
    send(message: string) {
        console.log(`Sending Email: ${message}`);
    }
}

class SmsNotification implements Notification {
    send(message: string) {
        console.log(`Sending SMS: ${message}`);
    }
}

class PushNotification implements Notification {
    send(message: string) {
        console.log(`Sending Push Notification: ${message}`);
    }
}


class NotificationService {
  constructor(private readonly channels: Notification[]) {}
  notifyAll(message: string) {
    for (const c of this.channels) c.send(message);
  }
}
