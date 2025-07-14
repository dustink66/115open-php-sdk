<?php
/**
 * 115开放平台 SDK 统一入口
 * 115 Open Platform SDK Main Client
 *
 * @author 尘墨成 (dustink)
 */
namespace Open115;

class Client
{
    /**
     * @var Auth 授权相关
     */
    public $auth;
    /**
     * @var User 用户相关
     */
    public $user;
    /**
     * @var FileManager 文件管理
     */
    public $file;
    /**
     * @var Video 视频播放
     */
    public $video;
    /**
     * @var Offline 云下载
     */
    public $offline;

    /**
     * 构造函数
     * @param string $clientId
     * @param string|null $accessToken
     */
    public function __construct(string $clientId, string $accessToken = null)
    {
        $this->auth = new Auth($clientId);
        $this->user = $accessToken ? new User($accessToken) : null;
        $this->file = $accessToken ? new FileManager($accessToken) : null;
        $this->video = $accessToken ? new Video($accessToken) : null;
        $this->offline = $accessToken ? new Offline($accessToken) : null;
    }
}
