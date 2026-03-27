<?php

header('Content-Type: application/json');

$resposta = [
    "status" => "sucesso",
    "metodo" => "GET",
    "tema" => "Agenda de Eventos da ETEC",
    "dados" => [
        "turma" => "3DS",
        "periodo" => "Diurno",
        "eventos" => [
            [
                "id" => 1,
                "titulo" => "Feira Tecnologica",
                "data" => "2026-04-10",
                "local" => "Patio Principal"
            ],
            [
                "id" => 2,
                "titulo" => "Semana da Programacao",
                "data" => "2026-05-18",
                "local" => "Laboratorio 2"
            ],
            [
                "id" => 3,
                "titulo" => "Mostra de TCC",
                "data" => "2026-06-22",
                "local" => "Auditorio"
            ]
        ]
    ]
];

echo json_encode($resposta, JSON_PRETTY_PRINT);