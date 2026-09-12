package ru.mspeech.app.features.auth.data

import org.publicvalue.multiplatform.oidc.types.remote.AccessTokenResponse
import ru.mspeech.app.core.network.KtorClient

class AuthService(
    val client : KtorClient,
) {
    suspend fun login() : AccessTokenResponse {
        val flow = client.flowFactory.createAuthFlow(client.openIdClient)
        val tokenResponse : AccessTokenResponse = flow.getAccessToken()
        return tokenResponse
    }
    suspend fun logout(idToken : String) {
        if (idToken.isNotEmpty()) {
            client.openIdClient.endSession(idToken)
        }
    }
}