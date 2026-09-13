package ru.mspeech.app.features.auth.debug

import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.material3.Button
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import kotlinx.coroutines.launch
import ru.mspeech.app.features.auth.data.AuthService

@Composable
fun AuthDebugButton(isLogin : Boolean = true, authService: AuthService) {
    val scope = rememberCoroutineScope()
    Box(modifier = Modifier.fillMaxSize(), contentAlignment = Alignment.Center) {
        Column() {

            Button(
                onClick = {
                    scope.launch {
                        try {
                            authService.login()
                        } catch (e: Exception) {
                            println("Login error: ${e.printStackTrace()}")
                        }
                    }
                }

            ) {
                Text(text = "Click")
            }
            Button(
                onClick = {
                    scope.launch {
                        try {
                            authService.logout()
                        } catch (e: Exception) {
                            println("Login error: ${e.printStackTrace()}")
                        }
                    }
                }
            ) {
                Text(text = "Сlick")
            }
        }

    }
}