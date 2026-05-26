const themeToggle = document.getElementById('themeToggle');

if(themeToggle){
    themeToggle.addEventListener('click', () => {
        document.body.classList.toggle('light-mode');
    });
}

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/service-worker.js');
}