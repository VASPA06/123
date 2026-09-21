package ru.mspeech.app.features.auth.ui.data

sealed interface AuthState {
    data object Idle : AuthState
    data object Loading : AuthState
    data class Authenticated(val userId: String) : AuthState
    data class Error(val message: String) : AuthState
}