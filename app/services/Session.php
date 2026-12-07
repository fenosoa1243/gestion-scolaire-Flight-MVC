<?php

class Session
{
    public static function demarrer(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => !empty($_SERVER['HTTPS']),
            ]);
            session_start();
        }
    }

    // --- Utilisateur connecté ---

    public static function ouvrir(array $utilisateur): void
    {
        session_regenerate_id(true); // évite la fixation de session
        $_SESSION['utilisateur'] = [
            'id'     => (int) $utilisateur['id'],
            'prenom' => $utilisateur['prenom'],
            'role'   => $utilisateur['role'],
        ];
    }

    public static function fermer(): void
    {
        unset($_SESSION['utilisateur']);
        session_regenerate_id(true);
    }

    public static function estConnecte(): bool
    {
        return isset($_SESSION['utilisateur']);
    }

    public static function utilisateur(): ?array
    {
        return $_SESSION['utilisateur'] ?? null;
    }

    // --- Messages flash (affichés une seule fois) ---

    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function lireFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    // --- Protection CSRF ---

    public static function csrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function verifierCsrf(?string $jeton): bool
    {
        return is_string($jeton)
            && !empty($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $jeton);
    }
}
