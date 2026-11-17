<x-layout.admin.app>
    <x-slot name="head">
        <title> Create Gallery | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-form.type.standard title="Create Gallery" action="{{ route('admin.gallery.store') }}" method="POST" submitName="Save">
            <x-form.element.input1 name="title" label="Title" type="text" required="required" :value="old('title','')" div="1" />
            <x-form.element.input1 name="description" label="Description" type="textarea" :value="old('description','')" div="1" />
            <x-form.element.input1 name="images" label="Images" type="images" required="required" div="1" />
        </x-form.type.standard>
    </x-admin.page>
</x-layout.admin.app>
