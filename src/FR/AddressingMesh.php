<?php

declare(strict_types=1);

namespace MSSTC4PHP\ValueObject\EInvoicing\FR;

/**
 * The four addressing meshes ("mailles d'adressage") of the DGFiP directory.
 */
enum AddressingMesh: string
{
    case Siren = 'SIREN';
    case Siret = 'SIRET';
    case RoutingCode = 'ROUTING_CODE';
    case Suffix = 'SUFFIX';
}
