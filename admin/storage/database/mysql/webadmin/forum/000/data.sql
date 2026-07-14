INSERT INTO permissions (perm, created) VALUES ('forums', NOW());
INSERT INTO permissions (perm, created) VALUES ('forums/moderator', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'forums', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'forums/moderator', NOW());
INSERT INTO forums (forum, created, usr, name, hidden, locked) VALUES (1, NOW(), 1, 'Общи', 0, 0);
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('topics', 1, 1, 1, 'forum', '\\webadmin\\modules\\forum\\topics\\TopicsController', 1, 'comments', 'olive');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('forums', 1, 1, 1, 'forum', '\\webadmin\\modules\\forum\\forums\ForumsController', 2, 'chat', 'olive');
