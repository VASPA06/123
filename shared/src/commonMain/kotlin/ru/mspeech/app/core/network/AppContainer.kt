package ru.mspeech.app.core.network

import co.touchlab.kermit.Logger
import io.ktor.client.*
import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.OpenIdConnectClient
import org.publicvalue.multiplatform.oidc.flows.CodeAuthFlowFactory
import org.publicvalue.multiplatform.oidc.tokenstore.TokenStore
import ru.mspeech.app.features.auth.data.AuthService

@OptIn(ExperimentalOpenIdConnect::class)
class AppContainer(
    val tokenStore: TokenStore,
    val openIdClient: OpenIdConnectClient,
    val flowFactory: CodeAuthFlowFactory,
    val httpClient: HttpClient
) {
    private val logger = Logger.withTag("AppContainer")
    @OptIn(ExperimentalOpenIdConnect::class)
    val authService: AuthService by lazy {
        logger.d { "Created AuthService" }
        AuthService(
            client = openIdClient,
            flowFactory = flowFactory,
            tokenStore = tokenStore
        )
    }

}