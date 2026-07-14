<?php

declare(strict_types=1);

namespace webadmin;

use base\Jobs as BaseJobs;
use RuntimeException;
use vakata\phptree\Tree;

class Jobs extends BaseJobs
{
    public function __construct(App $app)
    {
        $this->app = $app;
        $this->cnf = $app->config();
    }

    public function passwordsEncrypt(): void
    {
        if (!$this->cnf->getString('PASSWORDKEY')) {
            if (!is_writeable($this->cnf->getString('BASEDIR') . '/.env')) {
                throw new \Exception('Config file not writeable - input PASSWORDKEY manually.');
            }
            $pkey = \vakata\random\Generator::string(32);
            file_put_contents(
                $this->cnf->getString('BASEDIR') . '/.env',
                preg_replace(
                    '(PASSWORDKEY.*?\n)ui',
                    '',
                    file_get_contents($this->cnf->getString('BASEDIR') . '/.env') ?: throw new RuntimeException()
                ) . "\n" . 'PASSWORDKEY = "' . $pkey . '"' . "\n"
            );
        } else {
            $pkey = $this->cnf->getString('PASSWORDKEY');
        }

        $dbc = $this->app->db();
        foreach (
            $dbc->get(
                "SELECT id, data FROM user_providers WHERE provider = ?",
                ['PasswordDatabase'],
                'id',
                true
            ) as $user => $hash
        ) {
            $parts = explode("\n", $hash);
            if (count($parts) !== 3) {
                $iv = openssl_random_pseudo_bytes(12) ?: throw new RuntimeException();
                $tag = openssl_random_pseudo_bytes(16) ?: throw new RuntimeException();
                $cipher = openssl_encrypt($hash, 'aes-256-gcm', $pkey, 0, $iv, $tag) ?: throw new RuntimeException();
                $passwd = base64_encode($iv) . "\n" . base64_encode($tag) . "\n" . $cipher;
                $dbc->query(
                    "UPDATE user_providers SET data = ? WHERE provider = ? AND id = ?",
                    [ $passwd, 'PasswordDatabase', $user ]
                );
            }
        }
        $this->cacheEnv();
    }
    public function passwordsDecrypt(): void
    {
        if (!$this->cnf->getString('PASSWORDKEY')) {
            throw new \Exception('No decryption key.');
        }

        $dbc = $this->app->db();
        foreach (
            $dbc->get(
                "SELECT id, data FROM user_providers WHERE provider = ?",
                ['PasswordDatabase'],
                'id',
                true
            ) as $user => $hash
        ) {
            $parts = explode("\n", $hash);
            if (count($parts) === 3) {
                $iv = base64_decode($parts[0]);
                $tag = base64_decode($parts[1]);
                $passwd = openssl_decrypt(
                    $parts[2],
                    'aes-256-gcm',
                    $this->cnf->getString('PASSWORDKEY'),
                    0,
                    $iv,
                    $tag
                );
                if ($passwd !== false) {
                    $dbc->query(
                        "UPDATE user_providers SET data = ? WHERE provider = ? AND id = ?",
                        [ $passwd, 'PasswordDatabase', $user ]
                    );
                }
            }
        }

        if (!is_writeable($this->cnf->getString('BASEDIR') . '/.env')) {
            throw new \Exception('Config file not writeable - remove PASSWORDKEY manually.');
        }

        file_put_contents(
            $this->cnf->getString('BASEDIR') . '/.env',
            preg_replace(
                '(PASSWORDKEY.*?\n)ui',
                '',
                file_get_contents($this->cnf->getString('BASEDIR') . '/.env') ?: throw new RuntimeException()
            )
        );
        $this->cacheEnv();
    }
    public function cacheClean(): void
    {
        parent::cacheClean();
        if ($this->app instanceof App) {
            $cachePublic = $this->app->cachePublic();
            if ($cachePublic) {
                $cachePublic->clear();
                $this->cachePublic();
            }
        }
    }
    /**
     * @return array<string,array<mixed>>
     */
    protected function sites(): array
    {
        $dbc = $this->app->db();
        $tree = Tree::fromDatabase(
            $dbc,
            'tree_struct',
            [
                'id'       => 'id',
                'parent'   => 'pid',
                'position' => 'pos',
                'level'    => 'lvl',
                'left'     => 'lft',
                'right'    => 'rgt'
            ]
        );
        $temp = $dbc->all("SELECT * FROM sites s WHERE s.disabled = 0 ORDER BY s.dflt DESC", null, 'site');
        /**
         * @var array<string,array{tree:int,disabled:int,dflt:int}>
         */
        $sites = [];
        if (count($temp) > 0) {
            foreach ($dbc->all("SELECT domain, site FROM site_domain", null, 'domain', true) as $d => $s) {
                if (isset($temp[$s])) {
                    $sites[$d] = $temp[$s];
                }
            }
        }
        $treeArray = $tree->toArray(false);
        foreach ($treeArray as $k => $node) {
            $treeArray[$k] = $node['data'];
        }
        $pages = $dbc->all(
            "SELECT d.url, d.id, d.lang, d.hidden, d.title, d.redirect, d.template, d.menu, d.settings
             FROM tree_data_pub d
             WHERE d.published = 1"
        );
        $menus = $dbc->all(
            "SELECT * FROM menus",
            null,
            'menu'
        );
        foreach ($sites as $domain => $data) {
            $sites[$domain]['redirects'] = $dbc->all(
                "SELECT url_from, url_to FROM redirects WHERE site = ?",
                $data['site'],
                'url_from',
                true
            );
            $sites[$domain]['languages'] = $dbc->all(
                "SELECT l.* FROM languages l, site_lang sl
                 WHERE l.lang = sl.lang AND sl.site = ?
                 ORDER BY l.lang",
                $data['site'],
                'lang'
            );
            $sites[$domain]['language'] = array_keys($sites[$domain]['languages'])[0];
            foreach (array_keys($sites[$domain]['languages']) as $lang) {
                $ltree = Tree::fromAdjacencyArray($treeArray, 'id', 'pid', 'pos', $data['tree']);
                foreach ($pages as $page) {
                    if ($page['lang'] === $lang) {
                        $url = trim($page['url'], '/');
                        $node = $ltree->getNode($page['id']);
                        if ($node) {
                            if ((int)$page['hidden']) {
                                $node->remove();
                            } else {
                                if (!(int)$page['menu']) {
                                    foreach ($menus as $menu) {
                                        if (
                                            (int)$menu['is_default'] &&
                                            (int)$menu['lang'] === $lang &&
                                            (int)$menu['site'] === (int)$data['site']
                                        ) {
                                            $page['menu'] = $menu['menu'];
                                        }
                                    }
                                }
                                foreach ($page as $k => $v) {
                                    $node->{$k} = $v;
                                }
                                if (
                                    (int)$page['id'] === (int)$data['tree'] &&
                                    (int)$page['lang'] === $sites[$domain]['language']
                                ) {
                                    $sites[$domain]['homepage'] = $url;
                                }
                                $sites[$domain]['pages'][$url] = [
                                    'lang' => $page['lang'],
                                    'id' => $page['id']
                                ];
                            }
                            if ($page['redirect']) {
                                $sites[$domain]['redirects'][$url] = $page['redirect'];
                            }
                        }
                    }
                }
                $sites[$domain]['languages'][$lang]['tree'] = $ltree;
            }
        }
        $getMenu = function (int $lang, int $id, int $depth, Tree $tree) use (&$getMenu): array {
            if (!$depth) {
                return [];
            }
            $children = [];
            foreach ($tree->getNode($id)?->getChildren() ?? [] as $child) {
                $children[] = [
                    'id' => $child->id,
                    'url' => rtrim($child->url, '*'),
                    'text' => $child->title,
                    'children' => $getMenu($lang, (int)$child->id, $depth - 1, $tree)
                ];
            }
            return $children;
        };
        foreach ($sites as $domain => $data) {
            $sites[$domain]['menus'] = [];
            foreach ($menus as $k => $menu) {
                if ((int)$menu['site'] !== (int)$data['site']) {
                    continue;
                }
                $tmenu = $menu;
                $items = json_decode($tmenu['items'], true);
                $tmenu['items'] = [];
                /** @psalm-suppress PossiblyNullArrayAccess */
                $mtree = $data['languages'][(int)$menu['lang']]['tree'] ?? null;
                if ($mtree) {
                    foreach ($items as $item) {
                        if ($item['type'] === 'text') {
                            $tmenu['items'][] = [
                                'id'        => null,
                                'url'       => rtrim(($item['href'] ?? '#') ?: '#', '*'),
                                'text'      => $item['name'] ?? '',
                                'children'  => []
                            ];
                        } else {
                            $mnode = $mtree->getNode((int)$item['type']);
                            if (!$mnode) {
                                continue;
                            }
                            $tmenu['items'][] = [
                                'id' => $item['type'],
                                'url' => $item['href'] ?: $mnode->url,
                                'text' => $item['name'] ?: $mnode->title,
                                'children' => $getMenu(
                                    (int)$menu['lang'],
                                    (int)$item['type'],
                                    (int)$item['depth'],
                                    $mtree
                                )
                            ];
                        }
                    }
                }
                $sites[$domain]['menus'][$menu['menu']] = $tmenu;
            }
        }
        $templates = $dbc->all("SELECT * FROM templates", null, 'template');
        foreach ($templates as $template => $data) {
            $templates[$template]['zones'] = json_decode($data['zones'] ?? '[]', true) ?? [];
            $templates[$template]['widgets'] = json_decode($data['widgets'] ?? '[]', true) ?? [];
        }
        foreach ($sites as $domain => $data) {
            $sites[$domain]['domain'] = $domain;
            $sites[$domain]['templates'] = $templates;
        }
        if (count($sites)) {
            $sites['default'] = array_values($sites)[0];
        }
        return $sites;
    }
    public function cachePublic(): void
    {
        if ($this->app instanceof App && $cache = $this->app->cachePublic()) {
            $sites = $this->sites();
            $cache->set('sites', $sites);
        }
    }

    public function frontendFix(): void
    {
        $base = $this->cnf->getString('BASEDIR') . '/public/assets';

        // FOMANTIC
        $file = $base . '/static/fomantic-ui-css/semantic.min.css';
        $content = file_get_contents($file) ?: throw new RuntimeException();
        // remove Lato and use system font
        $content = str_replace('font-family:Lato,', 'font-family:', $content);
        // remove animation
        $content = preg_replace('(([\d]*\.)?[\d]+m?s( |;|\}))i', '0s$2', $content) ?? '';
        // remove border-radius
        $content = preg_replace_callback(
            '(radius:([^;}]+))i',
            function (array $matches) {
                $values = explode(' ', $matches[1]);
                foreach ($values as $k => $v) {
                    if ($v == '.21428571rem' || $v == '.28571429rem') {
                        //$values[$k] = '2px';
                        $values[$k] = '0';
                    }
                }
                return 'radius:' . implode(' ', $values);
            },
            $content
        );
        // remove inline styles from semantic
        $file = $base . '/static/fomantic-ui-css/semantic.min.js';
        $content = file_get_contents($file) ?: throw new RuntimeException();
        $content = str_replace('.attr("style"', '.css("cssText"', $content);
        file_put_contents($file, $content);

        // TINYMCE
        // add nonce scripts
        $file = $base . '/static/tinymce/tinymce.min.js';
        $content = file_get_contents($file) ?: throw new RuntimeException();
        $content = preg_replace(
            '(' . preg_quote('.id="mceDefaultStyles",') . ')ui',
            '.id="mceDefaultStyles",n.setAttribute("nonce",window.tinyNonce),',
            str_replace('n.setAttribute("nonce",window.tinyNonce),', '', $content)
        ) ?? '';
        file_put_contents($file, $content);

        // PLUPLOAD
        // remove inline styles
        $file = $base . '/static/plupload/plupload.full.min.js';
        $content = file_get_contents($file) ?: throw new RuntimeException();
        $content = preg_replace(
            '(style="[^"]+")ui',
            '',
            $content
        ) ?? '';
        file_put_contents($file, $content);

        // JSTREE
        copy($base . '/jstree.png', $base . '/static/jstree/themes/default/32px.png');
    }
    public function frontendSVG(): void
    {
        $base = $this->cnf->getString('BASEDIR') . '/public/assets';

        // svg local download
        $file = $base . '/static/fomantic-ui-css/semantic.min.css';
        $content = file_get_contents($file) ?: throw new RuntimeException();
        if (!is_dir($base . '/static/fomantic-ui-css/svg/')) {
            mkdir($base . '/static/fomantic-ui-css/svg/', 0775);
        }
        $content = preg_replace_callback(
            '(i\.flag\.[^{]+\{[^}]+\})i',
            function (array $m) use ($base) {
                return preg_replace_callback(
                    '(https://cdn.jsdelivr.net/gh/twitter/twemoji@latest/assets/svg/[\da-z\-]+\.svg)i',
                    function (array $matches) use ($base) {
                        $f = (explode('/svg/', $matches[0])[1] ?? null);
                        if (!$f) {
                            return $matches[0];
                        }
                        if (!is_file($base . '/static/fomantic-ui-css/svg/' . $f)) {
                            $d = file_get_contents($matches[0]);
                            if (!$d) {
                                return $matches[0];
                            }
                            file_put_contents($base . '/static/fomantic-ui-css/svg/' . $f, $d);
                        }
                        return './svg/' . $f;
                    },
                    (string)$m[0]
                ) ?? '';
            },
            $content
        );
        file_put_contents($file, $content);
    }

    // long-running script
    public function mailer(): void
    {
        $dbc = $this->app->db();

        $run = true;
        pcntl_signal(SIGINT, function () use (&$run) {
            $run = false;
        });

        while ($run) {
            pcntl_signal_dispatch();

            /** @var bool $run */
            $run = $run;

            /** @psalm-suppress TypeDoesNotContainType */
            if (!$run) {
                break;
            }
            /** @psalm-suppress RedundantCondition */
            while ($run && $dbc->one("SELECT 1 FROM mails WHERE started IS NOT NULL AND finished IS NULL")) {
                pcntl_signal_dispatch();
                /** @var bool $run */
                $run = $run;
                usleep(1000000);
                $dbc->query(
                    "UPDATE mails SET started = NULL WHERE started IS NOT NULL AND finished IS NULL AND started < ?",
                    date('Y-m-d H:i:s', strtotime('-2 minutes'))
                );
            }
            /** @psalm-suppress TypeDoesNotContainType */
            if (!$run) {
                break;
            }
            /** @psalm-suppress RedundantCondition */
            do {
                pcntl_signal_dispatch();
                $task = $dbc->one(
                    "SELECT * FROM mails WHERE started IS NULL ORDER BY priority DESC, added ASC LIMIT 1"
                );
                if ($task) {
                    break;
                } else {
                    usleep(1000000);
                }
            } while ($run);
            pcntl_signal_dispatch();

            /** @var bool $run */
            $run = $run;

            /** @psalm-suppress TypeDoesNotContainType */
            if (!$run) {
                break;
            }
            if (!$task) {
                continue;
            }
            if (!filter_var($task['recipient'], FILTER_VALIDATE_EMAIL)) {
                $dbc->query(
                    "UPDATE mails SET started = ?, finished = ?, result = 'ERR' WHERE mail = ?",
                    [ date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), $task['mail'] ]
                );
                continue;
            }

            $mailer = $this->cnf->getString('SMTPCONNECTION') ?
                new \vakata\mail\driver\SMTPSender($this->cnf->getString('SMTPCONNECTION')) :
                new \vakata\mail\driver\MailSender();

            $dbc->query(
                "UPDATE mails SET started = ? WHERE mail = ?",
                [ date('Y-m-d H:i:s'), $task['mail'] ]
            );

            $mail = \vakata\mail\Mail::fromString($task['content']);
            try {
                $mailer->send($mail);
                $dbc->query(
                    "UPDATE mails SET finished = ? WHERE mail = ?",
                    [ date('Y-m-d H:i:s'), $task['mail'] ]
                );
            } catch (\Exception $e) {
                $dbc->query(
                    "UPDATE mails SET started = NULL WHERE mail = ?",
                    [ $task['mail'] ]
                );
            }
        }
    }
}
