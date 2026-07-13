//
const applyTheme = (theme) => {
    document.documentElement.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('theme', theme);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.textContent = theme === 'dark' ? 'Mode Gelap' : 'Mode Terang';
        button.setAttribute('aria-label', theme === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap');
    });
};

const savedTheme = localStorage.getItem('theme');
applyTheme(savedTheme || 'light');

window.addEventListener('load', () => {
    const loader = document.getElementById('page-loader');
    if (loader) {
        loader.classList.add('opacity-0', 'pointer-events-none');
        setTimeout(() => loader.remove(), 500);
    }
});

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        applyTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
    });
});

const progress = document.getElementById('scroll-progress');
const backToTop = document.getElementById('back-to-top');

window.addEventListener('scroll', () => {
    const height = document.documentElement.scrollHeight - window.innerHeight;
    const percent = height > 0 ? (window.scrollY / height) * 100 : 0;

    if (progress) {
        progress.style.width = `${percent}%`;
    }

    if (backToTop) {
        backToTop.classList.toggle('hidden', window.scrollY < 500);
    }
}, { passive: true });

backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

document.querySelectorAll('[data-certificate-open]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.certificateOpen)?.showModal();
    });
});

document.querySelectorAll('[data-certificate-close]').forEach((button) => {
    button.addEventListener('click', () => {
        button.closest('dialog')?.close();
    });
});
