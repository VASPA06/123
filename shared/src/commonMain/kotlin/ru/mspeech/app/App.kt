package ru.mspeech.app

import androidx.compose.material3.MaterialTheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.tooling.preview.Preview
import ru.mspeech.app.features.auth.debug.AuthDebugButton

@Composable
@Preview
fun App() {
    MaterialTheme {
        AuthDebugButton()
    }
}