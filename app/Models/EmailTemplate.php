<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    protected $fillable = ['key', 'name', 'subject', 'body', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function render(array $data = []): array
    {
        $replace = fn (string $text) => preg_replace_callback('/\{\{\s*(\w+)\s*\}\}/', fn ($m) => $data[$m[1]] ?? '', $text);

        return [
            'subject' => $replace($this->subject),
            'body' => $replace($this->body),
        ];
    }
}
