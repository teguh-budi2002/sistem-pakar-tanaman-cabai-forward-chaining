@if (session('success') || session('error') || session('info'))
    <div 
        id="notification" 
        class="fixed top-20 right-4 z-50 transform translate-x-full transition-transform duration-500 ease-out"
        style="max-width: 380px;"
    >
        <div class="bg-white rounded-lg shadow-2xl border-l-4 {{ session('success') ? 'border-primary' : (session('error') ? 'border-red-500' : 'border-blue-500') }} p-4">
            <div class="flex items-start">
                <!-- Icon -->
                <div class="shrink-0">
                    @if(session('success'))
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @elseif(session('error'))
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @else
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @endif
                </div>
                
                <!-- Message -->
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-900">
                        {{ session('success') ?? session('error') ?? session('info') }}
                    </p>
                </div>
                
                <!-- Close Button -->
                <button 
                    onclick="closeNotification()"
                    class="ml-4 flex-shrink-0 inline-flex text-gray-400 hover:text-gray-600 focus:outline-none transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <script>
        // Slide in animation
        setTimeout(() => {
            const notification = document.getElementById('notification');
            if (notification) {
                notification.classList.remove('translate-x-full');
                notification.classList.add('translate-x-0');
            }
        }, 100);

        // Auto close after 3 seconds
        const autoCloseTimer = setTimeout(() => {
            closeNotification();
        }, 3000);

        // Close notification function
        function closeNotification() {
            const notification = document.getElementById('notification');
            if (notification) {
                // Clear auto close timer
                clearTimeout(autoCloseTimer);
                
                // Slide out animation
                notification.classList.remove('translate-x-0');
                notification.classList.add('translate-x-full');
                
                // Remove element after animation
                setTimeout(() => {
                    notification.remove();
                }, 500);
            }
        }
    </script>
@endif
