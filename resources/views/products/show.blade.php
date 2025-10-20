@extends('layouts.app')

@section('content')
<div class="container">
    <p><a href="/">&lt; 商品一覧に戻る</a></p>

    <h1>{{ $product->name }}</h1>

    {{-- 【追記】この商品を編集するリンク（ボタン風） --}}
    <a href="/products/{{ $product->id }}/edit"
       style="display: inline-block; background-color: #007bff; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none; margin-bottom: 20px;">
        この商品を編集する
    </a>

    <div class="card" style="margin-bottom: 20px;">
        <p><strong>品番:</strong> {{ $product->product_number }}</p>
        <p><strong>カラー:</strong> {{ $product->color }}</p>
        <p><strong>性別:</strong> {{ $product->gender }}</p>
    </div>

    <div class="card">
        <p><strong>品番:</strong> {{ $product->product_number }}</p>
        <p><strong>カラー:</strong> {{ $product->color }}</p>
        <p><strong>性別:</strong> {{ $product->gender }}</p>
    </div>

    <div class="card">
        <h2>在庫情報</h2>
        <table border="1" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f3f4f6;">
                    <th style="padding: 8px; border: 1px solid #ccc;">サイズ</th>
                    <th style="padding: 8px; border: 1px solid #ccc;">場所</th>
                    <th style="padding: 8px; border: 1px solid #ccc;">在庫数 (表/裏)</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($product->stocks as $stock)
                    <tr>
                        <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->size }}</td>
                        <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->location }}</td>
                        <td style="padding: 8px; border: 1px solid #ccc;">{{ $stock->front_stock }} / {{ $stock->back_stock }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="padding: 8px; border: 1px solid #ccc;">在庫情報がありません。</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection