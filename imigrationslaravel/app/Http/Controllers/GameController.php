<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    
    public function index() {
        $jogos = ["Resident Evil 2 Remake", "Minecraft", "Subnautica 2"];

        return view('lista_jogos', ['jogos' => $jogos]);
    }

public function search($id) {
    return "Você está vendo os detalhes do jogo número: " . $id;
}

}
