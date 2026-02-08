@extends('master')

@section('content')
    <!-- Chat -->
    <div class="chat chat-messages show" id="middle">
        <div>
            <div class="chat-header">

                <div class="user-details">
                    <div class="d-xl-none">
                        <a class="text-muted chat-close me-2" href="#">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="avatar avatar-lg online flex-shrink-0">
                        <img src="{{ asset('assets') }}/avatar-06.jpg" class="rounded-circle" alt="image">
                    </div>
                    <div class="ms-2 overflow-hidden">
                        <h6> {{ $otherUser->name }} </h6>
                        <span class="last-seen">Online</span>
                    </div>
                </div>

                <div class="chat-options">
                    <ul>
                        <li>
                            <a href="javascript:void(0)" class="btn chat-search-btn" data-bs-toggle="tooltip"
                                data-bs-placement="bottom" aria-label="Search" data-bs-original-title="Search">
                                <i class="ti ti-search"></i>
                            </a>
                        </li>
                        <li data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Video Call"
                            data-bs-original-title="Video Call">
                            <a href="javascript:void(0)" class="btn" data-bs-toggle="modal" data-bs-target="#video-call">
                                <i class="ti ti-video"></i>
                            </a>
                        </li>
                        <li data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Voice Call"
                            data-bs-original-title="Voice Call">
                            <a href="javascript:void(0)" class="btn" data-bs-toggle="modal" data-bs-target="#voice_call">
                                <i class="ti ti-phone"></i>
                            </a>
                        </li>
                        <li data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="Contact Info"
                            data-bs-original-title="Contact Info">
                            <a href="javascript:void(0)" class="btn" data-bs-toggle="offcanvas"
                                data-bs-target="#contact-profile">
                                <i class="ti ti-info-circle"></i>
                            </a>
                        </li>
                        <li>
                            <a class="btn no-bg" href="#" data-bs-toggle="dropdown">
                                <i class="ti ti-dots-vertical"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                <li><a href="https://dreamschat.dreamstechnologies.com/html/template/index.html"
                                        class="dropdown-item"><i class="ti ti-x me-2"></i>Close Chat</a></li>
                                <li><a href="#" class="dropdown-item" data-bs-toggle="modal"
                                        data-bs-target="#mute-notification"><i class="ti ti-volume-off me-2"></i>Mute
                                        Notification</a></li>
                                <li><a href="#" class="dropdown-item" data-bs-toggle="modal"
                                        data-bs-target="#disappearing-messages"><i
                                            class="ti ti-clock-hour-4 me-2"></i>Disappearing Message</a></li>
                                <li><a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#clear-chat"><i
                                            class="ti ti-clear-all me-2"></i>Clear Message</a>
                                </li>
                                <li><a href="#" class="dropdown-item" data-bs-toggle="modal"
                                        data-bs-target="#delete-chat"><i class="ti ti-trash me-2"></i>Delete Chat</a></li>
                                <li><a href="#" class="dropdown-item" data-bs-toggle="modal"
                                        data-bs-target="#report-user"><i class="ti ti-thumb-down me-2"></i>Report</a></li>
                                <li><a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#block-user"><i
                                            class="ti ti-ban me-2"></i>Block</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>

                <!-- Chat Search -->
                <div class="chat-search search-wrap contact-search">
                    <form>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search Contacts">
                            <span class="input-group-text"><i class="ti ti-search"></i></span>
                        </div>
                    </form>
                </div>
                <!-- /Chat Search -->
            </div>


            <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: 100%; height: 849px;">
                <div class="chat-body chat-page-group slimscroll" style="overflow: auto; width: 100%; height: 1025px;">
                    <div class="messages" id="messages">

                        @forelse ($messages as $message)

                            @if ($message->user_id == $authUser->id)
                                <div class="chats chats-right">
                                    <div class="chat-content">
                                        <div class="chat-profile-name text-end">
                                            <h6> You
                                                <i class="ti ti-circle-filled fs-7 mx-2"></i>
                                                <span class="chat-time">02:39 PM</span>
                                                <span class="msg-read success"><i class="ti ti-checks"></i></span>
                                            </h6>
                                        </div>
                                        <div class="chat-info">
                                            <div class="chat-actions">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item reply-btn" href="#"><i
                                                                class="ti ti-corner-up-left me-2"></i>Reply</a></li>
                                                    <li><a class="dropdown-item" href="#"><i
                                                                class="ti ti-pinned me-2"></i>Forward</a></li>
                                                    <li><a class="dropdown-item" href="#"><i
                                                                class="ti ti-file-export me-2"></i>Copy</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as
                                                            Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                            data-bs-target="#message-delete"><i
                                                                class="ti ti-trash me-2"></i>Delete</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as
                                                            Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i
                                                                class="ti ti-box-align-right me-2"></i>Archeive Chat</a>
                                                    </li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin
                                                            Chat</a></li>
                                                </ul>
                                            </div>
                                            <div class="message-content">
                                                {{ $message->message_body}}
                                                {{-- <div class="emoj-group">
                                                    <ul>
                                                        <li class="emoj-action"><a href="javascript:void(0);"><i
                                                                    class="ti ti-mood-smile"></i></a>
                                                            <div class="emoj-group-list">
                                                                <ul>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-02.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-05.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-06.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-07.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-08.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-03.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-10.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-09.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li class="add-emoj"><a href="javascript:void(0);"><i
                                                                                class="ti ti-plus"></i></a></li>
                                                                </ul>
                                                            </div>
                                                        </li>
                                                        <li><a href="#" data-bs-toggle="modal" data-bs-target="#forward-message"><i
                                                                    class="ti ti-arrow-forward-up"></i></a></li>
                                                    </ul>
                                                </div> --}}
                                            </div>
                                        </div>
                                        <div class="emonji-wrap">
                                            <a href="javascript:void(0);"><img src="{{ asset('assets') }}/emonji-02.svg"
                                                    class="me-2" alt="icon">24</a>
                                            <a href="javascript:void(0);"><img src="{{ asset('assets') }}/emonji-03.svg"
                                                    class="me-2" alt="icon">15</a>
                                            <a href="javascript:void(0);"><img src="{{ asset('assets') }}/emonji-04.svg"
                                                    class="me-2" alt="icon">15</a>
                                        </div>
                                    </div>
                                    <div class="chat-avatar">
                                        <img src="{{ asset('assets') }}/avatar-17.jpg" class="rounded-circle dreams_chat"
                                            alt="image">
                                    </div>
                                </div>
                            @else
                                <div class="chats">
                                    <div class="chat-avatar">
                                        <img src="{{ asset('assets') }}/avatar-06.jpg" class="rounded-circle" alt="image">
                                    </div>
                                    <div class="chat-content">
                                        <div class="chat-profile-name">
                                            <h6> {{ $otherUser->name }}
                                                <i class="ti ti-circle-filled fs-7 mx-2"></i>
                                                <span class="chat-time">
                                                    {{ $message->created_at->format('h:i A') }}
                                                </span>
                                                <span class="msg-read success">
                                                    <i class="ti ti-checks"></i>
                                                </span>
                                            </h6>
                                        </div>
                                        <div class="chat-info">
                                            <div class="message-content">
                                                {{ $message->message_body}}
                                                {{-- <div class="emoj-group">
                                                    <ul>
                                                        <li class="emoj-action"><a href="javascript:void(0);"><i
                                                                    class="ti ti-mood-smile"></i></a>
                                                            <div class="emoj-group-list">
                                                                <ul>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-02.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-05.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-06.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-07.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-08.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-03.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-10.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li><a href="javascript:void(0);"><img
                                                                                src="{{ asset('assets') }}/emonji-09.svg"
                                                                                alt="Icon"></a></li>
                                                                    <li class="add-emoj"><a href="javascript:void(0);"><i
                                                                                class="ti ti-plus"></i></a></li>
                                                                </ul>
                                                            </div>
                                                        </li>
                                                        <li><a href="#" data-bs-toggle="modal" data-bs-target="#forward-message"><i
                                                                    class="ti ti-arrow-forward-up"></i></a></li>
                                                    </ul>
                                                </div> --}}
                                            </div>
                                            <div class="chat-actions">
                                                <a class="#" href="#" data-bs-toggle="dropdown">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                                    <li><a class="dropdown-item reply-btn" href="#"><i
                                                                class="ti ti-corner-up-left me-2"></i>Reply</a></li>
                                                    <li><a class="dropdown-item" href="#"><i
                                                                class="ti ti-pinned me-2"></i>Forward</a></li>
                                                    <li><a class="dropdown-item" href="#"><i
                                                                class="ti ti-file-export me-2"></i>Copy</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-heart me-2"></i>Mark as
                                                            Favourite</a></li>
                                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal"
                                                            data-bs-target="#message-delete"><i
                                                                class="ti ti-trash me-2"></i>Delete</a></li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-check me-2"></i>Mark as
                                                            Unread</a></li>
                                                    <li><a class="dropdown-item" href="#"><i
                                                                class="ti ti-box-align-right me-2"></i>Archeive Chat</a>
                                                    </li>
                                                    <li><a class="dropdown-item" href="#"><i class="ti ti-pinned me-2"></i>Pin
                                                            Chat</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty

                        @endforelse
                    </div>
                </div>

                <div class="slimScrollBar"
                    style="background: rgb(204, 204, 204); width: 7px; position: absolute; top: 0px; opacity: 0.4; display: none; border-radius: 7px; z-index: 99; right: 1px; height: 246.391px;">
                </div>
                <div class="slimScrollRail"
                    style="width: 7px; height: 100%; position: absolute; top: 0px; display: none; border-radius: 7px; background: rgb(51, 51, 51); opacity: 0.2; z-index: 90; right: 1px;">
                </div>
            </div>
        </div>



        <div class="chat-footer">
            <form class="footer-form" id="SendMessageForm">
                {{-- <div class="chats reply-chat reply-div" id="reply-div">
                    <div class="chat-avatar">
                        <img src="{{ asset('assets') }}/avatar-06.jpg" class="rounded-circle" alt="image">
                    </div>
                    <div class="chat-content">
                        <div class="chat-profile-name">
                            <h6>Edward Lietz<i class="ti ti-circle-filled fs-7 mx-2"></i><span class="chat-time">02:39
                                    PM</span><span class="msg-read success"><i class="ti ti-checks"></i></span></h6>
                        </div>
                        <div class="chat-info">
                            <div class="message-content">
                                <div class="message-reply reply-content">
                                    Thank you for your support
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="#" class="close-replay">
                        <i class="ti ti-x"></i>
                    </a>
                </div> --}}
                <div class="chat-footer-wrap">
                    <div class="form-item">
                        <a class="action-circle"><i class="ti ti-microphone"></i></a>
                    </div>

                    <div class="form-wrap">
                        <input type="text" id="messageInput" name="message_body" class="form-control"
                            placeholder="Type Your Message">
                    </div>

                    <div class="form-btn">
                        <button class="btn btn-primary" type="submit" form="SendMessageForm">
                            <i class="ti ti-send"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- /Chat -->
@endsection



@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://js.pusher.com/8.3.0/pusher.min.js"></script>

    <script>
        // -------------------------
        // Variables
        // -------------------------
        const chatId = {{ $chat->id ?? '0' }}; // Current chat ID
        const authUserId = {{ $authUser->id }}; // Logged-in user
        const messagesDiv = document.getElementById('messages');
        const messageInput = document.getElementById('messageInput');

        var pusher = new Pusher("338a67c913cc4dd70e1f", {
            cluster: "eu",
            authEndpoint: '/broadcasting/auth', // required for private channels
            encrypted: true
        });

        // Subscribe to private channel
        var channel = pusher.subscribe('private-chat.{{ $chat->id }}');

        // Listen for messages
        channel.bind('message.sent', function (data) {
            console.log('New message:', data);
            appendMessage(data);
        });

        // -------------------------
        // Setup Echo Listener with retry logic
        // -------------------------
        // function setupEchoListener() {
        //     if (typeof window.Echo === 'undefined') {
        //         console.log('⏳ Waiting for Echo to load...');
        //         setTimeout(setupEchoListener, 100);
        //         return;
        //     }

        //     console.log('✅ Echo loaded! Setting up listener...');

        //     channel.bind('message.sent', function (data) {
        //         console.log('New message:', data);
        //         appendMessage(data);
        //     });
        //     // window.Echo.private(`chat.${chatId}`)
        //     //     .listen('message.sent', (e) => {
        //     //         console.log('Help:::: New message received:', e);
        //     //         appendMessage(e);
        //     //     });
        // }

        // // Start listening when page loads
        // setupEchoListener();

        // -------------------------
        // Send Message via AJAX
        // -------------------------
        document.getElementById('SendMessageForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) {
                console.warn('⚠️ Empty message');
                return;
            }

            console.log('📤 Sending message:', message);

            axios.post('{{ route("send.message") }}', {
                chat_id: chatId,
                message_body: message
            }, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
                .then(res => {
                    console.log('✅ Message sent successfully:', res.data);
                    try {
                        // Append own message immediately
                        // appendMessage(res.data);
                        console.log('✅ Message appended to DOM');
                    } catch (err) {
                        console.error('❌ Error appending message:', err);
                    }
                    // Clear input field
                    messageInput.value = '';
                    messageInput.focus();
                    console.log('✅ Input cleared and focused');
                })
                .catch(err => {
                    console.error('❌ Message send error:', err.response?.data ?? err);
                    alert('Error sending message: ' + (err.response?.data?.message || err.message));
                });
        });

        // -------------------------
        // Append new message to chat
        // -------------------------
        function appendMessage(e) {
            let messageHtml = '';

            if (e.user_id == authUserId) {
                // Right side (you)
                messageHtml = `
                                    <div class="chats chats-right">
                                        <div class="chat-content">
                                            <div class="chat-profile-name text-end">
                                                <h6>You <i class="ti ti-circle-filled fs-7 mx-2"></i>
                                                    <span class="chat-time">${e.created_at}</span>
                                                </h6>
                                            </div>
                                            <div class="chat-info">
                                                <div class="message-content">${e.message_body}</div>
                                            </div>
                                        </div>
                                        <div class="chat-avatar">
                                            <img src="{{ asset('assets/avatar-17.jpg') }}" class="rounded-circle dreams_chat" alt="image">
                                        </div>
                                    </div>`;
            } else {
                // Left side (other user)
                messageHtml = `
                                    <div class="chats">
                                        <div class="chat-avatar">
                                            <img src="{{ asset('assets/avatar-06.jpg') }}" class="rounded-circle" alt="image">
                                        </div>
                                        <div class="chat-content">
                                            <div class="chat-profile-name">
                                                <h6>${e.user_name} <i class="ti ti-circle-filled fs-7 mx-2"></i>
                                                    <span class="chat-time">${e.created_at}</span>
                                                </h6>
                                            </div>
                                            <div class="chat-info">
                                                <div class="message-content">${e.message_body}</div>
                                            </div>
                                        </div>
                                    </div>`;
            }

            messagesDiv.innerHTML += messageHtml;
            messagesDiv.scrollTop = messagesDiv.scrollHeight; // Auto scroll
        }

        // -------------------------
        // Press Enter to send
        // -------------------------
        // messageInput.addEventListener('keydown', function (e) {
        //     if (e.key === 'Enter' && !e.shiftKey) {
        //         e.preventDefault();
        //         document.getElementById('SendMessageForm').dispatchEvent(new Event('submit'));
        //     }
        // });

        // -------------------------
        // Auto scroll to bottom on page load
        // -------------------------
        // messagesDiv.scrollTop = messagesDiv.scrollHeight;
    </script>
@endsection