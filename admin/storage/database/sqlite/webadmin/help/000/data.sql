INSERT INTO permissions (perm, created) VALUES ('help', CURRENT_TIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'help', CURRENT_TIMESTAMP);
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('help', 1, 0, 0, '', '\webadmin\modules\common\help\HelpController', 23, 'help', 'teal');
