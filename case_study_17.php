<!-- Background: A notification system sends different types of notifications, such as SMS, email, and push notifications. Each type has specific requirements (e.g., SMS requires a phone number, while email requires an email address). The notification interface should avoid requiring any one notification type to provide unnecessary information or implement irrelevant methods.

Question: How would you design the interfaces for notifications? -->


interface SmsNotification{
    sendSms(phoneNumber: string, message: string): void;
}

interface EmailNotification{
    sendEmail(email: string, subject: string, body: string): void;
}

interface PushNotification{
    sendNotification(deviceId: string, message: string): void;
}


class TwilioSmsService implements SmsNotification {
    sendSms(phoneNumber: string, message: string) {
        console.log(`Sending SMS to ${phoneNumber}: ${message}`);
    }
}

class SmtpEmailService implements EmailNotification {
    sendEmail(email: string, subject: string, body: string) {
        console.log(`Sending Email to ${email}: Subject - ${subject}, Body - ${body}`);
    }
}

class GooglePushService implements PushNotification {
    sendNotification(deviceId: string, message: string) {
        console.log(`Sending Push Notification to device ${deviceId}: ${message}`);
    }
}
