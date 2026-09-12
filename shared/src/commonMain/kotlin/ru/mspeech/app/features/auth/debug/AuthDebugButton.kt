package ru.mspeech.app.features.auth.debug

import androidx.compose.material3.Button
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import kotlinx.coroutines.launch
import ru.mspeech.app.core.network.KtorClient
import ru.mspeech.app.features.auth.data.AuthService

@Composable
fun AuthDebugButton(isLogin : Boolean = true) {
    val scope = rememberCoroutineScope()
    val authService = remember { AuthService(client = KtorClient) }
    Button(
       onClick = {
           scope.launch {
               try {
                   if (isLogin) {
                       authService.login()
                   } else {
                       //
                   }
               } catch (e: Exception) {
                   println("Login error: ${e.message}")
               }
           }
       }
    ) {
        Text(text = "Click")
    }
}