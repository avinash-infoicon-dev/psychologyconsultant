document.addEventListener('DOMContentLoaded', () => {
  const mobileToggle = document.querySelector('[data-fe-mobile-toggle]');
  const nav = document.querySelector('[data-fe-nav]');

  if (mobileToggle && nav) {
    mobileToggle.addEventListener('click', () => {
      nav.classList.toggle('open');
    });
  }

  // Light / dark theme toggle (persists in localStorage)
  const themeKey = 'fe-theme';
  const themeToggle = document.querySelector('[data-fe-theme-toggle]');
  const applyThemeUi = (theme) => {
    const root = document.documentElement;
    root.setAttribute('data-theme', theme);
    root.style.colorScheme = theme;

    if (!themeToggle) {
      return;
    }

    const iconDark = themeToggle.querySelector('[data-fe-theme-icon-dark]');
    const iconLight = themeToggle.querySelector('[data-fe-theme-icon-light]');
    const labelLight = themeToggle.getAttribute('data-label-light') || 'Light mode';
    const labelDark = themeToggle.getAttribute('data-label-dark') || 'Dark mode';
    const isDark = theme === 'dark';

    if (iconDark) {
      iconDark.hidden = isDark;
    }
    if (iconLight) {
      iconLight.hidden = !isDark;
    }

    const label = isDark ? labelLight : labelDark;
    themeToggle.setAttribute('aria-label', label);
    themeToggle.setAttribute('title', label);
  };

  const currentTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  applyThemeUi(currentTheme);

  themeToggle?.addEventListener('click', () => {
    const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    try {
      localStorage.setItem(themeKey, next);
    } catch (e) {
      // ignore storage errors
    }
    applyThemeUi(next);
  });

  // Profile tab modals (<dialog class="fe-modal">)
  const syncModalBodyLock = () => {
    const anyOpen = document.querySelector('dialog.fe-modal[open]');
    document.body.classList.toggle('fe-modal-open', Boolean(anyOpen));
  };

  const openFeModal = (id) => {
    const dialog = document.getElementById(id);
    if (!dialog || typeof dialog.showModal !== 'function') {
      return;
    }
    if (!dialog.open) {
      dialog.showModal();
    }
    syncModalBodyLock();
  };

  const closeFeModal = (dialog) => {
    if (!dialog) {
      return;
    }
    if (typeof dialog.close === 'function') {
      dialog.close();
    } else {
      dialog.removeAttribute('open');
    }
    syncModalBodyLock();
  };

  document.querySelectorAll('[data-fe-modal-open]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      openFeModal(trigger.getAttribute('data-fe-modal-open'));
    });
  });

  document.querySelectorAll('dialog.fe-modal').forEach((dialog) => {
    dialog.querySelectorAll('[data-fe-modal-close]').forEach((btn) => {
      btn.addEventListener('click', () => closeFeModal(dialog));
    });

    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) {
        closeFeModal(dialog);
      }
    });

    dialog.addEventListener('close', syncModalBodyLock);
  });

  // Re-open dialogs that rendered with the open attribute after validation errors
  // (native <dialog open> is non-modal; convert to showModal for backdrop)
  document.querySelectorAll('dialog.fe-modal[open]').forEach((dialog) => {
    if (typeof dialog.showModal !== 'function') {
      return;
    }
    dialog.removeAttribute('open');
    try {
      dialog.showModal();
    } catch (e) {
      // already open
    }
    syncModalBodyLock();
  });

  const roleTabs = document.querySelectorAll('[data-fe-role-tab]');
  const roleFields = document.querySelectorAll('[data-fe-role-fields]');
  const roleForms = document.querySelectorAll('[data-fe-role-form]');
  const roleInput = document.querySelector('#register_role');

  function setFormEnabled(form, enabled) {
    form.querySelectorAll('input, select, textarea, button').forEach((el) => {
      el.disabled = !enabled;
    });
  }

  function applyRegisterRole(role) {
    roleTabs.forEach((t) => t.classList.toggle('active', t.dataset.feRoleTab === role));
    roleFields.forEach((fields) => {
      if (fields.hasAttribute('data-fe-role-form')) {
        return;
      }
      fields.classList.toggle('active', fields.dataset.feRoleFields === role);
    });
    roleForms.forEach((form) => {
      const active = form.dataset.feRoleForm === role;
      form.classList.toggle('active', active);
      setFormEnabled(form, active);
    });
    if (roleInput && role === 'patient') {
      roleInput.value = 'patient';
    }
  }

  roleForms.forEach((form) => {
    form.addEventListener('submit', () => {
      setFormEnabled(form, true);
    });
  });

  roleTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      applyRegisterRole(tab.dataset.feRoleTab);
    });
  });

  const initialRoleTab = document.querySelector('[data-fe-role-tab].active');
  if (roleForms.length && initialRoleTab) {
    applyRegisterRole(initialRoleTab.dataset.feRoleTab);
  }

  // Guest layout also binds this if app.js is missing on demo. Run only once.
  if (!window.__feDropdownBound) {
  window.__feDropdownBound = true;
  document.querySelectorAll('[data-fe-dropdown]').forEach((dropdown) => {
    const toggle = dropdown.querySelector('[data-fe-dropdown-toggle]');
    const menu = dropdown.querySelector('[data-fe-dropdown-menu]');

    if (!toggle || !menu) {
      return;
    }

    toggle.addEventListener('click', (event) => {
      event.stopPropagation();
      const isOpen = dropdown.classList.contains('open');

      document.querySelectorAll('[data-fe-dropdown].open').forEach((openDropdown) => {
        openDropdown.classList.remove('open');
        const openToggle = openDropdown.querySelector('[data-fe-dropdown-toggle]');
        const openMenu = openDropdown.querySelector('[data-fe-dropdown-menu]');
        openToggle?.setAttribute('aria-expanded', 'false');
        openMenu?.setAttribute('hidden', '');
      });

      if (!isOpen) {
        dropdown.classList.add('open');
        toggle.setAttribute('aria-expanded', 'true');
        menu.removeAttribute('hidden');
      }
    });
  });

  document.addEventListener('click', () => {
    document.querySelectorAll('[data-fe-dropdown].open').forEach((dropdown) => {
      dropdown.classList.remove('open');
      dropdown.querySelector('[data-fe-dropdown-toggle]')?.setAttribute('aria-expanded', 'false');
      dropdown.querySelector('[data-fe-dropdown-menu]')?.setAttribute('hidden', '');
    });
  });
  }

  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

  /**
   * Reverb / Echo is the primary realtime path.
   * Polling is only started if the WebSocket never connects or drops,
   * and is stopped again as soon as Echo reconnects.
   */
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
          'X-Requested-With': 'XMLHttpRequest',
        },
      },
    });

    return window.FeEcho;
  };

  const applyExchangeBalance = (payload) => {
    if (!payload || typeof payload !== 'object') {
      return;
    }

    const remaining = Number(payload.remaining || 0);
    const total = Number(
      payload.total
      ?? (Number(payload.included || 0) + Number(payload.purchased || 0))
    );

    document.querySelectorAll('[data-exchange-remaining]').forEach((el) => {
      el.textContent = String(remaining);
    });
    document.querySelectorAll('[data-exchange-total]').forEach((el) => {
      el.textContent = String(total);
    });
    document.querySelectorAll('[data-exchange-included-value]').forEach((el) => {
      el.textContent = String(Number(payload.included || 0));
    });
    document.querySelectorAll('[data-exchange-purchased]').forEach((el) => {
      el.textContent = `+${Number(payload.purchased || 0)}`;
    });
    document.querySelectorAll('[data-exchange-consumed]').forEach((el) => {
      el.textContent = `-${Number(payload.consumed || 0)}`;
    });
    document.querySelectorAll('[data-exchange-renewal]').forEach((el) => {
      el.textContent = payload.renewal_label || '';
      if (payload.renewal_date) {
        el.setAttribute('datetime', payload.renewal_date);
      }
    });
    document.querySelectorAll('[data-exchange-renewal-wrap]').forEach((el) => {
      if (payload.renewal_label) {
        el.removeAttribute('hidden');
      } else {
        el.setAttribute('hidden', '');
      }
    });
    document.querySelectorAll('[data-exchange-low-hint]').forEach((el) => {
      if (remaining <= 2) {
        el.removeAttribute('hidden');
      } else {
        el.setAttribute('hidden', '');
      }
    });
    document.querySelectorAll('[data-exchange-balance]').forEach((el) => {
      el.classList.toggle('is-low', remaining <= 2);
    });
  };

  const formatExchangeLabel = (template, vars) => {
    let text = String(template || '');
    Object.keys(vars).forEach((key) => {
      text = text.replaceAll(`:${key}`, String(vars[key]));
    });
    return text;
  };

  const applyExchangeMessageUsage = (root, usage) => {
    if (!root || !usage || Number(usage.limit) < 1) {
      return;
    }

    const used = Number(usage.used || 0);
    const limit = Number(usage.limit || 0);
    const remaining = Number(
      usage.remaining != null ? usage.remaining : Math.max(0, limit - used)
    );
    const composer = root.querySelector('[data-chat-composer]');
    const usedTemplate = composer?.dataset?.chatExchangeLabelUsed
      || 'Your messages: :used / :limit';
    const remainingTemplate = composer?.dataset?.chatExchangeLabelRemaining
      || ':count remaining';
    const disabledLabel = composer?.dataset?.chatExchangeLabelDisabled
      || 'You cannot send more messages in this exchange.';
    const usedText = formatExchangeLabel(usedTemplate, { used, limit });
    const remainingText = formatExchangeLabel(remainingTemplate, { count: remaining });

    root.querySelectorAll('[data-exchange-message-usage-text]').forEach((el) => {
      el.textContent = usedText;
    });
    root.querySelectorAll('[data-exchange-message-remaining-text]').forEach((el) => {
      el.textContent = remainingText;
    });

    const counter = root.querySelector('[data-exchange-message-usage]');
    if (counter) {
      counter.dataset.used = String(used);
      counter.dataset.limit = String(limit);
      counter.dataset.remaining = String(remaining);
    }

    if (usage.at_cap && composer) {
      const block = document.createElement('div');
      block.className = 'fe-quota-block chat-message-box';
      const usedP = document.createElement('p');
      usedP.className = 'mb-1';
      usedP.setAttribute('data-exchange-message-usage-text', '');
      usedP.textContent = usedText;
      const remainingP = document.createElement('p');
      remainingP.className = 'mb-1';
      remainingP.setAttribute('data-exchange-message-remaining-text', '');
      remainingP.textContent = remainingText;
      const disabledP = document.createElement('p');
      disabledP.className = 'mb-0';
      disabledP.textContent = disabledLabel;
      block.append(usedP, remainingP, disabledP);
      composer.replaceWith(block);
      root.querySelector('[data-chat-voice-bar]')?.setAttribute('hidden', '');
    }
  };

  /** Presence: track who is connected via Echo presence channel `online`. */
  const onlineUserIds = new Set();
  const presenceOnlineLabel = document.querySelector('[data-chat-root]')?.dataset?.presenceOnline
    || document.documentElement.dataset.presenceOnline
    || 'Online';
  const presenceOfflineLabel = document.querySelector('[data-chat-root]')?.dataset?.presenceOffline
    || document.documentElement.dataset.presenceOffline
    || 'Offline';

  const syncPresenceUi = () => {
    const selfId = Number(document.querySelector('[data-chat-root]')?.dataset?.chatUserId || 0);
    if (selfId) {
      onlineUserIds.add(selfId);
    }

    document.querySelectorAll('[data-presence-user-id]').forEach((el) => {
      const userId = Number(el.getAttribute('data-presence-user-id'));
      if (!userId) {
        return;
      }

      const isOnline = onlineUserIds.has(userId);

      if (el.classList.contains('fe-chat-avatar')) {
        el.classList.toggle('is-online', isOnline);
      }

      if (el.hasAttribute('data-presence-status') || el.classList.contains('fe-chat-presence')) {
        el.classList.toggle('is-online', isOnline);
        const dot = el.querySelector('[data-presence-dot]');
        const label = el.querySelector('[data-presence-label]');
        if (dot) {
          dot.hidden = !isOnline;
        }
        if (label) {
          label.textContent = isOnline ? presenceOnlineLabel : presenceOfflineLabel;
        }
      }
    });
  };

  const initPresence = (echo) => {
    if (!echo || typeof echo.join !== 'function') {
      syncPresenceUi();
      return;
    }

    try {
      echo.join('online')
        .here((users) => {
          onlineUserIds.clear();
          (users || []).forEach((user) => {
            if (user?.id) {
              onlineUserIds.add(Number(user.id));
            }
          });
          syncPresenceUi();
        })
        .joining((user) => {
          if (user?.id) {
            onlineUserIds.add(Number(user.id));
            syncPresenceUi();
          }
        })
        .leaving((user) => {
          if (user?.id) {
            onlineUserIds.delete(Number(user.id));
            syncPresenceUi();
          }
        })
        .error((error) => {
          console.error('Presence join failed', error);
          syncPresenceUi();
        });
    } catch (error) {
      console.error(error);
      syncPresenceUi();
    }
  };

  /** Header bell + sidebar: in-app notification unread count (suspend, reports, messages). */
  const messageBellRoot = document.querySelector('[data-message-bell]');
  const inboxHref = messageBellRoot?.dataset?.messageBellInbox || '/notifications';
  let refreshMessageBell = async () => {};
  let notifyMessageBell = () => {};
  let notifyInbox = () => {};
  let lastBellTotal = 0;
  let lastRingAt = 0;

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

    lastBellTotal = count;
  };

  if (messageBellRoot) {
    const list = messageBellRoot.querySelector('[data-message-bell-list]');
    const toast = messageBellRoot.querySelector('[data-message-bell-toast]');
    const bellBtn = messageBellRoot.querySelector('.fe-header-bell__btn');
    const bellIcon = messageBellRoot.querySelector('[data-message-bell-icon]');
    const summaryUrl = messageBellRoot.dataset.messageBellUrl;
    const emptyLabel = messageBellRoot.dataset.messageBellLabelEmpty || 'No new notifications';
    const newLabel = messageBellRoot.dataset.messageBellLabelNew || 'New message received';
    const newNotifLabel = messageBellRoot.dataset.messageBellLabelNotification || 'New notification';
    lastBellTotal = Number(String(messageBellRoot.querySelector('[data-message-bell-badge]')?.textContent || '0').replace('+', '')) || 0;
    if (messageBellRoot.querySelector('[data-message-bell-badge]')?.hasAttribute('hidden')) {
      lastBellTotal = 0;
    }
    let ringTimer = null;

    const escapeHtml = (value) => String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');

    const ringMessageBell = () => {
      if (!bellBtn) {
        return;
      }

      const now = Date.now();
      if (now - lastRingAt < 1200) {
        return;
      }
      lastRingAt = now;

      // Restart CSS animation even if class is already present.
      bellBtn.classList.remove('is-ringing');
      // Force reflow so the next add always triggers animation.
      void bellBtn.offsetWidth;
      bellBtn.classList.add('is-ringing');

      if (bellIcon) {
        bellIcon.classList.remove('bi-bell');
        bellIcon.classList.add('bi-bell-fill');
      }

      window.clearTimeout(ringTimer);
      ringTimer = window.setTimeout(() => {
        bellBtn.classList.remove('is-ringing');
        if (bellIcon) {
          bellIcon.classList.remove('bi-bell-fill');
          bellIcon.classList.add('bi-bell');
        }
      }, 2600);
    };

    const showBellToast = (text) => {
      if (!toast || !text) {
        return;
      }

      toast.textContent = text;
      toast.removeAttribute('hidden');
      window.clearTimeout(toast._hideTimer);
      toast._hideTimer = window.setTimeout(() => {
        toast.setAttribute('hidden', '');
      }, 5000);
    };

    const prependFrontendInbox = (payload) => {
      const host = document.querySelector('[data-fe-notification-inbox]');
      const list = host?.querySelector('[data-fe-notification-list]');
      if (!host || !list || !payload?.id) {
        return;
      }

      if (list.querySelector(`[data-notification-id="${payload.id}"]`)) {
        return;
      }

      list.querySelector('[data-fe-notification-empty]')?.remove();

      const openLabel = host.dataset.openLabel || 'Open';
      const markReadLabel = host.dataset.markReadLabel || 'Mark read';
      const deleteLabel = host.dataset.deleteLabel || 'Delete';
      const confirmDelete = host.dataset.confirmDelete || '';
      const readUrl = (host.dataset.readUrlTemplate || '').replace('__ID__', String(payload.id));
      const deleteUrl = (host.dataset.deleteUrlTemplate || '').replace('__ID__', String(payload.id));
      const url = payload.url || '';
      const csrf = host.dataset.csrf || csrfToken;

      const article = document.createElement('article');
      article.className = 'fe-notification-row is-unread';
      article.dataset.notificationId = String(payload.id);
      article.innerHTML = `
        <div>
          <strong>${escapeHtml(payload.title || '')}</strong>
          <p class="mb-1">${escapeHtml(payload.body || '')}</p>
        </div>
        <div class="fe-notification-row__actions">
          <form action="${escapeHtml(readUrl)}" method="post">
            <input type="hidden" name="_token" value="${escapeHtml(csrf)}">
            <button type="submit" class="fe-btn fe-btn--outline fe-btn--sm">${escapeHtml(markReadLabel)}</button>
          </form>
          ${url ? `<a href="${escapeHtml(url)}" class="fe-btn fe-btn--primary fe-btn--sm">${escapeHtml(openLabel)}</a>` : ''}
          <form action="${escapeHtml(deleteUrl)}" method="post" onsubmit="return confirm(${JSON.stringify(confirmDelete)})">
            <input type="hidden" name="_token" value="${escapeHtml(csrf)}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" class="fe-btn fe-btn--outline fe-btn--sm">${escapeHtml(deleteLabel)}</button>
          </form>
        </div>
      `;
      list.prepend(article);
    };

    const renderBell = (data, options = {}) => {
      const notifications = Array.isArray(data?.notifications) ? data.notifications : [];
      const conversations = Array.isArray(data?.conversations) ? data.conversations : [];
      const total = Number(data?.unread_count ?? data?.total ?? 0);
      const shouldRing = options.ringOnIncrease && total > lastBellTotal;

      applyUnreadCount(total);

      if (shouldRing) {
        ringMessageBell();
      }

      if (!list) {
        return;
      }

      if (notifications.length > 0) {
        list.innerHTML = notifications.map((item) => {
          const unread = !item.read_at;
          const href = item.url || inboxHref;
          return `
            <a href="${escapeHtml(href)}" class="fe-header-bell__item${unread ? ' is-unread' : ''}">
              <span class="fe-header-bell__item-title">${escapeHtml(item.title || '')}</span>
              <span class="fe-header-bell__item-preview">${escapeHtml(item.body || '')}</span>
            </a>
          `;
        }).join('');
        return;
      }

      if (conversations.length > 0) {
        list.innerHTML = conversations.map((item) => `
          <a href="${escapeHtml(item.href)}" class="fe-header-bell__item">
            <span class="fe-header-bell__item-title">
              ${escapeHtml(item.name)}
              <em>${escapeHtml(item.unread)}</em>
            </span>
            <span class="fe-header-bell__item-preview">${escapeHtml(item.preview || '')}</span>
          </a>
        `).join('');
        return;
      }

      list.innerHTML = `<p class="fe-header-bell__empty" data-message-bell-empty>${escapeHtml(emptyLabel)}</p>`;
    };

    refreshMessageBell = async (options = {}) => {
      if (!summaryUrl) {
        return;
      }

      try {
        const response = await fetch(summaryUrl, {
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
        renderBell(payload.data || payload, options);
      } catch (error) {
        console.error(error);
      }
    };

    notifyMessageBell = (payload) => {
      const sender = payload?.sender_name ? `${newLabel}: ${payload.sender_name}` : newLabel;
      showBellToast(sender);
      ringMessageBell();
      refreshMessageBell();
    };

    notifyInbox = (payload) => {
      const total = Number(payload?.unread_count);
      if (Number.isFinite(total)) {
        const shouldRing = total > lastBellTotal;
        applyUnreadCount(total);
        if (shouldRing) {
          ringMessageBell();
        }
      } else {
        ringMessageBell();
      }

      showBellToast(payload?.title || newNotifLabel);
      prependFrontendInbox(payload);
      refreshMessageBell();
    };

    window.FeMessageBell = {
      refresh: refreshMessageBell,
      notify: notifyMessageBell,
      notifyInbox,
    };
  }

  const chatRoot = document.querySelector('[data-chat-root]');
  if (!chatRoot) {
    const echo = initEcho();
    const bellUserId = messageBellRoot?.dataset?.messageBellUserId
      || document.querySelector('meta[name="user-id"]')?.content;

    if (echo && bellUserId) {
      try {
        echo.private(`App.Models.User.${bellUserId}`)
          .listen('.message.sent', (payload) => {
            notifyMessageBell(payload);
          })
          .listen('.notification', (payload) => {
            notifyInbox(payload);
          })
          .listen('.exchange.balance.updated', (payload) => {
            applyExchangeBalance(payload);
          });
      } catch (error) {
        console.error(error);
      }
    }

    if (messageBellRoot) {
      window.setInterval(() => refreshMessageBell({ ringOnIncrease: true }), 20000);
    }

    return;
  }

  const themeButtons = chatRoot.querySelectorAll('[data-chat-theme-option]');
  const savedTheme = localStorage.getItem('fe-chat-theme') || 'normal';

  const applyTheme = (theme) => {
    chatRoot.setAttribute('data-chat-theme', theme);
    localStorage.setItem('fe-chat-theme', theme);
    themeButtons.forEach((button) => {
      button.classList.toggle('is-active', button.dataset.chatThemeOption === theme);
    });
  };

  applyTheme(savedTheme);
  themeButtons.forEach((button) => {
    button.addEventListener('click', () => applyTheme(button.dataset.chatThemeOption));
  });

  const searchInput = chatRoot.querySelector('[data-chat-search]');
  const filterButtons = chatRoot.querySelectorAll('[data-chat-filter]');
  const activeTabBtn = chatRoot.querySelector('[data-chat-filter].active');
  let activeFilter = activeTabBtn ? activeTabBtn.dataset.chatFilter : 'active';

  const filterChats = () => {
    const term = (searchInput?.value || '').trim().toLowerCase();
    const chatItems = chatRoot.querySelectorAll('[data-chat-item]');

    chatItems.forEach((item) => {
      const name = item.dataset.chatName || '';
      const status = item.dataset.chatStatus || '';
      const matchesSearch = !term || name.includes(term);
      /* Legacy filter logic:
      const matchesFilter =
        activeFilter === 'all' ||
        (activeFilter === 'private' && status !== 'archived') ||
        (activeFilter === 'active' && status === 'active');
      */
      const matchesFilter =
        activeFilter === 'all' ||
        (activeFilter === 'active' && status === 'active') ||
        (activeFilter === 'history' && status === 'closed') ||
        (activeFilter === 'private' && status !== 'archived');

      item.hidden = !(matchesSearch && matchesFilter);
    });
  };

  searchInput?.addEventListener('input', filterChats);
  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      activeFilter = button.dataset.chatFilter;
      filterButtons.forEach((tab) => tab.classList.toggle('active', tab === button));

      const activeWrapper = chatRoot.querySelector('[data-chat-active-list-wrapper]');
      const historyWrapper = chatRoot.querySelector('[data-chat-history-list-wrapper]');

      if (activeFilter === 'history') {
        if (activeWrapper) activeWrapper.style.display = 'none';
        if (historyWrapper) historyWrapper.style.display = 'block';
      } else {
        if (activeWrapper) activeWrapper.style.display = 'block';
        if (historyWrapper) historyWrapper.style.display = 'none';
      }

      filterChats();
    });
  });

  filterChats();

  const listUrl = chatRoot.dataset.chatListUrl;
  const currentUserId = Number(chatRoot.dataset.chatUserId || 0);
  const audioLabelFallback = 'Voice message';
  const feed = chatRoot.querySelector('[data-chat-feed]');

  let lastMessageId = Number(feed?.dataset?.chatLastId || 0);
  let appendMessage = () => false;
  let markOpenConversationRead = async () => {};
  let echoLive = false;
  let fallbackTimer = null;

  const updateConversationListItem = (item) => {
    const row = chatRoot.querySelector(`[data-chat-item][data-chat-uuid="${item.uuid}"]`);
    if (!row) {
      return;
    }

    row.dataset.chatStatus = item.status || row.dataset.chatStatus;
    row.dataset.chatName = String(item.name || '').toLowerCase();

    const preview = row.querySelector('[data-chat-item-preview]');
    const time = row.querySelector('[data-chat-item-time]');
    const badge = row.querySelector('[data-chat-item-badge]');

    if (preview) {
      preview.textContent = item.preview || preview.textContent;
    }
    if (time && item.time) {
      time.textContent = item.time;
    }
    if (badge) {
      const unread = Number(item.unread || 0);
      badge.textContent = String(unread);
      if (unread > 0) {
        badge.removeAttribute('hidden');
      } else {
        badge.setAttribute('hidden', '');
      }
    }

    const list = row.parentElement;
    if (list && list.firstElementChild !== row) {
      list.insertBefore(row, list.firstElementChild);
    }
  };

  const refreshConversationList = async () => {
    if (!listUrl) {
      return;
    }

    try {
      const url = new URL(listUrl, window.location.origin);
      url.searchParams.set('live', '1');

      const response = await fetch(url, {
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
      (payload.data || []).forEach(updateConversationListItem);
      filterChats();
      refreshMessageBell();
    } catch (error) {
      console.error(error);
    }
  };

  const pollNewerMessages = async () => {
    const olderUrl = feed?.dataset?.chatOlderUrl;
    if (!olderUrl) {
      return;
    }

    try {
      const url = new URL(olderUrl, window.location.origin);
      url.searchParams.set('after_id', String(lastMessageId || 0));

      const response = await fetch(url, {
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
      let changed = false;
      (payload.data || []).forEach((message) => {
        if (appendMessage(message)) {
          changed = true;
          if (Number(message.sender_id) !== currentUserId) {
            markOpenConversationRead();
          }
        }
      });

      if (changed) {
        refreshConversationList();
      }
    } catch (error) {
      console.error(error);
    }
  };

  const stopFallbackPolling = () => {
    if (fallbackTimer) {
      clearInterval(fallbackTimer);
      fallbackTimer = null;
    }
  };

  const startFallbackPolling = () => {
    if (fallbackTimer || echoLive) {
      return;
    }

    // Slow emergency fallback only while Reverb is unavailable.
    fallbackTimer = setInterval(() => {
      if (echoLive) {
        stopFallbackPolling();
        return;
      }
      pollNewerMessages();
      refreshConversationList();
    }, 15000);
  };

  const markEchoLive = () => {
    echoLive = true;
    stopFallbackPolling();
  };

  const markEchoDown = () => {
    echoLive = false;
    startFallbackPolling();
  };

  if (feed) {
    feed.scrollTop = feed.scrollHeight;

    const loader = feed.querySelector('[data-chat-loader]');
    const olderUrl = feed.dataset.chatOlderUrl;
    const conversationUuid = feed.dataset.chatConversationUuid;
    const audioLabel = feed.dataset.chatAudioLabel || audioLabelFallback;
    const documentLabel = feed.dataset.chatDocumentLabel || 'PDF document';
    const documentOpenLabel = feed.dataset.chatDocumentOpen || 'Open PDF';

    const formatFileSize = (bytes) => {
      const size = Number(bytes) || 0;
      if (size < 1024) {
        return `${size} B`;
      }
      if (size < 1048576) {
        return `${(size / 1024).toFixed(1)} KB`;
      }
      return `${(size / 1048576).toFixed(1)} MB`;
    };
    const todayLabel = feed.dataset.chatTodayLabel || 'Today';
    const yesterdayLabel = feed.dataset.chatYesterdayLabel || 'Yesterday';
    const sentLabel = feed.dataset.chatSentLabel || 'Sent';
    const readLabel = feed.dataset.chatReadLabel || 'Read';
    let nextPage = Number(feed.dataset.chatNextPage || 0);
    let hasMore = feed.dataset.chatHasMore === '1';
    let loadingOlder = false;

    const dateKey = (date) => {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    };

    const formatMessageDateTime = (date) => {
      if (!(date instanceof Date) || Number.isNaN(date.getTime())) {
        return '';
      }
      const day = String(date.getDate()).padStart(2, '0');
      const month = date.toLocaleDateString(undefined, { month: 'short' });
      const year = date.getFullYear();
      const hours = String(date.getHours()).padStart(2, '0');
      const minutes = String(date.getMinutes()).padStart(2, '0');
      return `${day} ${month} ${year} · ${hours}:${minutes}`;
    };

    const dayLabel = (date) => {
      const today = new Date();
      const yesterday = new Date();
      yesterday.setDate(today.getDate() - 1);

      if (dateKey(date) === dateKey(today)) {
        return todayLabel;
      }

      if (dateKey(date) === dateKey(yesterday)) {
        return yesterdayLabel;
      }

      return date.toLocaleDateString(undefined, {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
      });
    };

    const initials = (name) =>
      (name || 'MC')
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join('') || 'MC';

    const createDaySeparator = (date, key) => {
      const wrapper = document.createElement('div');
      wrapper.className = 'fe-chat-day';
      wrapper.dataset.chatDayDate = key;

      const label = document.createElement('span');
      label.textContent = dayLabel(date);
      wrapper.append(label);

      return wrapper;
    };

    const createMessageRow = (message) => {
      const createdAt = new Date(message.created_at);
      const mine = Number(message.sender_id) === currentUserId;
      const row = document.createElement('div');
      row.className = `fe-chat-bubble-row chat-single-message ${mine ? 'is-out right' : 'is-in left'}`;
      row.dataset.messageRow = '';
      row.dataset.messageId = message.id;
      row.dataset.messageDate = dateKey(createdAt);

      if (!mine) {
        const peerAvatar = chatRoot.dataset.chatPeerAvatar;
        if (peerAvatar) {
          const photo = document.createElement('img');
          photo.src = peerAvatar;
          photo.alt = message.sender_name || '';
          photo.className = 'avatar-lg object-fit-cover rounded-circle';
          row.append(photo);
        } else {
          const avatar = document.createElement('span');
          avatar.className = 'fe-chat-avatar fe-chat-avatar--sm';
          avatar.dataset.tone = '2';
          avatar.textContent = initials(message.sender_name);
          row.append(avatar);
        }
      }

      const bubble = document.createElement('div');
      bubble.className = 'fe-chat-bubble chat-message-content';

      const body = document.createElement('p');
      body.className = 'mb-3';
      if (message.type === 'audio') {
        const wrap = document.createElement('div');
        wrap.className = 'fe-chat-audio';

        const label = document.createElement('p');
        label.className = 'fe-chat-audio__label';
        const icon = document.createElement('i');
        icon.className = 'bi bi-mic-fill';
        label.append(icon, ` ${audioLabel}`);
        wrap.append(label);

        const audioUrl = message.audio?.url
          || (chatRoot.dataset.chatAudioUrlPattern || '').replace('__ID__', String(message.id));

        if (audioUrl) {
          const player = document.createElement('audio');
          player.className = 'fe-chat-audio__player';
          player.controls = true;
          player.preload = 'metadata';
          player.src = audioUrl;
          wrap.append(player);
        }

        if (message.audio?.duration_seconds) {
          const duration = document.createElement('span');
          duration.className = 'fe-chat-audio__duration';
          const total = Number(message.audio.duration_seconds) || 0;
          const minutes = String(Math.floor(total / 60)).padStart(2, '0');
          const seconds = String(total % 60).padStart(2, '0');
          duration.textContent = `${minutes}:${seconds}`;
          wrap.append(duration);
        }

        bubble.append(wrap);
      } else if (message.type === 'document') {
        const wrap = document.createElement('div');
        wrap.className = 'fe-chat-document';

        const icon = document.createElement('i');
        icon.className = 'bi bi-file-earmark-pdf fe-chat-document__icon';
        wrap.append(icon);

        const details = document.createElement('div');
        const name = document.createElement('p');
        name.className = 'fe-chat-document__name';
        name.textContent = message.document?.original_name || documentLabel;
        details.append(name);

        const sizeLabel = message.document?.size_label
          || (message.document?.size_bytes ? formatFileSize(message.document.size_bytes) : '');
        if (sizeLabel) {
          const meta = document.createElement('p');
          meta.className = 'fe-chat-document__meta';
          meta.textContent = sizeLabel;
          details.append(meta);
        }

        const documentUrl = message.document?.url
          || (chatRoot.dataset.chatDocumentUrlPattern || '').replace('__ID__', String(message.id));
        if (documentUrl) {
          const link = document.createElement('a');
          link.className = 'fe-chat-document__link';
          link.href = documentUrl;
          link.target = '_blank';
          link.rel = 'noopener';
          link.textContent = documentOpenLabel;
          details.append(link);
        }

        wrap.append(details);
        bubble.append(wrap);
      } else {
        body.textContent = message.body || '—';
        bubble.append(body);
      }

      const meta = document.createElement('p');
      meta.className = 'fe-chat-bubble__meta chat-time mb-0';

      const time = document.createElement('time');
      time.dateTime = createdAt.toISOString();
      time.title = formatMessageDateTime(createdAt);
      time.textContent = formatMessageDateTime(createdAt);
      meta.append(time);

      if (mine) {
        const isRead = Boolean(message.is_read) || message.status === 'read';
        const check = document.createElement('i');
        check.className = `bi ${isRead ? 'bi-check2-all' : 'bi-check2'} fe-chat-tick ${isRead ? 'is-read' : 'is-sent'}`;
        check.dataset.chatTick = '';
        check.title = isRead ? readLabel : sentLabel;
        meta.append(check);
      }

      bubble.append(meta);
      row.append(bubble);

      return row;
    };

    const ensureDaySeparator = (date) => {
      const key = dateKey(date);
      let separator = feed.querySelector(`[data-chat-day-date="${key}"]`);

      if (!separator) {
        separator = createDaySeparator(date, key);
        feed.append(separator);
      }

      return separator;
    };

    appendMessage = (message, { scroll = true } = {}) => {
      if (!message?.id || feed.querySelector(`[data-message-id="${message.id}"]`)) {
        return false;
      }

      feed.querySelector('.fe-chat-empty-feed')?.remove();

      const createdAt = new Date(message.created_at || Date.now());
      ensureDaySeparator(createdAt);
      feed.append(createMessageRow(message));

      lastMessageId = Math.max(lastMessageId, Number(message.id) || 0);
      feed.dataset.chatLastId = String(lastMessageId);

      if (scroll) {
        feed.scrollTop = feed.scrollHeight;
      }

      return true;
    };

    const applyReadTicks = (messageIds) => {
      (messageIds || []).forEach((id) => {
        const row = feed.querySelector(`[data-message-id="${id}"]`);
        const tick = row?.querySelector('[data-chat-tick]');
        if (!tick) {
          return;
        }
        tick.className = 'bi bi-check2-all fe-chat-tick is-read';
        tick.dataset.chatTick = '';
        tick.title = readLabel;
      });
    };

    markOpenConversationRead = async () => {
      const url = feed.dataset.chatMarkReadUrl;
      if (!url) {
        return;
      }

      try {
        await fetch(url, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
          },
          credentials: 'same-origin',
        });
        refreshConversationList();
        refreshMessageBell();
      } catch (error) {
        console.error(error);
      }
    };

    const prependMessages = (messages) => {
      if (!messages.length) {
        return;
      }

      const oldScrollHeight = feed.scrollHeight;
      const fragment = document.createDocumentFragment();
      const ascending = [...messages].reverse();
      let currentDate = null;

      ascending.forEach((message) => {
        const createdAt = new Date(message.created_at);
        const key = dateKey(createdAt);

        if (key !== currentDate) {
          feed.querySelector(`[data-chat-day-date="${key}"]`)?.remove();
          fragment.append(createDaySeparator(createdAt, key));
          currentDate = key;
        }

        fragment.append(createMessageRow(message));
      });

      feed.insertBefore(fragment, loader?.nextSibling || feed.firstChild);
      feed.scrollTop = feed.scrollHeight - oldScrollHeight;
    };

    const loadOlderMessages = async () => {
      if (loadingOlder || !hasMore || !olderUrl || !nextPage) {
        return;
      }

      loadingOlder = true;
      loader?.classList.add('is-loading');

      try {
        const url = new URL(olderUrl, window.location.origin);
        url.searchParams.set('page', nextPage);
        url.searchParams.set('per_page', '30');

        const response = await fetch(url, {
          headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
          credentials: 'same-origin',
        });

        if (!response.ok) {
          throw new Error(`Unable to load messages (${response.status})`);
        }

        const payload = await response.json();
        prependMessages(payload.data || []);
        hasMore = Boolean(payload.meta?.has_more);
        nextPage = payload.meta?.next_page || 0;

        if (!hasMore) {
          loader?.setAttribute('hidden', '');
        }
      } catch (error) {
        console.error(error);
      } finally {
        loadingOlder = false;
        loader?.classList.remove('is-loading');
      }
    };

    let scrollFrame = null;
    feed.addEventListener('scroll', () => {
      if (scrollFrame) {
        return;
      }

      scrollFrame = requestAnimationFrame(() => {
        scrollFrame = null;
        if (feed.scrollTop <= 80) {
          loadOlderMessages();
        }
      });
    });

    const composer = chatRoot.querySelector('[data-chat-composer]');
    const sendErrorEl = chatRoot.querySelector('[data-chat-send-error]');

    const showSendError = (message) => {
      if (!sendErrorEl) {
        return;
      }
      sendErrorEl.textContent = message
        || composer?.dataset?.chatSendFailed
        || 'Message could not be sent. Check your connection and try again.';
      sendErrorEl.removeAttribute('hidden');
    };

    const clearSendError = () => {
      if (!sendErrorEl) {
        return;
      }
      sendErrorEl.textContent = '';
      sendErrorEl.setAttribute('hidden', '');
    };

    if (composer) {
      const input = composer.querySelector('[data-chat-body], input[name="body"]');
      const charCount = composer.querySelector('[data-chat-char-count]');
      const charUsed = composer.querySelector('[data-chat-char-used]');
      const enforceTextLimit = composer.dataset.chatEnforceTextLimit === '1';
      const maxTextChars = Math.max(1, Number(composer.dataset.chatMaxTextChars || 2000));

      const updateCharCount = () => {
        if (!charCount || !charUsed || !input) {
          return;
        }

        const used = (input.value || '').length;
        charUsed.textContent = String(used);
        charCount.classList.toggle(
          'is-warn',
          used > 0 && used >= Math.floor(maxTextChars * 0.9) && used < maxTextChars
        );
        charCount.classList.toggle('is-limit', used > 0 && used >= maxTextChars);
      };

      input?.addEventListener('input', updateCharCount);
      updateCharCount();

      const templateSelect = chatRoot.querySelector('[data-chat-template-select]');
      if (templateSelect && input) {
        templateSelect.addEventListener('change', () => {
          const option = templateSelect.selectedOptions[0];
          let body = decodeURIComponent(option?.dataset?.body || '');
          if (!body) {
            return;
          }
          if (enforceTextLimit && body.length > maxTextChars) {
            body = body.slice(0, maxTextChars);
          }
          input.value = body;
          input.dispatchEvent(new Event('input', { bubbles: true }));
          input.focus();
          templateSelect.value = '';
        });
      }
      const micButton = composer.querySelector('[data-chat-mic]');
      const micIcon = composer.querySelector('[data-chat-mic-icon]');
      const voiceBar = chatRoot.querySelector('[data-chat-voice-bar]');
      const voiceStatus = chatRoot.querySelector('[data-chat-voice-status]');
      const transcribeButton = chatRoot.querySelector('[data-chat-transcribe]');
      const sendAudioButton = chatRoot.querySelector('[data-chat-send-audio]');
      const discardButton = chatRoot.querySelector('[data-chat-voice-discard]');
      const voicePreview = chatRoot.querySelector('[data-chat-voice-preview]');
      const transcribeUrl = composer.dataset.chatTranscribeUrl;
      const storeAudioUrl = composer.dataset.chatStoreAudioUrl;
      // §5.5 patient audio cap; psychologists omit data-chat-max-audio-seconds (no hard stop).
      const enforceAudioLimit = composer.dataset.chatMaxAudioSeconds !== undefined
        && composer.dataset.chatMaxAudioSeconds !== '';
      const maxAudioSeconds = enforceAudioLimit
        ? Math.max(1, Number(composer.dataset.chatMaxAudioSeconds || 60))
        : null;

      // Whisper invents sentences when it receives silence, so refuse to send
      // recordings whose peak level never rises above the noise floor.
      const SILENCE_PEAK_THRESHOLD = 0.02;

      let mediaRecorder = null;
      let mediaStream = null;
      let recordedChunks = [];
      let recordedBlob = null;
      let recordedDurationSeconds = 0;
      let isRecording = false;
      let audioContext = null;
      let levelRafId = null;
      let peakLevel = 0;
      let previewUrl = null;
      let recordStartedAt = 0;
      let recordLimitTimer = null;
      let recordTickTimer = null;
      let pcmChunks = [];
      let pcmContext = null;
      let pcmSampleRate = 16000;
      let textBeforeDictation = null;
      let discardRequested = false;

      const setMicTitle = (text) => {
        if (!micButton) {
          return;
        }
        micButton.title = text;
        micButton.setAttribute('aria-label', text);
      };

      const clearPreview = () => {
        if (previewUrl) {
          URL.revokeObjectURL(previewUrl);
          previewUrl = null;
        }
        if (voicePreview) {
          voicePreview.removeAttribute('src');
          voicePreview.setAttribute('hidden', '');
        }
      };

      const resetVoiceUi = () => {
        recordedBlob = null;
        recordedChunks = [];
        recordedDurationSeconds = 0;
        peakLevel = 0;
        clearPreview();
        clearRecordTimers();
        voiceBar?.setAttribute('hidden', '');
        micButton?.classList.remove('is-recording', 'is-busy');
        if (micIcon) {
          micIcon.className = 'bi bi-mic-fill';
        }
        setMicTitle(composer.dataset.chatRecordStart || 'Record voice');
        if (transcribeButton) {
          transcribeButton.disabled = false;
          transcribeButton.textContent = transcribeButton.dataset.label || transcribeButton.textContent;
        }
        if (sendAudioButton) {
          sendAudioButton.disabled = false;
          sendAudioButton.textContent = sendAudioButton.dataset.label || sendAudioButton.textContent;
        }
      };

      const clearRecordTimers = () => {
        if (recordLimitTimer) {
          clearTimeout(recordLimitTimer);
          recordLimitTimer = null;
        }
        if (recordTickTimer) {
          clearInterval(recordTickTimer);
          recordTickTimer = null;
        }
      };

      const formatClock = (totalSeconds) => {
        const safe = Math.max(0, Math.floor(totalSeconds));
        const minutes = String(Math.floor(safe / 60)).padStart(2, '0');
        const seconds = String(safe % 60).padStart(2, '0');
        return `${minutes}:${seconds}`;
      };

      const setActionButtonsEnabled = (enabled) => {
        if (transcribeButton) {
          transcribeButton.disabled = !enabled;
        }
        if (sendAudioButton) {
          sendAudioButton.disabled = !enabled;
        }
      };

      const stopLevelMonitor = () => {
        if (levelRafId) {
          cancelAnimationFrame(levelRafId);
          levelRafId = null;
        }
        audioContext?.close().catch(() => {});
        audioContext = null;
      };

      const startLevelMonitor = (stream) => {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) {
          return;
        }

        audioContext = new AudioCtx();
        const source = audioContext.createMediaStreamSource(stream);
        const analyser = audioContext.createAnalyser();
        analyser.fftSize = 2048;
        source.connect(analyser);

        const samples = new Float32Array(analyser.fftSize);

        const measure = () => {
          analyser.getFloatTimeDomainData(samples);
          for (let i = 0; i < samples.length; i += 1) {
            const value = Math.abs(samples[i]);
            if (value > peakLevel) {
              peakLevel = value;
            }
          }
          levelRafId = requestAnimationFrame(measure);
        };

        measure();
      };

      const stopMediaTracks = () => {
        mediaStream?.getTracks().forEach((track) => track.stop());
        mediaStream = null;
      };

      const showVoiceBar = (statusText) => {
        if (!voiceBar) {
          return;
        }
        if (voiceStatus) {
          voiceStatus.textContent = statusText;
        }
        voiceBar.removeAttribute('hidden');
      };

      const hasMicrophoneSupport = Boolean(
        navigator.mediaDevices &&
        typeof navigator.mediaDevices.getUserMedia === 'function' &&
        typeof window.MediaRecorder !== 'undefined'
      );

      const audioAllowed = composer.dataset.chatAudioAllowed !== '0';
      const dictationAllowed = composer.dataset.chatDictationAllowed !== '0';
      // Mic is used for voice-file send (audio) and/or dictation → text.
      const micAllowed = audioAllowed || dictationAllowed;

      if (micButton && hasMicrophoneSupport && micAllowed) {
        micButton.hidden = false;
        if (transcribeButton && !transcribeButton.dataset.label) {
          transcribeButton.dataset.label = transcribeButton.textContent.trim();
        }
        if (sendAudioButton && !sendAudioButton.dataset.label) {
          sendAudioButton.dataset.label = sendAudioButton.textContent.trim();
        }
        // On-demand / Essential: keep Transcribe, hide Send voice.
        if (sendAudioButton && ! audioAllowed) {
          sendAudioButton.hidden = true;
        }

        const fillComposerFromSpeech = (text) => {
          const spoken = String(text || '').trim();
          if (!input || !spoken) {
            return;
          }
          const current = input.value.trim();
          let next = current ? `${current} ${spoken}` : spoken;
          if (enforceTextLimit && next.length > maxTextChars) {
            next = next.slice(0, maxTextChars);
          }
          input.value = next;
          input.dispatchEvent(new Event('input', { bubbles: true }));
          input.focus();
          const end = input.value.length;
          if (typeof input.setSelectionRange === 'function') {
            input.setSelectionRange(end, end);
          }
        };

        const restoreDictationText = () => {
          if (!input || textBeforeDictation === null) {
            return;
          }
          input.value = textBeforeDictation;
          input.dispatchEvent(new Event('input', { bubbles: true }));
          textBeforeDictation = null;
        };

        const transcribeRecordedBlob = async ({ silent = false, keepRecording = false } = {}) => {
          if (!recordedBlob || !transcribeUrl) {
            if (!keepRecording) {
              resetVoiceUi();
            }
            return;
          }

          micButton.classList.add('is-busy');
          setMicTitle(composer.dataset.chatTranscribing || 'Transcribing...');
          if (voiceStatus) {
            voiceStatus.textContent = composer.dataset.chatTranscribing || 'Transcribing...';
          }

          try {
            const formData = new FormData();
            const mime = recordedBlob.type || '';
            const extension = mime.includes('wav')
              ? 'wav'
              : mime.includes('mp4')
                ? 'mp4'
                : mime.includes('ogg')
                  ? 'ogg'
                  : 'webm';
            formData.append('audio', recordedBlob, `recording.${extension}`);

            const response = await fetch(transcribeUrl, {
              method: 'POST',
              headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
              },
              credentials: 'same-origin',
              body: formData,
            });

            const payload = await response.json().catch(() => ({}));
            if (!response.ok || payload.success === false) {
              const validationMessage = payload?.errors?.audio?.[0];
              throw new Error(
                validationMessage
                  || payload.message
                  || composer.dataset.chatTranscriptFailed
                  || 'Transcript failed'
              );
            }

            const text = String(payload.text || payload?.data?.text || '').trim();
            if (!text) {
              throw new Error(composer.dataset.chatTranscriptFailed || 'Transcript failed');
            }

            fillComposerFromSpeech(text);
            clearSendError();
            micButton.classList.remove('is-busy');
            setMicTitle(composer.dataset.chatRecordStart || 'Record voice');
            if (!keepRecording) {
              resetVoiceUi();
            }
          } catch (error) {
            console.error(error);
            micButton.classList.remove('is-busy');
            setMicTitle(composer.dataset.chatRecordStart || 'Record voice');
            const failure = error.message || composer.dataset.chatTranscriptFailed || 'Transcript failed';
            if (voiceStatus) {
              voiceStatus.textContent = failure;
            }
            if (!silent) {
              showSendError(failure);
            }
            if (!keepRecording) {
              resetVoiceUi();
            }
          }
        };

        const encodeWav = (chunks, sampleRate) => {
          let length = 0;
          chunks.forEach((chunk) => {
            length += chunk.length;
          });

          const buffer = new ArrayBuffer(44 + length * 2);
          const view = new DataView(buffer);
          const writeString = (offset, value) => {
            for (let i = 0; i < value.length; i += 1) {
              view.setUint8(offset + i, value.charCodeAt(i));
            }
          };

          writeString(0, 'RIFF');
          view.setUint32(4, 36 + length * 2, true);
          writeString(8, 'WAVE');
          writeString(12, 'fmt ');
          view.setUint32(16, 16, true);
          view.setUint16(20, 1, true);
          view.setUint16(22, 1, true);
          view.setUint32(24, sampleRate, true);
          view.setUint32(28, sampleRate * 2, true);
          view.setUint16(32, 2, true);
          view.setUint16(34, 16, true);
          writeString(36, 'data');
          view.setUint32(40, length * 2, true);

          let offset = 44;
          chunks.forEach((chunk) => {
            for (let i = 0; i < chunk.length; i += 1) {
              const sample = Math.max(-1, Math.min(1, chunk[i]));
              view.setInt16(offset, sample < 0 ? sample * 0x8000 : sample * 0x7fff, true);
              offset += 2;
            }
          });

          return new Blob([buffer], { type: 'audio/wav' });
        };

        const stopPcmCapture = () => {
          pcmContext?.close().catch(() => {});
          pcmContext = null;
        };

        const startPcmCapture = (stream) => {
          const AudioCtx = window.AudioContext || window.webkitAudioContext;
          if (!AudioCtx) {
            return;
          }

          try {
            stopPcmCapture();
            pcmChunks = [];
            pcmContext = new AudioCtx();
            pcmSampleRate = pcmContext.sampleRate || 16000;
            const source = pcmContext.createMediaStreamSource(stream);
            const processor = pcmContext.createScriptProcessor(4096, 1, 1);
            const mute = pcmContext.createGain();
            mute.gain.value = 0;
            processor.onaudioprocess = (event) => {
              pcmChunks.push(new Float32Array(event.inputBuffer.getChannelData(0)));
            };
            source.connect(processor);
            processor.connect(mute);
            mute.connect(pcmContext.destination);
            pcmContext.resume().catch(() => {});
          } catch (error) {
            console.error(error);
            stopPcmCapture();
            pcmChunks = [];
          }
        };

        const startRecording = async () => {
          discardRequested = false;
          textBeforeDictation = input ? input.value : '';
          recordedChunks = [];
          recordedBlob = null;
          recordedDurationSeconds = 0;
          peakLevel = 0;
          clearPreview();
          clearRecordTimers();
          voiceBar?.setAttribute('hidden', '');

          try {
            mediaStream = await navigator.mediaDevices.getUserMedia({
              audio: {
                channelCount: 1,
                echoCancellation: true,
                noiseSuppression: true,
                autoGainControl: true,
              },
            });
          } catch (error) {
            console.error(error);
            alert(composer.dataset.chatMicDenied || 'Microphone permission denied');
            return;
          }

          startLevelMonitor(mediaStream);

          const mimeType = MediaRecorder.isTypeSupported('audio/webm;codecs=opus')
            ? 'audio/webm;codecs=opus'
            : MediaRecorder.isTypeSupported('audio/webm')
              ? 'audio/webm'
              : '';

          mediaRecorder = mimeType
            ? new MediaRecorder(mediaStream, { mimeType })
            : new MediaRecorder(mediaStream);

          mediaRecorder.addEventListener('dataavailable', (event) => {
            if (event.data && event.data.size > 0) {
              recordedChunks.push(event.data);
            }
          });

          mediaRecorder.addEventListener('stop', () => {
            clearRecordTimers();
            stopLevelMonitor();
            const capturedPcm = pcmChunks.splice(0);
            stopPcmCapture();
            const wavBlob = capturedPcm.length ? encodeWav(capturedPcm, pcmSampleRate) : null;
            stopMediaTracks();
            recordedDurationSeconds = Math.max(
              1,
              Math.round((Date.now() - recordStartedAt) / 1000)
            );
            const webmBlob = new Blob(recordedChunks, { type: 'audio/webm' });
            // The browser WebM recording is the file the transcription service can read.
            // The generated WAV often comes back with an empty transcript.
            recordedBlob = webmBlob.size > 100
              ? webmBlob
              : (wavBlob && wavBlob.size > 44 ? wavBlob : webmBlob);
            isRecording = false;
            micButton.classList.remove('is-recording');
            if (micIcon) {
              micIcon.className = 'bi bi-mic-fill';
            }
            setMicTitle(composer.dataset.chatRecordStart || 'Record voice');

            if (discardRequested) {
              discardRequested = false;
              restoreDictationText();
              resetVoiceUi();
              return;
            }

            if (!recordedBlob.size) {
              resetVoiceUi();
              return;
            }

            const showRecordingReview = (status, canSend) => {
              if (voicePreview) {
                clearPreview();
                previewUrl = URL.createObjectURL(recordedBlob);
                voicePreview.src = previewUrl;
                voicePreview.removeAttribute('hidden');
              }
              showVoiceBar(status);
              setActionButtonsEnabled(canSend);
            };

            const silentTake = peakLevel < SILENCE_PEAK_THRESHOLD;
            const maxBytes = Number(composer.dataset.chatMaxAudioBytes || 0);
            const extension = extensionForBlob(recordedBlob);
            const allowedExtensions = (composer.dataset.chatAudioExtensions || '')
              .split(',')
              .map((item) => item.trim().toLowerCase())
              .filter(Boolean);
            const formatDenied = allowedExtensions.length > 0 && !allowedExtensions.includes(extension);
            const tooLarge = maxBytes > 0 && recordedBlob.size > maxBytes;

            if (silentTake) {
              showRecordingReview(
                composer.dataset.chatNoSound || 'Almost no sound was captured — check your microphone and record again.',
                false
              );
              return;
            }

            if (tooLarge) {
              showSendError(composer.dataset.chatAudioTooLarge || 'This recording is too large.');
              showRecordingReview(composer.dataset.chatAudioTooLarge || 'This recording is too large.', false);
              return;
            }

            if (formatDenied) {
              showSendError(composer.dataset.chatAudioFormatDenied || 'This audio format is not allowed.');
              showRecordingReview(composer.dataset.chatAudioFormatDenied || 'This audio format is not allowed.', false);
              return;
            }

            showRecordingReview(
              `${composer.dataset.chatRecordingReady || 'Check the words. Send the voice message, or Discard if this take is wrong.'} (${formatClock(recordedDurationSeconds)})`,
              Boolean(storeAudioUrl)
            );

            if (transcribeUrl) {
              transcribeRecordedBlob({ keepRecording: true });
            }
          });

          mediaRecorder.start();
          isRecording = true;
          recordStartedAt = Date.now();
          micButton.classList.add('is-recording');
          if (micIcon) {
            micIcon.className = 'bi bi-stop-fill';
          }
          setMicTitle(composer.dataset.chatRecordStop || 'Stop recording');
          if (enforceAudioLimit && maxAudioSeconds) {
            showVoiceBar(`${composer.dataset.chatRecording || 'Recording...'} ${formatClock(0)} / ${formatClock(maxAudioSeconds)}`);
          } else {
            showVoiceBar(`${composer.dataset.chatRecording || 'Recording...'} ${formatClock(0)}`);
          }
          setActionButtonsEnabled(false);

          recordTickTimer = setInterval(() => {
            const elapsed = Math.floor((Date.now() - recordStartedAt) / 1000);
            if (!voiceStatus) {
              return;
            }
            if (enforceAudioLimit && maxAudioSeconds) {
              voiceStatus.textContent = `${composer.dataset.chatRecording || 'Recording...'} ${formatClock(elapsed)} / ${formatClock(maxAudioSeconds)}`;
            } else {
              voiceStatus.textContent = `${composer.dataset.chatRecording || 'Recording...'} ${formatClock(elapsed)}`;
            }
          }, 250);

          // §5.5 — hard stop at the configured cap (default 60s) for patients only.
          if (enforceAudioLimit && maxAudioSeconds) {
            recordLimitTimer = setTimeout(() => {
              if (!isRecording) {
                return;
              }
              stopRecording();
              if (voiceStatus) {
                voiceStatus.textContent = composer.dataset.chatLimitReached || 'Maximum recording length reached.';
              }
            }, maxAudioSeconds * 1000);
          }
        };

        const stopRecording = () => {
          if (!mediaRecorder || mediaRecorder.state === 'inactive') {
            return;
          }
          mediaRecorder.stop();
        };

        micButton.addEventListener('click', async () => {
          if (micButton.classList.contains('is-busy')) {
            return;
          }

          if (isRecording) {
            stopRecording();
            return;
          }

          await startRecording();
        });

        discardButton?.addEventListener('click', () => {
          discardRequested = true;
          restoreDictationText();
          if (isRecording && mediaRecorder && mediaRecorder.state !== 'inactive') {
            stopRecording();
            return;
          }
          discardRequested = false;
          stopLevelMonitor();
          stopPcmCapture();
          stopMediaTracks();
          resetVoiceUi();
        });

        const extensionForBlob = (blob) => {
          const mime = blob?.type || '';
          if (mime.includes('wav')) {
            return 'wav';
          }
          if (mime.includes('ogg')) {
            return 'ogg';
          }
          if (mime.includes('mp4')) {
            return 'm4a';
          }
          if (mime.includes('mpeg')) {
            return 'mp3';
          }
          return 'webm';
        };

        const sendRecordedAudio = async () => {
          if (!recordedBlob || !storeAudioUrl) {
            return;
          }

          const extension = extensionForBlob(recordedBlob);
          const allowedExtensions = (composer.dataset.chatAudioExtensions || '')
            .split(',')
            .map((item) => item.trim().toLowerCase())
            .filter(Boolean);
          if (allowedExtensions.length && !allowedExtensions.includes(extension)) {
            showSendError(
              composer.dataset.chatAudioFormatDenied
                || 'This audio format is not allowed.'
            );
            return;
          }

          const maxBytes = Number(composer.dataset.chatMaxAudioBytes || 0);
          if (maxBytes > 0 && recordedBlob.size > maxBytes) {
            showSendError(
              composer.dataset.chatAudioTooLarge
                || 'This recording is too large.'
            );
            return;
          }

          micButton.classList.add('is-busy');
          setActionButtonsEnabled(false);
          const originalLabel = sendAudioButton?.dataset.label || sendAudioButton?.textContent || '';
          if (sendAudioButton) {
            sendAudioButton.textContent = composer.dataset.chatSendingAudio || 'Sending voice...';
          }
          if (voiceStatus) {
            voiceStatus.textContent = composer.dataset.chatSendingAudio || 'Sending voice...';
          }

          try {
            const formData = new FormData();
            formData.append('audio', recordedBlob, `recording.${extension}`);
            formData.append('duration_seconds', String(recordedDurationSeconds || 1));

            const response = await fetch(storeAudioUrl, {
              method: 'POST',
              headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
              },
              credentials: 'same-origin',
              body: formData,
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
              applyExchangeMessageUsage(chatRoot, payload.exchange_message_usage);
              if ((response.status === 402 || response.status === 422) && payload?.redirect) {
                window.location.href = payload.redirect;
                return;
              }
              if (payload?.code === 'exchange_message_limit') {
                return;
              }
              throw new Error(payload.message || composer.dataset.chatSendAudioFailed || 'Send failed');
            }

            if (payload.data) {
              appendMessage(payload.data);
              refreshConversationList();
              clearSendError();
            }

            applyExchangeMessageUsage(chatRoot, payload.exchange_message_usage);
            resetVoiceUi();
          } catch (error) {
            console.error(error);
            // Legacy: alert(error.message || composer.dataset.chatSendAudioFailed || 'Send failed');
            showSendError(error.message || composer.dataset.chatSendAudioFailed || composer.dataset.chatSendFailed);
            if (voiceStatus) {
              voiceStatus.textContent = composer.dataset.chatRecordingReady || 'Recording ready';
            }
            if (sendAudioButton) {
              sendAudioButton.textContent = originalLabel;
            }
            setActionButtonsEnabled(true);
            micButton.classList.remove('is-busy');
          }
        };

        sendAudioButton?.addEventListener('click', () => {
          sendRecordedAudio();
        });

        // §5.3 — keep dictation → editable text flow.
        transcribeButton?.addEventListener('click', async () => {
          if (!recordedBlob || !transcribeUrl) {
            return;
          }

          micButton.classList.add('is-busy');
          setActionButtonsEnabled(false);
          const originalLabel = transcribeButton.dataset.label || transcribeButton.textContent;
          transcribeButton.textContent = composer.dataset.chatTranscribing || 'Transcribing...';
          if (voiceStatus) {
            voiceStatus.textContent = composer.dataset.chatTranscribing || 'Transcribing...';
          }

          try {
            const formData = new FormData();
            const extension = (recordedBlob.type || '').includes('ogg') ? 'ogg' : 'webm';
            formData.append('audio', recordedBlob, `recording.${extension}`);

            const response = await fetch(transcribeUrl, {
              method: 'POST',
              headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
              },
              credentials: 'same-origin',
              body: formData,
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
              throw new Error(payload.message || composer.dataset.chatTranscriptFailed || 'Transcript failed');
            }

            const text = String(payload?.data?.text || '').trim();
            if (!text) {
              throw new Error(composer.dataset.chatTranscriptFailed || 'Transcript failed');
            }

            if (input) {
              input.value = text;
              input.focus();
              input.setSelectionRange(text.length, text.length);
            }

            resetVoiceUi();
          } catch (error) {
            console.error(error);
            alert(error.message || composer.dataset.chatTranscriptFailed || 'Transcript failed');
            if (voiceStatus) {
              voiceStatus.textContent = composer.dataset.chatRecordingReady || 'Recording ready';
            }
            transcribeButton.textContent = originalLabel;
            setActionButtonsEnabled(true);
            micButton.classList.remove('is-busy');
          }
        });
      } else if (micButton) {
        micButton.hidden = true;
        micButton.title = composer.dataset.chatMicUnavailable || 'No microphone found';
      }

      const documentInput = composer.querySelector('[data-chat-document]');
      const documentIcon = composer.querySelector('[data-chat-document-icon]');
      const storeDocumentUrl = composer.dataset.chatStoreDocumentUrl;

      documentInput?.addEventListener('change', async () => {
        const file = documentInput.files?.[0];
        documentInput.value = '';
        if (!file || !storeDocumentUrl) {
          return;
        }

        const isPdf = file.type === 'application/pdf'
          || file.type === 'application/x-pdf'
          || /\.pdf$/i.test(file.name);
        if (!isPdf) {
          showSendError(composer.dataset.chatPdfOnly || 'Only PDF files can be shared.');
          return;
        }

        if (file.size > 10 * 1024 * 1024) {
          showSendError(composer.dataset.chatPdfTooLarge || 'This PDF is larger than 10 MB.');
          return;
        }

        const formData = new FormData();
        formData.append('document', file, file.name);
        documentInput.disabled = true;
        if (documentIcon) {
          documentIcon.className = 'bi bi-hourglass-split';
        }
        clearSendError();

        try {
          const response = await fetch(storeDocumentUrl, {
            method: 'POST',
            headers: {
              Accept: 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: formData,
          });
          const payload = await response.json().catch(() => ({}));

          if (!response.ok) {
            applyExchangeMessageUsage(chatRoot, payload.exchange_message_usage);
            if ((response.status === 402 || response.status === 422) && payload?.redirect) {
              window.location.href = payload.redirect;
              return;
            }
            const validationMessage = payload?.errors?.document?.[0]
              || payload.message
              || composer.dataset.chatSendDocumentFailed
              || 'Could not send the document. Please try again.';
            throw new Error(validationMessage);
          }

          if (payload.data) {
            appendMessage(payload.data);
            refreshConversationList();
            clearSendError();
          }
          applyExchangeMessageUsage(chatRoot, payload.exchange_message_usage);
        } catch (error) {
          console.error(error);
          showSendError(error.message || composer.dataset.chatSendDocumentFailed);
        } finally {
          documentInput.disabled = false;
          if (documentIcon) {
            documentIcon.className = 'bi bi-file-earmark-pdf';
          }
        }
      });

      composer.addEventListener('submit', async (event) => {
        event.preventDefault();

        const body = (input?.value || '').trim();
        if (!body) {
          return;
        }

        // §5.5 patient text limit (psychologists skip via data-chat-enforce-text-limit=0).
        // Legacy always-on check:
        // const maxTextChars = Math.max(1, Number(composer.dataset.chatMaxTextChars || 2000));
        // if (body.length > maxTextChars) { ... }
        if (enforceTextLimit && body.length > maxTextChars) {
          // Legacy: alert(composer.dataset.chatTextTooLong || `Messages can be at most ${maxTextChars} characters.`);
          showSendError(
            composer.dataset.chatTextTooLong
              || `Messages can be at most ${maxTextChars} characters.`
          );
          return;
        }

        const submitButton = composer.querySelector('[type="submit"]');
        const originalSubmitHtml = submitButton?.innerHTML;
        submitButton?.setAttribute('disabled', 'disabled');
        if (submitButton && composer.dataset.chatSending) {
          submitButton.textContent = composer.dataset.chatSending;
        }
        clearSendError();

        try {
          const response = await fetch(composer.action, {
            method: 'POST',
            headers: {
              Accept: 'application/json',
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': csrfToken,
              'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ body }),
          });

          const payload = await response.json().catch(() => ({}));

          if (!response.ok) {
            applyExchangeMessageUsage(chatRoot, payload.exchange_message_usage);
            if ((response.status === 402 || response.status === 422) && payload?.redirect) {
              window.location.href = payload.redirect;
              return;
            }
            if (payload?.code === 'exchange_message_limit') {
              return;
            }
            const validationMessage = payload?.errors?.body?.[0]
              || payload.message
              || `Unable to send message (${response.status})`;
            throw new Error(validationMessage);
          }

          if (payload.data) {
            appendMessage(payload.data);
            refreshConversationList();
            clearSendError();
          }

          applyExchangeMessageUsage(chatRoot, payload.exchange_message_usage);

          if (input && document.body.contains(input)) {
            input.value = '';
            input.focus();
            updateCharCount();
          }
        } catch (error) {
          console.error(error);
          // Keep the typed text so the user can retry.
          // Legacy: alert(error.message || 'Unable to send message');
          showSendError(error.message || composer.dataset.chatSendFailed);
        } finally {
          if (submitButton && document.body.contains(submitButton)) {
            submitButton.removeAttribute('disabled');
            if (originalSubmitHtml) {
              submitButton.innerHTML = originalSubmitHtml;
            }
          }
        }
      });
    }

    const echo = initEcho();
    if (echo && conversationUuid) {
      try {
        echo.private(`conversation.${conversationUuid}`)
          .listen('.message.sent', (payload) => {
            markEchoLive();
            if (appendMessage(payload)) {
              refreshConversationList();
              if (Number(payload.sender_id) !== currentUserId) {
                markOpenConversationRead();
              }
            }
          })
          .listen('.message.read', (payload) => {
            markEchoLive();
            applyReadTicks(payload?.message_ids);
          });
      } catch (error) {
        console.error(error);
        markEchoDown();
      }
    }

    markOpenConversationRead();
  }

  const echo = initEcho();
  if (echo && currentUserId) {
    try {
      const connection = echo.connector?.pusher?.connection;

      connection?.bind('connected', () => {
        markEchoLive();
      });

      connection?.bind('disconnected', () => {
        markEchoDown();
      });

      connection?.bind('unavailable', () => {
        markEchoDown();
      });

      connection?.bind('failed', () => {
        markEchoDown();
      });

      // The signed-in viewer is on this page, so mark them online before the socket answers.
      syncPresenceUi();

      // Join global presence so chat avatars / Online labels stay accurate.
      initPresence(echo);

      echo.private(`App.Models.User.${currentUserId}`).listen('.message.sent', (payload) => {
        markEchoLive();
        refreshConversationList();

        const activeUuid = feed?.dataset?.chatConversationUuid;
        const isOpenThread = Boolean(activeUuid && payload?.conversation_uuid === activeUuid);

        if (isOpenThread) {
          if (appendMessage(payload) && Number(payload.sender_id) !== currentUserId) {
            markOpenConversationRead();
          }
          return;
        }

        notifyMessageBell(payload);
      }).listen('.notification', (payload) => {
        markEchoLive();
        notifyInbox(payload);
      }).listen('.exchange.balance.updated', (payload) => {
        applyExchangeBalance(payload);
      });

      // If Reverb never connects, enable slow fallback after a short wait.
      setTimeout(() => {
        const state = connection?.state;
        if (state !== 'connected') {
          markEchoDown();
        }
      }, 4000);
    } catch (error) {
      console.error(error);
      markEchoDown();
      syncPresenceUi();
    }
  } else {
    // No Echo available — the viewer is still online; other people stay offline.
    markEchoDown();
    syncPresenceUi();
  }

  if (messageBellRoot) {
    window.setInterval(() => refreshMessageBell({ ringOnIncrease: true }), 20000);
  }
});
