package ru.mspeech.app.features.auth.domain

sealed interface AuthResult {
    data object Success : AuthResult
    data object Cancelled : AuthResult
    data object NetworkError : AuthResult
    data class ServerError(val message: String?) : AuthResult
}