
import io.ktor.client.request.*
import io.ktor.http.*
import kotlinx.coroutines.CancellationException
import kotlinx.coroutines.test.runTest
import org.publicvalue.multiplatform.oidc.OpenIdConnectClient
import org.publicvalue.multiplatform.oidc.flows.CodeAuthFlow
import org.publicvalue.multiplatform.oidc.flows.CodeAuthFlowFactory
import org.publicvalue.multiplatform.oidc.flows.EndSessionFlow
import org.publicvalue.multiplatform.oidc.flows.Pkce
import org.publicvalue.multiplatform.oidc.types.AuthCodeRequest
import org.publicvalue.multiplatform.oidc.types.remote.AccessTokenResponse
import ru.mspeech.app.features.auth.data.AuthService
import ru.mspeech.app.features.auth.domain.AuthResult
import java.io.IOException
import java.nio.channels.UnresolvedAddressException
import kotlin.test.*

class AuthServiceTest {

    private val dummyClient = OpenIdConnectClient(discoveryUri = "<discovery url>") { clientId = "test"}
    private val dummyTokenResponse : AccessTokenResponse = AccessTokenResponse(
        access_token = "valid_test_token_123",
        refresh_token = "valid_refresh_token",
        id_token = "valid_id_token",
        token_type = "Bearer"
    )
    private val dummyRequest : AuthCodeRequest = AuthCodeRequest(
        url = Url("https://localhost"),
        config = dummyClient.config,
        pkce = Pkce(
            codeChallenge = "test",
            codeVerifier = "test"
        ),
        state = "test_state",
        nonce = "test_nonce"
    )
    private val flowFactory = object : CodeAuthFlowFactory {
        override fun createAuthFlow(client: OpenIdConnectClient): CodeAuthFlow {
            return object : CodeAuthFlow {
                override suspend fun startLogin(configureAuthUrl: (URLBuilder.() -> Unit)?):
                        AuthCodeRequest {
                    return dummyRequest
                }
                override suspend fun canContinueLogin(): Boolean = true

                override suspend fun continueLogin(configureTokenExchange: (HttpRequestBuilder.() -> Unit)?
                ): AccessTokenResponse {
                    return dummyTokenResponse
                }
            }
        }

        override fun createEndSessionFlow(client: OpenIdConnectClient): EndSessionFlow {
            return error("Not needed")
        }
    }

    private lateinit var fakeStore: FakeTokenStore
    private lateinit var authService: AuthService

    @BeforeTest
    fun setUp() {
        fakeStore = FakeTokenStore()
        authService = AuthService(
            client = dummyClient,
            flowFactory = flowFactory,
            tokenStore = fakeStore
        )
    }


    @Test
    fun `when token store is empty then checkAuth returns false`() = runTest {
        assertFalse(authService.checkAuth())
    }

    @Test
    fun `when token exists then checkAuth returns true`() = runTest {
        fakeStore.setFakeToken("my_test_token")
        assertTrue(authService.checkAuth())
    }

    @Test
    fun `when called we created token, it always returns true`() = runTest {
        authService.login()
        assertTrue { authService.checkAuth() }
    }

    @Test
    fun `when called we destroy token, it returns failed`() = runTest {
        authService.login()
        authService.logout()
        assertFalse { authService.checkAuth() }
    }

    @Test
    fun `when called end session, it returns CancellationException`() = runTest {
        val flowFactory = object : CodeAuthFlowFactory {
            override fun createAuthFlow(client: OpenIdConnectClient): CodeAuthFlow {
                return object : CodeAuthFlow {
                    override suspend fun startLogin(configureAuthUrl: (URLBuilder.() -> Unit)?): AuthCodeRequest {
                        return dummyRequest
                    }

                    override suspend fun canContinueLogin(): Boolean = true

                    override suspend fun continueLogin(configureTokenExchange: (HttpRequestBuilder.() -> Unit)?): AccessTokenResponse {
                        throw CancellationException("User cancelled login")
                    }

                }
            }
            override fun createEndSessionFlow(client: OpenIdConnectClient): EndSessionFlow {
                throw IllegalAccessException("Not needed")
            }
        }
        val authServiceError = AuthService(
            client = dummyClient,
            flowFactory = flowFactory,
            tokenStore = FakeTokenStore()
        )
        val result = authServiceError.login()
        assertEquals<AuthResult>(AuthResult.Cancelled, result)
    }
    @Test
    fun `when called not network, it return IOException `() = runTest {
        val flowFactory = object : CodeAuthFlowFactory {
            override fun createAuthFlow(client: OpenIdConnectClient): CodeAuthFlow {
                return object : CodeAuthFlow {
                    override suspend fun startLogin(configureAuthUrl: (URLBuilder.() -> Unit)?): AuthCodeRequest {
                        return dummyRequest
                    }

                    override suspend fun canContinueLogin(): Boolean = true

                    override suspend fun continueLogin(configureTokenExchange: (HttpRequestBuilder.() -> Unit)?): AccessTokenResponse {
                        throw IOException("Network failure")
                    }

                }
            }

            override fun createEndSessionFlow(client: OpenIdConnectClient): EndSessionFlow {
                throw IllegalAccessException("Not needed")
            }
        }
        val authServiceError = AuthService(
            client = dummyClient,
            flowFactory = flowFactory,
            tokenStore = FakeTokenStore()
        )
        val result = authServiceError.login()
        assertEquals<AuthResult>(AuthResult.NetworkError, result)
    }
    @Test
    fun `when called not code, it return UnresolvedAddressException `() = runTest {
        val flowFactory = object : CodeAuthFlowFactory {
            override fun createAuthFlow(client: OpenIdConnectClient): CodeAuthFlow {
                return object : CodeAuthFlow {
                    override suspend fun startLogin(configureAuthUrl: (URLBuilder.() -> Unit)?): AuthCodeRequest {
                        return dummyRequest
                    }

                    override suspend fun canContinueLogin(): Boolean = true

                    override suspend fun continueLogin(configureTokenExchange: (HttpRequestBuilder.() -> Unit)?): AccessTokenResponse {
                        throw UnresolvedAddressException()
                    }

                }
            }

            override fun createEndSessionFlow(client: OpenIdConnectClient): EndSessionFlow {
                throw IllegalAccessException("Not needed")
            }
        }
        val authServiceError = AuthService(
            client = dummyClient,
            flowFactory = flowFactory,
            tokenStore = FakeTokenStore()
        )
        val result = authServiceError.login()
        assertEquals<AuthResult>(AuthResult.NetworkError, result)
    }
}