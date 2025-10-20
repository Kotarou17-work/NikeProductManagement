<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * 商品一覧ページを表示するメソッド
     */
    public function index()
    {
        // ... indexメソッドの中身 ...
    }

    /**
     * 商品詳細ページを表示するメソッド
     */
    public function show(Product $product)
    {
        // ... showメソッドの中身 ...
    }

    // ↓↓↓↓↓↓ ここに追記します ↓↓↓↓↓↓

    /**
     * 商品登録フォームを表示するためのメソッド
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * フォームから送信されたデータをデータベースに保存するためのメソッド
     */
    public function store(Request $request)
    {
        // ... storeメソッドの中身 ...
        // 手順1: 入力値のバリデーション（検証）
    $validated = $request->validate([
        'product_number' => 'required|unique:products|max:255',
        'name'           => 'required|max:255',
        'gender'         => 'required',
        'color'          => 'required',
    ]);
    }

        /**
     * 商品編集フォームを表示するためのメソッド
     */
    public function edit(Product $product)
    {
        // 1. 'products.edit' というビューファイルを探す
        // 2. その際、URLから特定された$productのデータをビューに渡す
        return view('products.edit', ['product' => $product]);
    }

    /**
     * フォームから送信されたデータで商品を更新するためのメソッド
     */
    public function update(Request $request, Product $product)
    {
        // 1. バリデーション（検証）を行う
        $validated = $request->validate([
            // uniqueルールでは、自分自身の品番は重複チェックから除外する
            'product_number' => 'required|max:255|unique:products,product_number,' . $product->id,
            'name'           => 'required|max:255',
            'gender'         => 'required',
            'color'          => 'required',
        ]);

        // 2. バリデーション済みのデータでモデルのプロパティを更新
        $product->fill($validated);
        
        // 3. データベースに変更を保存
        $product->save();

        // 4. 更新後、その商品の詳細ページにリダイレクトする
        return redirect('/products/' . $product->id);
    }

    // 手順2: 新しいProductモデルのインスタンスを作成
    $product = new Product();
    
    // 手順3: バリデーション済みのデータでモデルのプロパティを設定
    $product->fill($validated);
    
    // 手順4: データベースに保存
    $product->save();

    // 手順5: 保存後、商品一覧ページにリダイレクトする
    return redirect('/');
    }