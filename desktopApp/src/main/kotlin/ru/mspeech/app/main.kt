package ru.mspeech.app

import androidx.compose.ui.window.Window
import androidx.compose.ui.window.application
import org.publicvalue.multiplatform.oidc.appsupport.JvmCodeAuthFlowFactory
import ru.mspeech.app.core.auth.OidcPlatformConfig
import ru.mspeech.app.core.network.KtorClient


fun main() = application {
    val config = OidcPlatformConfig(
        clientId = "mSpeech-desktop",
        redirectUri = "http://localhost:8080"
    )

    KtorClient.init(
        config = config,
        flowFactory = JvmCodeAuthFlowFactory()
    )

    Window(onCloseRequest = ::exitApplication) {
        App()
    }
}