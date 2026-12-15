<?php

namespace plugins\auth;

use pukoframework\auth\Auth;
use pukoframework\auth\PukoAuth;

/**
 * Class UserAuth.
 *
 * Default auth class for #Auth and #Permission (see config/permission.php).
 *
 * Login:
 *   $token = Bearer::Get(UserAuth::Instance())->Login($username, $password);   //token or false
 *   $ok = Session::Get(UserAuth::Instance())->Login($username, $password);     //true or false
 *
 * Protect a function:
 *   #Auth bearer true
 *   #Permission ADMIN|EDITOR
 */
class UserAuth implements Auth
{
    /**
     * @var UserAuth
     */
    public static $authenticator;

    public static function Instance()
    {
        if (!self::$authenticator instanceof UserAuth) {
            self::$authenticator = new UserAuth();
        }

        return self::$authenticator;
    }

    /**
     * Check the credentials. Returns PukoAuth on success, false when the login fails.
     *
     * @param string $username
     * @param string $password
     *
     * @return PukoAuth|false
     */
    public function Login($username, $password)
    {
        $user = $this->FindUser((string) $username);
        if ($user === null || !password_verify((string) $password, (string) $user['password'])) {
            return false;
        }

        //stored encrypted in the session, cookie or bearer token: keep it small, no secrets
        $secure = [
            'id'       => $user['id'],
            'username' => $user['username'],
        ];

        //permission codes checked by #Permission, e.g. ['ADMIN', 'EDITOR']
        $permissions = array_values(array_map('strval', (array) ($user['permissions'] ?? [])));

        return new PukoAuth($secure, $permissions);
    }

    public function Logout()
    {
        return true;
    }

    /**
     * What the controllers and #Permission see for the logged in user.
     * #Permission reads the permission codes under the "key" of config/permission.php.
     *
     * @param array $secure     data given to PukoAuth in Login()
     * @param array $permission permission codes given to PukoAuth in Login()
     *
     * @return array
     */
    public function GetLoginData($secure, $permission)
    {
        return [
            'id'          => $secure['id'] ?? null,
            'username'    => $secure['username'] ?? null,
            'permissions' => is_array($permission) ? $permission : [],
        ];
    }

    /**
     * Look up a user by username.
     * Must return null when not found, or ['id', 'username', 'password' (password_hash), 'permissions' (array)].
     *
     * @param string $username
     *
     * @return array|null
     */
    private function FindUser($username)
    {
        //todo: read the user from your model, e.g. \model\primary\UsersModel::GetByUsername($username)
        //returns null until then, so every login fails instead of letting anyone in
        return null;
    }
}
