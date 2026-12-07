(function () {
    const clock = document.getElementById('live-clock');
    const dateLabel = document.getElementById('live-date');

    function tick() {
        const now = new Date();

        if (clock) {
            clock.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
            }).format(now);
        }

        if (dateLabel) {
            dateLabel.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            }).format(now);
        }
    }

    tick();
    window.setInterval(tick, 15000);

    const form = document.getElementById('attendance-form');
    if (!form) return;

    const select = document.getElementById('employee_id');
    const info = form.querySelector('[data-employee-info]');
    const nameEl = form.querySelector('[data-employee-name]');
    const metaEl = form.querySelector('[data-employee-meta]');
    const avatarEl = form.querySelector('[data-employee-avatar]');
    const siteEl = form.querySelector('[data-employee-site]');
    const addressEl = form.querySelector('[data-employee-address]');
    const checkInEl = form.querySelector('[data-check-in]');
    const checkOutEl = form.querySelector('[data-check-out]');
    const badgeEl = form.querySelector('[data-status-badge]');
    const checkInButton = form.querySelector('[data-action="check-in"]');
    const checkOutButton = form.querySelector('[data-action="check-out"]');
    const statusUrlTemplate = form.dataset.statusUrl;

    function setBadge(color, label) {
        if (!badgeEl) return;
        badgeEl.className = 'badge-soft badge-soft-' + color;
        badgeEl.textContent = label;
    }

    function setTime(element, value) {
        if (!element) return;
        element.textContent = value || '—';
        element.classList.toggle('is-empty', !value);
    }

    function applyStatus(data) {
        if (info) info.classList.remove('is-empty');
        if (nameEl) nameEl.textContent = data.employee.name;
        if (metaEl) metaEl.textContent = data.employee.employee_id;
        if (avatarEl) {
            avatarEl.textContent = data.employee.name
                .split(' ')
                .slice(0, 2)
                .map(function (part) { return part.charAt(0); })
                .join('')
                .toUpperCase();
        }
        if (siteEl) siteEl.textContent = data.employee.site.name || '—';
        if (addressEl) addressEl.textContent = data.employee.site.address || 'Alamat site belum diisi';

        setTime(checkInEl, data.check_in);
        setTime(checkOutEl, data.check_out);
        setBadge(data.status_color, data.status);

        if (checkInButton) checkInButton.disabled = !data.can_check_in;
        if (checkOutButton) checkOutButton.disabled = !data.can_check_out;
    }

    function clearStatus() {
        if (info) info.classList.add('is-empty');
        if (nameEl) nameEl.textContent = 'Belum ada karyawan dipilih';
        if (metaEl) metaEl.textContent = 'ID karyawan akan tampil di sini';
        if (avatarEl) avatarEl.textContent = '—';
        if (siteEl) siteEl.textContent = 'Site penempatan';
        if (addressEl) addressEl.textContent = 'Pilih karyawan untuk melihat site';

        setTime(checkInEl, null);
        setTime(checkOutEl, null);
        setBadge('secondary', 'Menunggu');

        if (checkInButton) checkInButton.disabled = true;
        if (checkOutButton) checkOutButton.disabled = true;
    }

    if (select) {
        select.addEventListener('change', function () {
            const employeeId = select.value;

            if (!employeeId) {
                clearStatus();
                window.history.replaceState({}, '', window.location.pathname);
                return;
            }

            window.history.replaceState({}, '', window.location.pathname + '?employee=' + encodeURIComponent(employeeId));

            fetch(statusUrlTemplate.replace('__employee__', encodeURIComponent(employeeId)), {
                headers: { Accept: 'application/json' },
            })
                .then(function (response) {
                    if (!response.ok) throw new Error('Status tidak dapat dimuat.');
                    return response.json();
                })
                .then(applyStatus)
                .catch(function () {
                    clearStatus();
                });
        });
    }

    form.addEventListener('submit', function () {
        [checkInButton, checkOutButton].forEach(function (button) {
            if (button) button.disabled = true;
        });
    });

    if (select) {
        select.addEventListener('invalid', function () {
            if (select.validity.valueMissing) {
                select.setCustomValidity('Pilih nama karyawan terlebih dahulu.');
            }
        });

        ['input', 'change'].forEach(function (eventName) {
            select.addEventListener(eventName, function () {
                select.setCustomValidity('');
            });
        });
    }
})();
