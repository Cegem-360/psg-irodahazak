<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The founder page (/fekete-richard) becomes editable in the admin, like
     * the article pages (Fekete Richárd, 2026-12-10 'kérdés'). The record starts
     * with the copy the page showed until now, word for word. The photo, the
     * contact box and the Person schema stay as they are; the page has no FAQ
     * and no dates.
     */
    public function up(): void
    {
        DB::table('article_pages')->insert([
            'key' => 'fekete-richard',
            'headline' => 'Fekete Richárd, ügyvezető',
            'short_title' => 'Fekete Richárd',
            'meta_title' => 'Fekete Richárd, ügyvezető | PSG Irodaházak',
            'meta_description' => 'Fekete Richárd, a PSG Irodaházak ügyvezetője: 2002 óta a budapesti ingatlanpiacon, több mint 250 irodabérleti és értékesítési ügylet, 100 ezer m² fölötti irodaterület.',
            'link_label' => null,
            'published_on' => '2026-12-10',
            'last_updated_on' => '2026-12-10',
            'body' => <<<'HTML'
<p>Fekete Richárd a PSG Irodaházak alapítója és ügyvezetője, 2002 óta dolgozik a budapesti ingatlanpiacon, 2014 óta kizárólag kereskedelmi ingatlanokkal, elsősorban irodaházakkal foglalkozik. Cégeknek segít irodát találni, bérleti szerződést tárgyalni és újratárgyalni, valamint irodaházakat értékesíteni. Az elmúlt években több mint 250 bérleti és adásvételi ügyletet vezetett végig, összesen 100 ezer m² fölötti irodaterületre. Közgazdász és ingatlangazdálkodási szakközgazdász végzettségű.</p>
<h2>Szakmai út</h2>
<p>Pályáját 2002-ben a Tömb Ingatlanhasznosító Kft.-nél kezdte, ahol irodaházak és társasházak üzemeltetésével foglalkozott. 2003-tól 2014-ig a B.G. Property munkatársa volt, ahol a lakóingatlanok után az irodabérbeadásra szakosodott és az elmúlt tizenkét évben a budapesti irodapiac minden alpiacán, a belvárostól a Váci úton át Dél-Budáig vezényelt le bérbeadásokat. 2014-ben alapította a Property Solution Group Kft.-t, amelynek irodabérbeadási és tanácsadói márkája a PSG Irodaházak. 2022 óta a cég a bérlők oldalán a bérleti szerződések újratárgyalásával is foglalkozik, 2025-ben pedig a raktár- és ipari ingatlanok közvetítésére a <a href="https://psg-raktarak.hu">psg-raktarak.hu</a> testvéroldallal bővült.</p>
<h2>Hogyan dolgozom</h2>
<blockquote><p>„Minden irodakeresés egy számítással kezdődik, nem egy bejárással. Először azt nézzük meg, hány fő, milyen munkarendben, hány tárgyalóval és mekkora tartalékkal dolgozik majd a cég, és ebből jön ki, hogy hány négyzetméterre van szüksége. Fontos szempont a tervezett költözés ideje is: ha nincs idő komolyabb átépítésre, akkor a bekért alaprajzok alapján csak olyan opciókat kínálunk, amelyek kulcsrakész állapota összeegyeztethető a cég beköltözési terveivel. Csak ezután keresünk épületet. A bejáráson már az öt-hat legjobb lehetőséget tekintjük meg az ügyféllel, és minden rövidlistás irodára ültetési tervet készíttetünk, hogy az ügyfél lássa, hogyan fér el, és hány m² fedi le az igényeit. A tárgyaláson pedig nem csak a négyzetméterdíjat kell figyelembe venni, hanem a teljes bérleti konstrukciót, a felmondási feltételeket és a rejtett költségeket is. Minden ügyfélnél az a cél, hogy elégedett legyen, és egy újratárgyalásnál vagy egy jövőbeli költözésnél ismét mi jussunk az eszébe.”</p></blockquote>
<h2>Ügyletek, amelyekre büszke vagyok</h2>
<ul><li><p><strong>Netlock, Hungária Center, 4 780 m² (2019).</strong> A cég teljes budapesti központjának költöztetése egy több mint 4 500 m²-es, többszintes területre, a bérleti szerződés és a kialakítás feltételeinek letárgyalásával.</p></li><li><p><strong>Terrapark Next A épület, 10 000 m², értékesítés.</strong> A budaörsi irodaház két és fél hónap alatt talált vevőre, a teljes értékesítési folyamat vezetésével, versenyben más közvetítőkkel.</p></li><li><p><strong>KMÉ Zrt., Olympia irodaház, 1 550 m².</strong> Egy teljes emelet bérbeadása, a bérlő igényeire szabott kialakítással.</p></li><li><p><strong>Electron Holding, Margit Palace, körülbelül 2 000 m².</strong> Egy budai székhely kiválasztása és a bérleti feltételek tárgyalása a Margit körúti irodaházban.</p></li><li><p><strong>Httpool, Bank Center, 250–300 m².</strong> Egy nemzetközi cég belvárosi irodájának kiválasztása az V. kerület egyik prémium épületében, a megkereséstől az aláírásig 2,5 hónap alatt.</p></li></ul>
<p>További ügyfelek között szerepel a KRKA (Gateway Office Park) és a Centrica. Az ügyfélvélemények a <a href="/">főoldalon</a> olvashatók. Az ügyleteket esettanulmányként az <a href="/irodakereses">irodakeresés Budapesten</a> oldalon mutatjuk be; a meglévő szerződések javításáról a <a href="/berleti-szerzodes-ujratargyalas">bérleti szerződés újratárgyalása</a> oldal szól.</p>
<h2>Végzettség</h2>
<ul><li><p>Közgazdász, Budapesti Gazdasági Egyetem</p></li><li><p>Ingatlangazdálkodási szakközgazdász, Budapesti Műszaki és Gazdaságtudományi Egyetem</p></li></ul>
<h2>Amiről szívesen beszélek</h2>
<p>Rendszeresen tart tájékoztatót és ír cikkeket a budapesti irodapiacról: a bérleti díjak alakulásáról, az üzemeltetési díjakról, a bérleti szerződések buktatóiról, a hibrid munkavégzés irodaigényéről és a szolgáltatott iroda és a hagyományos bérlet összehasonlításáról. Sajtómegkeresés, interjú vagy szakmai előadás ügyében a <a href="/kapcsolat">kapcsolat oldalon</a> vagy a <a href="https://www.linkedin.com/in/richard-fekete-17371943/" rel="noopener" target="_blank">LinkedIn-en</a> érhető el.</p>
HTML,
            'cta' => null,
            'faqs' => '[]',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('article_pages')->where('key', 'fekete-richard')->delete();
    }
};
