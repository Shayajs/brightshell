<?php

namespace App\Support;

/**
 * URLs des portails par rôle (sous-domaines ou URLs absolues .env).
 */
final class PortalUrls
{
    /**
     * URL de base du portail pour un slug de rôle (sans path métier).
     */
    public static function forRoleSlug(string $slug): string
    {
        $key = match ($slug) {
            'admin' => 'admin',
            'collaborator' => 'collabs',
            'client' => 'users',
            'student' => 'cours',
            default => null,
        };

        if ($key === null) {
            return rtrim((string) config('app.url'), '/').'/';
        }

        return PortalRegistry::url($key);
    }

    public static function settingsUrl(): string
    {
        return PortalRegistry::url('settings');
    }

    public static function docsUrl(): string
    {
        return PortalRegistry::url('docs');
    }

    /**
     * Hub portail (home.{root}). Chaîne vide si aucun domaine racine multi-sous-domaines (ex. localhost simple).
     */
    public static function homeUrl(): string
    {
        return PortalRegistry::url('home');
    }

    public static function projectUrl(): string
    {
        return PortalRegistry::url('project');
    }

    /**
     * Portail prospection B2B (prospects.{root}). Chaîne vide si aucun domaine racine.
     */
    public static function prospectsUrl(): string
    {
        return PortalRegistry::url('prospects');
    }

    public static function visioUrl(): string
    {
        return PortalRegistry::url('visio');
    }
}
