CREATE TABLE IF NOT EXISTS forums (
  forum integer PRIMARY KEY,
  created timestamp NOT NULL,
  usr integer NOT NULL,
  name varchar(500) NOT NULL,
  hidden integer  NOT NULL DEFAULT '0',
  locked integer  NOT NULL DEFAULT '0',
  FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;

CREATE TABLE IF NOT EXISTS forum_topics (
  topic integer PRIMARY KEY,
  forum integer  NOT NULL,
  created timestamp NOT NULL,
  usr integer  NOT NULL,
  name varchar(500) NOT NULL,
  content text NOT NULL,
  hidden integer NOT NULL DEFAULT '0',
  locked integer NOT NULL DEFAULT '0',
  updated timestamp NOT NULL,
  FOREIGN KEY (forum) REFERENCES forums (forum) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;

CREATE TABLE IF NOT EXISTS forum_topic_files (
  topic integer NOT NULL,
  upload integer NOT NULL,
  pos integer  NOT NULL,
  PRIMARY KEY (topic, upload),
  FOREIGN KEY (topic) REFERENCES forum_topics (topic),
  FOREIGN KEY (upload) REFERENCES uploads (id)
);

CREATE TABLE IF NOT EXISTS forum_posts (
  post integer PRIMARY KEY,
  topic integer  NOT NULL,
  created timestamp NOT NULL,
  usr integer  NOT NULL,
  content text,
  hidden integer  NOT NULL DEFAULT '0',
  FOREIGN KEY (topic) REFERENCES forum_topics (topic) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;

CREATE TABLE IF NOT EXISTS forum_post_files (
  post integer NOT NULL,
  upload integer NOT NULL,
  pos integer  NOT NULL,
  PRIMARY KEY (post, upload),
  FOREIGN KEY (post) REFERENCES forum_posts (post),
  FOREIGN KEY (upload) REFERENCES uploads (id)
);

CREATE TABLE IF NOT EXISTS user_forums (
  usr integer  NOT NULL,
  topic integer  NOT NULL,
  created timestamp NOT NULL,
  seen timestamp DEFAULT NULL,
  PRIMARY KEY (usr, topic),
  FOREIGN KEY (topic) REFERENCES forum_topics (topic) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (usr) REFERENCES users (usr) ON DELETE CASCADE ON UPDATE CASCADE
) ;
