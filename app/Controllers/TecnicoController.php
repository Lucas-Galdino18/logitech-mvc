<?php

declare(strict_types=1);

namespace App\Controllers;

class TecnicoController
{
    public function index(): void
    {
        echo '<h1>Lista de Técnicos - LogiTech</h1>';
        echo '<ul>';
        echo '<li>1 - Lucas Galdino (Redes e Infraestrutura)</li>';
        echo '<li>2 - Roberto  (Suporte Nível 2)</li>';
        echo '<li>3 - Neymar (Hardware e Sistemas)</li>';
        echo '</ul>';
    }

    public function perfil(string $id): void
    {
        $idSeguro = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
        echo "<h1>Perfil do Técnico</h1>";
        echo "<p>Código do técnico consultado: <strong>{$idSeguro}</strong></p>";
    }
}