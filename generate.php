<?php
/**
 * SteamCMD command generator.
 *
 * Resolves Steam Workshop collections via the official Steam Web API
 * (no API key required) instead of scraping the HTML pages. This is
 * more reliable, supports nested collections and avoids rate-limit
 * problems with steamcommunity.com.
 *
 * Endpoints used:
 * - ISteamRemoteStorage/GetCollectionDetails   (collection -> item ids)
 * - ISteamRemoteStorage/GetPublishedFileDetails (item ids -> app id)
 */

// Deployment config (falls back to the sample for fresh checkouts)
if (file_exists(__DIR__ . '/includes/config.php')) {
    require_once __DIR__ . '/includes/config.php';
} else {
    require_once __DIR__ . '/includes/config.sample.php';
}

if (isset($_SERVER['HTTP_ORIGIN'])) {
    if (in_array($_SERVER['HTTP_ORIGIN'], ALLOWED_ORIGINS, true)) {
        header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
        header('Access-Control-Allow-Methods: POST, GET');
        header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
    }
}

/**
 * Anonymizes an IP address for GDPR-friendly logging:
 * IPv4 -> last octet zeroed, IPv6 -> truncated to the /48 prefix.
 */
function anonymizeIp($ip) {
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        return preg_replace('/\.\d+$/', '.0', $ip);
    }
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
        $parts = explode(':', $ip);
        return implode(':', array_slice($parts, 0, 3)) . '::';
    }
    return 'unknown';
}

/**
 * Makes a client-supplied value safe for a one-line log entry: control
 * characters (line breaks above all) would let a visitor forge entries.
 */
function cleanForLog($value) {
    return substr(preg_replace('/[\x00-\x1F\x7F]+/', ' ', (string)$value), 0, 500);
}

function logButtonClick($type, $source) {
    $logDir = __DIR__ . '/logs';
    $logFile = $logDir . '/user_interactions.log';

    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $logEntry = sprintf(
        "[%s] Action: %s, Source: %s, IP: %s, UA: %s\n",
        date('Y-m-d H:i:s'),
        $type,
        $source,
        anonymizeIp($_SERVER['REMOTE_ADDR'] ?? ''),
        cleanForLog($_SERVER['HTTP_USER_AGENT'] ?? 'unknown')
    );

    if (@file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX) === false) {
        error_log("Failed to write to interaction log file: " . $logFile);
    }
}

// Click counter handler
if (isset($_GET['countButtonClick'])) {
    $type = $_GET['type'] ?? 'download';
    $source = $_GET['source'] ?? 'web';

    // Only the values our own pages and the browser script send are counted
    if (in_array($type, ['download', 'clipboard'], true)
        && in_array($source, ['web', 'tampermonkey'], true)) {
        logButtonClick($type, $source);
    } else {
        http_response_code(400);
    }
    exit;
}

class WorkshopCollectionProcessor {
    private const API_COLLECTION_DETAILS = 'https://api.steampowered.com/ISteamRemoteStorage/GetCollectionDetails/v1/';
    private const API_FILE_DETAILS = 'https://api.steampowered.com/ISteamRemoteStorage/GetPublishedFileDetails/v1/';
    private const MAX_COLLECTION_DEPTH = 5;
    private const DETAILS_BATCH_SIZE = 100;
    // An author's favourites can run into thousands; 10,000 is about a
    // minute of detail requests
    private const MAX_LIST_ITEMS = 10000;
    // Links and ids in one go on the website; a collection counts as one
    private const MAX_ENTRIES = 100;

    private $logFile;
    // Contents of the collections asked so far, by id
    private $collections = [];
    private $userAgent = 'Mozilla/5.0 (compatible; Workshop Collection Helper/3.0; +https://softknight.de)';

    public function __construct() {
        $logDir = __DIR__ . '/logs';
        $this->logFile = $logDir . '/collection_logs.txt';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        if (!file_exists($this->logFile)) {
            @touch($this->logFile);
            @chmod($this->logFile, 0644);
        }
    }

    private function logAccess($ids) {
        $logEntry = sprintf(
            "[%s] Workshop ids processed: %s (IP: %s, UA: %s)\n",
            date('Y-m-d H:i:s'),
            cleanForLog($ids),
            anonymizeIp($_SERVER['REMOTE_ADDR'] ?? ''),
            cleanForLog($_SERVER['HTTP_USER_AGENT'] ?? 'unknown')
        );

        if (@file_put_contents($this->logFile, $logEntry, FILE_APPEND | LOCK_EX) === false) {
            error_log("Failed to write to log file: " . $this->logFile);
        }
    }

    public function processRequest() {
        try {
            if ($_SERVER["REQUEST_METHOD"] !== "POST") {
                throw new Exception('Invalid request method');
            }

            $entries = $this->parseEntries($_POST["collectionURL"] ?? '');

            $result = $this->processEntries($entries['ids']);

            $this->logAccess(implode(',', $entries['ids']));

            $response = [
                'success' => true,
                'downloadCommands' => formatCommandScript($result['commands'])
            ];

            $warnings = [];
            if (!empty($entries['invalid'])) {
                $shown = array_slice($entries['invalid'], 0, 5);
                $more = count($entries['invalid']) - count($shown);
                $warnings[] = 'Not recognized and skipped: ' . implode(', ', $shown)
                    . ($more > 0 ? " and {$more} more" : '') . '.';
            }
            if (!empty($result['warning'])) {
                $warnings[] = $result['warning'];
            }
            if (!empty($warnings)) {
                $response['warning'] = implode(' ', $warnings);
            }

            return $response;

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Commands for a plain list of mod ids, as the browser script collects
     * them from a profile's lists (subscriptions, an author's items,
     * favourites). Each mod's game is asked from Steam, as for collections:
     * an author's list can span several games. The app id the script sends
     * - the game filter of the page, if any - only fills in for mods Steam
     * does not resolve.
     *
     * @return array{success: bool, downloadCommands?: string, warning?: string, error?: string}
     */
    public function processModList($modIds, $fallbackAppId) {
        try {
            if (!is_array($modIds)) {
                throw new Exception('Invalid mod list');
            }

            $ids = [];
            foreach ($modIds as $modId) {
                $modId = (string)$modId;
                if (ctype_digit($modId) && $modId !== '0' && !in_array($modId, $ids, true)) {
                    $ids[] = $modId;
                }
            }
            if (empty($ids)) {
                throw new Exception('No valid mod IDs found');
            }
            if (count($ids) > self::MAX_LIST_ITEMS) {
                throw new Exception('The list has more than ' . self::MAX_LIST_ITEMS . ' mods. Please filter it to one game on Steam first.');
            }

            $fallback = (is_string($fallbackAppId) && ctype_digit($fallbackAppId)) ? (int)$fallbackAppId : 0;
            $details = $this->fetchFileDetails($ids);

            $commands = [];
            $skipped = 0;
            foreach ($ids as $id) {
                $appId = $details[$id] ?? $fallback;
                if ($appId > 0) {
                    $commands[] = sprintf('workshop_download_item %d %s', $appId, $id);
                } else {
                    $skipped++;
                }
            }

            if (empty($commands)) {
                throw new Exception('None of the mods could be resolved on Steam');
            }

            $response = [
                'success' => true,
                'downloadCommands' => formatCommandScript($commands)
            ];
            if ($skipped > 0) {
                $response['warning'] = "Note: {$skipped} item(s) could not be resolved and were skipped.";
            }
            return $response;

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Splits the form's text into Workshop ids: links and plain ids, separated
     * by spaces, line breaks, commas or semicolons. A single link, as the
     * browser script sends it, is simply a list of one.
     *
     * @return array{ids: string[], invalid: string[]}
     */
    private function parseEntries($input) {
        // PHP turns "collectionURL[]=..." into an array
        if (!is_string($input) || !preg_match('//u', $input)) {
            throw new Exception('Invalid input');
        }

        $ids = [];
        $invalid = [];
        foreach (preg_split('/[\s\p{Z},;]+/u', $input, -1, PREG_SPLIT_NO_EMPTY) as $entry) {
            $id = $this->extractWorkshopId($entry);
            if ($id === null) {
                $invalid[] = preg_replace('/^(.{57}).{4,}$/us', '$1...', $entry);
            } elseif (!in_array($id, $ids, true)) {
                $ids[] = $id;
                if (count($ids) > self::MAX_ENTRIES) {
                    throw new Exception('Please enter at most ' . self::MAX_ENTRIES . ' links or IDs at once. Collections count as one.');
                }
            }
        }

        if (empty($ids)) {
            throw new Exception('No Steam Workshop link or ID found. Example: https://steamcommunity.com/sharedfiles/filedetails/?id=123456789');
        }

        return ['ids' => $ids, 'invalid' => $invalid];
    }

    /** The id in a Workshop link, or the entry itself if it is an id; null for anything else. */
    private function extractWorkshopId($entry) {
        $link = '#^(?:https?://)?(?:www\.)?steamcommunity\.com/(?:sharedfiles|workshop)/filedetails/?\?(?:[^\#]*&)?id=([1-9]\d{0,19})(?:[&\#].*)?$#iD';
        if (preg_match('/^[1-9]\d{0,19}$/D', $entry)) {
            return $entry;
        }
        return preg_match($link, $entry, $matches) ? $matches[1] : null;
    }

    /**
     * Resolves the entered ids to SteamCMD commands. Collections, nested ones
     * included, are replaced by their mods; anything else is a mod itself.
     * A mod that turns up more than once is downloaded once.
     *
     * @return array{commands: array, warning: ?string}
     */
    private function processEntries(array $entryIds) {
        $this->loadCollections($entryIds);

        $itemIds = [];
        $visited = [];
        foreach ($entryIds as $entryId) {
            if (empty($this->collections[$entryId])) {
                $itemIds[$entryId] = $entryId;
            } else {
                $this->collectItemIds($entryId, $itemIds, $visited, 0);
            }
        }
        // PHP makes numeric keys integers, the values are still strings
        $itemIds = array_values($itemIds);

        if (count($itemIds) > self::MAX_LIST_ITEMS) {
            throw new Exception('That is more than ' . self::MAX_LIST_ITEMS . ' mods. Please split them up.');
        }

        // Resolve the app id for each item
        $details = $this->fetchFileDetails($itemIds);

        $commands = [];
        $skipped = 0;

        foreach ($itemIds as $itemId) {
            $appId = $details[$itemId] ?? null;
            if ($appId !== null) {
                $commands[] = sprintf('workshop_download_item %d %s', $appId, $itemId);
            } else {
                $skipped++;
            }
        }

        if (empty($commands)) {
            throw new Exception('Collection appears to be empty or the items are not accessible');
        }

        $warning = $skipped > 0
            ? "Note: {$skipped} item(s) could not be resolved and were skipped."
            : null;

        return ['commands' => $commands, 'warning' => $warning];
    }

    /**
     * Asks Steam for the contents of several collections in one request and
     * keeps them. Ids that are no collection get an empty list.
     */
    private function loadCollections(array $ids) {
        $missing = [];
        foreach ($ids as $id) {
            if (!isset($this->collections[$id])) {
                $this->collections[$id] = [];
                $missing[] = $id;
            }
        }

        foreach (array_chunk($missing, self::DETAILS_BATCH_SIZE) as $chunk) {
            $postData = ['collectioncount' => (string)count($chunk)];
            foreach ($chunk as $i => $id) {
                $postData["publishedfileids[{$i}]"] = $id;
            }

            $response = $this->postToApi(self::API_COLLECTION_DETAILS, $postData);
            foreach ($response['response']['collectiondetails'] ?? [] as $details) {
                if ((int)($details['result'] ?? 0) === 1 && isset($details['publishedfileid'])) {
                    $this->collections[$details['publishedfileid']] = $details['children'] ?? [];
                }
            }
        }
    }

    private function collectItemIds($collectionId, array &$itemIds, array &$visited, $depth) {
        if ($depth > self::MAX_COLLECTION_DEPTH || isset($visited[$collectionId])) {
            return;
        }
        $visited[$collectionId] = true;

        $children = [];
        $nested = [];
        foreach ($this->collections[$collectionId] ?? [] as $child) {
            $childId = (string)($child['publishedfileid'] ?? '');
            if (ctype_digit($childId)) {
                // filetype 2 marks a nested collection
                $isCollection = (int)($child['filetype'] ?? 0) === 2;
                $children[] = [$childId, $isCollection];
                if ($isCollection) {
                    $nested[] = $childId;
                }
            }
        }
        if ($depth < self::MAX_COLLECTION_DEPTH) {
            $this->loadCollections($nested);
        }

        foreach ($children as [$childId, $isCollection]) {
            if ($isCollection) {
                $this->collectItemIds($childId, $itemIds, $visited, $depth + 1);
            } else {
                $itemIds[$childId] = $childId;
            }
        }
    }

    /**
     * Fetches the consumer app id for each item id.
     *
     * @return array<string, int> map of item id => app id
     */
    private function fetchFileDetails(array $itemIds) {
        $result = [];

        foreach (array_chunk($itemIds, self::DETAILS_BATCH_SIZE) as $chunkIndex => $chunk) {
            if ($chunkIndex > 0) {
                usleep(250000); // stay well below any API rate limit
            }

            $postData = ['itemcount' => (string)count($chunk)];
            foreach ($chunk as $i => $id) {
                $postData["publishedfileids[{$i}]"] = $id;
            }

            $response = $this->postToApi(self::API_FILE_DETAILS, $postData);
            $detailsList = $response['response']['publishedfiledetails'] ?? [];

            foreach ($detailsList as $details) {
                $id = $details['publishedfileid'] ?? null;
                if ($id === null || (int)($details['result'] ?? 0) !== 1) {
                    continue;
                }

                $appId = (int)($details['consumer_app_id'] ?? $details['creator_app_id'] ?? 0);
                if ($appId > 0) {
                    $result[$id] = $appId;
                }
            }
        }

        return $result;
    }

    private function postToApi($url, array $postData) {
        $body = $this->httpPost($url, http_build_query($postData));

        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            throw new Exception('Unexpected response from the Steam Web API');
        }

        return $decoded;
    }

    /**
     * HTTPS POST helper. Prefers cURL (available on virtually every
     * shared host); falls back to stream wrappers where cURL is missing
     * but allow_url_fopen/openssl are enabled.
     */
    private function httpPost($url, $content) {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $content,
                CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 3,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_USERAGENT => $this->userAgent,
                CURLOPT_SSL_VERIFYPEER => true
            ]);

            $body = curl_exec($ch);

            if ($body === false) {
                $error = curl_error($ch);
                curl_close($ch);
                throw new Exception("Could not reach the Steam Web API. Last error: {$error}");
            }

            curl_close($ch);
            return $body;
        }

        $options = [
            'http' => [
                'method' => 'POST',
                'user_agent' => $this->userAgent,
                'timeout' => 30,
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $content,
                'ignore_errors' => true
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true
            ]
        ];

        $body = @file_get_contents($url, false, stream_context_create($options));

        if ($body === false) {
            $lastError = error_get_last()['message'] ?? 'Unknown error';
            throw new Exception("Could not reach the Steam Web API. Last error: {$lastError}");
        }

        return $body;
    }
}

/**
 * Wraps download commands in the standard SteamCMD script header.
 */
function formatCommandScript(array $commands) {
    $header = [
        "// Steam Workshop Collection Download Commands",
        "// Generated: " . date('Y-m-d H:i:s'),
        "// Note: Some items may require Steam login",
        "",
        "@ShutdownOnFailedCommand 0",
        "@NoPromptForPassword 1",
        "force_install_dir ./",
        "login anonymous",
        ""
    ];

    return implode("\n", array_merge($header, $commands, ["quit"]));
}

// Error reporting only in development
if (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Request handler
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

if (isset($_POST['modIds'])) {
    // Mod id list from the Tampermonkey script; older versions of the
    // script always send an app id, newer ones only with a game filter
    // PHP turns "modIds[]=..." into an array; that is not a JSON list
    $modIds = is_string($_POST['modIds']) ? json_decode($_POST['modIds']) : null;
    $processor = new WorkshopCollectionProcessor();
    echo json_encode($processor->processModList($modIds, $_POST['appId'] ?? ''));
} else {
    // Links and ids from the website form, or one collection from the browser script
    $processor = new WorkshopCollectionProcessor();
    echo json_encode($processor->processRequest());
}
