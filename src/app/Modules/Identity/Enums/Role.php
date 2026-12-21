<?php

namespace App\Modules\Identity\Enums;

enum Role: string
{
    case Learner = 'learner';
    case Editor = 'editor';
    case Admin = 'admin';
}
