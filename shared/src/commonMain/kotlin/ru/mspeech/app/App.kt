package ru.mspeech.app

import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.height
import androidx.compose.material3.MaterialTheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import ru.mspeech.app.core.network.AppContainer
import ru.mspeech.app.features.auth.debug.AuthDebugButton

@Composable
fun App(appConfig: AppContainer) {
    MaterialTheme {
        AuthDebugButton(authService = appConfig.authService)
        Spacer(modifier = Modifier.height(16.dp))
    }
}