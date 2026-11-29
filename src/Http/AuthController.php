<?php

require_once __DIR__ . '/../Application/Inscrire.php';
require_once __DIR__ . '/../Application/Connecter.php';
require_once __DIR__ . '/../Application/ModifierProfil.php';

class AuthController
{
    public function inscription(): void
    {
        $errors = [];
        $old = ['name' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $old = [
                'name'  => trim($_POST['name'] ?? ''),
                'email' => strtolower(trim($_POST['email'] ?? '')),
            ];

            $reponse = (new Inscrire(comptesStore()))->executer(
                $old['name'],
                $old['email'],
                $_POST['password'] ?? '',
                $_POST['password_confirm'] ?? ''
            );

            if ($reponse['reussi']) {
                $this->ouvrirSession($reponse['utilisateur']);
                redirect('disponibilite');
            }
            $errors[] = $reponse['message'];
        }

        view('auth/register', compact('errors', 'old'));
    }

    public function connexion(): void
    {
        $errors = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $email = strtolower(trim($_POST['email'] ?? ''));

            $reponse = (new Connecter(comptesStore()))->executer($email, $_POST['password'] ?? '');

            if ($reponse['reussi']) {
                $this->ouvrirSession($reponse['utilisateur']);
                redirect('disponibilite');
            }
            $errors[] = $reponse['message'];
        }

        view('auth/login', compact('errors', 'email'));
    }

    public function deconnexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $_SESSION = [];
            session_destroy();
        }
        redirect('connexion');
    }

    public function profil(): void
    {
        $courant = requireLogin();
        $user = comptesStore()->findById($courant['id']);
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $nom = trim($_POST['name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));

            $reponse = (new ModifierProfil(comptesStore()))->executer(
                (int) $courant['id'],
                $nom,
                $email,
                $_POST['current_password'] ?? '',
                $_POST['new_password'] ?? ''
            );

            if ($reponse['reussi']) {
                $_SESSION['user']['name'] = $reponse['utilisateur']['name'];
                $user = $reponse['utilisateur'];
                $success = true;
            } else {
                $errors[] = $reponse['message'];
                $user['name'] = $nom;
                $user['email'] = $email;
            }
        }

        view('auth/profile', compact('user', 'errors', 'success'));
    }

    private function ouvrirSession(array $utilisateur): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'   => (int) $utilisateur['id'],
            'name' => $utilisateur['name'],
            'role' => $utilisateur['role'],
        ];
    }
}