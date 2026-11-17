<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit Pricing Plan | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Edit Pricing Plan" action="{{ route('admin.pricing-plan.update', $data['id']) }}">
        @method('patch')
        <x-form.element.input1 name="pricing_sub_category_id" label="Sub-Category" type="select" :options="$subCategories" :value="$data['pricing_sub_category_id']" div="2" required="required" />
        <x-form.element.input1 name="title" label="Title" type="text" :value="$data['title']" div="2" required="required" />
        <x-form.element.input1 name="description" label="Description" type="textarea" :value="$data['description'] ?? ''" div="1" />
        <x-form.element.input1 name="old_price" label="Old Price (struck through)" type="number" :value="$data['old_price'] ?? ''" div="2" />
        <x-form.element.input1 name="price" label="Price" type="number" :value="$data['price']" div="2" required="required" />
        <x-form.element.input1 name="price_suffix" label="Price Suffix (e.g. / month)" type="text" :value="$data['price_suffix'] ?? ''" div="2" />
        <x-form.element.input1 name="features" label="Features" type="tags" :value="$data['features'] ?? []" div="1" />
        <x-form.element.input1 name="is_popular" label="Most Popular" type="switch" :value="$data['is_popular'] ?? 0" div="2" />
        <x-form.element.input1 name="button_text" label="Button Text" type="text" :value="$data['button_text'] ?? 'Get Started'" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="$data['sort_order'] ?? 0" div="2" />
        <x-form.element.input1 name="is_active" label="Active" type="switch" :value="$data['is_active'] ?? 1" />
    </x-form.type.standard>
</x-layout.admin.app>
