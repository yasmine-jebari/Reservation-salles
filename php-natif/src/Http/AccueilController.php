<?php

class AccueilController
{
    public function index(): void
    {
        $u = requireLogin();

        view('accueil', ['u' => $u]);
    }
}