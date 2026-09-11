package ru.mspeech.features.authorization.data.ouath

/*
    Класс, наследуемый от интерфейса AuthCodeReceiver для работы c Keycloack в андроиде
 */
class AndroidAuthCodeReceiver : AuthCodeReceiver {
    override suspend fun changeCodeToTokens(
        code: String,
        port: Int
    ): KeycloakTokenResponse {
        TODO("Not yet implemented")
    }
}