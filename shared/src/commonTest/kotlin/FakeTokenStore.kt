import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.flow.map
import org.publicvalue.multiplatform.oidc.tokenstore.TokenStore
import org.publicvalue.multiplatform.oidc.types.remote.AccessTokenResponse

class FakeTokenStore : TokenStore() {

    private val _tokenResponseFlow = MutableStateFlow<AccessTokenResponse?>(null)
    override val tokenResponseFlow: Flow<AccessTokenResponse?> = _tokenResponseFlow.asStateFlow()
    override val accessTokenFlow: Flow<String?> = _tokenResponseFlow.map { it?.access_token }
    @Deprecated("Use tokenResponseFlow instead")
    override val refreshTokenFlow: Flow<String?> = _tokenResponseFlow.map { it?.refresh_token }
    @Deprecated("Use tokenResponseFlow instead")
    override val idTokenFlow: Flow<String?> = _tokenResponseFlow.map { it?.id_token }

    // 2. Разовые методы чтения:
    override suspend fun getAccessToken(): String? = _tokenResponseFlow.value?.access_token
    override suspend fun getRefreshToken(): String? = _tokenResponseFlow.value?.refresh_token
    override suspend fun getIdToken(): String? = _tokenResponseFlow.value?.id_token
    override suspend fun getTokenResponse(): AccessTokenResponse? = _tokenResponseFlow.value

    // 3. Сохранение и очистка:
    override suspend fun saveTokens(tokens: AccessTokenResponse) {
        _tokenResponseFlow.value = tokens
    }

    override suspend fun removeTokens() {
        _tokenResponseFlow.value = null
    }


    fun setFakeToken(accessToken: String = "test_token_123") {
        _tokenResponseFlow.value = AccessTokenResponse(
            access_token = accessToken,
            refresh_token = "test_refresh_token",
            id_token = "test_id_token",
            token_type = "Bearer"
        )
    }
}