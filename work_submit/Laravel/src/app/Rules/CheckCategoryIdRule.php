<?php

namespace App\Rules;

use App\Models\Category;
use Illuminate\Contracts\Validation\Rule;

class CheckCategoryIdRule implements Rule
{
  public function passes($attribute, $value)
    {
        // 存在するか
        return Category::where('id', $value)->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return '存在しないカテゴリです。';
    }
}
