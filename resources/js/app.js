import './bootstrap';

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

/**
 * Koneksi WebSocket ke Laravel Reverb.
 * Badge "Live Connected" di navbar membaca window.__bnWsState.
 */
const reverbScheme = import.meta.env.VITE_REVERB_SCHEME ?? 'http';
const reverbPort = Number(import.meta.env.VITE_REVERB_PORT ?? 8085);

const publishWsState = (state) => {
    window.__bnWsState = state;
    window.dispatchEvent(new CustomEvent('bn-ws-state', { detail: { state } }));
};

try {
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: import.meta.env.VITE_REVERB_APP_KEY ?? 'bn-reverb-key',
        wsHost: import.meta.env.VITE_REVERB_HOST ?? window.location.hostname,
        wsPort: reverbPort,
        wssPort: reverbPort,
        forceTLS: reverbScheme === 'https',
        enabledTransports: ['ws', 'wss'],
        disableStats: true,
    });

    const connection = window.Echo.connector?.pusher?.connection;

    if (connection) {
        connection.bind('state_change', ({ current }) => publishWsState(current));
        publishWsState(connection.state);
    } else {
        publishWsState('unavailable');
    }
} catch (error) {
    window.__bnWsState = 'unavailable';
    console.warn('[BantuNusantara] WebSocket tidak dapat diinisialisasi:', error);
}

/**
 * Hitung mundur masa aktif kampanye.
 * Dipakai dengan Alpine: x-data="window.bnCountdown('2026-12-31T23:59:59+08:00')"
 */
window.bnCountdown = (isoDate) => ({
    days: 0,
    hours: 0,
    minutes: 0,
    seconds: 0,
    expired: false,
    timer: null,
    init() {
        this.tick();
        this.timer = window.setInterval(() => this.tick(), 1000);
    },
    destroy() {
        if (this.timer) {
            window.clearInterval(this.timer);
        }
    },
    tick() {
        if (!isoDate) {
            this.expired = true;
            return;
        }

        const distance = new Date(isoDate).getTime() - Date.now();

        if (distance <= 0) {
            this.expired = true;
            this.days = 0;
            this.hours = 0;
            this.minutes = 0;
            this.seconds = 0;

            return;
        }

        this.expired = false;
        this.days = Math.floor(distance / 86_400_000);
        this.hours = Math.floor((distance % 86_400_000) / 3_600_000);
        this.minutes = Math.floor((distance % 3_600_000) / 60_000);
        this.seconds = Math.floor((distance % 60_000) / 1000);
    },
});

/**
 * Inisialisasi peta Leaflet untuk titik posko kampanye.
 * Leaflet dimuat via CDN di halaman detail.
 */
window.bnMapInit = (element, latitude, longitude, label) => {
    if (!element || !window.L || element.dataset.mapReady === '1') {
        return;
    }

    const map = window.L.map(element, {
        scrollWheelZoom: false,
        zoomControl: true,
    }).setView([Number(latitude), Number(longitude)], 11);

    window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    window.L.marker([Number(latitude), Number(longitude)])
        .addTo(map)
        .bindPopup(`<strong>${label}</strong><br><span>Posko tanggap darurat terverifikasi</span>`)
        .openPopup();

    element.dataset.mapReady = '1';

    window.setTimeout(() => map.invalidateSize(), 120);
};
