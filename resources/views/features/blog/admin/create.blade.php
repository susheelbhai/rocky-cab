<x-layout.admin.app>
    <x-slot name="head">
        <title>Create Blog | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Create Blog" action="{{ route('admin.blog.store') }}" submitName="Create Blog">
        <x-form.element.input1 name="title" label="Title" type="text" div="2" />
        <x-form.element.input1 name="author" label="Author" type="text" div="2" />
        <x-form.element.input1 name="tags" label="Tags" type="text" div="2" />
        <x-form.element.input1 name="short_description" label="Short Description" type="textarea" div="1" />
        <x-form.element.input1 name="long_description1" label="Long Description" type="editor" div="1" />
        <x-form.element.input1 name="long_description2" label="Long Description 2" type="editor" div="1" />
        <x-form.element.input1 name="long_description3" label="Long Description 3" type="editor" div="1" />
        <x-form.element.input1 name="highlighted_text1" label="Highlighted Text 1" type="textarea" div="1" />
        <x-form.element.input1 name="highlighted_text2" label="Highlighted Text 2" type="textarea" div="1" />
        <x-form.element.input1 name="category" label="Category" type="text" div="2" />
        <x-form.element.input1 name="display_img" label="Image" type="image" div="2" />
        <x-form.element.input1 name="ad_img" label="Ad Image" type="image" div="2" />
        <x-form.element.input1 name="ad_url" label="Ad URL" type="url" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="0" div="2" />
        <x-form.element.input1 name="is_active" label="Active" type="switch" :value="1" />
    </x-form.type.standard>
</x-layout.admin.app>
