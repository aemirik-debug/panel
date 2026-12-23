@extends('themes.corporate_v2.layout')
@section('title', 'Ürünler')

@section('content')
    <x-site.page-header title="Ürünler" />
    <div class="site-shell pb-14">
        @if ($categories->isNotEmpty())
            <nav aria-label="Ürün kategorileri" class="mb-7 flex flex-wrap gap-2">
                <a href="/urunler" class="site-button {{ $activeCategorySlug ? 'site-button-outline' : 'site-button-primary' }}">Tümü</a>
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="site-button {{ $activeCategorySlug === $category->slug ? 'site-button-primary' : 'site-button-outline' }}">{{ $category->name }}</a>
                    @foreach ($category->children as $child)
                        <a href="{{ route('products.index', ['category' => $child->slug]) }}" class="site-button {{ $activeCategorySlug === $child->slug ? 'site-button-primary' : 'site-button-outline' }}">{{ $child->name }}</a>
                    @endforeach
                @endforeach
            </nav>
        @endif
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <x-site.card :title="$product->name" :image="$product->main_image" :description="$product->short_description" :href="route('products.show', $product->slug)">
                    @if ($product->price !== null)
                        <p class="mt-4 font-semibold">{{ number_format((float) $product->price, 2, ',', '.') }} TL</p>
                    @endif
                </x-site.card>
            @empty
                <p class="text-muted">Gösterilecek ürün bulunamadı.</p>
            @endforelse
        </div>
        <div class="mt-7">{{ $products->withQueryString()->links() }}</div>
    </div>
@endsection
