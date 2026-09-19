package ru.mspeech.app

import androidx.compose.ui.window.Window
import androidx.compose.ui.window.application
import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.appsupport.JvmCodeAuthFlowFactory
import ru.mspeech.app.core.auth.OidcPlatformConfig
import ru.mspeech.app.core.network.KtorClient
import ru.mspeech.app.features.auth.data.DesktopTokenStore
import ru.mspeech.app.features.auth.data.AuthService


fun main() = application {
    val config = OidcPlatformConfig(
        clientId = "mSpeech",
        redirectUri = "http://localhost:8080"
    )

    KtorClient.init(
        config = config,
    )


    @OptIn(ExperimentalOpenIdConnect::class)
    val authService = AuthService(client = KtorClient, tokenStore = DesktopTokenStore(), flowFactory = JvmCodeAuthFlowFactory())
    Window(onCloseRequest = ::exitApplication) {
        App(authService =  authService)
    }
}