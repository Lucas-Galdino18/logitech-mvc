<?php
declare(strict_types=1);

namespace App\Controllers;

class TecnicoController
{
    public function index(): void
    {
        $tecnicos = [
            'Lucas Galdino - Suporte N1',
            'Roberto - Redes e Infraestrutura',
            'Neymar - Sistemas e Banco de Dados'
        ];

        echo "<h2>LogiTech Sistemas - Técnicos de Suporte</h2>";
        echo "<ul>";
        foreach ($tecnicos as $tecnico) {
            echo "<li>{$tecnico}</li>";
        }
        echo "</ul>";
    }

    public function perfil(string $id = '0'): void
    {
        echo "<h2>Perfil do Técnico de Suporte</h2>";
        echo "<p>Código do técnico consultado: <strong>#{$id}</strong></p>";
    }
}