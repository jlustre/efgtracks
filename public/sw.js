self.addEventListener('push', (event) => {
    let payload = {
<<<<<<< HEAD
        title: 'EFGTracks',
=======
        title: 'GWTrack',
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
        body: 'You have a new notification.',
        data: {},
    };

    if (event.data) {
        try {
            payload = { ...payload, ...event.data.json() };
        } catch (error) {
            payload.body = event.data.text();
        }
    }

<<<<<<< HEAD
    const title = payload.title || 'EFGTracks';
=======
    const title = payload.title || 'GWTrack';
>>>>>>> 6d44bde17890da0c59d196094a9e755232e16822
    const options = {
        body: payload.body || '',
        icon: '/favicon.ico',
        badge: '/favicon.ico',
        data: payload.data || {},
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const targetUrl = event.notification.data?.url || '/notifications';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windowClients) => {
            for (const client of windowClients) {
                if ('focus' in client) {
                    return client.focus();
                }
            }

            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }

            return undefined;
        }),
    );
});
