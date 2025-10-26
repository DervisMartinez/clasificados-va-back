<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Team extends Controller
{
    public function Team()
    {
        $team = [
            'project_manager' => [
                'name' => 'Dervis Martinez',
                'github' => 'https://github.com/DervisMartinez',
            ],
            'frontend_developer' => [
                'name' => 'Zain Rondon',
                'github' => 'https://github.com/ZajRj',
            ],
            'backend_developer' => [
                'name' => 'Edwin Machado',
                'github' => 'https://github.com/Edfermachado',
            ],
        ];

        return response()->json($team, 200, [], JSON_PRETTY_PRINT);
    }
}
