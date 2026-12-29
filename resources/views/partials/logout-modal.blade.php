<div id="logoutModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-xs p-3 sm:p-5 opacity-0 transition-opacity duration-200 overflow-y-auto"
    role="dialog" aria-modal="true" aria-labelledby="logoutModalTitle" aria-describedby="logoutModalDesc">
    <div id="logoutModalCard"
        class="w-full max-w-sm rounded-3xl bg-white border border-orange-100 p-5 sm:p-6 shadow-2xl transform scale-95 opacity-0 transition-all duration-200 my-auto max-h-[90dvh] overflow-y-auto">
        <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3.5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
            </svg>
        </div>

        <h3 id="logoutModalTitle" class="text-base sm:text-lg font-extrabold text-slate-900 text-center">
            Yakin mau keluar?
        </h3>
        <p id="logoutModalDesc" class="mt-1.5 text-xs sm:text-sm text-slate-500 text-center leading-relaxed">
            Sesi akunmu saat ini akan diakhiri dan kamu perlu login kembali untuk mengakses fitur akun.
        </p>

        <div class="mt-6 flex items-center gap-3">
            <button type="button" id="cancelLogoutBtn"
                class="flex-1 whitespace-nowrap px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 hover:border-slate-300 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] text-slate-700 text-sm font-bold shadow-2xs hover:shadow-sm transition-all duration-150 cursor-pointer">
                Batal
            </button>
            <button type="button" id="confirmLogoutBtn"
                class="flex-1 whitespace-nowrap px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.97] text-white text-sm font-extrabold shadow-sm shadow-red-600/20 hover:shadow-md hover:shadow-red-600/30 transition-all duration-150 cursor-pointer">
                Ya, Keluar
            </button>
        </div>
    </div>
</div>

<script>
    (function() {
        const modal = document.getElementById('logoutModal');
        const modalCard = document.getElementById('logoutModalCard');
        const cancelBtn = document.getElementById('cancelLogoutBtn');
        const confirmBtn = document.getElementById('confirmLogoutBtn');
        const confirmText = document.getElementById('confirmLogoutText');
        const spinner = document.getElementById('logoutSpinner');

        if (!modal || !modalCard || !cancelBtn || !confirmBtn) return;

        let pendingForm = null;
        let lastFocusedElement = null;
        let isSubmitting = false;

        function isModalOpen() {
            return !modal.classList.contains('hidden');
        }

        function resetConfirmButton() {
            isSubmitting = false;
            confirmBtn.disabled = false;
            if (confirmText) confirmText.textContent = 'Ya, Keluar';
            if (spinner) spinner.classList.add('hidden');
        }

        function openLogoutModal(form) {
            pendingForm = form;
            lastFocusedElement = document.activeElement;
            resetConfirmButton();

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');

            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                modalCard.classList.remove('scale-95', 'opacity-0');
                modalCard.classList.add('scale-100', 'opacity-100');
                cancelBtn.focus();
            });
        }

        function closeLogoutModal() {
            if (isSubmitting) return;

            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            modalCard.classList.remove('scale-100', 'opacity-100');
            modalCard.classList.add('scale-95', 'opacity-0');
            document.body.classList.remove('overflow-hidden');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                pendingForm = null;
                if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                    lastFocusedElement.focus();
                }
                lastFocusedElement = null;
            }, 180);
        }

        document.querySelectorAll('form.logout-form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                e.stopPropagation();
                openLogoutModal(form);
            });
        });

        cancelBtn.addEventListener('click', closeLogoutModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeLogoutModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (!isModalOpen()) return;

            if (e.key === 'Escape') {
                e.preventDefault();
                closeLogoutModal();
            } else if (e.key === 'Tab') {
                const focusables = [cancelBtn, confirmBtn].filter((el) => !el.disabled);
                if (focusables.length === 0) return;

                const first = focusables[0];
                const last = focusables[focusables.length - 1];

                if (e.shiftKey && document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                } else if (!e.shiftKey && document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        });

        confirmBtn.addEventListener('click', () => {
            if (!pendingForm || isSubmitting) return;
            isSubmitting = true;
            confirmBtn.disabled = true;
            if (confirmText) confirmText.textContent = 'Keluar...';
            if (spinner) spinner.classList.remove('hidden');
            pendingForm.submit();
        });
    })();
</script>