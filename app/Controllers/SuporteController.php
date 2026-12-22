<?php

namespace App\Controllers;

use App\Models\BibliotecarioModel;
use App\Models\SuporteModel;
use App\Models\UsuarioModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class SuporteController extends BaseController
{
    private const TIPO_USUARIO_BIBLIOTECARIO = 2;
    private const TIPO_USUARIO_SUPORTE = 3;

    private $UsuarioModel;
    private $BibliotecarioModel;
    private $SuporteModel;

    public function __construct()
    {
        $this->UsuarioModel = new UsuarioModel();
        $this->BibliotecarioModel = new BibliotecarioModel();
        $this->SuporteModel = new SuporteModel();
    }

    public function index()
    {
        if ($redirect = $this->verificarSuporte()) {
            return $redirect;
        }

        $Bibliotecarios = $this->BibliotecarioModel->findAll();
        $Suportes = $this->SuporteModel->findAll();

        return view('suporte/suporte', [
            'Bibliotecarios' => $Bibliotecarios,
            'Suportes'       => $Suportes,
        ]);
    }

    public function salvar()
    {
        if ($redirect = $this->verificarSuporte()) {
            return $redirect;
        }

        $dados = $this->request->getPost();
        $cpf = preg_replace('/\D/', '', (string) ($dados['cpf'] ?? ''));
        $tipoUsuario = (int) ($dados['tipo_usuario'] ?? self::TIPO_USUARIO_BIBLIOTECARIO);

        // Valida se o tipo é válido (2 = Bibliotecário, 3 = Suporte)
        if (!in_array($tipoUsuario, [self::TIPO_USUARIO_BIBLIOTECARIO, self::TIPO_USUARIO_SUPORTE], true)) {
            $tipoUsuario = self::TIPO_USUARIO_BIBLIOTECARIO;
        }

        $Usuario = [
            'cpf'          => $cpf,
            'email'        => $dados['email'],
            'senha'        => $dados['senha'],
            'tipo_usuario' => $tipoUsuario,
        ];
        $this->UsuarioModel->save($Usuario);

        if ($tipoUsuario === self::TIPO_USUARIO_SUPORTE) {
            $this->SuporteModel->save([
                'cpf'  => $cpf,
                'nome' => $dados['nome'],
            ]);
        } else {
            $this->BibliotecarioModel->save([
                'cpf'  => $cpf,
                'nome' => $dados['nome'],
            ]);
        }

        return redirect()->to('/suporte');
    }
}
