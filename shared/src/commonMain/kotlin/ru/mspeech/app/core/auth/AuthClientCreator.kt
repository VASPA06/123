package ru.mspeech.app.core.auth

import org.publicvalue.multiplatform.oidc.OpenIdConnectClient
import org.publicvalue.multiplatform.oidc.types.CodeChallengeMethod

class AuthClientCreator {
    fun createAuthClient(config : OidcPlatformConfig): OpenIdConnectClient {
        return OpenIdConnectClient(discoveryUri = "https://id.maxow.ru/realms/mID/.well-known/openid-configuration") {
            endpoints {
                tokenEndpoint = "https://id.maxow.ru/realms/mID/protocol/openid-connect/token"
                authorizationEndpoint = "https://id.maxow.ru/realms/mID/protocol/openid-connect/auth"
                userInfoEndpoint = null
                endSessionEndpoint = "https://id.maxow.ru/realms/mID/protocol/openid-connect/logout"
            }

            clientId = config.clientId
            clientSecret = null
            scope = "openid profile"
            codeChallengeMethod = CodeChallengeMethod.S256
            redirectUri = config.redirectUri
        }
    }

}