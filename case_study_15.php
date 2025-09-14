<!-- Background: An application initially uses a local database for user authentication. Later, it might switch to an external identity provider, such as OAuth or SAML. The core authentication and authorization logic should remain unaffected by the change in authentication providers.

Question: How would you design the authentication module so that it can integrate different authentication providers without needing to modify the main authentication logic?
 -->

interface AuthProvider {
    authenticate(credentials): boolean;
}

class LocalAuthProvider implements AuthProvider {
    authenticate(credentials); 
}

class OAuthAuthProvider implements AuthProvider {
    authenticate(credentials);
}

class AuthService {
    constructor(@Inject('AUTH_PROVIDER') private provider: AuthProvider) {}

    login(credentials) {
        return this.provider.authenticate(credentials);
    }
}

@Module({
    controllers: [AuthController],
    providers: [
        AuthService,
        { provide: 'AUTH_PROVIDER', useClass: LocalAuthProvider },
        // { provide: 'AUTH_PROVIDER', useClass: OAuthAuthProvider }
    ]
})
class AuthModule {}
