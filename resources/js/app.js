import './bootstrap';
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-ai-suggest]');
    if (!btn) return;
    e.preventDefault();
    const url = btn.getAttribute('data-ai-suggest');
    const target = document.querySelector(btn.getAttribute('data-target'));
    if (!url || !target) return;
    btn.disabled = true;
    btn.innerText = 'Suggesting...';
    try {
        const res = await fetch(url);
        const data = await res.json();
        target.value = data.suggestion || '';
    } catch (err) {
        console.error(err);
    } finally {
        btn.disabled = false;
        btn.innerText = btn.getAttribute('data-label') || 'Suggest';
    }
});
import 'flowbite';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
