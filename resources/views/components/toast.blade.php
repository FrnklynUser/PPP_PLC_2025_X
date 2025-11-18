<!-- Toast Notification Component -->
<div x-data="{
    show: false,
    message: '',
    type: 'success',
    init() {
        @if(session('success'))
            this.showToast('{{ session('success') }}', 'success');
        @endif
        @if(session('error'))
            this.showToast('{{ session('error') }}', 'error');
        @endif
        @if(session('warning'))
            this.showToast('{{ session('warning') }}', 'warning');
        @endif
        @if(session('info'))
            this.showToast('{{ session('info') }}', 'info');
        @endif
    },
    showToast(msg, toastType = 'success') {
        this.message = msg;
        this.type = toastType;
        this.show = true;
        setTimeout(() => { this.show = false }, 5000);
    }
}"
@toast.window="showToast($event.detail.message, $event.detail.type)"
x-show="show"
x-transition:enter="transform ease-out duration-300 transition"
x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
x-transition:leave="transition ease-in duration-100"
x-transition:leave-start="opacity-100"
x-transition:leave-end="opacity-0"
class="fixed top-4 right-4 z-50 max-w-sm w-full pointer-events-auto"
style="display: none;">
    <div class="rounded-lg shadow-xl overflow-hidden"
         :class="{
            'bg-green-50 border-l-4 border-green-500': type === 'success',
            'bg-red-50 border-l-4 border-red-500': type === 'error',
            'bg-yellow-50 border-l-4 border-yellow-500': type === 'warning',
            'bg-blue-50 border-l-4 border-blue-500': type === 'info'
         }">
        <div class="p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <!-- Success Icon -->
                    <svg x-show="type === 'success'" class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <!-- Error Icon -->
                    <svg x-show="type === 'error'" class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <!-- Warning Icon -->
                    <svg x-show="type === 'warning'" class="h-6 w-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <!-- Info Icon -->
                    <svg x-show="type === 'info'" class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium"
                       :class="{
                          'text-green-800': type === 'success',
                          'text-red-800': type === 'error',
                          'text-yellow-800': type === 'warning',
                          'text-blue-800': type === 'info'
                       }"
                       x-text="message"></p>
                </div>
                <div class="ml-4 flex-shrink-0 flex">
                    <button @click="show = false"
                            class="inline-flex rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2"
                            :class="{
                               'text-green-500 hover:text-green-600 focus:ring-green-500': type === 'success',
                               'text-red-500 hover:text-red-600 focus:ring-red-500': type === 'error',
                               'text-yellow-500 hover:text-yellow-600 focus:ring-yellow-500': type === 'warning',
                               'text-blue-500 hover:text-blue-600 focus:ring-blue-500': type === 'info'
                            }">
                        <span class="sr-only">Cerrar</span>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
