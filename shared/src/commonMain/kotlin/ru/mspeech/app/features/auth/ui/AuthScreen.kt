package ru.mspeech.app.features.auth.ui

import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.size
import androidx.compose.material3.Icon
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.ui.Modifier
import androidx.compose.ui.tooling.preview.Preview
import androidx.compose.ui.unit.dp
import mspeech.shared.generated.resources.Res
import mspeech.shared.generated.resources.ic_user_placeholder
import org.jetbrains.compose.resources.painterResource

@Preview
@Composable
fun AuthScreen() {
    Box(
        modifier = Modifier.size(256.dp),
    ) {
        Column {
            Box(modifier = Modifier.size(64.dp)) {
                Icon(painter = painterResource(Res.drawable.ic_user_placeholder), contentDescription = null)
            }
            Text(text = stringResource(Res.string.auth_screen_title))
        }
    }
}