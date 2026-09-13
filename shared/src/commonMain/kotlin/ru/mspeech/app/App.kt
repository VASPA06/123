package ru.mspeech.app

import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.height
import androidx.compose.material3.MaterialTheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import ru.mspeech.app.features.auth.data.AuthService
import ru.mspeech.app.features.auth.debug.AuthDebugButton

@Composable
fun App(authService: AuthService) {
    MaterialTheme {
        AuthDebugButton(authService = authService)
        Spacer(modifier = Modifier.height(16.dp))
    }
}