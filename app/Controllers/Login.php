<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        $session = session();
        $data['msg'] = $session->get('msg');
        return view('login', $data);
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();

        $pUser = (string) $this->request->getPost('user');

        // Limite de intentos por IP + usuario: 5 intentos, recargando durante 5 min.
        $claveThrottle = 'login_' . md5($this->request->getIPAddress() . '|' . strtolower($pUser));
        if (!service('throttler')->check($claveThrottle, 5, 300)) {
            $session->setFlashdata('msg', lang('Translate.tooManyAttempts'));
            return redirect()->to('/login');
        }

        $user = $model->findActiveByUsername($pUser);

        if ($user) {
            $pPassPlano = strval($this->request->getPost('pass'));
            if ($this->verificarPassword($pPassPlano, (string) $user->password)) {
                // Migra hashes legacy (sha1) o desactualizados a password_hash.
                if (!$this->esHashModerno((string) $user->password) || password_needs_rehash((string) $user->password, PASSWORD_DEFAULT)) {
                    $model->update($user->idUser, ['password' => password_hash($pPassPlano, PASSWORD_DEFAULT)]);
                }
                // Evita session fixation: nuevo id de sesion tras autenticarse.
                $session->regenerate(true);
                $model->touchLastAccess($user->idUser);
                $roles = $model->getRoles($user->idUser);
                $roleNames = array_map(fn ($r) => $r->nombre, $roles);
                $isAdmin = count(array_intersect(BaseController::ROLES_TODAS_OFICINAS, $roleNames)) > 0;
                $permisos = $model->getPermisos($user->idUser);

                $oficinas = $isAdmin
                    ? \Config\Database::connect()->table('tbl_oficina')->select('idOficina, nombre, descripcion')->where('estado', 'A')->orderBy('nombre')->get()->getResult()
                    : [];

                $ses_data = [
                    'idUser'      => $user->idUser,
                    'idOficina'   => $user->idOficina,
                    // Oficina que el usuario esta viendo ahora mismo. Para un
                    // usuario normal es siempre la suya (no puede cambiarla);
                    // el administrador arranca viendo "Todas" (null) y puede
                    // cambiarla desde el selector en el header.
                    'oficinaVista' => $isAdmin ? null : $user->idOficina,
                    'oficinasDisponibles' => $oficinas,
                    'roles'       => $roleNames,
                    'permisos'    => $permisos,
                    'isAdmin'     => $isAdmin,
                    'nombre'      => $user->nombre,
                    'correo'      => $user->correo,
                    'usuario'     => $user->usuario,
                    'logged_in'   => true,
                    'tokens'      => bin2hex(random_bytes(16)),
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            }
            $session->setFlashdata('msg', lang('Translate.wrongPassword'));
            return redirect()->to('/login');
        }

        $session->setFlashdata('msg', lang('Translate.userNotFound'));
        return redirect()->to('/login');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/login');
    }

    private function esHashModerno(string $hash): bool
    {
        return str_starts_with($hash, '$2y$') || str_starts_with($hash, '$argon2');
    }

    private function verificarPassword(string $plano, string $hash): bool
    {
        if ($this->esHashModerno($hash)) {
            return password_verify($plano, $hash);
        }
        // Legacy: sha1 sin sal (se migra al primer login exitoso).
        return hash_equals(strtolower($hash), sha1($plano));
    }
}
