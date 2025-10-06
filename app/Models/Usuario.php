<?php 

namespace App\Models;
use CodeIgniter\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['apellidos', 'nombres', 'nomusuario', 'claveacceso', 'nivelacceso', 'avatar', 'create_at', 'update_at'];

    protected $createdField = 'create_at';
    protected $updatedField = 'update_at';

    public function getUser($nomusuario = '')
    {
        $usuario = $this->where('nomusuario', $nomusuario)->first();
        return $usuario;
    }

    public function getUserById($id)
    {
        return $this->find($id);
    }

    public function createUser($data)
    {
        return $this->insert($data);
    }

    public function updateAvatar($id, $avatar)
    {
        return $this->update($id, ['avatar' => $avatar, 'update_at' => date('Y-m-d H:i:s')]);
    }
}
