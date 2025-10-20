@extends('layouts.app') {{-- 共通レイアウトを使用 --}}

@section('content')
<div class="container">
    <p><a href="/products/{{ $product->id }}" style="display: inline-block; margin-bottom: 20px;">&lt; 商品詳細に戻る</a></p>

    <h1>「{{ $product->name }}」を編集</h1>

    {{-- バリデーションエラー表示エリア（create.blade.phpと同じ） --}}
    @if ($errors->any())
        <div class="alert-danger" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        {{-- ★★ フォームの送信先とメソッドが異なります ★★ --}}
        <form action="/products/{{ $product->id }}" method="POST">
            @csrf {{-- CSRF対策（必須） --}}
            @method('PUT') {{-- HTMLフォームでPUTメソッドを送信するための記述 --}}

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="product_number" style="display: block; margin-bottom: 5px; font-weight: bold;">品番:</label>
                {{-- ★★ valueにコントローラーから渡された既存データを表示 ★★ --}}
                <input
                    type="text"
                    id="product_number"
                    name="product_number"
                    value="{{ old('product_number', $product->product_number) }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">商品名:</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="gender" style="display: block; margin-bottom: 5px; font-weight: bold;">性別:</label>
                <select
                    id="gender"
                    name="gender"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
                    <option value="Mens" {{ old('gender', $product->gender) == 'Mens' ? 'selected' : '' }}>Mens</option>
                    <option value="Womens" {{ old('gender', $product->gender) == 'Womens' ? 'selected' : '' }}>Womens</option>
                    <option value="Kids" {{ old('gender', $product->gender) == 'Kids' ? 'selected' : '' }}>Kids</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="color" style="display: block; margin-bottom: 5px; font-weight: bold;">カラー:</label>
                <input
                    type="text"
                    id="color"
                    name="color"
                    value="{{ old('color', $product->color) }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
            </div>

            <button type="submit" style="background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                更新する
            </button>
        </form>
    </div>
</div>
@endsection