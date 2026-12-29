<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $table = 'policies';

    protected $fillable = ['slug', 'title_vn', 'title_en', 'content_vn', 'content_en', 'id_priority', 'is_published'];

    protected $casts = ['is_published' => 'boolean'];

    /** Tiêu đề / nội dung theo ngôn ngữ đang chọn, thiếu bản tiếng Anh thì dùng tiếng Việt. */
    public function translated($field)
    {
        if (app()->getLocale() === 'en' && trim(strip_tags($this->{$field . '_en'})) !== '') {
            return $this->{$field . '_en'};
        }

        return $this->{$field . '_vn'};
    }
}
