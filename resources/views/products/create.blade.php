@extends('layouts.app') {{-- 共通レイアウトを使用 --}}

@section('content')
<div class="container">
    <p><a href="/" style="display: inline-block; margin-bottom: 20px;">&lt; 商品一覧に戻る</a></p>

    <h1>新しい商品を追加</h1>

    {{-- バリデーションエラー表示エリア --}}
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
        <form action="/products" method="POST">
            @csrf {{-- フォーム送信時のセキュリティ対策（必須） --}}

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="product_number" style="display: block; margin-bottom: 5px; font-weight: bold;">品番:</label>
                <input
                    type="text"
                    id="product_number"
                    name="product_number"
                    value="{{ old('product_number') }}" {{-- 入力エラー時に古い値を保持 --}}
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
                @error('product_number') {{-- product_numberのエラーメッセージがあれば表示 --}}
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">商品名:</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
                @error('name')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="gender" style="display: block; margin-bottom: 5px; font-weight: bold;">性別:</label>
                <select
                    id="gender"
                    name="gender"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
                    <option value="">選択してください</option>
                    <option value="Mens" {{ old('gender') == 'Mens' ? 'selected' : '' }}>Mens</option>
                    <option value="Womens" {{ old('gender') == 'Womens' ? 'selected' : '' }}>Womens</option>
                    <option value="Kids" {{ old('gender') == 'Kids' ? 'selected' : '' }}>Kids</option>
                </select>
                @error('gender')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="color" style="display: block; margin-bottom: 5px; font-weight: bold;">カラー:</label>
                <input
                    type="text"
                    id="color"
                    name="color"
                    value="{{ old('color') }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
                @error('color')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            
            {{-- 画像URLは一旦必須ではないので、nullableな入力欄として用意 --}}
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="image_url" style="display: block; margin-bottom: 5px; font-weight: bold;">画像URL (任意):</label>
                <input
                    type="url" {{-- urlタイプにすることでブラウザがURL形式か簡易チェック --}}
                    id="image_url"
                    name="image_url"
                    value="{{ old('image_url') }}"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                >
                @error('image_url')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" style="background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
                登録する
            </button>
        </form>
    </div>
</div>
@endsection