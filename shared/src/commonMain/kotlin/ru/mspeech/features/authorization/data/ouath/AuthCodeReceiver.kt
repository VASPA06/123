package ru.mspeech.features.authorization.data.ouath

/*
    Общий интерфейс для классов
*/
interface AuthCodeReceiver {
    suspend fun changeCodeToTokens(code: String, port : Int): KeycloakTokenResponse
}