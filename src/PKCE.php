<?php
/**
 * PKCE 工具类
 * PKCE Utility Class
 *
 * 用于生成 code_verifier 和 code_challenge
 * Used to generate code_verifier and code_challenge
 *
 * @author 尘墨成 (dustink)
 */
namespace Open115;

class PKCE
{
    /**
     * 生成 code_verifier
     * Generate code_verifier (43~128位随机字符串)
     *
     * @param int $length 长度，默认64
     * @return string
     */
    public static function generateCodeVerifier($length = 64)
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789-._~';
        $verifier = '';
        for ($i = 0; $i < $length; $i++) {
            $verifier .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $verifier;
    }

    /**
     * 生成 code_challenge
     * Generate code_challenge (base64url(sha256(code_verifier)))
     *
     * @param string $codeVerifier
     * @return string
     */
    public static function generateCodeChallenge($codeVerifier)
    {
        $hash = hash('sha256', $codeVerifier, true); // 二进制
        return rtrim(strtr(base64_encode($hash), '+/', '-_'), '=');
    }
} 