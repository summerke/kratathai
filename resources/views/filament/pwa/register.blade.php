<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => navigator.serviceWorker.register(@js(asset('admin-sw.js')), { scope: '/admin' }));
    }
</script>
