<script>
    function dpdpConsentBanner(consent) {
        const cookieName = 'dpdp_consent';
        const hasCookie = document.cookie.split('; ').some((part) => part.startsWith(cookieName + '='));
        const selected = {};
        (consent.purposes || []).forEach((purpose) => {
            selected[purpose.key] = true;
        });

        return {
            consent,
            visible: !hasCookie,
            managing: false,
            saving: false,
            selected,
            toggle(key, required) {
                if (required) {
                    return;
                }
                this.selected = { ...this.selected, [key]: !this.selected[key] };
            },
            acceptAll() {
                (this.consent.purposes || []).forEach((purpose) => {
                    this.selected[purpose.key] = true;
                });
                this.submit();
            },
            rejectOptional() {
                (this.consent.purposes || []).forEach((purpose) => {
                    this.selected[purpose.key] = Boolean(purpose.required);
                });
                this.submit();
            },
            save() {
                (this.consent.purposes || []).forEach((purpose) => {
                    if (purpose.required) {
                        this.selected[purpose.key] = true;
                    }
                });
                this.submit();
            },
            submit() {
                this.saving = true;
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const body = new FormData();
                Object.entries(this.selected).forEach(([key, value]) => {
                    body.append('purposes[' + key + ']', value ? '1' : '0');
                });
                fetch(this.consent.store_url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token || '',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    body,
                }).then((response) => {
                    if (response.ok) {
                        this.visible = false;
                    }
                    this.saving = false;
                }).catch(() => {
                    this.saving = false;
                });
            },
        };
    }
</script>
