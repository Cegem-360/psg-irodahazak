<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * The article pages whose copy the site owner edits in the admin. Each has a
 * fixed route; the key ties the route's component to its record.
 *
 * Two of them describe a service of the company (Service schema, no dates on
 * the page), the others are articles (Article schema, publication date).
 * The founder page is a profile: only its headline, meta and text are edited,
 * it has no dates, FAQ or call to action.
 */
enum ArticlePageKey: string implements HasLabel
{
    case RentalFees = 'rental-fees';
    case OperatingFee = 'operating-fee';
    case LeaseRenegotiation = 'lease-renegotiation';
    case OfficeSearch = 'office-search';
    case ServicedOrTraditionalOffice = 'serviced-or-traditional-office';
    case OfficeSpacePerPerson = 'office-space-per-person';
    case Founder = 'fekete-richard';

    public function getLabel(): string
    {
        return match ($this) {
            self::RentalFees => 'Irodabérleti díjak (díjsáv-oldal)',
            self::OperatingFee => 'Üzemeltetési díj cikk',
            self::LeaseRenegotiation => 'Bérleti szerződés újratárgyalása (szolgáltatás)',
            self::OfficeSearch => 'Irodakeresés, esettanulmányokkal (szolgáltatás)',
            self::ServicedOrTraditionalOffice => 'Szolgáltatott vagy hagyományos iroda (cikk)',
            self::OfficeSpacePerPerson => 'Hány négyzetméter iroda kell egy főre (cikk)',
            self::Founder => 'Fekete Richárd bemutatkozó oldala',
        };
    }

    /**
     * The URL path of the page; its route is named after the key.
     */
    public function path(): string
    {
        return match ($this) {
            self::RentalFees => '/budapest/irodaberleti-dijak',
            self::OperatingFee => '/hirek/uzemeltetesi-dij-irodaberles',
            self::LeaseRenegotiation => '/berleti-szerzodes-ujratargyalas',
            self::OfficeSearch => '/irodakereses',
            self::ServicedOrTraditionalOffice => '/szolgaltatott-vagy-hagyomanyos-iroda',
            self::OfficeSpacePerPerson => '/hany-negyzetmeter-iroda-kell-egy-fore',
            self::Founder => '/fekete-richard',
        };
    }

    public function isService(): bool
    {
        return in_array($this, [self::LeaseRenegotiation, self::OfficeSearch], true);
    }

    /**
     * The founder page has no dates, FAQ or call to action.
     */
    public function isProfile(): bool
    {
        return $this === self::Founder;
    }

    public function url(): string
    {
        return route($this->value);
    }
}
