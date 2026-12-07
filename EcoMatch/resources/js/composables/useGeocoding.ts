import { ref } from 'vue';

export function useGeocoding() {
    const geocodingLoading = ref(false);
    const geocodingError = ref('');
    let debounceTimer: ReturnType<typeof setTimeout> | null = null;

    async function buscarCoordenadas(
        direccion: string,
        ciudad: string,
        onResult: (lat: number, lng: number) => void,
    ): Promise<void> {
        const dirLimpia = direccion.trim();
        if (dirLimpia.length < 5) {
            geocodingError.value = '';
            return;
        }

        const partes = [dirLimpia, ciudad.trim(), 'Colombia'].filter(Boolean);
        const query = partes.join(', ');

        geocodingLoading.value = true;
        geocodingError.value = '';

        try {
            const url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=co&q=${encodeURIComponent(query)}`;
            const response = await fetch(url, {
                headers: {
                    'Accept-Language': 'es',
                },
            });
            const data = await response.json();

            if (Array.isArray(data) && data.length > 0) {
                onResult(parseFloat(data[0].lat), parseFloat(data[0].lon));
            } else {
                geocodingError.value = 'No se encontraron coordenadas exactas. Intenta incluir la ciudad.';
            }
        } catch {
            geocodingError.value = 'No se pudo consultar el servicio de mapas.';
        } finally {
            geocodingLoading.value = false;
        }
    }

    function programarBusqueda(
        direccion: string,
        ciudad: string,
        onResult: (lat: number, lng: number) => void,
        delay = 800,
    ): void {
        if (debounceTimer) clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            buscarCoordenadas(direccion, ciudad, onResult);
        }, delay);
    }

    return {
        geocodingLoading,
        geocodingError,
        buscarCoordenadas,
        programarBusqueda,
    };
}
