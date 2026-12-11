<?php

namespace App\Support;

use App\Http\Controllers\Collabs\DashboardController as CollabsDashboardController;
use App\Http\Controllers\Courses\DashboardController as CoursesDashboardController;
use App\Http\Controllers\Docs\DashboardController as DocsDashboardController;
use App\Http\Controllers\Home\DashboardController as HomeDashboardController;
use App\Http\Controllers\Project\DashboardController as ProjectDashboardController;
use App\Http\Controllers\Prospects\DashboardController as ProspectsDashboardController;
use App\Http\Controllers\Settings\DashboardController as SettingsDashboardController;
use App\Http\Controllers\Users\DashboardController as UsersDashboardController;
use App\Models\Project;
use App\Models\User;

/**
 * Textes, droit d'entrée et tableau de bord de chaque porte de portail.
 */
final class PortalDoors
{
    /**
     * @return array<string, array{title: string, lead: string, route: string, access: string, dashboard: array{0: class-string, 1: string}|null}>
     */
    public static function all(): array
    {
        return [
            'cours' => [
                'title' => 'Cours',
                'lead' => 'Les cours, les matières et les quiz de vos élèves. Connectez-vous pour ouvrir votre espace.',
                'route' => 'portals.courses',
                'access' => 'student',
                'dashboard' => [CoursesDashboardController::class, '__invoke'],
            ],
            'project' => [
                'title' => 'Projets',
                'lead' => 'Le suivi de vos projets : documents, rendez-vous, demandes. Connectez-vous pour ouvrir un dossier.',
                'route' => 'portals.project',
                'access' => 'project',
                'dashboard' => [ProjectDashboardController::class, '__invoke'],
            ],
            'home' => [
                'title' => 'Espaces',
                'lead' => 'Le hall de vos espaces BrightShell. Connectez-vous pour choisir où aller.',
                'route' => 'portals.home',
                'access' => 'verified',
                'dashboard' => [HomeDashboardController::class, '__invoke'],
            ],
            'users' => [
                'title' => 'Clients',
                'lead' => 'L’espace des clients BrightShell : sociétés et accès. Connectez-vous pour entrer.',
                'route' => 'portals.users',
                'access' => 'client',
                'dashboard' => [UsersDashboardController::class, '__invoke'],
            ],
            'collabs' => [
                'title' => 'Équipe',
                'lead' => 'L’espace de l’équipe : groupes, messages, permissions. Connectez-vous pour entrer.',
                'route' => 'portals.collabs',
                'access' => 'collaborator',
                'dashboard' => [CollabsDashboardController::class, '__invoke'],
            ],
            'settings' => [
                'title' => 'Réglages',
                'lead' => 'Les réglages de votre compte : profil, sécurité, notifications. Connectez-vous pour entrer.',
                'route' => 'portals.settings',
                'access' => 'verified',
                'dashboard' => [SettingsDashboardController::class, 'index'],
            ],
            'docs' => [
                'title' => 'Documentation',
                'lead' => 'La documentation interne BrightShell. Connectez-vous pour la lire.',
                'route' => 'portals.docs',
                'access' => 'verified',
                'dashboard' => [DocsDashboardController::class, '__invoke'],
            ],
            'prospects' => [
                'title' => 'Prospection',
                'lead' => 'La prospection est réservée à l’administration. Connectez-vous avec un compte admin.',
                'route' => 'prospects.dashboard',
                'access' => 'admin',
                'dashboard' => [ProspectsDashboardController::class, 'index'],
            ],
            'visio' => [
                'title' => 'Visioconférence',
                'lead' => 'Pour rejoindre une visioconférence, ouvrez le lien d’invitation reçu par e-mail.',
                'route' => 'visio.home',
                'access' => 'never',
                'dashboard' => null,
            ],
        ];
    }

    public static function has(string $key): bool
    {
        return isset(self::all()[$key]);
    }

    public static function routeName(string $key): string
    {
        return self::definition($key)['route'];
    }

    /**
     * @return array{0: class-string, 1: string}|null
     */
    public static function dashboard(string $key): ?array
    {
        return self::definition($key)['dashboard'];
    }

    public static function allows(?User $user, string $key): bool
    {
        if (! $user instanceof User || ! $user->hasVerifiedEmail()) {
            return false;
        }

        $access = self::definition($key)['access'];
        if ($access === 'never') {
            return false;
        }

        if ($user->isAdmin() || $user->hasRole('admin')) {
            return true;
        }

        return match ($access) {
            'verified' => true,
            'student' => $user->hasRole('student'),
            'client' => $user->hasRole('client'),
            'collaborator' => $user->hasRole('collaborator'),
            'project' => Project::query()->accessibleByNonAdmin($user)->exists(),
            'admin' => false,
            default => false,
        };
    }

    /**
     * @return array{title: string, lead: string, siteUrl: string, primaryUrl: ?string, primaryLabel: ?string}
     */
    public static function viewData(?User $user, string $key): array
    {
        $door = self::definition($key);
        $primaryUrl = null;
        $primaryLabel = null;

        if (! $user instanceof User) {
            $primaryUrl = BrightshellAccount::loginUrl();
            $primaryLabel = 'Connexion';
        } elseif ($key === 'visio') {
            $primaryUrl = route('portals.settings.visio-invitations.index');
            $primaryLabel = 'Mes invitations';
        }

        return [
            'title' => $door['title'],
            'lead' => $door['lead'],
            'siteUrl' => BrightshellDomain::publicSiteUrl(),
            'primaryUrl' => $primaryUrl,
            'primaryLabel' => $primaryLabel,
        ];
    }

    /**
     * @return array{title: string, lead: string, route: string, access: string, dashboard: array{0: class-string, 1: string}|null}
     */
    private static function definition(string $key): array
    {
        $door = self::all()[$key] ?? null;
        if (! is_array($door)) {
            throw new \InvalidArgumentException('Porte inconnue : '.$key);
        }

        return $door;
    }
}
