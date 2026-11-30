/*
 * Giftify Bloom — Global AJAX handler.
 *
 * Mengaktifkan submit form tanpa reload halaman cukup dengan menambahkan
 * atribut `data-ajax` pada <form>. Contoh:
 *
 *   <form method="POST" action="..." data-ajax data-confirm="Hapus data ini?"
 *         data-ajax-remove="tr" data-ajax-success="reload">
 *
 * Atribut yang didukung:
 *   data-ajax                 aktifkan AJAX (wajib)
 *   data-confirm="..."        dialog konfirmasi sebelum dikirim
 *   data-ajax-remove=".sel"   hapus elemen terdekat (closest) saat sukses
 *   data-ajax-reset           reset form saat sukses
 *   data-ajax-success="reload|redirect"  muat ulang / ikuti redirect server
 *
 * Event `ajax:success` dipancarkan pada form agar skrip halaman bisa bereaksi.
 */
(function () {
    'use strict';

    /* ----------------------------------------------------------------
     * Toast notifikasi
     * ---------------------------------------------------------------- */
    var TOAST_STYLES = {
        success: 'bg-emerald-50 border-emerald-200 text-emerald-700',
        error: 'bg-red-50 border-red-200 text-red-600',
        warning: 'bg-amber-50 border-amber-200 text-amber-700',
        info: 'bg-sky-50 border-sky-200 text-sky-700',
    };

    function toastContainer() {
        var el = document.getElementById('giftify-toast');
        if (!el) {
            el = document.createElement('div');
            el.id = 'giftify-toast';
            el.className = 'fixed top-4 right-4 z-[10000] flex flex-col gap-2 pointer-events-none';
            document.body.appendChild(el);
        }
        return el;
    }

    function toast(message, type) {
        if (!message) { return; }

        var el = document.createElement('div');
        el.className = 'pointer-events-auto flex items-start gap-2 px-4 py-3 rounded-xl border text-sm font-medium shadow-lg transition-all duration-300 translate-x-4 opacity-0 '
            + (TOAST_STYLES[type] || TOAST_STYLES.success);
        el.textContent = message;

        toastContainer().appendChild(el);
        requestAnimationFrame(function () { el.classList.remove('translate-x-4', 'opacity-0'); });

        setTimeout(function () {
            el.classList.add('translate-x-4', 'opacity-0');
            setTimeout(function () { el.remove(); }, 300);
        }, 3200);
    }

    window.GiftifyToast = toast;

    /* ----------------------------------------------------------------
     * Badge keranjang: diperbarui otomatis bila respons memuat cart_count
     * ---------------------------------------------------------------- */
    window.GiftifyUpdateCartBadge = function (count) {
        if (count === undefined || count === null) { return; }

        var badge = document.querySelector('[data-cart-badge]');
        if (!badge) { return; }

        badge.textContent = Number(count) > 99 ? '99+' : count;
        badge.classList.toggle('hidden', Number(count) <= 0);
    };

    /* ----------------------------------------------------------------
     * Utilitas
     * ---------------------------------------------------------------- */
    function csrfFrom(form) {
        var input = form && form.querySelector('input[name="_token"]');
        if (input && input.value) { return input.value; }

        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.content : '';
    }

    function setBusy(form, busy) {
        var buttons = form.querySelectorAll('button[type="submit"], button:not([type])');
        Array.prototype.forEach.call(buttons, function (btn) {
            if (busy) {
                if (!btn.dataset.ajaxLabel) { btn.dataset.ajaxLabel = btn.innerHTML; }
                btn.disabled = true;
                btn.classList.add('opacity-60', 'pointer-events-none');
            } else {
                btn.disabled = false;
                btn.classList.remove('opacity-60', 'pointer-events-none');
                if (btn.dataset.ajaxLabel) { btn.innerHTML = btn.dataset.ajaxLabel; }
            }
        });
    }

    function clearErrors(form) {
        Array.prototype.forEach.call(form.querySelectorAll('[data-error-for]'), function (el) {
            el.textContent = '';
            el.classList.add('hidden');
        });
        Array.prototype.forEach.call(form.querySelectorAll('.ajax-invalid'), function (el) {
            el.classList.remove('ajax-invalid');
        });
    }

    function showErrors(form, errors) {
        var first = null;
        Object.keys(errors || {}).forEach(function (field) {
            var msg = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            if (!first) { first = msg; }

            var slot = form.querySelector('[data-error-for="' + field + '"]');
            if (slot) { slot.textContent = msg; slot.classList.remove('hidden'); }

            var input = form.querySelector('[name="' + field + '"]');
            if (input) { input.classList.add('ajax-invalid'); }
        });
        return first;
    }

    function applySuccess(form, data) {
        var mode = form.dataset.ajaxSuccess;

        if (mode === 'reload') { window.location.reload(); return; }
        if (mode === 'redirect' && data.redirect) { window.location.href = data.redirect; return; }

        if (form.dataset.ajaxRemove) {
            var target = form.closest(form.dataset.ajaxRemove);
            if (target) { target.remove(); }
        }

        if (form.hasAttribute('data-ajax-reset')) { form.reset(); }
    }

    /* ----------------------------------------------------------------
     * Submit form AJAX
     * ---------------------------------------------------------------- */
    document.addEventListener('submit', async function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-ajax')) { return; }

        event.preventDefault();

        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) { return; }

        clearErrors(form);
        setBusy(form, true);

        try {
            var response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfFrom(form),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            var data = {};
            try { data = await response.json(); } catch (e) { data = {}; }

            if (response.status === 422) {
                var first = showErrors(form, data.errors);
                toast(data.message || first || 'Periksa kembali data yang diisi.', 'error');
                return;
            }

            if (!response.ok) {
                toast(data.message || 'Terjadi kesalahan. Silakan coba lagi.', 'error');
                return;
            }

            var failed = data.success === false || data.type === 'error' || data.type === 'warning';

            toast(form.dataset.ajaxMessage || data.message || 'Berhasil disimpan.', data.type === 'error' ? 'error' : (data.type || 'success'));

            if (!failed) {
                window.GiftifyUpdateCartBadge(data.cart_count);
                applySuccess(form, data);
            }

            form.dispatchEvent(new CustomEvent('ajax:success', {
                bubbles: true,
                detail: { form: form, data: data },
            }));
        } catch (error) {
            toast('Gagal terhubung ke server.', 'error');
        } finally {
            setBusy(form, false);
        }
    }, true);

    /* ----------------------------------------------------------------
     * Tombol/link aksi cepat: [data-ajax-action="/url"]
     * ---------------------------------------------------------------- */
    document.addEventListener('click', async function (event) {
        var trigger = event.target.closest('[data-ajax-action]');
        if (!trigger) { return; }

        event.preventDefault();

        if (trigger.dataset.confirm && !window.confirm(trigger.dataset.confirm)) { return; }

        var body = new FormData();
        body.append('_token', csrfFrom(document));
        body.append('_method', (trigger.dataset.method || 'POST').toUpperCase());

        try {
            var response = await fetch(trigger.dataset.ajaxAction, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: body,
            });

            var data = {};
            try { data = await response.json(); } catch (e) { data = {}; }

            if (!response.ok) {
                toast(data.message || 'Gagal.', 'error');
                return;
            }

            var failed = data.success === false || data.type === 'error' || data.type === 'warning';

            toast(trigger.dataset.ajaxMessage || data.message || 'Berhasil.', data.type || 'success');

            if (!failed) {
                window.GiftifyUpdateCartBadge(data.cart_count);

                if (trigger.dataset.ajaxSuccess === 'reload') { window.location.reload(); }
                if (trigger.dataset.ajaxRemove) {
                    var target = trigger.closest(trigger.dataset.ajaxRemove);
                    if (target) { target.remove(); }
                }
            }

            trigger.dispatchEvent(new CustomEvent('ajax:success', {
                bubbles: true,
                detail: { data: data },
            }));
        } catch (e) {
            toast('Gagal terhubung ke server.', 'error');
        }
    });
})();

/*
 * Giftify Bloom — Live search / filter tanpa reload.
 *
 * Form GET (mis. pencarian/filter) cukup diberi atribut `data-live-search`
 * dan `data-live-target` berisi selector elemen hasil. Contoh:
 *
 *   <form method="GET" action="..." data-live-search data-live-target="#tabel-orders">
 *
 *   <div id="tabel-orders"> ... daftar + paginasi ... </div>
 *
 * Cara kerja: input di-debounce, lalu respons HTML diambil dan bagian yang
 * cocok dengan `data-live-target` menggantikan isi elemen saat ini. Link
 * paginasi di dalam target juga di-intercept otomatis.
 */
(function () {
    'use strict';

    function allForms() {
        return document.querySelectorAll('form[data-live-search]');
    }

    function targetOf(form) {
        var selector = form.getAttribute('data-live-target');
        return selector ? document.querySelector(selector) : null;
    }

    function setLoading(target, on) {
        if (!target) { return; }
        target.style.transition = 'opacity .15s ease';
        target.style.opacity = on ? '0.5' : '';
        target.style.pointerEvents = on ? 'none' : '';
    }

    function buildUrl(form) {
        var params = new URLSearchParams(new FormData(form)).toString();
        if (!params) { return form.action; }
        return form.action + (form.action.indexOf('?') === -1 ? '?' : '&') + params;
    }

    async function load(form, url, push) {
        var selector = form.getAttribute('data-live-target');
        var target = selector ? document.querySelector(selector) : null;
        if (!target) { return; }

        setLoading(target, true);

        try {
            var response = await fetch(url, {
                headers: { 'Accept': 'text/html', 'X-Requested-With': 'XMLHttpRequest' },
            });
            var html = await response.text();
            var doc = new DOMParser().parseFromString(html, 'text/html');
            var fresh = doc.querySelector(selector);
            if (fresh) {
                target.innerHTML = fresh.innerHTML;
                // Inisialisasi ulang Alpine pada konten yang baru diganti.
                if (window.Alpine && typeof window.Alpine.initTree === 'function') {
                    window.Alpine.initTree(target);
                }
                target.dispatchEvent(new CustomEvent('live-search:updated', { bubbles: true }));
            }
            if (push) { window.history.replaceState(null, '', url); }
        } catch (e) {
            /* biarkan konten lama bila gagal terhubung */
        } finally {
            setLoading(target, false);
        }
    }

    function formOf(element) {
        return element && element.closest ? element.closest('form[data-live-search]') : null;
    }

    document.addEventListener('input', function (event) {
        var form = formOf(event.target);
        if (!form) { return; }
        if (['submit', 'button', 'reset', 'file'].indexOf(event.target.type) !== -1) { return; }

        clearTimeout(form._liveTimer);
        form._liveTimer = setTimeout(function () { load(form, buildUrl(form), true); }, 350);
    });

    document.addEventListener('change', function (event) {
        var form = formOf(event.target);
        if (!form) { return; }

        clearTimeout(form._liveTimer);
        form._liveTimer = setTimeout(function () { load(form, buildUrl(form), true); }, 0);
    });

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-live-search')) { return; }

        event.preventDefault();
        clearTimeout(form._liveTimer);
        load(form, buildUrl(form), true);
    }, true);

    document.addEventListener('click', function (event) {
        var link = event.target && event.target.closest ? event.target.closest('a[href]') : null;
        if (!link || link.target === '_blank') { return; }
        if (link.getAttribute('href').charAt(0) === '#') { return; }
        // Hanya intercept link paginasi (mengandung ?page=) di dalam area hasil.
        if (link.href.indexOf('page=') === -1) { return; }

        var forms = allForms();
        for (var i = 0; i < forms.length; i++) {
            var target = targetOf(forms[i]);
            if (target && target.contains(link)) {
                event.preventDefault();
                load(forms[i], link.href, true);
                return;
            }
        }
    });
})();
