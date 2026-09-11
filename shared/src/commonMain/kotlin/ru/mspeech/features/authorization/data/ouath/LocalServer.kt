package ru.mspeech.features.authorization.data.ouath

import io.ktor.client.engine.cio.CIO
import io.ktor.utils.io.core.use
import kotlinx.coroutines.CompletableDeferred
import java.net.ServerSocket

class LocalServer {
    var serverPort : Int = 0
    fun findFreePort(): Int {
        return ServerSocket(0).use {
                socket -> socket.localPort
        }
    }
    suspend fun runServer(onPortFound: (port: Int) -> Unit): String {
        serverPort = findFreePort()
        val codeDeferred = CompletableDeferred<String>()
        val server = embeddedServer(CIO, serverPort) {
            routing {
                get("/callback") {
                    val code = call.request.queryParameters["code"]
                    if (code != null) {
                        call.respondText("Your code is: $code")
                        codeDeferred.complete(code)
                    }
                }
            }
        }
        server.start(wait = false)
        onPortFound(serverPort)
        try {
            return codeDeferred.await()
        }
        finally {
            server.stop()
        }

    }
}