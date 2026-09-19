package ru.mspeech.app.core.network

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
    @OptIn(ExperimentalOpenIdConnect::class)
    val authService: AuthService by lazy {
        AuthService(
            client = openIdClient,
            flowFactory = flowFactory,
            tokenStore = tokenStore
        )
    }
}