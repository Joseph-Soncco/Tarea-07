<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Usuario;

class UsuarioController extends BaseController
{
    public function login()
    {
        $session = session(); 

        $nomusuario = $this->request->getPost("nomusuario");
        $claveacceso = $this->request->getPost("claveacceso");

        $usuario = new Usuario();
        $data = $usuario->getUser($nomusuario);

        if (!$data) {
            $session->setFlashdata('error_nomuser', 'No existe el usuario: ' . $nomusuario);
            return redirect()->to(base_url());
        }

        $claveEncriptada = $data['claveacceso'];

        if (!password_verify($claveacceso, $claveEncriptada)) {
            $session->setFlashdata('error_password', 'Clave incorrecta');
            return redirect()->to(base_url());
        }

        $session->set([
            'user_id' => $data['id'],
            'nomusuario' => $data['nomusuario'],
            'nombres' => $data['nombres'],
            'apellidos' => $data['apellidos'],
            'nivelacceso' => $data['nivelacceso'],
            'avatar' => $data['avatar']
        ]);

        return redirect()->to(base_url('/dashboard')); 
    }

    public function registro()
    {
        if (strtolower($this->request->getMethod()) === 'get') {
            return view('usuarios/registro');
        }

        $session = session();
        
        $apellidos = trim($this->request->getPost("apellidos"));
        $nombres = trim($this->request->getPost("nombres"));
        $nomusuario = trim($this->request->getPost("nomusuario"));
        $claveacceso = $this->request->getPost("claveacceso");
        $avatar = $this->request->getFile("avatar");

        if (empty($apellidos) || empty($nombres) || empty($nomusuario) || empty($claveacceso)) {
            $session->setFlashdata('error', 'Todos los campos son obligatorios');
            return redirect()->to(base_url('/registro'));
        }

        $usuario = new Usuario();
        $usuarioExistente = $usuario->getUser($nomusuario);
        
        if ($usuarioExistente) {
            $session->setFlashdata('error_usuario', 'El nombre de usuario ya existe');
            return redirect()->to(base_url('/registro'));
        }

        $avatarPath = null;
        if ($avatar && $avatar->isValid() && !$avatar->hasMoved()) {
            $newName = $nomusuario . '_' . time() . '.' . $avatar->getExtension();
            $avatar->move(ROOTPATH . 'public/images/usuarios/', $newName);
            $avatarPath = 'images/usuarios/' . $newName;
        }

        $dataUsuario = [
            'apellidos' => $apellidos,
            'nombres' => $nombres,
            'nomusuario' => $nomusuario,
            'claveacceso' => password_hash($claveacceso, PASSWORD_DEFAULT),
            'nivelacceso' => 'USER',
            'avatar' => $avatarPath,
            'create_at' => date('Y-m-d H:i:s'),
            'update_at' => null
        ];

        $usuarioId = $usuario->createUser($dataUsuario);

        if ($usuarioId) {
            $session->setFlashdata('success', 'Usuario registrado exitosamente');
            return redirect()->to(base_url());
        } else {
            $session->setFlashdata('error', 'Error al registrar el usuario');
            return redirect()->to(base_url('/registro'));
        }
    }

    public function bienvenida()
    {
        $session = session();
        
        if (!$session->get('user_id')) {
            return redirect()->to(base_url());
        }

        return view('usuarios/bienvenida');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to(base_url());
    }

    public function perfil()
    {
        $session = session();
        
        if (!$session->get('user_id')) {
            return redirect()->to(base_url());
        }

        if (strtolower($this->request->getMethod()) === 'post') {
            $avatarFile = $this->request->getFile("avatar");
            $quitarAvatar = $this->request->getPost("quitar");

            $usuario = new Usuario();
            
            if ($quitarAvatar) {
                $result = $usuario->updateAvatar($session->get('user_id'), null);
                if ($result) {
                    $session->set('avatar', null);
                    $session->setFlashdata('success', 'Avatar eliminado correctamente');
                } else {
                    $session->setFlashdata('error', 'Error al eliminar avatar');
                }
            } elseif ($avatarFile && $avatarFile->isValid() && !$avatarFile->hasMoved()) {
                $newName = $session->get('nomusuario') . '_' . time() . '.' . $avatarFile->getExtension();
                $uploadPath = ROOTPATH . 'public/images/usuarios/';
                
                if ($avatarFile->move($uploadPath, $newName)) {
                    $avatarPath = 'images/usuarios/' . $newName;
                    $result = $usuario->updateAvatar($session->get('user_id'), $avatarPath);
                    if ($result) {
                        $session->set('avatar', $avatarPath);
                        $session->setFlashdata('success', 'Avatar actualizado correctamente');
                    } else {
                        $session->setFlashdata('error', 'Error al actualizar en base de datos');
                    }
                } else {
                    $session->setFlashdata('error', 'Error al subir la imagen');
                }
            } else {
                $session->setFlashdata('error', 'Debe seleccionar una imagen válida');
            }
            
            return redirect()->to(base_url('/perfil'));
        }

        $usuario = new Usuario();
        $dataUsuario = $usuario->getUserById($session->get('user_id'));

        $data = [
            'usuario' => $dataUsuario,
            'titulo' => 'Mi Perfil'
        ];

        return view('usuarios/perfil', $data);
    }

}
