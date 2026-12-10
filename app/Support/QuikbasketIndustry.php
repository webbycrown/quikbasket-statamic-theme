<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Statamic\Facades\Stache;
use Statamic\Facades\YAML;

/**
 * Switches the demo content between catalogue packs in content/industries/{pack}.
 *
 * Only content files are replaced. Images live in public/assets/image/catalogues/{pack}
 * and are never written, so switching back to fashion restores the shipped site.
 */
class QuikbasketIndustry
{
    public const SLUGS = [
        'fashion',
        'menswear',
        'womenswear',
        'kids',
        'streetwear',
        'jewellery',
        'beauty',
        'accessories',
        'homeware',
    ];

    /** Page entries replaced by the pack copy in content/industries/{pack}/pages. */
    public const PAGES = ['home', 'home-two', 'home-three', 'home-four', 'home-five', 'home-six', 'home-seven', 'about'];

    /** Setting global fields replaced by the pack's setting.yaml. */
    public const SETTING_KEYS = [
        'site_name',
        'industry',
        'industry_label',
        'logo',
        'logo_white',
        'footer_logo',
        'copyright',
        'seo_description',
        'theme_color',
        'theme_color_soft',
        'theme_color_dark',
        'invoice_color',
        'nav_new',
        'footer_photos',
        'popup_image',
        'header_image',
    ];

    /**
     * Lines describing exactly what apply() replaces, for the confirmation prompt.
     *
     * @return array<int, string>
     */
    public static function summary(string $industry): array
    {
        $pack = self::packPath($industry);

        return [
            'Deletes every entry in the Products collection and adds the '.self::count($pack.'/products', 'md').' '.$industry.' products.',
            'Deletes every entry in the Blogs (journal) collection and adds the '.self::count($pack.'/blogs', 'md').' '.$industry.' posts.',
            'Deletes every Categories term and adds the '.self::count($pack.'/categories', 'yaml').' '.$industry.' categories.',
            'Overwrites these pages with the '.$industry.' demo copy: '.implode(', ', self::PAGES).'.',
            'Overwrites the Shop menu navigation tree.',
            'Overwrites these Setting fields: '.implode(', ', self::SETTING_KEYS).'.',
            'Does not change any file in public/assets, any other page, or any other Setting field.',
        ];
    }

    public static function apply(string $industry): bool
    {
        $industry = strtolower($industry);
        if (! in_array($industry, self::SLUGS, true)) {
            return false;
        }

        $pack = self::packPath($industry);
        if (! is_dir($pack)) {
            return false;
        }

        $meta = YAML::file($pack.'/setting.yaml')->parse() ?? [];

        self::replaceFiles($pack.'/products', base_path('content/collections/products'), 'md');
        self::replaceFiles($pack.'/blogs', base_path('content/collections/blogs'), 'md');
        self::replaceFiles($pack.'/categories', base_path('content/taxonomies/categories'), 'yaml');

        $pagesDir = base_path('content/collections/pages');
        foreach (self::PAGES as $page) {
            $source = $pack.'/pages/'.$page.'.md';
            if (File::exists($source)) {
                File::copy($source, $pagesDir.'/'.$page.'.md');
            }
        }

        $menu = $pack.'/navigation/shop_menu.yaml';
        if (File::exists($menu)) {
            foreach (['content/trees/navigation/shop_menu.yaml', 'content/navigation/shop_menu.yaml'] as $target) {
                File::ensureDirectoryExists(dirname(base_path($target)));
                File::copy($menu, base_path($target));
            }
        }

        self::applySettings((array) ($meta['settings'] ?? []));

        if (class_exists(Stache::class)) {
            try {
                Stache::refresh();
            } catch (\Throwable $e) {
                // Content files are already written; the next request rebuilds the Stache.
            }
        }

        return true;
    }

    private static function applySettings(array $settings): void
    {
        $settings = array_intersect_key($settings, array_flip(self::SETTING_KEYS));

        $configPath = base_path('content/globals/setting.yaml');
        $variablesPath = base_path('content/globals/default/setting.yaml');
        File::ensureDirectoryExists(dirname($variablesPath));

        $config = File::exists($configPath) ? (YAML::file($configPath)->parse() ?? []) : [];
        if (! empty($config['data']) && is_array($config['data'])) {
            $data = $config['data'];
        } else {
            $data = File::exists($variablesPath) ? (YAML::file($variablesPath)->parse() ?? []) : [];
        }

        $data = array_merge($data, $settings);

        $config['title'] = $config['title'] ?? 'Setting';
        $config['data'] = $data;
        File::put($configPath, YAML::dump($config));
        File::put($variablesPath, YAML::dump($data));
    }

    private static function replaceFiles(string $from, string $to, string $extension): void
    {
        File::ensureDirectoryExists($to);
        foreach (File::files($to) as $file) {
            if ($file->getExtension() === $extension) {
                File::delete($file->getPathname());
            }
        }
        if (! is_dir($from)) {
            return;
        }
        foreach (File::files($from) as $file) {
            if ($file->getExtension() === $extension) {
                File::copy($file->getPathname(), $to.'/'.$file->getFilename());
            }
        }
    }

    private static function packPath(string $industry): string
    {
        return base_path('content/industries/'.strtolower($industry));
    }

    private static function count(string $dir, string $extension): int
    {
        if (! is_dir($dir)) {
            return 0;
        }

        return count(array_filter(File::files($dir), fn ($file) => $file->getExtension() === $extension));
    }
}
