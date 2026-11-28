document.addEventListener("DOMContentLoaded", async function () {
    const messagesContent = document.querySelector(".messages-content");
    const conversationList = document.getElementById("conversationList");
    const conversationEmpty = document.getElementById("conversationEmpty");
    const searchInput = document.getElementById("chatSearch");
    const chatHeaderName = document.getElementById("chatHeaderName");
    const chatHeaderStatus = document.getElementById("chatHeaderStatus");
    const chatMessages = document.getElementById("chatMessages");
    const messageInput = document.getElementById("messageInput");
    const sendButton = document.getElementById("sendMessageButton");
    const pageMessage = document.getElementById("pageMessage");
    const conversations = [];
    let currentUser = null;
    let activeConversationId = null;
    let isSending = false;
    let conversationProductFilter = null;

    function showMessage(text) {
        pageMessage.textContent = text;
        pageMessage.hidden = false;
    }

    async function request(action, options) {
        const config = Object.assign({
            credentials: "same-origin",
            headers: { Accept: "application/json" }
        }, options || {});
        if (config.body) {
            config.headers = Object.assign({}, config.headers, {
                "Content-Type": "application/json"
            });
        }
        const response = await fetch("../../php/api/messages.php?" + action, config);
        const raw = await response.text();
        let result;
        try {
            result = JSON.parse(raw);
        } catch {
            throw new Error("The messaging server returned an invalid response. Check the PHP server and database setup.");
        }
        if (response.status === 401) {
            window.location.replace("login.php");
            throw new Error("Please log in to continue.");
        }
        if (!response.ok) {
            throw new Error(result.error || "The request could not be completed.");
        }
        return result;
    }

    function formatTime(value) {
        if (!value) return "";
        const date = new Date(String(value).replace(" ", "T"));
        if (Number.isNaN(date.getTime())) return "";
        return date.toLocaleString([], { month: "short", day: "numeric", hour: "numeric", minute: "2-digit" });
    }

    function renderConversationList() {
        const query = searchInput.value.trim().toLowerCase();
        const matching = conversations.filter(conversation =>
            (conversation.otherUsername + " " + conversation.productName + " " + conversation.lastMessage)
                .toLowerCase().includes(query)
        );
        conversationList.replaceChildren();
        matching.forEach(conversation => {
            const card = document.createElement("button");
            card.type = "button";
            card.className = "conversation-card" +
                (Number(activeConversationId) === conversation.id ? " selected" : "");
            card.dataset.conversationId = String(conversation.id);

            const heading = document.createElement("span");
            heading.className = "conversation-card-heading";
            const avatar = document.createElement("span");
            avatar.className = "avatar";
            avatar.setAttribute("aria-hidden", "true");
            const icon = document.createElement("i");
            icon.className = "fa-solid fa-user";
            avatar.appendChild(icon);
            const name = document.createElement("strong");
            name.textContent = "@" + conversation.otherUsername;
            heading.append(avatar, name);
            if (conversation.unreadCount > 0) {
                const unread = document.createElement("span");
                unread.className = "unread-count";
                unread.textContent = String(conversation.unreadCount);
                unread.setAttribute("aria-label", conversation.unreadCount + " unread");
                heading.appendChild(unread);
            }

            const preview = document.createElement("span");
            preview.className = "conversation-preview";
            preview.textContent = conversation.lastMessage || conversation.productName;
            const time = document.createElement("span");
            time.className = "conversation-time";
            time.textContent = conversation.productName + " · " + formatTime(conversation.lastMessageAt);
            card.append(heading, preview, time);
            conversationList.appendChild(card);
        });
        conversationEmpty.hidden = matching.length > 0;
    }

    function renderMessages(messages) {
        chatMessages.replaceChildren();
        if (!messages.length) {
            const empty = document.createElement("p");
            empty.className = "chat-empty";
            empty.textContent = "Say hello to start the conversation.";
            chatMessages.appendChild(empty);
            return;
        }

        messages.forEach(message => {
            const mine = message.senderId === currentUser.id;
            const row = document.createElement("div");
            row.className = "message-row" + (mine ? " mine" : "");
            const avatar = document.createElement("span");
            avatar.className = "avatar";
            avatar.setAttribute("aria-hidden", "true");
            const icon = document.createElement("i");
            icon.className = "fa-solid fa-user";
            avatar.appendChild(icon);
            const bubble = document.createElement("p");
            bubble.className = "message-bubble";
            bubble.appendChild(document.createTextNode(message.text));
            const time = document.createElement("time");
            time.className = "message-time";
            time.textContent = formatTime(message.createdAt);
            bubble.appendChild(time);
            row.append(avatar, bubble);
            chatMessages.appendChild(row);
        });
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    async function loadConversations() {
        const filter = conversationProductFilter
            ? "&product_id=" + encodeURIComponent(conversationProductFilter)
            : "";
        const result = await request("action=list" + filter);
        conversations.splice(0, conversations.length, ...result.conversations);
        renderConversationList();
        if (activeConversationId && !conversations.some(item => item.id === Number(activeConversationId))) {
            activeConversationId = null;
        }
    }

    async function openConversation(conversationId) {
        activeConversationId = Number(conversationId);
        renderConversationList();
        const result = await request("action=messages&conversation_id=" + encodeURIComponent(activeConversationId));
        chatHeaderName.textContent = "@" + result.conversation.otherUsername;
        chatHeaderStatus.textContent = "About: " + result.conversation.productName;
        messageInput.disabled = false;
        sendButton.disabled = false;
        renderMessages(result.messages);
        messagesContent.classList.add("chat-open");
        await loadConversations();
    }

    try {
        currentUser = await window.CampusMartAuth.getProfile();
        const requestedProduct = new URLSearchParams(window.location.search).get("product");
        const sellerProduct = new URLSearchParams(window.location.search).get("sellerProduct");
        conversationProductFilter = sellerProduct;
        await loadConversations();
        if (sellerProduct && conversations.length) {
            await openConversation(conversations[0].id);
        } else if (sellerProduct) {
            chatHeaderName.textContent = "No buyer chats yet";
            chatHeaderStatus.textContent = "Listing inbox";
            conversationEmpty.textContent = "No buyers have started a chat about this listing yet.";
            conversationEmpty.hidden = false;
            messageInput.disabled = true;
            sendButton.disabled = true;
            renderMessages([]);
        } else if (requestedProduct) {
            const result = await request("action=start", {
                method: "POST",
                body: JSON.stringify({ productId: requestedProduct })
            });
            await loadConversations();
            await openConversation(result.conversationId);
        } else if (conversations.length) {
            await openConversation(conversations[0].id);
        } else {
            chatHeaderName.textContent = "Choose a conversation";
            chatHeaderStatus.textContent = "CampusMart messages";
            messageInput.disabled = true;
            sendButton.disabled = true;
            renderMessages([]);
        }
    } catch (error) {
        if (error instanceof Error && error.message !== "Please log in to continue.") {
            showMessage(error.message || "Messages could not be loaded.");
        }
        return;
    }

    conversationList.addEventListener("click", async event => {
        const card = event.target.closest("[data-conversation-id]");
        if (!card) return;
        pageMessage.hidden = true;
        try {
            await openConversation(card.dataset.conversationId);
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "Conversation could not be opened.");
        }
    });

    searchInput.addEventListener("input", renderConversationList);
    document.getElementById("backToConversations").addEventListener("click", function () {
        messagesContent.classList.remove("chat-open");
    });

    document.getElementById("chatForm").addEventListener("submit", async event => {
        event.preventDefault();
        const message = messageInput.value.trim();
        if (!activeConversationId || !message || isSending) return;
        isSending = true;
        sendButton.disabled = true;
        pageMessage.hidden = true;
        try {
            await request("action=send", {
                method: "POST",
                body: JSON.stringify({ conversationId: activeConversationId, message })
            });
            messageInput.value = "";
            await openConversation(activeConversationId);
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "Message could not be sent.");
        } finally {
            isSending = false;
            sendButton.disabled = !activeConversationId;
        }
    });

    document.querySelectorAll(".nav-link").forEach(link => {
        const destinations = {
            "Dashboard": "dashboard.php",
            "Categories": "categories.php",
            "Active Sells/Selling": "activesells.php",
            "Favorites/Saved": "favorites.php",
            "Messages": "messages.php"
        };
        link.addEventListener("click", function () {
            if (destinations[link.dataset.page]) {
                window.location.href = destinations[link.dataset.page];
            }
        });
    });

    document.getElementById("notificationBtn").addEventListener("click", function () {
        document.querySelector(".notification-dot").classList.remove("visible");
        showMessage("You have no new notifications.");
    });
    document.getElementById("profileBtn").addEventListener("click", function () {
        window.location.href = "profile.php";
    });
    document.getElementById("logoutBtn").addEventListener("click", async function () {
        if (!confirm("Are you sure you want to log out?")) return;
        try {
            await window.CampusMartAuth.endSession();
            window.location.href = "login.php";
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "Could not log out.");
        }
    });

    window.setInterval(async function () {
        if (document.hidden) return;
        try {
            await loadConversations();
            if (activeConversationId) {
                const result = await request("action=messages&conversation_id=" + encodeURIComponent(activeConversationId));
                renderMessages(result.messages);
            }
        } catch (error) {
            showMessage(error instanceof Error ? error.message : "Messages could not be refreshed.");
        }
    }, 5000);
});
