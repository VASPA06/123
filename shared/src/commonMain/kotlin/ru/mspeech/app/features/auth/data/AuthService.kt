package ru.mspeech.app.features.auth.data

import co.touchlab.kermit.Logger
import io.ktor.utils.io.*
import kotlinx.io.IOException
import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.OpenIdConnectClient
import org.publicvalue.multiplatform.oidc.flows.CodeAuthFlowFactory
import org.publicvalue.multiplatform.oidc.tokenstore.TokenStore
import org.publicvalue.multiplatform.oidc.types.remote.AccessTokenResponse
import ru.mspeech.app.features.auth.domain.AuthResult
import java.nio.channels.UnresolvedAddressException

@OptIn(ExperimentalOpenIdConnect::class)
class AuthService(
    val client : OpenIdConnectClient,
    val flowFactory: CodeAuthFlowFactory,
    val tokenStore : TokenStore,
) {

    private val log = Logger.withTag("AuthService")

    suspend fun login(): AuthResult {
        return try {
            val flow = flowFactory.createAuthFlow(client)
            val tokens: AccessTokenResponse = flow.getAccessToken()
            tokenStore.saveTokens(
                accessToken = tokens.access_token,
                refreshToken = tokens.refresh_token,
                idToken = tokens.id_token
            )
            log.d { "Successfully authenticated: \n { access_token: ${tokens.access_token.take(10)},\n" +
                    " refresh_token: ${tokens.refresh_token?.take(10)}, \n id_token: ${tokens.id_token?.take(10)}\n}" }
            AuthResult.Success

        } catch (e: Exception) {
            if (isUserCancelled(e)) {
                log.e { "User cancelled: ${e.message}" }
                AuthResult.Cancelled

            }
            else if (isNetworkError(e)) {
                log.e { "Server exception: ${e.message}" }
                AuthResult.NetworkError
            }
            else {
                log.e { "Another exception: ${e.message}"  }
                AuthResult.NetworkError
            }
        }
    }

    suspend fun logout() {
        val idToken : String? = tokenStore.getIdToken()
        if (idToken != null) {
            try {
                client.endSession(idToken)
            } catch (e: Exception) {
                log.e("Could not end session", e)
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
    private fun isUserCancelled(e: Exception): Boolean {
        return e is CancellationException
    }

    private fun isNetworkError(e: Exception): Boolean {
        return e is IOException || e is UnresolvedAddressException
    }
}