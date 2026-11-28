// View/Admin/js/tailwind-config.js
// Shared Tailwind theme for every admin page.
// Loaded right after the Tailwind CDN script in <head>.
tailwind.config = {
    theme: {
        extend: {
            colors: {
                ink:   '#241e1a',
                gold:  '#d9a441',
                cream: '#f7f5f1',
                sand:  '#efe8e0'
            },
            fontFamily: {
                sans:  ['Roboto', 'Arial', 'sans-serif'],
                brand: ['Cormorant Garamond', 'Georgia', 'serif']
            }
        }
    }
};
