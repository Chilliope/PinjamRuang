document.addEventListener('DOMContentLoaded', () => {
    const flashMessages = document.getElementById('app-flash-messages');

    if (window.Swal && flashMessages) {
        const successMessage = flashMessages.dataset.success;
        const errorMessage = flashMessages.dataset.error;

        const toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
        });

        if (successMessage) {
            toast.fire({ icon: 'success', title: successMessage });
        }

        if (errorMessage) {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: errorMessage,
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#4f46e5',
            });
        }
    }

    document.addEventListener('submit', async (event) => {
        const form = event.target;

        if (!form.matches('form[data-swal-confirm]') || form.dataset.swalConfirmed === 'true') {
            return;
        }

        if (!window.Swal) return;

        event.preventDefault();

        const result = await Swal.fire({
            icon: form.dataset.swalIcon || 'warning',
            title: form.dataset.swalTitle || 'Konfirmasi tindakan',
            text: form.dataset.swalText || 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
            showCancelButton: true,
            confirmButtonText: form.dataset.swalConfirmText || 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            focusCancel: true,
        });

        if (result.isConfirmed) {
            form.dataset.swalConfirmed = 'true';
            form.submit();
        }
    });

    document.querySelectorAll('form[data-confirm-logout]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (!window.Swal || form.dataset.confirmed === 'true') return;

            event.preventDefault();

            const result = await Swal.fire({
                icon: 'question',
                title: 'Keluar dari akun?',
                text: 'Anda yakin ingin mengakhiri sesi dan keluar dari PinjamRuang?',
                showCancelButton: true,
                confirmButtonText: 'Ya, keluar',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                reverseButtons: true,
                focusCancel: true,
            });

            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    });
});
