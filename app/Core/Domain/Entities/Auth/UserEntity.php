<?php

namespace App\Core\Domain\Entities\Auth;

class UserEntity
{
    public ?int $id;
    public string $name;
    public string $email;
    public ?string $phone;
    public ?string $dob;
    public ?string $avatar;
    public string $password;
    public ?string $verified_at;
    public ?string $remember_token;
    public bool $two_fa_enable;
    public ?string $two_fa_secret;
    public string $account_type;
    public bool $is_active;

    public function __construct(
        ?int $id,
        string $name,
        string $email,
        ?string $phone = null,
        ?string $dob = null,
        ?string $avatar = null,
        string $password,
        ?string $verified_at = null,
        ?string $remember_token = null,
        bool $two_fa_enable = false,
        ?string $two_fa_secret = null,
        string $account_type,
        bool $is_active = true,
    )
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->account_type = $account_type;
        $this->phone = $phone;
        $this->dob = $dob;
        $this->avatar = $avatar;
        $this->verified_at = $verified_at;
        $this->remember_token = $remember_token;
        $this->two_fa_enable = $two_fa_enable;
        $this->two_fa_secret = $two_fa_secret;
        $this->is_active = $is_active;
    }
}
