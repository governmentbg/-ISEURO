DROP TABLE IF EXISTS forum_topic_files CASCADE;
DROP TABLE IF EXISTS forum_post_files CASCADE;
DROP TABLE IF EXISTS user_forums CASCADE;
DROP TABLE IF EXISTS forum_posts CASCADE;
DROP TABLE IF EXISTS forum_topics CASCADE;
DROP TABLE IF EXISTS forums CASCADE;

DELETE FROM group_permissions WHERE perm LIKE 'forums';
DELETE FROM group_permissions WHERE perm LIKE 'forums/%';
DELETE FROM permissions WHERE perm LIKE 'forums';
DELETE FROM permissions WHERE perm LIKE 'forums/%';
DELETE FROM modules WHERE name LIKE 'forums';
DELETE FROM modules WHERE name LIKE 'topics';
