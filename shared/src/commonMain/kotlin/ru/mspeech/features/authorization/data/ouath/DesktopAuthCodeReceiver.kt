package ru.mspeech.features.authorization.data.ouath

import io.ktor.client.call.body
import io.ktor.client.request.forms.submitForm
import io.ktor.http.Parameters
/*
    Класс, наследуемый от интерфейса AuthCodeReceiver для работы c keycloack в декстопе
*/
class DesktopAuthCodeReceiver : AuthCodeReceiver {
    val urlAuth = "https://id.maxow.ru/realms/mID/protocol/openid-connect"
    fun getAuthUrl(port: Int): String {
        return  urlAuth + "auth" +
                "?client_id=mAudio" +
                "&redirect_uri=http%3A%2F%2Flocalhost%3A$port%2Fcallback" +
                "&response_type=code" +
                "&scope=openid+profile+email" +
                "&code_challenge=68-5adDM-_scbf0yu4G7Ps98epVcKA-_8b2eCL7rW7w" +
                "&code_challenge_method=S256"

    }

    fun getAuthToken(): String {
        return "$urlAuth/token"
    }

    override suspend fun changeCodeToTokens(code: String, port : Int): KeycloakTokenResponse {
        val tokenEndPoint = getAuthToken();
        val redirectUri = "http://localhost:$port/callback"
        return client.submitForm(url = tokenEndPoint,
            formParameters = Parameters.build {
                append("grant_type", "authorization_code")
                append("client_id", "mAudio")
                append("code", code)
                append("redirect_uri", redirectUri)
            }).body()
    }
}