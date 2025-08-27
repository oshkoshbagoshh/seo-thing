// public/js/app.js

(function ($) {
    let CSRF = null;

    function api(url, options = {}) {
        const opts = Object.assign({
            method: 'GET',
            headers: {}
        }, options);

        opts.headers['Accept'] = 'application/json';
        if (CSRF) {
            opts.headers['X-CSRF-Token'] = CSRF;
        }
        if (opts.json) {
            opts.method = opts.method || 'POST';
            opts.headers['Content-Type'] = 'application/json';
            opts.data = JSON.stringify(opts.json);
            delete opts.json;
        }

        return $.ajax(url, opts).catch((xhr) => {
            let msg = 'Request failed';
            try {
                const res = JSON.parse(xhr.responseText);
                msg = res.error || msg;
            } catch (_) {}
            return $.Deferred().reject({ status: xhr.status, message: msg }).promise();
        });
    }

    function seedCsrf() {
        return api('/api/csrf').then((res) => {
            CSRF = res.csrfToken;
            return CSRF;
        });
    }

    function initHandlers() {
        $('#login-form').on('submit', function (e) {
            e.preventDefault();
            const email = $(this).find('input[name="email"]').val();
            const password = $(this).find('input[name="password"]').val();
            api('/api/login', { method: 'POST', json: { email, password } })
                .then((res) => $('#auth-output').text(JSON.stringify(res, null, 2)))
                .fail((err) => $('#auth-output').text(err.message));
        });

        $('#register-form').on('submit', function (e) {
            e.preventDefault();
            const email = $(this).find('input[name="email"]').val();
            const password = $(this).find('input[name="password"]').val();
            api('/api/register', { method: 'POST', json: { email, password } })
                .then((res) => $('#auth-output').text(JSON.stringify(res, null, 2)))
                .fail((err) => $('#auth-output').text(err.message));
        });

        $('#btn-whoami').on('click', function () {
            api('/api/user').then((res) => {
                $('#auth-output').text(JSON.stringify(res, null, 2));
            }).fail((err) => {
                $('#auth-output').text(err.message);
            });
        });

        $('#audit-form').on('submit', function (e) {
            e.preventDefault();
            const url = $(this).find('input[name="url"]').val();
            api('/api/audits/run', { method: 'POST', json: { url } })
                .then((res) => $('#audit-result').text(JSON.stringify(res, null, 2)))
                .fail((err) => $('#audit-result').text(err.message));
        });

        $('#btn-load-websites').on('click', function () {
            api('/api/websites').then((res) => {
                const $ul = $('#websites-list').empty();
                (res.data || []).forEach((w) => {
                    const $li = $('<li/>').text(w.url + ' ').attr('data-id', w.id);
                    const $del = $('<button/>').text('Delete').on('click', () => {
                        api('/api/websites?id=' + encodeURIComponent(w.id), { method: 'DELETE' })
                            .then(() => $li.remove())
                            .fail((err) => alert(err.message));
                    });
                    $li.append($del);
                    $ul.append($li);
                });
            }).fail((err) => alert(err.message));
        });
    }

    $(function () {
        seedCsrf().always(initHandlers);
    });

})(jQuery);