export function initializeDashboard() {
    const shell = document.querySelector('[data-kh-shell]');
    if (!shell) return;
    const sidebar = document.querySelector('[data-kh-sidebar]');
    const backdrop = document.querySelector('[data-kh-backdrop]');
    const mobileToggle = document.querySelector('[data-kh-mobile-toggle]');
    const collapseBtn = document.querySelector('[data-kh-collapse]');

    const closeMobileDrawer = () => {
        sidebar?.classList.remove('is-open');
        backdrop?.classList.remove('is-open');
    };

    mobileToggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('is-open');
        backdrop?.classList.toggle('is-open');
    });

    backdrop?.addEventListener('click', closeMobileDrawer);

    if (shell && localStorage.getItem('kh_sidebar_collapsed') === '1') {
        shell.classList.add('is-collapsed');
    }

    collapseBtn?.addEventListener('click', () => {
        if (!shell) return;
        shell.classList.toggle('is-collapsed');
        localStorage.setItem('kh_sidebar_collapsed', shell.classList.contains('is-collapsed') ? '1' : '0');
    });

    // Toast helper
    const showToast = (message) => {
        let toast = document.querySelector('[data-kh-toast]');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'kh-toast';
            toast.setAttribute('data-kh-toast', '');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.classList.add('is-visible');
        clearTimeout(toast._timer);
        toast._timer = setTimeout(() => toast.classList.remove('is-visible'), 2800);
    };

    // Interactive calendar widget
    document.querySelectorAll('[data-kh-calendar]').forEach((cal) => {
        const titleEl = cal.querySelector('[data-cal-title]');
        const daysEl = cal.querySelector('[data-cal-days]');
        const prevBtn = cal.querySelector('[data-cal-prev]');
        const nextBtn = cal.querySelector('[data-cal-next]');
        if (!titleEl || !daysEl) return;

        let current = new Date();
        let selectedDay = current.getDate();

        const render = () => {
            const year = current.getFullYear();
            const month = current.getMonth();
            const monthName = current.toLocaleString('id-ID', { month: 'long', year: 'numeric' });
            titleEl.textContent = monthName.charAt(0).toUpperCase() + monthName.slice(1);

            const firstDay = new Date(year, month, 1);
            const startOffset = (firstDay.getDay() + 6) % 7; // Monday first
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const prevMonthDays = new Date(year, month, 0).getDate();

            daysEl.innerHTML = '';

            for (let i = startOffset - 1; i >= 0; i--) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'kh-calendar-day is-muted';
                btn.textContent = prevMonthDays - i;
                daysEl.appendChild(btn);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'kh-calendar-day';
                if ([6, 14, 21, 28].includes(day)) btn.classList.add('has-event');
                if (day === selectedDay) btn.classList.add('is-active');
                btn.textContent = day;
                btn.addEventListener('click', () => {
                    selectedDay = day;
                    render();
                });
                daysEl.appendChild(btn);
            }
        };

        prevBtn?.addEventListener('click', () => {
            current = new Date(current.getFullYear(), current.getMonth() - 1, 1);
            selectedDay = 1;
            render();
        });

        nextBtn?.addEventListener('click', () => {
            current = new Date(current.getFullYear(), current.getMonth() + 1, 1);
            selectedDay = 1;
            render();
        });

        render();
    });

    // Messages split-pane interaction
    const chatLayout = document.querySelector('[data-kh-chat]');
    if (chatLayout) {
        const threadButtons = [...chatLayout.querySelectorAll('[data-chat-thread]')];
        const activeNameEl = chatLayout.querySelector('[data-chat-active-name]');
        const activeRoleEl = chatLayout.querySelector('[data-chat-active-role]');
        const messagesEl = chatLayout.querySelector('[data-chat-messages]');
        const backBtn = chatLayout.querySelector('[data-chat-back]');
        const form = chatLayout.querySelector('[data-chat-form]');
        const input = chatLayout.querySelector('[data-chat-input]');

        threadButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                threadButtons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                if (activeNameEl) activeNameEl.textContent = btn.dataset.chatName || '';
                if (activeRoleEl) activeRoleEl.textContent = btn.dataset.chatRole || '';
                if (messagesEl && btn.dataset.chatPreview) {
                    messagesEl.innerHTML = `
                        <div class="kh-bubble is-incoming">
                            ${btn.dataset.chatPreview}
                            <span class="kh-bubble-time">${btn.dataset.chatTime || 'Baru saja'}</span>
                        </div>
                    `;
                }
                chatLayout.classList.add('is-thread-open');
            });
        });

        backBtn?.addEventListener('click', () => {
            chatLayout.classList.remove('is-thread-open');
        });

        form?.addEventListener('submit', (e) => {
            e.preventDefault();
            const text = input?.value.trim();
            if (!text || !messagesEl) return;

            const bubble = document.createElement('div');
            bubble.className = 'kh-bubble is-outgoing';
            bubble.innerHTML = `${text.replace(/</g, '&lt;')}<span class="kh-bubble-time">Baru saja</span>`;
            messagesEl.appendChild(bubble);
            messagesEl.scrollTop = messagesEl.scrollHeight;
            input.value = '';
        });
    }

    // Filter pills
    document.querySelectorAll('[data-kh-filter-group]').forEach((group) => {
        const targetSelector = group.dataset.khFilterTarget;
        const pills = [...group.querySelectorAll('[data-filter]')];
        const items = [...document.querySelectorAll(targetSelector)];
        const emptyState = group.parentElement.querySelector('[data-filter-empty]');

        pills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const value = pill.dataset.filter;
                pills.forEach((p) => {
                    const isActive = p === pill;
                    p.classList.toggle('is-active', isActive);
                    p.setAttribute('aria-pressed', String(isActive));
                });
                let visibleItems = 0;
                items.forEach((item) => {
                    const match = value === 'all' || item.dataset.category === value;
                    item.style.display = match ? '' : 'none';
                    if (match) visibleItems += 1;
                });
                if (emptyState) emptyState.hidden = visibleItems > 0;
            });
        });
    });

    // Settings tabs
    document.querySelectorAll('[data-kh-settings]').forEach((wrap) => {
        const tabs = [...wrap.querySelectorAll('[data-settings-tab]')];
        const panels = [...wrap.querySelectorAll('[data-settings-panel]')];

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.settingsTab;
                tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
                panels.forEach((p) => {
                    p.hidden = p.dataset.settingsPanel !== target;
                });
            });
        });
    });

    // Modals
    document.querySelectorAll('[data-kh-open-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.khOpenModal);
            modal?.classList.add('is-open');
        });
    });

    document.querySelectorAll('[data-kh-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.kh-modal')?.classList.remove('is-open');
        });
    });

    document.querySelectorAll('.kh-modal').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.remove('is-open');
        });
    });

    // Demo form save feedback
    document.querySelectorAll('[data-kh-demo-form]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const message = form.dataset.khDemoForm || 'Perubahan berhasil disimpan.';
            showToast(message);
            form.closest('.kh-modal')?.classList.remove('is-open');
        });
    });
}
