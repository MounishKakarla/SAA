<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the gl_accounts table with the standard Dutch GBR (3-level)
 * and RGS (4-level) chart of accounts.
 *
 * Run against each company DB connection individually.
 */
class GlAccountSeeder extends Seeder
{
    public function run(string $connection = 'mysql'): void
    {
        DB::connection($connection)->table('gl_accounts')->truncate();

        DB::connection($connection)->table('gl_accounts')->insert(
            array_merge($this->gbrAccounts(), $this->rgsAccounts())
        );
    }

    // ─────────────────────────────────────────────────────────────────────────
    // GBR — Groot Boek Rekeningschema (3-level)
    // ─────────────────────────────────────────────────────────────────────────

    private function gbrAccounts(): array
    {
        $now = now();
        $accounts = [
            // ── Balans — Vaste Activa ─────────────────────────────────────
            ['0000', 'Immateriële vaste activa',       'Balans', 'Vaste activa',     null, 'GBR', 10],
            ['0100', 'Kosten van oprichting',          'Balans', 'Vaste activa',     null, 'GBR', 11],
            ['0200', 'Kosten van onderzoek',           'Balans', 'Vaste activa',     null, 'GBR', 12],
            ['0300', 'Goodwill',                       'Balans', 'Vaste activa',     null, 'GBR', 13],
            ['0400', 'Materiële vaste activa',         'Balans', 'Vaste activa',     null, 'GBR', 14],
            ['0500', 'Bedrijfsgebouwen',               'Balans', 'Vaste activa',     null, 'GBR', 15],
            ['0600', 'Machines en installaties',       'Balans', 'Vaste activa',     null, 'GBR', 16],
            ['0700', 'Inventaris',                     'Balans', 'Vaste activa',     null, 'GBR', 17],
            ['0800', 'Autos en transportmiddelen',     'Balans', 'Vaste activa',     null, 'GBR', 18],
            ['0900', 'Financiële vaste activa',        'Balans', 'Vaste activa',     null, 'GBR', 19],
            ['0950', 'Deelnemingen',                   'Balans', 'Vaste activa',     null, 'GBR', 20],

            // ── Balans — Vlottende Activa ──────────────────────────────────
            ['1000', 'Voorraden',                      'Balans', 'Vlottende activa', null, 'GBR', 30],
            ['1100', 'Handelsgoederen',                'Balans', 'Vlottende activa', null, 'GBR', 31],
            ['1200', 'Debiteuren',                     'Balans', 'Vlottende activa', null, 'GBR', 32],
            ['1250', 'Overige vorderingen',            'Balans', 'Vlottende activa', null, 'GBR', 33],
            ['1300', 'Te vorderen BTW',                'Balans', 'Vlottende activa', null, 'GBR', 34],
            ['1400', 'Te vorderen VPB',                'Balans', 'Vlottende activa', null, 'GBR', 35],
            ['1500', 'Overlopende activa',             'Balans', 'Vlottende activa', null, 'GBR', 36],
            ['1800', 'Liquide middelen',               'Balans', 'Vlottende activa', null, 'GBR', 37],
            ['1810', 'Kas',                            'Balans', 'Vlottende activa', null, 'GBR', 38],
            ['1820', 'Bank',                           'Balans', 'Vlottende activa', null, 'GBR', 39],
            ['1830', 'Kruisposten',                    'Balans', 'Vlottende activa', null, 'GBR', 40],

            // ── Balans — Eigen Vermogen ───────────────────────────────────
            ['2000', 'Geplaatst kapitaal',             'Balans', 'Eigen vermogen',   null, 'GBR', 50],
            ['2100', 'Agio',                           'Balans', 'Eigen vermogen',   null, 'GBR', 51],
            ['2200', 'Algemene reserve',               'Balans', 'Eigen vermogen',   null, 'GBR', 52],
            ['2300', 'Onverdeeld resultaat',           'Balans', 'Eigen vermogen',   null, 'GBR', 53],

            // ── Balans — Vreemd Vermogen Lang ────────────────────────────
            ['2500', 'Langlopende schulden',           'Balans', 'Vreemd vermogen lang', null, 'GBR', 60],
            ['2600', 'Hypothecaire leningen',          'Balans', 'Vreemd vermogen lang', null, 'GBR', 61],
            ['2700', 'Obligaties',                     'Balans', 'Vreemd vermogen lang', null, 'GBR', 62],
            ['2800', 'Voorzieningen',                  'Balans', 'Vreemd vermogen lang', null, 'GBR', 63],
            ['2850', 'Pensioenvoorzieningen',          'Balans', 'Vreemd vermogen lang', null, 'GBR', 64],

            // ── Balans — Vreemd Vermogen Kort ────────────────────────────
            ['3000', 'Crediteuren',                    'Balans', 'Vreemd vermogen kort', null, 'GBR', 70],
            ['3100', 'Te betalen BTW',                 'Balans', 'Vreemd vermogen kort', null, 'GBR', 71],
            ['3110', 'BTW hoog 21%',                   'Balans', 'Vreemd vermogen kort', null, 'GBR', 72],
            ['3120', 'BTW laag 9%',                    'Balans', 'Vreemd vermogen kort', null, 'GBR', 73],
            ['3200', 'Te betalen loonbelasting',       'Balans', 'Vreemd vermogen kort', null, 'GBR', 74],
            ['3300', 'Te betalen VPB',                 'Balans', 'Vreemd vermogen kort', null, 'GBR', 75],
            ['3400', 'Overlopende passiva',            'Balans', 'Vreemd vermogen kort', null, 'GBR', 76],
            ['3500', 'Kortlopende leningen',           'Balans', 'Vreemd vermogen kort', null, 'GBR', 77],
            ['3600', 'Rekening-courant bank',          'Balans', 'Vreemd vermogen kort', null, 'GBR', 78],

            // ── Resultatenrekening — Opbrengsten ──────────────────────────
            ['4000', 'Netto-omzet',                    'Resultatenrekening', 'Opbrengsten', null, 'GBR', 100],
            ['4010', 'Omzet producten',                'Resultatenrekening', 'Opbrengsten', null, 'GBR', 101],
            ['4020', 'Omzet diensten',                 'Resultatenrekening', 'Opbrengsten', null, 'GBR', 102],
            ['4030', 'Omzet projecten',                'Resultatenrekening', 'Opbrengsten', null, 'GBR', 103],
            ['4100', 'Overige opbrengsten',            'Resultatenrekening', 'Opbrengsten', null, 'GBR', 104],
            ['4200', 'Subsidies',                      'Resultatenrekening', 'Opbrengsten', null, 'GBR', 105],

            // ── Resultatenrekening — Inkoopwaarde ─────────────────────────
            ['5000', 'Inkoopwaarde omzet',             'Resultatenrekening', 'Inkoopwaarde', null, 'GBR', 110],
            ['5100', 'Inkoop handelsgoederen',         'Resultatenrekening', 'Inkoopwaarde', null, 'GBR', 111],
            ['5200', 'Inkoopkosten',                   'Resultatenrekening', 'Inkoopwaarde', null, 'GBR', 112],
            ['5300', 'Wijziging voorraad',             'Resultatenrekening', 'Inkoopwaarde', null, 'GBR', 113],

            // ── Resultatenrekening — Personeelskosten ─────────────────────
            ['6000', 'Salarissen',                     'Resultatenrekening', 'Personeelskosten', null, 'GBR', 120],
            ['6050', 'Sociale lasten',                 'Resultatenrekening', 'Personeelskosten', null, 'GBR', 121],
            ['6100', 'Pensioenpremies',                'Resultatenrekening', 'Personeelskosten', null, 'GBR', 122],
            ['6150', 'Overige personeelskosten',       'Resultatenrekening', 'Personeelskosten', null, 'GBR', 123],

            // ── Resultatenrekening — Afschrijvingen ──────────────────────
            ['6300', 'Afschrijvingen immaterieel',     'Resultatenrekening', 'Afschrijvingen', null, 'GBR', 130],
            ['6310', 'Afschrijvingen materieel',       'Resultatenrekening', 'Afschrijvingen', null, 'GBR', 131],

            // ── Resultatenrekening — Overige Bedrijfskosten ───────────────
            ['7000', 'Huisvestingskosten',             'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 140],
            ['7100', 'Huur bedrijfspand',              'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 141],
            ['7200', 'Verkoopkosten',                  'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 142],
            ['7300', 'Marketing en reclame',           'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 143],
            ['7400', 'Administratiekosten',            'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 144],
            ['7500', 'Automatiseringskosten',          'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 145],
            ['7600', 'Reiskosten',                     'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 146],
            ['7700', 'Representatiekosten',            'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 147],
            ['7800', 'Verzekeringskosten',             'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 148],
            ['7900', 'Overige kosten',                 'Resultatenrekening', 'Overige bedrijfskosten', null, 'GBR', 149],

            // ── Resultatenrekening — Financiële Baten/Lasten ─────────────
            ['8000', 'Rentebaten',                     'Resultatenrekening', 'Financieel', null, 'GBR', 160],
            ['8100', 'Rentelasten',                    'Resultatenrekening', 'Financieel', null, 'GBR', 161],
            ['8200', 'Koersresultaten',                'Resultatenrekening', 'Financieel', null, 'GBR', 162],
            ['8300', 'Resultaat deelnemingen',         'Resultatenrekening', 'Financieel', null, 'GBR', 163],

            // ── Resultatenrekening — Belastingen ─────────────────────────
            ['8900', 'Vennootschapsbelasting',         'Resultatenrekening', 'Belastingen', null, 'GBR', 170],
            ['8910', 'Te betalen VPB',                 'Resultatenrekening', 'Belastingen', null, 'GBR', 171],
        ];

        return array_map(fn($a) => [
            'code'           => $a[0],
            'name'           => $a[1],
            'category'       => $a[2],
            'subcategory'    => $a[3],
            'sub_subcategory'=> $a[4],
            'standard'       => $a[5],
            'sort_order'     => $a[6],
            'created_at'     => $now,
            'updated_at'     => $now,
        ], $accounts);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // RGS — Referentie Grootboekschema (4-level)
    // ─────────────────────────────────────────────────────────────────────────

    private function rgsAccounts(): array
    {
        $now = now();
        $accounts = [
            // ── Balans — Vaste activa — Immateriële vaste activa ──────────
            ['BIvavi', 'Immateriële vaste activa',      'Balans', 'Vaste activa', 'Immaterieel', 'RGS', 10],
            ['BIvavk', 'Kosten van oprichting',         'Balans', 'Vaste activa', 'Immaterieel', 'RGS', 11],
            ['BIvavg', 'Goodwill',                      'Balans', 'Vaste activa', 'Immaterieel', 'RGS', 12],
            ['BIvaoc', 'Overige immateriële activa',    'Balans', 'Vaste activa', 'Immaterieel', 'RGS', 13],

            // ── Balans — Vaste activa — Materiële vaste activa ───────────
            ['BMvamg', 'Materiële vaste activa',        'Balans', 'Vaste activa', 'Materieel',   'RGS', 20],
            ['BMvagb', 'Bedrijfsgebouwen',              'Balans', 'Vaste activa', 'Materieel',   'RGS', 21],
            ['BMvami', 'Machines en installaties',      'Balans', 'Vaste activa', 'Materieel',   'RGS', 22],
            ['BMvain', 'Inventaris',                    'Balans', 'Vaste activa', 'Materieel',   'RGS', 23],
            ['BMvaat', 'Autos en transportmiddelen',    'Balans', 'Vaste activa', 'Materieel',   'RGS', 24],

            // ── Balans — Vlottende activa — Voorraden ────────────────────
            ['BVlaVG', 'Voorraden handelsgoederen',    'Balans', 'Vlottende activa', 'Voorraden', 'RGS', 40],
            ['BVlaVH', 'Halffabricaten',               'Balans', 'Vlottende activa', 'Voorraden', 'RGS', 41],
            ['BVlaVE', 'Eindproducten',                'Balans', 'Vlottende activa', 'Voorraden', 'RGS', 42],

            // ── Balans — Vlottende activa — Vorderingen ──────────────────
            ['BVlaVo', 'Debiteuren',                   'Balans', 'Vlottende activa', 'Vorderingen', 'RGS', 50],
            ['BVlaVb', 'Te vorderen BTW',              'Balans', 'Vlottende activa', 'Vorderingen', 'RGS', 51],
            ['BVlaVp', 'Te vorderen VPB',              'Balans', 'Vlottende activa', 'Vorderingen', 'RGS', 52],
            ['BVlaOv', 'Overige vorderingen',          'Balans', 'Vlottende activa', 'Vorderingen', 'RGS', 53],
            ['BVlaOa', 'Overlopende activa',           'Balans', 'Vlottende activa', 'Vorderingen', 'RGS', 54],

            // ── Balans — Vlottende activa — Liquide middelen ──────────────
            ['BVlaLk', 'Kas',                          'Balans', 'Vlottende activa', 'Liquide middelen', 'RGS', 60],
            ['BVlaLb', 'Bank',                         'Balans', 'Vlottende activa', 'Liquide middelen', 'RGS', 61],
            ['BVlaLk2','Kruisposten',                  'Balans', 'Vlottende activa', 'Liquide middelen', 'RGS', 62],

            // ── Balans — Eigen vermogen ───────────────────────────────────
            ['BEveGk', 'Geplaatst kapitaal',           'Balans', 'Eigen vermogen', 'Aandelenkapitaal', 'RGS', 70],
            ['BEveAg', 'Agioreserve',                  'Balans', 'Eigen vermogen', 'Reserves',        'RGS', 71],
            ['BEveAr', 'Algemene reserve',             'Balans', 'Eigen vermogen', 'Reserves',        'RGS', 72],
            ['BEveOn', 'Onverdeeld resultaat',         'Balans', 'Eigen vermogen', 'Resultaat',       'RGS', 73],

            // ── Balans — Lang vreemd vermogen ─────────────────────────────
            ['BLvvHy', 'Hypothecaire leningen',        'Balans', 'Vreemd vermogen lang', 'Leningen', 'RGS', 80],
            ['BLvvOb', 'Obligatieleningen',            'Balans', 'Vreemd vermogen lang', 'Leningen', 'RGS', 81],
            ['BLvvVo', 'Pensioenvoorzieningen',        'Balans', 'Vreemd vermogen lang', 'Voorzieningen', 'RGS', 82],
            ['BLvvOv', 'Overige voorzieningen',        'Balans', 'Vreemd vermogen lang', 'Voorzieningen', 'RGS', 83],

            // ── Balans — Kort vreemd vermogen ─────────────────────────────
            ['BKvvCr', 'Crediteuren',                  'Balans', 'Vreemd vermogen kort', 'Schulden', 'RGS', 90],
            ['BKvvBt', 'Te betalen BTW',               'Balans', 'Vreemd vermogen kort', 'Belastingen', 'RGS', 91],
            ['BKvvLb', 'Te betalen loonbelasting',     'Balans', 'Vreemd vermogen kort', 'Belastingen', 'RGS', 92],
            ['BKvvVp', 'Te betalen VPB',               'Balans', 'Vreemd vermogen kort', 'Belastingen', 'RGS', 93],
            ['BKvvOp', 'Overlopende passiva',          'Balans', 'Vreemd vermogen kort', 'Schulden',    'RGS', 94],
            ['BKvvKl', 'Kortlopende leningen',         'Balans', 'Vreemd vermogen kort', 'Schulden',    'RGS', 95],

            // ── W&V — Opbrengsten ─────────────────────────────────────────
            ['WOmNt', 'Netto-omzet',                   'Winst en verlies', 'Opbrengsten', 'Omzet', 'RGS', 100],
            ['WOmPr', 'Omzet producten',               'Winst en verlies', 'Opbrengsten', 'Omzet', 'RGS', 101],
            ['WOmDi', 'Omzet diensten',                'Winst en verlies', 'Opbrengsten', 'Omzet', 'RGS', 102],
            ['WOvOb', 'Overige opbrengsten',           'Winst en verlies', 'Opbrengsten', 'Overig', 'RGS', 103],
            ['WOvSu', 'Subsidies en bijdragen',        'Winst en verlies', 'Opbrengsten', 'Overig', 'RGS', 104],

            // ── W&V — Inkoopwaarde ────────────────────────────────────────
            ['WInHg', 'Inkoop handelsgoederen',        'Winst en verlies', 'Inkoopwaarde', 'Inkoop', 'RGS', 110],
            ['WInWv', 'Wijziging voorraden',           'Winst en verlies', 'Inkoopwaarde', 'Inkoop', 'RGS', 111],

            // ── W&V — Personeelskosten ────────────────────────────────────
            ['WPeSa', 'Salarissen',                    'Winst en verlies', 'Personeelskosten', 'Lonen', 'RGS', 120],
            ['WPeSl', 'Sociale lasten',                'Winst en verlies', 'Personeelskosten', 'Lonen', 'RGS', 121],
            ['WPePe', 'Pensioenpremies',               'Winst en verlies', 'Personeelskosten', 'Pensioen', 'RGS', 122],
            ['WPeOv', 'Overige personeelskosten',      'Winst en verlies', 'Personeelskosten', 'Overig', 'RGS', 123],

            // ── W&V — Afschrijvingen ──────────────────────────────────────
            ['WAfIm', 'Afschrijving immaterieel',      'Winst en verlies', 'Afschrijvingen', 'Afschrijvingen', 'RGS', 130],
            ['WAfMa', 'Afschrijving materieel',        'Winst en verlies', 'Afschrijvingen', 'Afschrijvingen', 'RGS', 131],

            // ── W&V — Overige bedrijfskosten ─────────────────────────────
            ['WObHu', 'Huisvestingskosten',            'Winst en verlies', 'Overige bedrijfskosten', 'Huisvesting', 'RGS', 140],
            ['WObVk', 'Verkoopkosten',                 'Winst en verlies', 'Overige bedrijfskosten', 'Verkoop',     'RGS', 141],
            ['WObMk', 'Marketingkosten',               'Winst en verlies', 'Overige bedrijfskosten', 'Verkoop',     'RGS', 142],
            ['WObAd', 'Administratiekosten',           'Winst en verlies', 'Overige bedrijfskosten', 'Beheer',      'RGS', 143],
            ['WObIt', 'Automatiseringskosten',         'Winst en verlies', 'Overige bedrijfskosten', 'Beheer',      'RGS', 144],
            ['WObRk', 'Reiskosten',                    'Winst en verlies', 'Overige bedrijfskosten', 'Beheer',      'RGS', 145],
            ['WObRp', 'Representatiekosten',           'Winst en verlies', 'Overige bedrijfskosten', 'Beheer',      'RGS', 146],
            ['WObVz', 'Verzekeringskosten',            'Winst en verlies', 'Overige bedrijfskosten', 'Beheer',      'RGS', 147],
            ['WObOv', 'Overige bedrijfskosten',        'Winst en verlies', 'Overige bedrijfskosten', 'Overig',      'RGS', 148],

            // ── W&V — Financieel ──────────────────────────────────────────
            ['WFiRb', 'Rentebaten',                    'Winst en verlies', 'Financieel', 'Rente', 'RGS', 160],
            ['WFiRl', 'Rentelasten',                   'Winst en verlies', 'Financieel', 'Rente', 'RGS', 161],
            ['WFiKr', 'Koersresultaten',               'Winst en verlies', 'Financieel', 'Overig', 'RGS', 162],
            ['WFiDe', 'Resultaat deelnemingen',        'Winst en verlies', 'Financieel', 'Overig', 'RGS', 163],

            // ── W&V — Belastingen ─────────────────────────────────────────
            ['WBelVp', 'Vennootschapsbelasting',       'Winst en verlies', 'Belastingen', 'VPB', 'RGS', 170],
        ];

        return array_map(fn($a) => [
            'code'           => $a[0],
            'name'           => $a[1],
            'category'       => $a[2],
            'subcategory'    => $a[3],
            'sub_subcategory'=> $a[4],
            'standard'       => $a[5],
            'sort_order'     => $a[6],
            'created_at'     => $now,
            'updated_at'     => $now,
        ], $accounts);
    }
}
