let currentUser = null;

// 🟢 OPEN CHAT
function openChat(id, name, dp){
    currentUser = id;

    document.getElementById("chatName").innerText = name;

    if(dp && dp !== ""){
        document.getElementById("chatDp").src = "uploads/" + dp;
    } else {
        document.getElementById("chatDp").src = "uploads/default.jpg";
    }

    loadMessages();

    // 📱 MOBILE SWITCH
    if(window.innerWidth <= 768){
        document.querySelector(".sidebar").style.display = "none";
        document.querySelector(".chat-area").classList.add("active");
    }

    // 🔥 HISTORY ADD
    history.pushState({chat:true}, "", "#chat");
}

// 💬 LOAD MESSAGES
function loadMessages(){
    if(!currentUser) return;

    fetch("fetch.php?user_id=" + currentUser)
    .then(res => res.text())
    .then(data => {
        document.getElementById("messages").innerHTML = data;
        scrollDown();
    });
}

// 🔄 AUTO REFRESH
setInterval(loadMessages, 1000);

// 📤 SEND
function sendMsg(){
    let msg = document.getElementById("msg").value.trim();

    if(msg === "" || !currentUser) return;

    fetch("send.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "message=" + encodeURIComponent(msg) + "&receiver_id=" + currentUser
    });

    document.getElementById("msg").value = "";
}

// ⬇️ SCROLL
function scrollDown(){
    let box = document.getElementById("messages");
    box.scrollTop = box.scrollHeight;
}

// 👥 USERS
function loadUsers(){
    fetch("users.php")
    .then(res => res.text())
    .then(data => {
        document.getElementById("userList").innerHTML = data;
    });
}

loadUsers();

// 🔍 SEARCH
document.getElementById("search").addEventListener("keyup", function(){
    let val = this.value.trim();

    if(val.length === 0){
        loadUsers();
        return;
    }

    fetch("search.php?search=" + encodeURIComponent(val))
    .then(res => res.text())
    .then(data => {
        document.getElementById("userList").innerHTML = data;
    });
});

// ⌨️ ENTER
document.getElementById("msg").addEventListener("keypress", function(e){
    if(e.key === "Enter"){
        sendMsg();
    }
});

// 🔙 BACK BUTTON (UI)
function goBack(){
    document.querySelector(".sidebar").style.display = "flex";
    document.querySelector(".chat-area").classList.remove("active");

    history.pushState(null, "", "#"); // 👈 IMPORTANT
}

// 🔥 BROWSER BACK FIX
window.onpopstate = function(e){
    if(!e.state){
        document.querySelector(".sidebar").style.display = "flex";
        document.querySelector(".chat-area").classList.remove("active");
    }
};

// 🔥 INIT STATE
window.onload = function(){
    history.replaceState(null, "", location.href);
};