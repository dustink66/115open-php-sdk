<?php
/**
 * 115开放平台 视频播放模块
 * 115 Open Platform Video Module
 *
 * @author 尘墨成 (dustink)
 */
namespace Open115;

class Video
{
    const PRO_API = 'https://proapi.115.com';
    private $accessToken;

    public function __construct(string $accessToken)
    {
        $this->accessToken = $accessToken;
    }

    /**
     * 记忆视频播放进度
     * Save video play history
     *
     * @param array $params 参数：
     *   - pick_code (string, 必须) 文件提取码
     *   - time (int, 可选) 视频播放进度时长(秒)
     *   - watch_end (int, 可选) 是否播放完毕，0未完毕，1完毕
     * @return array
     */
    public function saveHistory(array $params)
    {
        if (empty($params['pick_code'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pick_code 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PRO_API . '/open/video/history', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 获取视频播放进度
     * Get video play history
     *
     * @param array $params 参数：
     *   - pick_code (string, 必须) 文件提取码
     * @return array
     */
    public function getHistory(array $params)
    {
        if (empty($params['pick_code'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pick_code 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PRO_API . '/open/video/history', 'GET', $params, $this->getAuthHeader());
    }

    /**
     * 获取视频字幕列表
     * Get video subtitle list
     *
     * @param array $params 参数：
     *   - pick_code (string, 必须) 视频文件提取码
     * @return array
     */
    public function getSubtitle(array $params)
    {
        if (empty($params['pick_code'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pick_code 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PRO_API . '/open/video/subtitle', 'GET', $params, $this->getAuthHeader());
    }

    /**
     * 获取视频在线播放地址
     * Get video play url
     *
     * @param array $params 参数：
     *   - pick_code (string, 必须) 视频文件提取码
     * @return array
     */
    public function getPlayUrl(array $params)
    {
        if (empty($params['pick_code'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pick_code 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PRO_API . '/open/video/play', 'GET', $params, $this->getAuthHeader());
    }

    /**
     * 提交视频转码
     * Push video transcode
     *
     * @param array $params 参数：
     *   - pick_code (string, 必须) 文件提取码
     *   - op (string, 必须) 提交方式：vip_push、pay_push
     * @return array
     */
    public function pushTranscode(array $params)
    {
        if (empty($params['pick_code']) || empty($params['op'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pick_code 和 op 为必填',
                'data' => null
            ];
        }
        return Http::request(self::PRO_API . '/open/video/video_push', 'POST', $params, $this->getAuthHeader());
    }

    private function getAuthHeader()
    {
        return [
            'Authorization' => 'Bearer ' . $this->accessToken
        ];
    }
} 