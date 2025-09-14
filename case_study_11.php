<!-- Background: A web application requires logging for various events, initially using a specific logging library. However, there might be a need to replace or extend the logging system in the future (e.g., to support a cloud-based logging service or custom logging formats).
 Question: How would you design the logging system to allow easy replacement or addition of different logging implementations without modifying the main application code?
 -->

// Dependency Inversion Principle

interface Logger {
    getLog()
}

class CloudLogger implements Logger {
    getLog() { return "cloud logging" }
}

class CustomLogger implements Logger {
    getLog() { return "custom logging" }
}

class LoggerService {
    private logger: Logger
    
    constructor(logger: Logger) {
        this.logger = logger
    }
    
    log(message) {
        this.logger.getLog()
    }
}


@Module({
    controllers: [LoggerController],
    providers: [
        LoggerService,
        { provide: 'LOGGER_PROVIDER', useClass: CloudLogger },
        // { provide: 'LOGGER_PROVIDER', useClass: CustomLogger }
    ]
})
