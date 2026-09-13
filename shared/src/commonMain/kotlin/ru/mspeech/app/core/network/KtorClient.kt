package ru.mspeech.app.core.network

import io.ktor.client.*
import io.ktor.client.engine.cio.*
import io.ktor.client.plugins.contentnegotiation.*
import io.ktor.serialization.kotlinx.json.*
import org.publicvalue.multiplatform.oidc.OpenIdConnectClient
import ru.mspeech.app.core.auth.AuthClientCreator
import ru.mspeech.app.core.auth.OidcPlatformConfig

object KtorClient {
    lateinit var httpClient : HttpClient
    lateinit var openIdClient: OpenIdConnectClient
    fun init(config : OidcPlatformConfig) {
        httpClient = HttpClient(CIO) {
            install(ContentNegotiation) {
                json()
            }

        }
        openIdClient = AuthClientCreator().createAuthClient(config)
    }
}