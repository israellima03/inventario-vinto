import QrScanner from 'qr-scanner';

// Lo usa el cuadro "Buscar por código" con x-data="escanerQr()"
window.escanerQr = () => {
    let lector = null;

    return {
        abierto: false,
        aviso: '',

        async abrir() {
            this.aviso = '';

            // El navegador solo presta la cámara en localhost o con https
            if (! window.isSecureContext || ! navigator.mediaDevices) {
                this.aviso = 'La cámara en vivo necesita una dirección https. Usa "Foto del QR".';

                return;
            }

            this.abierto = true;
            await this.$nextTick();

            lector = new QrScanner(this.$refs.video, (resultado) => this.leido(resultado.data), {
                preferredCamera: 'environment', // La cámara de atrás
                highlightScanRegion: true,
                returnDetailedScanResult: true,
            });

            try {
                await lector.start();
            } catch {
                this.cerrar();
                this.aviso = 'No se pudo abrir la cámara. Revisa el permiso del navegador o usa "Foto del QR".';
            }
        },

        // Plan B: leer el QR desde una foto. Funciona también sin https
        async foto(evento) {
            const archivo = evento.target.files[0];
            evento.target.value = '';
            this.aviso = '';

            if (! archivo) {
                return;
            }

            try {
                const resultado = await QrScanner.scanImage(archivo, { returnDetailedScanResult: true });
                this.leido(resultado.data);
            } catch {
                this.aviso = 'No se encontró un QR en la foto. Acércate más y prueba otra vez.';
            }
        },

        leido(texto) {
            this.cerrar();
            this.$wire.escaneado(texto);
        },

        cerrar() {
            lector?.destroy(); // Apaga la cámara
            lector = null;
            this.abierto = false;
        },

        destroy() {
            this.cerrar();
        },
    };
};