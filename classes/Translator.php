<?php
declare(strict_types=1);

/**
 * Provides bilingual localization (Greek 'el' and English 'en')
 * backed by session persistence and URL query switching.
 */
class Translator
{
    /** @var string Default application language */
    public const DEFAULT_LANG = 'el';

    /** @var array<int, string> Supported language codes */
    public const SUPPORTED_LANGS = ['el', 'en'];

    /** @var string Active language code */
    private string $lang;

    /** @var array<string, string> Loaded translation dictionary */
    private array $messages = [];

    /**
     * Initializes the translator using the requested or session language.
     *
     * @param string|null $lang Optional explicit language override
     */
    public function __construct(?string $lang = null)
    {
        $selected = $lang ?? ($_SESSION['lang'] ?? ($_COOKIE['app_lang'] ?? self::DEFAULT_LANG));
        $this->lang = in_array($selected, self::SUPPORTED_LANGS, true) ? $selected : self::DEFAULT_LANG;

        $file = __DIR__ . '/../lang/' . $this->lang . '.php';
        if (is_file($file)) {
            $loaded = require $file;
            if (is_array($loaded)) {
                $this->messages = $loaded;
            }
        }
    }

    /**
     * Processes `?lang=el|en` on GET requests, stores it in the PHP session,
     * and redirects cleanly without the `lang` query parameter.
     *
     * @return void
     */
    public static function handleLanguageSwitch(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['lang'])) {
            return;
        }

        $requested = (string) $_GET['lang'];
        if (in_array($requested, self::SUPPORTED_LANGS, true)) {
            $_SESSION['lang'] = $requested;
            setcookie('app_lang', $requested, [
                'expires'  => time() + 86400 * 30,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        $query = $_GET;
        unset($query['lang']);

        $path = strtok((string) ($_SERVER['REQUEST_URI'] ?? 'index.php'), '?') ?: 'index.php';
        $target = $query !== [] ? ($path . '?' . http_build_query($query)) : $path;

        header('Location: ' . $target);
        exit;
    }

    /**
     * Returns the active ISO 639-1 language code ('el' or 'en').
     *
     * @return string Active language code
     */
    public function getLang(): string
    {
        return $this->lang;
    }

    /**
     * Translates a message key with optional `{placeholder}` replacements.
     *
     * @param string               $key     Dictionary key
     * @param array<string, string> $replace Optional placeholder map
     * @return string Translated string (or key fallback if missing)
     */
    public function get(string $key, array $replace = []): string
    {
        $text = $this->messages[$key] ?? $key;

        foreach ($replace as $placeholder => $value) {
            $text = str_replace('{' . $placeholder . '}', $value, $text);
        }

        return $text;
    }

    /**
     * Builds a language-switch URL for the current page preserving query parameters.
     *
     * @param string $targetLang Target language code ('el' or 'en')
     * @return string Relative URL with query string
     */
    public function buildSwitchUrl(string $targetLang): string
    {
        $query = $_GET;
        $query['lang'] = $targetLang;

        $script = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
        return $script . '?' . http_build_query($query);
    }

    /**
     * Returns the subset of translated strings required by client-side JavaScript.
     *
     * @return array<string, string> Key-value map for JS UI and form validation
     */
    public function getJsTranslations(): array
    {
        return [
            'show'           => $this->get('js.show'),
            'hide'           => $this->get('js.hide'),
            'errUsername'    => $this->get('js.err_username'),
            'errEmail'       => $this->get('js.err_email'),
            'errPasswordMin' => $this->get('js.err_password_min'),
            'errPasswordReq' => $this->get('js.err_password_req'),
            'errRole'        => $this->get('js.err_role'),
            'errCode'        => $this->get('js.err_code'),
        ];
    }
}
