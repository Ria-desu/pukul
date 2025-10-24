document.getElementById('upload_surat').addEventListener('change', function() {
    const fileInput = this;
    const fileError = document.getElementById('file-error');
    const fileNameSpan = document.querySelector('.file-name');
    const fileIcon = document.querySelector('.icon-upload');
    const fileUploadBox = document.querySelector('.file-upload-box');

    // Reset styles
    fileError.style.display = 'none';
    fileIcon.style.color = '#753EC3'; // Default primary color
    fileNameSpan.style.color = '#6c757d';
    fileUploadBox.style.borderColor = '#753EC3';

    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileName = file.name;
        const extension = fileName.split('.').pop().toLowerCase();

        // Hapus semua ikon dan tambahkan kelas yang sesuai
        fileIcon.classList.remove('fa-cloud-upload-alt', 'fa-times-circle', 'fa-file-word');

        // Cek ekstensi file
        if (extension !== 'docx') {
            fileError.style.display = 'block';
            fileNameSpan.textContent = 'Hanya .docx yang diizinkan!';
            fileNameSpan.style.color = '#dc3545'; // Merah
            fileIcon.style.color = '#dc3545'; // Merah
            fileUploadBox.style.borderColor = '#dc3545';

            // Ganti ikon menjadi peringatan
            fileIcon.classList.add('fa-times-circle');

            fileInput.value = ''; // Kosongkan input agar user upload ulang
        } else {
            fileNameSpan.textContent = fileName;
            fileIcon.style.color = '#007bff'; // Biru untuk file valid
            fileUploadBox.style.borderColor = '#007bff';

            // Ganti ikon menjadi file
            fileIcon.classList.add('fa-file-word');
            fileNameSpan.style.color = '#007bff';
        }
    } else {
        // Jika tidak ada file
        fileNameSpan.textContent = 'Klik untuk memilih file .docx';

        // Ikon default
        fileIcon.classList.remove('fa-times-circle', 'fa-file-word');
        fileIcon.classList.add('fa-cloud-upload-alt');
    }
});