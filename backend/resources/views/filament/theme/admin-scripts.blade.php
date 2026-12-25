<script>
    (function() {
        const ORDER_KEY = 'sms_sidebar_order';
        const HIDDEN_KEY = 'sms_hidden_menu_items';

        function getNavItems() {
            return Array.from(document.querySelectorAll('.fi-sidebar-nav .fi-sidebar-item'));
        }

        function getItemLabel(el) {
            return el.querySelector('.fi-sidebar-item-label')?.textContent?.trim() || '';
        }

        function applySidebarPrefs() {
            const hidden = JSON.parse(localStorage.getItem(HIDDEN_KEY) || '[]');
            const order = JSON.parse(localStorage.getItem(ORDER_KEY) || '[]');

            getNavItems().forEach(item => {
                const label = getItemLabel(item);
                if (!label || label.toLowerCase() === 'dashboard') {
                    item.style.display = '';
                    return;
                }
                item.style.display = hidden.includes(label) ? 'none' : '';
            });

            if (order.length > 0) {
                const containers = new Map();
                getNavItems().forEach(item => {
                    const parent = item.parentElement;
                    if (parent && !containers.has(parent)) {
                        containers.set(parent, []);
                    }
                    if (parent) {
                        containers.get(parent).push(item);
                    }
                });

                containers.forEach((items, parent) => {
                    items.sort((a, b) => {
                        const ia = order.indexOf(getItemLabel(a));
                        const ib = order.indexOf(getItemLabel(b));
                        if (ia === -1 && ib === -1) return 0;
                        if (ia === -1) return 1;
                        if (ib === -1) return -1;
                        return ia - ib;
                    });
                    items.forEach(item => parent.appendChild(item));
                });
            }
        }

        function injectSidebarCollapseButton() {
            const sidebar = document.querySelector('.fi-sidebar');
            if (!sidebar || sidebar.querySelector('.sms-sidebar-collapse-fab')) return;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'sms-sidebar-collapse-fab';
            btn.title = 'Toggle Sidebar';
            btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>';
            btn.addEventListener('click', () => {
                if (window.Alpine && Alpine.store('sidebar')) {
                    const store = Alpine.store('sidebar');
                    if (typeof store.close === 'function' && store.isOpen) {
                        store.close();
                        document.body.classList.add('sms-sidebar-collapsed');
                    } else if (typeof store.open === 'function' && !store.isOpen) {
                        store.open();
                        document.body.classList.remove('sms-sidebar-collapsed');
                    } else {
                        store.isOpen = !store.isOpen;
                        document.body.classList.toggle('sms-sidebar-collapsed', !store.isOpen);
                    }
                }
            });
            sidebar.appendChild(btn);
        }

        function renderCustomizeMode() {
            const nav = document.querySelector('.fi-sidebar-nav');
            if (!nav) return;

            let panel = document.getElementById('sms-customize-menu-panel');
            if (panel) {
                panel.remove();
                nav.querySelectorAll(':scope > *').forEach(el => { el.style.display = ''; });
                applySidebarPrefs();
                return;
            }

            const items = getNavItems();
            const hidden = JSON.parse(localStorage.getItem(HIDDEN_KEY) || '[]');
            const currentOrder = items.map(el => getItemLabel(el)).filter(Boolean);

            // Hide normal nav groups while customizing
            nav.querySelectorAll(':scope > *').forEach(el => { el.style.display = 'none'; });

            panel = document.createElement('div');
            panel.id = 'sms-customize-menu-panel';
            panel.className = 'sms-cm-wrap';

            const header = document.createElement('div');
            header.className = 'sms-cm-header';
            header.innerHTML = `
                <span class="sms-cm-title">Customize Menu</span>
                <div class="sms-cm-actions">
                    <button type="button" class="sms-cm-btn" id="sms-cm-reset">Reset</button>
                    <button type="button" class="sms-cm-btn is-primary" id="sms-cm-done">Done</button>
                </div>
            `;
            panel.appendChild(header);

            const list = document.createElement('div');
            list.id = 'sms-cm-list';

            let dragSrc = null;

            function saveOrderFromList() {
                const newOrder = Array.from(list.querySelectorAll('.sms-cm-item')).map(row => row.dataset.label);
                localStorage.setItem(ORDER_KEY, JSON.stringify(newOrder));
                applySidebarPrefs();
            }

            function buildItemRow(item, containerList) {
                const label = getItemLabel(item);
                if (!label) return;
                const isDashboard = label.toLowerCase() === 'dashboard';
                const isHidden = hidden.includes(label);
                const iconSvg = item.querySelector('.fi-sidebar-item-icon')?.outerHTML || '';

                const row = document.createElement('div');
                row.className = 'sms-cm-item' + (isHidden ? ' is-hidden' : '');
                row.draggable = true;
                row.dataset.label = label;

                const eyeIcon = isDashboard
                    ? `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>`
                    : (isHidden
                        ? `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>`
                        : `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>`);

                row.innerHTML = `
                    <span class="sms-cm-drag" title="Drag to reorder">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:15px;height:15px;">
                            <path d="M7 4a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0 6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0 6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm7-12a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0 6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm0 6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                        </svg>
                    </span>
                    <span class="sms-cm-icon">${iconSvg}</span>
                    <span class="sms-cm-label">${label}</span>
                    <button type="button" class="sms-cm-ctrl sms-cm-up" title="Move up">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" /></svg>
                    </button>
                    <button type="button" class="sms-cm-ctrl sms-cm-down" title="Move down">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px;height:14px;"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <button type="button" class="sms-cm-ctrl sms-cm-vis" title="${isDashboard ? 'Locked' : 'Toggle visibility'}">${eyeIcon}</button>
                `;

                row.querySelector('.sms-cm-up').addEventListener('click', () => {
                    if (row.previousElementSibling && row.previousElementSibling.classList.contains('sms-cm-item')) {
                        containerList.insertBefore(row, row.previousElementSibling);
                        saveOrderFromList();
                    }
                });

                row.querySelector('.sms-cm-down').addEventListener('click', () => {
                    if (row.nextElementSibling && row.nextElementSibling.classList.contains('sms-cm-item')) {
                        containerList.insertBefore(row.nextElementSibling, row);
                        saveOrderFromList();
                    }
                });

                row.querySelector('.sms-cm-vis').addEventListener('click', () => {
                    if (isDashboard) return;
                    let cur = JSON.parse(localStorage.getItem(HIDDEN_KEY) || '[]');
                    if (cur.includes(label)) {
                        cur = cur.filter(x => x !== label);
                        row.classList.remove('is-hidden');
                        row.querySelector('.sms-cm-vis').innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>`;
                    } else {
                        cur.push(label);
                        row.classList.add('is-hidden');
                        row.querySelector('.sms-cm-vis').innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>`;
                    }
                    localStorage.setItem(HIDDEN_KEY, JSON.stringify(cur));
                    applySidebarPrefs();
                });

                row.addEventListener('dragstart', (e) => {
                    dragSrc = row;
                    e.dataTransfer.effectAllowed = 'move';
                });
                row.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                });
                row.addEventListener('drop', (e) => {
                    e.preventDefault();
                    if (dragSrc && dragSrc !== row && dragSrc.parentElement === containerList) {
                        const rows = Array.from(containerList.children);
                        const srcIdx = rows.indexOf(dragSrc);
                        const dstIdx = rows.indexOf(row);
                        if (srcIdx < dstIdx) {
                            containerList.insertBefore(dragSrc, row.nextSibling);
                        } else {
                            containerList.insertBefore(dragSrc, row);
                        }
                        saveOrderFromList();
                    }
                });

                containerList.appendChild(row);
            }

            const groups = Array.from(document.querySelectorAll('.fi-sidebar-nav .fi-sidebar-group'));
            groups.forEach(group => {
                const groupLabel = group.querySelector('.fi-sidebar-group-label')?.textContent?.trim();
                const groupItems = Array.from(group.querySelectorAll('.fi-sidebar-item'));
                if (groupItems.length === 0) return;

                if (groupLabel) {
                    const groupHeading = document.createElement('div');
                    groupHeading.style.cssText = 'font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#94A3B8;padding:10px 6px 6px;';
                    groupHeading.textContent = groupLabel;
                    list.appendChild(groupHeading);
                }

                const groupContainer = document.createElement('div');
                groupItems.forEach(item => buildItemRow(item, groupContainer));
                list.appendChild(groupContainer);
            });

            panel.appendChild(list);
            nav.appendChild(panel);

            panel.querySelector('#sms-cm-done').addEventListener('click', renderCustomizeMode);
            panel.querySelector('#sms-cm-reset').addEventListener('click', () => {
                localStorage.removeItem(HIDDEN_KEY);
                localStorage.removeItem(ORDER_KEY);
                window.location.reload();
            });
        }

        window.smsToggleMenuCustomizer = renderCustomizeMode;

        function bindCollapsedTooltips() {
            let tip = document.getElementById('sms-collapsed-tooltip');
            if (!tip) {
                tip = document.createElement('div');
                tip.id = 'sms-collapsed-tooltip';
                tip.className = 'sms-collapsed-tooltip';
                document.body.appendChild(tip);
            }

            document.querySelectorAll('.fi-sidebar-nav .fi-sidebar-item-btn').forEach(btn => {
                if (btn._tippy) {
                    btn._tippy.disable();
                }
                if (btn.dataset.smsTipBound) return;
                btn.dataset.smsTipBound = '1';

                btn.addEventListener('mouseenter', () => {
                    if (btn._tippy) {
                        btn._tippy.hide();
                        btn._tippy.disable();
                    }
                    if (!document.body.classList.contains('sms-sidebar-collapsed')) return;
                    const label = btn.querySelector('.fi-sidebar-item-label')?.textContent?.trim();
                    if (!label) return;
                    const groupLabel = btn.closest('.fi-sidebar-group')?.querySelector('.fi-sidebar-group-label')?.textContent?.trim();
                    tip.innerHTML = (groupLabel ? '<div class="sms-collapsed-tooltip-group">' + groupLabel + '</div>' : '') + '<div>' + label + '</div>';
                    const rect = btn.getBoundingClientRect();
                    tip.style.left = (rect.right + 12) + 'px';
                    tip.style.top = (rect.top + rect.height / 2) + 'px';
                    tip.style.transform = 'translateY(-50%)';
                    tip.style.display = 'block';
                });

                btn.addEventListener('mouseleave', () => {
                    tip.style.display = 'none';
                });
            });
        }

        function syncCollapsedClass() {
            if (window.Alpine && Alpine.store('sidebar')) {
                document.body.classList.toggle('sms-sidebar-collapsed', !Alpine.store('sidebar').isOpen);
            }
        }

        function boot() {
            applySidebarPrefs();
            injectSidebarCollapseButton();
            bindCollapsedTooltips();
            syncCollapsedClass();
        }

        document.addEventListener('DOMContentLoaded', boot);
        document.addEventListener('livewire:navigated', boot);
        document.addEventListener('livewire:init', () => {
            Livewire.on('sms-theme-updated', (event) => {
                const mode = event.mode || 'light';
                localStorage.setItem('theme', mode);
                setTimeout(() => window.location.reload(), 400);
            });
        });
    })();
</script>
