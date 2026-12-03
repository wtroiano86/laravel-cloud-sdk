<?php

declare(strict_types=1);

use WTroiano\Cloud\Client;
use WTroiano\Cloud\Fields;
use WTroiano\Cloud\Laravel\Facades\Cloud;

arch()->preset()->php();
arch()->preset()->strict()->ignoring([Fields::class, Cloud::class]);
arch()->expect(Fields::class)->toBeAbstract()->toBeReadonly()->toUseStrictTypes()->toUseStrictEquality();
arch()->expect(Cloud::class)->toBeFinal()->not->toHaveProtectedMethodsBesides('getFacadeAccessor');
arch()->expect(Client::class)->not->toUse('Illuminate');
arch()->preset()->laravel();
arch()->preset()->security();

arch()->expect('WTroiano\\Cloud')->toUseStrictTypes()->toUseStrictEquality();
arch()->expect('WTroiano\\Cloud')->classes()->toBeFinal()->ignoring(Fields::class);
