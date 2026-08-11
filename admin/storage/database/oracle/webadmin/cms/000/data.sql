INSERT INTO permissions (perm, created) VALUES ('languages', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('news', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('news/publish', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('news/publish_own', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('galleries', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('galleries/publish', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('galleries/publish_own', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('pages', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('pages/permissions', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('pages/administrative', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('pages/publish', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('pages/structure', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('redirects', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('sites', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('users/languages', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('templates', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('menus', SYSTIMESTAMP);
INSERT INTO permissions (perm, created) VALUES ('ptranslation', SYSTIMESTAMP);

INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'users/languages', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'languages', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'news', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'news/publish', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'news/publish_own', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'galleries', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'galleries/publish', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'galleries/publish_own', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'pages', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'pages/permissions', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'pages/administrative', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'pages/publish', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'pages/structure', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'redirects', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'sites', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'templates', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'menus', SYSTIMESTAMP);
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'ptranslation', SYSTIMESTAMP);

INSERT INTO tree_struct (lft, rgt, lvl, pid, pos) VALUES (1, 6, 0, NULL, 0);
INSERT INTO tree_struct (lft, rgt, lvl, pid, pos) VALUES (2, 5, 1, 1, 0);
INSERT INTO tree_struct (lft, rgt, lvl, pid, pos) VALUES (3, 4, 2, 2, 0);

INSERT INTO sites (name, domains, tree, disabled, dflt) VALUES ('localhost', 'localhost', 3, 0, 1);

INSERT INTO languages (code, name, local) VALUES ('bg', 'Български', 'Български');
INSERT INTO languages (code, name, local) VALUES ('en', 'English', 'Английски');

INSERT INTO site_domain (site, domain) VALUES (1, 'localhost');

INSERT INTO site_lang (site, lang) VALUES (1, 1);
INSERT INTO site_lang (site, lang) VALUES (1, 2);

INSERT INTO templates (name, base, is_default) VALUES ('Страница', 'pages__page', 1);
INSERT INTO templates (name, base, is_default) VALUES ('Начало', 'pages__homepage', 0);
INSERT INTO templates (name, base, is_default) VALUES ('Търсене', 'pages__search', 0);
INSERT INTO templates (name, base, is_default) VALUES ('Новини', 'news__news', 0);
INSERT INTO templates (name, base, is_default) VALUES ('Галерии', 'galleries__gallery', 0);

INSERT INTO tree_data (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (1, 1, 1, NULL, SYSTIMESTAMP, 1, 'Сайтове', 0, 'bgsitesroot', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (1, 2, 1, NULL, SYSTIMESTAMP, 1, 'Sites', 0, 'ensitesroot', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (2, 1, 1, NULL, SYSTIMESTAMP, 1, 'localhost', 0, '', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (2, 2, 1, NULL, SYSTIMESTAMP, 1, 'localhost', 0, '', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (3, 1, 1, NULL, SYSTIMESTAMP, 1, 'Начало', 0, '', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (3, 2, 1, NULL, SYSTIMESTAMP, 1, 'Home', 0, 'en', '', '{}', '{}', NULL, 1, NULL, 1);

INSERT INTO tree_data_pub (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (1, 1, 1, NULL, SYSTIMESTAMP, 1, 'Сайтове', 0, 'bgsitesroot', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data_pub (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (1, 2, 1, NULL, SYSTIMESTAMP, 1, 'Sites', 0, 'ensitesroot', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data_pub (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (2, 1, 1, NULL, SYSTIMESTAMP, 1, 'localhost', 0, '', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data_pub (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (2, 2, 1, NULL, SYSTIMESTAMP, 1, 'localhost', 0, '', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data_pub (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (3, 1, 1, NULL, SYSTIMESTAMP, 1, 'Начало', 0, '', '', '{}', '{}', NULL, 1, NULL, 1);
INSERT INTO tree_data_pub (id, lang, version, from_version, created, usr, title, hidden, url, redirect, settings, content, permissions, template, menu, published) VALUES (3, 2, 1, NULL, SYSTIMESTAMP, 1, 'Home', 0, 'en', '', '{}', '{}', NULL, 1, NULL, 1);

INSERT INTO user_lang (usr, lang) VALUES (1, 1);
INSERT INTO user_lang (usr, lang) VALUES (1, 2);

INSERT INTO user_site (usr, site) VALUES (1, 1);

INSERT INTO menus (name, site, lang, is_default, items) VALUES ('Основно меню', 1, 1, 1, '[{"type":"1","name":"","href":"","depth":""}]');
INSERT INTO menus (name, site, lang, is_default, items) VALUES ('Main menu', 1, 2, 1, '[{"type":"1","name":"","href":"","depth":""}]');

INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('pages', 1, 1, 1, 'cms', '\webadmin\modules\site\pages\PagesController', 1, 'desktop', 'blue');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('news', 1, 1, 1, 'cms', '\webadmin\modules\site\news\NewsController', 2, 'calendar', 'olive');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('galleries', 1, 1, 1, 'cms', '\webadmin\modules\site\galleries\GalleriesController', 3, 'image', 'yellow');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('menus', 1, 1, 1, 'cms', '\webadmin\modules\site\menus\MenusController', 4, 'bars', 'pink');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('templates', 1, 1, 1, 'cms', '\webadmin\modules\site\templates\TemplatesController', 5, 'clone outline', 'teal');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('redirects', 1, 1, 1, 'cms', '\webadmin\modules\site\redirects\RedirectsController', 6, 'random', 'green');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('ptranslation', 1, 1, 1, 'cms', '\webadmin\modules\site\translation\TranslationController', 6, 'language', 'orange');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('languages', 1, 1, 1, 'cms', '\webadmin\modules\site\languages\LanguagesController', 7, 'font', 'pink');
INSERT INTO modules (name, loaded, dashboard, menu, parent, classname, pos, icon, color) VALUES ('sites', 1, 1, 1, 'cms', '\webadmin\modules\site\sites\SitesController', 8, 'world', 'violet');
