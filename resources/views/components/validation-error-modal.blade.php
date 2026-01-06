<!-- Validation Error Modal - Reusable Component -->
@if($errors->any())
<div id="validationErrorModal"
     x-data="{ show: true }"
     @keydown.escape.window="show = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     :class="show ? '' : 'hidden'">

    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="show = false"></div>

    <!-- Modal Content -->
    <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 sm:p-8 transform transition-all"
         :class="show ? 'scale-100 opacity-100' : 'scale-95 opacity-0'">

        <!-- Icon -->
        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2M12 3a9 9 0 110 18 9 9 0 010-18z"/>
            </svg>
        </div>

        <!-- Title -->
        <h3 class="text-xl font-bold text-gray-900 text-center mb-4">Validasi Gagal</h3>

        <!-- Error List -->
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 max-h-64 overflow-y-auto">
            <ul class="space-y-2">
                @foreach($errors->all() as $error)
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm text-red-700">{{ $error }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Footer -->
        <div class="flex gap-3">
            <button @click="show = false"
                    class="flex-1 px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif
