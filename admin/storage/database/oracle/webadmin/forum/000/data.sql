INSERT INTO permissions (perm, created) VALUES ('forums', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('forums/moderator', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'forums', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'forums/moderator', SYSTIMESTAMP);
INSERT INTO forums (created, usr, name, hidden, locked) VALUES (SYSTIMESTAMP, 1, 'Общи', 0, 0);
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('topics', 1, 1, 1, 'forum', '\webadmin\modules\forum\topics\TopicsController', 1, 'comments', 'olive');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('forums', 1, 1, 1, 'forum', '\webadmin\modules\forum\forums\ForumsController', 2, 'chat', 'olive');
