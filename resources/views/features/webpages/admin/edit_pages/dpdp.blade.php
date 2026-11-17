<x-layout.admin.app>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title> Edit DPDP Consent | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-form.type.standard title="DPDP Consent" action="{{ route('admin.pages.updateDpdpPage') }}">
            @method('patch')
            <x-form.element.input1 name="is_active" label="Active" type="switch" :value="old('is_active', $data['is_active'] ?? 1)" />
            <x-form.element.input1 name="title" label="Title" type="text" :value="$data['title'] ?? ''" div="1" />
            <x-form.element.input1 name="description" label="Notice" type="textarea" :value="$data['description'] ?? ''" div="1" />
            <x-form.element.input1 name="data_fiduciary_name" label="Data fiduciary name" type="text" :value="$data['data_fiduciary_name'] ?? ''" />
            <x-form.element.input1 name="grievance_email" label="Grievance email" type="email" :value="$data['grievance_email'] ?? ''" />
            <x-form.element.input1 name="accept_label" label="Accept label" type="text" :value="$data['accept_label'] ?? ''" />
            <x-form.element.input1 name="reject_label" label="Reject optional label" type="text" :value="$data['reject_label'] ?? ''" />
            <x-form.element.input1 name="manage_label" label="Manage label" type="text" :value="$data['manage_label'] ?? ''" />
            <x-form.element.input1 name="save_label" label="Save label" type="text" :value="$data['save_label'] ?? ''" />
            <x-form.element.input1 name="privacy_url" label="Privacy policy URL" type="text" :value="$data['privacy_url'] ?? ''" />
            <x-form.element.input1 name="cookie_expiry_days" label="Cookie expiry (days)" type="number" :value="$data['cookie_expiry_days'] ?? 365" />

            <div class="col-span-12" x-data="purposesRepeater(@js($data['purposes'] ?? []))">
                <label class="text-sm font-medium text-foreground">Consent purposes</label>
                <div class="mt-2 space-y-3">
                    <template x-for="(item, index) in purposes" :key="index">
                        <div class="space-y-3 rounded-div border border-border bg-card p-4">
                            <div class="flex flex-col gap-3 md:flex-row">
                                <input type="text" x-model="item.key" :name="'purposes['+index+'][key]'" placeholder="Key (e.g. analytics)" class="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary">
                                <input type="text" x-model="item.title" :name="'purposes['+index+'][title]'" placeholder="Title" class="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary">
                                <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-foreground">
                                    <input type="hidden" :name="'purposes['+index+'][required]'" :value="item.required ? 1 : 0">
                                    <input type="checkbox" x-model="item.required" class="h-4 w-4 cursor-pointer accent-primary">
                                    Required
                                </label>
                                <button type="button" @click="purposes.splice(index, 1)" class="cursor-pointer rounded-button bg-destructive/10 p-2 text-destructive transition hover:bg-destructive/20">
                                    <i class="fas fa-trash h-4 w-4"></i>
                                </button>
                            </div>
                            <textarea x-model="item.description" :name="'purposes['+index+'][description]'" rows="2" placeholder="Description shown to visitors" class="w-full rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary"></textarea>
                        </div>
                    </template>
                </div>
                <button type="button" @click="purposes.push({key: '', title: '', description: '', required: false})" class="mt-3 inline-flex cursor-pointer items-center gap-2 rounded-button border border-dashed border-primary/50 px-4 py-2 text-sm font-medium text-primary transition hover:border-primary hover:bg-primary/5">
                    <i class="fas fa-plus"></i> Add purpose
                </button>
            </div>

            <script>
                function purposesRepeater(initial) {
                    return { purposes: initial && initial.length ? initial : [] };
                }
            </script>
        </x-form.type.standard>
    </x-admin.page>
</x-layout.admin.app>
