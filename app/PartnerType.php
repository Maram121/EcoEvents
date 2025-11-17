<?php

namespace App;

enum PartnerType: string
{
    case COMPANY = 'company';
    case ASSOCIATION = 'association';
    case SPONSOR = 'sponsor';
    case NGO = 'ngo';
}
