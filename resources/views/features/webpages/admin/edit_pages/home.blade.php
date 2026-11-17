<x-layout.admin.app>

    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Edit Home Page | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-form.type.standard title="Edit Home Page" action="{{ route('admin.pages.updateHomePage') }}">
            @method('patch')

            <x-form.element.input1 name="about_heading" label="About Heading" type="textarea"
                :value="$data['about_heading'] ?? ''" div="1" />
            <x-form.element.input1 name="about_description" label="About Description" type="editor"
                :value="$data['about_description'] ?? ''" div="1" />
            <x-form.element.input-img name="about_image" label="About Image" type="photo"
                :value="$data['about_image'] ?? ''" div="4" />
            <x-form.element.input1 name="why_us_heading" label="Why Us Heading" type="textarea"
                :value="$data['why_us_heading'] ?? ''" div="1" />
            <x-form.element.input1 name="why_us_description" label="Why Us Description" type="editor"
                :value="$data['why_us_description'] ?? ''" div="1" />
            <x-form.element.input-img name="why_us_image" label="Why Us Image" type="photo"
                :value="$data['why_us_image'] ?? ''" div="4" />
        </x-form.type.standard>

    </x-admin.page>

</x-layout.admin.app>
