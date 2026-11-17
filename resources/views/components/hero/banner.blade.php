@props(['bannerImage' => null, 'label' => 'Our Blog', 'title' => 'Insights & Stories'])

<section class="relative h-[50vh] min-h-[300px] overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center" @if($bannerImage) style="background-image: url('{{ $bannerImage }}')" @endif></div>
    <div class="absolute inset-0 bg-linear-to-b from-black/60 via-black/40 to-background"></div>
    <div class="relative z-10 flex h-full items-end px-6 pb-12">
        <x-container>
            <span class="text-xs font-bold uppercase tracking-widest text-primary">{{ $label }}</span>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-white md:text-6xl">{{ $title }}</h1>
        </x-container>
    </div>
</section>
