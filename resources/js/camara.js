// Lo usa el botón "Tomar foto" con x-data="camaraFoto()"
window.camaraFoto = () => {
    let flujo = null;

    return {
        abierta: false,
        lista: false,
        aviso: '',

        async abrir() {
            this.aviso = '';

            // Sin https el navegador no presta la cámara en vivo:
            // en el celular se abre entonces su propia aplicación de cámara
            if (! window.isSecureContext || ! navigator.mediaDevices) {
                this.$refs.captura.click();

                return;
            }

            this.abierta = true;

            try {
                const nuevo = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' }, width: { ideal: 1920 }, height: { ideal: 1080 } },
                    audio: false,
                });

                // Si cerraron el cuadro mientras se pedía el permiso
                if (! this.abierta) {
                    nuevo.getTracks().forEach((pista) => pista.stop());

                    return;
                }

                flujo = nuevo;
                this.$refs.video.srcObject = flujo;
                await this.$refs.video.play();
                this.lista = true;
            } catch {
                this.cerrar();
                this.aviso = 'No se pudo abrir la cámara. Revisa el permiso del navegador o elige una foto guardada.';
            }
        },

        // Congela la imagen del video y la convierte en un archivo JPG
        tomar() {
            const video = this.$refs.video;
            const lienzo = document.createElement('canvas');
            lienzo.width = video.videoWidth;
            lienzo.height = video.videoHeight;
            lienzo.getContext('2d').drawImage(video, 0, 0);

            lienzo.toBlob((imagen) => {
                this.entregar(new File([imagen], `foto-${Date.now()}.jpg`, { type: 'image/jpeg' }));
                this.cerrar();
            }, 'image/jpeg', 0.9);
        },

        capturada(evento) {
            const archivo = evento.target.files[0];

            if (archivo) {
                this.entregar(archivo);
            }

            evento.target.value = '';
        },

        // Pone la foto en el campo de Filament, como si la hubieran elegido a mano
        entregar(archivo) {
            const campo = this.$root.closest('.fi-fo-field').querySelector('.filepond--browser');
            const archivos = new DataTransfer();
            archivos.items.add(archivo);
            campo.files = archivos.files;
            campo.dispatchEvent(new Event('change', { bubbles: true }));
        },

        cerrar() {
            flujo?.getTracks().forEach((pista) => pista.stop()); // Apaga la cámara
            flujo = null;
            this.lista = false;
            this.abierta = false;
        },

        destroy() {
            this.cerrar();
        },
    };
};
