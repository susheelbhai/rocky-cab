<x-layout.admin.app>
    <x-slot name="head">
        <title>Create Pricing Plan | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Create Pricing Plan" action="{{ route('admin.pricing-plan.store') }}">
        <x-form.element.input1 name="pricing_sub_category_id" label="Sub-Category" type="select" :options="$subCategories" div="2" required="required" />
        <x-form.element.input1 name="title" label="Title" type="text" div="2" required="required" />
        <x-form.element.input1 name="description" label="Description" type="textarea" div="1" />
        <x-form.element.input1 name="old_price" label="Old Price (struck through)" type="number" div="2" />
        <x-form.element.input1 name="price" label="Price" type="number" div="2" required="required" />
        <x-form.element.input1 name="price_suffix" label="Price Suffix (e.g. / month)" type="text" div="2" />
        <x-form.element.input1 name="features" label="Features" type="tags" div="1" />
        <x-form.element.input1 name="is_popular" label="Most Popular" type="switch" :value="0" div="2" />
        <x-form.element.input1 name="button_text" label="Button Text" type="text" :value="'Get Started'" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="0" div="2" />
        <x-form.element.input1 name="is_active" label="Active" type="switch" :value="1" />
    </x-form.type.standard>
</x-layout.admin.app>
