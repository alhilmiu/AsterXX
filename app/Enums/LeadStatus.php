<?php

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Negotiation = 'negotiation';
    case ProposalSent = 'proposal_sent';
    case Won = 'won';
    case Lost = 'lost';

    public function label(): string
    {
        return match($this) {
            self::New => 'Baru',
            self::Contacted => 'Dihubungi',
            self::Negotiation => 'Negosiasi',
            self::ProposalSent => 'Proposal Terkirim',
            self::Won => 'Menang',
            self::Lost => 'Kalah',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::New => 'blue',
            self::Contacted => 'yellow',
            self::Negotiation => 'orange',
            self::ProposalSent => 'purple',
            self::Won => 'green',
            self::Lost => 'red',
        };
    }
}
