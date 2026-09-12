package ru.mspeech.app.core.network

import io.ktor.client.*
import io.ktor.client.engine.cio.*
import io.ktor.client.plugins.contentnegotiation.*
import io.ktor.serialization.kotlinx.json.*
import org.publicvalue.multiplatform.oidc.OpenIdConnectClient
import org.publicvalue.multiplatform.oidc.appsupport.CodeAuthFlowFactory
import ru.mspeech.app.core.auth.AuthClientCreator
import ru.mspeech.app.core.auth.OidcPlatformConfig

object KtorClient {
    lateinit var httpClient : HttpClient
    lateinit var openIdClient: OpenIdConnectClient
    lateinit var flowFactory: CodeAuthFlowFactory
    fun init(config : OidcPlatformConfig, flowFactory: CodeAuthFlowFactory) {
        httpClient = HttpClient(CIO) {
            install(ContentNegotiation) {
                json()
            }
        }
        openIdClient = AuthClientCreator().createAuthClient(config)
        this.flowFactory = flowFactory
    }
}