# Twinkle's Blog

基于 **PHP 7.3 + MySQL 5.7** 的动态博客网站，属于「PHP 动态网站开发实践」课程作业，由两名成员分工完成：用户端与管理员端。

## 功能概览

- **用户端**：注册 / 登录（验证码会话校验）、首页分类浏览与搜索、分页、发布博客（图片 / 视频 / 附件上传）、博客详情、点赞去重、评论、个人中心、文件下载
- **管理员端**：独立登录与会话隔离、博客审核（通过 / 驳回）、分类增删改查、评论管理、用户管理、文件库与用户文件管理

## 本地运行

1. 环境：phpStudy（Apache + PHP 7.3 + MySQL 5.7），将本目录放到站点根目录下，如 `C:\phpstudy_pro\WWW\www.Twinkle.com`
2. 导入数据库：依次执行 `sql/user.sql` 和 `sql/admin.sql`，建立 `blog_db` 及 7 张表
3. 填写数据库连接配置（本仓库出于安全考虑未包含这两个文件，请按本机环境自行创建）：
   - `user_config.php`：用户端 MySQL 主机 / 用户名 / 密码 / 库名
   - `admin/admin_config.php`：管理员端 MySQL 连接配置
4. 确保 `upload/` 目录存在且 Web 服务有写入权限（上传的图片、视频、附件按类型分流到子目录）
5. 浏览器访问 `http://www.twinkle.com/`（可在 hosts 中将该域名指向 `127.0.0.1`），后台入口为 `/admin/login.php`

## 目录结构

| 目录 / 文件 | 说明 |
|---|---|
| `index.php` `blog.php` `publish.php` `login.php` `register.php` `profile.php` `like.php` `download.php` | 用户端 PHP 入口与业务处理 |
| `user_lib/` | 用户端公共库：数据库、验证码、分页、上传、函数 |
| `view/` `css/` `js/` `images/` | 用户端模板、样式、脚本与静态图片 |
| `admin/*.php` | 管理员端各功能入口 |
| `admin/admin_lib/` | 管理员端公共库 |
| `admin/view/` `admin/css/` | 后台模板与样式 |
| `sql/` | 数据库建表与初始化脚本 |
| `upload/` | 用户上传文件存放目录（仅保留 `.gitkeep`） |

## 协作说明

- 主分支为 `main`，修改前先 `git pull origin main`，提交时写清改动内容，再 `git push`
- 已通过 `.gitignore` 排除数据库密码配置文件、IDE 配置、日志及 `upload/` 中的用户上传内容
- 建议使用分支开发并在 GitHub 上提交 Pull Request 合并
