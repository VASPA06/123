package ru.mspeech.app.features.auth.data

import com.github.javakeyring.Keyring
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
    private val os = System.getProperty("os.name").lowercase()
    private val dataStorage : Keyring = Keyring.create()
    private val json = Json {
        ignoreUnknownKeys = true
        encodeDefaults = true
    }

    private val tokenFile: File by lazy {
        val baseDir = when {
            os.contains("win") -> File(System.getenv("APPDATA") ?: System.getProperty("user.home"), appName)
            else -> File(System.getProperty("user.home"), ".config/$appName")
        }
        baseDir.mkdirs()
        File(baseDir, "tokens.bin")
    }

    private fun encrypt(bytes: ByteArray): ByteArray {
        return  runCatching {
            if (os.lowercase().contains("win")) {
                Crypt32Util.cryptProtectData(bytes)
            }
            else if(os.contains("mac") || os.contains("nix") || os.contains("nux")) {
                val jsonString = String(bytes, Charsets.UTF_8)
                val jsonTokens = json.decodeFromString<AccessTokenResponse>(jsonString)
                dataStorage.setPassword(
                    "mSpeech",
                    "access_token",
                    jsonTokens.access_token

                )
                dataStorage.setPassword(
                    "mSpeech",
                    "refresh_token",
                    jsonTokens.refresh_token
                )
                dataStorage.setPassword(
                    "mSpeech",
                    "id_token",
                    jsonTokens.id_token
                )
                ByteArray(0)
            }
            else {
                throw UnsupportedOperationException("Unsupported OS")
            }
        }.getOrElse { throw IllegalArgumentException("Error encrypting token.: ${it.message}") }
    }

    private fun decrypt(bytes: ByteArray): ByteArray {
         return runCatching {
            if (os.lowercase().contains("win")) {
                Crypt32Util.cryptUnprotectData(bytes)
            } else if (os.contains("mac") || os.contains("nix") || os.contains("nux")) {
                val accessToken : String = dataStorage.getPassword(
                    "mSpeech",
                    "access_token"
                    )
                val refreshToken : String = dataStorage.getPassword(
                    "mSpeech",
                    "refresh_token",
                )
                val idToken : String = dataStorage.getPassword(
                    "mSpeech",
                    "id_token",
                )
                val token : AccessTokenResponse = AccessTokenResponse(id_token = idToken,
                    refresh_token = refreshToken, access_token = accessToken)
                val bytesArray = json.encodeToString(AccessTokenResponse.serializer(),
                    token).toByteArray(Charsets.UTF_8)
                return bytesArray
            } else {
                throw UnsupportedOperationException("Unsupported OS")
            }
        }.getOrElse { throw IllegalArgumentException("Error during decryption token: ${it.message}") }
    }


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