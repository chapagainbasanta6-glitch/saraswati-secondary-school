import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react'; // Ensure this is there if using React!

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/attendance.jsx', // ◄ ADD THIS LINE
            ],
            refresh: true,
        }),
        react(),
    ],
});
