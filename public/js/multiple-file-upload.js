document.addEventListener('change', function (event) {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.matches('input[type="file"][multiple][data-file-list-target]')) {
        return;
    }

    const target = document.getElementById(input.dataset.fileListTarget);
    if (!target) {
        return;
    }

    input.setCustomValidity('');
    const files = Array.from(input.files || []);
    const oversizedFile = files.find((file) => file.size > 2 * 1024 * 1024);

    if (files.length > 5 || oversizedFile) {
        input.value = '';
        const message = files.length > 5
            ? 'Maksimal 5 berkas pendukung.'
            : 'Ukuran setiap berkas maksimal 2MB.';
        input.setCustomValidity(message);
        target.textContent = message;
        input.reportValidity();
        return;
    }

    target.textContent = files.length
        ? `${files.length} berkas dipilih: ${files.map((file) => file.name).join(', ')}`
        : target.dataset.defaultText;
});
