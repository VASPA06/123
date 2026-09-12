package ru.mspeech.app.core.network

import io.ktor.server.cio.*
import io.ktor.server.engine.*
import io.ktor.server.routing.*
import java.net.ServerSocket

/**
 * Для будущих анальных утех
 */

class LocalServer(var port: Int) {
    fun findFreePort(): Unit {
        ServerSocket(0).use {
            it -> port = it.localPort
        }
    }

    fun startServer(port: Int) {
        val server = embeddedServer(
            factory = CIO, port = port,
        )    {
            routing {
                get("/callback") {
                    val code = call.parameters["code"]

                }
            }

        }
        server.start(wait = false)
        server.stop(500, 500)
    }
}