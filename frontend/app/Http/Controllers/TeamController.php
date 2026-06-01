<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teamMembers = [
            [
                'name' => 'John Doe',
                'position' => 'CEO & Founder',
                'image' => 'team1.jpg',
                'contact' => 'john@carrental.com'
            ],
            [
                'name' => 'Jane Smith',
                'position' => 'Operations Manager',
                'image' => 'team2.jpg',
                'contact' => 'jane@carrental.com'
            ],
            [
                'name' => 'Mike Johnson',
                'position' => 'Customer Service',
                'image' => 'team3.jpg',
                'contact' => 'mike@carrental.com'
            ],
            [
                'name' => 'Sarah Williams',
                'position' => 'Marketing Director',
                'image' => 'team4.jpg',
                'contact' => 'sarah@carrental.com'
            ],
        ];

        return view('team.index', compact('teamMembers'));
    }
}
