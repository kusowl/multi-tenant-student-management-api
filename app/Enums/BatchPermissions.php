<?php

namespace App\Enums;

use App\Enums\traits\ToArray;

enum BatchPermissions: string
{
    use ToArray;
    case CreateBatch = 'create batch';
    case EditBatch = 'edit batch';
    case DeleteBatch = 'delete batch';
    case AddStudents = 'add students';
    case DeleteStudents = 'delete students';
    case ViewStudents = 'view students';
    case EditStudents = 'edit students';
    case AddTeachers = 'add teachers';
    case DeleteTeachers = 'delete teachers';
    case ViewTeachers = 'view teachers';
    case EditTeachers = 'edit teachers';
}
