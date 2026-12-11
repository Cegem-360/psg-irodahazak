<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string OLD_DESCRIPTION = 'Azonnal beköltözhető, bútorozott szolgáltatott irodák és coworking terek :count budapesti helyszínen, 150–550 EUR/fő/hó áron, üzemeltetéssel és internettel együtt.';

    private const string NEW_DESCRIPTION = 'Azonnal beköltözhető, bútorozott szolgáltatott irodák és coworking terek :count budapesti helyszínen, 220–550 EUR/fő/hó áron, üzemeltetéssel és internettel együtt.';

    /**
     * The meta description of the serviced offices category still showed the
     * old 150–550 EUR/fő/hó band (Marketing Kalkulátor for Fekete Richárd,
     * 2026-12-10): it becomes 220–550, like the intro and the operating fee
     * article. The English translation follows. Only the exact old text is
     * replaced, so a description rewritten in the admin is left alone.
     */
    public function up(): void
    {
        $this->replace(self::OLD_DESCRIPTION, self::NEW_DESCRIPTION, '150–550 EUR/person/month', '220–550 EUR/person/month');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->replace(self::NEW_DESCRIPTION, self::OLD_DESCRIPTION, '220–550 EUR/person/month', '150–550 EUR/person/month');
    }

    private function replace(string $from, string $to, string $englishFrom, string $englishTo): void
    {
        DB::table('categories')
            ->where('slug', 'kiado-azonnali-szolgaltatott-irodak')
            ->where('meta_description', $from)
            ->update(['meta_description' => $to]);

        $translation = DB::table('translates')->where('name', $from)->first(['id', 'translated']);

        if ($translation !== null) {
            DB::table('translates')->where('id', $translation->id)->update([
                'name' => $to,
                'translated' => str_replace($englishFrom, $englishTo, (string) $translation->translated),
                'updated_at' => now(),
            ]);
        }
    }
};
