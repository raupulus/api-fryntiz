<?php

declare(strict_types=1);

namespace App\Support\WeatherStation;

/**
 * Catálogo geográfico de provincias españolas y zonas marítimas utilizado para
 * asignar terremotos del IGN a sus provincias terrestres o costeras afectadas.
 *
 * Aunque la ingesta por defecto filtra únicamente las provincias de Andalucía
 * (`config('ign_earthquakes.allowed_province_codes')`), conocer las 52
 * provincias españolas y los sufijos extranjeros del IGN permite descartar con
 * certeza cualquier terremoto terrestre ajeno (p. ej. `.MU`, `.POR`, `.MAC`)
 * sin confundirlo nunca con un evento marítimo cercano.
 */
final class SpanishProvinceCatalog
{
    /**
     * Códigos INE de las 8 provincias de Andalucía.
     *
     * @var list<string>
     */
    public const ANDALUSIA_CODES = ['04', '11', '14', '18', '21', '23', '29', '41'];

    /**
     * Sufijos terrestres extranjeros usados por el IGN en `loc` (ej. `.POR`, `.MAC`).
     *
     * @var list<string>
     */
    private const FOREIGN_SUFFIXES = [
        'POR', // Portugal
        'FRA', // Francia
        'MAC', // Marruecos
        'MAR', // Marruecos (variante)
        'ARG', // Argelia
        'AND', // Andorra
        'GIB', // Gibraltar (cercano a Cádiz, tratado aparte si aplica, pero terrestre no español)
        'TUN', // Túnez
    ];

    /**
     * Definición de las 52 provincias españolas (código INE => metadatos).
     *
     * `anchors` contiene coordenadas de referencia costeras/insulares (para
     * provincias litorales) o de la capital (para provincias de interior).
     *
     * @var array<int|string, array{
     *     code: string,
     *     slug: string,
     *     name: string,
     *     suffixes: list<string>,
     *     coastal: bool,
     *     lat: float,
     *     lon: float,
     *     anchors: list<array{float, float}>
     * }>
     */
    private const PROVINCES = [
        '01' => ['code' => '01', 'slug' => 'alava', 'name' => 'Álava', 'suffixes' => ['VI'], 'coastal' => false, 'lat' => 42.8467, 'lon' => -2.6716, 'anchors' => [[42.8467, -2.6716]]],
        '02' => ['code' => '02', 'slug' => 'albacete', 'name' => 'Albacete', 'suffixes' => ['AB'], 'coastal' => false, 'lat' => 38.9943, 'lon' => -1.8585, 'anchors' => [[38.9943, -1.8585]]],
        '03' => ['code' => '03', 'slug' => 'alicante', 'name' => 'Alicante', 'suffixes' => ['A'], 'coastal' => true, 'lat' => 38.3452, 'lon' => -0.4810, 'anchors' => [[38.3452, -0.4810], [37.9780, -0.6822], [38.8408, 0.1057]]],
        '04' => [
            'code' => '04',
            'slug' => 'almeria',
            'name' => 'Almería',
            'suffixes' => ['AL'],
            'coastal' => true,
            'lat' => 36.8340,
            'lon' => -2.4637,
            'anchors' => [
                [36.8340, -2.4637], // Almería capital
                [36.7484, -3.0209], // Adra
                [36.7219, -2.1928], // Cabo de Gata
                [36.9968, -1.8942], // Carboneras
                [37.2478, -1.8686], // Vera / Garrucha
            ],
        ],
        '05' => ['code' => '05', 'slug' => 'avila', 'name' => 'Ávila', 'suffixes' => ['AV'], 'coastal' => false, 'lat' => 40.6567, 'lon' => -4.6812, 'anchors' => [[40.6567, -4.6812]]],
        '06' => ['code' => '06', 'slug' => 'badajoz', 'name' => 'Badajoz', 'suffixes' => ['BA'], 'coastal' => false, 'lat' => 38.8794, 'lon' => -6.9707, 'anchors' => [[38.8794, -6.9707]]],
        '07' => ['code' => '07', 'slug' => 'illes-balears', 'name' => 'Illes Balears', 'suffixes' => ['PM', 'IB', 'IMA', 'IME', 'IIB', 'IFO'], 'coastal' => true, 'lat' => 39.5696, 'lon' => 2.6502, 'anchors' => [[39.5696, 2.6502], [39.8885, 4.2658], [38.9067, 1.4206]]],
        '08' => ['code' => '08', 'slug' => 'barcelona', 'name' => 'Barcelona', 'suffixes' => ['B'], 'coastal' => true, 'lat' => 41.3874, 'lon' => 2.1686, 'anchors' => [[41.3874, 2.1686], [41.2244, 1.7251], [41.5381, 2.4447]]],
        '09' => ['code' => '09', 'slug' => 'burgos', 'name' => 'Burgos', 'suffixes' => ['BU'], 'coastal' => false, 'lat' => 42.3439, 'lon' => -3.6969, 'anchors' => [[42.3439, -3.6969]]],
        '10' => ['code' => '10', 'slug' => 'caceres', 'name' => 'Cáceres', 'suffixes' => ['CC'], 'coastal' => false, 'lat' => 39.4753, 'lon' => -6.3724, 'anchors' => [[39.4753, -6.3724]]],
        '11' => [
            'code' => '11',
            'slug' => 'cadiz',
            'name' => 'Cádiz',
            'suffixes' => ['CA'],
            'coastal' => true,
            'lat' => 36.5271,
            'lon' => -6.2886,
            'anchors' => [
                [36.5271, -6.2886], // Cádiz capital
                [36.7371, -6.4348], // Chipiona
                [36.1924, -5.9219], // Barbate
                [36.0143, -5.6044], // Tarifa
                [36.1408, -5.4562], // Algeciras
            ],
        ],
        '12' => ['code' => '12', 'slug' => 'castellon', 'name' => 'Castellón', 'suffixes' => ['CS'], 'coastal' => true, 'lat' => 39.9864, 'lon' => -0.0513, 'anchors' => [[39.9864, -0.0513], [40.4700, 0.4748]]],
        '13' => ['code' => '13', 'slug' => 'ciudad-real', 'name' => 'Ciudad Real', 'suffixes' => ['CR'], 'coastal' => false, 'lat' => 38.9848, 'lon' => -3.9274, 'anchors' => [[38.9848, -3.9274]]],
        '14' => ['code' => '14', 'slug' => 'cordoba', 'name' => 'Córdoba', 'suffixes' => ['CO'], 'coastal' => false, 'lat' => 37.8882, 'lon' => -4.7794, 'anchors' => [[37.8882, -4.7794]]],
        '15' => ['code' => '15', 'slug' => 'a-coruna', 'name' => 'A Coruña', 'suffixes' => ['C'], 'coastal' => true, 'lat' => 43.3623, 'lon' => -8.4115, 'anchors' => [[43.3623, -8.4115], [42.9089, -9.2630]]],
        '16' => ['code' => '16', 'slug' => 'cuenca', 'name' => 'Cuenca', 'suffixes' => ['CU'], 'coastal' => false, 'lat' => 40.0704, 'lon' => -2.1374, 'anchors' => [[40.0704, -2.1374]]],
        '17' => ['code' => '17', 'slug' => 'girona', 'name' => 'Girona', 'suffixes' => ['GI', 'GE'], 'coastal' => true, 'lat' => 41.9794, 'lon' => 2.8214, 'anchors' => [[42.2665, 3.1765], [41.7200, 2.9300]]],
        '18' => [
            'code' => '18',
            'slug' => 'granada',
            'name' => 'Granada',
            'suffixes' => ['GR'],
            'coastal' => true,
            'lat' => 37.1773,
            'lon' => -3.5986,
            'anchors' => [
                [36.7460, -3.5204], // Motril
                [36.7339, -3.6907], // Almuñécar
                [36.7209, -3.3596], // Castell de Ferro
            ],
        ],
        '19' => ['code' => '19', 'slug' => 'guadalajara', 'name' => 'Guadalajara', 'suffixes' => ['GU'], 'coastal' => false, 'lat' => 40.6325, 'lon' => -3.1602, 'anchors' => [[40.6325, -3.1602]]],
        '20' => ['code' => '20', 'slug' => 'gipuzkoa', 'name' => 'Gipuzkoa', 'suffixes' => ['SS'], 'coastal' => true, 'lat' => 43.3183, 'lon' => -1.9812, 'anchors' => [[43.3183, -1.9812]]],
        '21' => [
            'code' => '21',
            'slug' => 'huelva',
            'name' => 'Huelva',
            'suffixes' => ['H'],
            'coastal' => true,
            'lat' => 37.2614,
            'lon' => -6.9447,
            'anchors' => [
                [37.2614, -6.9447], // Huelva capital
                [37.2130, -7.4030], // Ayamonte / Isla Canela
                [37.0056, -6.5614], // Matalascañas
            ],
        ],
        '22' => ['code' => '22', 'slug' => 'huesca', 'name' => 'Huesca', 'suffixes' => ['HU'], 'coastal' => false, 'lat' => 42.1401, 'lon' => -0.4089, 'anchors' => [[42.1401, -0.4089]]],
        '23' => ['code' => '23', 'slug' => 'jaen', 'name' => 'Jaén', 'suffixes' => ['J'], 'coastal' => false, 'lat' => 37.7796, 'lon' => -3.7849, 'anchors' => [[37.7796, -3.7849]]],
        '24' => ['code' => '24', 'slug' => 'leon', 'name' => 'León', 'suffixes' => ['LE'], 'coastal' => false, 'lat' => 42.5987, 'lon' => -5.5671, 'anchors' => [[42.5987, -5.5671]]],
        '25' => ['code' => '25', 'slug' => 'lleida', 'name' => 'Lleida', 'suffixes' => ['L'], 'coastal' => false, 'lat' => 41.6176, 'lon' => 0.6200, 'anchors' => [[41.6176, 0.6200]]],
        '26' => ['code' => '26', 'slug' => 'la-rioja', 'name' => 'La Rioja', 'suffixes' => ['LO'], 'coastal' => false, 'lat' => 42.4627, 'lon' => -2.4449, 'anchors' => [[42.4627, -2.4449]]],
        '27' => ['code' => '27', 'slug' => 'lugo', 'name' => 'Lugo', 'suffixes' => ['LU'], 'coastal' => true, 'lat' => 43.0097, 'lon' => -7.5567, 'anchors' => [[43.6625, -7.5961]]],
        '28' => ['code' => '28', 'slug' => 'madrid', 'name' => 'Madrid', 'suffixes' => ['M'], 'coastal' => false, 'lat' => 40.4168, 'lon' => -3.7038, 'anchors' => [[40.4168, -3.7038]]],
        '29' => [
            'code' => '29',
            'slug' => 'malaga',
            'name' => 'Málaga',
            'suffixes' => ['MA'],
            'coastal' => true,
            'lat' => 36.7213,
            'lon' => -4.4214,
            'anchors' => [
                [36.7213, -4.4214], // Málaga capital
                [36.5099, -4.8862], // Marbella
                [36.4276, -5.1459], // Estepona
                [36.7585, -3.8757], // Nerja
            ],
        ],
        '30' => ['code' => '30', 'slug' => 'murcia', 'name' => 'Murcia', 'suffixes' => ['MU'], 'coastal' => true, 'lat' => 37.9922, 'lon' => -1.1307, 'anchors' => [[37.6257, -0.9966], [37.4063, -1.5829]]],
        '31' => ['code' => '31', 'slug' => 'navarra', 'name' => 'Navarra', 'suffixes' => ['NA'], 'coastal' => false, 'lat' => 42.8125, 'lon' => -1.6458, 'anchors' => [[42.8125, -1.6458]]],
        '32' => ['code' => '32', 'slug' => 'ourense', 'name' => 'Ourense', 'suffixes' => ['OU', 'OR'], 'coastal' => false, 'lat' => 42.3358, 'lon' => -7.8639, 'anchors' => [[42.3358, -7.8639]]],
        '33' => ['code' => '33', 'slug' => 'asturias', 'name' => 'Asturias', 'suffixes' => ['O'], 'coastal' => true, 'lat' => 43.3614, 'lon' => -5.8593, 'anchors' => [[43.5453, -5.6619], [43.5547, -6.5356]]],
        '34' => ['code' => '34', 'slug' => 'palencia', 'name' => 'Palencia', 'suffixes' => ['P'], 'coastal' => false, 'lat' => 42.0096, 'lon' => -4.5288, 'anchors' => [[42.0096, -4.5288]]],
        '35' => ['code' => '35', 'slug' => 'las-palmas', 'name' => 'Las Palmas', 'suffixes' => ['GC', 'IGC', 'IFV', 'IL'], 'coastal' => true, 'lat' => 28.1235, 'lon' => -15.4363, 'anchors' => [[28.1235, -15.4363], [28.4997, -13.8627], [28.9630, -13.5477]]],
        '36' => ['code' => '36', 'slug' => 'pontevedra', 'name' => 'Pontevedra', 'suffixes' => ['PO'], 'coastal' => true, 'lat' => 42.4310, 'lon' => -8.6444, 'anchors' => [[42.2406, -8.7207]]],
        '37' => ['code' => '37', 'slug' => 'salamanca', 'name' => 'Salamanca', 'suffixes' => ['SA'], 'coastal' => false, 'lat' => 40.9701, 'lon' => -5.6635, 'anchors' => [[40.9701, -5.6635]]],
        '38' => ['code' => '38', 'slug' => 'santa-cruz-de-tenerife', 'name' => 'Santa Cruz de Tenerife', 'suffixes' => ['TF', 'ITF', 'ILP', 'IGM', 'IHI'], 'coastal' => true, 'lat' => 28.4636, 'lon' => -16.2518, 'anchors' => [[28.4636, -16.2518], [28.6835, -17.7642], [28.0916, -17.1133], [27.7406, -18.0204]]],
        '39' => ['code' => '39', 'slug' => 'cantabria', 'name' => 'Cantabria', 'suffixes' => ['S'], 'coastal' => true, 'lat' => 43.4623, 'lon' => -3.8099, 'anchors' => [[43.4623, -3.8099]]],
        '40' => ['code' => '40', 'slug' => 'segovia', 'name' => 'Segovia', 'suffixes' => ['SG'], 'coastal' => false, 'lat' => 40.9429, 'lon' => -4.1088, 'anchors' => [[40.9429, -4.1088]]],
        '41' => ['code' => '41', 'slug' => 'sevilla', 'name' => 'Sevilla', 'suffixes' => ['SE'], 'coastal' => false, 'lat' => 37.3891, 'lon' => -5.9845, 'anchors' => [[37.3891, -5.9845]]],
        '42' => ['code' => '42', 'slug' => 'soria', 'name' => 'Soria', 'suffixes' => ['SO'], 'coastal' => false, 'lat' => 41.7665, 'lon' => -2.4790, 'anchors' => [[41.7665, -2.4790]]],
        '43' => ['code' => '43', 'slug' => 'tarragona', 'name' => 'Tarragona', 'suffixes' => ['T'], 'coastal' => true, 'lat' => 41.1189, 'lon' => 1.2445, 'anchors' => [[41.1189, 1.2445], [40.7130, 0.7200]]],
        '44' => ['code' => '44', 'slug' => 'teruel', 'name' => 'Teruel', 'suffixes' => ['TE'], 'coastal' => false, 'lat' => 40.3456, 'lon' => -1.1065, 'anchors' => [[40.3456, -1.1065]]],
        '45' => ['code' => '45', 'slug' => 'toledo', 'name' => 'Toledo', 'suffixes' => ['TO'], 'coastal' => false, 'lat' => 39.8628, 'lon' => -4.0273, 'anchors' => [[39.8628, -4.0273]]],
        '46' => ['code' => '46', 'slug' => 'valencia', 'name' => 'Valencia', 'suffixes' => ['V'], 'coastal' => true, 'lat' => 39.4699, 'lon' => -0.3763, 'anchors' => [[39.4699, -0.3763], [38.9673, -0.1806]]],
        '47' => ['code' => '47', 'slug' => 'valladolid', 'name' => 'Valladolid', 'suffixes' => ['VA'], 'coastal' => false, 'lat' => 41.6523, 'lon' => -4.7245, 'anchors' => [[41.6523, -4.7245]]],
        '48' => ['code' => '48', 'slug' => 'bizkaia', 'name' => 'Bizkaia', 'suffixes' => ['BI'], 'coastal' => true, 'lat' => 43.2630, 'lon' => -2.9350, 'anchors' => [[43.3469, -3.0149]]],
        '49' => ['code' => '49', 'slug' => 'zamora', 'name' => 'Zamora', 'suffixes' => ['ZA'], 'coastal' => false, 'lat' => 41.5035, 'lon' => -5.7468, 'anchors' => [[41.5035, -5.7468]]],
        '50' => ['code' => '50', 'slug' => 'zaragoza', 'name' => 'Zaragoza', 'suffixes' => ['Z'], 'coastal' => false, 'lat' => 41.6488, 'lon' => -0.8891, 'anchors' => [[41.6488, -0.8891]]],
        '51' => ['code' => '51', 'slug' => 'ceuta', 'name' => 'Ceuta', 'suffixes' => ['CE'], 'coastal' => true, 'lat' => 35.8894, 'lon' => -5.3213, 'anchors' => [[35.8894, -5.3213]]],
        '52' => ['code' => '52', 'slug' => 'melilla', 'name' => 'Melilla', 'suffixes' => ['ML'], 'coastal' => true, 'lat' => 35.2923, 'lon' => -2.9381, 'anchors' => [[35.2923, -2.9381]]],
    ];

    /**
     * Reglas de zonas marítimas españolas (patrón normalizado en mayúsculas sin tildes => códigos INE candidatos).
     *
     * @var array<string, list<string>>
     */
    private const MARITIME_ZONE_CANDIDATES = [
        'GOLFO DE CADIZ' => ['11', '21'],
        'GULF OF CADIZ' => ['11', '21'],
        'BAHIA DE CADIZ' => ['11'],
        'COSTA DE CADIZ' => ['11'],
        'COSTA DE HUELVA' => ['21'],
        'ESTRECHO' => ['11', '29', '51'],
        'STRAIT OF GIBRALTAR' => ['11', '29', '51'],
        'BAHIA DE ALGECIRAS' => ['11'],
        'ALBORAN' => ['04', '18', '29', '11', '51', '52', '30'],
        'CABO DE GATA' => ['04'],
        'GOLFO DE ALMERIA' => ['04'],
        'COSTA DE ALMERIA' => ['04'],
        'COSTA DE GRANADA' => ['18'],
        'COSTA DE MALAGA' => ['29'],
        'MEDITERRANEO-ANDALUCIA' => ['04', '18', '29', '11'],
        'ATLANTICO-ANDALUCIA' => ['11', '21'],
        'ATLANTICO-CADIZ' => ['11', '21'],
        'MEDITERRANEO-MURCIA' => ['30', '04', '03'],
        'MEDITERRANEO-BALEARES' => ['07'],
        'MAR BALEAR' => ['07', '08', '43', '12', '46'],
        'MEDITERRANEO-CATALUNA' => ['08', '17', '43'],
        'MEDITERRANEO-VALENCIA' => ['03', '12', '46'],
        'GOLFO DE VALENCIA' => ['03', '12', '46'],
        'ATLANTICO-CANARIAS' => ['35', '38'],
        'CANARY ISLANDS' => ['35', '38'],
        'ATLANTICO-GALICIA' => ['15', '27', '36'],
        'CANTABRICO' => ['15', '20', '27', '33', '39', '48'],
        'GOLFO DE VIZCAYA' => ['20', '33', '39', '48'],
        'MEDITERRANEO-ESPANA' => ['04', '18', '29', '30', '03', '46', '12', '43', '08', '17', '07'],
        'ATLANTICO-PENINSULA' => ['11', '21', '15', '36'],
    ];

    /**
     * Patrones de mares/zonas extranjeras que nunca deben asociarse a provincias españolas.
     *
     * @var list<string>
     */
    private const FOREIGN_MARITIME_PATTERNS = [
        'AZORES',
        'MADEIRA',
        'ARGELIA',
        'ALGERIA',
        'MARRUECOS',
        'MOROCCO',
        'PORTUGAL',
        'SAN VICENTE',
        'CERDENA',
        'SARDINIA',
        'ITALIA',
        'FRANCIA',
        'TUNEZ',
        'TUNISIA',
    ];

    /**
     * Devuelve la lista de códigos INE permitidos actualmente por configuración
     * (por defecto las 8 provincias de Andalucía).
     *
     * @return list<string>
     */
    public static function allowedProvinceCodes(): array
    {
        /** @var mixed $configured */
        $configured = config('ign_earthquakes.allowed_province_codes', self::ANDALUSIA_CODES);

        if (! is_array($configured) || $configured === []) {
            return self::ANDALUSIA_CODES;
        }

        $codes = [];
        foreach ($configured as $code) {
            $normalized = str_pad(trim((string) $code), 2, '0', STR_PAD_LEFT);
            if (isset(self::PROVINCES[$normalized])) {
                $codes[] = $normalized;
            }
        }

        return $codes === [] ? self::ANDALUSIA_CODES : array_values(array_unique($codes));
    }

    /**
     * Devuelve metadatos de todas las provincias permitidas en la configuración actual.
     *
     * @return list<array{code: string, slug: string, name: string, coastal: bool, lat: float, lon: float}>
     */
    public static function allowedProvinces(): array
    {
        $items = [];

        foreach (self::allowedProvinceCodes() as $code) {
            $province = self::PROVINCES[$code] ?? null;
            if ($province !== null) {
                $items[] = [
                    'code' => $province['code'],
                    'slug' => $province['slug'],
                    'name' => $province['name'],
                    'coastal' => $province['coastal'],
                    'lat' => $province['lat'],
                    'lon' => $province['lon'],
                ];
            }
        }

        return $items;
    }

    /**
     * Busca una provincia española por código INE (`11`), slug (`cadiz`) o nombre (`Cádiz`).
     *
     * @return array{code: string, slug: string, name: string, coastal: bool, lat: float, lon: float}|null
     */
    public static function find(string $identifier): ?array
    {
        $trimmed = trim($identifier);
        if ($trimmed === '') {
            return null;
        }

        if (preg_match('/^\d{1,2}$/', $trimmed) === 1) {
            $code = str_pad($trimmed, 2, '0', STR_PAD_LEFT);
            $province = self::PROVINCES[$code] ?? null;

            return $province === null ? null : self::publicMetadata($province);
        }

        $normalized = self::normalizeSlug($trimmed);

        foreach (self::PROVINCES as $province) {
            if ($province['slug'] === $normalized || self::normalizeSlug($province['name']) === $normalized) {
                return self::publicMetadata($province);
            }
        }

        return null;
    }

    /**
     * Busca una provincia únicamente dentro de las permitidas por configuración
     * (Andalucía por defecto).
     *
     * @return array{code: string, slug: string, name: string, coastal: bool, lat: float, lon: float}|null
     */
    public static function findAllowed(string $identifier): ?array
    {
        $province = self::find($identifier);

        if ($province === null) {
            return null;
        }

        return in_array($province['code'], self::allowedProvinceCodes(), true)
            ? $province
            : null;
    }

    /**
     * Devuelve el nombre oficial legible para un código INE de provincia.
     */
    public static function nameForCode(string $code): ?string
    {
        return self::PROVINCES[$code]['name'] ?? null;
    }

    /**
     * Resuelve la localización de un terremoto del IGN (`location_raw`, `lat`, `lon`):
     * - Si es terrestre en España (por sufijo `.CA`, `.GR`, `.H`, `.J`, etc.),
     *   asigna directamente esa provincia.
     * - Si es terrestre extranjero (`.POR`, `.MAC`, `.ARG`, etc.), devuelve vacío.
     * - Si es marítimo español (`GOLFO DE CÁDIZ`, `ALBORÁN`, `ESTRECHO`, etc.),
     *   calcula las provincias costeras candidatas dentro de `$maxOffshoreKm`
     *   ordenadas por proximidad a sus anclas costeras.
     *
     * @return array{
     *     province_code: string|null,
     *     province_slug: string|null,
     *     province_name: string|null,
     *     affected_province_codes: list<string>,
     *     is_offshore: bool,
     *     is_foreign: bool
     * }
     */
    public static function resolveLocation(
        string $locationRaw,
        float $lat,
        float $lon,
        float $maxOffshoreKm = 180.0,
    ): array {
        $cleanLocation = trim($locationRaw);
        $suffix = self::extractSuffix($cleanLocation);

        if ($suffix !== null) {
            if (in_array($suffix, self::FOREIGN_SUFFIXES, true)) {
                return [
                    'province_code' => null,
                    'province_slug' => null,
                    'province_name' => null,
                    'affected_province_codes' => [],
                    'is_offshore' => false,
                    'is_foreign' => true,
                ];
            }

            $province = self::findBySuffix($suffix);
            if ($province !== null) {
                return [
                    'province_code' => $province['code'],
                    'province_slug' => $province['slug'],
                    'province_name' => $province['name'],
                    'affected_province_codes' => [$province['code']],
                    'is_offshore' => false,
                    'is_foreign' => false,
                ];
            }
        }

        // Sin sufijo terrestre reconocido: comprobamos si es una zona marítima.
        $upperAscii = self::toUpperAscii($cleanLocation);

        $candidates = self::matchMaritimeCandidates($upperAscii);

        if ($candidates === null) {
            foreach (self::FOREIGN_MARITIME_PATTERNS as $foreignPattern) {
                if (str_contains($upperAscii, $foreignPattern)) {
                    return [
                        'province_code' => null,
                        'province_slug' => null,
                        'province_name' => null,
                        'affected_province_codes' => [],
                        'is_offshore' => true,
                        'is_foreign' => true,
                    ];
                }
            }

            // Si no encaja con ningún patrón conocido (ni sufijo ni mar español),
            // fallamos cerrado para no contaminar provincias con zonas ajenas.
            return [
                'province_code' => null,
                'province_slug' => null,
                'province_name' => null,
                'affected_province_codes' => [],
                'is_offshore' => true,
                'is_foreign' => true,
            ];
        }

        $distances = [];
        foreach ($candidates as $code) {
            $province = self::PROVINCES[$code] ?? null;
            if ($province === null || ! $province['coastal']) {
                continue;
            }

            $distance = self::minDistanceToAnchors($lat, $lon, $province['anchors']);
            if ($distance <= $maxOffshoreKm) {
                $distances[$code] = $distance;
            }
        }

        asort($distances, SORT_NUMERIC);

        return [
            'province_code' => null,
            'province_slug' => null,
            'province_name' => null,
            'affected_province_codes' => array_map(
                static fn (int|string $code): string => str_pad((string) $code, 2, '0', STR_PAD_LEFT),
                array_keys($distances)
            ),
            'is_offshore' => true,
            'is_foreign' => false,
        ];
    }

    /**
     * Calcula la distancia (km) desde un epicentro `(lat, lon)` hasta una provincia:
     * usa el ancla costera más cercana si el evento es marítimo en provincia litoral,
     * o la coordenada de referencia de la provincia si es terrestre/interior.
     */
    public static function distanceKmToProvince(string $provinceCode, float $lat, float $lon, bool $isOffshore = false): ?float
    {
        $province = self::PROVINCES[$provinceCode] ?? null;

        if ($province === null) {
            return null;
        }

        if ($isOffshore && $province['coastal']) {
            return round(self::minDistanceToAnchors($lat, $lon, $province['anchors']), 1);
        }

        return round(self::haversineKm($lat, $lon, $province['lat'], $province['lon']), 1);
    }

    /**
     * Distancia geodésica aproximada (Haversine) en kilómetros entre dos puntos WGS84.
     */
    public static function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));

        return $earthRadiusKm * $c;
    }

    /**
     * Extrae el sufijo provincial/país final tras un punto en `loc` (ej. `S CACÍN.GR` -> `GR`).
     */
    private static function extractSuffix(string $location): ?string
    {
        if (preg_match('/\.([A-Z]{1,3})\s*$/u', mb_strtoupper($location), $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }

    /**
     * Busca una provincia española por su sufijo IGN.
     *
     * @return array{code: string, slug: string, name: string, suffixes: list<string>, coastal: bool, lat: float, lon: float, anchors: list<array{float, float}>}|null
     */
    private static function findBySuffix(string $suffix): ?array
    {
        foreach (self::PROVINCES as $province) {
            if (in_array($suffix, $province['suffixes'], true)) {
                return $province;
            }
        }

        return null;
    }

    /**
     * Busca las provincias costeras candidatas para una descripción de zona marítima.
     *
     * @return list<string>|null
     */
    private static function matchMaritimeCandidates(string $upperAscii): ?array
    {
        foreach (self::MARITIME_ZONE_CANDIDATES as $pattern => $candidates) {
            if (str_contains($upperAscii, $pattern)) {
                return $candidates;
            }
        }

        return null;
    }

    /**
     * @param  list<array{float, float}>  $anchors
     */
    private static function minDistanceToAnchors(float $lat, float $lon, array $anchors): float
    {
        $min = INF;

        foreach ($anchors as [$anchorLat, $anchorLon]) {
            $distance = self::haversineKm($lat, $lon, $anchorLat, $anchorLon);
            if ($distance < $min) {
                $min = $distance;
            }
        }

        return $min;
    }

    /**
     * @param  array{code: string, slug: string, name: string, suffixes: list<string>, coastal: bool, lat: float, lon: float, anchors: list<array{float, float}>}  $province
     * @return array{code: string, slug: string, name: string, coastal: bool, lat: float, lon: float}
     */
    private static function publicMetadata(array $province): array
    {
        return [
            'code' => $province['code'],
            'slug' => $province['slug'],
            'name' => $province['name'],
            'coastal' => $province['coastal'],
            'lat' => $province['lat'],
            'lon' => $province['lon'],
        ];
    }

    /**
     * Normaliza un identificador a slug minúsculo sin tildes.
     */
    private static function normalizeSlug(string $value): string
    {
        $lower = mb_strtolower(trim($value));
        $ascii = strtr($lower, [
            'á' => 'a',
            'é' => 'e',
            'í' => 'i',
            'ó' => 'o',
            'ú' => 'u',
            'ü' => 'u',
            'ñ' => 'n',
        ]);

        return preg_replace('/\s+/', '-', $ascii) ?? $ascii;
    }

    /**
     * Convierte una cadena a mayúsculas ASCII sin tildes para comparar zonas marítimas.
     */
    private static function toUpperAscii(string $value): string
    {
        return strtr(mb_strtoupper(trim($value)), [
            'Á' => 'A',
            'É' => 'E',
            'Í' => 'I',
            'Ó' => 'O',
            'Ú' => 'U',
            'Ü' => 'U',
            'Ñ' => 'N',
        ]);
    }
}
