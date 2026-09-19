package ru.mspeech.app

import androidx.compose.ui.window.Window
import androidx.compose.ui.window.application
import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.appsupport.JvmCodeAuthFlowFactory
import ru.mspeech.app.core.auth.AuthClientCreator
import ru.mspeech.app.core.auth.OidcPlatformConfig
import ru.mspeech.app.core.network.AppContainer
import ru.mspeech.app.features.auth.data.DesktopTokenStore


@OptIn(ExperimentalOpenIdConnect::class)
fun main() = application {
    val config = OidcPlatformConfig(
        clientId = "mSpeech",
        redirectUri = "http://localhost:8080"
    )
    val authClient = AuthClientCreator().createAuthClient(config)
    val appContainer = AppContainer(
        tokenStore = DesktopTokenStore(),
        openIdClient = authClient,
        flowFactory = JvmCodeAuthFlowFactory(),
    )
    Window(onCloseRequest = ::exitApplication) {
        App(appConfig = appContainer)
    }
}