<?php
/**
 * 115开放平台 授权模块
 * 115 Open Platform Auth Module
 *
 * @author 尘墨成 (dustink)
 */
namespace Open115;

class Auth
{
    const PASSPORT_API = 'https://passportapi.115.com';
    const QRCODE_API = 'https://qrcodeapi.115.com';

    private $clientId;

    public function __construct(string $clientId)
    {
        $this->clientId = $clientId;
    }

    /**
     * 获取设备码和二维码内容
     * Get device code and QR content
     *
     * @param array $params 参数：
     *   - code_challenge (string, 必须) PKCE code_challenge
     *   - code_challenge_method (string, 必须) PKCE code_challenge_method，推荐 sha256
     * @return array
     */
    public function getDeviceCode(array $params)
    {
        if (empty($params['code_challenge']) || empty($params['code_challenge_method'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'code_challenge 和 code_challenge_method 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PASSPORT_API . '/open/authDeviceCode', 'POST', [
            'client_id' => $this->clientId,
            'code_challenge' => $params['code_challenge'],
            'code_challenge_method' => $params['code_challenge_method']
        ]);
    }

    /**
     * 轮询二维码状态
     * Poll QR code status
     *
     * @param array $params 参数：
     *   - uid (string, 必须) 设备码
     *   - time (int, 必须) 校验时间戳
     *   - sign (string, 必须) 校验签名
     * @return array
     */
    public function pollDeviceStatus(array $params)
    {
        if (empty($params['uid']) || empty($params['time']) || empty($params['sign'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'uid、time、sign 为必填',
                'data' => null
            ];
        }
        return Http::request(self::QRCODE_API . '/get/status/', 'GET', [
            'uid' => $params['uid'],
            'time' => $params['time'],
            'sign' => $params['sign']
        ]);
    }

    /**
     * 用设备码换取 access_token
     * Exchange device code for access_token
     *
     * @param array $params 参数：
     *   - uid (string, 必须) 设备码
     *   - code_verifier (string, 必须) PKCE code_verifier
     * @return array
     */
    public function getAccessTokenByDeviceCode(array $params)
    {
        if (empty($params['uid']) || empty($params['code_verifier'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'uid 和 code_verifier 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PASSPORT_API . '/open/deviceCodeToToken', 'POST', [
            'uid' => $params['uid'],
            'code_verifier' => $params['code_verifier']
        ]);
    }

    /**
     * 获取授权码模式授权URL
     * Get authorize URL for authorization code flow
     *
     * @param array $params 参数：
     *   - redirect_uri (string, 必须) 回调地址
     *   - state (string, 可选) 防CSRF随机串
     * @return string
     */
    public function getAuthorizeUrl(array $params): string
    {
        if (empty($params['redirect_uri'])) {
            return '';
        }
        $query = [
            'client_id' => $this->clientId,
            'redirect_uri' => $params['redirect_uri'],
            'response_type' => 'code',
        ];
        if (!empty($params['state'])) {
            $query['state'] = $params['state'];
        }
        return self::PASSPORT_API . '/open/authorize?' . http_build_query($query);
    }

    /**
     * 用授权码换取 access_token
     * Exchange auth code for access_token
     *
     * @param array $params 参数：
     *   - client_secret (string, 必须) APP Secret
     *   - code (string, 必须) 授权码
     *   - redirect_uri (string, 必须) 回调地址
     * @return array
     */
    public function getAccessTokenByAuthCode(array $params)
    {
        $required = ['client_secret', 'code', 'redirect_uri'];
        foreach ($required as $field) {
            if (empty($params[$field])) {
                return [
                    'success' => false,
                    'code' => -10,
                    'message' => $field . ' 为必填',
                    'data' => null
                ];
            }
        }
        return Http::request(self::PASSPORT_API . '/open/authCodeToToken', 'POST', [
            'client_id' => $this->clientId,
            'client_secret' => $params['client_secret'],
            'code' => $params['code'],
            'redirect_uri' => $params['redirect_uri'],
            'grant_type' => 'authorization_code'
        ]);
    }

    /**
     * 刷新 access_token
     * Refresh access_token
     *
     * @param array $params 参数：
     *   - refresh_token (string, 必须) 刷新令牌
     * @return array
     */
    public function refreshToken(array $params)
    {
        if (empty($params['refresh_token'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'refresh_token 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PASSPORT_API . '/open/refreshToken', 'POST', [
            'refresh_token' => $params['refresh_token']
        ]);
    }
} 