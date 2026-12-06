<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles login attempts and redirects authenticated administrators and customers to the appropriate page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->user->getRole() === 'admin'
                ? $this->url('admin.index')
                : $this->url('home.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $username = $request->post('username');
            $password = $request->post('password');
            if (is_scalar($username) && is_scalar($password)
                && $this->app->getAuthenticator()->login(trim((string)$username), (string)$password)) {
                $role = $this->app->getAppUser()->getRole();
                return $this->redirect($role === 'admin'
                    ? $this->url('admin.index')
                    : $this->url('home.index'));
            }
            $message = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html(compact("message"));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $fullName = $this->postString($request, 'full_name');
            $nickname = $this->postString($request, 'nickname');
            $email = $this->postString($request, 'email');
            $phone = $this->postString($request, 'phone');
            $password = $request->post('password');
            $passwordConfirmation = $request->post('password_confirmation');

            if ($fullName === '' || strlen($fullName) > 150 || strlen($nickname) < 3
                || strlen($nickname) > 80 || !filter_var($email, FILTER_VALIDATE_EMAIL)
                || strlen($email) > 190 || !is_scalar($password) || strlen((string)$password) < 12
                || !is_scalar($passwordConfirmation) || !hash_equals((string)$password, (string)$passwordConfirmation)) {
                $message = 'Skontrolujte údaje. Heslo musí mať aspoň 12 znakov a obe heslá sa musia zhodovať.';
            } elseif (User::getAll('nickname = ? OR email = ?', [$nickname, $email], null, 1) !== []) {
                $message = 'Používateľské meno alebo e-mail sa už používa.';
            } else {
                $user = new User();
                $user->full_name = $fullName;
                $user->nickname = $nickname;
                $user->email = $email;
                $user->phone = $phone;
                $user->role = 'customer';
                $user->password_hash = password_hash((string)$password, PASSWORD_DEFAULT);
                $user->save();

                $this->app->getAuthenticator()->login($nickname, (string)$password);
                return $this->redirect($this->url('home.index'));
            }
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user and returns them to the public home page.
     *
     * @return Response The redirect response after the session is destroyed.
     */
    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }

    private function postString(Request $request, string $key): string
    {
        $value = $request->post($key);
        return is_scalar($value) ? trim((string)$value) : '';
    }
}
