package ru.mspeech.app

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.appsupport.AndroidCodeAuthFlowFactory
import org.publicvalue.multiplatform.oidc.tokenstore.AndroidSettingsTokenStore
import ru.mspeech.app.core.auth.OidcPlatformConfig
import ru.mspeech.app.core.network.KtorClient
import ru.mspeech.app.features.auth.data.AuthService

class MainActivity : ComponentActivity() {
    val config : OidcPlatformConfig = OidcPlatformConfig(
        clientId = "mSpeech",
        redirectUri = "ru.mspeech.app://oauth")

    val flowFactory = AndroidCodeAuthFlowFactory()
    override fun onCreate(savedInstanceState: Bundle?) {
        enableEdgeToEdge()
        super.onCreate(savedInstanceState)

        flowFactory.registerActivity(this)
        KtorClient.init(config)

        @OptIn(ExperimentalOpenIdConnect::class)
        val authService = AuthService(
            client = KtorClient,
            tokenStore = AndroidSettingsTokenStore(context = applicationContext),
            flowFactory = flowFactory)

        setContent {
            App(authService = authService)
        }
    }
}
