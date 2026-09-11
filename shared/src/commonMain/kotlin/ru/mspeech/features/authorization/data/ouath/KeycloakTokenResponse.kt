package ru.mspeech.features.authorization.data.ouath

import kotlinx.serialization.SerialName
import kotlinx.serialization.Serializable

/*
    Класс для автоматической сериализации json токена из сервера:
    Поля:
    @SerialName("access_token") accessToken для подтверждающего токена
    @SerialName("refresh_token") val refreshToken для токена, который обновляет
    @SerialName("expires_in") val expiresIn: Long = 0,
    @SerialName("token_type") val tokenType: String = ""
 */

@Serializable
class KeycloakTokenResponse {
    @SerialName("access_token") val accessToken: String = ""
    @SerialName("refresh_token") val refreshToken: String? = null
    @SerialName("expires_in") val expiresIn: Long = 0
    @SerialName("token_type") val tokenType: String = ""
}