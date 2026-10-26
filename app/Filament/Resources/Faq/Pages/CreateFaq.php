<?php

namespace App\Filament\Resources\Faq\Pages;

use App\Filament\Resources\Faq\FaqResource;
use App\Filament\Support\CreatePortalRecord;

class CreateFaq extends CreatePortalRecord
{
    protected static string $resource = FaqResource::class;
}
