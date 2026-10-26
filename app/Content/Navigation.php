<?php

namespace App\Content;

/**
 * Single source of truth for the portal structure.
 *
 * Consumed by: navbar (desktop + mobile), footer, breadcrumb, and the
 * sub-navigation between pages inside one section.
 */
class Navigation
{
    /**
     * Top-level sections of the portal, in menu order.
     *
     * Each entry:
     *  - key      route-name prefix, e.g. 'profil'
     *  - label    menu text
     *  - summary  short sentence, reused for hero text and meta description
     *  - layout   content-area personality for the section landing page
     *  - children pages inside the section (route name without the prefix)
     *             optional group clusters long menus in the navbar
     *
     * @return array<int, array<string, mixed>>
     */
    public static function sections(): array
    {
        return Kerjasama::sections();
    }

    /**
     * Order of the primary menu, and the route-name prefix each item matches.
     *
     * @return array<int, array<string, string>>
     */
    public static function primary(): array
    {
        return array_map(fn (array $section): array => [
            'label' => ['profil' => 'Profil Biro', 'pilar' => 'Pilar Kolaborasi', 'layanan' => 'Layanan Bisnis', 'alur' => 'Alur Kemitraan', 'proyek' => 'Proyek & Mitra', 'dokumen' => 'Dokumen & FAQ'][$section['key']],
            'match' => $section['key'].'.',
        ], array_values(array_filter(self::sections(), fn (array $section): bool => $section['key'] !== 'informasi')));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $key): ?array
    {
        foreach (self::sections() as $section) {
            if ($section['key'] === $key) {
                return $section;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, string>>
     */
    public static function children(string $key): array
    {
        $children = self::find($key)['children'] ?? [];
        if ($key === 'dokumen') {
            $children = array_merge($children, array_map(fn (array $child): array => [
                ...$child, 'route' => 'informasi.'.$child['slug'], 'group' => 'Informasi & Bantuan',
            ], self::find('informasi')['children']));
        }
        $groups = [
            'profil' => [
                'Profil' => ['tentang-biro', 'visi-misi', 'tugas-fungsi'],
                'Organisasi' => ['struktur-organisasi', 'pejabat-staf'],
                'Kontak' => ['kontak'],
            ],
            'informasi' => [
                'Kabar Biro' => ['pengumuman', 'agenda'],
                'Bantuan' => ['faq', 'bantuan'],
            ],
            'dokumen' => [
                'Perjanjian' => ['mou-pks'],
                'Panduan & Formulir' => ['panduan', 'formulir'],
            ],
        ];

        return array_map(function (array $child) use ($groups, $key): array {
            foreach ($groups[$key] ?? [] as $label => $slugs) {
                if (in_array($child['slug'], $slugs, true)) {
                    $child['group'] = $label;
                    break;
                }
            }

            return $child;
        }, $children);
    }

    /**
     * Resolve a route name to its menu label, e.g. 'profil.kontak' => 'Kontak'.
     */
    public static function label(string $routeName): ?string
    {
        [$sectionKey, $slug] = array_pad(explode('.', $routeName), 2, null);

        if ($slug === null) {
            return self::find($sectionKey)['label'] ?? null;
        }

        foreach (self::children($sectionKey) as $child) {
            if ($child['slug'] === $slug) {
                return $child['label'];
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $child
     */
    public static function isExternal(array $child): bool
    {
        return ! empty($child['url']);
    }

    /**
     * @param  array<string, mixed>  $child
     */
    public static function href(string $sectionKey, array $child): string
    {
        if (! empty($child['route'])) {
            return route($child['route']);
        }
        if (self::isExternal($child)) {
            return (string) $child['url'];
        }

        return route($sectionKey.'.'.$child['slug']);
    }

    public static function hrefFor(string $routeName): string
    {
        $child = self::childByRoute($routeName);

        if ($child === null) {
            return route($routeName);
        }

        [$sectionKey] = explode('.', $routeName, 2);

        return self::href($sectionKey, $child);
    }

    public static function isExternalRoute(string $routeName): bool
    {
        $child = self::childByRoute($routeName);

        return $child !== null && self::isExternal($child);
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function childByRoute(string $routeName): ?array
    {
        [$sectionKey, $slug] = array_pad(explode('.', $routeName, 2), 2, null);

        if ($slug === null) {
            return null;
        }

        foreach (self::children($sectionKey) as $child) {
            if ($child['slug'] === $slug) {
                return $child;
            }
        }

        return null;
    }
}
