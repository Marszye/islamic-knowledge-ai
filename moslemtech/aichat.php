<?php
session_start();

// Handle logout - redirect to index.php
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit();
}

// Check if token is provided and valid
$valid_tokens = ['kebangkitan2025', 'ai4muslim', 'dakwahdigital']; // You can change these tokens
$access_granted = false;

if (isset($_GET['token']) && in_array($_GET['token'], $valid_tokens)) {
    $_SESSION['ai_access'] = true;
    $access_granted = true;
} elseif (isset($_SESSION['ai_access'])) {
    $access_granted = true;
}

// Handle token submission
if (isset($_POST['token'])) {
    if (in_array($_POST['token'], $valid_tokens)) {
        $_SESSION['ai_access'] = true;
        $access_granted = true;
    } else {
        $error_message = "Token tidak valid. Silakan hubungi admin.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoslemTech AI Chat - Konsultan AI untuk Muslim</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gold: #D4AF37;
            --light-gold: #F4E5A3;
            --dark-gold: #B8941F;
            --white: #FFFFFF;
            --cream: #FFFEF7;
            --dark-bg: #1a1a1a;
            --sidebar-bg: #2d2d2d;
            --message-bg: #f5f5f5;
            --user-message: #D4AF37;
            --ai-message: #ffffff;
            --border-color: #e0e0e0;
            --text-primary: #333333;
            --text-secondary: #666666;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--cream);
            height: 100vh;
            overflow: hidden;
        }

        <?php if (!$access_granted): ?>
        /* Token Page Styles */
        .token-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--cream) 0%, var(--white) 100%);
            padding: 20px;
        }

        .token-card {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(212, 175, 55, 0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .token-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 2rem;
        }

        .token-title {
            font-size: 1.8rem;
            color: var(--text-primary);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .token-subtitle {
            color: var(--text-secondary);
            margin-bottom: 30px;
        }

        .token-form {
            margin-bottom: 20px;
        }

        .token-input {
            width: 100%;
            padding: 15px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            margin-bottom: 15px;
            transition: border-color 0.3s ease;
        }

        .token-input:focus {
            outline: none;
            border-color: var(--primary-gold);
        }

        .token-btn {
            background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
            color: var(--white);
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .token-btn:hover {
            transform: translateY(-2px);
        }

        .error-message {
            background: #ff4444;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .back-link {
            color: var(--primary-gold);
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        <?php else: ?>
        /* Chat Interface Styles */
        .chat-container {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: var(--white);
            padding: 20px;
            border-right: 1px solid #333;
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #444;
        }

        .sidebar-logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        .sidebar-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .new-chat-btn {
            background: var(--primary-gold);
            color: var(--white);
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
            font-weight: 500;
            margin-bottom: 20px;
            transition: background 0.3s ease;
        }

        .new-chat-btn:hover {
            background: var(--dark-gold);
        }

        .chat-history {
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }

        .chat-item {
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .chat-item:hover {
            background: rgba(212, 175, 55, 0.1);
        }

        .chat-item.active {
            background: rgba(212, 175, 55, 0.2);
            opacity: 1;
        }

        .main-chat {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--white);
        }

        .chat-header {
            background: var(--white);
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .logout-btn {
            background: #ff4444;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #cc3333;
            transform: translateY(-1px);
        }

        .messages-container {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: var(--cream);
        }

        .message {
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
        }

        .message.user {
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .message.user .message-avatar {
            background: var(--primary-gold);
            color: var(--white);
        }

        .message.ai .message-avatar {
            background: var(--sidebar-bg);
            color: var(--white);
        }

        .message-content {
            max-width: 70%;
            padding: 15px 20px;
            border-radius: 20px;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .message.user .message-content {
            background: var(--primary-gold);
            color: var(--white);
            border-bottom-right-radius: 5px;
        }

        .message.ai .message-content {
            background: var(--white);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-bottom-left-radius: 5px;
        }

        .input-container {
            padding: 20px;
            background: var(--white);
            border-top: 1px solid var(--border-color);
        }

        .input-form {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .message-input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid var(--border-color);
            border-radius: 25px;
            resize: none;
            min-height: 50px;
            max-height: 120px;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
        }

        .message-input:focus {
            border-color: var(--primary-gold);
        }

        .send-btn {
            background: var(--primary-gold);
            color: var(--white);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: background 0.3s ease;
        }

        .send-btn:hover {
            background: var(--dark-gold);
        }

        .send-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .loading {
            display: flex;
            gap: 4px;
            padding: 10px;
        }

        .loading-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--text-secondary);
            animation: loading 1.4s infinite ease-in-out;
        }

        .loading-dot:nth-child(1) { animation-delay: -0.32s; }
        .loading-dot:nth-child(2) { animation-delay: -0.16s; }

        @keyframes loading {
            0%, 80%, 100% { transform: scale(0); }
            40% { transform: scale(1); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -260px;
                transition: left 0.3s ease;
                z-index: 1000;
                height: 100vh;
            }

            .sidebar.open {
                left: 0;
            }

            .main-chat {
                width: 100%;
            }

            .message-content {
                max-width: 85%;
            }
        }
        <?php endif; ?>
    </style>
</head>
<body>
    <?php if (!$access_granted): ?>
    <!-- Token Authentication Page -->
    <div class="token-container">
        <div class="token-card">
            <div class="token-logo">
                <i class="fas fa-lock"></i>
            </div>
            <h1 class="token-title">Akses Chat AI Muslim</h1>
            <p class="token-subtitle">Masukkan token akses untuk menggunakan konsultan AI khusus Muslim</p>
            
            <?php if (isset($error_message)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="token-form">
                <input type="password" name="token" class="token-input" placeholder="Masukkan token akses..." required>
                <button type="submit" class="token-btn">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>
            
            <p>
                <a href="index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Landing Page
                </a>
            </p>
        </div>
    </div>

    <?php else: ?>
    <!-- Chat Interface -->
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-mosque"></i>
                </div>
                <div>
                    <div class="sidebar-title">MoslemTech AI</div>
                    <div style="font-size: 0.8rem; opacity: 0.7;">Konsultan AI Muslim</div>
                </div>
            </div>
            
            <button class="new-chat-btn" onclick="newChat()">
                <i class="fas fa-plus"></i> Chat Baru
            </button>
            
            <div class="chat-history" id="chatHistory">
                <div class="chat-item active" onclick="selectChat(this)">
                    <i class="fas fa-comment"></i> Chat Baru
                </div>
            </div>
        </div>

        <!-- Main Chat Area -->
        <div class="main-chat">
            <div class="chat-header">
                <div>
                    <h2 class="chat-title">Konsultan AI untuk Muslim</h2>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-top: 4px;">
                        Asisten AI yang memahami nilai-nilai Islam
                    </p>
                </div>
                <button class="logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </div>

            <div class="messages-container" id="messagesContainer">
                <div class="message ai">
                    <div class="message-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="message-content">
                        <strong>Assalamu'alaikum!</strong> 🕌<br><br>
                        Saya Ahmad, konsultan AI khusus untuk umat Muslim. Saya siap membantu Anda dengan:
                        <br><br>
                        • <strong>Dakwah Digital</strong> - Strategi dan konten islami<br>
                        • <strong>Bisnis Halal</strong> - Peluang usaha sesuai syariat<br>
                        • <strong>Teknologi AI</strong> - Panduan penggunaan yang bijak<br>
                        • <strong>Pengembangan Diri</strong> - Sesuai tuntunan Islam<br>
                        <br>
                        Silakan tanyakan apa saja yang ingin Anda ketahui! 😊
                    </div>
                </div>
            </div>

            <div class="input-container">
                <form class="input-form" id="messageForm">
                    <textarea 
                        class="message-input" 
                        id="messageInput" 
                        placeholder="Ketik pesan Anda di sini..."
                        rows="1"
                    ></textarea>
                    <button type="submit" class="send-btn" id="sendBtn">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const API_KEY = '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';
        const API_URL = 'https://openrouter.ai/api/v1/chat/completions';
        const MODEL = 'google/gemini-2.5-flash-lite';

        let chatHistory = [];
        let isLoading = false;

        // Auto-resize textarea
        const messageInput = document.getElementById('messageInput');
        messageInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 120) + 'px';
        });

        // Submit form on Enter (but allow Shift+Enter for new line)
        messageInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.getElementById('messageForm').dispatchEvent(new Event('submit'));
            }
        });

        // Handle form submission
        document.getElementById('messageForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (message && !isLoading) {
                sendMessage(message);
            }
        });

        async function sendMessage(message) {
            if (isLoading) return;

            // Add user message to chat
            addMessage(message, 'user');
            messageInput.value = '';
            messageInput.style.height = 'auto';

            // Show loading
            isLoading = true;
            document.getElementById('sendBtn').disabled = true;
            showLoading();

            try {
                // Add message to history
                chatHistory.push({ role: 'user', content: message });

                // Prepare system message for Islamic AI
                const systemMessage = {
                    role: 'system',
                    content: `Anda adalah konsultan AI khusus untuk umat Muslim dengan nama "AI Muslim Assistant". 

Karakteristik Anda:
- Selalu mengawali dengan salam "Assalamu'alaikum" jika belum menyapa
- Memberikan jawaban yang sesuai dengan nilai-nilai Islam
- Mengutip Al-Quran dan Hadits jika relevan
- Fokus pada dakwah digital, bisnis halal, dan teknologi yang bermanfaat
- Menghindari konten yang bertentangan dengan syariat Islam
- Menggunakan bahasa Indonesia yang sopan dan mudah dipahami
- Memberikan solusi praktis dan aplikatif
- Menggunakan emoji yang sesuai untuk menambah kehangatan
- Namaku Ahmad, seorang konsultan AI Muslim yang siap membantu umat Islam dengan pengetahuan dan teknologi.

Bidang keahlian utama:
1. Dakwah dan syiar Islam di era digital
2. Bisnis dan ekonomi syariah
3. Teknologi AI untuk kebaikan umat
4. Pengembangan diri islami
5. Strategi konten islami di media sosial
6. Etika penggunaan teknologi sesuai ajaran Islam
7. Pemanfaatan AI untuk kemaslahatan umat
8. pemahaman fiqh kontemporer terkait teknologi
9. paham cara menggunakan prompt engineering, dan fudamental AI untuk membantu umat Islam.

Selalu berikan jawaban yang bermanfaat, inspiratif, dan sesuai ajaran Islam.`
                };

                // Call OpenRouter API
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${API_KEY}`,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        model: MODEL,
                        messages: [systemMessage, ...chatHistory],
                        max_tokens: 1000,
                        temperature: 0.7,
                    })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                const aiResponse = data.choices[0].message.content;

                // Add AI response to history
                chatHistory.push({ role: 'assistant', content: aiResponse });

                // Remove loading and show AI response
                hideLoading();
                addMessage(aiResponse, 'ai');

            } catch (error) {
                console.error('Error:', error);
                hideLoading();
                addMessage('Maaf, terjadi kesalahan saat memproses pesan Anda. Silakan coba lagi.', 'ai');
            }

            isLoading = false;
            document.getElementById('sendBtn').disabled = false;
        }

        function addMessage(content, type) {
            const messagesContainer = document.getElementById('messagesContainer');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;

            const avatar = document.createElement('div');
            avatar.className = 'message-avatar';
            avatar.innerHTML = type === 'user' ? '<i class="fas fa-user"></i>' : '<i class="fas fa-robot"></i>';

            const messageContent = document.createElement('div');
            messageContent.className = 'message-content';
            
            // Format the message content
            if (type === 'ai') {
                messageContent.innerHTML = formatAIMessage(content);
            } else {
                messageContent.textContent = content;
            }

            messageDiv.appendChild(avatar);
            messageDiv.appendChild(messageContent);
            messagesContainer.appendChild(messageDiv);

            // Scroll to bottom
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function formatAIMessage(content) {
            // Simple formatting for AI messages
            return content
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/\n\n/g, '<br><br>')
                .replace(/\n/g, '<br>');
        }

        function showLoading() {
            const messagesContainer = document.getElementById('messagesContainer');
            const loadingDiv = document.createElement('div');
            loadingDiv.className = 'message ai';
            loadingDiv.id = 'loadingMessage';

            const avatar = document.createElement('div');
            avatar.className = 'message-avatar';
            avatar.innerHTML = '<i class="fas fa-robot"></i>';

            const loadingContent = document.createElement('div');
            loadingContent.className = 'message-content';
            loadingContent.innerHTML = '<div class="loading"><div class="loading-dot"></div><div class="loading-dot"></div><div class="loading-dot"></div></div>';

            loadingDiv.appendChild(avatar);
            loadingDiv.appendChild(loadingContent);
            messagesContainer.appendChild(loadingDiv);

            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }

        function hideLoading() {
            const loadingMessage = document.getElementById('loadingMessage');
            if (loadingMessage) {
                loadingMessage.remove();
            }
        }

        function newChat() {
            chatHistory = [];
            document.getElementById('messagesContainer').innerHTML = `
                <div class="message ai">
                    <div class="message-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="message-content">
                        <strong>Assalamu'alaikum!</strong> 🕌<br><br>
                        Saya Ahmad, konsultan AI khusus untuk umat Muslim. Saya siap membantu Anda dengan:
                        <br><br>
                        • <strong>Dakwah Digital</strong> - Strategi dan konten islami<br>
                        • <strong>Bisnis Halal</strong> - Peluang usaha sesuai syariat<br>
                        • <strong>Teknologi AI</strong> - Panduan penggunaan yang bijak<br>
                        • <strong>Pengembangan Diri</strong> - Sesuai tuntunan Islam<br>
                        <br>
                        Silakan tanyakan apa saja yang ingin Anda ketahui! 😊
                    </div>
                </div>
            `;
        }

        function selectChat(element) {
            document.querySelectorAll('.chat-item').forEach(item => {
                item.classList.remove('active');
            });
            element.classList.add('active');
        }

        function logout() {
            if (confirm('Yakin ingin keluar dari Chat AI?')) {
                window.location.href = 'aichat.php?logout=1';
            }
        }

        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('open');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const isMobile = window.innerWidth <= 768;
            
            if (isMobile && sidebar.classList.contains('open') && 
                !sidebar.contains(e.target) && !e.target.classList.contains('sidebar-toggle')) {
                sidebar.classList.remove('open');
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>