<x-layout.admin.app>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Other Form | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-form.type.standard title="Other Form" :action="route('admin.forms.simple.store')" submitName="Save">
            @method('patch')
            <x-form.element.input1 name="qr" label="QR" type="qr" div="1" />
            <x-form.element.input1 name="qr_serial" label="QR Serial" type="qrSerial" div="1" />
            <x-form.element.input1 name="star" label="Star" type="star" :value="old('star', 0)" div="1" />
            <x-form.element.input1 name="color" label="Color" type="color" :value="old('color', '#2563eb')" div="1" />
        </x-form.type.standard>
    </x-admin.page>
</x-layout.admin.app>
