<?php
return [
    // Réservations et disponibilité (Personne B)
    'disponibilite'       => ['DisponibiliteController', 'index'],
    'reservations'        => ['ReservationController', 'store'],
    'mes-reservations'    => ['ReservationController', 'index'],
    'annuler-reservation' => ['ReservationController', 'annuler'],

    // Administration : planning (Personne B)
    'admin/maintenance'   => ['MaintenanceController', 'index'],
    'admin/maintenances'  => ['MaintenanceController', 'liste'],
    'admin/calendrier'    => ['CalendrierController', 'index'],
    'admin/statistiques'  => ['StatistiquesController', 'index'],
    'admin/reservations'  => ['AdminReservationController', 'liste'],
    'admin-equipement-ajouter' => ['SalleController', 'ajouterEquipement'],
    
    // Page d'accueil après connexion
    'accueil'             => ['AccueilController', 'index'],

    // Catalogue des salles (Personne A)
    'salles'               => ['SalleController', 'catalogue'],

    // Comptes (Personne A)
    'inscription'          => ['AuthController', 'inscription'],
    'connexion'            => ['AuthController', 'connexion'],
    'deconnexion'          => ['AuthController', 'deconnexion'],
    'profil'               => ['AuthController', 'profil'],

    // Administration : utilisateurs et salles (Personne A)
    'admin-utilisateurs'   => ['AdminController', 'utilisateurs'],
    'admin-salles'         => ['SalleController', 'gerer'],
    'admin-salle-nouvelle' => ['SalleController', 'nouvelle'],
    'admin-salle-modifier' => ['SalleController', 'modifier'],
    'admin-salle-desactiver' => ['SalleController', 'desactiver'],
    'admin-salle-reactiver'  => ['SalleController', 'reactiver'],
        'admin/abus'          => ['AbusController', 'index'],
];