<?php
/** Petit PHP W87.EU  ___ ____ 
 *  _ __ _ __ __ __ _( _ )__  |___ _  _ 
 * | '_ \ '_ \\ V  V / _ \ / // -_) || |
 * | .__/ .__(_)_/\_/\___//_(_)___|\_,_|
 * |_|==|_|=============================
 * A set of useful methods and variables
 *  
 * @package   pp.w87.eu
 * @version   2026.12.20
 * @see       https://app.w87.eu/codeInfo?app=pp.w87.eu&file=petit.php
 * @see       https://pp.w87.eu/
 * @author    Walerian Walawski <https://w87.eu/?contact>
 * @link      https://w87.eu/
 * @license   MPL-2.0 (Mozilla Public License v2.0), see LICENSE.md or https://w87.eu/mpl-2.0.html
 * @copyright ©2016-2026 SublimeStar.com Walerian Walawski
 */

class PP
{
    /** ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✏️ https://w87.eu/?v=2026.12.12 ━━━
     * Class constants & configuration
     * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */

    public const MB = 1048576;
    public const GB = 1073741824;
    public const PASSWORD_SALT = 'śEń—ſŁódź ƒęą▒▒ćǽǾǿńžł▒ŁżŻŹǻǼÓŹŽŻó⊛ L⊝⊕L! :-)';
    public const DAYS_IN_SEC = [1 => 86400, 2 => 172800, 3 => 259200, 4 => 345600, 5 => 432000, 6 => 518400, 7 => 604800, 8 => 691200, 9 => 777600, 10 => 864000, 11 => 940800, 12 => 1020800, 13 => 1106400, 14 => 1209600, 15 => 1296000, 30 => 2592000, 60 => 5184000, 90 => 7776000, 100 => 8640000, 180 => 15552000, 365 => 31536000];
    public const WHITE_CHARS = ["\n", "\r", "\t", ' ', ' ', ' '];
    public const BYTES_UNITS = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];

    public static $conf = [
            'app'    => 'test',
            'email'  => [
                'reName'  => 'SublimeStar.com',
                'reEmail' => 'help@sublimestar.com',
                'from'    => 'notify@sublimestar.com',
                'footer'  => '

-- 
Kind regards,
Walerian Walawski
https://sublimestar.com/

',
                'notify'  => 'SublimeStar <test.notification@sublimestar.com>',
            ],
        'date' => [
            'time' => 'H:i:s',
            'year' => 'Y',
            'date' => 'Y-m-d',
            'full' => 'Y-m-d H:i:s',
        ],
        'db' => [ // Default DB connection
            'connect' => 'mysql:unix_socket=/var/run/mysqld/mysqld.sock', // ← A host or Unix socket
            'user'    => 'root',
            'pass'    => '',
            'name'    => 'pp',
            'charset' => 'utf8',
            'prefix'  => '',
        ],
        'path' => [ // No tailing slashes
            'base'    => __DIR__,
            'logs'    => __DIR__.'/logs',
        ],
        'debug' => [
            'dbQuery' => false,
        ]
    ];

    public function __construct($conf=[]){
        self::$conf = array_merge(self::$conf, $conf);

        // Unix TimeStamp
        $this->ts      = $_SERVER['REQUEST_TIME'];       // time() equivalent
        $this->tsFloat = $_SERVER['REQUEST_TIME_FLOAT']; // microtime() equivalent
        
        // Other date & time
        $this->time = date(self::$conf['date']['time']);
        $this->date = date(self::$conf['date']['date']);
        $this->year = date(self::$conf['date']['year']);
        $this->dt   = "{$this->date} {$this->time}";

        // HTTP request
        $this->userIp  = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'];
        $this->proto   = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? $_SERVER['REQUEST_SCHEME'];
        $this->method  = $_SERVER['REQUEST_METHOD'];
        $this->uri     = $_SERVER['REQUEST_URI'];
        $this->ref     = $_SERVER['HTTP_REFERER'] ?? '';
        $this->uas     = $_SERVER['HTTP_USER_AGENT'];
        $this->host    = $_SERVER['HTTP_HOST'];
        $this->base    = "{$this->proto}://{$this->host}";
        $this->url     = "{$this->base}{$this->uri}";
        $this->request = "{$this->method} {$this->url} (port {$_SERVER['SERVER_PORT']})";

        // Base path, symlink resolved (no tailing slash)
        $this->path = realpath('.');

        // Entire initial configuration object
        $this->conf = json_decode(json_encode(self::$conf), false);

        return $this;
    }

    /**
     * Get the general config. var. (single arg.) or set it (two args.)
     *
     * @param  null|string|array $key — key in $config, or an array of nested keys, e.g ['db', 'user']. Entire $conf if null.
     * @param  mixed $value — sets the key value
     * @return mixed value of the $key (also if setting a new one). $conf's ARRAYS are returned as OBJECTS!
     */
    public static function conf($key = null, $value = null){
        if($key === null) return json_decode(json_encode(self::$conf), false);
        if(is_array($key) && count($key) === 0) return null;

        // @TODO: more tests and validations for nested keys; setting nested keys should traverse the array structure and create intermediate arrays if necessary.

        if(func_num_args() === 1){
            if(is_array($key)){
                $value = self::$conf[$key[0]] ?? null;
                if(!is_array($value)) return $value;
                foreach($key as $k){
                    if(isset($value[$k])){
                        $value = $value[$k];
                    }else{
                        $value = null;
                        break;
                    }
                }
                return is_array($value) ? json_decode(json_encode($value), false) : $value;
            }
            if(isset(self::$conf[$key])){
                if(is_array(self::$conf[$key])) return json_decode(json_encode(self::$conf[$key]), false);
                return self::$conf[$key];
            }
            return null;
        }else{
            self::$conf[$key] = $value;
            return self::$conf[$key];
        }
    }

    /** ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✏️ https://w87.eu/?v=2026.12.12 ━━━
     * Memcached helpers
     * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */

    /**
     * Memcached: new instance (persistent)
     * 
     * @param  string $instance — persistent instance ID
     */
    public static function mcNew($instance = null) {
        $instance = null === $instance ? self::$conf['app'] : $instance;

        $memCached = new Memcached($instance);
        $memCached->setOption(Memcached::OPT_LIBKETAMA_COMPATIBLE, true);

        if(count($memCached->getServerList()) == 0){
            $memCached->addServer('127.0.0.1', 11211);
        }

        return $memCached;
    }

    /**
     * Memcached: get value for a key
     *
     * @param  string $key — key name
     */
    public static function mcGet($key){
        global $memCached;
        return $memCached->get(self::$conf['app'].":$key");
    }
    
    /**
     * Memcached: set value for a key (seconds)
     *
     * @param  string  $key — key name
     * @param  mixed   $value
     * @param  integer $time
     */
    public static function mcSet($key, $value='', $time=30){
        global $memCached;
        return $memCached->set(self::$conf['app'].":$key", $value, time() + $time);
    }
    
    /**
     * Memcached: set value for a key - minutes
     *
     * @param  string  $key — key name
     * @param  mixed   $value
     * @param  integer $time
     */
    public static function mcSetM($key, $value='', $time=5){
        global $memCached;
        return $memCached->set(self::$conf['app'].":$key", $value, ( $_SERVER['REQUEST_TIME'] + ( $time * 60 ) ) );
    }
    
    /**
     * Memcached: set value for a key - hours
     * 
     * @param  string  $key — key name
     * @param  mixed   $value
     * @param  integer $time
     */
    public static function mcSetH($key, $value='', $time=4){
        global $memCached;
        return $memCached->set(self::$conf['app'].":$key", $value, ( $_SERVER['REQUEST_TIME'] + ( $time * 3600 ) ) );
    }
    
    /**
     * Memcached: set value for a key - days
     * 
     * @param  string  $key — key name
     * @param  mixed   $value
     * @param  integer $time
     */
    public static function mcSetD($key, $value='', $time=7){
        global $memCached;
        return $memCached->set(self::$conf['app'].":$key", $value, ( $_SERVER['REQUEST_TIME'] + ( $time * 86400 ) ) );
    }
    
    /**
     * Memcached: delete a key
     * 
     * @param  string  $key — key name
     */
    public static function mcDel($key){
        global $memCached;
        return $memCached->delete(self::$conf['app'].":$key");
    }

    /** ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✏️ https://w87.eu/?v=2026.12.12 ━━━
     * String operations
     * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    
    /**
     * Strip whitespace (or other characters) from the beginning and end of a string and all repeated spaces in it.
     * 
     * @param  mixed $string — string to trim
     * @return string
     */
    public static function trim($string, string $characters = " \n\r\t\v\0"): string {
        return trim(preg_replace('`\s\s+`', ' ', $string), $characters);
    }

    public static function shortenStr($str, $limit, $start = 0, $sign = '...'): string {
        return mb_strlen($str) > $limit ? mb_substr($str, $start, ($limit - 1)) . $sign : ($start ? mb_substr($str, $start) : $str);
    }

    public static function generateRandomString(
        $length,
        $keyspace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'
    ): string {
        $string = '';
        $max    = mb_strlen($keyspace) - 1;

        for ($i = 0; $i < $length; ++$i) {
            $string .= $keyspace[random_int(0, $max)];
        }

        return $string;
    }

    public static function removeAccent($str): string {
        $from = ['À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ø', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ø', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', 'Ā', 'ā', 'Ă', 'ă', 'Ą', 'ą', 'Ć', 'ć', 'Ĉ', 'ĉ', 'Ċ', 'ċ', 'Č', 'č', 'Ď', 'ď', 'Đ', 'đ', 'Ē', 'ē', 'Ĕ', 'ĕ', 'Ė', 'ė', 'Ę', 'ę', 'Ě', 'ě', 'Ĝ', 'ĝ', 'Ğ', 'ğ', 'Ġ', 'ġ', 'Ģ', 'ģ', 'Ĥ', 'ĥ', 'Ħ', 'ħ', 'Ĩ', 'ĩ', 'Ī', 'ī', 'Ĭ', 'ĭ', 'Į', 'į', 'İ', 'ı', 'Ĳ', 'ĳ', 'Ĵ', 'ĵ', 'Ķ', 'ķ', 'Ĺ', 'ĺ', 'Ļ', 'ļ', 'Ľ', 'ľ', 'Ŀ', 'ŀ', 'Ł', 'ł', 'Ń', 'ń', 'Ņ', 'ņ', 'Ň', 'ň', 'ŉ', 'Ō', 'ō', 'Ŏ', 'ŏ', 'Ő', 'ő', 'Œ', 'œ', 'Ŕ', 'ŕ', 'Ŗ', 'ŗ', 'Ř', 'ř', 'Ś', 'ś', 'Ŝ', 'ŝ', 'Ş', 'ş', 'Š', 'š', 'Ţ', 'ţ', 'Ť', 'ť', 'Ŧ', 'ŧ', 'Ũ', 'ũ', 'Ū', 'ū', 'Ŭ', 'ŭ', 'Ů', 'ů', 'Ű', 'ű', 'Ų', 'ų', 'Ŵ', 'ŵ', 'Ŷ', 'ŷ', 'Ÿ', 'Ź', 'ź', 'Ż', 'ż', 'Ž', 'ž', 'ſ', 'ƒ', 'Ơ', 'ơ', 'Ư', 'ư', 'Ǎ', 'ǎ', 'Ǐ', 'ǐ', 'Ǒ', 'ǒ', 'Ǔ', 'ǔ', 'Ǖ', 'ǖ', 'Ǘ', 'ǘ', 'Ǚ', 'ǚ', 'Ǜ', 'ǜ', 'Ǻ', 'ǻ', 'Ǽ', 'ǽ', 'Ǿ', 'ǿ'];
        $to = ['A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o'];
        return str_replace($from, $to, preg_replace('/\p{M}/u', '', mb_scrub($str, 'UTF-8')));
    }

    public static function basicSlug($str, $fallback='default', $maxLength = 256, $c = '-'): string {
        $quotedC = preg_quote($c, '`');
        $str = trim(preg_replace(['`[^a-z0-9]`', "`{$quotedC}+`"], $c, mb_strtolower(self::removeAccent($str))), $c);
        return ($str === '') ? $fallback : trim(self::shortenStr($str, $maxLength, 0, ''), $c);
    }

    /**
     * URL-friendly slug from a given text
     * 
     * @about  Generates a URL-friendly slug from the given text, ensuring it is safe for use in URLs.
     * @param  string $text
     * @param  int    $maxLength Maximum length of the generated slug.
     * @param  string $fallback  Fallback value to use if the generated slug is empty.
     * @param  string $c         Character to use as a separator in the slug.
     * @return string
     */
    public static function slug(string $text, string $fallback = 'content', int $maxLength = 128, string $c = '-'): string {
        // Strip any malformed UTF-8 bytes so intl and /u regexes never fail
        $text = mb_scrub($text, 'UTF-8');

        // Edge case - if the input text is empty, immediately return the fallback value
        if ($text === '') return $fallback;

        // Fallback method if the intl extension is not loaded, ensuring basic URL-friendly conversion.
        if(!extension_loaded('intl')) return self::basicSlug($text, $fallback, $maxLength, $c);

        $slug = transliterator_transliterate('NFKD; Any-Latin; Latin-ASCII; [:Nonspacing Mark:] Remove; NFC', $text);

        // Fallback to normalizer or original $text if transliteration failed
        if ($slug === false || $slug === '') {
            $slug = self::removeAccent(normalizer_normalize($text, Normalizer::FORM_KD));
            if ($slug === false || $slug === '') {
                $slug = self::removeAccent($text);
            }
        }
        
        // Lowercase, replace non-alphanumerics with $c, deduplicate $c, and trim it from both ends
        $quotedC = preg_quote($c, '`');
        $slug = trim(preg_replace(['`[^a-z0-9]+`u', "`{$quotedC}+`"], [$c, $c], mb_strtolower($slug, 'UTF-8')), $c);

        if ($slug === '') return $fallback;

        return strlen($slug) > $maxLength ? trim(substr($slug, 0, $maxLength), $c) : $slug;
    }
    
    /** ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✏️ https://w87.eu/?v=2026.02.12 ━━━
     * Humanizing methods for domains, bytes, and dates
     * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    
    public static function humanDomain($domain): string {
        $domain = mb_strtolower($domain);
        return ucfirst((mb_substr($domain, 0, 4) === 'www.') ? mb_substr($domain, 4) : $domain);
    }

    /**
     * Convert bytes to human readable format filesize
     * 
     * @param  integer $filesize
     * @return string
     */
    public static function humanBytes($filesize, $dec = 2): string {
        for($i = 0; $filesize >= 1024; $i++){
            $filesize /= 1024;
        }
        return round($filesize, $dec).' '.self::BYTES_UNITS[$i];
    }
    
    /**
     * Convert human readable format filesize to bytes in integer form.
     * Based on https://stackoverflow.com/a/11807179/7057874
     *
     * @author John V., Walerian Walawski
     */
    public static function converStringSizeToInt($from) {
        $from   = str_replace([',', 'BYTES', 'BYTE'], ['.', 'B', 'B'], strtoupper($from));
        $from   = preg_replace('`[^\dBKMGTP.]`', '', $from);
        $number = substr($from, 0, -2);
        $suffix = substr($from, -2);

        // B or no suffix
        if(is_numeric(substr($suffix, 0, 1))){
            return preg_replace('/[^\d]/', '', $from);
        }

        $exponent = array_flip(self::BYTES_UNITS)[$suffix] ?? null;
        if($exponent === null){
            return null;
        }

        return round($number * (1024 ** $exponent));
    }
    

    public static function humanDate($timestamp = null): string {
        return date(self::$conf['date']['full'], $timestamp ?? $_SERVER['REQUEST_TIME']);
    }
    
    /** ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✏️ https://w87.eu/?v=2026.12.12 ━━━
     * Other utility methods
     * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    
    public static function redirect($reason, $url, $code = 307){
        header("X-PP-Redirect-Reason: $reason", false);
        header("Location: $url", true, $code);
        exit("$reason. Redirecting to <a href=\"$url\">$url</a>");
    }

    /**
     * Remove file/dir (recur., force)
     * 
     * @param  string $path
     * @param  string $safe — $path has to START WITH $safe, but can NOT BE only $safe, to run rm
     *
     * @return bool
     */
    public static function rm($path, $safe): bool {

        if(str_starts_with($path, $safe) && $path !== $safe){
            system('rm -rf -- '.escapeshellarg($path), $retval);
            return $retval == 0;
        }

        return false;
    }

    public static function loadAvg()
    {
        $avg  = file_get_contents('/proc/loadavg');
        $load = explode(' ', $avg);

        return [
            '1m'    => $load[0],
            '5m'    => $load[1],
            '15m'   => $load[2],
            'loads' => $load[0] . ' ' . $load[1] . ' ' . $load[2],
            'full'  => $avg,
        ];
    }

    /**
     * Global vars. validation / getting
     * 
     * @param  string  $array  — which global?
     * @param  string  $name   — key name
     * @param  mixed   $value  — if not null, global var. must have this value
     * @param  integer $length — if not null, global var. must have this string length
     * @param  string  $type   — if not null, global var. must pass validation for type numeric | email
     * 
     * @return string|null
     */
    public static function _(string $array, string $name='', $value=null, $length=null, $type=null){
        $globals = [
            'get' => $_GET,
            'post' => $_POST,
            'files' => $_FILES,
            'cookie' => $_COOKIE,
            'session' => $_SESSION ?? [], // Session may not be started
        ];

        if(!isset($globals[$array][$name])) return null;
        if($value && $globals[$array][$name] != $value) return null;
        if($length && mb_strlen(trim($globals[$array][$name])) < $length) return null;
        if($type && $type === 'numeric' && !is_numeric($globals[$array][$name])) return null;
        if($type && $type === 'domain' && !filter_var(gethostbyname($globals[$array][$name]), FILTER_VALIDATE_IP)) return null;
        if($type && $type === 'email' && (!filter_var($globals[$array][$name], FILTER_VALIDATE_EMAIL) || !checkdnsrr(explode('@', $globals[$array][$name])[1], 'MX')) ) return null;
        // TODO: more types
    
        return $globals[$array][$name];
    }
    
    /** ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✏️ https://w87.eu/?v=2026.12.20 ━━━
     * Debugging utilities and display methods
     * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */

    /**
     * Compact version of function var_export (for logs etc.)
     * 
     * @param  mixed $var
     * @param  bool  $noNewLines — even more compact version (without newlines)
     * 
     * @return string
     */
    public static function var($var, $noNewLines = false): string {
        if($noNewLines){
            $from = ["\t", "\r", "\n", '   ', '  ', '  ', '  ', '  ', '  ', ', )'];
            $to   = [' ',  '',   ' ',  ' ',   ' ',  ' ',  ' ',  ' ',  ' ',  ')'];
        }else{
            $from = ["\t", "\r", "=> \n", "array (\n", "\n)", '   ', '  ', '  ', '  ', '  ', '  ', "\n ", ",\n)", ',)'];
            $to   = [' ',  '',   '=> ',   'array (',   ') ',  ' ',   ' ',  ' ',  ' ',  ' ',  ' ',  "\n",  ')',    ')'];
        }
        return trim(str_replace($from, $to, var_export($var, true)), " \n\r\t\v\0,");
    }

    /**
     * Logging
     * 
     * @param  string $file   — use __FILE__.':'. __LINE__
     * @param  string $info   — description
     * @param  string $type   — e.g. info, warning, error, fatal etc.
     * @param  mixed  $export — data to be exported
     * 
     * @return int|false
     */
    public static function log($file, $type, $info, $export = []): int {
        $date = date(self::$conf['date']['full']);
        $dump = empty($export) ? '' : self::var($export)."\n";
        return file_put_contents(self::$conf['path']['logs']."/$type.log", "$date → $info\n$file\n$dump\n", FILE_APPEND);
    }
    
    /**
     * Format text for debug title, output example ($length = 64):
     * ----------------------------------------------------------------
     * --- String1                                          String2 ---
     * ----------------------------------------------------------------
     * 
     * @param  string  $string1
     * @param  string  $string2
     * @param  integer $length — max. line length
     * 
     * @return string
     */
    public static function textTitle(string $string1 = 'Blank', string $string2 = 'None', int $length = 128) {
        $halfLength  = floor($length / 2);
        $string1     = self::shortenStr("--- $string1 ", $halfLength);
        $string2     = self::shortenStr(" $string2", $halfLength - 4); // 4 is the length of " ---"
        return str_repeat('-', $length)
            . "\n$string1".str_repeat(' ', $length - strlen($string1.$string2))."$string2 ---\n"
            . str_repeat('-', $length)."\n";
    }

    /**
     * Debug display — start a debugging session. Returns filler to be used with each echo to push OB to the client.
     * 
     * @param  string  $title
     * @param  string  $subtitle
     * 
     * @return string
     */
    public static function debugDisplay(string $title, string $subtitle){
        // PHP settings
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        ini_set('max_execution_time', 600);
        ini_set('max_input_time', 600);

        // Common headers
        header('Cache-Control: no-cache, no-store, max-age=0, must-revalidate, post-check=0, pre-check=0', true);
        header('Content-Type: text/plain; charset=UTF-8', true);
        header('Content-Encoding: none', true); // ← important for OB

        // Turn OB on, display title + return a string used with each echo to force OB flush
        ob_implicit_flush();
        $obPush = str_repeat(' ', 4096);
        echo self::textTitle($title, $subtitle).$obPush;

        return $obPush;
    }
    
    /**
     * Debug check — display the result of a check with a label and optional error information.
     * Use in a manner:
     * ```php
     * PP::debugCheck('Check user session', isUserLoggedIn());
     * ```
     * 
     * @param  string  $label — description of the check
     * @param  mixed   $result — result of the check (true/false)
     * 
     * @return void
     */
    public static function debugCheck(mixed $label, $result = null) {
        global $obPush;
        echo ($result ? "[ ✅ DONE ] " : "[ ❌ FAIL ] ") . $label;
        if (!$result) $err = error_get_last();
        echo isset($err['message']) ? "\t\t\t💬 Last error: [{$err['type']}] {$err['message']}, file: {$err['file']}:{$err['line']}$obPush\n" : "$obPush\n";
    }
    
    /** ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ ✏️ https://w87.eu/?v=2026.12.12 ━━━
     * DataBase wrappers
     * 
     * 👉 NOTE: all methods use global $ppDb, which should be set to an instance of PPdb.
     *    This instance is included in a comment block at the end of this file.
     * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
    
    // Run a DB query. Returns false on error or PDOStatement on success (even for non-SELECT queries).
    public static function db(string $sql, array|null $args = null){
        global $ppDb;
        return $ppDb->run($sql, $args);
    }
    
    // Get a single value from DB (first column of the first row). Returns false on error or the value on success.
    public static function dbOne(string $sql, array|null $args = null, $column = 0){
        global $ppDb;
        return $ppDb->run($sql, $args)->fetchColumn($column);
    }
    
    // Get a single row from DB. Returns false on error or the row (array) on success.
    public static function dbRow(string $sql, array|null $args = null, int $mode = PDO::FETCH_DEFAULT, int $cursorOrientation = PDO::FETCH_ORI_NEXT, int $cursorOffset = 0){
        global $ppDb;
        return $ppDb->run($sql, $args)->fetch($mode, $cursorOrientation, $cursorOffset);
    }
    
    // Get multiple rows from DB. Returns false on error or the rows (array of arrays) on success.
    public static function dbAll(string $sql, array|null $args = null, int $mode = PDO::FETCH_DEFAULT){
        global $ppDb;
        return $ppDb->run($sql, $args)->fetchAll($mode);
    }

    /**
     * Insert a record into DB and return last insert ID. Returns false on error.
     * @param  string $table — table name without prefix (will be added automatically)
     * @param  array  $data  — column => value pairs
     * @return int|bool      — last insert ID or false on error
     */
    public static function dbInsert(string $table, array $data) {
        global $ppDb;
        $cols = array_keys($data);
        $sql = "INSERT INTO `{$ppDb->prefix}{$table}`
                (`" . implode('`, `', $cols) . '`) VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')';
        return $ppDb->run($sql, array_values($data)) ? $ppDb->lastInsertId() : false;
    }

    /**
     * Update records in DB.
     * @param  string $table — table name without prefix (will be added automatically)
     * @param  array  $data  — column => value pairs to update
     * @param  string $where — WHERE clause (without 'WHERE')
     * @param  array  $whereArgs — values for placeholders in $where
     * @return int|bool       — number of affected rows or false on error
     */
    public static function dbUpdate(string $table, array $data, string $where, array $whereArgs = []) {
        global $ppDb;
        $sql = "UPDATE `{$ppDb->prefix}{$table}`
                SET `" . implode('` = ?, `', array_keys($data)) . "` = ? WHERE $where";
        return $ppDb->run($sql, array_merge(array_values($data), $whereArgs))->rowCount();
    }

    /**
     * Delete records from DB.
     * @param  string $table — table name without prefix (will be added automatically)
     * @param  string $where — WHERE clause (without 'WHERE')
     * @param  array  $args  — values for placeholders in $where
     * @return int|bool      — number of affected rows or false on error
     */
    public static function dbDelete(string $table, string $where, array $args = []) {
        global $ppDb;
        return $ppDb->run("DELETE FROM `{$ppDb->prefix}{$table}` WHERE $where", $args)->rowCount();
    }

    /**
     * Get count of records in a table matching the condition.
     * @param  string $table — table name without prefix (will be added automatically)
     * @param  string $where — WHERE clause (without 'WHERE')
     * @param  array  $args  — values for placeholders in $where
     * @return int           — count of matching records
     */
    public static function dbCount(string $table, string $where = '1', array $args = []) {
        global $ppDb;
        return (int) self::dbOne("SELECT COUNT(*) FROM `{$ppDb->prefix}{$table}` WHERE $where", $args);
    }

    /**
     * Get ID for record with given data or insert if doesn't exist yet and return new ID
     * @param  string $table       — table name without prefix (will be added automatically)
     * @param  array  $checkCols   — column => value pairs to check for existing record
     * @param  array  $insertData  — column => value pairs to insert if no existing record is found (can be empty, then only $checkCols will be inserted)
     * @return int|bool            — ID of existing or new record, or false on error
     */
    public static function dbIdOrInsert(string $table, array $checkCols, array $insertData = []) {
        global $ppDb;
        
        // 1. Build WHERE clause to find existing record
        $whereArr = [];
        $checkArgs = [];
        foreach ($checkCols as $k => $v) {
            $whereArr[] = "`$k` = ?";
            $checkArgs[] = $v;
        }
        $whereSql = implode(' AND ', $whereArr);

        // 2. Try to get ID
        $id = self::dbOne("SELECT `id` FROM `{$ppDb->prefix}{$table}` WHERE $whereSql", $checkArgs);
        if ($id) return $id;

        // 3. Insert and return new ID
        return self::dbInsert($table, array_merge($checkCols, $insertData));
    }

    // @TODO: add dbUpsert / INSERT INTO ... ON DUPLICATE KEY UPDATE

}

/** ------------------------------------------------- https://w87.eu/?v=2026.02.12 ----
 * Database (PDO)
 * ------------------------------------------------------------------------------------ */

class PPdb extends PDO{
    public $prefix = '';

    public function run($sql, $args = null){
        try{

            if($args === null){
                return $this->query($sql);
            }

            $stmt = $this->prepare($sql);
            $stmt->execute($args);
            return $stmt;

        }catch(Exception $e){
            if(PP::$conf['debug']['dbQuery'])
                PP::log(__FILE__.':'. __LINE__, 'db-error', "PPdb Exception
ERROR:   ".$e->getMessage()."
REQUEST: {$_SERVER['REQUEST_METHOD']} {$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}
QUERY:   $sql
ARGS:    ".PP::var($args, true));

            return false;
        }
    }
}

/** ------------------------------------------------- https://w87.eu/?v=2026.02.12 ----
 * ✅ Example of use:
 * ------------------------------------------------------------------------------------

// New PP instance (starting the application)
$pp = new PP(['app' => 'my-test-app']);

// DB

try {
    $ppDb = new PPdb($pp->conf->db->connect.';dbname='.$pp->conf->db->name.';charset='.$pp->conf->db->charset, $pp->conf->db->user, $pp->conf->db->pass, [
        PDO::ATTR_ERRMODE                  => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE       => PDO::FETCH_ASSOC,
        PDO::ATTR_PERSISTENT               => true,
        PDO::ATTR_EMULATE_PREPARES         => false,
        PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        PDO::MYSQL_ATTR_FOUND_ROWS         => true
    ]);
    if($ppDb){
        $ppDb->prefix = $pp->conf->db->prefix ?? '';
        $ppDb->exec('USE '.$pp->conf->db->name);
    }
}catch(Exception $e){
    PP::log(__FILE__.':'. __LINE__, 'db-error', "PPdb Connection Exception: ".$e->getMessage());
}

// Some other examples:

echo $pp->request.'<br>';
echo $pp->conf->app.'<br>';
echo PP::humanDate().' '.PP::_('get', 'test');

var_dump(PP::dbAll('SELECT * FROM `announcements` LIMIT 3'));

*/
