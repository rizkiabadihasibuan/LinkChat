import Alpine from 'alpinejs';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Try to initialize Echo/Reverb, fallback to polling if not available
try {
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: import.meta.env.VITE_REVERB_APP_KEY,
        wsHost: import.meta.env.VITE_REVERB_HOST,
        wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
        wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
        forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
        enabledTransports: ['ws', 'wss'],
    });
    console.log('[LinkChat] Real-time WebSocket connected via Reverb');
} catch (e) {
    console.warn('[LinkChat] WebSocket unavailable, using polling fallback');
    window.Echo = null;
}

window.Alpine = Alpine;
Alpine.start();
