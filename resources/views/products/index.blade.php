@extends('layouts.app')

@section('content')
<div class="container">
    <h1 style="margin-bottom: 20px;">商品一覧</h1>

    {{-- 【追記】新しい商品を追加するリンク（ボタン風） --}}
    <a href="/products/create"
       style="display: inline-block; background-color: #007bff; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; margin-bottom: 20px;">
        新しい商品を追加する
    </a>

    <div class="card">
        @forelse ($products as $product)
            <div class="product-item" style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                <p>
                    <a href="/products/{{ $product->id }}">
                        {{ $product->name }}
                    </a>
                </p>
                <p style="font-size: 0.9em; color: #666;">品番: {{ $product->product_number }}</p>
            </div>
        @empty
            <p>商品が登録されていません。</p>
        @endforelse
        </div>

        {{-- ページネーションリンク --}}
        <div style="margin-top: 20px;">
            {{ $products->links() }}
        </div>
</div>
@endsection