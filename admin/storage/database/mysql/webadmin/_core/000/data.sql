/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (1, 'Password', '{ "minLength" : 8, "doNotMatchUser" : true, "doNotContainUser" : true, "minStrength" : 3, "doNotUseBad" : 2500, "doNotUseSame" : true, "changeEvery" : "10 years", "changeFirst" : true, "allowPlainText" : false }', 1, 0, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (2, 'Certificate', '{}', 2, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (3, 'CertificateAdvanced', '{ "ocsp" : true, "crl" : true, "selfsigned" : false, "roots" : { "identifier" : "-----BEGIN CERTIFICATE----..." } }', 3, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (4, 'LDAP', '{ "host" : "127.0.0.1", "base" : "DC=host,DC=ad", "user" : null, "pass" : null, "attr" : "name,mail,userPrincipalName,distinguishedName" } ', 4, 1, '{"ip":["10.0.0.0/16"]}');
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (5, 'SMTP', '{ "host" : "127.0.0.1" }', 5, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (6, 'StampIT', '{ "public" : "oVGQjtygtjdK067X5limM8Cs5w2yiub0", "private" : "7pdKy3cQp9I3MMCpeq7A49qFRIMfyLCg", "permissions" : "pid,name,mail,organization" }', 6, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (7, 'AzureAD', '{ "public" : "...", "private" : "...", "permissions" : null, "tenant" : "" }', 7, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (8, 'Facebook', '{ "public" : "...", "private" : "...", "permissions" : null }', 8, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (9, 'Github', '{ "public" : "...", "private" : "...", "permissions" : null }', 9, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (10, 'Google', '{ "public" : "...", "private" : "...", "permissions" : null }', 10, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (11, 'LinkedIn', '{ "public" : "...", "private" : "...", "permissions" : null }', 11, 1, null);
INSERT INTO `authentication` (`authentication`, `authenticator`, `settings`, `position`, `disabled`, `conditions`) VALUES (12, 'Microsoft', '{ "public" : "...", "private" : "...", "permissions" : null }', 12, 1, null);

INSERT INTO `users` (`usr`, `name`, `mail`, `tfa`, `disabled`, `avatar`, `avatar_data`, `data`) VALUES (1, 'Администратор', 'admin@local.tld', 0, 0, null, null, '');

INSERT INTO `permissions` (`perm`, `created`) VALUES ('dashboard/errors', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('modules', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('errors', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('groups', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('log', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('log/viewraw', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('mail', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('maildb', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('authentication', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('organization', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('permissions', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('settings', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('settings/adminer', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('settings/files', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('settings/shell', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('translation', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('uploads', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('users', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('pending', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('users/impersonate', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('users/master', NOW());
INSERT INTO `permissions` (`perm`, `created`) VALUES ('config', NOW());

INSERT INTO `organization` (`org`, `lft`, `rgt`, `lvl`, `pid`, `pos`, `title`) VALUES (1, 1, 2, 0, NULL, 0, 'Корен');

INSERT INTO `grps` (`grp`, `name`, `created`) VALUES (1, 'Супер администратори', NOW());
INSERT INTO `grps` (`grp`, `name`, `created`) VALUES (2, 'Обикновени', NOW());

INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'dashboard/errors', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'errors', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'groups', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'log', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'log/viewraw', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'mail', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'maildb', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'authentication', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'organization', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'permissions', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'settings', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'settings/adminer', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'settings/files', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'settings/shell', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'translation', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'uploads', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'users', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'pending', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'modules', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'users/impersonate', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'users/master', NOW());
INSERT INTO `group_permissions` (`grp`, `perm`, `created`) VALUES (1, 'config', NOW());

INSERT INTO `user_groups` (`usr`, `grp`, `main`, `created`) VALUES (1, 1, 1, NOW());
INSERT INTO `user_groups` (`usr`, `grp`, `main`, `created`) VALUES (1, 2, 0, NOW());

INSERT INTO `user_organizations` (`usr`, `org`) VALUES (1, 1);

INSERT INTO `user_providers` (`provider`, `id`, `usr`, `name`, `data`, `created`, `used`) VALUES ('PasswordDatabase', 'admin', 1, '', '$2y$10$98aIL6pV51r.HlzwIbJ7aeCUL9R8C0CmdtMeIc66VRGk8lA8O8k2.', NOW(), NULL);

INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('dashboard', 1, 0, 1, '', '\\webadmin\\modules\\common\\dashboard\\Dashboard', 0, 'home', 'purple');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('users', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\users\\UsersController', 9, 'user', 'orange');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('pending', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\pending\\PendingController', 10, 'user plus', 'teal');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('organization', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\organization\\OrganizationController', 11, 'sitemap', 'yellow');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('groups', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\groups\\GroupsController', 12, 'users', 'olive');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('permissions', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\permissions\\PermissionsController', 13, 'lock', 'green');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('translation', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\translation\\TranslationController', 14, 'language', 'purple');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('mail', 0, 1, 1, 'administration', '\\webadmin\\modules\\administration\\mail\\MailController', 15, 'mail', 'teal');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('maildb', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\maildb\\MailDBController', 16, 'mail', 'teal');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('uploads', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\uploads\\UploadsController', 17, 'upload', 'brown');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('log', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\log\\LogController', 18, 'book', 'blue');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('errors', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\errors\\ErrorsController', 19, 'bug', 'red');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('config', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\config\\ConfigController', 20, 'cog', 'yellow');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('authentication', 1, 1, 1, 'administration', '\webadmin\modules\administration\authentication\AuthenticationController', 21, 'sign in', 'red');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('modules', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\modules\\ModulesController', 22, 'puzzle', 'purple');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('settings', 1, 1, 1, 'administration', '\\webadmin\\modules\\administration\\settings\\SettingsController', 23, 'cogs', 'black');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('profile', 1, 0, 0, '', '\\webadmin\\modules\\common\\profile\\ProfileController', 99, 'user', 'orange');

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
