<?php
/**
 * Cloudflare D1 HTTP API Client (mysqli-compatible wrapper for PHP)
 */

class D1Result {
    private $rows = [];
    private $pointer = 0;
    public $num_rows = 0;

    public function __construct(array $rows) {
        $this->rows = array_values($rows);
        $this->num_rows = count($this->rows);
    }

    public function fetch_assoc() {
        if ($this->pointer >= $this->num_rows) {
            return null;
        }
        return $this->rows[$this->pointer++];
    }

    public function fetch_array() {
        $assoc = $this->fetch_assoc();
        if ($assoc === null) {
            return null;
        }
        return array_merge(array_values($assoc), $assoc);
    }

    public function data_seek($offset) {
        $offset = (int)$offset;
        if ($offset >= 0 && $offset < $this->num_rows) {
            $this->pointer = $offset;
            return true;
        }
        return false;
    }
}

class D1Connection {
    private $accountId;
    private $databaseId;
    private $apiToken;

    public $connect_error = null;
    public $error = '';
    public $insert_id = 0;
    public $affected_rows = 0;

    public function __construct($accountId, $databaseId, $apiToken) {
        $this->accountId = trim((string)$accountId);
        $this->databaseId = trim((string)$databaseId);
        $this->apiToken = trim((string)$apiToken);

        if ($this->accountId === '' || $this->databaseId === '' || $this->apiToken === '') {
            $this->connect_error = 'Cloudflare D1 credentials are missing.';
        } elseif (!function_exists('curl_init')) {
            $this->connect_error = 'PHP cURL extension is required for Cloudflare D1.';
        }
    }

    public function real_escape_string($str) {
        $str = str_replace("\0", '', (string)$str);
        return str_replace("'", "''", $str);
    }

    public function query($sql) {
        $this->error = '';
        $url = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );

        $payload = json_encode(['sql' => $sql]);
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->apiToken,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            $this->error = 'D1 request failed: ' . $curlError;
            return false;
        }

        $data = json_decode($response, true);
        if (!is_array($data) || empty($data['success'])) {
            $msg = 'D1 query error (HTTP ' . $httpCode . ')';
            if (!empty($data['errors'][0]['message'])) {
                $msg .= ': ' . $data['errors'][0]['message'];
            }
            $this->error = $msg;
            return false;
        }

        $resultBlock = $data['result'][0] ?? [];
        if (isset($resultBlock['meta']['last_row_id'])) {
            $this->insert_id = (int)$resultBlock['meta']['last_row_id'];
        }
        if (isset($resultBlock['meta']['changes'])) {
            $this->affected_rows = (int)$resultBlock['meta']['changes'];
        }

        $trimmed = ltrim($sql);
        $isRead = preg_match('/^(SELECT|PRAGMA|WITH|EXPLAIN)\b/i', $trimmed) === 1;
        if ($isRead) {
            return new D1Result($resultBlock['results'] ?? []);
        }

        return true;
    }
}
