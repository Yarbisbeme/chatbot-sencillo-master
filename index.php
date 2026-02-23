<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Soporte IA - ITLA</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
</head>
<body>
    <div class="wrapper">
        <div class="title">Soporte Técnico ChatBot</div>
        <div class="form" id="chat-box">
            <div class="bot-inbox inbox">
                <div class="icon"><i class="fas fa-robot"></i></div>
                <div class="msg-header">
                    <p>Hola, soy tu asistente de soporte. ¿En qué puedo ayudarte hoy?</p>
                </div>
            </div>
        </div>
        <div class="typing-field">
            <div class="input-data">
                <input id="data" type="text" placeholder="Escribe tu problema aquí..." required>
                <button id="send-btn">Enviar</button>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Función para enviar el mensaje
            $("#send-btn").on("click", function() {
                $value = $("#data").val();
                if ($value == "") return; // No enviar si está vacío

                // 1. Agregar el mensaje del usuario al chat
                $userMsg = '<div class="user-inbox inbox"><div class="msg-header"><p>' + $value + '</p></div></div>';
                $("#chat-box").append($userMsg);
                $("#data").val(''); // Limpiar el input

                // 2. Iniciar AJAX para consultar a message.php
                $.ajax({
                    url: 'message.php',
                    type: 'POST',
                    data: { text: $value }, // Enviamos el campo 'text' que espera el PHP
                    success: function(result) {
                        // 3. Agregar la respuesta del bot que viene de la BD 'IA'
                        $botReply = '<div class="bot-inbox inbox"><div class="icon"><i class="fas fa-robot"></i></div><div class="msg-header"><p>' + result + '</p></div></div>';
                        $("#chat-box").append($botReply);
                        
                        // Scroll automático hacia abajo
                        $("#chat-box").scrollTop($("#chat-box")[0].scrollHeight);
                    },
                    error: function() {
                        alert("Error de comunicación con el servidor.");
                    }
                });
            });

            // Permitir enviar con la tecla Enter
            $("#data").keypress(function(e) {
                if(e.which == 13) {
                    $("#send-btn").click();
                }
            });
        });
    </script>
</body>
</html>