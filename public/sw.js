/* Service worker: menerima push notification walau aplikasi sedang tertutup */
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', e => e.waitUntil(self.clients.claim()));

self.addEventListener('push', event => {
    let d = {};
    try { d = event.data ? event.data.json() : {}; } catch (e) { d = { title: 'Komisi Task', body: event.data ? event.data.text() : '' }; }
    const icon = d.type === 'failed' ? '/icons/failed.svg' : (d.type === 'success' ? '/icons/success.svg' : '/icons/info.svg');
    event.waitUntil(self.registration.showNotification(d.title || 'Komisi Task', {
        body: d.body || '', icon, badge: '/icons/info.svg', tag: 'kt-' + Date.now(), data: { url: d.url || '/' }, vibrate: [120, 60, 120],
    }));
});

self.addEventListener('notificationclick', event => {
    event.notification.close();
    const url = event.notification.data.url || '/';
    event.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(list => {
        for (const c of list) { if ('focus' in c) { c.navigate(url); return c.focus(); } }
        return self.clients.openWindow(url);
    }));
});
