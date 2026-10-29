<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Material Symbols (outlined, weight 300) inlined as SVG from resources/icons.
 * Only the icons the site uses are kept, instead of shipping the 4 MB icon font.
 */
class Icons
{
    /** @var array<string, string> */
    protected static array $cache = [];

    /**
     * Icons offered in the dashboard icon pickers.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            'palette' => 'Palette',
            'star' => 'Star',
            'workspace_premium' => 'Award',
            'verified_user' => 'Shield',
            'schedule' => 'Clock',
            'handshake' => 'Handshake',
            'straighten' => 'Measuring tape',
            'content_cut' => 'Scissors',
            'checkroom' => 'Hanger',
            'business_center' => 'Briefcase',
            'diversity_3' => 'People',
            'forum' => 'Conversation',
            'school' => 'School',
            'apartment' => 'Office building',
            'account_balance' => 'Government building',
            'celebration' => 'Celebration',
            'public' => 'Globe',
            'favorite' => 'Heart',
            'diamond' => 'Diamond',
            'local_shipping' => 'Delivery',
        ];
    }

    public static function svg(?string $name, string $class = ''): HtmlString
    {
        // Names can come from dashboard settings, so only allow known file names.
        $name = preg_match('/^[a-z0-9_]+$/', (string) $name) && is_file(resource_path("icons/{$name}.svg")) ? $name : 'star';

        $svg = static::$cache[$name] ??= file_get_contents(resource_path("icons/{$name}.svg"));

        return new HtmlString(str_replace(
            '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"',
            '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" aria-hidden="true" focusable="false" class="'.e(trim("inline-block shrink-0 {$class}")).'"',
            $svg,
        ));
    }
}
