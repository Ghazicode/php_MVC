document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('flash-toast');

    if (!toast) return;

    setTimeout(() => {
        toast.classList.add('hide');

        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 4000);
});