<?php

namespace App\Services;

use App\Models\Group; // Обязательный импорт

class GroupService
{
    public function createGroup(array $data): Group
    {
        // Создаем запись через модель и возвращаем её
        return Group::create($data);
    }
}
