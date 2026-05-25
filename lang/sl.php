<?php
/**
 * Slovenian translations (default language)
 */
return [

    // ── General ──────────────────────────────────────────────
    'app_name'              => 'Cenitve nepremičnin',
    'app_tagline'           => 'Upravljanje cenitev nepremičnin',
    'save'                  => 'Shrani',
    'cancel'                => 'Prekliči',
    'delete'                => 'Izbriši',
    'edit'                  => 'Uredi',
    'add'                   => 'Dodaj',
    'back'                  => 'Nazaj',
    'actions'               => 'Dejanja',
    'yes_delete'            => 'Da, izbriši',
    'confirm_delete'        => 'Potrditev izbrisa',
    'confirm_delete_msg'    => 'Ali ste prepričani, da želite izbrisati to cenitev? Tega dejanja ni mogoče razveljaviti.',
    'no_results'            => 'Ni cenitev.',
    'loading'               => 'Nalaganje…',
    'duplicate'             => 'Podvoji',
    'duplicated'            => 'Cenitev je bila uspešno podvojena.',

    // ── Navigation ───────────────────────────────────────────
    'nav_dashboard'         => 'Pregled',
    'nav_add_valuation'     => 'Nova cenitev',
    'nav_logout'            => 'Odjava',
    'nav_profile'           => 'Profil',

    // ── Auth ─────────────────────────────────────────────────
    'login'                 => 'Prijava',
    'login_title'           => 'Dobrodošli nazaj',
    'login_subtitle'        => 'Prijavite se v svoj račun',
    'login_btn'             => 'Prijavi se',
    'login_no_account'      => 'Nimate računa?',
    'login_email'           => 'E-poštni naslov',
    'login_password'        => 'Geslo',
    'login_invalid'         => 'Napačen e-poštni naslov ali geslo.',
    'login_success'         => 'Uspešna prijava. Dobrodošli!',

    'register'              => 'Registracija',
    'register_title'        => 'Ustvarite račun',
    'register_subtitle'     => 'Registrirajte se za dostop do sistema',
    'register_btn'          => 'Ustvari račun',
    'register_have_account' => 'Že imate račun?',
    'register_success'      => 'Registracija uspešna. Prijavite se.',
    'register_email_taken'  => 'Ta e-poštni naslov je že registriran.',

    'logout_success'        => 'Uspešno ste se odjavili.',

    // ── Form fields ───────────────────────────────────────────
    'first_name'            => 'Ime',
    'last_name'             => 'Priimek',
    'email'                 => 'E-poštni naslov',
    'password'              => 'Geslo',
    'password_min'          => 'Geslo mora imeti vsaj 8 znakov.',

    // ── Dashboard ────────────────────────────────────────────
    'dashboard_title'       => 'Moje cenitve',
    'dashboard_empty'       => 'Še nimate nobene cenitve.',
    'dashboard_empty_cta'   => 'Dodajte svojo prvo cenitev',
    'dashboard_total'       => 'Skupaj cenitev',
    'dashboard_upcoming'    => 'Prihajajoči ogledi',
    'dashboard_recent'      => 'Nedavno dodane',

    // ── Valuation fields ─────────────────────────────────────
    'valuation'             => 'Cenitev',
    'valuations'            => 'Cenitve',
    'add_valuation'         => 'Dodaj cenitev',
    'edit_valuation'        => 'Uredi cenitev',
    'client_name'           => 'Naziv naročnika',
    'client_address'        => 'Naslov naročnika',
    'purpose'               => 'Namen cenitve',
    'value_basis'           => 'Podlaga vrednosti',
    'value_premise'         => 'Premisa vrednosti',
    'first_viewing'         => 'Prvi ogled',
    'created_at'            => 'Ustvarjeno',
    'updated_at'            => 'Posodobljeno',

    'valuation_added'       => 'Cenitev je bila uspešno dodana.',
    'valuation_updated'     => 'Cenitev je bila uspešno posodobljena.',
    'valuation_deleted'     => 'Cenitev je bila uspešno izbrisana.',
    'valuation_not_found'   => 'Cenitev ni bila najdena.',
    'valuation_no_access'   => 'Nimate dostopa do te cenitve.',

    // ── ENUM labels ───────────────────────────────────────────
    'purpose_zavarovano_posojanje'   => 'Zavarovano posojanje',
    'purpose_sodni_postopek'         => 'Sodni postopek',
    'purpose_stecajni_postopek'      => 'Stečajni postopek',
    'purpose_racunovodsko_porocanje' => 'Računovodsko poročanje',
    'purpose_davcni_postopek'        => 'Davčni postopek',
    'purpose_poslovna_odlocitev'     => 'Poslovna odločitev naročnika',

    'basis_trzna_vrednost'           => 'Tržna vrednost',
    'basis_likvidacijska_vrednost'   => 'Likvidacijska vrednost',
    'basis_trzna_najemnina'          => 'Tržna najemnina',
    'basis_pravicna_vrednost'        => 'Pravična vrednost',

    'premise_sedanja_uporaba'          => 'Sedanja ali obstoječa uporaba',
    'premise_najgospodarnejsa_uporaba' => 'Najgospodarnejša uporaba',
    'premise_redna_likvidacija'        => 'Redna likvidacija',

    // ── Validation ────────────────────────────────────────────
    'field_required'        => 'To polje je obvezno.',
    'invalid_email'         => 'Vnesite veljaven e-poštni naslov.',
    'invalid_datetime'      => 'Vnesite veljaven datum in uro.',
    'invalid_option'        => 'Izberite veljavno možnost.',

    // ── Search & filter ───────────────────────────────────────
    'search_placeholder'    => 'Iščite po naročniku…',
    'filter_purpose'        => 'Vsi nameni',
    'filter_basis'          => 'Vse podlage',
    'filter_clear'          => 'Počisti filtre',
    'search_no_results'     => 'Ni zadetkov za iskanje.',
    'showing_results'       => 'Prikazano: %d od %d',
    'sort_by'               => 'Razvrsti',
    'sort_date_desc'        => 'Datum ↓',
    'sort_date_asc'         => 'Datum ↑',
    'sort_name_asc'         => 'Ime A–Ž',
    'sort_name_desc'        => 'Ime Ž–A',

    // ── Print / export ────────────────────────────────────────
    'print_valuation'       => 'Natisni cenitev',
    'print_all'             => 'Natisni vse',
    'export_csv'            => 'Izvozi CSV',
    'print_prepared_by'     => 'Pripravil/a',
    'print_date'            => 'Datum tiskanja',
    'print_ref'             => 'Referenca',

    // ── Profile ───────────────────────────────────────────────
    'profile_title'         => 'Moj profil',
    'profile_info'          => 'Osebni podatki',
    'profile_security'      => 'Varnost',
    'profile_updated'       => 'Profil je bil uspešno posodobljen.',
    'profile_pw_updated'    => 'Geslo je bilo uspešno spremenjeno.',
    'profile_pw_wrong'      => 'Trenutno geslo ni pravilno.',
    'profile_pw_mismatch'   => 'Novi gesli se ne ujemata.',
    'current_password'      => 'Trenutno geslo',
    'new_password'          => 'Novo geslo',
    'confirm_password'      => 'Potrdi novo geslo',
    'member_since'          => 'Član od',
    'total_valuations'      => 'Skupaj cenitev',

    // ── Valuation detail ─────────────────────────────────────
    'valuation_detail'      => 'Podrobnosti cenitve',
    'view_detail'           => 'Podrobnosti',

    // ── Pagination ───────────────────────────────────────────
    'page_prev'             => '← Prejšnja',
    'page_next'             => 'Naslednja →',
    'page_of'               => 'stran %d od %d',

    // ── Activity log ─────────────────────────────────────────
    'activity_title'        => 'Dnevnik dejavnosti',
    'activity_added'        => 'Dodana cenitev',
    'activity_updated'      => 'Posodobljena cenitev',
    'activity_deleted'      => 'Izbrisana cenitev',
    'activity_duplicated'   => 'Podvojena cenitev',
    'activity_empty'        => 'Ni zabeleženih dejavnosti.',
    'activity_for'          => 'za',

    // ── Upcoming widget ──────────────────────────────────────
    'upcoming_title'        => 'Prihajajoči ogledi',
    'upcoming_empty'        => 'Ni prihodnjih ogledov.',
    'upcoming_today'        => 'Danes',
    'upcoming_tomorrow'     => 'Jutri',
    'upcoming_days'         => 'čez %d dni',

    // ── Chart ────────────────────────────────────────────────
    'chart_title'           => 'Cenitve po namenu',
    'chart_monthly'         => 'Mesečni pregled',

    // ── 404 ──────────────────────────────────────────────────
    '404_title'             => 'Stran ni najdena',
    '404_heading'           => '404 — Stran ne obstaja',
    '404_text'              => 'Stran, ki jo iščete, ne obstaja ali je bila premaknjena.',
    '404_cta'               => 'Nazaj na pregled',

    // ── Landing / home page ───────────────────────────────────
    'home_hero_label'       => 'Profesionalna orodja za cenilce',
    'home_hero_title'       => 'Upravljanje cenitev nepremičnin',
    'home_hero_subtitle'    => 'Vodite evidenco naročnikov, namene cenitev, podlage vrednosti in termine ogledov — vse na enem mestu.',
    'home_cta_join'         => 'Začnite brezplačno',
    'home_cta_login'        => 'Prijava',
    'home_cta_register'     => 'Registracija',
    'home_feature1_title'   => 'Popoln pregled',
    'home_feature1_text'    => 'Vse cenitve na enem mestu z iskanjem, filtriranjem in razvrščanjem.',
    'home_feature2_title'   => 'Sledenje ogledov',
    'home_feature2_text'    => 'Prihajajoči termini vedno pred vami — nikoli ne zamudite ogleda.',
    'home_feature3_title'   => 'Dvojezično',
    'home_feature3_text'    => 'Vmesnik v slovenščini in angleščini z enim klikom.',
    'home_feature4_title'   => 'Varni podatki',
    'home_feature4_text'    => 'Vaši podatki so zaščiteni z bcrypt gesli in PDO poizvedbami.',
    'home_stats_users'      => 'aktivnih cenilcev',
    'home_stats_vals'       => 'ustvarjenih cenitev',
    'home_stats_uptime'     => 'razpoložljivost',
    'home_already'          => 'Že imate račun?',

    // ── Profile — extended ────────────────────────────────────
    'profile_photo'         => 'Profilna slika',
    'profile_photo_change'  => 'Zamenjaj sliko',
    'profile_photo_remove'  => 'Odstrani sliko',
    'profile_photo_hint'    => 'JPG ali PNG, največ 2 MB',
    'profile_photo_updated' => 'Profilna slika je bila posodobljena.',
    'profile_photo_removed' => 'Profilna slika je bila odstranjena.',
    'profile_photo_invalid' => 'Neveljavna datoteka. Dovolite le JPG in PNG do 2 MB.',
    'profile_stats'         => 'Statistika',
    'stat_total'            => 'Skupaj cenitev',
    'stat_upcoming'         => 'Prihajajoči ogledi',
    'stat_this_month'       => 'Ta mesec',
    'stat_last_action'      => 'Zadnja dejavnost',

    // ── Login hero (translated) ───────────────────────────────
    'login_hero_title'      => 'Vaše cenitve na enem mestu',
    'login_hero_text'       => 'Upravljajte vse postopke ocenjevanja vrednosti nepremičnin pregledno in učinkovito.',

    // ── Search hint ───────────────────────────────────────────
    'search_placeholder'    => 'Iščite po naročniku ali naslovu…',

    // ── Datetime ──────────────────────────────────────────────
    'viewing_date_hint'     => 'Format: DD.MM.LLLL HH:MM (24h) — leto ne sme biti v prihodnosti',
];
