<?php
declare(strict_types=1);

/**
 * Handles user registration, authentication, PHP session lifecycle,
 * and Role-Based Access Control (RBAC).
 */
class Auth
{
    /** @var PDO Active database connection */
    private PDO $db;

    /** @var Translator Localization helper */
    private Translator $translator;

    /**
     * Initializes the authentication service with a PDO connection and translator.
     *
     * @param PDO             $db         Database connection instance
     * @param Translator|null $translator Optional translator instance
     */
    public function __construct(PDO $db, ?Translator $translator = null)
    {
        $this->db         = $db;
        $this->translator = $translator ?? new Translator();
    }

    /**
     * Validates registration inputs and special role code, hashes the password,
     * and inserts the new user record into the database.
     *
     * @param string $username   Desired username (3-50 characters)
     * @param string $email      User email address
     * @param string $password   Plaintext password from form (min 6 characters)
     * @param string $roleChoice Selected role ('member' or 'librarian')
     * @param string $regCode    Special registration code provided by library management
     * @return array{ok: bool, message: string, errors?: array<string, string>}
     */
    public function register(
        string $username,
        string $email,
        string $password,
        string $roleChoice,
        string $regCode
    ): array {
        $username = trim($username);
        $email    = trim($email);
        $regCode  = trim($regCode);
        $errors   = [];

        $usernameLen = function_exists('mb_strlen') ? mb_strlen($username, 'UTF-8') : strlen($username);
        if ($usernameLen < 3 || $usernameLen > 50) {
            $errors['username'] = $this->translator->get('auth.err_username');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = $this->translator->get('auth.err_email');
        }

        if (strlen($password) < 6) {
            $errors['password'] = $this->translator->get('auth.err_password');
        }

        $roleId = null;
        if ($roleChoice === 'member') {
            $roleId = ROLE_MEMBER;
        } elseif ($roleChoice === 'librarian') {
            $roleId = ROLE_LIBRARIAN;
        } else {
            $errors['role'] = $this->translator->get('auth.err_role');
        }

        if ($regCode === '') {
            $errors['reg_code'] = $this->translator->get('auth.err_code_invalid');
        }

        if ($errors !== []) {
            return [
                'ok'      => false,
                'message' => reset($errors),
                'errors'  => $errors,
            ];
        }

        // Prevent duplicate email or username registrations
        $check = $this->db->prepare(
            'SELECT user_id FROM users WHERE email = :email OR username = :username LIMIT 1'
        );
        $check->execute([
            'email'    => $email,
            'username' => $username,
        ]);

        if ($check->fetch()) {
            return [
                'ok'      => false,
                'message' => $this->translator->get('auth.err_duplicate'),
            ];
        }

        $this->db->beginTransaction();

        try {
            // Verify single-use, unexpired registration code matching the chosen role
            $codeStmt = $this->db->prepare(
                'SELECT id, role_id
                 FROM registration_codes
                 WHERE reg_code = :reg_code
                   AND role_id = :role_id
                   AND used = 0
                   AND expires_at > NOW()
                 LIMIT 1
                 FOR UPDATE'
            );
            $codeStmt->execute([
                'reg_code' => $regCode,
                'role_id'  => $roleId,
            ]);
            $codeRow = $codeStmt->fetch();

            if (!$codeRow) {
                $this->db->rollBack();
                $msg = $this->translator->get('auth.err_code_invalid');
                return [
                    'ok'      => false,
                    'message' => $msg,
                    'errors'  => ['reg_code' => $msg],
                ];
            }

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $this->db->prepare(
                'INSERT INTO users (username, email, password, role_id)
                 VALUES (:username, :email, :password, :role_id)'
            );
            $insert->execute([
                'username' => $username,
                'email'    => $email,
                'password' => $passwordHash,
                'role_id'  => (int) $codeRow['role_id'],
            ]);

            // Mark registration code as used so it can only be redeemed once
            $markUsed = $this->db->prepare(
                'UPDATE registration_codes SET used = 1 WHERE id = :id'
            );
            $markUsed->execute(['id' => (int) $codeRow['id']]);

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }

        return [
            'ok'      => true,
            'message' => $this->translator->get('auth.reg_success'),
        ];
    }

    /**
     * Validates login credentials and creates the authenticated session
     * containing user_id, username, and role_id.
     *
     * @param string $email    User email address
     * @param string $password Plaintext password to verify against stored hash
     * @return array{ok: bool, message: string}
     */
    public function login(string $email, string $password): array
    {
        $email = trim($email);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return [
                'ok'      => false,
                'message' => $this->translator->get('auth.err_login_empty'),
            ];
        }

        $stmt = $this->db->prepare(
            'SELECT user_id, username, password, role_id FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, (string) $user['password'])) {
            return [
                'ok'      => false,
                'message' => $this->translator->get('auth.err_login_bad'),
            ];
        }

        session_regenerate_id(true);
        $_SESSION['user_id']  = (int) $user['user_id'];
        $_SESSION['username'] = (string) $user['username'];
        $_SESSION['role_id']  = (int) $user['role_id'];

        return [
            'ok'      => true,
            'message' => $this->translator->get('auth.login_success'),
        ];
    }

    /**
     * Destroys the active PHP session and clears the session cookie.
     *
     * @return void
     */
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Checks whether the current visitor has a valid authenticated session.
     *
     * @return bool True if user_id, username, and role_id are set in session
     */
    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
    }

    /**
     * Enforces authentication on protected pages by redirecting guests to login.php.
     *
     * @return void
     */
    public function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    /**
     * Verifies whether the authenticated user holds the specified role ID.
     *
     * @param int $requiredRoleId Expected role identifier
     * @return bool True when logged in and holding the required role
     */
    public function hasRole(int $requiredRoleId): bool
    {
        return $this->isLoggedIn() && (int) $_SESSION['role_id'] === $requiredRoleId;
    }

    /**
     * Returns a localized label for a given role ID.
     *
     * @param int             $roleId     Role identifier
     * @param Translator|null $translator Optional translator instance
     * @return string Localized role label
     */
    public static function getRoleLabel(int $roleId, ?Translator $translator = null): string
    {
        $translator = $translator ?? new Translator();
        return $roleId === ROLE_LIBRARIAN
            ? $translator->get('role.librarian')
            : $translator->get('role.member');
    }
}
