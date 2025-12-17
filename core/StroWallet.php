<?php
class StroWallet
{
    private $baseUrl;
    private $publicKey;
    private $secretKey;

    public function __construct($pdo)
    {
        $stmt = $pdo->prepare("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('strowallet_url', 'strowallet_public_key', 'strowallet_secret_key')");
        $stmt->execute();
        $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        $this->baseUrl = rtrim($settings['strowallet_url'] ?? 'https://api.strowallet.com/v1/', '/');
        $this->publicKey = $settings['strowallet_public_key'] ?? '';
        $this->secretKey = $settings['strowallet_secret_key'] ?? '';
    }

    private function request($endpoint, $method = 'POST', $data = [])
    {
        $curl = curl_init();

        $url = $this->baseUrl . $endpoint;

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->secretKey // Assuming Secret Key is used for server-to-server
        ];

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ];

        if ($method === 'POST' || $method === 'PUT') {
            $options[CURLOPT_POSTFIELDS] = json_encode($data);
        }

        curl_setopt_array($curl, $options);

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($err) {
            return ['success' => false, 'message' => 'cURL Error: ' . $err];
        }

        $body = json_decode($response, true);

        // Log response for debugging
        // file_put_contents(__DIR__ . '/../logs/strowallet.log', date('Y-m-d H:i:s') . " - Request to $endpoint: " . json_encode($body) . "\n", FILE_APPEND);

        return ['success' => $httpCode >= 200 && $httpCode < 300, 'data' => $body, 'http_code' => $httpCode];
    }

    public function createVirtualAccount($user, $kyc)
    {
        // This payload depends on StroWallet's actual API requirement
        // Assuming a standard payload for creating a virtual account
        $payload = [
            'account_name' => $user['full_name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'bvn' => $kyc['id_number'], // Assuming ID number is BVN or similar
            'reference' => 'USR_' . $user['id'] . '_' . time()
        ];

        // Try to create virtual account directly
        // Adjust endpoint as per actual documentation
        $response = $this->request('/virtual-accounts', 'POST', $payload);

        if ($response['success'] && isset($response['data']['account_number'])) {
            return [
                'success' => true,
                'bank_name' => $response['data']['bank_name'] ?? 'StroWallet Bank',
                'account_number' => $response['data']['account_number'],
                'account_name' => $response['data']['account_name'] ?? $user['full_name']
            ];
        }

        // If structure is different (e.g. data is inside 'data' key)
        if ($response['success'] && isset($response['data']['data']['account_number'])) {
            return [
                'success' => true,
                'bank_name' => $response['data']['data']['bank_name'] ?? 'StroWallet Bank',
                'account_number' => $response['data']['data']['account_number'],
                'account_name' => $response['data']['data']['account_name'] ?? $user['full_name']
            ];
        }

        return ['success' => false, 'message' => $response['data']['message'] ?? 'Failed to create virtual account'];
    }
}
