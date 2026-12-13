// LostNFound — interaktivitas sisi klien (tanpa build step)
document.addEventListener('DOMContentLoaded', () => {
    // 1. Konfirmasi sebelum aksi berbahaya: <form data-confirm="Yakin?">
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // 2. Cegah double submit: tombol submit dinonaktifkan setelah diklik
    document.querySelectorAll('form[data-once]').forEach((form) => {
        form.addEventListener('submit', () => {
            form.querySelectorAll('button[type=submit]').forEach((b) => {
                b.disabled = true;
                b.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';
            });
        });
    });

    // 3. Dropzone foto: preview + validasi ukuran/tipe di sisi klien
    document.querySelectorAll('.dropzone').forEach((zone) => {
        const input = zone.querySelector('input[type=file]');
        const label = zone.querySelector('.dz-label');
        const preview = zone.querySelector('.dz-preview');
        const maxMb = Number(zone.dataset.maxMb || 2);

        ['dragenter', 'dragover'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.add('dragover')));
        ['dragleave', 'drop'].forEach((ev) => zone.addEventListener(ev, () => zone.classList.remove('dragover')));

        input.addEventListener('change', () => {
            const file = input.files[0];
            if (!file) return;

            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                alert('Foto harus JPG atau PNG.');
                input.value = '';
                return;
            }
            if (file.size > maxMb * 1024 * 1024) {
                alert(`Ukuran foto maksimal ${maxMb} MB.`);
                input.value = '';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
            label.textContent = file.name;
        });
    });

    // 4. Alert flash hilang otomatis setelah 5 detik
    document.querySelectorAll('.alert-dismissible[data-autohide]').forEach((el) => {
        setTimeout(() => bootstrap.Alert.getOrCreateInstance(el).close(), 5000);
    });
});
