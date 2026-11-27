<?php
/**
 * Compliance Alerts Synchronization Script
 * Fully compatible with XAMPP (offline) and Live Hosting (cPanel / GoDaddy)
 */

include 'connection.php';

$UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 '
    . '(KHTML, like Gecko) Chrome/124.0 Safari/537.36';

/* ---------------------------- HELPERS -------------------------------------- */
function httpGet($url)
{
    global $UA;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 60,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_USERAGENT      => $UA,
        CURLOPT_HTTPHEADER     => [
            'Accept: application/json, text/plain, */*',
            'Accept-Language: en-US,en;q=0.9',
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_ENCODING       => '',
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return array('body' => $body, 'code' => $code);
}

function pick($arr, $key, $default = '')
{
    if (!isset($arr[$key])) return $default;
    $v = $arr[$key];
    if (is_array($v)) {
        $last = null;
        foreach ($v as $el) {
            if (is_scalar($el)) $last = (string)$el;
        }
        return ($last !== null) ? $last : $default;
    }
    return $v;
}

function clamp255($s)
{
    $s = trim($s);
    return strlen($s) > 255 ? substr($s, 0, 254) : $s;
}

function stripHtml($html)
{
    if (!$html) return '';
    $s = preg_replace('/<[^>]+>/', ' ', (string)$html);
    $s = html_entity_decode($s, ENT_QUOTES, 'UTF-8');
    return trim(preg_replace('/\s+/', ' ', $s));
}

function validDate($s)
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $s, $m)) return false;
    return checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
}

function bestEfsaDate($item)
{
    $fields = ['published', 'issued', 'created', 'deposited', 'indexed'];
    foreach ($fields as $k) {
        if (isset($item[$k]['date-parts'][0]) && is_array($item[$k]['date-parts'][0])) {
            $dp = array_slice($item[$k]['date-parts'][0], 0, 3);
            if (count($dp) >= 3 && !empty($dp[0]) && !empty($dp[1]) && !empty($dp[2])) {
                return sprintf('%04d-%02d-%02d', $dp[0], $dp[1], $dp[2]);
            }
        }
    }
    foreach ($fields as $k) {
        if (isset($item[$k]['date-parts'][0]) && is_array($item[$k]['date-parts'][0])) {
            $dp = array_slice($item[$k]['date-parts'][0], 0, 3);
            if (count($dp) >= 2 && !empty($dp[0]) && !empty($dp[1])) {
                return sprintf('%04d-%02d-01', $dp[0], $dp[1]);
            }
        }
    }
    foreach ($fields as $k) {
        if (isset($item[$k]['date-parts'][0]) && is_array($item[$k]['date-parts'][0])) {
            $dp = array_slice($item[$k]['date-parts'][0], 0, 3);
            if (count($dp) >= 1 && !empty($dp[0])) {
                return sprintf('%04d-01-01', $dp[0]);
            }
        }
    }
    return date('Y-m-d');
}

/* Dynamically look up the canonical alert name from tblalert1.
   Returns the matched `name` where status='alerts', or $default. */
function alertName($con, $keyword, $default = '')
{
    $e = mysqli_real_escape_string($con, $keyword);
    $q = mysqli_query($con,
        "SELECT name FROM tblalert1
         WHERE status='alerts' AND name LIKE '%$e%'
         ORDER BY id ASC
         LIMIT 1");
    if ($q && ($row = mysqli_fetch_assoc($q))) return $row['name'];
    return $default;
}

function insertAlert($con, $date, $title, $link, $category, $force = false)
{
    $link  = trim($link);
    $title = trim($title);
    if ($link === '' || $title === '') return 'skip';

    if (!validDate($date)) $date = date('Y-m-d');

    // Use a 6-month cutoff to prevent online server timezone rejection issues
    $cutoff = date('Y-m-d', strtotime('-6 months'));
    if (!$force && $date < $cutoff) return 'skip';

    /* Resolve category + status from tblalert1 by the incoming keyword.
- tblalerts.category = tblalert1.name
- tblalerts.status   = tblalert1.id
       UK FOOD has no row in tblalert1, so its status stays '' (empty). */
    $e_key = mysqli_real_escape_string($con, $category);
    $rowQ  = mysqli_query($con,
        "SELECT id, name FROM tblalert1 WHERE name LIKE '%$e_key%' ORDER BY id ASC LIMIT 1");
    $catName  = $category;
    $statusId = '';
    if ($rowQ && ($row = mysqli_fetch_assoc($rowQ))) {
        $catName  = $row['name'];
        $statusId = (string)$row['id'];
    }

    $e_date   = mysqli_real_escape_string($con, $date);
    $e_title  = mysqli_real_escape_string($con, clamp255($title));
    $e_link   = mysqli_real_escape_string($con, clamp255($link));
    $e_cat    = mysqli_real_escape_string($con, $catName);
    $e_status = mysqli_real_escape_string($con, $statusId);

    $check = mysqli_query($con, "SELECT id FROM tblalerts WHERE weblink='$e_link' LIMIT 1");
    if ($check && mysqli_num_rows($check) > 0) return 'skip';

    $sql = "INSERT INTO tblalerts (`date`,`ques`,`weblink`,`category`,`status`)
            VALUES ('$e_date','$e_title','$e_link','$e_cat','$e_status')";
    $ok = mysqli_query($con, $sql);
    if (!$ok) $GLOBALS['lastSqlError'] = mysqli_error($con);
    return $ok ? 'add' : 'error';
}

/* ---------------------------- EFSA (Crossref 1831-4732) -------------------- */
function syncEfsa($con)
{
    $added = 0;
    $skipped = 0;
    $errors = 0;

    $cat = alertName($con, 'EFSA', 'EFSA ALERT');

    $url = 'https://api.crossref.org/journals/1831-4732/works?' . http_build_query([
        'rows'   => 200,
        'sort'   => 'published',
        'order'  => 'desc',
        'select' => 'DOI,title,published,issued,created,deposited,indexed,URL',
        'mailto' => 'compliance@rtnts.co.uk',
    ]);

    $r = httpGet($url);
    if ($r['body'] === false || $r['code'] != 200) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 0);
    }

    $json  = json_decode($r['body'], true);
    $items = isset($json['message']['items']) ? $json['message']['items'] : [];
    if (empty($items)) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 1);
    }

    foreach ($items as $it) {
        $doi = isset($it['DOI']) ? $it['DOI'] : '';
        if (!$doi) continue;

        $title = '';
        if (isset($it['title'])) {
            $title = is_array($it['title'])
                ? (isset($it['title'][0]) ? $it['title'][0] : '')
                : $it['title'];
        }
        $title = stripHtml($title);
        if ($title === '') $title = '(Untitled)';
        $link = isset($it['URL']) ? $it['URL'] : ('https://doi.org/' . $doi);

        $date = bestEfsaDate($it);

        $res = insertAlert($con, $date, $title, $link, $cat);
        if ($res === 'add')      $added++;
        elseif ($res === 'skip') $skipped++;
        else                     $errors++;
    }

    return array('added' => $added, 'skipped' => $skipped, 'errors' => $errors, 'pages' => 1);
}

function syncFda($con)
{
    $added = 0;
    $skipped = 0;
    $errors = 0;

    $cat = alertName($con, 'FDA', 'FDA ALERTS');

    $url = 'https://www.fsis.usda.gov/fsis/api/recall/v/1?start=0&size=25';

    $r = httpGet($url);
    if ($r['body'] === false || $r['code'] != 200) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 0);
    }

    $data = json_decode($r['body'], true);
    if (isset($data['results']))   $page = $data['results'];
    elseif (isset($data['rows']))  $page = $data['rows'];
    elseif (isset($data['items'])) $page = $data['items'];
    else                           $page = $data;

    if (!is_array($page) || empty($page)) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 1);
    }

    foreach ($page as $it) {
        if (!is_array($it)) continue;

        $title = stripHtml(pick($it, 'field_title', ''));
        if ($title === '') {
            $firm = '';
            $est  = isset($it['field_establishment']) ? $it['field_establishment'] : [];
            if (is_array($est) && !empty($est)) {
                $firm = stripHtml(implode(', ', $est));
            }
            $prod = '';
            $pi   = isset($it['field_product_items']) ? $it['field_product_items'] : [];
            if (is_array($pi) && !empty($pi)) {
                $prod = stripHtml(implode(', ', $pi));
            }
            $title = trim($firm . ($firm && $prod ? ' - ' : '') . $prod);
            if ($title === '') $title = '(Untitled recall)';
        }

        $link = pick($it, 'field_recall_url', '');
        if (!$link) {
            $num = pick($it, 'field_recall_number', '');
            $link = $num
                ? 'https://www.fsis.usda.gov/recalls/all-recalls?search=' . urlencode($num)
                : 'https://www.fsis.usda.gov/recalls/all-recalls';
        }

        $dateRaw = pick($it, 'field_recall_date', '');
        $date = $dateRaw ? date('Y-m-d', strtotime($dateRaw)) : date('Y-m-d');

        $res = insertAlert($con, $date, $title, $link, $cat);
        if ($res === 'add')      $added++;
        elseif ($res === 'skip') $skipped++;
        else                     $errors++;
    }

    return array('added' => $added, 'skipped' => $skipped, 'errors' => $errors, 'pages' => 1);
}

function syncFsa($con)
{
    $added = 0;
    $skipped = 0;
    $errors = 0;

    $cat = alertName($con, 'FSA', 'FSA ALERT');

    $since = date('Y-m-01');
    $url = 'https://data.food.gov.uk/food-alerts/id?_format=json&since=' . $since;

    $r = httpGet($url);
    if ($r['body'] === false || $r['code'] != 200) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 0);
    }

    $data = json_decode($r['body'], true);
    if (!is_array($data)) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 1);
    }

    if (!empty($data['items']))       $all = $data['items'];
    elseif (!empty($data['@graph']))  $all = $data['@graph'];
    elseif (!empty($data['results'])) $all = $data['results'];
    elseif (isset($data[0]))          $all = $data;
    else                              $all = [];

    if (empty($all)) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 1);
    }

    foreach ($all as $it) {
        if (!is_array($it)) continue;

        $typeRaw = (string)pick($it, 'type', pick($it, 'alertType', ''));
        $type = '';
        if ($typeRaw !== '') {
            $seg = rtrim($typeRaw, '/');
            $seg = substr($seg, strrpos($seg, '/') + 1);
            if ($seg !== '' && strcasecmp($seg, 'Alert') !== 0) $type = strtoupper($seg);
        }

        $title = stripHtml(pick($it, 'title', pick($it, 'description', '')));
        if ($title === '') $title = '(Untitled alert)';
        if ($type !== '')  $title = '[' . $type . '] ' . $title;

        $link = pick($it, 'alertURL', pick($it, 'link', pick($it, '@id', pick($it, 'url', ''))));
        if (!$link) {
            $n = pick($it, 'notation', '');
            $link = $n
                ? 'https://www.food.gov.uk/search?q=' . urlencode($n)
                : 'https://www.food.gov.uk/news-alerts';
        }

        $dateRaw = pick(
            $it,
            'created',
            pick(
                $it,
                'issued',
                pick(
                    $it,
                    'modified',
                    pick(
                        $it,
                        'startDate',
                        pick($it, 'published', '')
                    )
                )
            )
        );
        $date = $dateRaw ? date('Y-m-d', strtotime($dateRaw)) : date('Y-m-d');

        $res = insertAlert($con, $date, $title, $link, $cat);
        if ($res === 'add')      $added++;
        elseif ($res === 'skip') $skipped++;
        else                     $errors++;
    }

    return array('added' => $added, 'skipped' => $skipped, 'errors' => $errors, 'pages' => 1);
}

function syncUk($con)
{
    $added = 0;
    $skipped = 0;
    $errors = 0;

    $cat = alertName($con, 'UK', 'UK FOOD');

    $base = 'https://api.ukhsa-dashboard.data.gov.uk/themes/infectious_disease/'
        . 'sub_themes/gastrointestinal/topics/C-difficile/geography_types/Nation/'
        . 'geographies/England/metrics/c-difficile_cases_countsByOnsetTypeByMonth';

    $url = $base . '?page=1&page_size=365';

    $r = httpGet($url);
    if ($r['body'] === false || $r['code'] != 200) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 0);
    }

    $json = json_decode($r['body'], true);
    if (!is_array($json)) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 1);
    }

    $results = isset($json['results']) ? $json['results'] : [];
    if (empty($results)) {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 1);
    }

    $latestMonth = '';
    foreach ($results as $it) {
        if (!is_array($it)) continue;
        $d = isset($it['date']) ? $it['date'] : '';
        if (is_string($d) && strlen($d) >= 10 && substr($d, 0, 10) > $latestMonth) {
            $latestMonth = substr($d, 0, 10);
        }
    }
    if ($latestMonth === '') {
        return array('added' => 0, 'skipped' => 0, 'errors' => 0, 'pages' => 1);
    }

    foreach ($results as $it) {
        if (!is_array($it)) continue;

        $date = isset($it['date']) ? $it['date'] : '';
        if ($date === '' || strlen($date) < 10) $date = date('Y-m-d');
        else $date = substr($date, 0, 10);

        if ($date !== $latestMonth) continue;

        $geo    = pick($it, 'geography', 'England');
        $topic  = pick($it, 'topic', 'C-difficile');
        $strat  = pick($it, 'stratum', 'all');
        $val    = pick($it, 'metric_value', '');

        $title = 'UKHSA: ' . $topic . ' cases - ' . $geo
            . ' - ' . $strat . ' - ' . $val . ' (' . $date . ')';
        $title = stripHtml($title);

        $frag = $date . '|' . substr($strat, 0, 60) . '|'
            . pick($it, 'sex', 'all') . '|' . pick($it, 'age', 'all');
        $link = $base . '#' . $frag;

        $res = insertAlert($con, $date, $title, $link, $cat, true);
        if ($res === 'add')      $added++;
        elseif ($res === 'skip') $skipped++;
        else                     $errors++;
    }

    return array(
        'added'   => $added,
        'skipped' => $skipped,
        'errors'  => $errors,
        'pages'   => 1,
        'latest'  => $latestMonth,
    );
}

/* ---------------------------- RUN ALL FOUR --------------------------------- */
header("Content-Type: text/plain; charset=utf-8");

$efsa = syncEfsa($con);
$fda  = syncFda($con);
$fsa  = syncFsa($con);
$uk   = syncUk($con);

if (!empty($GLOBALS['lastSqlError'])) {
    echo "Last INSERT error: " . $GLOBALS['lastSqlError'] . "\n";
}

$res = mysqli_query($con, "SELECT a.category, t.status, COUNT(*) AS c
    FROM tblalerts a
    LEFT JOIN tblalert1 t ON t.name = a.category
    GROUP BY a.category, t.status
    ORDER BY c DESC
");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        echo $row['category'] . " : " . $row['c']
            . " (" . ($row['status'] ?: 'unmapped') . ")\n";
    }
}

$con->close();