package ru.mspeech.app

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.compose.runtime.Composable
import androidx.compose.ui.tooling.preview.Preview
import org.publicvalue.multiplatform.oidc.appsupport.AndroidCodeAuthFlowFactory
import ru.mspeech.app.core.auth.OidcPlatformConfig
import ru.mspeech.app.core.network.KtorClient

class MainActivity : ComponentActivity() {
    val config : OidcPlatformConfig = OidcPlatformConfig(
        clientId = "mSpeech",
        redirectUri = "ru.mspeech.app:/oauth")
    val flowFactory = AndroidCodeAuthFlowFactory()
    override fun onCreate(savedInstanceState: Bundle?) {
        enableEdgeToEdge()
        super.onCreate(savedInstanceState)

        flowFactory.registerActivity(this)
        KtorClient.init(config, flowFactory = flowFactory)

        setContent {
            App()
        }
    }
}

@Preview
@Composable
fun AppAndroidPreview() {
    App()
}