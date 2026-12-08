document.documentElement.classList.add('js-reveal-ready');

function copyTextToClipboard(value) {
    if (navigator.clipboard && window.isSecureContext) {
        return navigator.clipboard.writeText(value);
    }

    return new Promise((resolve, reject) => {
        const textarea = document.createElement('textarea');
        textarea.value = value;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();

        try {
            const ok = document.execCommand('copy');
            document.body.removeChild(textarea);
            if (ok) {
                resolve();
            } else {
                reject(new Error('Clipboard copy failed'));
            }
        } catch (err) {
            document.body.removeChild(textarea);
            reject(err);
        }
    });
}

function initMobileMenu() {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-nav-menu');
    const backdrop = document.getElementById('mobile-nav-backdrop');
    if (!toggleBtn || !menu || !backdrop) return;

    let isOpen = false;

    const setOpen = (nextOpen, restoreFocus = false) => {
        isOpen = nextOpen;
        toggleBtn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');

        if (nextOpen) {
            menu.classList.remove('hidden');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            const firstLink = menu.querySelector('a[href]');
            if (firstLink) firstLink.focus();
        } else {
            menu.classList.add('hidden');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            if (restoreFocus) toggleBtn.focus();
        }
    };

    toggleBtn.addEventListener('click', () => setOpen(!isOpen, false));
    backdrop.addEventListener('click', () => setOpen(false, true));

    menu.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', () => setOpen(false, false));
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen) {
            setOpen(false, true);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768 && isOpen) {
            setOpen(false, false);
        }
    });
}

function initCopyButtons() {
    const announcer = document.getElementById('copy-status-live');
    const copyButtons = document.querySelectorAll('[data-copy-value]');

    copyButtons.forEach((button) => {
        const labelEl = button.querySelector('[data-copy-label]') || button;
        const originalLabel = labelEl.textContent.trim();
        let resetTimer = null;

        button.addEventListener('click', async () => {
            const value = button.getAttribute('data-copy-value') || '';
            const copiedLabel = button.getAttribute('data-copied-label') || 'Tersalin';

            try {
                await copyTextToClipboard(value);
                labelEl.textContent = copiedLabel;
                button.classList.add('is-copied');

                if (announcer) {
                    announcer.textContent = `${value} berhasil disalin ke clipboard.`;
                }

                if (resetTimer) window.clearTimeout(resetTimer);
                resetTimer = window.setTimeout(() => {
                    labelEl.textContent = originalLabel;
                    button.classList.remove('is-copied');
                }, 2200);
            } catch {
                if (announcer) {
                    announcer.textContent = `Gagal menyalin otomatis. Alamat server: ${value}`;
                }
            }
        });
    });
}

function initServerStatusWidget() {
    const widget = document.getElementById('server-status-widget');
    if (!widget) return;

    const endpoint = widget.getAttribute('data-status-endpoint') || '/api/server-status';
    const loadingBox = document.getElementById('status-state-loading');
    const onlineBox = document.getElementById('status-state-online');
    const errorBox = document.getElementById('status-state-error');
    const dotEl = document.getElementById('status-indicator-dot');
    const badgeEl = document.getElementById('status-indicator-text');
    const countEl = document.getElementById('status-players-count');
    const rosterEl = document.getElementById('status-players-roster');
    const errorTextEl = document.getElementById('status-error-detail');
    const retryBtn = document.getElementById('status-retry-btn');

    const showState = (mode) => {
        if (loadingBox) loadingBox.classList.toggle('hidden', mode !== 'loading');
        if (onlineBox) onlineBox.classList.toggle('hidden', mode !== 'online');
        if (errorBox) errorBox.classList.toggle('hidden', mode !== 'error');
    };

    const setBadge = (colorClass, text) => {
        if (dotEl) {
            dotEl.className = `inline-block w-2.5 h-2.5 rounded-full shrink-0 ${colorClass}`;
        }
        if (badgeEl) {
            badgeEl.textContent = text;
        }
    };

    const renderPlayers = (players) => {
        if (!rosterEl) return;
        rosterEl.innerHTML = '';

        const list = Array.isArray(players?.list) ? players.list : [];
        const onlineCount = Number.isInteger(players?.online) ? players.online : 0;

        if (list.length === 0) {
            const emptyMsg = document.createElement('p');
            emptyMsg.className = 'text-xs text-zinc-400';
            emptyMsg.textContent = onlineCount > 0
                ? `${onlineCount} pemain sedang online di server.`
                : 'Server aktif. Saat ini belum ada pemain yang sedang online.';
            rosterEl.appendChild(emptyMsg);
            return;
        }

        list.slice(0, 12).forEach((rawName) => {
            const chip = document.createElement('span');
            chip.className = 'inline-flex items-center px-2.5 py-1 rounded-lg bg-black/50 border border-[#6e6e77]/50 text-xs font-mono text-zinc-200';
            chip.textContent = String(rawName);
            rosterEl.appendChild(chip);
        });
    };

    const loadStatus = async (refresh = false) => {
        showState('loading');
        setBadge('bg-amber-400', 'Memeriksa koneksi...');
        if (retryBtn) retryBtn.disabled = true;

        try {
            const url = refresh ? `${endpoint}?refresh=1` : endpoint;
            const res = await fetch(url, {
                headers: { Accept: 'application/json' },
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const data = await res.json();

            if (data.online) {
                const onlineCount = Number.isInteger(data.players?.online) ? data.players.online : 0;
                const maxCount = Number.isInteger(data.players?.max) ? data.players.max : 0;
                if (countEl) {
                    countEl.textContent = maxCount > 0 ? `${onlineCount} / ${maxCount}` : `${onlineCount} Online`;
                }
                setBadge('bg-[#30d158]', data.status_label || 'Server Online');
                renderPlayers(data.players);
                showState('online');
            } else {
                setBadge('bg-amber-400', data.status_label || 'Server sedang tidak aktif');
                if (errorTextEl) {
                    errorTextEl.textContent = data.reachable
                        ? 'Server merespons status offline atau sedang dalam pemeliharaan.'
                        : 'Endpoint status live tidak dapat dijangkau dari lingkungan saat ini. Alamat lokakalanetwork.my.id tetap dapat disalin dan diakses langsung di klien Minecraft.';
                }
                showState('error');
            }
        } catch {
            setBadge('bg-rose-400', 'Status belum tersedia');
            if (errorTextEl) {
                errorTextEl.textContent = 'Gagal mengambil status live server. Silakan coba muat ulang atau uji koneksi langsung di Minecraft.';
            }
            showState('error');
        } finally {
            if (retryBtn) retryBtn.disabled = false;
        }
    };

    if (retryBtn) {
        retryBtn.addEventListener('click', () => loadStatus(true));
    }

    loadStatus(false);
}

function initProjectFilters() {
    const filterContainer = document.getElementById('project-filter-bar');
    const grid = document.getElementById('projects-grid');
    const emptyState = document.getElementById('projects-empty-state');
    const resetBtn = document.getElementById('projects-reset-filter');
    const countLive = document.getElementById('project-filter-live');

    if (!filterContainer || !grid) return;

    const buttons = Array.from(filterContainer.querySelectorAll('[data-filter-category]'));
    const cards = Array.from(grid.querySelectorAll('[data-project-category]'));

    const applyFilter = (category) => {
        let visibleCount = 0;

        cards.forEach((card) => {
            const cardCat = card.getAttribute('data-project-category');
            const matches = category === 'semua' || cardCat === category;
            card.classList.toggle('hidden', !matches);
            if (matches) visibleCount += 1;
        });

        buttons.forEach((btn) => {
            const isActive = btn.getAttribute('data-filter-category') === category;
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            btn.classList.toggle('bg-[#f5f5f7]', isActive);
            btn.classList.toggle('text-black', isActive);
            btn.classList.toggle('border-transparent', isActive);
            btn.classList.toggle('bg-white/[0.06]', !isActive);
            btn.classList.toggle('text-zinc-200', !isActive);
            btn.classList.toggle('border-[#6e6e77]', !isActive);
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }

        if (countLive) {
            countLive.textContent = `Menampilkan ${visibleCount} proyek.`;
        }
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.preventDefault();
            const category = btn.getAttribute('data-filter-category') || 'semua';
            applyFilter(category);
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => applyFilter('semua'));
    }
}

function initArchitectureTabs() {
    const tablist = document.getElementById('architecture-tablist');
    if (!tablist) return;

    const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
    const panels = Array.from(document.querySelectorAll('[data-arch-panel]'));

    const activateTab = (targetTab, shouldFocus = false) => {
        const targetId = targetTab.getAttribute('data-arch-target');

        tabs.forEach((tab) => {
            const active = tab === targetTab;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.setAttribute('tabindex', active ? '0' : '-1');
            tab.classList.toggle('bg-[#1c1c22]', active);
            tab.classList.toggle('border-amber-400', active);
            tab.classList.toggle('text-white', active);
            tab.classList.toggle('bg-[#121214]', !active);
            tab.classList.toggle('border-[#6e6e77]/70', !active);
            tab.classList.toggle('text-zinc-300', !active);
        });

        panels.forEach((panel) => {
            const match = panel.getAttribute('data-arch-panel') === targetId;
            panel.classList.toggle('hidden', !match);
        });

        if (shouldFocus) targetTab.focus();
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activateTab(tab, false));

        tab.addEventListener('keydown', (event) => {
            let nextIndex = null;
            if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
                nextIndex = (index + 1) % tabs.length;
            } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
                nextIndex = (index - 1 + tabs.length) % tabs.length;
            } else if (event.key === 'Home') {
                nextIndex = 0;
            } else if (event.key === 'End') {
                nextIndex = tabs.length - 1;
            }

            if (nextIndex !== null) {
                event.preventDefault();
                activateTab(tabs[nextIndex], true);
            }
        });
    });
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    const submitBtn = document.getElementById('contact-submit-btn');
    const submitLabel = document.getElementById('contact-submit-label');
    const feedbackError = document.getElementById('contact-feedback-error');
    const feedbackErrorText = document.getElementById('contact-feedback-error-text');
    const feedbackSuccess = document.getElementById('contact-feedback-success');
    const feedbackSuccessText = document.getElementById('contact-feedback-success-text');
    const feedbackRefCode = document.getElementById('contact-feedback-ref');

    const clearFieldErrors = () => {
        form.querySelectorAll('[data-field-error]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        form.querySelectorAll('input, textarea').forEach((input) => {
            input.removeAttribute('aria-invalid');
        });
        if (feedbackError) feedbackError.classList.add('hidden');
        if (feedbackSuccess) feedbackSuccess.classList.add('hidden');
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFieldErrors();

        if (submitBtn) submitBtn.disabled = true;
        if (submitLabel) submitLabel.textContent = 'Mengirim pesan...';

        try {
            const formData = new FormData(form);
            const response = await fetch(form.getAttribute('action') || '/kontak', {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            const payload = await response.json().catch(() => ({}));

            if (response.status === 422 && payload.errors) {
                Object.entries(payload.errors).forEach(([field, messages]) => {
                    const errorEl = form.querySelector(`[data-field-error="${field}"]`);
                    const inputEl = form.querySelector(`[name="${field}"]`);
                    if (inputEl) inputEl.setAttribute('aria-invalid', 'true');
                    if (errorEl && Array.isArray(messages) && messages.length > 0) {
                        errorEl.textContent = messages[0];
                        errorEl.classList.remove('hidden');
                    }
                });

                if (feedbackError && feedbackErrorText) {
                    feedbackErrorText.textContent = 'Periksa kembali kolom formulir yang ditandai sebelum mengirim.';
                    feedbackError.classList.remove('hidden');
                }
                return;
            }

            if (!response.ok || !payload.ok) {
                throw new Error(payload.message || 'Gagal mengirim pesan.');
            }

            form.reset();
            if (feedbackSuccess && feedbackSuccessText && feedbackRefCode) {
                feedbackSuccessText.textContent = payload.message || 'Pesan Anda telah tersimpan.';
                feedbackRefCode.textContent = payload.reference_code || '-';
                feedbackSuccess.classList.remove('hidden');
                feedbackSuccess.focus();
            }
        } catch (err) {
            if (feedbackError && feedbackErrorText) {
                feedbackErrorText.textContent = err.message || 'Terjadi gangguan saat menyimpan pesan. Silakan coba lagi atau hubungi lewat Discord.';
                feedbackError.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
            if (submitLabel) submitLabel.textContent = 'Kirim Pesan ke LokaKala';
        }
    });
}

function initScrollReveal() {
    const items = document.querySelectorAll('.pop-reveal');
    if (items.length === 0) return;

    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        items.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );

    items.forEach((el) => observer.observe(el));
}

document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initCopyButtons();
    initServerStatusWidget();
    initProjectFilters();
    initArchitectureTabs();
    initContactForm();
    initScrollReveal();
});
