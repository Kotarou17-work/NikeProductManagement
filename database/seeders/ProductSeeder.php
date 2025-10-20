// database/seeders/DatabaseSeeder.php

public function run(): void
{
    // \App\Models\User::factory(10)->create(); // ← 先頭に // が付いているか確認

    // \App\Models\User::factory()->create([      // ← こちらの行も // でコメントアウト
    //     'name' => 'Test User',
    //     'email' => 'test@example.com',
    // ]);

    $this->call([
        ProductSeeder::class, // ← ここだけが有効な状態
    ]);
}
