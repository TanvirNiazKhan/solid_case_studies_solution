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

class LoggerModule {
    private loggerType: string
    
    constructor(loggerType) {
        this.loggerType = loggerType
    }
    
    createLogger(): Logger {
        if (loggerType == "cloud") return new CloudLogger()
        if (loggerType == "custom") return new CustomLogger()
    }
    
    getLoggerService(): LoggerService {
        logger = this.createLogger()
        return new LoggerService(logger)
    }
}

class Main {
    run() {
        cloudModule = new LoggerModule("cloud")
        loggerService = cloudModule.getLoggerService()
        loggerService.log("message")
        
        customModule = new LoggerModule("custom")
        loggerService = customModule.getLoggerService()
        loggerService.log("message")
    }
}
