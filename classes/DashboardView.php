<?php
declare(strict_types=1);

/**
 * Defines dashboard navigation menus, role permissions (RBAC),
 * and localized placeholder view metadata for Members and Librarians.
 */
class DashboardView
{
    /** @var array<int, string> */
    private const COMMON_KEYS = ['home'];

    /** @var array<int, string> */
    private const MEMBER_KEYS = ['catalog', 'reservations', 'loans', 'history'];

    /** @var array<int, string> */
    private const LIBRARIAN_KEYS = ['books', 'member_reservations', 'issue_loans', 'returns'];

    /**
     * Builds the localized metadata array for a given view key and badge key.
     *
     * @param string     $key        View identifier
     * @param string     $badgeKey   Translation key for section badge
     * @param Translator $translator Active translator instance
     * @return array{label: string, description: string, badge: string}
     */
    private static function buildMeta(string $key, string $badgeKey, Translator $translator): array
    {
        return [
            'label'       => $translator->get('view.' . $key . '.label'),
            'description' => $translator->get('view.' . $key . '.desc'),
            'badge'       => $translator->get($badgeKey),
        ];
    }

    /**
     * Returns the localized menu items permitted for the given role ID.
     *
     * @param int             $roleId     Authenticated user's role ID
     * @param Translator|null $translator Optional translator instance
     * @return array<string, array{label: string, description: string, badge: string}>
     */
    public static function getMenuForRole(int $roleId, ?Translator $translator = null): array
    {
        $translator = $translator ?? new Translator();
        $menu = [];

        foreach (self::COMMON_KEYS as $key) {
            $menu[$key] = self::buildMeta($key, 'view.common_badge', $translator);
        }

        if ($roleId === ROLE_LIBRARIAN) {
            foreach (self::LIBRARIAN_KEYS as $key) {
                $menu[$key] = self::buildMeta($key, 'view.librarian_badge', $translator);
            }
        } else {
            foreach (self::MEMBER_KEYS as $key) {
                $menu[$key] = self::buildMeta($key, 'view.member_badge', $translator);
            }
        }

        return $menu;
    }

    /**
     * Evaluates RBAC access for a requested view and returns its localized state.
     *
     * @param string          $view       Requested view key from query string
     * @param Auth            $auth       Active authentication service instance
     * @param Translator|null $translator Optional translator instance
     * @return array{
     *     status: 'ok'|'forbidden'|'not_found',
     *     view: string,
     *     meta: array{label: string, description: string, badge: string}|null
     * }
     */
    public static function resolveView(string $view, Auth $auth, ?Translator $translator = null): array
    {
        $translator = $translator ?? new Translator();

        if (in_array($view, self::COMMON_KEYS, true)) {
            return [
                'status' => 'ok',
                'view'   => $view,
                'meta'   => self::buildMeta($view, 'view.common_badge', $translator),
            ];
        }

        if (in_array($view, self::MEMBER_KEYS, true)) {
            if (!$auth->hasRole(ROLE_MEMBER)) {
                return ['status' => 'forbidden', 'view' => $view, 'meta' => null];
            }

            return [
                'status' => 'ok',
                'view'   => $view,
                'meta'   => self::buildMeta($view, 'view.member_badge', $translator),
            ];
        }

        if (in_array($view, self::LIBRARIAN_KEYS, true)) {
            if (!$auth->hasRole(ROLE_LIBRARIAN)) {
                return ['status' => 'forbidden', 'view' => $view, 'meta' => null];
            }

            return [
                'status' => 'ok',
                'view'   => $view,
                'meta'   => self::buildMeta($view, 'view.librarian_badge', $translator),
            ];
        }

        return ['status' => 'not_found', 'view' => $view, 'meta' => null];
    }
}
