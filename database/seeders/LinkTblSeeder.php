<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LinkTbl;

class LinkTblSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Dashboard menu item
        $dashboard = LinkTbl::create([
            'menu_name' => 'Dashboard',
            'path' => 'dashboard',
            'is_parent' => false,
            'icon' => 'bx bx-home-smile',
            'order' => 1,
            'display' => true,
            'parent_id' => null,
        ]);

        // User Management parent menu
        $userManagement = LinkTbl::create([
            'menu_name' => 'User Management',
            'path' => null,
            'is_parent' => true,
            'icon' => 'bx bx-user',
            'order' => 2,
            'display' => true,
            'parent_id' => null,
        ]);

        // User Management sub-menus
        LinkTbl::create([
            'menu_name' => 'All Users',
            'path' => 'users',
            'is_parent' => false,
            'icon' => null,
            'order' => 1,
            'display' => true,
            'parent_id' => $userManagement->id,
        ]);

        LinkTbl::create([
            'menu_name' => 'Add User',
            'path' => 'users/create',
            'is_parent' => false,
            'icon' => null,
            'order' => 2,
            'display' => true,
            'parent_id' => $userManagement->id,
        ]);

        // Profile Management parent menu
        $profileManagement = LinkTbl::create([
            'menu_name' => 'Profile Management',
            'path' => null,
            'is_parent' => true,
            'icon' => 'bx bx-id-card',
            'order' => 3,
            'display' => true,
            'parent_id' => null,
        ]);

        // Profile Management sub-menus
        LinkTbl::create([
            'menu_name' => 'All Profiles',
            'path' => 'profiles',
            'is_parent' => false,
            'icon' => null,
            'order' => 1,
            'display' => true,
            'parent_id' => $profileManagement->id,
        ]);

        LinkTbl::create([
            'menu_name' => 'Profile Approvals',
            'path' => 'profiles/approvals',
            'is_parent' => false,
            'icon' => null,
            'order' => 2,
            'display' => true,
            'parent_id' => $profileManagement->id,
        ]);

        // Matches parent menu
        $matches = LinkTbl::create([
            'menu_name' => 'Matches',
            'path' => null,
            'is_parent' => true,
            'icon' => 'bx bx-heart',
            'order' => 4,
            'display' => true,
            'parent_id' => null,
        ]);

        // Matches sub-menus
        LinkTbl::create([
            'menu_name' => 'View Matches',
            'path' => 'matches',
            'is_parent' => false,
            'icon' => null,
            'order' => 1,
            'display' => true,
            'parent_id' => $matches->id,
        ]);

        LinkTbl::create([
            'menu_name' => 'Match History',
            'path' => 'matches/history',
            'is_parent' => false,
            'icon' => null,
            'order' => 2,
            'display' => true,
            'parent_id' => $matches->id,
        ]);

        // Settings menu item
        LinkTbl::create([
            'menu_name' => 'Settings',
            'path' => 'settings',
            'is_parent' => false,
            'icon' => 'bx bx-cog',
            'order' => 5,
            'display' => true,
            'parent_id' => null,
        ]);
    }
}
