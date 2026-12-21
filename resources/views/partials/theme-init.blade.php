{{-- Applies the remembered theme before the first paint, so the page never flashes the wrong one. --}}
<script nonce="{{ Vite::cspNonce() }}">
    try {
        const theme = localStorage.getItem('theme');
        if (theme === 'light' || theme === 'dark') {
            document.documentElement.dataset.theme = theme;
        }
    } catch {}
</script>
