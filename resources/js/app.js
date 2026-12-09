import Swal from 'sweetalert2';

document.addEventListener('submit', async (event) => {
    if (!(event.target instanceof HTMLFormElement)) {
        return;
    }

    const form = event.target;

    if (!form.matches('[data-confirm-delete]')) {
        return;
    }

    event.preventDefault();

    const confirmation = await Swal.fire({
        title: form.dataset.confirmTitle,
        text: form.dataset.confirmText,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: form.dataset.confirmButton,
        cancelButtonText: form.dataset.cancelButton,
    });

    if (confirmation.isConfirmed) {
        form.submit();
    }
});
