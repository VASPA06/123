package ru.mspeech.app.features.auth

import com.sun.jna.platform.win32.Crypt32Util
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.serialization.json.Json
import org.publicvalue.multiplatform.oidc.ExperimentalOpenIdConnect
import org.publicvalue.multiplatform.oidc.tokenstore.TokenStore
import org.publicvalue.multiplatform.oidc.types.remote.AccessTokenResponse
import java.io.File

@OptIn(ExperimentalOpenIdConnect::class)
class DesktopTokenStore(
    val appName: String = "mSpeech",
) : TokenStore() {

    private val json = Json {
        ignoreUnknownKeys = true
        encodeDefaults = true
    }

    private val tokenFile: File by lazy {
        val os = System.getProperty("os.name").lowercase()
        val baseDir = when {
            os.contains("win") -> File(System.getenv("APPDATA") ?: System.getProperty("user.home"), appName)
            else -> File(System.getProperty("user.home"), ".config/$appName")
        }
        baseDir.mkdirs()
        File(baseDir, "tokens.bin")
    }

    private fun encrypt(bytes: ByteArray): ByteArray = runCatching {
        if (System.getProperty("os.name").lowercase().contains("win")) {
            Crypt32Util.cryptProtectData(bytes)
        } else {
            throw UnsupportedOperationException()
        }
    }.getOrDefault(bytes)

    private fun decrypt(bytes: ByteArray): ByteArray = runCatching {
        if (System.getProperty("os.name").lowercase().contains("win")) {
            Crypt32Util.cryptUnprotectData(bytes)
        } else {
            bytes
        }
    }.getOrDefault(bytes)

    private fun loadSavedTokens(): AccessTokenResponse? = runCatching {
        if (!tokenFile.exists() || tokenFile.length() == 0L) return null
        val encryptedBytes = tokenFile.readBytes()
        val decryptedBytes = decrypt(encryptedBytes)
        json.decodeFromString<AccessTokenResponse>(decryptedBytes.decodeToString())
    }.getOrNull()

    private val initialTokens = loadSavedTokens()

    private val _tokenResponseFlow = MutableStateFlow<AccessTokenResponse?>(initialTokens)
    override val tokenResponseFlow: Flow<AccessTokenResponse?> = _tokenResponseFlow.asStateFlow()

    private val _accessTokenFlow = MutableStateFlow(initialTokens?.access_token)
    private val _refreshTokenFlow = MutableStateFlow(initialTokens?.refresh_token)
    private val _idTokenFlow = MutableStateFlow(initialTokens?.id_token)

    @Deprecated("Use tokenResponseFlow instead")
    override val accessTokenFlow: Flow<String?> = _accessTokenFlow.asStateFlow()

    @Deprecated("Use tokenResponseFlow instead")
    override val refreshTokenFlow: Flow<String?> = _refreshTokenFlow.asStateFlow()

    @Deprecated("Use tokenResponseFlow instead")
    override val idTokenFlow: Flow<String?> = _idTokenFlow.asStateFlow()

    override suspend fun getAccessToken(): String? = _accessTokenFlow.value
    override suspend fun getRefreshToken(): String? = _refreshTokenFlow.value
    override suspend fun getIdToken(): String? = _idTokenFlow.value
    override suspend fun getTokenResponse(): AccessTokenResponse? = _tokenResponseFlow.value

    override suspend fun saveTokens(tokens: AccessTokenResponse) {
        runCatching {
            val jsonString = json.encodeToString(tokens)
            val encryptedBytes = encrypt(jsonString.encodeToByteArray())
            tokenFile.writeBytes(encryptedBytes)
        }.onFailure {
            it.printStackTrace()
        }

        _tokenResponseFlow.value = tokens
        _accessTokenFlow.value = tokens.access_token
        _refreshTokenFlow.value = tokens.refresh_token
        _idTokenFlow.value = tokens.id_token
    }

    override suspend fun removeTokens() {
        runCatching {
            if (tokenFile.exists()) {
                tokenFile.delete()
            }
        }
        _tokenResponseFlow.value = null
        _accessTokenFlow.value = null
        _refreshTokenFlow.value = null
        _idTokenFlow.value = null
    }
}