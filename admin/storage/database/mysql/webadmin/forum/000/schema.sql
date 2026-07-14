CREATE TABLE IF NOT EXISTS forums (
  forum int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  created datetime NOT NULL,
  usr int(10) UNSIGNED NOT NULL,
  name varchar(500) NOT NULL,
  hidden tinyint(3) UNSIGNED NOT NULL DEFAULT '0',
  locked tinyint(3) UNSIGNED NOT NULL DEFAULT '0',
  PRIMARY KEY (forum),
  KEY FORUM_USR (usr),
  CONSTRAINT FORUM_USR FOREIGN KEY (usr) REFERENCES users (usr)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS forum_topics (
  topic int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  forum int(10) UNSIGNED NOT NULL,
  created datetime NOT NULL,
  usr int(10) UNSIGNED NOT NULL,
  name varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  content mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  hidden tinyint(4) NOT NULL DEFAULT '0',
  locked tinyint(4) NOT NULL DEFAULT '0',
  updated datetime NOT NULL,
  PRIMARY KEY (topic),
  KEY FORUMTOPIC_FORUM (forum),
  KEY FORUMTOPIC_USR (usr),
  CONSTRAINT FORUMTOPIC_FORUM FOREIGN KEY (forum) REFERENCES forums (forum),
  CONSTRAINT FORUMTOPIC_USR FOREIGN KEY (usr) REFERENCES users (usr)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS forum_posts (
  post bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  topic int(10) UNSIGNED NOT NULL,
  created datetime NOT NULL,
  usr int(10) UNSIGNED NOT NULL,
  content mediumtext NOT NULL,
  hidden tinyint(3) UNSIGNED NOT NULL DEFAULT '0',
  PRIMARY KEY (post),
  KEY FORUMPOST_TOPIC (topic),
  KEY FORUMPOST_USR (usr),
  CONSTRAINT FORUMPOST_TOPIC FOREIGN KEY (topic) REFERENCES forum_topics (topic),
  CONSTRAINT FORUMPOST_USR FOREIGN KEY (usr) REFERENCES users (usr)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS forum_post_files (
  post bigint(20) unsigned NOT NULL,
  upload bigint(20) unsigned NOT NULL,
  pos int(10) unsigned NOT NULL,
  PRIMARY KEY (post,upload),
  KEY FK_POSTFILE_FILE (upload),
  CONSTRAINT FK_POSTFILE_POST FOREIGN KEY (post) REFERENCES forum_posts (post),
  CONSTRAINT FK_POSTFILE_FILE FOREIGN KEY (upload) REFERENCES uploads (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

CREATE TABLE IF NOT EXISTS forum_topic_files (
  topic int(10) unsigned NOT NULL,
  upload bigint(20) unsigned NOT NULL,
  pos int(10) unsigned NOT NULL,
  PRIMARY KEY (topic,upload),
  KEY FK_TOPICFILE_FILE (upload),
  CONSTRAINT FK_TOPICFILE_TOPIC FOREIGN KEY (topic) REFERENCES forum_topics (topic),
  CONSTRAINT FK_TOPICFILE_FILE FOREIGN KEY (upload) REFERENCES uploads (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 ;

CREATE TABLE IF NOT EXISTS user_forums (
  usr int(10) UNSIGNED NOT NULL,
  topic int(10) UNSIGNED NOT NULL,
  created datetime NOT NULL,
  seen datetime DEFAULT NULL,
  PRIMARY KEY (usr,topic),
  KEY USERFORUMS_TOPIC (topic),
  CONSTRAINT USERFORUMS_TOPIC FOREIGN KEY (topic) REFERENCES forum_topics (topic),
  CONSTRAINT USERFORUMS_USR FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
