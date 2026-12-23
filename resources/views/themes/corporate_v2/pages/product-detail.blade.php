@extends('themes.corporate_v2.layout')
@section('title', $product->meta_title ?: $product->name)
@section('meta_description', (string) ($product->meta_description ?: ($product->short_description ?: $product->description)))

@section('content')
    <x-site.page-header :title="$product->name" :description="$product->short_description" back="/urunler" backLabel="Ürünler" />
    <div class="site-shell grid gap-8 pb-14 md:grid-cols-2">
        @if ($product->main_image || filled($product->gallery_images))
            <div>
                @if ($product->main_image)
                    <div class="site-card aspect-square"><x-site.image :path="$product->main_image" :alt="$product->name" :priority="true" /></div>
                @endif
                <div class="mt-4 grid grid-cols-3 gap-3">
                    @foreach ($product->gallery_images ?? [] as $image)
                        <a href="{{ Storage::disk('public')->url($image) }}" class="site-card block aspect-square" aria-label="{{ $product->name }} görsel {{ $loop->iteration }}, tam boyut">
                            <x-site.image :path="$image" :alt="$product->name" />
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="grid min-w-0 content-start gap-4">
            @if ($product->price !== null)
                <p class="text-2xl font-semibold">{{ number_format((float) $product->price, 2, ',', '.') }} TL
                    @if($product->old_price !== null)<del class="ml-2 text-base font-normal text-muted">{{ number_format((float) $product->old_price, 2, ',', '.') }} TL</del>@endif
                </p>
            @endif
            <dl class="grid gap-2 text-sm">
                @if ($product->sku)<div><dt class="inline font-semibold">Stok kodu</dt> <dd class="inline">{{ $product->sku }}</dd></div>@endif
                <div><dt class="inline font-semibold">Stok</dt> <dd class="inline">{{ (int) $product->stock }}</dd></div>
                @if ($product->categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        <dt class="font-semibold">Kategoriler</dt>
                        @foreach ($product->categories as $category)
                            <dd><a href="{{ route('products.index', ['category' => $category->slug]) }}" class="site-link">{{ $category->name }}</a></dd>
                        @endforeach
                    </div>
                @endif
            </dl>
            @if ($product->description)
                <div class="site-prose">{!! \Illuminate\Support\Str::sanitizeHtml((string) $product->description) !!}</div>
            @endif
        </div>
    </div>
    @if ($reviews->isNotEmpty())
        <x-site.section title="Ürün yorumları" :description="number_format((float) $averageRating, 1, ',', '.').' / 5 ortalama puan'">
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($reviews as $review)
                    <x-site.card :title="$review->name" :label="$review->rating.' / 5'" :description="$review->comment" />
                @endforeach
            </div>
        </x-site.section>
    @endif
    @if ($relatedProducts->isNotEmpty())
        <x-site.section title="Diğer ürünler">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $related)
                    <x-site.card :title="$related->name" :image="$related->main_image" :href="route('products.show', $related->slug)" />
                @endforeach
            </div>
        </x-site.section>
    @endif
@endsection
