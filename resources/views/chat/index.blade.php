<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Chat') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="chatComponent()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex h-[600px]">
                
                <!-- Sidebar (User List) -->
                <div class="w-1/3 border-r border-gray-200 overflow-y-auto">
                    <ul class="divide-y divide-gray-200">
                        @foreach($users as $user)
                            <li 
                                @click="selectUser({{ $user->id }}, '{{ $user->name }}')"
                                :class="{'bg-blue-50': selectedUserId === {{ $user->id }}}"
                                class="p-4 cursor-pointer hover:bg-gray-50 flex items-center justify-between transition duration-150 ease-in-out"
                            >
                                <span class="text-gray-900 font-medium">{{ $user->name }}</span>
                                <span x-show="unreadCounts[{{ $user->id }}]" x-text="unreadCounts[{{ $user->id }}]" class="bg-red-500 text-white text-xs px-2.5 py-0.5 rounded-full font-semibold"></span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Chat Area -->
                <div class="w-2/3 flex flex-col h-full bg-slate-50 relative">
                    <template x-if="selectedUserId">
                        <div class="flex flex-col h-full">
                            <!-- Header -->
                            <div class="p-4 border-b border-gray-200 bg-white font-semibold text-gray-800 flex justify-between items-center shadow-sm z-10">
                                <span x-text="'Chatting with ' + selectedUserName"></span>
                            </div>

                            <!-- Messages Area -->
                            <div class="flex-1 overflow-y-auto p-4 space-y-4" id="messages-container">
                                <template x-for="msg in messages" :key="msg.id">
                                    <div :class="msg.sender_id === {{ auth()->id() }} ? 'text-right' : 'text-left'">
                                        <div 
                                            :class="msg.sender_id === {{ auth()->id() }} ? 'bg-blue-600 text-white rounded-br-none shadow' : 'bg-white text-gray-800 border border-gray-200 rounded-bl-none shadow-sm'"
                                            class="inline-block px-4 py-2.5 rounded-2xl max-w-md break-words"
                                            x-text="msg.message"
                                        ></div>
                                    </div>
                                </template>
                            </div>

                            <!-- Input Area -->
                            <div class="p-4 bg-white border-t border-gray-200">
                                <form @submit.prevent="sendMessage" class="flex gap-2">
                                    <input type="text" x-model="newMessage" placeholder="Type a message..." class="flex-1 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition" required>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="isSending">
                                        Send
                                    </button>
                                </form>
                            </div>
                        </div>
                    </template>
                    
                    <template x-if="!selectedUserId">
                        <div class="flex items-center justify-center h-full text-gray-400 font-medium text-lg">
                            <span class="bg-white px-6 py-3 rounded-xl shadow-sm border border-gray-100">Select a user to start chatting</span>
                        </div>
                    </template>
                </div>

            </div>
        </div>
    </div>

    <!-- Auth Config for JS -->
    <script>
        window.currentUserId = {{ auth()->id() }};
    </script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chatComponent', () => ({
                selectedUserId: null,
                selectedUserName: '',
                messages: [],
                newMessage: '',
                isSending: false,
                unreadCounts: {},

                init() {
                    // Listen for incoming messages for the current user
                    if (window.Echo) {
                        window.Echo.private('chat.' + window.currentUserId)
                            .listen('MessageSent', (event) => {
                                const msg = event.message;
                                
                                // If chatting with the sender, append message
                                if (this.selectedUserId === msg.sender_id) {
                                    this.messages.push(msg);
                                    this.scrollToBottom();
                                } else {
                                    // Otherwise, increment unread count
                                    this.unreadCounts[msg.sender_id] = (this.unreadCounts[msg.sender_id] || 0) + 1;
                                }
                            });
                    } else {
                        console.error("Echo is not defined on window object.");
                    }
                },

                selectUser(id, name) {
                    this.selectedUserId = id;
                    this.selectedUserName = name;
                    this.unreadCounts[id] = 0; // Clear unreads
                    this.fetchMessages();
                },

                fetchMessages() {
                    axios.get(`/chat/${this.selectedUserId}`)
                        .then(response => {
                            this.messages = response.data;
                            this.scrollToBottom();
                        })
                        .catch(error => console.error('Error fetching messages:', error));
                },

                sendMessage() {
                    if (this.newMessage.trim() === '') return;
                    
                    this.isSending = true;
                    const messageText = this.newMessage;
                    this.newMessage = ''; 

                    // Optimistic update
                    const tempId = 'temp_' + Date.now();
                    this.messages.push({
                        id: tempId,
                        sender_id: window.currentUserId,
                        receiver_id: this.selectedUserId,
                        message: messageText
                    });
                    this.scrollToBottom();

                    axios.post(`/chat/${this.selectedUserId}`, {
                        message: messageText
                    })
                    .then(response => {
                        // Replace temp message with real one
                        const index = this.messages.findIndex(m => m.id === tempId);
                        if (index !== -1) {
                            this.messages[index] = response.data;
                        }
                    })
                    .catch(error => {
                        console.error('Error sending message:', error);
                    })
                    .finally(() => {
                        this.isSending = false;
                    });
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('messages-container');
                        if (container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    }, 50);
                }
            }));
        });
    </script>
</x-app-layout>
