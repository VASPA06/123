package ru.mspeech.app.features.auth.ui

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import ru.mspeech.app.features.auth.data.AuthService
import ru.mspeech.app.features.auth.domain.AuthResult
import ru.mspeech.app.features.auth.ui.data.AuthState

class AuthViewModel(
    val authService : AuthService,
) : ViewModel() {
    private val startState : AuthState = AuthState.Idle
    private var _authState = MutableStateFlow<AuthState>(startState)
    val authState = _authState.asStateFlow()
    private suspend fun checkAuthState() {
        if (authService.checkAuth()) {
            _authState.value = AuthState.Authenticated("1")
        } else {
            _authState.value = AuthState.Idle
        }
    }
    fun onLoginClicked() {
        viewModelScope.launch {
            val authResult : AuthResult = authService.login()
            _authState.value = when (authResult) {
                is AuthResult.Success -> {
                    AuthState.Authenticated("1") }
                is AuthResult.Cancelled -> {
                    AuthState.Idle}
                is AuthResult.NetworkError -> {
                    AuthState.Error("Network error")}
                is AuthResult.ServerError -> {
                    AuthState.Error("Server error")}
            }
        }

    }
    fun onLogoutClicked() {
        viewModelScope.launch {
            _authState.value = AuthState.Loading
            authService.logout()
            _authState.value = AuthState.Idle
        }
    }
}