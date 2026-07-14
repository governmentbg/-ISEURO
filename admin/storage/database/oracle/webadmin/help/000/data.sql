INSERT INTO permissions (perm, created) VALUES ('help', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'help', SYSTIMESTAMP);
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('help', 1, 0, 0, '', '\webadmin\modules\common\help\HelpController', 23, 'help', 'teal');
