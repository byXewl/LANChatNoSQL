<?php
// $_COOKIE['name'] ?? die(" 恭喜你，恭喜你被我恭喜啦！已关闭匿名访问！没有偷啃曲奇饼干还想访问~   by Xe");
// 若解除注释这个，则第一次访问手动加Cookie:name=管理员;
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nginx-默认首页</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border-radius: 24px;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', 'Microsoft YaHei', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 1rem;
            text-align: center;
            box-shadow: var(--shadow);
            position: relative;
            z-index: 10;
        }

        header h1 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        #chat-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 1rem;
            overflow: hidden;
        }

        #chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.5rem;
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .message {
            max-width: 85%;
            padding: 0.75rem 1rem;
            border-radius: var(--border-radius);
            position: relative;
            word-break: break-word;
            animation: fadeIn 0.3s ease;
            box-shadow: var(--shadow);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.self {
            align-self: flex-end;
            background-color: var(--primary);
            color: white;
            border-bottom-right-radius: 8px;
        }

        .message.other {
            align-self: flex-start;
            background-color: white;
            border-bottom-left-radius: 8px;
        }

        .message .user {
            font-weight: 600;
            margin-bottom: 0.25rem;
            font-size: 0.85rem;
        }

        .message.self .user {
            color: rgba(255, 255, 255, 0.9);
        }

        .message .content {
            line-height: 1.5;
        }

        .message .timestamp {
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 0.5rem;
            text-align: right;
        }

        .media-container {
            position: relative;
            margin-top: 0.5rem;
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .chat-image {
            max-width: 100%;
            max-height: 300px;
            border-radius: 12px;
            display: block;
            object-fit: cover;
        }

        .chat-image1 {
            max-width: 200px;
            max-height: 200px;
            border-radius: 12px;
            /* display: block; */
            /* object-fit: cover; */
        }

        .chat-video {
            max-width: 100%;
            max-height: 300px;
            border-radius: 12px;
            display: block;
            background-color: #000;
        }

        .video-play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 3rem;
            opacity: 0.8;
            pointer-events: none;
        }

        #message-form-container {
            background-color: white;
            padding: 0.75rem;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        #message-form {
            position: relative;
        }

        #input-wrapper {
            position: relative;
        }

        #message-input {
            flex: 1;
            padding: 0.75rem 3.5rem 0.75rem 1rem;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            min-height: 48px;
            max-height: 120px;
            resize: none;
            overflow-y: auto;
            transition: var(--transition);
            width: 100%;
        }

        #message-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
        }

        .action-buttons {
            position: absolute;
            right: 0.75rem;
            bottom: 0.75rem;
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .action-button {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            color: var(--gray);
            font-size: 1.2rem;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            opacity: 0.9;
        }

        .action-button:hover {
            background: rgba(0, 0, 0, 0.05);
            opacity: 1;
        }

        #send-button {
            background-color: var(--primary);
            color: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        #send-button:hover {
            background-color: var(--primary-dark);
            transform: scale(1.05);
        }

        /* 表情选择器样式 */
        #emoji-picker {
            position: fixed;
            bottom: 5.5rem;
            right: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 300px;
            max-width: 90vw;
            max-height: 50vh;
            display: none;
            z-index: 1000;
            overflow: hidden;
        }

        #emoji-picker.show {
            display: flex;
            flex-direction: column;
        }

        .emoji-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(36px, 1fr));
            gap: 0.5rem;
            padding: 1rem;
            overflow-y: auto;
        }

        .emoji-item {
            font-size: 1.5rem;
            cursor: pointer;
            text-align: center;
            padding: 0.25rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .emoji-item:hover {
            background-color: #f0f0f0;
            transform: scale(1.1);
        }

        /* 媒体查看器样式 */
        .media-lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
        }

        .close-lightbox {
            position: absolute;
            top: 20px;
            right: 20px;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            z-index: 2001;
        }

        /* 文件上传按钮 */
        #file-input,
        #video-input {
            display: none;
        }

        /* 响应式设计 */
        @media (max-width: 768px) {
            #chat-container {
                padding: 0.5rem;
            }

            .message {
                max-width: 90%;
            }

            #emoji-picker {
                width: 280px;
                right: 0.5rem;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 1.1rem;
            }

            #message-input {
                padding-right: 3rem;
                min-height: 42px;
            }

            .action-button,
            #send-button {
                width: 32px;
                height: 32px;
                font-size: 1.1rem;
            }
        }

        /* 页脚样式 */
        .footer {
            text-align: center;
            padding: 5px;
            color: #666;
            font-family: Arial;
            font-size: 14px;
            margin-top: 3px;
            border-top: 1px solid #eee;
        }

        .footer a {
            color: #666;
            text-decoration: none;
        }

        #drop {
            width: 400px;
            height: 120px;
            margin: 40px auto;
            border: 2px dashed #1890ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            border-radius: 8px;
        }

        #drop.hover {
            border-color: #52c41a;
            background: #f6ffed;
        }

        #info {
            color: #333;
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <header>
        <h1>DeepSeeK-本地模型轻量版2.0 💬</h1>
    </header>

    <div id="chat-container">
        <div id="chat-messages"></div>

        <div id="message-form-container">
            <form id="message-form" enctype="multipart/form-data">
                <div id="input-wrapper">
                    <textarea id="message-input" placeholder="输入消息或粘贴图片..." rows="1"></textarea>

                    <div class="action-buttons">
                        <button type="button" class="action-button" id="emoji-button" title="表情">
                            <i class="far fa-smile"></i>
                        </button>

                        <button type="button" class="action-button" id="grant-button" title="拖动文件上传">
                            <i class="fas fa-paste"></i>
                        </button>

                        <!-- <button id="uploadBtn">发送代码</button> -->
                        <button type="button" id="uploadBtn" class="action-button" title="发送代码">
                            <i class="fas fa-code"></i>
                        </button>


                        <button type="button" class="action-button" id="image-button" title="图片">
                            <i class="far fa-image"></i>
                        </button>
                        <button type="button" class="action-button" id="video-button" title="上传文件">
                            <i class="fas fa-file"></i>
                        </button>


                        <button type="button" id="send-button" title="发送">
                            <i class="fas fa-paper-plane"></i>
                        </button>

                    </div>
                </div>
                <input type="file" id="file-input" accept="*/*">
                <input type="file" id="video-input" accept="*/*">

            </form>
            <div id="box"></div>
            <div id="box1" style="display: none;">
                <div id="drop">把文件拖到这儿上传</div>
                <div id="info"></div>
            </div>
        </div>

    </div>

    <!-- 表情选择器 -->
    <div id="emoji-picker">
        <div class="emoji-grid" id="emoji-grid"></div>
    </div>

    <!-- 媒体查看器 -->
    <div id="media-viewer" class="media-lightbox" onclick="this.element.style.display='none'"></div>

    <div class="footer">

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM元素
            const chatMessages = document.getElementById('chat-messages');
            const messageInput = document.getElementById('message-input');
            const sendButton = document.getElementById('send-button');
            const emojiButton = document.getElementById('emoji-button');
            const emojiPicker = document.getElementById('emoji-picker');
            const emojiGrid = document.getElementById('emoji-grid');
            const imageButton = document.getElementById('image-button');
            const videoButton = document.getElementById('video-button');
            const grant = document.getElementById('grant-button');
            const fileInput = document.getElementById('file-input');
            const videoInput = document.getElementById('video-input');
            const mediaViewer = document.getElementById('media-viewer');

            const box = document.getElementById('box');
            const box1 = document.getElementById('box1');
            const msg = document.getElementById('msg');

            // 拖动文件
            let fileName = '';
            let fileUrl = '';

            // 粘贴图片
            let imgurl = ''; // 改成 let，允许重新赋值
            let imgfile = null; // 用 null 更干净


            // 点击可以拖动
            grant.onclick = async () => {
                // 展示
                if (box1.style.display == 'none') {
                    box1.style = '';
                } else {
                    fileUrl = '';
                    fileName = '';
                    info.textContent = '';
                    imgfile = null;
                    box1.style.display = 'none'
                }

            };

            const drop = document.getElementById('drop');
            const info = document.getElementById('info');
            // 阻止默认行为
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(ev => {
                drop.addEventListener(ev, e => {
                    e.preventDefault();
                    e.stopPropagation();
                });
            });

            // 悬停样式
            ['dragenter', 'dragover'].forEach(ev => drop.addEventListener(ev, () => drop.classList.add('hover')));
            ['dragleave', 'drop'].forEach(ev => drop.addEventListener(ev, () => drop.classList.remove('hover')));

            // 拖动获取文件，只拿第一个文件
            let latestFile = null; // ← 文件保存在这里
            drop.addEventListener('drop', e => {
                const files = e.dataTransfer.files;
                if (!files.length) return;
                latestFile = files[0]; // 只取第一个
                info.textContent = `文件：${latestFile.name}  (${latestFile.size} bytes)`;

                fileName = latestFile.name;
                fileUrl = URL.createObjectURL(latestFile);
                imgfile = latestFile;
            });


            // 粘贴只能获取图片或文本
            document.addEventListener('paste', async e => {
                const items = (e.clipboardData || window.clipboardData).items;
                for (let i = 0; i < items.length; i++) {
                    const file = items[i].getAsFile();
                    if (!file || !file.type.startsWith('image/')) continue;

                    // 1. 先释放上一次预览占用的内存
                    if (imgurl) URL.revokeObjectURL(imgurl);

                    // 2. 记录文件 & 生成新预览
                    imgfile = file;
                    imgurl = URL.createObjectURL(file);
                    box.innerHTML = `<img src="${imgurl}" style="max-width:100%;max-height:100%;display:block;height:auto;border-radius:8px;padding:10px;">`;

                    return; // 只处理第一张
                }
            });
            box.onclick = () => {
                URL.revokeObjectURL(imgurl); // 释放内存
                box.innerHTML = ``;
                imgurl = '';
                imgfile = null;

            };

            document.getElementById('uploadBtn').addEventListener('click', async () => {
                const text = prompt('粘贴代码，回车自动转为附件上传显示！(如此格式不乱)');
                if (text === null || text == "" || text.trim() == "") return; // 点了取消

                const file = new Blob([text], {
                    type: 'text/plain;' // ← 中文不乱码关键在这里
                }); // 生成文件体
                const form = new FormData();
                form.append('video', file, '1.code'); // 第三个参数就是文件名

                try {
                    const res = await fetch('api3312.php', { // 换成你的后端接收地址
                        method: 'POST',
                        body: form
                    });
                    const msg = await res.text();

                    // alert('上传结果：' + msg);
                } catch (e) {
                    // alert('上传失败：' + e);
                }
                if (checkAPI()) {
                    fetchMessages();
                }
            });

            // 表情列表
            const emojis = [
                '😀', '😃', '😄', '😁', '😆', '😅', '😂', '🤣', '😊', '😇',
                '🙂', '🙃', '😉', '😌', '😍', '🥰', '😘', '😗', '😙', '😚',
                '😋', '😛', '😝', '😜', '🤪', '🤨', '🧐', '🤓', '😎', '🥳',
                '😏', '😒', '😞', '😔', '😟', '😕', '🙁', '☹️', '😣', '😖',
                '😫', '😩', '🥺', '😢', '😭', '😤', '😠', '😡', '🤬', '🤯',
                '😳', '🥵', '🥶', '😱', '😨', '😰', '😥', '😓', '🤗', '🤔',
                '🤭', '🤫', '🤥', '😶', '😐', '😑', '😬', '🙄', '😯', '😦',
                '😧', '😮', '😲', '🥱', '😴', '🤤', '😪', '😵', '🤐', '🥴',
                '🤢', '🤮', '🤧', '😷', '🤒', '🤕', '🤑', '🤠', '😈', '👿',
                '👹', '👺', '🤡', '💩', '👻', '💀', '☠️', '👽', '👾', '🤖',
                '🎃', '😺', '😸', '😹', '😻', '😼', '😽', '🙀', '😿', '😾'
            ];

            // 加载表情
            function loadEmojis() {
                emojiGrid.innerHTML = '';
                emojis.forEach(emoji => {
                    const emojiItem = document.createElement('div');
                    emojiItem.className = 'emoji-item';
                    emojiItem.textContent = emoji;
                    emojiItem.addEventListener('click', () => {
                        insertAtCursor(emoji);
                        emojiPicker.classList.remove('show');
                    });
                    emojiGrid.appendChild(emojiItem);
                });
            }

            // 在光标位置插入文本
            function insertAtCursor(text) {
                const startPos = messageInput.selectionStart;
                const endPos = messageInput.selectionEnd;
                messageInput.value = messageInput.value.substring(0, startPos) + text + messageInput.value.substring(endPos);
                messageInput.selectionStart = messageInput.selectionEnd = startPos + text.length;
                messageInput.focus();
                adjustInputHeight();
            }

            // 调整输入框高度
            function adjustInputHeight() {
                messageInput.style.height = 'auto';
                messageInput.style.height = messageInput.scrollHeight + 'px';
            }

            // 初始化表情选择器
            function initEmojiPicker() {
                loadEmojis();

                // 切换表情选择器
                emojiButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    emojiPicker.classList.toggle('show');
                });

                // 点击其他地方关闭表情选择器
                document.addEventListener('click', (e) => {
                    if (!emojiButton.contains(e.target) && !emojiPicker.contains(e.target)) {
                        emojiPicker.classList.remove('show');
                    }
                });
            }

            // 检查API连接
            async function checkAPI() {
                try {
                    const response = await fetch('api3312.php');
                    return response.ok;
                } catch (error) {
                    console.error('API连接失败:', error);
                    alert('无法连接到服务器，请稍后再试');
                    return false;
                }
            }

            // 获取消息
            async function fetchMessages() {
                try {
                    const response = await fetch('api3312.php?t=' + Date.now());
                    if (!response.ok) throw new Error('获取消息失败');

                    const messages = await response.json();
                    renderMessages(messages);
                } catch (error) {
                    console.error('获取消息失败:', error);
                }
            }

            // 渲染消息
            function renderMessages(messages) {
                chatMessages.innerHTML = '';

                messages.forEach(msg => {
                    const messageEl = document.createElement('div');
                    messageEl.className = 'message other';

                    let content = '';
                    if (msg.message) {
                        content = `<div class="content">${msg.message}</div>`;
                    }

                    if (msg.file_path) {
                        if (msg.media_type === 'image') {
                            content += `
                                <div class="media-container" >
                                    <img src="${msg.file_path}" class="chat-image" loading="lazy" onclick="showMedia('${msg.file_path}', 'image')">
                                </div>
                            `;
                            // <a href="${msg.file_path}" target="_blank" style="text-decoration:none; color:inherit;">[链接] ${msg.file_path}</a>
                        } else if (msg.media_type === 'video') {
                            content += `
                                <div class="media-container">
                                    <video class="chat-video" onclick="showMedia('${msg.file_path}', 'image')">
                                        <source src="${msg.file_path}">
                                    </video>
                                        
                                    <div class="video-play-icon"><i class="fas fa-play"></i></div>
                                </div>
                            `;
                        } else if (msg.media_type === 'file') {
                            content += `
                                <div class="media-container">
                                        <a href="${msg.file_path}" target="_blank" style="text-decoration:none; color:inherit;">  [附件] ${msg.file_path}</a>
                                </div>
                            `;
                        }
                    }

                    messageEl.innerHTML = `
                        <div class="user">${msg.user}</div>
                        ${content}
                        <div class="timestamp">${msg.timestamp}</div>
                    `;

                    chatMessages.appendChild(messageEl);
                });



                chatMessages.scrollTop = chatMessages.scrollHeight;
                // requestAnimationFrame(() => { // 等浏览器画完第一帧
                //     chatMessages.scrollTop = chatMessages.scrollHeight;
                // });


                // const firstImg = messageEl.querySelector('img');
                // const firstVid = messageEl.querySelector('video');
                // if (firstImg) {
                //     firstImg.onload = scrollToBottom;
                // }
                // if (firstVid) {
                //     firstVid.onloadeddata = scrollToBottom;
                // }
            }



            // 1. 定义一把锁
            let sending = false;

            async function sendMessage() {
                if (sending) return;
                sending = true;

                try {
                    if (imgurl) {
                        console.log("走图片粘贴上传");
                        const form = new FormData();
                        form.append('image', imgfile, 'paste.png');
                        await fetch('api3312.php', {
                            method: 'POST',
                            body: form
                        });
                        URL.revokeObjectURL(imgurl);
                        box.innerHTML = '';
                        imgurl = '';
                        imgfile = null;

                    } else if (fileUrl) {
                        console.log("走文件拖动上传");
                        const form = new FormData();
                        form.append('video', imgfile, fileName);
                        await fetch('api3312.php', {
                            method: 'POST',
                            body: form
                        });
                        box.innerHTML = '';
                        URL.revokeObjectURL(fileUrl);
                        fileUrl = '';
                        fileName = '';
                        info.textContent = '';
                        imgfile = null;

                    }

                    const message = messageInput.value.trim();
                    if (message) {
                        const response = await fetch('api3312.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                message
                            })
                        });

                        if (!response.ok) {
                            const error = await response.json();
                            throw new Error(error.error || '发送失败');
                        }

                        messageInput.value = '';
                        adjustInputHeight();
                    }

                    fetchMessages();
                } catch (error) {
                    console.error('发送消息失败:', error);
                    // alert('发送失败: ' + error.message);
                } finally {
                    sending = false; // ✅ 唯一解锁点
                    fetchMessages();
                }
            }

            // 发送文件
            async function sendFile(file, type) {
                const formData = new FormData();
                formData.append(type, file);

                try {
                    const response = await fetch('api3312.php', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        const error = await response.json();
                        throw new Error(error.error || '文件上传失败');
                    }

                    await fetchMessages();
                } catch (error) {
                    console.error('文件上传失败:', error);
                    alert('上传失败: ' + error.message);
                }
            }

            // 显示媒体
            window.showMedia = function(src, type) {

                // 点击其他地方关闭 todo
                // document.addEventListener('click', (e) => {
                //     if (mediaViewer.innerHTML != null && !mediaViewer.contains(e.target)) {
                //         mediaViewer.style.display='none';
                //         return;
                //     }
                // });

                mediaViewer.innerHTML = `
                    <div class="close-lightbox" onclick="this.parentElement.style.display='none'">
                        <i class="fas fa-times"></i>
                    </div>
                    ${type === 'image' ? 
                        `<img src="${src}" class="lightbox-content" onclick="this.parentElement.style.display='none'">` : 
                        `<video controls autoplay class="lightbox-content" onclick="this.parentElement.style.display='none'><source src="${src}"></video>`
                    }
                `;
                mediaViewer.style.display = 'flex';


            };

            // 初始化事件监听
            function initEventListeners() {
                // 文本消息发送
                sendButton.addEventListener('click', sendMessage);
                messageInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        sendMessage();
                    }
                });

                // 图片上传
                imageButton.addEventListener('click', () => fileInput.click());
                fileInput.addEventListener('change', () => {
                    if (fileInput.files[0]) {
                        sendFile(fileInput.files[0], 'image');
                        fileInput.value = '';
                    }
                });

                // 视频上传
                videoButton.addEventListener('click', () => videoInput.click());
                videoInput.addEventListener('change', () => {
                    if (videoInput.files[0]) {
                        sendFile(videoInput.files[0], 'video');
                        videoInput.value = '';
                    }
                });
            }


            // 初始化应用
            async function init() {
                initEmojiPicker();
                initEventListeners();

                if (await checkAPI()) {
                    await fetchMessages();
                    setInterval(fetchMessages, getOrSetTs());
                }
            }

            function getOrSetTs() {
                var nameEQ = 'ts=';
                var ca = document.cookie.split('; ');
                var ts;

                // 1. 读
                for (var i = 0; i < ca.length; i++) {
                    var c = ca[i];
                    if (c.indexOf(nameEQ) === 0) {
                        ts = c.substring(nameEQ.length);
                        break;
                    }
                }

                // 2. 没有就写
                if (ts === undefined) {
                    ts = '60000';
                    var exp = new Date();
                    exp.setTime(exp.getTime() + 30 * 24 * 60 * 60 * 1000); // 30 天有效期
                    document.cookie = 'ts=' + ts + '; expires=' + exp.toUTCString() + '; path=/';
                }

                // 3. 返回数字
                return +ts;
            }
            // 启动应用
            init();
        });
    </script>
</body>

</html>