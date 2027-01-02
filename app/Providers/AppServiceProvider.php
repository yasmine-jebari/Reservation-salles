<?php

namespace App\Providers;

use App\Application\PlanningStore;
use App\Infrastructure\LaravelPlanningStore;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PlanningStore::class, LaravelPlanningStore::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::toMailUsing(function ($utilisateur, string $token) {
            $lien = url('/reinitialiser-mot-de-passe/'.$token.'?email='.urlencode($utilisateur->getEmailForPasswordReset()));

            return (new MailMessage)
                ->subject('Réinitialisation de votre mot de passe')
                ->greeting('Bonjour,')
                ->line('Vous recevez cet e-mail car une demande de réinitialisation de mot de passe a été faite pour votre compte.')
                ->action('Choisir un nouveau mot de passe', $lien)
                ->line('Ce lien expire dans 60 minutes.')
                ->line("Si vous n'êtes pas à l'origine de cette demande, ignorez simplement ce message.")
                ->salutation('Cordialement, Réservation de salles');
        });
    }
}