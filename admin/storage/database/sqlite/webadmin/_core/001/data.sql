DELETE FROM group_permissions WHERE perm = 'uploads';
DELETE FROM permissions WHERE perm = 'uploads';
INSERT INTO permissions (perm, created) VALUES ('uploads/master', CURRENT_TIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'uploads/master', CURRENT_TIMESTAMP);
UPDATE modules SET pos = pos + 1 WHERE pos > 17;
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('collections', 1, 1, 1, 'administration', '\webadmin\modules\administration\collections\CollectionsController', 18, 'copy', 'yellow');
INSERT INTO permissions (perm, created) VALUES ('collections/master', CURRENT_TIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'collections/master', CURRENT_TIMESTAMP);
