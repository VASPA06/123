package ru.mspeech.app.core.network

import io.ktor.client.*
import io.ktor.client.engine.cio.*
import io.ktor.client.plugins.auth.*
import io.ktor.client.plugins.contentnegotiation.*
import io.ktor.serialization.kotlinx.json.*
import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.OpenIdConnectClient
import org.publicvalue.multiplatform.oidc.ktor.oidcBearer
import org.publicvalue.multiplatform.oidc.tokenstore.TokenRefreshHandler
import org.publicvalue.multiplatform.oidc.tokenstore.TokenStore
import ru.mspeech.app.core.auth.OidcPlatformConfig

@OptIn(ExperimentalOpenIdConnect::class)
object KtorClient {
    fun init(
        config: OidcPlatformConfig,
        tokenStore: TokenStore,
        refreshHandler: TokenRefreshHandler,
        openIdClient: OpenIdConnectClient,

    ): HttpClient {
        return HttpClient(CIO) {
            install(ContentNegotiation) {
                json()
            }
            install(Auth) {
                oidcBearer(
                    tokenStore = tokenStore,
                    refreshHandler = refreshHandler,
                    client = openIdClient,
                )
            }

        }

    }
}