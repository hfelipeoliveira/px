<?php
namespace Service;

use Dtos\AvaliacaoInput;
use Dtos\AvaliacaoOutput;
use Enums\TipoCarga;


class AvaliadorRiscoServ
{
    public function avaliar(AvaliacaoInput $input)//: AvaliacaoOutput
    {
        $avaliarTipoDeCarga = $this->avaliarTipoDeCarga($input);
        $avaliacoes = [$avaliarTipoDeCarga];
        return $this->calculoAvaliacao($avaliacoes);
    }

    private function calculoAvaliacao(array $avaliacoes):AvaliacaoOutput
    {
        $nivel = 1;
        foreach ($avaliacoes as $regras) {
            foreach ($regras as $avaliacao) {
                $nivel += $avaliacao['pontos'];
                // PARAMOS AQUI
            }
        }
    }

    private function avaliarTipoDeCarga(AvaliacaoInput $input): array
    {
        $resultado = [];

        switch ($input->cargo_type) {
            case TipoCarga::ProdutosQuimicosPerigosos:
                $resultado[] = [
                    'pontos' => 4,
                    'descricao' => TipoCarga::ProdutosQuimicosPerigosos,
                    'recomendacao' => 'Sugerir seguro adicional'
                ];
            case TipoCarga::AlimentosPericiveis:
                if ($input->total_distance_km > 300) {
                    $resultado[] = [
                        'pontos' => 1,
                        'descricao' => TipoCarga::AlimentosPericiveis . " e distância total maior que 300",
                        'recomendacao' => 'Sugerir seguro adicional'
                    ];
                }
            case TipoCarga::EletronicosSensiveis:
                if ($input->total_cargo_value > 50000) {
                    $resultado[] = [
                        'pontos' => 1,
                        'descricao' => TipoCarga::EletronicosSensiveis . " e distância total maior que 50000 km",
                        'recomendacao' => 'Inspecionar veículo da transportadora'
                    ];
                }
        }

        return $resultado;
    }
}