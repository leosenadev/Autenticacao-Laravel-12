<?php

namespace App\Http\Controllers;
use App\Models\Usuarios;
use Illuminate\Http\Request;

class AutenticaUsuariosController extends Controller
{
    public function index($paramErro=null){
       // $data = $request->get('erro');
        $erro='';
          if($paramErro == 1){
            $erro = 'Usuário e ou senha incorreto!';
          }
          if($paramErro == 2){
            $erro = 'Necessário realizar login para ter acesso a página!';
          }
          if($paramErro == 3){
            $erro = 'Voçê saiu do sistema!';
          }
     
       return view('login.principal',['erro'=>$erro]);
    }
    public function autenticar(Request $request){

        //regras de validação
        $regras =[
            'usuario'=>'email',
            'senha'=>'required'
        ];

        $feedback=[
            'usuario.email'=>'O campo usuário (e-mail) e obrigatório.',
            'senha.required'=>'O campo senha é obrigatório.'
        ];

        $request->validate($regras,$feedback);
        $usuario    = $request->get('usuario');
        $senha      = $request->get('senha');
       
        $data_usuario = new Usuarios();
        $query = $data_usuario->where('usuario',$usuario)->where('senha',$senha)->get()->first();

        if(isset($query->nome)){           
            session_start();
            $_SESSION['usuario'] = $query->usuario;
            $_SESSION['nome'] = $query->nome;
            return redirect()->route('app.acesso');

        }else{
            return redirect()->route('login.index',['erro'=>1]);
        }

    }

    public function acesso(){        
        session_start();              
        if(isset($_SESSION['usuario']) && isset($_SESSION['nome'])){
            return view('app.home');
        
        }else{
            return redirect()->route('login.index',['erro'=>2]);
        }
    
       
    }

    public function sair(){
        session_start();     
        session_destroy();
        return redirect()->route('login.index',['erro'=>3]);
    }
}
