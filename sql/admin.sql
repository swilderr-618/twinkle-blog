CREATE DATABASE IF NOT EXISTS `blog_db`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `blog_db`;

CREATE TABLE IF NOT EXISTS `admininfo` (
                                           `userID`  varchar(20)  NOT NULL,
                                           `userPwd` varchar(100) NOT NULL,
                                           PRIMARY KEY (`userID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `fileinfo` (
                                          `id`        int(10)      NOT NULL AUTO_INCREMENT,
                                          `fileName`  varchar(200) NOT NULL,
                                          `fileUrl`   varchar(200) NOT NULL,
                                          `fileSize`  int(10)      DEFAULT 0,
                                          `fileType`  varchar(50)  DEFAULT NULL,
                                          `fileDesc`  varchar(255) DEFAULT NULL,
                                          `uploader`  varchar(20)  NOT NULL,
                                          `downloads` int(10)      DEFAULT 0,
                                          `addTime`   timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                          PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `admininfo` (`userID`, `userPwd`) VALUES
('xrx', '987654'),
('zmr', 'zmrzmr');