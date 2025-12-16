<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Chat AI Otomatis</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .chat-box {
            width: 400px;
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }
        .messages {
            height: 400px;
            overflow-y: auto;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
        }
        .msg {
            margin: 5px 0;
            padding: 8px 12px;
            border-radius: 15px;
            max-width: 75%;
            word-wrap: break-word;
        }
        .user {
            background: #007bff;
            color: white;
            align-self: flex-end;
        }
        .ai {
            background: #e5e5e5;
            align-self: flex-start;
        }
        .input-area {
            display: flex;
        }
        input {
            flex: 1;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 15px;
            margin-left: 5px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<div class="chat-box">
    <div class="messages" id="messages"></div>
    <div class="input-area">
        <input type="text" id="prompt" placeholder="Ketik pesan..." autocomplete="off">
        <button onclick="sendMessage()">Kirim</button>
    </div>
</div>

<script>
    const messages = document.getElementById('messages');

    function appendMessage(text, sender) {
        const div = document.createElement('div');
        div.classList.add('msg', sender);
        div.innerText = text;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    }

    async function sendMessage(autoText = null) {
        const input = document.getElementById('prompt');
        const text = autoText || input.value.trim();
        if (!text) return;

        if (!autoText) appendMessage(text, 'user');
        input.value = '';

        appendMessage('Sedang mengetik...', 'ai');

        const res = await fetch("{{ route('send.chat') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ prompt: text })
        });

        const data = await res.json();

        messages.lastChild.remove();
        appendMessage(data.response, 'ai');
    }

    // 🟢 AUTO REPLY SAAT HALAMAN DIBUKA
    window.onload = function() {
        // Kirim pesan awal otomatis
        sendMessage("Hai, tolong sapa pengguna dengan ramah dan tanya ada yang bisa dibantu.");
    }
</script>
</body>
</html>
