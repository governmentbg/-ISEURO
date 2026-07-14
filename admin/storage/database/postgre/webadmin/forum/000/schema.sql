CREATE TABLE IF NOT EXISTS forums (
  forum SERIAL NOT NULL,
  created timestamp NOT NULL,
  usr int NOT NULL,
  name varchar(500) NOT NULL,
  hidden int  NOT NULL DEFAULT '0',
  locked int  NOT NULL DEFAULT '0',
  PRIMARY KEY (forum),
  CONSTRAINT FK_FORUM_USR FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;

CREATE TABLE IF NOT EXISTS forum_topics (
  topic SERIAL NOT NULL,
  forum int  NOT NULL,
  created timestamp NOT NULL,
  usr int  NOT NULL,
  name varchar(500) NOT NULL,
  content text NOT NULL,
  hidden int NOT NULL DEFAULT '0',
  locked int NOT NULL DEFAULT '0',
  updated timestamp NOT NULL,
  PRIMARY KEY (topic),
  CONSTRAINT FK_FORUMTOPICS_FORUM FOREIGN KEY (forum) REFERENCES forums (forum) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT FK_FORUMTOPICS_USR FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;

CREATE TABLE IF NOT EXISTS forum_topic_files (
  topic int NOT NULL,
  upload int NOT NULL,
  pos int  NOT NULL,
  PRIMARY KEY (topic,upload),
  CONSTRAINT FK_TOPICFILE_TOPIC FOREIGN KEY (topic) REFERENCES forum_topics (topic),
  CONSTRAINT FK_TOPICFILE_FILE FOREIGN KEY (upload) REFERENCES uploads (id)
);

CREATE TABLE IF NOT EXISTS forum_posts (
  post SERIAL  NOT NULL,
  topic int  NOT NULL,
  created timestamp NOT NULL,
  usr int  NOT NULL,
  content text,
  hidden int  NOT NULL DEFAULT '0',
  PRIMARY KEY (post),
  CONSTRAINT FK_FORUMPOST_TOPIC FOREIGN KEY (topic) REFERENCES forum_topics (topic) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT FK_FORUMPOST_USR FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;

CREATE TABLE IF NOT EXISTS forum_post_files (
  post int NOT NULL,
  upload int NOT NULL,
  pos int  NOT NULL,
  PRIMARY KEY (post,upload),
  CONSTRAINT FK_POSTFILE_POST FOREIGN KEY (post) REFERENCES forum_posts (post),
  CONSTRAINT FK_POSTFILE_FILE FOREIGN KEY (upload) REFERENCES uploads (id)
);

CREATE TABLE IF NOT EXISTS user_forums (
  usr int  NOT NULL,
  topic int  NOT NULL,
  created timestamp NOT NULL,
  seen timestamp DEFAULT NULL,
  PRIMARY KEY (usr,topic),
  CONSTRAINT FK_USERFORUM_TOPIC FOREIGN KEY (topic) REFERENCES forum_topics (topic) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT FK_USERFORUM_USR FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;
