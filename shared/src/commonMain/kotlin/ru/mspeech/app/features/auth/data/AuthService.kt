package ru.mspeech.app.features.auth.data

import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.flows.CodeAuthFlowFactory
import org.publicvalue.multiplatform.oidc.tokenstore.TokenStore
import org.publicvalue.multiplatform.oidc.types.remote.AccessTokenResponse
import ru.mspeech.app.core.network.KtorClient

@OptIn(ExperimentalOpenIdConnect::class)
class AuthService(
    val client : KtorClient,
    val tokenStore : TokenStore,
    val flowFactory : CodeAuthFlowFactory,
) {
    suspend fun login(): Unit {
        val flow = flowFactory.createAuthFlow(client.openIdClient)
        val tokens: AccessTokenResponse = flow.getAccessToken()
        tokenStore.saveTokens(
            accessToken = tokens.access_token ?: "",
            refreshToken = tokens.refresh_token,
            idToken = tokens.id_token
        )
    }

    suspend fun logout() {
        val idToken : String? = tokenStore.getIdToken()
        if (idToken != null) {
            try {
                client.openIdClient.endSession(idToken)
            } catch (e: Exception) {
                println(e)
            }
        }
        tokenStore.removeTokens()
    }

    suspend fun checkAuth() : Boolean {
        if (tokenStore.getAccessToken() != null) {
            return true
        }
        return false
    }
}