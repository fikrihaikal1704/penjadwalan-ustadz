@props(['id', 'title', 'message', 'confirmText' => 'Ya, Hapus', 'cancelText' => 'Batal', 'confirmClass' => 'bg-red-600 hover:bg-red-700'])

<!-- Overlay: fixed, stable blur, no hover/transition -->
<div id="{{ $id }}-overlay" class="fixed inset-0 hidden z-[9998] bg-black/40 backdrop-blur-sm" aria-hidden="true"></div>

<!-- Modal panel layer: separate from overlay, centered -->
<div id="{{ $id }}-panel" class="fixed inset-0 hidden z-[9999] flex items-center justify-center p-4 pointer-events-none">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 border border-gray-100 animate-scale-up pointer-events-auto">
        <!-- Icon -->
        <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 bg-linear-to-br from-red-50 to-rose-50 rounded-full">
            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0v.75m0 4.5v.75m0-3h.75m-.75 3h.75M15 12a3 3 0 11-6 0 3 3 0 016 0Z"/>
            </svg>
        </div>

        <!-- Title & Message -->
        <h3 class="text-2xl font-bold text-gray-900 text-center mb-3">{{ $title }}</h3>
        <p class="text-gray-600 text-center mb-8 leading-relaxed">{{ $message }}</p>

        <!-- Buttons -->
        <div class="flex gap-3 pt-2">
            <button type="button" onclick="closeModal('{{ $id }}')" class="flex-1 px-4 py-3.5 border-2 border-gray-200 bg-white text-gray-700 rounded-2xl font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 active:scale-95">
                {{ $cancelText }}
            </button>
            <form id="{{ $id }}-form" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-3.5 {{ $confirmClass }} text-white rounded-2xl font-semibold transition-all duration-200 shadow-lg hover:shadow-xl active:scale-95">
                    {{ $confirmText }}
                </button>
            </form>
        </div>
    </div>
    <!-- Click-catcher: none (overlay handles outside clicks) -->
</div>

@push('scripts')
<script>
// Keep blur/background behavior tied to modal state, not hover
function updateBodyModalState() {
    const anyOpen = document.querySelectorAll('[id$="-overlay"]:not(.hidden), [id$="-panel"]:not(.hidden)').length > 0;
    if (anyOpen) {
        document.body.classList.add('modal-open');
    } else {
        document.body.classList.remove('modal-open');
    }
}

window.openModal = function(modalId, formAction) {
    const modal = document.getElementById(modalId);
    const overlay = document.getElementById(modalId + '-overlay');
    const panel = document.getElementById(modalId + '-panel');
    if (!overlay || !panel) return;

    const form = document.getElementById(modalId + '-form');
    if (form && formAction) {
        form.action = formAction;
    }

    // Show overlay first (stable blur), then panel
    overlay.classList.remove('hidden');
    panel.classList.remove('hidden');
    updateBodyModalState();
};

window.closeModal = function(modalId) {
    const overlay = document.getElementById(modalId + '-overlay');
    const panel = document.getElementById(modalId + '-panel');
    if (overlay) overlay.classList.add('hidden');
    if (panel) panel.classList.add('hidden');
    updateBodyModalState();
};

// Initialize modal click handlers only once
let modalHandlerInitialized = false;

function initializeModalHandlers() {
    if (modalHandlerInitialized) return;

    // Attach click-to-close on overlays only (no transitions)
    const overlays = document.querySelectorAll('[id$="-overlay"]');
    overlays.forEach(ov => {
        if (!ov.dataset.listenerAttached) {
            ov.addEventListener('click', function() {
                const rootId = this.id.replace(/-overlay$/, '');
                window.closeModal(rootId);
            });
            ov.dataset.listenerAttached = 'true';
        }
    });

    modalHandlerInitialized = true;
}

// Initialize on DOMContentLoaded
document.addEventListener('DOMContentLoaded', initializeModalHandlers, { once: true });

// Also initialize for dynamically added modals via MutationObserver
const observer = new MutationObserver(function(mutations) {
    const hasNewOverlays = mutations.some(mutation => {
        return Array.from(mutation.addedNodes).some(node => {
            return node.id && (node.id.endsWith('-overlay') || node.id.endsWith('-panel'));
        });
    });

    if (hasNewOverlays) {
        initializeModalHandlers();
    }
});

observer.observe(document.body, {
    childList: true,
    subtree: true
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const openPanels = document.querySelectorAll('[id$="-panel"]:not(.hidden)');
        if (openPanels.length > 0) {
            e.preventDefault();
            e.stopPropagation();
            const lastPanel = openPanels[openPanels.length - 1];
            const rootId = lastPanel.id.replace(/-panel$/, '');
            window.closeModal(rootId);
        }
    }
});
</script>
@endpush

