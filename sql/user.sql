CREATE DATABASE IF NOT EXISTS `blog_db`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `blog_db`;

CREATE TABLE IF NOT EXISTS `userinfo` (
                                          `userID`  varchar(20)  NOT NULL,
                                          `userPwd` varchar(100) NOT NULL,
                                          PRIMARY KEY (`userID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `category` (
                                          `id`      int(5)       NOT NULL AUTO_INCREMENT,
                                          `cName`   varchar(100) NOT NULL,
                                          `pid`     int(5)       DEFAULT 0,
                                          `addTime` timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                          PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `bloginfo` (
                                          `blogID`       int(10)      NOT NULL AUTO_INCREMENT,
                                          `blogTitle`    varchar(100) NOT NULL,
                                          `blogKeyWord`  varchar(100) DEFAULT NULL,
                                          `blogDesc`     varchar(255) DEFAULT NULL,
                                          `blogCID`      int(5)       NOT NULL,
                                          `userID`       varchar(20)  NOT NULL,
                                          `blogPicUrl`   varchar(200) DEFAULT NULL,
                                          `blogVideoUrl` varchar(200) DEFAULT NULL,
                                          `fileName`     varchar(200) DEFAULT NULL,
                                          `fileUrl`      varchar(200) DEFAULT NULL,
                                          `blogContent`  text         NOT NULL,
                                          `blogViews`    int(10)      DEFAULT 0,
                                          `blogLikes`    int(10)      DEFAULT 0,
                                          `downloads`    int(10)      DEFAULT 0,
                                          `status`       tinyint(1)   DEFAULT 0,
                                          `rejectReason` varchar(255) DEFAULT NULL,
                                          `blogDate`     datetime     DEFAULT CURRENT_TIMESTAMP,
                                          PRIMARY KEY (`blogID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `comments` (
                                          `id`      int(10)       NOT NULL AUTO_INCREMENT,
                                          `blogID`  int(10)       NOT NULL,
                                          `userID`  varchar(20)   NOT NULL,
                                          `content` varchar(1000) NOT NULL,
                                          `status`  tinyint(1)    DEFAULT 1,
                                          `addTime` timestamp     NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                          PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `likes` (
                                       `id`      int(10)     NOT NULL AUTO_INCREMENT,
                                       `blogID`  int(10)     NOT NULL,
                                       `userID`  varchar(20) NOT NULL,
                                       `addTime` timestamp   NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                       PRIMARY KEY (`id`),
                                       UNIQUE KEY `uk_blog_user` (`blogID`,`userID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `userinfo` (`userID`, `userPwd`) VALUES
('zhangMengRan', 'mengran'),
('XuanRX', 'xx815'),
('abcd', '123456'),
('efg', '123456'),
('opq', '123456'),
('rst', '123456'),
('uvw', '123456');

INSERT IGNORE INTO `category` (`id`,`cName`,`pid`) VALUES
(1,'日常分享',0),
(2,'图片分享',1),
(3,'歌单分享',1),
(4,'学习笔记',0),
(5,'生活随笔',0);

INSERT INTO `bloginfo`
(`blogTitle`,`blogDesc`,`blogCID`,`userID`,`blogContent`,`status`)
VALUES
('欢迎使用PHP博客系统','第一篇测试博客',1,'user1','这是已发布的博客正文内容。',1),
('待审核博客示例','测试审核功能',4,'user2','这是待审核博客正文。',0);