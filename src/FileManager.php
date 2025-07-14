<?php
/**
 * 115开放平台 文件管理模块
 * 115 Open Platform File Management Module
 *
 * @author 尘墨成 (dustink)
 */
namespace Open115;

use Open115\Http;

class FileManager
{
    /**
     * @var string 业务API基础域名
     */
    private $baseUrl;
    /**
     * @var string 访问令牌
     */
    private $accessToken;

    /**
     * 构造函数
     * @param string $accessToken
     * @param string $baseUrl
     */
    public function __construct(string $accessToken, string $baseUrl = 'https://proapi.115.com')
    {
        $this->accessToken = $accessToken;
        $this->baseUrl = $baseUrl;
    }

    /**
     * 获取上传凭证
     * Get upload token
     *
     * @return array
     */
    public function getUploadToken()
    {
        return Http::request($this->baseUrl . '/open/upload/get_token', 'GET', [], $this->getAuthHeader());
    }

    /**
     * 初始化上传
     * Init upload
     *
     * @param array $params 参数：
     *   - file_name (string, 必须) 文件名
     *   - file_size (int, 必须) 文件大小(字节)
     *   - target (string, 必须) 文件上传目标约定
     *   - fileid (string, 必须) 文件sha1值
     *   - preid (string, 可选) 文件前128Ksha1
     *   - pick_code (string, 可选) 上传任务key
     *   - topupload (int, 可选) 上传调度文件类型调度标记
     *   - sign_key (string, 可选) 二次认证需要
     *   - sign_val (string, 可选) 二次认证需要(大写)
     * @return array
     */
    public function initUpload(array $params)
    {
        $required = ['file_name', 'file_size', 'target', 'fileid'];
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
        return Http::request($this->baseUrl . '/open/upload/init', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 断点续传
     * Resume upload
     *
     * @param array $params 参数：
     *   - file_size (int, 必须) 文件大小(字节)
     *   - target (string, 必须) 文件上传目标约定
     *   - fileid (string, 必须) 文件sha1值
     *   - pick_code (string, 必须) 上传任务key
     * @return array
     */
    public function resumeUpload(array $params)
    {
        $required = ['file_size', 'target', 'fileid', 'pick_code'];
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
        return Http::request($this->baseUrl . '/open/upload/resume', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 新建文件夹
     * Create folder
     *
     * @param array $params 参数：
     *   - pid (string, 必须) 新建文件夹所在的父目录ID
     *   - file_name (string, 必须) 新建文件夹名称
     * @return array
     */
    public function createFolder(array $params)
    {
        if (empty($params['pid']) || empty($params['file_name'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pid 和 file_name 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/folder/add', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 获取文件列表
     * List files
     *
     * @param array $params 参数：
     *   - cid (string, 可选) 目录ID
     *   - type (int, 可选) 文件类型
     *   - limit (int, 可选) 查询数量
     *   - offset (int, 可选) 查询起始位
     *   - suffix (string, 可选) 文件后缀名
     *   - asc (int, 可选) 排序
     *   - o (string, 可选) 排序字段
     *   - custom_order (int, 可选) 是否使用记忆排序
     *   - stdir (int, 可选) 是否显示文件夹
     *   - star (int, 可选) 筛选星标文件
     *   - cur (int, 可选) 是否只显示当前文件夹内文件
     *   - show_dir (int, 可选) 是否显示目录
     * @return array
     */
    public function listFiles(array $params = [])
    {
        return Http::request($this->baseUrl . '/open/ufile/files', 'GET', $params, $this->getAuthHeader());
    }

    /**
     * 获取文件/夹详情
     * Get file/folder info
     *
     * @param array $params 参数：
     *   - file_id (string, 可选) 文件(夹)ID
     *   - path (string, 可选) 文件路径
     * @return array
     */
    public function getFileInfo(array $params = [])
    {
        if (empty($params['file_id']) && empty($params['path'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'file_id 和 path 至少传一个',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/folder/get_info', 'GET', $params, $this->getAuthHeader());
    }

    /**
     * 文件搜索
     * Search files
     *
     * @param array $params 参数：
     *   - search_value (string, 必须) 查找关键字
     *   - limit (int, 必须) 单页记录数
     *   - offset (int, 必须) 数据显示偏移量
     *   - file_label (string, 可选) 文件标签
     *   - cid (string, 可选) 目标目录cid
     *   - gte_day (string, 可选) 匹配的开始时间
     *   - lte_day (string, 可选) 匹配的结束时间
     *   - fc (int, 可选) 只显示文件或文件夹
     *   - type (int, 可选) 一级筛选大分类
     *   - suffix (string, 可选) 文件后缀
     * @return array
     */
    public function searchFiles(array $params)
    {
        $required = ['search_value', 'limit', 'offset'];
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
        return Http::request($this->baseUrl . '/open/ufile/search', 'GET', $params, $this->getAuthHeader());
    }

    /**
     * 文件复制
     * Copy files
     *
     * @param array $params 参数：
     *   - pid (string, 必须) 目标目录ID
     *   - file_id (string, 必须) 所复制的文件和目录ID，多个用逗号隔开
     *   - nodupli (int, 可选) 目标目录是否允许重复
     * @return array
     */
    public function copyFiles(array $params)
    {
        if (empty($params['pid']) || empty($params['file_id'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pid 和 file_id 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/ufile/copy', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 文件移动
     * Move files
     *
     * @param array $params 参数：
     *   - file_ids (string, 必须) 需要移动的文件(夹)ID，多个用逗号隔开
     *   - to_cid (string, 必须) 要移动到的目录ID
     * @return array
     */
    public function moveFiles(array $params)
    {
        if (empty($params['file_ids']) || empty($params['to_cid'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'file_ids 和 to_cid 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/ufile/move', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 获取文件下载地址
     * Get download url
     *
     * @param array $params 参数：
     *   - pick_code (string, 必须) 文件提取码
     * @return array
     */
    public function getDownloadUrl(array $params)
    {
        if (empty($params['pick_code'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'pick_code 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/ufile/downurl', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 更新文件/夹
     * Update file/folder
     *
     * @param array $params 参数：
     *   - file_id (string, 必须) 需要更改名字的文件(夹)ID
     *   - file_name (string, 可选) 新的名字
     *   - star (string, 可选) 是否星标
     * @return array
     */
    public function updateFile(array $params)
    {
        if (empty($params['file_id'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'file_id 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/ufile/update', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 删除文件/夹
     * Delete files/folders
     *
     * @param array $params 参数：
     *   - file_ids (string, 必须) 需要删除的文件(夹)ID，多个用逗号隔开
     *   - parent_id (string, 可选) 父目录ID
     * @return array
     */
    public function deleteFiles(array $params)
    {
        if (empty($params['file_ids'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'file_ids 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/ufile/delete', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 回收站列表
     * List recycle bin
     *
     * @param array $params 参数：
     *   - limit (int, 必须) 单页记录数
     *   - offset (int, 必须) 数据显示偏移量
     * @return array
     */
    public function listRecycleBin(array $params)
    {
        if (empty($params['limit']) || !isset($params['offset'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'limit 和 offset 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/rb/list', 'GET', $params, $this->getAuthHeader());
    }

    /**
     * 回收站还原
     * Revert recycle bin
     *
     * @param array $params 参数：
     *   - tid (string, 必须) 需要还原的ID，多个用逗号隔开
     * @return array
     */
    public function revertRecycleBin(array $params)
    {
        if (empty($params['tid'])) {
            return [
                'success' => false,
                'code' => -10,
                'message' => 'tid 为必填',
                'data' => null
            ];
        }
        return Http::request($this->baseUrl . '/open/rb/revert', 'POST', $params, $this->getAuthHeader());
    }

    /**
     * 清空/删除回收站
     * Clear/delete recycle bin
     *
     * @param array $params 参数：
     *   - tid (string, 可选) 需要删除的文件的Id，不传为清空回收站
     * @return array
     */
    public function clearRecycleBin(array $params = [])
    {
        return Http::request($this->baseUrl . '/open/rb/del', 'POST', $params, $this->getAuthHeader());
    }

    private function getAuthHeader()
    {
        return [
            'Authorization' => 'Bearer ' . $this->accessToken
        ];
    }
} 