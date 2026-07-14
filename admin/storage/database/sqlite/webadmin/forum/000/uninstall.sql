DROP TABLE IF EXISTS forum_topic_files ;
DROP TABLE IF EXISTS forum_post_files ;
DROP TABLE IF EXISTS user_forums ;
DROP TABLE IF EXISTS forum_posts ;
DROP TABLE IF EXISTS forum_topics ;
DROP TABLE IF EXISTS forums ;

DELETE FROM group_permissions WHERE perm LIKE 'forums';
DELETE FROM group_permissions WHERE perm LIKE 'forums/%';
DELETE FROM permissions WHERE perm LIKE 'forums';
DELETE FROM permissions WHERE perm LIKE 'forums/%';
DELETE FROM modules WHERE name LIKE 'forums';
DELETE FROM modules WHERE name LIKE 'topics';
