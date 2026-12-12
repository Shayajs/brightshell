<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Neuf espaces d’administration : préfixe d’URL, liens de sidebar, redirections des anciens chemins.
 */
final class AdminZones
{
    /**
     * @return array<string, array{label: string, description: string, prefix: string, home: string, icon: string, links: list<array<string, mixed>>}>
     */
    public static function all(): array
    {
        return [
            'vitrine' => [
                'label' => 'Vitrine',
                'description' => 'Réalisations, pages, CV et messages du site',
                'prefix' => 'vitrine',
                'home' => 'admin.zone.vitrine',
                'icon' => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 8l3 3 5-5"/>',
                'links' => [
                    self::link('Réalisations', 'admin.realisations.index', ['admin.realisations.*'], '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 8l3 3 5-5"/>'),
                    self::link('Quesako Builder', 'admin.quesako-builder.edit', ['admin.quesako-builder.*'], '<path d="M4 7h16M4 12h12M4 17h8"/><path d="M18 17l2 2 4-4"/>'),
                    self::link('Mon CV', 'admin.cv.index', ['admin.cv.*'], '<rect x="2" y="2" width="20" height="20" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/>'),
                    self::link('Identité & mails', 'admin.site-appearance.edit', ['admin.site-appearance.*'], '<circle cx="12" cy="12" r="3"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>'),
                    self::link('Messages de contact', 'admin.contact-messages.index', ['admin.contact-messages.*'], '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>', badge: 'contacts'),
                ],
            ],
            'cours' => [
                'label' => 'Cours',
                'description' => 'Élèves, quiz et matières',
                'prefix' => 'cours',
                'home' => 'admin.student-courses.index',
                'icon' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M8 7h8M8 11h8M8 15h4"/>',
                'links' => [
                    self::link('Cours élèves', 'admin.student-courses.index', ['admin.student-courses.*', 'admin.student-course-quizzes.*', 'admin.student-course-quiz-questions.*'], '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M8 7h8M8 11h8M8 15h4"/>'),
                    self::link('Matières & dossiers', 'admin.student-subjects.index', ['admin.student-subjects.*', 'admin.student-subject-folders.*', 'admin.student-subject-files.*'], '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>'),
                ],
            ],
            'clients' => [
                'label' => 'Clients',
                'description' => 'Comptes, sociétés et tickets',
                'prefix' => 'clients',
                'home' => 'admin.clients.index',
                'icon' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>',
                'links' => [
                    self::link('Clients', 'admin.clients.index', ['admin.clients.*'], '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>'),
                    self::link('Membres', 'admin.members.index', ['admin.members.*'], '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'),
                    self::link('Sociétés', 'admin.companies.index', ['admin.companies.*'], '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>'),
                    self::link('Tickets & demandes', 'admin.support-tickets.index', ['admin.support-tickets.*'], '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>'),
                ],
            ],
            'projets' => [
                'label' => 'Projets',
                'description' => 'Dossiers clients et invitations',
                'prefix' => 'projets',
                'home' => 'admin.projects.index',
                'icon' => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/>',
                'links' => [
                    self::link('Projets clients', 'admin.projects.index', ['admin.projects.*'], '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/>'),
                    self::link('Invitations projets', 'admin.project-invitations.index', ['admin.project-invitations.*'], '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>'),
                ],
            ],
            'agenda' => [
                'label' => 'Agenda',
                'description' => 'Demandes de RDV, créneaux et disponibilités',
                'prefix' => 'agenda',
                'home' => 'agenda.manage',
                'icon' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
                'links' => [
                    self::link('Demandes de RDV', 'admin.appointment-bookings.index', ['admin.appointment-bookings.*'], '<path d="M8 2v4M16 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/>', badge: 'bookings'),
                    self::link('Gestion des créneaux', 'agenda.manage', ['agenda.manage', 'agenda.slots.*', 'agenda.busy.*', 'agenda.availability.*'], '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>'),
                    self::link('Aperçu public', 'agenda.preview', ['agenda.preview'], '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>', true),
                ],
            ],
            'equipe' => [
                'label' => 'Équipe',
                'description' => 'Collaborateurs et groupes',
                'prefix' => 'equipe',
                'home' => 'admin.collaborators.index',
                'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                'links' => [
                    self::link('Collaborateurs', 'admin.collaborators.index', ['admin.collaborators.index'], '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'),
                    self::link('Groupes collaborateurs', 'admin.collaborator-teams.index', ['admin.collaborator-teams.*'], '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>'),
                ],
            ],
            'finance' => [
                'label' => 'Finance',
                'description' => 'Factures et déclarations',
                'prefix' => 'finance',
                'home' => 'admin.invoices.index',
                'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>',
                'links' => [
                    self::link('Factures', 'admin.invoices.index', ['admin.invoices.*'], '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>'),
                    self::link('Déclarations', 'admin.declarations.index', ['admin.declarations.*', 'admin.urssaf.*'], '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/>'),
                ],
            ],
            'prospection' => [
                'label' => 'Prospection',
                'description' => 'Porte vers le portail B2B',
                'prefix' => 'prospection',
                'home' => 'admin.prospection.index',
                'icon' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
                'links' => [
                    self::link('Porte d’entrée', 'admin.prospection.index', ['admin.prospection.*'], '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>'),
                    [
                        'label' => 'Portail prospects',
                        'href' => 'prospects',
                        'active' => [],
                        'icon' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
                        'external' => true,
                    ],
                ],
            ],
            'systeme' => [
                'label' => 'Système',
                'description' => 'Santé, API, mails et documentation',
                'prefix' => 'systeme',
                'home' => 'admin.zone.systeme',
                'icon' => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
                'links' => [
                    self::link('Santé technique', 'admin.system-health', ['admin.system-health'], '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>'),
                    self::link('Journal d’activité', 'admin.audit-logs.index', ['admin.audit-logs.*'], '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>'),
                    self::link('Recherche', 'admin.search', ['admin.search', 'admin.search.modal'], '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>'),
                    self::link('API publique', 'admin.api-manager.index', ['admin.api-manager.*'], '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>'),
                    self::link('API sortantes', 'admin.outbound-api-widgets.index', ['admin.outbound-api-widgets.*'], '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>'),
                    self::link('Documentation', 'admin.doc-nodes.index', ['admin.doc-nodes.*'], '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M8 7h8M8 11h6"/>'),
                    self::link('Templates mail', 'admin.mail-templates.index', ['admin.mail-templates.*'], '<path d="M4 6h16v12H4z"/><path d="M4 7l8 6 8-6"/>'),
                    [
                        'label' => 'Webmail',
                        'href' => 'mail',
                        'active' => [],
                        'icon' => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
                        'external' => true,
                    ],
                ],
            ],
        ];
    }

    /**
     * Ancien premier segment => nouveau préfixe (bookmarks).
     *
     * @return array<string, string>
     */
    public static function legacyRedirects(): array
    {
        return [
            'members' => 'clients/membres',
            'companies' => 'clients/societes',
            'support-tickets' => 'clients/tickets',
            'student-courses' => 'cours',
            'student-subjects' => 'cours/matieres',
            'projects' => 'projets',
            'invitations-projets' => 'projets/invitations',
            'collaborateurs' => 'equipe',
            'invoices' => 'finance',
            'declarations' => 'finance/declarations',
            'urssaf' => 'finance/declarations/urssaf',
            'contacts' => 'vitrine/messages',
            'journal' => 'systeme/journal',
            'sante' => 'systeme/sante',
            'api-publique' => 'systeme/api',
            'outbound-api-widgets' => 'systeme/api-sortantes',
            'documentation' => 'systeme/documentation',
            'mail-templates' => 'systeme/mails',
            'identite-site' => 'vitrine/identite',
            'quesako-builder' => 'vitrine/quesako',
            'realisations' => 'vitrine/realisations',
            'cv' => 'vitrine/cv',
        ];
    }

    public static function current(?Request $request = null): ?string
    {
        $request ??= request();
        $path = trim($request->path(), '/');

        if ($path === 'recherche' || str_starts_with($path, 'recherche/')) {
            return 'systeme';
        }

        foreach (self::all() as $key => $zone) {
            $prefix = $zone['prefix'];
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return $key;
            }
        }

        return null;
    }

    /**
     * @return list<array{href: string, label: string, icon: string, active: bool, external: bool, badge: int}>
     */
    public static function resolvedLinks(string $zone): array
    {
        $links = self::all()[$zone]['links'] ?? [];
        $resolved = [];

        foreach ($links as $link) {
            $href = self::href($link);
            if ($href === '') {
                continue;
            }
            $active = false;
            foreach ($link['active'] ?? [] as $pattern) {
                if (request()->routeIs($pattern)) {
                    $active = true;
                    break;
                }
            }
            $resolved[] = [
                'href' => $href,
                'label' => (string) $link['label'],
                'icon' => (string) $link['icon'],
                'active' => $active,
                'external' => (bool) ($link['external'] ?? false),
                'badge' => isset($link['badge']) ? AdminInbox::count((string) $link['badge']) : 0,
            ];
        }

        return $resolved;
    }

    /**
     * @param  array<string, mixed>  $link
     */
    private static function href(array $link): string
    {
        $raw = $link['href'] ?? null;
        if ($raw === 'prospects') {
            return PortalUrls::prospectsUrl();
        }
        if ($raw === 'mail') {
            return BrightshellDomain::mailWebUrl();
        }
        if (is_string($raw) && $raw !== '') {
            return $raw;
        }
        $route = $link['route'] ?? null;
        if (! is_string($route) || $route === '') {
            return '';
        }

        return route($route);
    }

    /**
     * @param  list<string>  $active
     * @return array<string, mixed>
     */
    private static function link(string $label, string $route, array $active, string $icon, bool $external = false, ?string $badge = null): array
    {
        return [
            'label' => $label,
            'route' => $route,
            'active' => $active,
            'icon' => $icon,
            'external' => $external,
            'badge' => $badge,
        ];
    }

    /** Total « à traiter » d’un espace (somme des badges de ses liens). */
    public static function zoneBadge(string $zone): int
    {
        $total = 0;
        foreach (self::all()[$zone]['links'] ?? [] as $link) {
            if (! empty($link['badge'])) {
                $total += AdminInbox::count((string) $link['badge']);
            }
        }

        return $total;
    }
}
