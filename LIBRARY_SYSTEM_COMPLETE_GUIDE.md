# Sistem Informasi Manajemen Perpustakaan - Laravel 11

## Daftar Isi
1. [Setup dan Instalasi](#setup-dan-instalasi)
2. [Struktur Database](#struktur-database)
3. [Models dan Relationships](#models-dan-relationships)
4. [Middleware](#middleware)
5. [Controllers](#controllers)
6. [Routes](#routes)
7. [Views dengan AdminLTE](#views)
8. [Seeders dan Factories](#seeders-dan-factories)
9. [API Endpoints](#api-endpoints)
10.[Testing](#testing)

---

## Setup dan Instalasi

### Prerequisites
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js & NPM

### Langkah Instalasi

```bash
# 1. Install Laravel 11
composer create-project laravel/laravel library-system

cd library-system

# 2. Install Laravel UI untuk Bootstrap/AdminLTE
composer require laravel/ui
php artisan ui bootstrap --auth

# 3. Install AdminLTE
npm install admin-lte@^3.2 --save
npm install

# 4. Setup database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_db
DB_USERNAME=root
DB_PASSWORD=

# 5. Generate APP_KEY
php artisan key:generate

# 6. Install dependencies tambahan
composer require simplesoftwareio/simple-qrcode
composer require barryvdh/laravel-dompdf

# 7. Run migrations dan seeders (setelah membuat semua file)
php artisan migrate:fresh --seed

# 8. Storage link untuk upload file
php artisan storage:link

# 9. Compile assets
npm run dev

# 10. Run server
php artisan serve
```

---

## Struktur Database

### ERD Diagram
```
users (admin/petugas/anggota)
  |
  ├── books (buku)
  |     └── book_categories
  |     └── book_shelves
  |
  ├── members (anggota perpustakaan)
  |
  ├── borrowings (peminjaman)
  |     └── users (anggota)
  |     └── books
  |
  ├── returns (pengembalian)
  |     └── borrowings
  |
  └── fines (denda)
        └── returns
```

### Migrations

#### 1. Update Users Migration

File: `database/migrations/0001_01_01_000000_create_users_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'librarian', 'member'])->default('member');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
```

#### 2. Categories Migration

File: `database/migrations/2024_01_01_000001_create_categories_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 10)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
```

#### 3. Shelves Migration

File: `database/migrations/2024_01_01_000002_create_shelves_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shelves', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 10)->unique();
            $table->string('location');
            $table->integer('capacity')->default(100);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shelves');
    }
};
```

#### 4. Books Migration

File: `database/migrations/2024_01_01_000003_create_books_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn', 13)->unique();
            $table->string('title');
            $table->string('author');
            $table->string('publisher');
            $table->year('year');
            $table->integer('pages')->nullable();
            $table->string('language')->default('Indonesia');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('barcode')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('shelf_id')->constrained()->onDelete('cascade');
            $table->integer('stock')->default(1);
            $table->integer('available')->default(1);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
```

#### 5. Members Migration

File: `database/migrations/2024_01_01_000004_create_members_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('member_code', 20)->unique();
            $table->string('student_id')->unique()->nullable();
            $table->date('join_date');
            $table->date('expired_date')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->integer('max_borrow')->default(3);
            $table->integer('current_borrow')->default(0);
            $table->decimal('total_fines', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
```

#### 6. Borrowings Migration

File: `database/migrations/2024_01_01_000005_create_borrowings_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('borrow_code', 20)->unique();
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->foreignId('librarian_id')->constrained('users')->onDelete('cascade');
            $table->date('borrow_date');
            $table->date('due_date');
            $table->date('return_date')->nullable();
            $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
```

#### 7. Returns Migration

File: `database/migrations/2024_01_01_000006_create_returns_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained()->onDelete('cascade');
            $table->foreignId('librarian_id')->constrained('users')->onDelete('cascade');
            $table->date('return_date');
            $table->integer('days_late')->default(0);
            $table->decimal('fine_amount', 10, 2)->default(0);
            $table->enum('book_condition', ['good', 'damaged', 'lost'])->default('good');
            $table->decimal('damage_fine', 10, 2)->default(0);
            $table->decimal('total_fine', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
```

#### 8. Fines Migration

File: `database/migrations/2024_01_01_000007_create_fines_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->foreignId('return_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['unpaid', 'paid', 'waived'])->default('unpaid');
            $table->date('paid_date')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
```

#### 9. Settings Migration

File: `database/migrations/2024_01_01_000008_create_settings_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string'); // string, integer, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
```

---

## Models dan Relationships

### 1. User Model

File: `app/Models/User.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'photo',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function borrowingsAsLibrarian()
    {
        return $this->hasMany(Borrowing::class, 'librarian_id');
    }

    public function returnsAsLibrarian()
    {
        return $this->hasMany(ReturnBook::class, 'librarian_id');
    }

    // Scopes
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeLibrarians($query)
    {
        return $query->where('role', 'librarian');
    }

    public function scopeMembers($query)
    {
        return $query->where('role', 'member');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessors
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isLibrarian()
    {
        return $this->role === 'librarian';
    }

    public function isMember()
    {
        return $this->role === 'member';
    }
}
```

### 2. Category Model

File: `app/Models/Category.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
    ];

    // Relationships
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Accessors
    public function getBooksCountAttribute()
    {
        return $this->books()->count();
    }
}
```

### 3. Shelf Model

File: `app/Models/Shelf.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'location',
        'capacity',
        'description',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    // Relationships
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Accessors
    public function getBooksCountAttribute()
    {
        return $this->books()->count();
    }

    public function getAvailableSpaceAttribute()
    {
        return $this->capacity - $this->books_count;
    }

    public function getIsFull()
    {
        return $this->available_space <= 0;
    }
}
```

### 4. Book Model

File: `app/Models/Book.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'year',
        'pages',
        'language',
        'description',
        'cover_image',
        'barcode',
        'category_id',
        'shelf_id',
        'stock',
        'available',
        'is_available',
    ];

    protected $casts = [
        'year' => 'integer',
        'pages' => 'integer',
        'stock' => 'integer',
        'available' => 'integer',
        'is_available' => 'boolean',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function shelf()
    {
        return $this->belongsTo(Shelf::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->where('status', 'borrowed');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('available', '>', 0);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
            ->orWhere('author', 'like', "%{$search}%")
            ->orWhere('isbn', 'like', "%{$search}%")
            ->orWhere('barcode', 'like', "%{$search}%");
    }

    // Accessors
    public function getCoverUrlAttribute()
    {
        return $this->cover_image
            ? asset('storage/covers/' . $this->cover_image)
            : asset('images/no-cover.png');
    }

    public function getBorrowedCountAttribute()
    {
        return $this->stock - $this->available;
    }

    // Methods
    public function decreaseStock()
    {
        $this->available--;
        if ($this->available <= 0) {
            $this->is_available = false;
        }
        $this->save();
    }

    public function increaseStock()
    {
        $this->available++;
        $this->is_available = true;
        $this->save();
    }
}
```

### 5. Member Model

File: `app/Models/Member.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_code',
        'student_id',
        'join_date',
        'expired_date',
        'status',
        'max_borrow',
        'current_borrow',
        'total_fines',
    ];

    protected $casts = [
        'join_date' => 'date',
        'expired_date' => 'date',
        'max_borrow' => 'integer',
        'current_borrow' => 'integer',
        'total_fines' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->where('status', 'borrowed');
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function unpaidFines()
    {
        return $this->hasMany(Fine::class)->where('status', 'unpaid');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('expired_date', '<', now());
    }

    // Accessors
    public function getIsExpiredAttribute()
    {
        return $this->expired_date && $this->expired_date->isPast();
    }

    public function getCanBorrowAttribute()
    {
        return $this->status === 'active'
            && !$this->is_expired
            && $this->current_borrow < $this->max_borrow
            && $this->unpaidFines()->sum('amount') == 0;
    }

    // Methods
    public function increaseBorrowCount()
    {
        $this->current_borrow++;
        $this->save();
    }

    public function decreaseBorrowCount()
    {
        $this->current_borrow--;
        $this->save();
    }
}
```

### 6. Borrowing Model

File: `app/Models/Borrowing.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrow_code',
        'member_id',
        'book_id',
        'librarian_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function librarian()
    {
        return $this->belongsTo(User::class, 'librarian_id');
    }

    public function return()
    {
        return $this->hasOne(ReturnBook::class);
    }

    // Scopes
    public function scopeBorrowed($query)
    {
        return $query->where('status', 'borrowed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'borrowed')
            ->where('due_date', '<', now());
    }

    // Accessors
    public function getDaysLateAttribute()
    {
        if ($this->status !== 'borrowed') {
            return 0;
        }

        $dueDate = $this->due_date;
        $today = now();

        return $dueDate->isPast() ? $today->diffInDays($dueDate) : 0;
    }

    public function getIsOverdueAttribute()
    {
        return $this->status === 'borrowed' && $this->due_date->isPast();
    }
}
```

### 7. ReturnBook Model

File: `app/Models/ReturnBook.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnBook extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'borrowing_id',
        'librarian_id',
        'return_date',
        'days_late',
        'fine_amount',
        'book_condition',
        'damage_fine',
        'total_fine',
        'notes',
    ];

    protected $casts = [
        'return_date' => 'date',
        'days_late' => 'integer',
        'fine_amount' => 'decimal:2',
        'damage_fine' => 'decimal:2',
        'total_fine' => 'decimal:2',
    ];

    // Relationships
    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function librarian()
    {
        return $this->belongsTo(User::class, 'librarian_id');
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    // Methods
    public function calculateFine($finePerDay = 1000)
    {
        $lateFine = $this->days_late * $finePerDay;
        $this->fine_amount = $lateFine;
        $this->total_fine = $lateFine + $this->damage_fine;
        $this->save();

        return $this->total_fine;
    }
}
```

### 8. Fine Model

File: `app/Models/Fine.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'return_id',
        'amount',
        'status',
        'paid_date',
        'reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_date' => 'date',
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function return()
    {
        return $this->belongsTo(ReturnBook::class);
    }

    // Scopes
    public function scopeUnpaid($query)
    {
        return $query->where('status', 'unpaid');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    // Methods
    public function markAsPaid()
    {
        $this->status = 'paid';
        $this->paid_date = now();
        $this->save();
    }

    public function waive()
    {
        $this->status = 'waived';
        $this->save();
    }
}
```

### 9. Setting Model

File: `app/Models/Setting.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];

    // Static Methods
    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        return static::castValue($setting->value, $setting->type);
    }

    public static function set($key, $value, $type = 'string', $description = null)
    {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'description' => $description,
            ]
        );
    }

    private static function castValue($value, $type)
    {
        return match($type) {
            'boolean' => (bool) $value,
            'integer' => (int) $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }
}
```

---

*Dokumentasi akan dilanjutkan dengan Middleware, Controllers, Routes, Views, Seeders, dan API endpoints di bagian selanjutnya.*

Apakah Anda ingin saya melanjutkan dengan bagian selanjutnya?
