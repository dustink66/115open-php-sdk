<?php
/**
 * HTTP 工具类
 * HTTP Utility Class
 *
 * @author 尘墨成 (dustink)
 */
namespace Open115;

class Http
{
    /**
     * 错误码描述映射
     * Error code to message map
     */
    private static $errorMap = [
        40100000 => '参数缺失',
        40101017 => '用户验证失败',
        40110000 => '请求异常需要重试',
        40140100 => 'client_id 错误',
        40140101 => 'code_challenge 必填',
        40140102 => 'code_challenge_method 必须是 sha256、sha1、md5 之一',
        40140103 => 'sign 必填',
        40140104 => 'sign 签名失败',
        40140105 => '生成二维码失败',
        40140106 => 'APP ID 无效',
        40140107 => '应用不存在',
        40140108 => '应用未审核通过',
        40140109 => '应用已被停用',
        40140110 => '应用已过期',
        40140111 => 'APP Secret 错误',
        40140112 => 'code_verifier 长度要求43~128位',
        40140113 => 'code_verifier 验证失败',
        40140114 => 'refresh_token 格式错误（防篡改）',
        40140115 => 'refresh_token 签名校验失败（防篡改）',
        40140116 => 'refresh_token 无效（已解除授权），需重新授权',
        40140117 => 'access_token 刷新太频繁',
        40140118 => '开发者认证已过期',
        40140119 => 'refresh_token 已过期，需重新授权',
        40140120 => 'refresh_token 检验失败（防篡改），请检查本地 refresh_token 是否已更新',
        40140121 => 'access_token 刷新失败，重试',
        40140122 => '超出授权应用个数上限',
        40140123 => 'access_token 格式错误（防篡改）',
        40140124 => 'access_token 签名校验失败（防篡改）',
        40140125 => 'access_token 无效（已过期或者已解除授权），请刷新 token',
        40140126 => 'access_token 校验失败（防篡改）',
        40140127 => 'response_type 错误',
        40140128 => 'redirect_uri 缺少协议',
        40140129 => 'redirect_uri 缺少域名',
        40140130 => '没有配置重定向域名，请到应用管理中配置域名',
        40140131 => 'redirect_uri 非法域名，需要与应用管理应用配置的域名一致',
        40140132 => 'grant_type 错误',
        40140133 => 'client_secret 验证失败',
        40140134 => '授权码 code 验证失败',
        40140135 => 'client_id 验证失败',
        40140136 => 'redirect_uri 验证失败（防MITM）',
    ];

    /**
     * 通用 HTTP 请求
     * General HTTP request
     *
     * @param string $url
     * @param string $method
     * @param array $data
     * @param array $headers
     * @return array 统一结构
     */
    public static function request($url, $method = 'GET', $data = [], $headers = [])
    {
        $opts = [
            'http' => [
                'method' => strtoupper($method),
                'header' => '',
                'timeout' => 15,
            ]
        ];
        if (!empty($headers)) {
            foreach ($headers as $k => $v) {
                $opts['http']['header'] .= $k . ': ' . $v . "\r\n";
            }
        }
        if (strtoupper($method) === 'POST') {
            $opts['http']['header'] .= "Content-Type: application/x-www-form-urlencoded\r\n";
            $opts['http']['content'] = http_build_query($data);
        } elseif (!empty($data)) {
            $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($data);
        }
        try {
            $context = stream_context_create($opts);
            $result = @file_get_contents($url, false, $context);
            if ($result === false) {
                $error = error_get_last();
                return [
                    'success' => false,
                    'code' => -1,
                    'message' => '网络请求失败: ' . ($error['message'] ?? '未知错误'),
                    'data' => null
                ];
            }
            $json = json_decode($result, true);
            if (!is_array($json)) {
                return [
                    'success' => false,
                    'code' => -2,
                    'message' => '响应解析失败',
                    'data' => $result
                ];
            }
            // 业务错误码处理
            $code = $json['code'] ?? ($json['errno'] ?? 0);
            $state = $json['state'] ?? null;
            if (($code && $code != 200) || ($state === false)) {
                $msg = $json['message'] ?? $json['error'] ?? (self::$errorMap[$code] ?? '接口返回错误');
                return [
                    'success' => false,
                    'code' => $code,
                    'message' => $msg,
                    'data' => $json['data'] ?? null
                ];
            }
            return [
                'success' => true,
                'code' => $code,
                'message' => $json['message'] ?? 'ok',
                'data' => $json['data'] ?? $json
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'code' => -500,
                'message' => '异常: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
} 