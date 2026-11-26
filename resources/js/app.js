import 'cropperjs/dist/cropper.min.css';
import Cropper from 'cropperjs';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.imageCropper = function (options = {}) {
    const ar = options.aspectRatio;
    const useFixedRatio = typeof ar === 'number' && !isNaN(ar);

    return {
        aspectRatio: useFixedRatio ? ar : null,
        fieldName: options.fieldName || 'image',
        previewHeight: options.previewHeight || 'h-48',

        file: null,
        preview: options.existingPreview || null,
        showModal: false,
        cropSource: null,
        cropper: null,

        selectFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.file = file;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.cropSource = e.target.result;
                this.showModal = true;
                this.$nextTick(() => {
                    this.initCropper();
                });
            };
            reader.readAsDataURL(file);
        },

        initCropper() {
            if (this.cropper) this.cropper.destroy();
            const image = this.$refs.cropImage;
            const config = {
                viewMode: 1,
                autoCropArea: 1,
                responsive: true,
                background: false,
            };
            if (this.aspectRatio !== null) {
                config.aspectRatio = this.aspectRatio;
            }
            this.cropper = new Cropper(image, config);
        },

        crop() {
            const canvas = this.cropper.getCroppedCanvas({
                maxWidth: 1920,
                maxHeight: 1080,
            });
            canvas.toBlob((blob) => {
                const file = new File([blob], this.file.name, {
                    type: 'image/jpeg',
                    lastModified: Date.now(),
                });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                const input = this.$refs.hiddenInput;
                input.files = dataTransfer.files;
                this.preview = canvas.toDataURL('image/jpeg', 0.9);
                this.closeModal();
            }, 'image/jpeg', 0.92);
        },

        cancel() {
            this.closeModal();
            const input = this.$refs.hiddenInput;
            input.value = '';
            this.file = null;
        },

        closeModal() {
            this.showModal = false;
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }
        },

        removePreview() {
            this.preview = null;
            this.file = null;
            const input = this.$refs.hiddenInput;
            input.value = '';
        },
    };
};

Alpine.start();
