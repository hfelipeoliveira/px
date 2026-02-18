<?php
namespace Enums;

enum TipoCarga: string {
    case ProdutosQuimicosPerigosos = "Produtos Químicos Perigosos";
    case AlimentosPericiveis = "Alimentos Perecíveis";
    case EletronicosSensiveis = "Eletrônicos Sensíveis";

}