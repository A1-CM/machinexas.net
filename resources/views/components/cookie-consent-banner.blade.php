<div id="cookie-consent" class="fixed inset-x-4 bottom-4 z-50 mx-auto hidden max-w-3xl rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-5 shadow-xl" role="dialog" aria-labelledby="cookie-consent-title" aria-describedby="cookie-consent-description" aria-modal="false">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="max-w-xl">
            <h2 id="cookie-consent-title" class="font-title text-title-md text-light-on-surface">Cookie choices</h2>
            <p id="cookie-consent-description" class="mt-2 font-body text-body-sm text-light-on-surface-variant">Essential session and security cookies keep sign-in and forms working. We do not currently use optional analytics or advertising cookies. Your choice is saved in this browser.</p>
            <a href="{{ route('privacy') }}" class="mt-2 inline-block font-label text-label-sm text-light-primary hover:underline">Read the Privacy Notice</a>
        </div>
        <div class="flex shrink-0 flex-wrap gap-2">
            <button type="button" data-cookie-choice="necessary" class="rounded border border-light-outline-variant px-3 py-2 font-label text-label-sm text-light-on-surface hover:bg-light-surface-container-low">Necessary only</button>
            <button type="button" data-cookie-choice="all" class="rounded bg-light-primary px-3 py-2 font-label text-label-sm text-light-on-primary hover:bg-light-primary-container">Allow all</button>
        </div>
    </div>
</div>
<button type="button" data-cookie-settings class="fixed bottom-3 right-3 z-40 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-3 py-2 font-label text-label-sm text-light-primary shadow hover:bg-light-surface-container-low" aria-label="Open cookie settings">Cookie settings</button>
<script>
    (function () {
        var storageKey = 'machinexas-cookie-choice-v1';
        var banner = document.getElementById('cookie-consent');
        var settingsButtons = document.querySelectorAll('[data-cookie-settings]');
        if (!banner) return;

        function readChoice() {
            try { return window.localStorage.getItem(storageKey); } catch (error) { return null; }
        }

        function showBanner() {
            banner.classList.remove('hidden');
            var firstButton = banner.querySelector('[data-cookie-choice]');
            if (firstButton) firstButton.focus();
        }

        if (!readChoice()) showBanner();

        settingsButtons.forEach(function (button) {
            button.addEventListener('click', showBanner);
        });

        banner.querySelectorAll('[data-cookie-choice]').forEach(function (button) {
            button.addEventListener('click', function () {
                try { window.localStorage.setItem(storageKey, button.dataset.cookieChoice); } catch (error) { /* The preference remains temporary if storage is unavailable. */ }
                banner.classList.add('hidden');
            });
        });
    }());
</script>
