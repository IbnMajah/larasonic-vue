<?php

declare(strict_types=1);

namespace App\Filament\Resources\AdvertisementResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\AdvertisementResource;

final class CreateAdvertisement extends CreateRecord
{
    protected static string $resource = AdvertisementResource::class;
}
