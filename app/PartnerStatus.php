<?php

namespace App;

enum PartnerStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case IN_PROGRESS = 'in_progress';
    case FINISHED = 'finished';
}
