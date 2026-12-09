document.addEventListener('DOMContentLoaded', () => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const userId = document.querySelector('meta[name="user-id"]')?.content;
  const inbox = document.querySelector('[data-admin-notification-inbox]');
  const feedUrl = inbox?.dataset.feedUrl || '';
  let lastTotal = 0;

  const badgeSeed = document.querySelector('[data-notification-unread-badge]');
  if (badgeSeed && !badgeSeed.hasAttribute('hidden')) {
    lastTotal = Number(String(badgeSeed.textContent || '0').replace('+', '')) || 0;
  }

  const escapeHtml = (value) => String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');

  const applyUnreadCount = (total) => {
    const count = Math.max(0, Number(total) || 0);
    const label = count > 99 ? '99+' : String(count);

    document.querySelectorAll('[data-notification-unread-badge]').forEach((el) => {
      el.textContent = label;
      if (count > 0) {
        el.removeAttribute('hidden');
      } else {
        el.setAttribute('hidden', '');
      }
    });

    document.querySelectorAll('[data-notification-unread-label]').forEach((el) => {
      const template = el.dataset.template || '';
      if (count > 0) {
        el.textContent = '· ' + template.replaceAll('__COUNT__', String(count));
        el.removeAttribute('hidden');
      } else {
        el.setAttribute('hidden', '');
      }
    });

    lastTotal = count;
  };

  const prependInboxItem = (payload) => {
    const list = document.querySelector('[data-admin-notification-list]');
    if (!list || !payload?.id) {
      return;
    }

    if (list.querySelector(`[data-notification-id="${payload.id}"]`)) {
      return;
    }

    list.querySelector('[data-admin-notification-empty]')?.remove();

    const openLabel = inbox?.dataset.openLabel || 'Open';
    const markReadLabel = inbox?.dataset.markReadLabel || 'Mark read';
    const justNow = inbox?.dataset.justNowLabel || '';
    const readTemplate = inbox?.dataset.readUrlTemplate || '';
    const url = payload.url || '';
    const readUrl = readTemplate.replace('__ID__', String(payload.id));

    const item = document.createElement('div');
    item.className = 'list-group-item d-flex justify-content-between align-items-start gap-3 list-group-item-warning';
    item.dataset.notificationId = String(payload.id);
    item.innerHTML = `
      <div>
        <strong>${escapeHtml(payload.title || '')}</strong>
        <p class="mb-1">${escapeHtml(payload.body || '')}</p>
        <small class="text-muted">${escapeHtml(justNow)}</small>
      </div>
      <div class="d-flex gap-2">
        ${url ? `<a href="${escapeHtml(url)}" class="btn btn-sm btn-primary">${escapeHtml(openLabel)}</a>` : ''}
        <form action="${escapeHtml(readUrl)}" method="post">
          <input type="hidden" name="_token" value="${escapeHtml(inbox?.dataset.csrf || csrfToken)}">
          <button type="submit" class="btn btn-sm btn-outline-secondary">${escapeHtml(markReadLabel)}</button>
        </form>
      </div>
    `;
    list.prepend(item);
  };

  const refreshFeed = async (options = {}) => {
    if (!feedUrl) {
      return;
    }

    try {
      const response = await fetch(feedUrl, {
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
      });

      if (!response.ok) {
        return;
      }

      const payload = await response.json();
      const data = payload.data || payload;
      const total = Number(data?.unread_count || 0);
      const shouldAlert = options.ringOnIncrease && total > lastTotal;
      applyUnreadCount(total);

      if (shouldAlert && document.hidden === false) {
        document.title = `(${total > 99 ? '99+' : total}) ${document.title.replace(/^\(\d+\+?\)\s/, '')}`;
      }
    } catch (error) {
      console.error(error);
    }
  };

  const onNotification = (payload) => {
    const total = Number(payload?.unread_count);
    if (Number.isFinite(total)) {
      applyUnreadCount(total);
    }
    prependInboxItem(payload);
    refreshFeed();
  };

  const initEcho = () => {
    const config = window.FeBroadcast;
    if (!config?.enabled || !config.key || typeof Echo === 'undefined' || typeof Pusher === 'undefined') {
      return null;
    }

    if (window.FeEcho) {
      return window.FeEcho;
    }

    window.Pusher = Pusher;
    window.FeEcho = new Echo({
      broadcaster: 'reverb',
      key: config.key,
      wsHost: config.host || window.location.hostname,
      wsPort: Number(config.port || 8080),
      wssPort: Number(config.port || 8080),
      forceTLS: String(config.scheme) === 'https',
      enabledTransports: ['ws', 'wss'],
      authEndpoint: config.authEndpoint,
      withCredentials: true,
      auth: {
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          Accept: 'application/json',
        },
      },
    });

    return window.FeEcho;
  };

  const echo = initEcho();
  if (echo && userId) {
    try {
      echo.private(`App.Models.User.${userId}`).listen('.notification', onNotification);
    } catch (error) {
      console.error(error);
    }
  }

  window.setInterval(() => refreshFeed({ ringOnIncrease: true }), 20000);
});
