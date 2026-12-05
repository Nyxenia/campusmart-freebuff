<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - CampusMart</title>

    <link href="https://fonts.googleapis.com/css2?family=Kosugi+Maru&family=Mouse+Memoirs&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/messages.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon"><img src="../../images/image.png" alt=""></div>
            <h1>CampusMart</h1>
        </div>
        <nav class="sidebar-menu" aria-label="Main navigation">
            <button class="nav-link" data-page="Dashboard" type="button">
                <img src="../../images/dashboard.png" alt="" class="nav-custom-icon">
                <span>Dashboard</span>
            </button>
            <button class="nav-link" data-page="Categories" type="button">
                <i class="fa-solid fa-list"></i>
                <span>Categories</span>
            </button>
            <button class="nav-link" data-page="Active Sells/Selling" type="button">
                <img src="../../images/active-sells-icon.png" alt="" class="nav-custom-icon">
                <span>Active Sells/Selling</span>
            </button>
            <button class="nav-link" data-page="Favorites/Saved" type="button">
                <i class="fa-regular fa-heart"></i>
                <span>Favorites/Saved</span>
            </button>
            <button class="nav-link active" data-page="Messages" type="button" aria-current="page">
                <i class="fa-regular fa-message"></i>
                <span>Messages</span>
            </button>
            <a class="nav-link" data-page="Trade Offers" href="trade-offers.php">
                <i class="fa-solid fa-handshake"></i>
                <span>Trade Offers</span>
            </a>
        <a class="nav-link" href="settings.php"><i class="fa-solid fa-gear" aria-hidden="true"></i><span>Settings</span></a></nav>
        <button class="logout-button" id="logoutBtn" type="button">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Log out</span>
        </button>
    </aside>

    <main class="main-content">
        <header class="topbar messages-topbar">
            <h2>CONVERSATIONS</h2>
            <div class="topbar-actions">
                <button class="icon-button" id="notificationBtn" type="button" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notification-dot"></span>
                </button>
                <button class="profile-button" id="profileBtn" type="button" aria-label="User profile">
                    <i class="fa-solid fa-user"></i>
                </button>
            </div>
        </header>

        <div class="messages-content">
            <div class="page-message" id="pageMessage" role="status" hidden></div>
            <section class="conversation-list-panel" id="conversationListPanel"
                     aria-label="Your conversations">
                <label class="search-box conversation-search" for="chatSearch">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input id="chatSearch" type="search" placeholder="Search chats..."
                           aria-label="Search conversations">
                </label>
                <div class="conversation-list" id="conversationList"></div>
                <p class="conversation-empty" id="conversationEmpty" hidden>
                    No conversations yet. Open a listing and choose Chat Seller to start one.
                </p>
            </section>

            <section class="chat-panel" id="chatPanel" aria-label="Conversation">
                <header class="chat-header">
                    <button class="chat-back-button" id="backToConversations" type="button"
                            aria-label="Back to conversations">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <span class="avatar chat-header-avatar" id="chatHeaderAvatar" aria-hidden="true">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <div class="chat-header-copy">
                        <strong id="chatHeaderName">Choose a conversation</strong>
                        <small id="chatHeaderStatus">CampusMart messages</small>
                    </div>
                </header>
                <div class="chat-demo-notice" id="chatSyncNotice">
                    Messages are saved to your account and sync when you open this page.
                </div>
                <div class="chat-messages" id="chatMessages" aria-live="polite"></div>
                <form class="chat-composer" id="chatForm">
                    <label class="sr-only" for="messageInput">Type a message</label>
                    <input id="messageInput" type="text" maxlength="500"
                           placeholder="Type a message here..." autocomplete="off" disabled>
                    <button type="submit" id="sendMessageButton" aria-label="Send message" disabled>
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </section>
        </div>
    </main>
</div>
<script src="../../shared/js/auth.js?v=profile-photo-2"></script>
<script src="../js/messages.js"></script>
<script src="../js/message-notifications.js"></script>
</body>
</html>
