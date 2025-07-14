<?php
/**
 * 115开放平台 用户模块
 * 115 Open Platform User Module
 *
 * @author 尘墨成 (dustink)
 */
namespace Open115;

class User
{
    const PRO_API = 'https://proapi.115.com';
    private $accessToken;

    public function __construct(string $accessToken)
    {
        $this->accessToken = $accessToken;
    }

    /**
     * 获取用户信息
     * Get user info
     *
     * @param array $params 参数：无（只需 access_token）
     * @return array
     */
    public function getUserInfo(array $params = [])
    {
        // accessToken 必须
        if (empty($this->accessToken)) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'access_token 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PRO_API . '/open/user/info', 'GET', $params, [
            'Authorization' => 'Bearer ' . $this->accessToken
        ]);
    }
} 