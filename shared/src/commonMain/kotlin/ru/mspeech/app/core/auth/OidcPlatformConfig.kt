package ru.mspeech.app.core.auth

data class OidcPlatformConfig(
    val clientId: String,
    val redirectUri: String
)