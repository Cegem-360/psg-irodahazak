<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The 3rd content package (Marketing Kalkulátor for Fekete Richárd,
     * 2026-12-08, approved copy): two service pages (lease renegotiation,
     * office search) and two guides (serviced or traditional office, office
     * space per person), word for word, editable in the admin like the rental
     * fee overview.
     *
     * The existing copy is brought in line with them: the serviced office band
     * is 220–550 EUR/fő/hó everywhere, the rental fee overview counts 28
     * serviced offices (the owner corrected one of its two mentions on
     * 2026-12-08), and it links to the two guides. The building counts in the
     * category intros become ":count", the live number shown under the heading,
     * so the intro and the heading no longer disagree (Fekete Richárd,
     * 2026-12-08: 53 above, 52 in the text on the Váci út page).
     *
     * Every edit of existing copy is a replacement of the exact approved text:
     * where the owner has rewritten that text since, it is left alone.
     */
    public function up(): void
    {
        foreach ($this->pages() as $page) {
            DB::table('article_pages')->insert([
                ...$page,
                'faqs' => json_encode($page['faqs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->replaceInArticle('rental-fees', 'body', [
            '198 irodaház négyzetméter-alapon, 29 szolgáltatott iroda' => '198 irodaház négyzetméter-alapon, 28 szolgáltatott iroda',
            'Az adatbázisunkban szereplő 29 budapesti szolgáltatott irodai ajánlat' => 'Az adatbázisunkban szereplő 28 budapesti szolgáltatott irodai ajánlat',
            'és a létszáma évente nem nő dinamikusan. A kínálatot a' => 'és a létszáma évente nem nő dinamikusan. A két típus részletes összevetése: <a href="/szolgaltatott-vagy-hagyomanyos-iroda">szolgáltatott vagy hagyományos iroda</a>. A kínálatot a',
            'amely után a bérleti díjat és az üzemeltetési költséget fizetni kell.' => 'amely után a bérleti díjat és az üzemeltetési költséget fizetni kell. A létszámhoz szükséges területet a <a href="/hany-negyzetmeter-iroda-kell-egy-fore">hány négyzetméter kell egy főre</a> oldalon számoljuk ki.',
        ]);

        $this->replaceInArticle('operating-fee', 'faqs', [
            'Budapesten 150–550 EUR/fő/hó' => 'Budapesten 220–550 EUR/fő/hó',
        ]);

        $this->replaceInCategoryIntro('kiado-azonnali-szolgaltatott-irodak', [
            'a kínálatunkban szereplő 29 budapesti helyszínen 150 és 550 EUR/fő/hó között' => 'a kínálatunkban szereplő :count budapesti helyszínen 220 és 550 EUR/fő/hó között',
            'alatta vagy gyorsan növekvő létszámnál a szolgáltatott iroda.' => 'alatta vagy gyorsan növekvő létszámnál a szolgáltatott iroda; a részletes összevetés: <a href="/szolgaltatott-vagy-hagyomanyos-iroda">szolgáltatott vagy hagyományos iroda</a>.',
        ]);
        $this->replaceInCategoryIntro('kiado-vaci-uti-irodak', ['a XIII. kerület 52 irodaházában' => 'a XIII. kerület :count irodaházában']);
        $this->replaceInCategoryIntro('kiado-belvarosi-irodak', ['az V., VI. és VII. kerület 54 irodaházában' => 'az V., VI. és VII. kerület :count irodaházában']);
        $this->replaceInCategoryIntro('kiado-irodak-xi-kerulet', ['Dél-Buda irodapiaca: 35 irodaház,' => 'Dél-Buda irodapiaca: :count irodaház,']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('article_pages')->whereIn('key', array_column($this->pages(), 'key'))->delete();
    }

    /**
     * @param  array<string, string>  $replacements
     */
    private function replaceInArticle(string $key, string $column, array $replacements): void
    {
        $value = DB::table('article_pages')->where('key', $key)->value($column);

        if (! is_string($value)) {
            return;
        }

        $value = $column === 'faqs'
            ? json_encode(array_map(fn (array $faq): array => array_map(fn (string $text): string => strtr($text, $replacements), $faq), json_decode($value, true)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : strtr($value, $replacements);

        DB::table('article_pages')->where('key', $key)->update([$column => $value]);
    }

    /**
     * @param  array<string, string>  $replacements
     */
    private function replaceInCategoryIntro(string $slug, array $replacements): void
    {
        $intro = DB::table('categories')->where('slug', $slug)->value('intro');

        if (is_string($intro)) {
            DB::table('categories')->where('slug', $slug)->update(['intro' => strtr($intro, $replacements)]);
        }
    }

    /**
     * @return list<array{key: string, headline: string, short_title: string, meta_title: string, meta_description: string, link_label: null, published_on: string, last_updated_on: string, body: string, cta: string, faqs: list<array{question: string, answer: string}>}>
     */
    private function pages(): array
    {
        return [
            [
                'key' => 'lease-renegotiation',
                'headline' => 'Bérleti szerződés újratárgyalása: jobb feltételek költözés nélkül',
                'short_title' => 'Bérleti szerződés újratárgyalása',
                'meta_title' => 'Bérleti szerződés újratárgyalása sikerdíjjal | PSG Irodaházak',
                'meta_description' => 'Lejár az irodabérleti szerződésed? Sikerdíjas alapon újratárgyaljuk a díjat, a futamidőt és a hozzájárulást a jelenlegi bérbeadóddal, költözés nélkül.',
                'link_label' => null,
                'published_on' => '2026-12-09',
                'last_updated_on' => '2026-12-09',
                'body' => <<<'HTML'
<p>A bérleti szerződés újratárgyalása azt jelenti, hogy a lejárat előtt a bérlő megbízásából mi tárgyalunk a jelenlegi bérbeadóval a díjról, a futamidőről és a hosszabbítás feltételeiről. A cég a megszokott irodájában marad, a bérleti díja viszont a piaci szinthez igazodik. A PSG Irodaházak 2022 óta nyújtja ezt a szolgáltatást, sikerdíjas alapon: díjat csak akkor számítunk fel, ha megtakarítást értünk el, és annak mértéke az elért megtakarításhoz igazodik.</p>
<h2>Miért lehet a lejáratkor alacsonyabb díjat elérni?</h2>
<p>Az irodabérleti díj a futamidő alatt évente indexálódik. Öt év alatt ezért a fizetett díj érezhetően a kiinduló szint fölé kerül, és gyakran magasabb annál, amennyiért ugyanabban a házban egy új bérlő ma szerződhet. Egy példa: egy 15 EUR/m²/hó díjon indult szerződés évi 3%-os indexálással az ötödik év végére 17,4 EUR/m²/hó körül jár.</p>
<p>A bérbeadónak a hosszabbítás akkor is megéri, ha enged a díjból. Ha a bérlő elköltözik, a terület jellemzően hónapokig üresen áll, az új bérlőnek bérleti díjmentes időszakot és kialakítási hozzájárulást kell adni, az irodát pedig át kell építeni. Egy kulcsrakész kialakítás 2026-ban 600–800 EUR/m² körül van, és ennek nagy részét a bérbeadó viseli. Ehhez képest egy meglévő, jól fizető bérlő megtartása néhány euró engedménnyel is jobb üzlet.</p>
<h2>Mit lehet elérni az újratárgyaláson?</h2>
<ul><li><p><strong>Alacsonyabb bérleti díj:</strong> a díj visszaigazítása az épület aktuális kínálati szintjéhez.</p></li><li><p><strong>Bérleti díjmentes hónapok:</strong> a hosszabbítás első évében vagy az évfordulókon.</p></li><li><p><strong>Felújítási hozzájárulás:</strong> festés, szőnyegcsere, új tárgyalók vagy konyha a bérbeadó költségére, részben vagy egészben.</p></li><li><p><strong>Rugalmasabb futamidő:</strong> ötéves hosszabbításnál a harmadik év végén kilépési lehetőség. Az elmúlt egy-másfél évben egyre több bérbeadónál elérhető, alacsony kötbérrel vagy kötbér nélkül.</p></li><li><p><strong>Hosszabb futamidő nagyobb hozzájárulásért:</strong> aki öt helyett hét évre köteleződik el, annak a bérbeadók lényegesen magasabb hozzájárulást adnak.</p></li><li><p><strong>Előbérleti jog:</strong> a szomszédos területre, ha a cég növekedésre számít.</p></li></ul>
<h2>Hogyan zajlik?</h2>
<ol><li><p><strong>Felmérés.</strong> Átnézzük a meglévő szerződést: a lejáratot, a felmondási és hosszabbítási határidőket, az aktuális indexált díjat, az üzemeltetési díjat és a közös területi szorzót.</p></li><li><p><strong>Piaci összevetés.</strong> A 230 budapesti irodaház kínálatából megmutatjuk, mennyiért bérelhető ma hasonló iroda ugyanabban a házban és a környéken, és mibe kerülne a költözés.</p></li><li><p><strong>Alternatívák.</strong> Két-három valós költözési lehetőségre ajánlatot kérünk. A tárgyaláson ez a legerősebb érv, mert a bérbeadó látja, hogy a bérlőnek van hová mennie.</p></li><li><p><strong>Tárgyalás.</strong> A bérbeadóval a teljes csomagról tárgyalunk: díj, bérleti díjmentes időszak, hozzájárulás, futamidő, kilépési lehetőség.</p></li><li><p><strong>Szerződésmódosítás.</strong> A megállapodást a bérleti szerződés módosítása rögzíti, a jogi véglegesítést a bérlő ügyvédje végzi.</p></li></ol>
<h2>Mikor érdemes elkezdeni?</h2>
<p>Irodamérettől függően 6–12 hónappal a lejárat előtt. A költözés csak akkor valós alternatíva, ha van rá idő: egy új iroda kiválasztása, megtervezése és kialakítása önmagában 4–6 hónap. Aki 3 hónappal a lejárat előtt kezd tárgyalni, annál a bérbeadó tudja, hogy már nem tud elköltözni, vagy nem is akar, és ehhez igazítja az ajánlatát. Érdemes a szerződésben megnézni a hosszabbítási, illetve felmondási opció bejelentési határidejét is, mert az sokszor 6–12 hónappal a lejárat előtt már érvénybe lép.</p>
<h2>Kinek éri meg?</h2>
<p>Annak a cégnek, amely elégedett az irodájával és a helyszínnel, de három-öt éve szerződött, és azóta a díja az indexálás miatt jelentősebben megemelkedett, esetleg bővülni szeretne, vagy a bérleményben módosításokat kíván eszközölni. A megtakarítás a terület méretével arányos: egy 500 m²-es irodánál négyzetméterenként 1,5–2 EUR effektív engedmény évi 9 000–12 000 EUR-t jelent, öt év alatt ez akár 60 000 EUR-t is jelenthet.</p>
<p>Ha az összevetésből az derül ki, hogy a költözés a jobb megoldás, az <a href="/irodakereses">irodakeresést</a> is mi vezetjük. Azt a szolgáltatást a bérbeadó fizeti, a bérlőnek díjmentes.</p>
<blockquote><p>„Öt év alatt az indexálás miatt jóval megemelkedik a kiinduló bérleti díj. A bérbeadónak kedvezőbb, ha enged a meglévő díjból, mint ha a bérlő elmenne: az üresedés miatt hónapok esnének ki, utána pedig egy új bérlőnek a mostani díjakból kellene kedvezményt adnia, és az iroda kialakításának nagy részét is magára vállalnia.”</p><p>Fekete Richárd, ügyvezető, PSG Irodaházak</p></blockquote>
HTML,
                'cta' => '<p>Küldd el a szerződésed lejáratának dátumát, a bérelt terület méretét és a jelenlegi díjat, és megmondjuk, mekkora megtakarítás reális. Az aktuális piaci szinteket az <a href="/budapest/irodaberleti-dijak">irodabérleti díjak Budapesten</a> oldalon alpiaconként közöljük.</p>',
                'faqs' => [
                    ['question' => 'Mennyibe kerül a szerződés újratárgyalása?', 'answer' => 'Sikerdíjas szolgáltatás: a díj az elért megtakarítás meghatározott százaléka, és csak eredmény esetén fizetendő. A pontos mértéket a megbízási szerződés rögzíti.'],
                    ['question' => 'Mikor kell elkezdeni az újratárgyalást?', 'answer' => 'Célszerű már 9–12 hónappal a bérleti szerződés lejárata előtt, hogy a költözés még valós alternatíva legyen.'],
                    ['question' => 'Megromlik a viszony a bérbeadóval, ha tanácsadó tárgyal?', 'answer' => 'Nem. A bérbeadók és a megbízott képviselőik naponta tárgyalnak közvetítőkkel, ez a piacon megszokott gyakorlat.'],
                    ['question' => 'Mi történik, ha a bérbeadó nem enged?', 'answer' => 'Akkor a bekért ajánlatok alapján a költözés is mérlegelhető, és az irodakeresést végigvisszük. A döntés mindig a bérlőé.'],
                    ['question' => 'Mekkora irodánál éri meg?', 'answer' => 'A megtakarítás a területtel arányos, ezért jellemzően néhány száz négyzetméter fölött ad érdemi összeget. Kisebb irodánál is megnézzük a szerződést, és megmondjuk, van-e benne tartalék.'],
                    ['question' => 'Csak a díjról lehet tárgyalni?', 'answer' => 'Nem. A bérleti díjmentes hónapok, a felújítási hozzájárulás, a kilépési lehetőség és az előbérleti jog sokszor többet ér, mint a díjcsökkentés.'],
                ],
            ],
            [
                'key' => 'office-search',
                'headline' => 'Irodakeresés Budapesten: így dolgozunk, öt esettanulmánnyal',
                'short_title' => 'Irodakeresés Budapesten',
                'meta_title' => 'Irodakeresés Budapesten: folyamat és esettanulmányok | PSG Irodaházak',
                'meta_description' => 'Irodakeresés Budapesten 230 irodaház kínálatából, a bérlőnek díjmentesen: igényfelmérés, bejárások, ültetési terv, tárgyalás. Öt esettanulmánnyal.',
                'link_label' => null,
                'published_on' => '2026-12-09',
                'last_updated_on' => '2026-12-09',
                'body' => <<<'HTML'
<p>Az irodakeresés nálunk az igényfelméréstől a bérleti szerződés aláírásáig tart: kiszámoljuk a szükséges területet, a 230 budapesti irodaház kínálatából ajánlatot küldünk, megszervezzük a bejárásokat, ültetési tervet készíttetünk, és letárgyaljuk a feltételeket. A szolgáltatás a bérlőnek díjmentes, a jutalékot a bérbeadó fizeti. Kiépített iroda esetén a folyamat 2–3 hónap, átépítéssel 6–9 hónap.</p>
<h2>A folyamat hat lépésben</h2>
<ol><li><p><strong>Igényfelmérés.</strong> Létszám, munkarend, tárgyalók, növekedési terv, költségkeret, helyszín, és a költözés tervezett időpontja. Ebből számoljuk ki a területet; a számítás menetét a <a href="/hany-negyzetmeter-iroda-kell-egy-fore">hány négyzetméter kell egy főre</a> oldalon mutatjuk be.</p></li><li><p><strong>Ajánlat 24 órán belül.</strong> A teljes budapesti kínálatból kiválasztjuk azokat az irodákat, amelyek méretben, díjban és időzítésben megfelelnek.</p></li><li><p><strong>Bejárások.</strong> Az öt-hat legjobb lehetőséget egy vagy két alkalommal, közösen nézzük meg.</p></li><li><p><strong>Hivatalos ajánlatok.</strong> A kiválasztott irodákra írásos bérleti ajánlatot kérünk a bérbeadóktól.</p></li><li><p><strong>Ültetési terv.</strong> A két-három rövidlistás irodára ültetési terv készül, hogy látszódjon, hogyan fér el a cég, és mennyi átépítés kell.</p></li><li><p><strong>Tárgyalás és szerződés.</strong> A befutó épületnél a teljes csomagról tárgyalunk: bérleti díj, bérleti díjmentes hónapok, kialakítási hozzájárulás, futamidő, kilépési lehetőség, költségviselés.</p></li></ol>
<h2>Mennyi ideig tart?</h2>
<p>A leggyakoribb tévedés, hogy a cég két-három hónappal a költözés előtt kezd keresni. Ha az irodát át kell építeni, a kiválasztás, az ajánlatkérés, a tervezés, a költségbecslés, a szerződés letárgyalása, a kivitelező kiválasztása, az anyagrendelés és a kivitelezés együtt általában 4–6 hónap. Ha a határidő rövid, csak olyan irodát ajánlunk, amely a jelenlegi állapotában vagy kisebb módosítással beköltözhető. Nagyobb, 1 000 m² fölötti igénynél a keresést érdemes a jelenlegi szerződés lejárata előtt legalább egy évvel elindítani.</p>
<h2>Mit tárgyalunk ki a bérlőnek?</h2>
<ul><li><p>Az első ajánlathoz képest több bérleti díjmentes hónapot.</p></li><li><p>Magasabb kialakítási hozzájárulást, és a standard kialakításon felüli tételeket, például üvegfalakat vagy konyhát.</p></li><li><p>Ötéves szerződésnél kilépési lehetőséget a harmadik év végén, alacsony kötbérrel vagy kötbér nélkül.</p></li><li><p>Előbérleti jogot a szomszédos területre, ha a cég növekedésre számít.</p></li><li><p>Hét éves elköteleződésnél lényegesen magasabb hozzájárulást, ha a kialakítás költsége magas.</p></li></ul>
<h2>Esettanulmányok</h2>
<h3>Netlock: 4 780 m² a <a href="/kiado-iroda/hungaria-center">Hungária Centerben</a> (2019)</h3>
<p>A cég a teljes budapesti központját költöztette, 4 500 m² fölötti, egybefüggő, többszintes területre. Ekkora szabad terület Budapesten kevés házban érhető el, ezért a rövidlistát az szabta meg, hol vállalja a bérbeadó határidőre a kialakítást, és mely irodaház volt közel az anyacég központjához. A Netlock a Hungária Centerben 4 780 m²-t bérelt, ez a PSG Irodaházak eddigi legnagyobb bérbeadása.</p>
<h3>Gasztvitál Szolgáltató: 1 550 m² az <a href="/kiado-iroda/olympia-irodahaz">Olympia irodaházban</a></h3>
<p><img src="/storage/references/01KT1J2HRD30S0X7ND92R60E6X.png" alt="Gasztvitál logó"></p>
<p>A cég egy szűken meghatározott környéken keresett új irodát. A pontos előszűrés után két épületet tekintettek meg személyesen, és az egyikben, az Olympia irodaházban 1 550 m²-re írtak alá. A költözéshez az új bútorok beszerzésében is segítettünk.</p>
<h3>Electron Holding Zrt.: közel 2 000 m² a <a href="/kiado-iroda/margit-palace">Margit Palace-ban</a></h3>
<p><img src="/storage/references/electron.jpg" alt="Electron Holding logó"></p>
<p>A cég eredetileg 1 000 m² körüli irodát keresett. A kiválasztott budai épület annyira megfelelt, hogy a társcégeiket is ide hívták, így a bérlemény közel 2 000 m²-re nőtt. A tranzakció az ekkora területeknél szokásosnál gyorsabban zárult.</p>
<h3>Httpool by Aleph: belvárosi iroda két és fél hónap alatt (2026)</h3>
<p><img src="/storage/references/01M2N144J0F3Z4G0P0VFW7F35Q.jpg" alt="Httpool by Aleph logó"></p>
<p>A megkeresés 2026. augusztus közepén érkezett: A kategóriás belvárosi iroda, 250–300 m², beköltözés legkésőbb november elején, lehetőleg egyéves futamidővel. Szinte minden szóba jöhető belvárosi házat végigjártunk, de egyéves szerződést vagy egy év utáni kilépést egyik bérbeadó sem vállalt. A megoldást a <a href="/kiado-iroda/bank-center">Bank Centerben</a> találtuk meg, egy olyan irodával, amelyet nem kellett átépíteni, csak festeni és kisebb módosításokat végezni. A cég elfogadta a hosszabb futamidőt, és november elején beköltözött.</p>
<blockquote><p>„Nagyon hálásak vagyunk Ricsinek a kitartásáért és a profizmusáért! Egyedi elvárásokkal vágtunk bele a keresésbe, és a belső döntéseink sem mindig születtek meg zökkenőmentesen, de ő végig kézben tartotta a folyamatot. Az utolsó utáni pillanatban sikerült megtalálnunk a tökéletes új irodánkat a Bank Centerben, amiért nem tudunk elég köszönetet mondani! Ricsi igazi problémamegoldó – nyugodt szívvel ajánljuk mindenkinek, aki megbízható szakembert keres az ingatlanpiacon!”</p><p>Zeitler Adrienn, Regional Business Administration Manager, Httpool by ALEPH</p></blockquote>
<h3><a href="/kiado-iroda/terrapark-next">Terrapark Next</a>, A épület: 10 000 m² eladása két és fél hónap alatt</h3>
<p>Ez nem bérbeadás, hanem értékesítés volt: a budaörsi irodaház eladása. Egy ekkora épület adásvétele jellemzően 6–9 hónap. Amikor a megbízást megkaptuk, két másik komoly érdeklődő már tárgyalt a tulajdonossal, az általunk hozott vevő mégis két és fél hónap alatt zárta az ügyletet.</p>
<h2>Mekkora cégeknek dolgozunk?</h2>
<p>A megkeresések többsége 250–400 m² közötti irodára szól, de a fenti példák mutatják, hogy 250 m²-től közel 5 000 m²-ig vezetünk költözéseket. A néhány fős, 30–40 m²-es igényekre a szolgáltatott irodák kínálatából ajánlunk; hogy melyik típus kinek való, azt a <a href="/szolgaltatott-vagy-hagyomanyos-iroda">szolgáltatott vagy hagyományos iroda</a> oldalon hasonlítjuk össze.</p>
<blockquote><p>„Mindig az igények pontos felmérése az első. Előfordul, hogy a cég nem a létszámához illő méretű irodát keres, vagy két hónap múlva költözne, miközben egy iroda kialakítása önmagában négy-hat hónap. Ha minden információ megvan, ajánlatokat küldök, megszervezem a bejárásokat, a kiválasztott irodákra bekérem a hivatalos ajánlatokat, két-három rövidlistás házra elkészül az ültetési terv, és a befutóra elkezdődik a tárgyalás.”</p><p>Fekete Richárd, ügyvezető, PSG Irodaházak</p></blockquote>
HTML,
                'cta' => '<p>Írd meg a létszámot, a keresett környéket és a költözés tervezett időpontját, és 24 órán belül ajánlatot küldünk. Ha a jelenlegi irodádban maradnál jobb feltételekkel, a <a href="/berleti-szerzodes-ujratargyalas">bérleti szerződés újratárgyalása</a> a megfelelő szolgáltatás.</p>',
                'faqs' => [
                    ['question' => 'Mennyibe kerül az irodakeresés a bérlőnek?', 'answer' => 'Semmibe. A közvetítői jutalékot a bérbeadó fizeti, a bérlőnek a szolgáltatás díjmentes.'],
                    ['question' => 'Mennyi idő alatt lehet irodát találni és beköltözni?', 'answer' => 'Kiépített, kisebb módosítással beköltözhető irodánál 2–3 hónap. Ha átépítés kell, a kialakítás önmagában 4–6 hónap, így a teljes folyamat 6–9 hónap.'],
                    ['question' => 'Hány irodát kell megnézni?', 'answer' => 'Jó előszűrés után öt-hat bejárás elég. Volt ügyfelünk, aki két megtekintés után írt alá 1 550 m²-re.'],
                    ['question' => 'Lehet egy évre irodát bérelni A kategóriás házban?', 'answer' => 'Ritkán. A legtöbb A kategóriás irodaház 3 vagy 5 éves szerződést vár el. Egyéves futamidő a szolgáltatott irodáknál érhető el, és néhány olyan házban, ahol a bérbeadó nem vállal átépítést.'],
                    ['question' => 'Segítetek a kialakításban és a bútorozásban is?', 'answer' => 'Igen. Az ültetési terv a folyamat része, a kivitelezésben és a bútorbeszerzésben partnereinkkel segítünk.'],
                    ['question' => 'Mi a különbség az irodakeresés és a bérlőképviselet között?', 'answer' => 'Irodakeresésnél a bérbeadó fizeti a jutalékot. Bérlőképviseletnél a bérlő ad megbízást és ő fizet; nálunk ez jellemzően a meglévő szerződés újratárgyalását jelenti.'],
                ],
            ],
            [
                'key' => 'serviced-or-traditional-office',
                'headline' => 'Szolgáltatott vagy hagyományos iroda? Költségek, futamidő és a 12–15 fős határ',
                'short_title' => 'Szolgáltatott vagy hagyományos iroda',
                'meta_title' => 'Szolgáltatott vagy hagyományos iroda? Összehasonlítás | PSG Irodaházak',
                'meta_description' => 'Szolgáltatott iroda 220–550 EUR/fő/hó csomagáron, vagy hagyományos bérlet négyzetméterdíjjal? Költségek, futamidő, és miért 12–15 főnél fordul a mérleg.',
                'link_label' => null,
                'published_on' => '2026-12-09',
                'last_updated_on' => '2026-12-09',
                'body' => <<<'HTML'
<p>A szolgáltatott iroda bútorozott, azonnal beköltözhető, és munkaállomásonként fizetsz érte: Budapesten 220–550 EUR/fő/hó, amiben minden költség benne van. A hagyományos irodabérletnél négyzetméter után fizetsz, jellemzően 12–28 EUR/m²/hó bérleti díjat és külön üzemeltetési díjat, 3–5 éves szerződéssel, saját kialakítással. Tapasztalatunk szerint 12–15 fő fölött a hagyományos bérlet a kedvezőbb, ha a cég legalább három évre el tud köteleződni.</p>
<h2>A két típus egymás mellett</h2>
<table><thead><tr><th>Szempont</th><th>Szolgáltatott iroda</th><th>Hagyományos irodabérlet</th></tr></thead><tbody><tr><th>Árazás</th><td>220–550 EUR/fő/hó, csomagár</td><td>jellemzően 12–28 EUR/m²/hó, a tipikus érték 15,5 EUR</td></tr><tr><th>Üzemeltetési díj</th><td>a csomagár tartalmazza</td><td>külön, a középérték 2 500 HUF/m²/hó</td></tr><tr><th>Bútor, internet, recepció, takarítás</th><td>a csomagár tartalmazza</td><td>a bérlő szervezi és fizeti</td></tr><tr><th>Kialakítás</th><td>nincs, kész irodába költözöl</td><td>600–800 EUR/m², a bérbeadó hozzájárulásával</td></tr><tr><th>Futamidő</th><td>havi vagy éves</td><td>jellemzően 3 vagy 5 év</td></tr><tr><th>Beköltözés</th><td>néhány nap</td><td>kiépített irodánál 2–3 hónap, átépítéssel 6–9 hónap</td></tr><tr><th>Biztosíték</th><td>szolgáltatónként eltér, jellemzően 1–2 havi díj</td><td>3–6 havi bérleti és üzemeltetési díj</td></tr><tr><th>Bővülés, szűkülés</th><td>akár 1–2 hónap után</td><td>előbérleti joggal vagy szerződésmódosítással</td></tr><tr><th>Arculat, saját tárgyaló, szerverszoba</th><td>korlátozott</td><td>teljesen egyedi</td></tr></tbody></table>
<p><small>Forrás: a PSG Irodaházak irodaház-adatlapjai, 2026. december. Minden díj nettó.</small></p>
<h2>Számoljunk: 12 fős cég</h2>
<p>Szolgáltatott irodában 12 munkaállomás 350 EUR-s díjjal havi 4 200 EUR. Ebben benne van az üzemeltetés, a bútor, az internet, a recepció, a takarítás és a tárgyalóhasználat egy része. Egyszeri költség szinte nincs.</p>
<p>Hagyományos bérletben 12 főre nagyjából 120 m² kell. A 8%-os közös területi szorzóval ez 130 fizetett négyzetméter; 15 EUR/m²/hó díjjal havi 1 950 EUR bérleti díj, 2 400 HUF/m²/hó üzemeltetési díjjal további 312 000 HUF. Ehhez jön az internet, a takarítás és a villamos energia. A havi költség így is érezhetően a csomagár alatt marad, de három egyszeri tétellel kell számolni: a kialakítás bérlőre jutó része, a bútor és a 3–6 havi biztosíték.</p>
<p>Tapasztalatunk szerint ezek az egyszeri költségek a havi különbözetből nagyjából három év alatt térülnek meg. Ezért mondjuk, hogy a határ 12–15 fő és három év: alatta a szolgáltatott iroda, fölötte a hagyományos bérlet jön ki jobban.</p>
<h2>Mikor jobb a szolgáltatott iroda?</h2>
<ul><li><p>Ha a csapat 10–12 főnél kisebb.</p></li><li><p>Ha a cég jövője 2–3 évre sem tervezhető, és nem tud hosszabb szerződést vállalni.</p></li><li><p>Ha néhány héten belül költözni kell.</p></li><li><p>Ha projektirodára, átmeneti megoldásra vagy egy külföldi cég első budapesti irodájára van szükség.</p></li><li><p>Ha a cég nem akar tőkét lekötni kialakításban és bútorban.</p></li></ul>
<p>Az utóbbi években már 30–40 fős cégek is választanak szolgáltatott irodát, éppen a tervezhetetlenség miatt: szinte egy laptoppal lehet beköltözni, nem kell kivárni a kialakítást, néhány hónap után lehet bővülni, és ha a létszám csökken, egy-két iroda visszaadható.</p>
<h2>Mikor jobb a hagyományos bérlet?</h2>
<ul><li><p>Ha a cég 12–15 főnél nagyobb, és legalább három évre tervez.</p></li><li><p>Ha saját arculat, saját tárgyalók, szerverszoba vagy ügyféltér kell.</p></li><li><p>Ha fontos, hogy az iroda a cég saját, zárt területe legyen.</p></li><li><p>Ha a négyzetméterre vetített költség hosszú távon számít.</p></li></ul>
<p>Egy korlátot érdemes ismerni: az A kategóriás irodaházakban kevés a 150 m² alatti kiadó terület, ezért a 12–20 fős cégek választéka szűkebb, mint egy 250–300 m²-t kereső bérlőé.</p>
<h2>A leggyakoribb helyzet: saját kialakítású iroda, de csak 1–2 évre</h2>
<p>Sokan úgy keresnek, hogy modern, a saját elképzelésük szerint kialakított irodát szeretnének, de csak egy-két évre írnának alá. Ez a kettő együtt nem működik: a kialakítás költsége ma olyan magas, hogy három év alatt éppen megtérül, ezért a legtöbb bérbeadó három évnél rövidebb időre nem is szerződik. Két járható út van. Az egyik egy meglévő állapotú iroda tisztasági festéssel és szőnyegtisztítással. A másik egy szolgáltatott iroda átmenetileg, és amikor már látszik a cég iránya és a pénzügyi helyzete, egy 3–5 éves hagyományos szerződés.</p>
<blockquote><p>„A legtöbb kkv a szolgáltatott irodából nő ki, és a második irodája már hagyományos bérlet. A váltás ideális pillanata az, amikor a létszám 12–15 fő fölé megy, és a következő három év tervezhető.”</p><p>Fekete Richárd, ügyvezető, PSG Irodaházak</p></blockquote>
HTML,
                'cta' => '<p>Mindkét típust közvetítjük, ezért azt ajánljuk, ami a létszámodhoz és az időtávodhoz illik. Nézd meg a <a href="/budapest/kiado-azonnali-szolgaltatott-irodak">szolgáltatott irodák kínálatát</a> vagy a <a href="/kiado-irodak">kiadó irodákat Budapesten</a>, a négyzetméterdíjakat pedig az <a href="/budapest/irodaberleti-dijak">irodabérleti díjak</a> oldalon találod alpiaconként.</p>',
                'faqs' => [
                    ['question' => 'Mennyibe kerül egy szolgáltatott iroda Budapesten?', 'answer' => '220–550 EUR/fő/hó. A csomagár tartalmazza az üzemeltetési díjat, a bútort, az internetet, a recepciót, a takarítást és a tárgyalóhasználat egy részét.'],
                    ['question' => 'Hány főtől éri meg a hagyományos irodabérlet?', 'answer' => '12–15 fő fölött, ha a cég legalább három évre el tud köteleződni.'],
                    ['question' => 'Mennyi a minimum futamidő a két típusnál?', 'answer' => 'Szolgáltatott irodánál havi vagy éves szerződés a jellemző. Hagyományos irodaházban 3 vagy 5 év.'],
                    ['question' => 'Van üzemeltetési díj a szolgáltatott irodánál?', 'answer' => 'Külön nincs, a csomagár tartalmazza.'],
                    ['question' => 'Mekkora a legkisebb hagyományos iroda egy A kategóriás házban?', 'answer' => 'A kínálat 80–100 m²-től indul, de 150 m² alatt kevés a kiadó terület. A minimum kiadó terület középértéke az adatlapjainkon 268 m².'],
                    ['question' => 'Át lehet térni szolgáltatott irodából hagyományosba?', 'answer' => 'Igen, ez a leggyakoribb út. A rövid felmondási idő miatt a váltás jól időzíthető az új iroda kialakításának elkészültéhez.'],
                ],
            ],
            [
                'key' => 'office-space-per-person',
                'headline' => 'Hány négyzetméter iroda kell egy főre? Kalkuláció 10, 20, 50 és 100 fős cégre',
                'short_title' => 'Hány négyzetméter iroda kell egy főre?',
                'meta_title' => 'Hány négyzetméter iroda kell egy főre? Kalkuláció | PSG Irodaházak',
                'meta_description' => 'Egy főre 8–10 m² irodaterület kell a tárgyalókkal és a közös terekkel együtt. Kalkuláció 10, 20, 50 és 100 főre, közös területi szorzóval és havi díjjal.',
                'link_label' => null,
                'published_on' => '2026-12-09',
                'last_updated_on' => '2026-12-09',
                'body' => <<<'HTML'
<p>Hagyományos munkarendben egy főre 8–10 m² irodaterülettel érdemes számolni, és ez már tartalmazza a tárgyalókat, a konyhát és a közös tereket is. Egy 10 fős cégnek így 80–100 m², egy 20 fősnek 160–200 m², egy 50 fősnek 400–500 m², egy 100 fősnek 800–1 000 m² kell. A fizetett terület ennél 5–10%-kal nagyobb, mert a bérleti díjat a közös területi szorzóval növelt területre számolják.</p>
<h2>Kalkuláció létszám szerint</h2>
<table><thead><tr><th>Létszám</th><th>Szükséges terület (8–10 m²/fő)</th><th>Megosztott asztalokkal, heti 2–3 irodai nappal</th><th>Fizetett terület 7,2%-os szorzóval</th></tr></thead><tbody><tr><th>10 fő</th><td>80–100 m²</td><td>40–50 m²</td><td>86–107 m²</td></tr><tr><th>20 fő</th><td>160–200 m²</td><td>80–100 m²</td><td>172–214 m²</td></tr><tr><th>50 fő</th><td>400–500 m²</td><td>200–250 m²</td><td>429–536 m²</td></tr><tr><th>100 fő</th><td>800–1 000 m²</td><td>400–500 m²</td><td>858–1 072 m²</td></tr></tbody></table>
<p><small>A 8–10 m²/fő a kiegészítő funkciókkal (tárgyalók, konyha, közös terek) együtt értendő. A fizetett terület a hagyományos munkarendre számolt területből, a PSG Irodaházak adatlapjainak 7,2%-os közös területi szorzó-középértékével készült.</small></p>
<h2>Mitől függ, hogy 8 vagy 10 m²?</h2>
<p>Elsősorban a kialakítástól, de a légtechnikától is. Egyterű irodában a sáv alja, sok külön szobánál a teteje a reális, erősen cellás elrendezésnél pedig a 10 m² is kevés lehet. Egy 30 fős cégnek ezért általában 280–330 m² a megfelelő, a cellázottsági igénytől függően. A terület felső határát az ügyféltér, a közösségi tér, a szerverszoba, az irattár vagy a nagy tárgyalók iránti igény is megemeli.</p>
<h2>Hibrid munkarend és megosztott asztalok</h2>
<p>Ha a munkatársak hetente csak két-három napot töltenek az irodában, és nincs mindenkinek saját asztala, ugyanazon a területen akár kétszer annyian dolgozhatnak. Egy 500 m²-es iroda hagyományos munkarendben 50–60 főnek elég, megosztott asztalokkal 100–120 főnek is. Ehhez három feltétel kell: asztalfoglalási rend, a csapatok bent töltött napjainak elosztása a héten, és a szokásosnál több tárgyaló és csendes szoba, mert a bent töltött napok a megbeszélésekről szólnak.</p>
<h2>A közös területi szorzó: mennyi után fizetsz valójában?</h2>
<p>A bérleti díjat és az üzemeltetési díjat nem csak a saját irodád, hanem az előcsarnok, a folyosók és a liftelőterek arányos része után is fizeted. Ez a közös területi szorzó, Budapesten jellemzően 5–10%, az adatlapjaink középértéke 7,2%. Egy 500 m²-es iroda 8%-os szorzóval 540 fizetett négyzetméter. Ajánlatok összehasonlításakor ezért mindig a szorzóval növelt területtel számolj.</p>
<h2>Mennyibe kerül ez havonta?</h2>
<table><thead><tr><th>Létszám</th><th>Fizetett terület</th><th>Havi bérleti díj 15,5 EUR/m²/hó díjjal</th><th>Havi üzemeltetési díj 2 500 HUF/m²/hó díjjal</th></tr></thead><tbody><tr><th>10 fő</th><td>86–107 m²</td><td>1 330–1 660 EUR</td><td>215 000–268 000 HUF</td></tr><tr><th>20 fő</th><td>172–214 m²</td><td>2 670–3 320 EUR</td><td>430 000–535 000 HUF</td></tr><tr><th>50 fő</th><td>429–536 m²</td><td>6 650–8 310 EUR</td><td>1,07–1,34 millió HUF</td></tr><tr><th>100 fő</th><td>858–1 072 m²</td><td>13 300–16 620 EUR</td><td>2,15–2,68 millió HUF</td></tr></tbody></table>
<p><small>Tájékoztató számítás a budapesti kínálat tipikus bérleti díjával és az üzemeltetési díj középértékével. Minden díj nettó, a parkolás és a bérlemény saját fogyasztása nélkül.</small></p>
<p>A bérleti díj alpiaconként jelentősen eltér: a belvárosban 18, a Váci úton 15, Dél-Budán 14,5 EUR/m²/hó a középérték. A részletes sávokat az <a href="/budapest/irodaberleti-dijak">irodabérleti díjak Budapesten</a> oldalon találod.</p>
<h2>Három dolog, ami a számításból kimarad</h2>
<ul><li><p><strong>Növekedési tartalék.</strong> Egy 3–5 éves szerződésnél a tervezett létszámnövekedésre 10–15% szabad kapacitást érdemes hagyni, vagy előbérleti jogot kérni a szomszédos területre.</p></li><li><p><strong>Minimum kiadó terület.</strong> Az A kategóriás irodaházakban kevés a 150 m² alatti terület, a minimum kiadó terület középértéke 268 m². Egy 10–15 fős cégnek ezért sokszor a <a href="/szolgaltatott-vagy-hagyomanyos-iroda">szolgáltatott iroda</a> a reális alternatíva.</p></li><li><p><strong>Parkolás.</strong> Az irodaházak jellemzően 75–90 bérelt négyzetméterenként adnak egy parkolóhelyet. Egy 200 m²-es irodához így két-három hely jár, ami egy 17–20 fős csapatnak kevés lehet.</p></li></ul>
<blockquote><p>„Minden irodakeresés egy számítással kezdődik, nem egy bejárással. Először azt nézzük meg, hány fő, milyen munkarendben, hány tárgyalóval és mekkora tartalékkal dolgozik majd a cég, és ebből jön ki, hogy hány négyzetméterre van szüksége.”</p><p>Fekete Richárd, ügyvezető, PSG Irodaházak</p></blockquote>
HTML,
                'cta' => '<p>Írd meg a létszámot és a munkarendet, és kiszámoljuk, mekkora iroda kell, majd 24 órán belül ajánlatot küldünk a megfelelő méretű irodákra. A teljes kínálatot a <a href="/kiado-irodak">kiadó irodák Budapesten</a> oldalon böngészheted.</p>',
                'faqs' => [
                    ['question' => 'Hány négyzetméter iroda kell egy főre?', 'answer' => 'Hagyományos munkarendben 8–10 m², a tárgyalókkal, a konyhával és a közös terekkel együtt.'],
                    ['question' => 'Mekkora iroda kell 10 főre?', 'answer' => '80–100 m². A közös területi szorzóval ez 86–107 fizetett négyzetméter.'],
                    ['question' => 'Mekkora iroda kell 50 főre?', 'answer' => '400–500 m² hagyományos munkarendben. Megosztott asztalokkal és heti 2–3 irodai nappal 200–250 m² is elég lehet.'],
                    ['question' => 'Mennyivel kell kevesebb hely hibrid munkarendben?', 'answer' => 'Megosztott asztalokkal ugyanazon a területen akár kétszer annyi munkatárs dolgozhat, de több tárgyalóra és csendes szobára van szükség.'],
                    ['question' => 'Mi az a közös területi szorzó?', 'answer' => 'A közös területek (előcsarnok, folyosók, liftelőtér, lépcsőház) arányos része, amellyel a bérelt területet megnövelik. Budapesten jellemzően 5–10%, az adatlapjaink középértéke 7,2%.'],
                    ['question' => 'Hány parkolóhely jár egy irodához?', 'answer' => 'Jellemzően 75–90 bérelt négyzetméterenként egy. A parkolás külön díjas, 100–180 EUR/hely/hó.'],
                ],
            ],
        ];
    }
};
