<?php

namespace App\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Các cột có thể gán hàng loạt.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'dob',
        'avatar',
        'password',
        'verified_at',
        'remember_token',
        'two_fa_enable',
        'two_fa_secret',
        'account_type',
        'is_active',
    ];

    /**
     * Các cột sẽ bị ẩn khi trả về JSON.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_fa_secret', // bảo mật
    ];

    /**
     * Kiểu dữ liệu cho các cột.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'verified_at'   => 'datetime',
            'dob'           => 'date',
            'two_fa_enable' => 'boolean',
            'is_active'     => 'boolean',
            'password'      => 'hashed',
        ];
    }
}
