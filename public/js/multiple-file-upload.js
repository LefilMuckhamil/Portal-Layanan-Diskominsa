const fileInputSelector = 'input[type="file"][multiple][data-file-list-target]';
const selectedFiles = new WeakMap();
const clearButtons = new WeakMap();
const fileKey = (file) => JSON.stringify([file.name, file.size, file.lastModified]);

function renderFileSelection(input, files) {
    const target = document.getElementById(input.dataset.fileListTarget);
    if (!target) {
        return;
    }

    target.textContent = files.length
        ? `${files.length} berkas dipilih: ${files.map((file) => file.name).join(', ')}`
        : target.dataset.defaultText;

    const clearButton = clearButtons.get(input);
    if (clearButton) {
        clearButton.hidden = files.length === 0;
    }
}

function assignFiles(input, files) {
    const transfer = new DataTransfer();
    files.forEach((file) => transfer.items.add(file));
    input.files = transfer.files;
}

document.querySelectorAll(fileInputSelector).forEach((input) => {
    const label = input.closest('label');
    if (!label) {
        return;
    }

    const clearButton = document.createElement('button');
    clearButton.type = 'button';
    clearButton.className = 'mt-2 text-xs font-semibold text-slate-600 underline hover:text-rose-700';
    clearButton.hidden = true;
    clearButton.textContent = 'Hapus pilihan berkas';
    clearButton.addEventListener('click', () => {
        input.value = '';
        input.setCustomValidity('');
        selectedFiles.delete(input);
        renderFileSelection(input, []);
    });

    label.insertAdjacentElement('afterend', clearButton);
    clearButtons.set(input, clearButton);
});

document.addEventListener('change', function (event) {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.matches(fileInputSelector)) {
        return;
    }

    input.setCustomValidity('');
    const previousFiles = selectedFiles.get(input) || [];
    const selected = Array.from(input.files || []);
    const seen = new Set(previousFiles.map(fileKey));
    const files = [...previousFiles];

    selected.forEach((file) => {
        const key = fileKey(file);
        if (!seen.has(key)) {
            seen.add(key);
            files.push(file);
        }
    });

    const oversizedFile = files.find((file) => file.size > 2 * 1024 * 1024);
    if (files.length > 5 || oversizedFile) {
        assignFiles(input, previousFiles);
        const message = files.length > 5
            ? 'Maksimal 5 berkas pendukung.'
            : 'Ukuran setiap berkas maksimal 2MB.';
        input.setCustomValidity(message);
        renderFileSelection(input, previousFiles);
        input.reportValidity();
        return;
    }

    selectedFiles.set(input, files);
    assignFiles(input, files);
    renderFileSelection(input, files);
});

document.addEventListener('reset', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    window.setTimeout(() => {
        form.querySelectorAll(fileInputSelector).forEach((input) => {
            selectedFiles.delete(input);
            input.setCustomValidity('');
            renderFileSelection(input, []);
        });
    });
});
