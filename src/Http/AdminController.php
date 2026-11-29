<?php

class AdminController
{
    public function utilisateurs(): void
    {
        requireAdmin();
        $users = comptesStore()->listAll();
        view('admin/users', compact('users'));
    }
}